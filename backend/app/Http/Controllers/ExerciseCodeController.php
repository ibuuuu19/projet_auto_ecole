<?php

namespace App\Http\Controllers;

use App\Models\CodeExerciseAttempt;
use App\Models\Client;
use App\Models\User;
use App\Notifications\ExerciseScoreSubmittedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExerciseCodeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless($user && $user->canAccessCodeCoursePage(), 403, 'Accès réservé aux administrateurs et aux clients autorisés après paiement.');

        $series = collect($this->buildSeries())->values();
        $unlockThreshold = $this->unlockThreshold();
        $availableLabels = $series->pluck('label')->values();
        $expectedLabels = collect(range(1, 11))->map(fn (int $number) => 'B' . $number);
        $missingSeries = $expectedLabels->diff($availableLabels)->values();

        $hasResultsTable = Schema::hasTable('code_exercise_attempts');

        [$pendingClients, $grantedClients] = $user->canManageCodeCourse()
            ? $this->buildAccessLists()
            : [collect(), collect()];

        [$managerStats, $latestAttempts, $seriesAverages] = $user->canManageCodeCourse()
            ? $this->buildManagerInsights($hasResultsTable)
            : [$this->emptyManagerStats(), collect(), collect()];

        $studentAttempts = $user->canManageCodeCourse()
            ? collect()
            : $this->buildStudentAttempts($user, $hasResultsTable);

        $studentSeriesProgress = $user->canManageCodeCourse()
            ? collect()
            : $this->buildStudentSeriesProgress($user, $hasResultsTable);

        $series = $user->canManageCodeCourse()
            ? $series->map(fn (array $serie) => array_merge($serie, [
                'is_unlocked' => true,
                'unlock_threshold' => $unlockThreshold,
                'unlock_message' => null,
            ]))->values()
            : $this->applyStudentUnlocks($series, $studentSeriesProgress, $unlockThreshold);

        $totalQuestions = $series->sum('questions_count');

        return view('exercise-code.index', [
            'user' => $user,
            'isManager' => $user->canManageCodeCourse(),
            'series' => $series,
            'totalQuestions' => $totalQuestions,
            'missingSeries' => $missingSeries,
            'pendingClients' => $pendingClients,
            'grantedClients' => $grantedClients,
            'hasResultsTable' => $hasResultsTable,
            'managerStats' => $managerStats,
            'latestAttempts' => $latestAttempts,
            'seriesAverages' => $seriesAverages,
            'studentAttempts' => $studentAttempts,
            'studentSeriesProgress' => $studentSeriesProgress,
            'unlockThreshold' => $unlockThreshold,
        ]);
    }

    public function submit(Request $request, string $series)
    {
        $user = $request->user();

        abort_unless($user && $user->canAccessCodeCoursePage(), 403, 'Accès réservé aux administrateurs et aux clients autorisés après paiement.');
        abort_unless(Schema::hasTable('code_exercise_attempts'), 503, 'Le suivi des exercices n’est pas encore installé. Lancez les migrations.');

        $series = strtoupper($series);
        $unlockThreshold = $this->unlockThreshold();
        $allSeries = collect($this->buildSeries())->values();
        $seriesData = $allSeries->firstWhere('label', $series);

        abort_unless($seriesData, 404, 'Série d’exercice introuvable.');

        if (!$user->canManageCodeCourse()) {
            abort_unless(
                $this->seriesIsUnlockedForStudent($allSeries, $series, $this->buildStudentSeriesProgress($user, true)),
                403,
                "Cette série est verrouillée. Réussissez la série précédente avec {$unlockThreshold} fautes maximum."
            );
        }

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'array'],
            'answers.*.*' => ['nullable', 'in:A,B,C,D'],
            'written_answers' => ['nullable', 'array'],
            'written_answers.*' => ['nullable', 'string', 'max:2500'],
        ]);

        $answersInput = collect($validated['answers'] ?? []);
        $writtenInput = collect($validated['written_answers'] ?? []);

        $submittedAnswers = [];
        $writtenAnswers = [];
        $answeredQuestions = 0;
        $gradableQuestions = 0;
        $correctAnswersCount = 0;

        foreach ($seriesData['questions'] as $question) {
            $number = (int) $question['number'];
            $selectedAnswers = $this->normalizeAnswers($answersInput->get($number, []));
            $writtenAnswer = trim((string) ($writtenInput->get($number) ?? ''));
            $correctAnswers = $this->normalizeAnswers($question['correct_answers'] ?? []);

            $submittedAnswers[$number] = $selectedAnswers;

            if ($writtenAnswer !== '') {
                $writtenAnswers[$number] = $writtenAnswer;
            }

            if (!empty($selectedAnswers) || $writtenAnswer !== '') {
                $answeredQuestions++;
            }

            if (!empty($correctAnswers)) {
                $gradableQuestions++;

                if ($selectedAnswers === $correctAnswers) {
                    $correctAnswersCount++;
                }
            }
        }

        $scorePercent = $gradableQuestions > 0
            ? round(($correctAnswersCount / $gradableQuestions) * 100, 2)
            : null;
        $mistakesCount = $gradableQuestions > 0
            ? max(0, $gradableQuestions - $correctAnswersCount)
            : null;

        $client = $user->relationLoaded('client')
            ? $user->client
            : $user->client()->first();

        $attempt = CodeExerciseAttempt::create([
            'user_id' => $user->id,
            'client_id' => $client?->id,
            'series' => $series,
            'total_questions' => count($seriesData['questions']),
            'answered_questions' => $answeredQuestions,
            'gradable_questions' => $gradableQuestions,
            'correct_answers_count' => $correctAnswersCount,
            'score_percent' => $scorePercent,
            'answers' => $submittedAnswers,
            'written_answers' => $writtenAnswers,
            'submitted_at' => now(),
        ]);

        $passedUnlock = $attempt->passedWithMaxMistakes($unlockThreshold);
        $nextSeries = $this->nextSeriesLabel($allSeries, $series);

        if (!$user->canManageCodeCourse()) {
            $this->notifyManagers($attempt);
        }

        $scoreLabel = $scorePercent === null
            ? 'corrigé en attente'
            : number_format($scorePercent, 1, ',', ' ') . '%';
        $mistakesLabel = $mistakesCount === null
            ? 'correction en attente'
            : $mistakesCount . ' faute' . ($mistakesCount > 1 ? 's' : '');

        $successMessage = $mistakesCount === null
            ? "Série {$series} terminée : {$scoreLabel}."
            : "Série {$series} terminée : {$scoreLabel}, {$mistakesLabel}.";

        if (!$user->canManageCodeCourse() && $scorePercent !== null) {
            if ($passedUnlock && $nextSeries) {
                $successMessage .= " Série {$nextSeries} débloquée.";
            } elseif ($passedUnlock) {
                $successMessage .= ' Toutes les séries disponibles sont validées.';
            } else {
                $successMessage .= " Reprenez cette série pour débloquer la suivante (maximum {$unlockThreshold} fautes).";
            }
        }

        return redirect()
            ->route('exercise-code.index')
            ->with('success', $successMessage)
            ->with('exercise_result', [
                'series' => $series,
                'score_percent' => $scorePercent,
                'mistakes_count' => $mistakesCount,
                'max_mistakes_to_unlock' => $unlockThreshold,
                'passed_unlock' => $passedUnlock,
                'next_series' => $passedUnlock ? $nextSeries : null,
                'answered_questions' => $answeredQuestions,
                'total_questions' => count($seriesData['questions']),
                'gradable_questions' => $gradableQuestions,
                'correct_answers_count' => $correctAnswersCount,
            ]);
    }

    public function media(Request $request, string $series, int $page): BinaryFileResponse
    {
        $user = $request->user();

        abort_unless($user && $user->canAccessCodeCoursePage(), 403, 'Accès non autorisé à la ressource.');

        $series = strtoupper($series);

        abort_unless(preg_match('/^B\d+$/', $series) === 1, 404, 'Série introuvable.');
        abort_if(in_array($page, $this->excludedPagesForSeries($series), true), 404, 'Image d’exercice introuvable.');

        if (!$user->canManageCodeCourse()) {
            $allSeries = collect($this->buildSeries())->values();

            abort_unless(
                $this->seriesIsUnlockedForStudent($allSeries, $series, $this->buildStudentSeriesProgress($user, Schema::hasTable('code_exercise_attempts'))),
                403,
                'Cette série est verrouillée.'
            );
        }

        $path = $this->exerciseDirectory() . DIRECTORY_SEPARATOR . $series . DIRECTORY_SEPARATOR . sprintf('page-%02d.jpg', $page);

        abort_unless(is_file($path), 404, 'Image d’exercice introuvable.');

        return response()->file($path, [
            'Cache-Control' => 'private, max-age=86400, must-revalidate',
        ]);
    }

    private function buildSeries(): array
    {
        $baseDirectory = $this->exerciseDirectory();
        $directories = glob($baseDirectory . DIRECTORY_SEPARATOR . 'B*', GLOB_ONLYDIR) ?: [];

        usort($directories, fn (string $a, string $b) => strnatcasecmp(basename($a), basename($b)));

        $answerKeys = config('code_exercises.answers', []);
        $series = [];

        foreach ($directories as $directory) {
            $label = strtoupper(basename($directory));
            $files = glob($directory . DIRECTORY_SEPARATOR . 'page-*.jpg') ?: [];

            natcasesort($files);
            $excludedPages = $this->excludedPagesForSeries($label);
            $files = array_values(array_filter($files, function (string $path) use ($excludedPages) {
                $page = $this->extractPageNumber($path);

                return $page === null || !in_array($page, $excludedPages, true);
            }));

            if (empty($files)) {
                continue;
            }

            $questions = [];

            foreach ($files as $index => $path) {
                $questionNumber = $index + 1;
                $page = $this->extractPageNumber($path) ?? $questionNumber;
                $correctAnswers = $this->normalizeAnswers($answerKeys[$label][$questionNumber] ?? []);

                $questions[] = [
                    'id' => "{$label}-{$questionNumber}",
                    'series' => $label,
                    'number' => $questionNumber,
                    'page' => $page,
                    'title' => "Question {$questionNumber}",
                    'instruction' => 'Observez attentivement la situation, puis cochez une ou plusieurs réponses.',
                    'image_url' => route('exercise-code.media', ['series' => $label, 'page' => $page]),
                    'choices' => $this->choices(),
                    'correct_answers' => $correctAnswers,
                    'has_correction' => !empty($correctAnswers),
                ];
            }

            $verifiedCount = collect($questions)->where('has_correction', true)->count();

            $series[] = [
                'label' => $label,
                'title' => "Série {$label}",
                'subtitle' => 'Entraînement type examen avec réponses multiples.',
                'questions_count' => count($questions),
                'verified_answers_count' => $verifiedCount,
                'progress_key' => 'exercise-code-' . strtolower($label),
                'questions' => $questions,
            ];
        }

        return $series;
    }

    private function choices(): array
    {
        return collect(['A', 'B', 'C', 'D'])
            ->map(fn (string $letter) => [
                'value' => $letter,
                'label' => "Réponse {$letter}",
            ])
            ->all();
    }

    private function normalizeAnswers(array|string|null $answers): array
    {
        if (is_string($answers)) {
            preg_match_all('/[A-D]/i', $answers, $matches);
            $answers = $matches[0] ?? [];
        }

        if (!is_array($answers)) {
            return [];
        }

        return collect($answers)
            ->map(fn ($answer) => strtoupper(trim((string) $answer)))
            ->filter(fn (string $answer) => in_array($answer, ['A', 'B', 'C', 'D'], true))
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    private function extractPageNumber(string $path): ?int
    {
        if (preg_match('/page-(\d+)\.jpg$/i', basename($path), $matches) !== 1) {
            return null;
        }

        return (int) $matches[1];
    }

    private function exerciseDirectory(): string
    {
        return public_path('exercice-code');
    }

    private function buildManagerInsights(bool $hasResultsTable): array
    {
        if (!$hasResultsTable) {
            return [$this->emptyManagerStats(), collect(), collect()];
        }

        $averageScore = CodeExerciseAttempt::query()
            ->whereNotNull('score_percent')
            ->avg('score_percent');

        $latestAttempts = CodeExerciseAttempt::query()
            ->with(['user:id,name,email', 'client:id,nom,email'])
            ->latest('submitted_at')
            ->take(12)
            ->get();

        $seriesAverages = CodeExerciseAttempt::query()
            ->select('series')
            ->selectRaw('COUNT(*) as attempts_count')
            ->selectRaw('AVG(score_percent) as average_score')
            ->whereNotNull('score_percent')
            ->groupBy('series')
            ->orderBy('series')
            ->get();

        return [
            [
                'attempts_count' => CodeExerciseAttempt::count(),
                'students_count' => CodeExerciseAttempt::distinct('user_id')->count('user_id'),
                'scored_attempts_count' => CodeExerciseAttempt::whereNotNull('score_percent')->count(),
                'average_score' => $averageScore === null ? null : round((float) $averageScore, 1),
            ],
            $latestAttempts,
            $seriesAverages,
        ];
    }

    private function buildStudentAttempts(User $user, bool $hasResultsTable)
    {
        if (!$hasResultsTable) {
            return collect();
        }

        return $user->codeExerciseAttempts()
            ->latest('submitted_at')
            ->take(10)
            ->get();
    }

    private function buildStudentSeriesProgress(User $user, bool $hasResultsTable)
    {
        if (!$hasResultsTable) {
            return collect();
        }

        return $user->codeExerciseAttempts()
            ->whereNotNull('score_percent')
            ->where('gradable_questions', '>', 0)
            ->get()
            ->groupBy('series')
            ->map(function ($attempts) {
                $bestAttempt = $attempts
                    ->sortByDesc(fn (CodeExerciseAttempt $attempt) => (float) $attempt->score_percent)
                    ->first();

                return [
                    'best_attempt' => $bestAttempt,
                    'best_score_percent' => $bestAttempt?->score_percent,
                    'mistakes_count' => $bestAttempt?->mistakes_count,
                    'passed' => $bestAttempt?->passedWithMaxMistakes($this->unlockThreshold()) ?? false,
                ];
            });
    }

    private function applyStudentUnlocks($series, $progress, int $unlockThreshold)
    {
        $previousLabel = null;
        $nextSeriesUnlocked = true;

        return $series->values()->map(function (array $serie, int $index) use (&$previousLabel, &$nextSeriesUnlocked, $progress, $unlockThreshold) {
            $label = $serie['label'];
            $currentProgress = $progress->get($label, []);
            $isUnlocked = $index === 0 || $nextSeriesUnlocked;
            $passed = (bool) ($currentProgress['passed'] ?? false);

            $serie['is_unlocked'] = $isUnlocked;
            $serie['unlock_threshold'] = $unlockThreshold;
            $serie['best_attempt'] = $currentProgress['best_attempt'] ?? null;
            $serie['best_score_percent'] = $currentProgress['best_score_percent'] ?? null;
            $serie['best_mistakes_count'] = $currentProgress['mistakes_count'] ?? null;
            $serie['has_passed_unlock'] = $isUnlocked && $passed;
            $serie['unlock_message'] = $isUnlocked || $previousLabel === null
                ? null
                : "Réussissez la série {$previousLabel} avec {$unlockThreshold} fautes maximum pour débloquer cette série.";

            $nextSeriesUnlocked = $isUnlocked && $passed;
            $previousLabel = $label;

            return $serie;
        })->values();
    }

    private function seriesIsUnlockedForStudent($series, string $seriesLabel, $progress): bool
    {
        $state = $this->applyStudentUnlocks($series, $progress, $this->unlockThreshold())
            ->firstWhere('label', $seriesLabel);

        return (bool) ($state['is_unlocked'] ?? false);
    }

    private function nextSeriesLabel($series, string $seriesLabel): ?string
    {
        $labels = $series->pluck('label')->values();
        $index = $labels->search($seriesLabel);

        if ($index === false) {
            return null;
        }

        return $labels->get($index + 1);
    }

    private function unlockThreshold(): int
    {
        return max(0, (int) config('code_exercises.max_mistakes_to_unlock', 4));
    }

    private function excludedPagesForSeries(string $series): array
    {
        return collect(config("code_exercises.excluded_pages.{$series}", []))
            ->map(fn ($page) => (int) $page)
            ->filter(fn (int $page) => $page > 0)
            ->values()
            ->all();
    }

    private function emptyManagerStats(): array
    {
        return [
            'attempts_count' => 0,
            'students_count' => 0,
            'scored_attempts_count' => 0,
            'average_score' => null,
        ];
    }

    private function notifyManagers(CodeExerciseAttempt $attempt): void
    {
        $attempt->loadMissing(['user:id,name,email', 'client:id,nom,email']);

        User::admins()
            ->where('id', '!=', $attempt->user_id)
            ->get()
            ->each(fn (User $manager) => $manager->notify(new ExerciseScoreSubmittedNotification($attempt)));
    }

    private function buildAccessLists(): array
    {
        $eligibleClients = Client::query()
            ->with([
                'user:id,name,email,code_course_access_granted_at,code_course_access_granted_by',
                'user.codeCourseGrantor:id,name',
            ])
            ->whereNotNull('user_id')
            ->whereHas('contrats', function ($query) {
                $query->whereNotNull('montant_encaisse')
                    ->where('montant_encaisse', '>', 0);
            })
            ->withCount([
                'contrats as paid_contracts_count' => function ($query) {
                    $query->whereNotNull('montant_encaisse')
                        ->where('montant_encaisse', '>', 0);
                },
            ])
            ->withSum([
                'contrats as total_paid_amount' => function ($query) {
                    $query->whereNotNull('montant_encaisse')
                        ->where('montant_encaisse', '>', 0);
                },
            ], 'montant_encaisse')
            ->orderBy('nom')
            ->get()
            ->filter(fn (Client $client) => $client->user !== null)
            ->values();

        $pendingClients = $eligibleClients
            ->filter(fn (Client $client) => blank($client->user->code_course_access_granted_at))
            ->values();

        $grantedClients = $eligibleClients
            ->filter(fn (Client $client) => filled($client->user->code_course_access_granted_at))
            ->values();

        return [$pendingClients, $grantedClients];
    }
}

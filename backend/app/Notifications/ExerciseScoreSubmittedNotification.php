<?php

namespace App\Notifications;

use App\Models\CodeExerciseAttempt;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class ExerciseScoreSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(public CodeExerciseAttempt $attempt)
    {
        $this->attempt->loadMissing(['user:id,name,email', 'client:id,nom,email']);
    }

    public function via($notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable): array
    {
        $studentName = $this->attempt->client?->nom
            ?? $this->attempt->user?->name
            ?? 'Élève';

        $scoreLabel = $this->attempt->score_percent === null
            ? 'corrigé en attente'
            : number_format((float) $this->attempt->score_percent, 1, ',', ' ') . '%';

        return [
            'type' => 'code_exercise_score',
            'attempt_id' => $this->attempt->id,
            'series' => $this->attempt->series,
            'student' => $studentName,
            'score_percent' => $this->attempt->score_percent,
            'reference' => 'EX-' . $this->attempt->id,
            'url' => route('exercise-code.index') . '#attempt-' . $this->attempt->id,
            'message' => "{$studentName} a terminé la série {$this->attempt->series} : {$scoreLabel}.",
        ];
    }

    public function toBroadcast($notifiable): BroadcastMessage
    {
        return new BroadcastMessage($this->toDatabase($notifiable));
    }
}

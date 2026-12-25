<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CodeExerciseAttempt extends Model
{
    protected $fillable = [
        'user_id',
        'client_id',
        'series',
        'total_questions',
        'answered_questions',
        'gradable_questions',
        'correct_answers_count',
        'score_percent',
        'answers',
        'written_answers',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'answers' => 'array',
            'written_answers' => 'array',
            'score_percent' => 'float',
            'submitted_at' => 'datetime',
        ];
    }

    public function getMistakesCountAttribute(): ?int
    {
        $gradable = (int) $this->gradable_questions;

        if ($gradable <= 0) {
            return null;
        }

        return max(0, $gradable - (int) $this->correct_answers_count);
    }

    public function passedWithMaxMistakes(int $maxMistakes): bool
    {
        return $this->mistakes_count !== null && $this->mistakes_count <= $maxMistakes;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}

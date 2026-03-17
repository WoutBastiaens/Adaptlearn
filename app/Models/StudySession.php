<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudySession extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'source_text',
        'explanation_level',
        'summary',
        'key_concepts',
        'practice_questions',
        'multiple_choice_questions',
        'study_plan',
        'status',
    ];

    protected $casts = [
        'key_concepts' => 'array',
        'practice_questions' => 'array',
        'multiple_choice_questions' => 'array',
        'study_plan' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }
}

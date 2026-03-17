<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizAttempt extends Model
{
    protected $fillable = [
        'study_session_id',
        'user_answers',
        'correct_answers',
        'score',
        'feedback',
        'weak_topics',
    ];

    protected $casts = [
        'user_answers' => 'array',
        'correct_answers' => 'array',
        'weak_topics' => 'array',
    ];

    public function studySession(): BelongsTo
    {
        return $this->belongsTo(StudySession::class);
    }
}

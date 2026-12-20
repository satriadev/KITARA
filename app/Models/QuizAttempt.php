<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\QuizAttemptFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property list<int> $answers
 */
class QuizAttempt extends Model
{
    /** @use HasFactory<QuizAttemptFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'sign_lesson_id',
        'score',
        'total',
        'answers',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'score' => 'integer',
        'total' => 'integer',
        'answers' => 'array',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<SignLesson, $this>
     */
    public function signLesson(): BelongsTo
    {
        return $this->belongsTo(SignLesson::class);
    }
}

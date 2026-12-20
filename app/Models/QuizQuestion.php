<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\QuizQuestionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property list<string> $options
 */
class QuizQuestion extends Model
{
    /** @use HasFactory<QuizQuestionFactory> */
    use HasFactory;

    protected $fillable = [
        'sign_lesson_id',
        'question',
        'options',
        'correct_index',
        'explanation',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'options' => 'array',
        'correct_index' => 'integer',
    ];

    /**
     * @return BelongsTo<SignLesson, $this>
     */
    public function signLesson(): BelongsTo
    {
        return $this->belongsTo(SignLesson::class);
    }
}

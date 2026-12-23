<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\SignLessonFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SignLesson extends Model
{
    /** @use HasFactory<SignLessonFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'level',
        'description',
        'video_url',
        'transcript',
        'image_path',
        'image_alt',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'level' => 'integer',
    ];

    /**
     * @return HasMany<QuizQuestion, $this>
     */
    public function questions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class);
    }

    /**
     * @return HasMany<QuizAttempt, $this>
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }
}

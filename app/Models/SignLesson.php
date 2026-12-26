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

    public function getCategoryAttribute(): string
    {
        return match (true) {
            str_contains($this->title, 'SIBI dan BISINDO') => 'Dasar & Perbandingan',
            str_contains($this->title, 'Etika') => 'Etika Komunikasi',
            str_contains($this->title, 'Abjad') => 'Abjad & Ejaan',
            str_contains($this->title, 'Salam') => 'Frasa & Percakapan',
            str_contains($this->title, 'Tempat Kerja') && ! str_contains($this->title, 'Inklusif') => 'Dunia Kerja',
            str_contains($this->title, 'Juru Bahasa') => 'Kolaborasi & JBI',
            str_contains($this->title, 'Inklusif') => 'Tempat Kerja Inklusif',
            default => 'Tingkat '.$this->level,
        };
    }

    public function getSystemTagAttribute(): string
    {
        if (str_contains($this->title, 'SIBI dan BISINDO') || str_contains($this->title, 'Abjad')) {
            return 'SIBI & BISINDO';
        }

        return 'BISINDO';
    }

    public function getEstimatedDurationAttribute(): string
    {
        return match ($this->level) {
            1 => '10-15 Menit',
            2 => '15-20 Menit',
            3 => '20-25 Menit',
            default => '15 Menit',
        };
    }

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

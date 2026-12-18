<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TrainingCategory;
use Database\Factories\TrainingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property list<array{title: string, body: string}> $steps
 */
class Training extends Model
{
    /** @use HasFactory<TrainingFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'summary',
        'steps',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'category' => TrainingCategory::class,
        'steps' => 'array',
    ];

    /**
     * @return BelongsToMany<Skill, $this>
     */
    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'skill_trainings');
    }

    /**
     * @return HasMany<TrainingProgress, $this>
     */
    public function progress(): HasMany
    {
        return $this->hasMany(TrainingProgress::class);
    }
}

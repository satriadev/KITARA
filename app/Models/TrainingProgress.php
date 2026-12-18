<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\TrainingProgressFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property list<int>|null $completed_steps
 */
class TrainingProgress extends Model
{
    /** @use HasFactory<TrainingProgressFactory> */
    use HasFactory;

    protected $table = 'training_progress';

    protected $fillable = [
        'user_id',
        'training_id',
        'completed_steps',
        'completed_at',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'completed_steps' => 'array',
        'completed_at' => 'datetime',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Training, $this>
     */
    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class);
    }
}

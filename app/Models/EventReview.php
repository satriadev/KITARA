<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\EventDecision;
use Database\Factories\EventReviewFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventReview extends Model
{
    /** @use HasFactory<EventReviewFactory> */
    use HasFactory;

    public const UPDATED_AT = null;

    protected $fillable = [
        'event_id',
        'admin_id',
        'decision',
        'note',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'decision' => EventDecision::class,
    ];

    /**
     * @return BelongsTo<Event, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}

<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\EventStatus;
use App\Enums\EvidenceType;
use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property array{types: list<string>, notes: string} $needs
 */
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    protected $fillable = [
        'organizer_id',
        'title',
        'description',
        'starts_at',
        'location',
        'is_online',
        'needs',
        'fund_plan',
        'organizer_name',
        'city',
        'whatsapp_number',
        'contact_consent',
        'evidence_type',
        'evidence_path',
        'evidence_url',
        'status',
    ];

    protected static function booted(): void
    {
        static::deleting(function (Event $event): void {
            $event->reports()->delete();
        });
    }

    /** @var array<string, string> */
    protected $casts = [
        'starts_at' => 'datetime',
        'is_online' => 'boolean',
        'needs' => 'array',
        'contact_consent' => 'boolean',
        'evidence_type' => EvidenceType::class,
        'status' => EventStatus::class,
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    /**
     * @return BelongsToMany<User, $this, EventParticipant>
     */
    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'event_participants')
            ->using(EventParticipant::class)
            ->withTimestamps();
    }

    /**
     * @return HasMany<EventReview, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(EventReview::class);
    }

    /**
     * @return MorphMany<ContentReport, $this>
     */
    public function reports(): MorphMany
    {
        return $this->morphMany(ContentReport::class, 'reportable');
    }
}

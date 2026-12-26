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

    /** @var array<string, array{float, float}> */
    private const CITY_COORDINATES = [
        'jakarta' => [-6.2088, 106.8456],
        'jakarta pusat' => [-6.1805, 106.8269],
        'jakarta selatan' => [-6.2615, 106.8106],
        'bandung' => [-6.9175, 107.6191],
        'yogyakarta' => [-7.7956, 110.3695],
        'surabaya' => [-7.2575, 112.7521],
        'semarang' => [-6.9667, 110.4167],
        'surakarta' => [-7.5540, 110.8034],
        'solo' => [-7.5540, 110.8034],
        'denpasar' => [-8.6534, 115.2342],
        'bali' => [-8.6534, 115.2342],
        'malang' => [-7.9667, 112.6326],
        'medan' => [3.5952, 98.6722],
        'makassar' => [-5.1477, 119.4327],
    ];

    protected $fillable = [
        'organizer_id',
        'title',
        'category',
        'description',
        'starts_at',
        'location',
        'latitude',
        'longitude',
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
        'latitude' => 'float',
        'longitude' => 'float',
        'needs' => 'array',
        'contact_consent' => 'boolean',
        'evidence_type' => EvidenceType::class,
        'status' => EventStatus::class,
    ];

    /**
     * @return array{lat: float, lng: float}|null
     */
    public function coordinates(): ?array
    {
        if ($this->is_online) {
            return null;
        }

        if ($this->latitude !== null && $this->longitude !== null) {
            return [
                'lat' => (float) $this->latitude,
                'lng' => (float) $this->longitude,
            ];
        }

        $key = strtolower(trim($this->city));
        if (isset(self::CITY_COORDINATES[$key])) {
            return [
                'lat' => self::CITY_COORDINATES[$key][0],
                'lng' => self::CITY_COORDINATES[$key][1],
            ];
        }

        return null;
    }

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

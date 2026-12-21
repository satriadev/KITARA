<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\EventParticipantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Pivot of the participants relation between events and users.
 * The table uses a composite primary key (event_id, user_id), so a user
 * can join the same event only once.
 */
class EventParticipant extends Pivot
{
    /** @use HasFactory<EventParticipantFactory> */
    use HasFactory;

    public $incrementing = false;

    protected $table = 'event_participants';

    /** @var list<string> */
    protected $fillable = ['event_id', 'user_id', 'created_at'];
}

<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\EventStatus;
use App\Enums\Role;
use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function view(User $user, Event $event): bool
    {
        return $event->organizer_id === $user->id
            || $user->role === Role::Admin
            || $event->status === EventStatus::Approved;
    }

    public function create(User $user): bool
    {
        return $user->role === Role::General;
    }

    public function update(User $user, Event $event): bool
    {
        return $event->organizer_id === $user->id
            && $event->status === EventStatus::RevisionRequested;
    }

    public function join(User $user, Event $event): bool
    {
        return $event->status === EventStatus::Approved
            && $event->organizer_id !== $user->id;
    }

    public function viewParticipants(User $user, Event $event): bool
    {
        return $event->organizer_id === $user->id;
    }

    public function moderate(User $user, Event $event): bool
    {
        return $user->role === Role::Admin
            && $event->status === EventStatus::Pending;
    }

    public function viewEvidence(User $user, Event $event): bool
    {
        return $user->role === Role::Admin
            && $event->evidence_path !== null;
    }
}

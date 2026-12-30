<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\EventStatus;
use App\Enums\Role;
use App\Models\Event;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EventPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Event $event): bool|Response
    {
        if ($this->isVisible($user, $event)) {
            return true;
        }

        return Response::denyAsNotFound();
    }

    public function create(User $user): bool
    {
        return $user->role === Role::General;
    }

    public function update(User $user, Event $event): bool|Response
    {
        if ($event->organizer_id !== $user->id) {
            return Response::denyAsNotFound();
        }

        return $user->role === Role::General
            && in_array($event->status, [
                EventStatus::Pending,
                EventStatus::Approved,
                EventStatus::RevisionRequested,
            ], true);
    }

    public function join(User $user, Event $event): bool
    {
        return $event->status === EventStatus::Approved
            && $event->organizer_id !== $user->id;
    }

    public function leave(User $user, Event $event): bool|Response
    {
        if (! $this->isVisible($user, $event)) {
            return Response::denyAsNotFound();
        }

        return $event->participants()->whereKey($user->id)->exists();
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

    public function viewEvidence(User $user, Event $event): bool|Response
    {
        if ($user->role !== Role::Admin) {
            return false;
        }

        return $event->evidence_path !== null
            ? true
            : Response::denyAsNotFound();
    }

    private function isVisible(User $user, Event $event): bool
    {
        return $event->organizer_id === $user->id
            || $user->role === Role::Admin
            || $event->status === EventStatus::Approved;
    }
}

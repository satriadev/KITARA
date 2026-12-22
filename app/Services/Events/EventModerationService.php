<?php

declare(strict_types=1);

namespace App\Services\Events;

use App\Enums\EventDecision;
use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use InvalidArgumentException;

final class EventModerationService
{
    public function __construct(private EvidenceStorageService $evidence) {}

    public function approve(Event $event, User $admin, ?string $note): void
    {
        $this->decide($event, $admin, EventDecision::Approved, $note);
    }

    public function requestRevision(Event $event, User $admin, string $note): void
    {
        $this->decide($event, $admin, EventDecision::RevisionRequested, $note);
    }

    public function reject(Event $event, User $admin, string $note): void
    {
        $this->decide($event, $admin, EventDecision::Rejected, $note);
    }

    /** @return LengthAwarePaginator<int, Event> */
    public function pending(?string $search = null): LengthAwarePaginator
    {
        $keyword = $search === null ? '' : trim($search);

        return Event::query()
            ->where('status', EventStatus::Pending)
            ->when($keyword !== '', fn ($query) => $query->where(function ($query) use ($keyword): void {
                $query->where('title', 'like', "%{$keyword}%")
                    ->orWhere('organizer_name', 'like', "%{$keyword}%")
                    ->orWhere('city', 'like', "%{$keyword}%");
            }))
            ->with('organizer')
            ->oldest()
            ->paginate(10)
            ->withQueryString();
    }

    private function decide(Event $event, User $admin, EventDecision $decision, ?string $note): void
    {
        $this->ensurePending($event);
        $cleaned = $this->cleanNote($note);

        if ($decision !== EventDecision::Approved && $cleaned === null) {
            throw new InvalidArgumentException('A moderation note is required for this decision.');
        }

        $event->update([
            'status' => $this->statusFor($decision),
        ]);
        $event->reviews()->create([
            'admin_id' => $admin->id,
            'decision' => $decision,
            'note' => $cleaned,
        ]);

        if ($decision !== EventDecision::RevisionRequested) {
            $this->evidence->delete($event);
        }
    }

    private function ensurePending(Event $event): void
    {
        if ($event->status !== EventStatus::Pending) {
            throw new InvalidArgumentException('Only pending events can be moderated.');
        }
    }

    private function cleanNote(?string $note): ?string
    {
        $cleaned = $note === null ? null : trim($note);

        return $cleaned === '' ? null : $cleaned;
    }

    private function statusFor(EventDecision $decision): EventStatus
    {
        return match ($decision) {
            EventDecision::Approved => EventStatus::Approved,
            EventDecision::RevisionRequested => EventStatus::RevisionRequested,
            EventDecision::Rejected => EventStatus::Rejected,
        };
    }
}

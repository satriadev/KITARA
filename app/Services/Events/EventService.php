<?php

declare(strict_types=1);

namespace App\Services\Events;

use App\Data\Events\EventData;
use App\Enums\EventNeedType;
use App\Enums\EventStatus;
use App\Enums\EvidenceType;
use App\Models\Event;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class EventService
{
    public function __construct(
        private EvidenceStorageService $evidence,
    ) {}

    public function create(User $organizer, EventData $data, ?UploadedFile $evidenceFile = null): Event
    {
        return Event::create([
            ...$this->attributes($data),
            'organizer_id' => $organizer->id,
            'evidence_path' => $this->storedEvidencePath($data, $evidenceFile),
            'status' => EventStatus::Pending,
        ]);
    }

    public function update(Event $event, EventData $data, ?UploadedFile $evidenceFile = null): Event
    {
        $this->ensureEditable($event);

        $event->fill([
            ...$this->attributes($data),
            'evidence_path' => $this->updatedEvidencePath($event, $data, $evidenceFile),
            'status' => $this->updatedStatus($event, $data),
        ])->save();

        return $event;
    }

    private function ensureEditable(Event $event): void
    {
        if (! in_array($event->status, [
            EventStatus::Pending,
            EventStatus::Approved,
            EventStatus::RevisionRequested,
        ], true)) {
            throw new InvalidArgumentException('Acara berstatus ini tidak dapat diubah.');
        }
    }

    /**
     * Editing an approved event keeps it approved unless a critical field
     * changes; those changes require moderation again (rule 3.8).
     */
    private function updatedStatus(Event $event, EventData $data): EventStatus
    {
        if ($event->status !== EventStatus::Approved) {
            return EventStatus::Pending;
        }

        return $this->changesCriticalFields($event, $data)
            ? EventStatus::Pending
            : EventStatus::Approved;
    }

    private function changesCriticalFields(Event $event, EventData $data): bool
    {
        if (! $event->starts_at->equalTo($data->details->startsAt)) {
            return true;
        }

        if ($event->location !== $data->details->location) {
            return true;
        }

        return $event->whatsapp_number !== $data->contact->whatsappNumber;
    }

    public function join(User $user, Event $event): void
    {
        $event->participants()->syncWithoutDetaching([$user->id]);
    }

    public function leave(User $user, Event $event): void
    {
        $event->participants()->detach($user->id);
    }

    public function closePastApproved(): int
    {
        return Event::query()
            ->where('status', EventStatus::Approved->value)
            ->where('starts_at', '<=', now())
            ->update(['status' => EventStatus::Finished->value]);
    }

    /**
     * The organizer's own events, newest first.
     *
     * @return LengthAwarePaginator<int, Event>
     */
    public function forOrganizer(User $organizer): LengthAwarePaginator
    {
        return Event::query()
            ->where('organizer_id', $organizer->id)
            ->with(['reviews' => fn (HasMany $query): HasMany => $query->latest()->take(1)])
            ->withCount('participants')
            ->latest()
            ->paginate(10);
    }

    /**
     * Approved events for the public listing, soonest first.
     *
     * @return LengthAwarePaginator<int, Event>
     */
    public function publiclyListed(?string $search = null): LengthAwarePaginator
    {
        $keyword = trim($search ?? '');

        return Event::query()
            ->where('status', EventStatus::Approved->value)
            ->when($keyword !== '', fn ($query) => $query->where(function ($query) use ($keyword): void {
                $pattern = "%{$keyword}%";
                $query->where('title', 'like', $pattern)
                    ->orWhere('category', 'like', $pattern)
                    ->orWhere('description', 'like', $pattern)
                    ->orWhere('location', 'like', $pattern)
                    ->orWhere('city', 'like', $pattern)
                    ->orWhere('organizer_name', 'like', $pattern);
            }))
            ->withCount('participants')
            ->orderBy('starts_at')
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();
    }

    /**
     * Data for the event detail page. The participant list is only
     * loaded for the organizer, matching EventPolicy::viewParticipants.
     *
     * @return array{event: Event, participants: Collection<int, array{name: string}>, joined: bool, canJoin: bool, isOrganizer: bool, coordinates: array{lat: float, lng: float}|null}
     */
    public function detailFor(User $viewer, Event $event): array
    {
        $isOrganizer = $viewer->can('viewParticipants', $event);
        $event->loadCount('participants');

        return [
            'event' => $event,
            'participants' => $isOrganizer ? $this->participantNames($event) : new Collection,
            'joined' => $event->participants()->whereKey($viewer->id)->exists(),
            'canJoin' => $viewer->can('join', $event),
            'isOrganizer' => $isOrganizer,
            'coordinates' => $event->coordinates(),
        ];
    }

    /**
     * Only display names are exposed to the organizer (rule 3.4).
     *
     * @return Collection<int, array{name: string}>
     */
    private function participantNames(Event $event): Collection
    {
        return $event->participants()
            ->orderBy('users.name')
            ->get(['users.id', 'users.name'])
            ->map(fn (User $participant): array => ['name' => $participant->name])
            ->values();
    }

    /**
     * WhatsApp contact link for an approved event, or null when the
     * organizer did not consent to showing the number.
     */
    public function whatsappUrl(Event $event): ?string
    {
        if (! $event->contact_consent || $event->status !== EventStatus::Approved) {
            return null;
        }

        $number = preg_replace('/\D+/', '', $event->whatsapp_number) ?? '';

        if ($number === '') {
            return null;
        }

        $message = 'Halo, saya tertarik dengan acara '.$event->title.' di KITARA.';

        return 'https://wa.me/'.$number.'?text='.urlencode($message);
    }

    /**
     * Everything the event form needs, including the current selection
     * when editing an existing event.
     *
     * @return array{
     *     evidenceTypeOptions: array<string, string>,
     *     needTypeOptions: array<string, string>,
     *     selectedNeedTypes: list<string>,
     *     latestReviewNote: string|null
     * }
     */
    public function formOptions(?Event $event = null): array
    {
        return [
            'evidenceTypeOptions' => EvidenceType::options(),
            'needTypeOptions' => EventNeedType::options(),
            'selectedNeedTypes' => $event?->needs['types'] ?? [],
            'latestReviewNote' => $event?->reviews()->latest()->first()?->note,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(EventData $data): array
    {
        return [
            'title' => $data->details->title,
            'description' => $data->details->description,
            'starts_at' => $data->details->startsAt,
            'location' => $data->details->location,
            'is_online' => $data->details->isOnline,
            'needs' => [
                'types' => $data->needs->types,
                'notes' => $data->needs->notes,
            ],
            'fund_plan' => $data->needs->fundPlan,
            'organizer_name' => $data->contact->organizerName,
            'city' => $data->contact->city,
            'whatsapp_number' => $data->contact->whatsappNumber,
            'contact_consent' => $data->contact->contactConsent,
            'evidence_type' => $data->evidence->type,
            'evidence_url' => $data->evidence->type === EvidenceType::SocialLink
                ? $data->evidence->url
                : null,
        ];
    }

    private function updatedEvidencePath(Event $event, EventData $data, ?UploadedFile $evidenceFile): ?string
    {
        if ($evidenceFile !== null) {
            return $this->evidence->replace($event, $evidenceFile);
        }

        if ($data->evidence->type === EvidenceType::SocialLink) {
            $this->evidence->deletePath($event->evidence_path);

            return null;
        }

        return $event->evidence_path;
    }

    private function storedEvidencePath(EventData $data, ?UploadedFile $evidenceFile): ?string
    {
        if ($data->evidence->type === EvidenceType::SocialLink) {
            return null;
        }

        if ($evidenceFile === null) {
            throw new InvalidArgumentException('Bukti pendukung wajib diunggah.');
        }

        return $this->evidence->store($evidenceFile);
    }
}

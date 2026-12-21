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
use Illuminate\Http\UploadedFile;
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

    public function join(User $user, Event $event): void
    {
        $event->participants()->syncWithoutDetaching([$user->id]);
    }

    public function leave(User $user, Event $event): void
    {
        $event->participants()->detach($user->id);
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
            ->withCount('participants')
            ->latest()
            ->paginate(10);
    }

    /**
     * Everything the event form needs, including the current selection
     * when editing an existing event.
     *
     * @return array{
     *     evidenceTypeOptions: array<string, string>,
     *     needTypeOptions: array<string, string>,
     *     selectedNeedTypes: list<string>
     * }
     */
    public function formOptions(?Event $event = null): array
    {
        return [
            'evidenceTypeOptions' => EvidenceType::options(),
            'needTypeOptions' => EventNeedType::options(),
            'selectedNeedTypes' => $event?->needs['types'] ?? [],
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

<?php

declare(strict_types=1);

namespace App\Services\Events;

use App\Data\Events\EventData;
use App\Enums\EvidenceType;
use App\Models\Event;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;

final class EventPayloadService
{
    public function __construct(
        private EvidenceStorageService $evidence,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function attributes(EventData $data): array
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

    public function storedEvidencePath(EventData $data, ?UploadedFile $evidenceFile): ?string
    {
        if ($data->evidence->type === EvidenceType::SocialLink) {
            return null;
        }

        if ($evidenceFile === null) {
            throw new InvalidArgumentException('Bukti pendukung wajib diunggah.');
        }

        return $this->evidence->store($evidenceFile);
    }

    public function updatedEvidencePath(Event $event, EventData $data, ?UploadedFile $evidenceFile): ?string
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
}

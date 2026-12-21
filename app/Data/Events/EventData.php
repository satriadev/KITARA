<?php

declare(strict_types=1);

namespace App\Data\Events;

use App\Enums\EvidenceType;

readonly class EventData
{
    public function __construct(
        public EventDetailsData $details,
        public EventNeedsData $needs,
        public EventContactData $contact,
        public EventEvidenceData $evidence,
    ) {}

    /**
     * Build the DTO from validated event form input.
     *
     * @param  array<string, mixed>  $validated
     */
    public static function fromValidated(array $validated): self
    {
        return new self(
            details: new EventDetailsData(
                title: (string) $validated['title'],
                description: (string) $validated['description'],
                startsAt: (string) $validated['starts_at'],
                location: isset($validated['location']) ? (string) $validated['location'] : null,
                isOnline: (bool) $validated['is_online'],
            ),
            needs: new EventNeedsData(
                types: self::stringList($validated, 'needs_types'),
                notes: (string) $validated['needs_notes'],
                fundPlan: isset($validated['fund_plan']) ? (string) $validated['fund_plan'] : null,
            ),
            contact: new EventContactData(
                organizerName: (string) $validated['organizer_name'],
                city: (string) $validated['city'],
                whatsappNumber: (string) $validated['whatsapp_number'],
                contactConsent: (bool) $validated['contact_consent'],
            ),
            evidence: new EventEvidenceData(
                type: EvidenceType::from((string) $validated['evidence_type']),
                url: isset($validated['evidence_url']) ? (string) $validated['evidence_url'] : null,
            ),
        );
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return list<string>
     */
    private static function stringList(array $validated, string $key): array
    {
        $values = $validated[$key] ?? [];

        if (! is_array($values)) {
            return [];
        }

        return collect($values)
            ->map(static fn (mixed $value): string => (string) $value)
            ->values()
            ->all();
    }
}

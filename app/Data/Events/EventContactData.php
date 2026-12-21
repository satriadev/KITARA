<?php

declare(strict_types=1);

namespace App\Data\Events;

readonly class EventContactData
{
    public function __construct(
        public string $organizerName,
        public string $city,
        public string $whatsappNumber,
        public bool $contactConsent,
    ) {}
}

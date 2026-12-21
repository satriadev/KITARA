<?php

declare(strict_types=1);

namespace App\Data\Events;

readonly class EventDetailsData
{
    public function __construct(
        public string $title,
        public string $description,
        public string $startsAt,
        public ?string $location,
        public bool $isOnline,
    ) {}
}

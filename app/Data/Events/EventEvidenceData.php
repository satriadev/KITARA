<?php

declare(strict_types=1);

namespace App\Data\Events;

use App\Enums\EvidenceType;

readonly class EventEvidenceData
{
    public function __construct(
        public EvidenceType $type,
        public ?string $url,
    ) {}
}

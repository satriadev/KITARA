<?php

declare(strict_types=1);

namespace App\Data\Events;

readonly class EventNeedsData
{
    /**
     * @param  list<string>  $types
     */
    public function __construct(
        public array $types,
        public string $notes,
        public ?string $fundPlan,
    ) {}
}

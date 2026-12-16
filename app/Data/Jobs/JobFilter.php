<?php

declare(strict_types=1);

namespace App\Data\Jobs;

use App\Enums\MatchScope;
use App\Enums\WorkType;

readonly class JobFilter
{
    /**
     * @param  list<int>  $accommodationIds
     */
    public function __construct(
        public ?string $keyword,
        public ?WorkType $workType,
        public array $accommodationIds,
        public int $page,
        public MatchScope $matchScope = MatchScope::Matched,
    ) {}
}

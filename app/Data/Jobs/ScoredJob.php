<?php

declare(strict_types=1);

namespace App\Data\Jobs;

use App\Data\Matching\MatchResult;
use App\Models\Job;

readonly class ScoredJob
{
    public function __construct(
        public Job $job,
        public ?MatchResult $match,
    ) {}
}

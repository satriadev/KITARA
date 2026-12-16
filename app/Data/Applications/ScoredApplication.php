<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\Matching\MatchResult;
use App\Models\Application;

readonly class ScoredApplication
{
    public function __construct(
        public Application $application,
        public MatchResult $match,
    ) {}
}

<?php

declare(strict_types=1);

namespace App\Data\Jobs;

use App\Enums\WorkType;

readonly class JobDetailsData
{
    public function __construct(
        public string $title,
        public string $description,
        public string $location,
        public WorkType $workType,
    ) {}
}

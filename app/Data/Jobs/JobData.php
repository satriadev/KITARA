<?php

declare(strict_types=1);

namespace App\Data\Jobs;

readonly class JobData
{
    public function __construct(
        public JobDetailsData $details,
        public JobTermsData $terms,
    ) {}
}

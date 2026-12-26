<?php

declare(strict_types=1);

namespace App\Data\Jobs;

use App\Enums\ApplicationStatus;
use App\Enums\JobStatus;

readonly class EmployerJobSummary
{
    /**
     * @param  array<string, int>  $countsByStatus
     * @param  array<string, int>  $applicantCountsByStatus
     */
    public function __construct(
        public int $total,
        public array $countsByStatus,
        public array $applicantCountsByStatus,
    ) {}

    public function countFor(JobStatus $status): int
    {
        return $this->countsByStatus[$status->value] ?? 0;
    }

    public function applicantsFor(ApplicationStatus $status): int
    {
        return $this->applicantCountsByStatus[$status->value] ?? 0;
    }

    public function totalApplications(): int
    {
        return array_sum($this->applicantCountsByStatus);
    }

    public function newApplications(): int
    {
        return $this->applicantsFor(ApplicationStatus::Submitted);
    }
}

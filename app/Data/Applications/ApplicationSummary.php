<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Enums\ApplicationStatus;

readonly class ApplicationSummary
{
    /**
     * @param  array<string, int>  $countsByStatus
     */
    public function __construct(
        public int $total,
        public array $countsByStatus,
    ) {}

    public function countFor(ApplicationStatus $status): int
    {
        return $this->countsByStatus[$status->value] ?? 0;
    }

    public function inProgress(): int
    {
        return $this->countFor(ApplicationStatus::Submitted)
            + $this->countFor(ApplicationStatus::Reviewed);
    }
}

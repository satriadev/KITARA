<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Enums\Role;

readonly class DashboardSummary
{
    /**
     * @param  list<array{role: Role, total: int}>  $userCounts
     */
    public function __construct(
        public int $pendingJobs,
        public array $userCounts,
        public int $pendingEvents = 0,
        public int $openReports = 0,
    ) {}
}

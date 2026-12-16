<?php

declare(strict_types=1);

namespace App\Services\Admin;

use App\Data\Admin\DashboardSummary;
use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\Job;
use App\Models\User;

class DashboardService
{
    public function summary(): DashboardSummary
    {
        return new DashboardSummary(
            pendingJobs: Job::query()
                ->where('status', JobStatus::Pending->value)
                ->count(),
            userCounts: $this->userCounts(),
        );
    }

    /**
     * @return list<array{role: Role, total: int}>
     */
    private function userCounts(): array
    {
        $counts = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        $result = [];

        foreach (Role::cases() as $role) {
            $result[] = [
                'role' => $role,
                'total' => (int) ($counts[$role->value] ?? 0),
            ];
        }

        return $result;
    }
}

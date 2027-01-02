<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\ContentReportStatus;
use App\Enums\Role;
use App\Models\ContentReport;
use App\Models\User;

class ContentReportPolicy
{
    public function create(User $user): bool
    {
        return true;
    }

    public function moderate(User $user, ContentReport $report): bool
    {
        return $user->role === Role::Admin
            && $report->status === ContentReportStatus::Open;
    }
}

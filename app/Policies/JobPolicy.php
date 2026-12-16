<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\Job;
use App\Models\User;

class JobPolicy
{
    public function view(User $user, Job $job): bool
    {
        return $job->employer_id === $user->id
            || $job->status === JobStatus::Approved;
    }

    public function create(User $user): bool
    {
        return $user->role === Role::Employer;
    }

    public function update(User $user, Job $job): bool
    {
        return $job->employer_id === $user->id
            && $job->status !== JobStatus::Closed;
    }

    public function delete(User $user, Job $job): bool
    {
        return $job->employer_id === $user->id;
    }

    public function moderate(User $user, Job $job): bool
    {
        return $user->role === Role::Admin
            && $job->status === JobStatus::Pending;
    }

    public function viewApplications(User $user, Job $job): bool
    {
        return $user->role === Role::Employer
            && $job->employer_id === $user->id;
    }
}

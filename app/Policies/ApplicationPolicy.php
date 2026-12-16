<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\Application;
use App\Models\Job;
use App\Models\User;

class ApplicationPolicy
{
    public function apply(User $user, Job $job): bool
    {
        return $user->role === Role::Applicant
            && $job->status === JobStatus::Approved;
    }

    public function viewForJob(User $user, Job $job): bool
    {
        return $user->role === Role::Employer
            && $job->employer_id === $user->id;
    }

    public function updateStatus(User $user, Application $application): bool
    {
        $application->loadMissing('job');

        return $user->role === Role::Employer
            && $application->job->employer_id === $user->id;
    }
}

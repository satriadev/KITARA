<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\Job;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class JobPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Job $job): bool|Response
    {
        if ($job->employer_id === $user->id || $user->role === Role::Admin) {
            return true;
        }

        if ($job->status !== JobStatus::Approved) {
            return Response::denyAsNotFound();
        }

        if ($job->deadline_at !== null && $job->deadline_at->isPast()) {
            return Response::denyAsNotFound();
        }

        return true;
    }

    public function create(User $user): bool
    {
        return $user->role === Role::Employer;
    }

    public function update(User $user, Job $job): bool|Response
    {
        if ($job->employer_id !== $user->id) {
            return Response::denyAsNotFound();
        }

        return $user->role === Role::Employer && $job->status !== JobStatus::Closed;
    }

    public function close(User $user, Job $job): bool|Response
    {
        if ($job->employer_id !== $user->id) {
            return Response::denyAsNotFound();
        }

        return $user->role === Role::Employer && $job->status !== JobStatus::Closed;
    }

    public function delete(User $user, Job $job): bool|Response
    {
        if ($job->employer_id !== $user->id) {
            return Response::denyAsNotFound();
        }

        return $user->role === Role::Employer;
    }

    public function moderate(User $user, Job $job): bool
    {
        return $user->role === Role::Admin
            && $job->status === JobStatus::Pending;
    }

    public function viewApplicants(User $user, Job $job): bool|Response
    {
        if ($job->employer_id !== $user->id) {
            return Response::denyAsNotFound();
        }

        return $user->role === Role::Employer;
    }
}

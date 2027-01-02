<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === Role::Applicant;
    }

    public function view(User $user, Application $application): bool|Response
    {
        return $application->user_id === $user->id
            ? true
            : Response::denyAsNotFound();
    }

    public function create(User $user, Job $job): bool
    {
        if ($user->role !== Role::Applicant || $job->status !== JobStatus::Approved) {
            return false;
        }

        if ($job->deadline_at !== null && $job->deadline_at->isPast()) {
            return false;
        }

        return ! $job->applications()->where('user_id', $user->id)->exists();
    }

    public function updateStatus(User $user, Application $application): bool|Response
    {
        $application->loadMissing('job');

        if ($application->job->employer_id !== $user->id) {
            return Response::denyAsNotFound();
        }

        return $user->role === Role::Employer;
    }
}

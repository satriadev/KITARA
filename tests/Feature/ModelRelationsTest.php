<?php

declare(strict_types=1);

use App\Enums\ApplicationStatus;
use App\Enums\DisabilityType;
use App\Enums\JobStatus;
use App\Enums\Role;
use App\Enums\SkillType;
use App\Models\Accommodation;
use App\Models\Application;
use App\Models\Job;
use App\Models\OtpCode;
use App\Models\Skill;
use App\Models\User;

it('casts user role and disability type to enums', function () {
    $user = User::factory()->applicant(DisabilityType::Deaf)->create();

    expect($user->role)->toBe(Role::Applicant)
        ->and($user->disability_type)->toBe(DisabilityType::Deaf);
});

it('links users to skills and otp codes', function () {
    $user = User::factory()->create();
    $skill = Skill::factory()->create();
    $user->skills()->attach($skill);
    $otp = OtpCode::factory()->for($user)->create();
    $otp->load('user');

    expect($user->skills()->first()?->is($skill))->toBeTrue()
        ->and($user->otpCodes()->first()?->is($otp))->toBeTrue()
        ->and($otp->user->is($user))->toBeTrue();
});

it('links jobs to their employer, reviewer, skills, accommodations, and applications', function () {
    $employer = User::factory()->employer()->create();
    $admin = User::factory()->admin()->create();
    $applicant = User::factory()->applicant()->create();
    $job = Job::factory()->create([
        'employer_id' => $employer->id,
        'status' => JobStatus::Approved,
        'reviewed_by' => $admin->id,
        'reviewed_at' => now(),
    ]);

    $required = Skill::factory()->create();
    $optional = Skill::factory()->create();
    $job->skills()->attach($required, ['type' => SkillType::Required->value]);
    $job->skills()->attach($optional, ['type' => SkillType::Optional->value]);

    $accommodation = Accommodation::factory()->create();
    $job->accommodations()->attach($accommodation);

    $application = Application::factory()->create([
        'job_id' => $job->id,
        'user_id' => $applicant->id,
    ]);

    $job->load('employer', 'reviewer', 'skills', 'accommodations', 'applications');
    $application->load('job', 'user');

    expect($job->status)->toBe(JobStatus::Approved)
        ->and($job->employer->is($employer))->toBeTrue()
        ->and($job->reviewer->is($admin))->toBeTrue()
        ->and($job->skills)->toHaveCount(2)
        ->and($job->skills->pluck('pivot.type')->all())
        ->toContain(SkillType::Required->value)
        ->toContain(SkillType::Optional->value)
        ->and($job->accommodations->first()?->is($accommodation))->toBeTrue()
        ->and($job->applications->first()?->is($application))->toBeTrue()
        ->and($application->status)->toBe(ApplicationStatus::Submitted)
        ->and($application->job->is($job))->toBeTrue()
        ->and($application->user->is($applicant))->toBeTrue();
});

it('links users to jobs they own and applications they submitted', function () {
    $employer = User::factory()->employer()->create();
    $applicant = User::factory()->applicant()->create();
    $job = Job::factory()->create(['employer_id' => $employer->id]);
    $application = Application::factory()->create([
        'job_id' => $job->id,
        'user_id' => $applicant->id,
    ]);

    expect($employer->jobs()->first()?->is($job))->toBeTrue()
        ->and($applicant->applications()->first()?->is($application))->toBeTrue();
});

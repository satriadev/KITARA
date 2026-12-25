<?php

declare(strict_types=1);

use App\Enums\DisabilityType;
use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\Accommodation;
use App\Models\Job;
use App\Models\QuizQuestion;
use App\Models\SignLesson;
use App\Models\Skill;
use App\Models\Training;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('seeds skills, accommodations, demo accounts, and sample jobs', function () {
    $this->seed();

    expect(Training::query()->count())->toBe(16)
        ->and(SignLesson::query()->count())->toBe(7)
        ->and(QuizQuestion::query()->count())->toBe(31)
        ->and(Skill::query()->count())->toBe(30)
        ->and(Accommodation::query()->count())->toBe(8)
        ->and(User::query()->count())->toBe(7)
        ->and(Job::query()->count())->toBe(5)
        ->and(Job::query()->where('status', JobStatus::Approved)->count())->toBe(4)
        ->and(Job::query()->where('status', JobStatus::Pending)->count())->toBe(1);

    $admin = User::query()->where('email', 'admin@kitara.test')->firstOrFail();
    $deafApplicant = User::query()->where('email', 'applicant.deaf@kitara.test')->firstOrFail();
    $volunteer = User::query()->where('email', 'volunteer@kitara.test')->firstOrFail();

    expect($admin->role)->toBe(Role::Admin)
        ->and($admin->disability_type)->toBeNull()
        ->and($deafApplicant->role)->toBe(Role::Applicant)
        ->and($deafApplicant->disability_type)->toBe(DisabilityType::Deaf)
        ->and($volunteer->role)->toBe(Role::General)
        ->and(Hash::check('password', $deafApplicant->password))->toBeTrue();

    $job = Job::query()->with('skills', 'accommodations')->where('title', 'Staf Administrasi')->firstOrFail();

    expect($job->skills)->toHaveCount(3)
        ->and($job->accommodations)->toHaveCount(2);
});

it('can run the seeders more than once without duplicating data', function () {
    $this->seed();
    $this->seed();

    expect(Skill::query()->count())->toBe(30)
        ->and(Training::query()->count())->toBe(16)
        ->and(SignLesson::query()->count())->toBe(7)
        ->and(QuizQuestion::query()->count())->toBe(31)
        ->and(Accommodation::query()->count())->toBe(8)
        ->and(User::query()->count())->toBe(7)
        ->and(Job::query()->count())->toBe(5);
});

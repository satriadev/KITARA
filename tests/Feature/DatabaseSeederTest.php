<?php

declare(strict_types=1);

use App\Enums\DisabilityType;
use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\Accommodation;
use App\Models\Application;
use App\Models\Comment;
use App\Models\ContentReport;
use App\Models\Event;
use App\Models\Job;
use App\Models\Post;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\SignLesson;
use App\Models\Skill;
use App\Models\Training;
use App\Models\TrainingProgress;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('seeds rich demo data with complete user profiles and applicant skills', function () {
    $this->seed();

    expect(Training::query()->count())->toBe(16)
        ->and(SignLesson::query()->count())->toBe(7)
        ->and(QuizQuestion::query()->count())->toBe(31)
        ->and(Skill::query()->count())->toBe(30)
        ->and(Accommodation::query()->count())->toBe(8)
        ->and(User::query()->count())->toBe(10)
        ->and(Job::query()->count())->toBe(15)
        ->and(Job::query()->where('status', JobStatus::Approved)->count())->toBe(11)
        ->and(Job::query()->where('status', JobStatus::Pending)->count())->toBe(2)
        ->and(Job::query()->where('status', JobStatus::Rejected)->count())->toBe(1)
        ->and(Job::query()->where('status', JobStatus::Closed)->count())->toBe(1)
        ->and(Application::query()->count())->toBe(10)
        ->and(Event::query()->count())->toBe(14)
        ->and(Post::query()->count())->toBe(12)
        ->and(Comment::query()->count())->toBe(18)
        ->and(ContentReport::query()->count())->toBe(5)
        ->and(TrainingProgress::query()->count())->toBe(6)
        ->and(QuizAttempt::query()->count())->toBe(5);

    $users = User::query()->with('skills')->get();
    foreach ($users as $user) {
        expect($user->phone)->not->toBeNull()
            ->and($user->bio)->not->toBeNull()
            ->and($user->email_verified_at)->not->toBeNull();
    }

    $admin = User::query()->where('email', 'admin@kitara.test')->firstOrFail();
    $deafApplicant = User::query()->with('skills')->where('email', 'rina@kitara.test')->firstOrFail();
    $physicalApplicant = User::query()->with('skills')->where('email', 'budi@kitara.test')->firstOrFail();
    $speechApplicant = User::query()->with('skills')->where('email', 'sari@kitara.test')->firstOrFail();
    $volunteer = User::query()->where('email', 'dewi@kitara.test')->firstOrFail();

    expect($admin->role)->toBe(Role::Admin)
        ->and($admin->disability_type)->toBeNull()
        ->and($deafApplicant->role)->toBe(Role::Applicant)
        ->and($deafApplicant->disability_type)->toBe(DisabilityType::Deaf)
        ->and($deafApplicant->skills)->toHaveCount(9)
        ->and($physicalApplicant->disability_type)->toBe(DisabilityType::Physical)
        ->and($physicalApplicant->skills)->toHaveCount(8)
        ->and($speechApplicant->disability_type)->toBe(DisabilityType::SpeechImpaired)
        ->and($speechApplicant->skills)->toHaveCount(9)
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
        ->and(User::query()->count())->toBe(10)
        ->and(Job::query()->count())->toBe(15)
        ->and(Application::query()->count())->toBe(10)
        ->and(Event::query()->count())->toBe(14)
        ->and(Post::query()->count())->toBe(12)
        ->and(Comment::query()->count())->toBe(18)
        ->and(ContentReport::query()->count())->toBe(5)
        ->and(TrainingProgress::query()->count())->toBe(6)
        ->and(QuizAttempt::query()->count())->toBe(5);
});

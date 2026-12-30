<?php

declare(strict_types=1);

use App\Enums\Role;
use App\Models\Event;
use App\Models\Job;
use App\Models\SignLesson;
use App\Models\Training;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function userForRole(Role $role, bool $verified = true): User
{
    $factory = match ($role) {
        Role::Applicant => User::factory()->applicant(),
        Role::General => User::factory()->general(),
        Role::Employer => User::factory()->employer(),
        Role::Admin => User::factory()->admin(),
    };

    return $verified ? $factory->create() : $factory->unverified()->create();
}

it('allows every verified role to read general feature pages', function (Role $role) {
    $user = userForRole($role);
    $job = Job::factory()->approved()->create();
    $training = Training::factory()->create();
    $lesson = SignLesson::factory()->create();
    $event = Event::factory()->approved()->create();

    $this->actingAs($user)->get(route('jobs.index'))->assertOk();
    $this->actingAs($user)->get(route('jobs.show', $job))->assertOk();
    $this->actingAs($user)->get(route('trainings.index'))->assertOk();
    $this->actingAs($user)->get(route('trainings.show', $training))->assertOk();
    $this->actingAs($user)->get(route('sign-lessons.index'))->assertOk();
    $this->actingAs($user)->get(route('sign-lessons.show', $lesson))->assertOk();
    $this->actingAs($user)->get(route('community.index'))->assertOk();
    $this->actingAs($user)->get(route('events.index'))->assertOk();
    $this->actingAs($user)->get(route('events.show', $event))->assertOk();
    $this->actingAs($user)->get(route('profile.edit'))->assertOk();
})->with([Role::Applicant, Role::General, Role::Employer, Role::Admin]);

it('serves public routes to guests and redirects guests from protected routes', function () {
    $publicGetRoutes = ['home', 'about', 'privacy', 'terms', 'login', 'register'];

    foreach ($publicGetRoutes as $routeName) {
        $this->get(route($routeName))->assertOk();
    }

    $protectedRoutes = [
        route('jobs.index'),
        route('trainings.index'),
        route('sign-lessons.index'),
        route('community.index'),
        route('events.index'),
        route('profile.edit'),
        route('applications.index'),
        route('employer.jobs.index'),
        route('events.mine'),
        route('admin.dashboard'),
    ];

    foreach ($protectedRoutes as $url) {
        $this->get($url)->assertRedirect(route('login'));
    }
});

it('redirects unverified users to the otp notice on protected routes', function () {
    $unverified = userForRole(Role::Applicant, verified: false);

    $protectedRoutes = [
        route('jobs.index'),
        route('trainings.index'),
        route('sign-lessons.index'),
        route('community.index'),
        route('events.index'),
        route('profile.edit'),
        route('admin.dashboard'),
    ];

    foreach ($protectedRoutes as $url) {
        $this->actingAs($unverified)->get($url)->assertRedirect(route('otp.notice'));
    }

    $this->actingAs($unverified)->get(route('otp.notice'))->assertOk();
});

it('enforces write actions strictly per role', function (Role $role) {
    Storage::fake('verification');
    $user = userForRole($role);
    $job = Job::factory()->approved()->create();
    $training = Training::factory()->create();
    $lesson = SignLesson::factory()->create();
    $lesson->questions()->create([
        'question' => 'Apa arti isyarat ini?',
        'options' => ['Halo', 'Maaf'],
        'correct_index' => 0,
        'explanation' => 'Salam pembuka.',
    ]);

    $applyResponse = $this->actingAs($user)->post(route('jobs.apply', $job), ['message' => 'Siap.']);
    $role === Role::Applicant ? $applyResponse->assertRedirect() : $applyResponse->assertForbidden();

    $jobIndexResponse = $this->actingAs($user)->get(route('employer.jobs.index'));
    $role === Role::Employer ? $jobIndexResponse->assertOk() : $jobIndexResponse->assertForbidden();

    $eventMineResponse = $this->actingAs($user)->get(route('events.mine'));
    $role === Role::General ? $eventMineResponse->assertOk() : $eventMineResponse->assertForbidden();

    $eventStoreResponse = $this->actingAs($user)->post(route('events.store'), [
        'title' => 'Acara Uji',
        'description' => 'Deskripsi acara uji.',
        'starts_at' => now()->addDays(10)->format('Y-m-d\TH:i'),
        'location' => 'Jakarta',
        'needs_types' => ['volunteer'],
        'organizer_name' => 'Komunitas Uji',
        'city' => 'Jakarta',
        'whatsapp_number' => '6281234567890',
        'contact_consent' => '1',
        'evidence_type' => 'identity_card',
        'evidence_file' => UploadedFile::fake()->create('id.pdf', 100, 'application/pdf'),
    ]);
    $role === Role::General ? $eventStoreResponse->assertRedirect() : $eventStoreResponse->assertForbidden();

    $adminResponse = $this->actingAs($user)->get(route('admin.dashboard'));
    $role === Role::Admin ? $adminResponse->assertOk() : $adminResponse->assertForbidden();

    $trainingStepResponse = $this->actingAs($user)->post(route('trainings.steps.store', $training), ['step' => 1]);
    $role === Role::Admin ? $trainingStepResponse->assertForbidden() : $trainingStepResponse->assertRedirect();

    $quizResponse = $this->actingAs($user)->post(route('sign-lessons.quiz.store', $lesson), ['answers' => [0]]);
    $role === Role::Admin ? $quizResponse->assertForbidden() : $quizResponse->assertRedirect();
})->with([Role::Applicant, Role::General, Role::Employer, Role::Admin]);

it('hides match data from non-applicants and shows the applicant-only notice on job detail', function (Role $role) {
    $user = userForRole($role);
    $job = Job::factory()->approved()->create(['title' => 'Pekerjaan Inklusif']);

    $this->actingAs($user)
        ->get(route('jobs.index'))
        ->assertOk()
        ->assertSee('Pekerjaan Inklusif')
        ->assertDontSee('Kecocokan')
        ->assertDontSee('Hanya yang cocok');

    $this->actingAs($user)
        ->get(route('jobs.show', $job))
        ->assertOk()
        ->assertSee('Hanya akun pelamar yang dapat melamar.')
        ->assertDontSee('Kecocokan')
        ->assertDontSee('Kirim Lamaran');
})->with([Role::General, Role::Employer, Role::Admin]);

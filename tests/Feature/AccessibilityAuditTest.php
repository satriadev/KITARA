<?php

declare(strict_types=1);

use App\Models\Job;
use App\Models\Training;
use App\Models\User;
use Illuminate\Testing\TestResponse;

function expectOneHeadingAndLandmarks(TestResponse $response): void
{
    $html = (string) $response->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and($html)->toContain('lang="id"')
        ->and($html)->toContain('href="#main-content"')
        ->and($html)->toContain('Lewati ke konten utama');
}

it('keeps one h1, Indonesian lang, and a skip link on key pages', function () {
    $applicant = User::factory()->applicant()->create();
    $employer = User::factory()->employer()->create();
    $job = Job::factory()->approved()->create(['employer_id' => $employer->id]);
    $training = Training::factory()->create();

    expectOneHeadingAndLandmarks($this->get('/'));
    expectOneHeadingAndLandmarks($this->get(route('login')));

    $this->actingAs($applicant);
    expectOneHeadingAndLandmarks($this->get(route('jobs.index')));
    expectOneHeadingAndLandmarks($this->get(route('jobs.show', $job)));
    expectOneHeadingAndLandmarks($this->get(route('trainings.index')));
    expectOneHeadingAndLandmarks($this->get(route('trainings.show', $training)));
});

it('renders Indonesian dates on the job detail', function () {
    $applicant = User::factory()->applicant()->create();
    $employer = User::factory()->employer()->create();
    $job = Job::factory()->approved()->create([
        'employer_id' => $employer->id,
        'deadline_at' => '2026-12-25',
    ]);

    $this->actingAs($applicant)
        ->get(route('jobs.show', $job))
        ->assertOk()
        ->assertSee('25 Des 2026');
});

it('labels the login and interview practice fields', function () {
    $applicant = User::factory()->applicant()->create();
    $practice = Training::factory()->create(['slug' => 'penyusunan-jawaban-wawancara']);

    $this->get(route('login'))
        ->assertOk()
        ->assertSee('<label for="email"', false)
        ->assertSee('<label for="password"', false);

    $this->actingAs($applicant)
        ->get(route('trainings.show', $practice))
        ->assertOk()
        ->assertSee('<label for="interview-question"', false)
        ->assertSee('<label for="interview-answer"', false);

    $this->actingAs($applicant)
        ->get(route('trainings.index'))
        ->assertOk()
        ->assertSee('aria-label="Progres modul', false);
});

it('keeps a visible focus style in the stylesheet', function () {
    $css = (string) file_get_contents(resource_path('css/app.css'));

    expect($css)->toContain(':focus-visible')
        ->and($css)->toContain('outline: 3px solid');
});

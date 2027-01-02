<?php

declare(strict_types=1);

use App\Enums\SkillType;
use App\Models\Job;
use App\Models\Skill;
use App\Models\Training;
use App\Models\TrainingProgress;
use App\Models\User;

it('shows the training list with each module progress to applicants', function () {
    $applicant = User::factory()->applicant()->create();
    $training = Training::factory()->create(['title' => 'Modul Excel Dasar']);
    TrainingProgress::factory()->create([
        'user_id' => $applicant->id,
        'training_id' => $training->id,
        'completed_steps' => [1],
    ]);

    $this->actingAs($applicant)
        ->get(route('trainings.index'))
        ->assertOk()
        ->assertSee('Pelatihan')
        ->assertSee('Modul Excel Dasar')
        ->assertSee('1 dari 2 langkah selesai');
});

it('shows the ordered steps and lets the applicant mark a step done', function () {
    $applicant = User::factory()->applicant()->create();
    $training = Training::factory()->create([
        'steps' => [
            ['title' => 'Pertama', 'body' => 'Isi langkah pertama'],
            ['title' => 'Kedua', 'body' => 'Isi langkah kedua'],
        ],
    ]);

    $this->actingAs($applicant)
        ->get(route('trainings.show', $training))
        ->assertOk()
        ->assertSee('Langkah 1: Pertama')
        ->assertSee('Isi langkah pertama')
        ->assertSee('Tandai langkah selesai');

    $this->actingAs($applicant)
        ->post(route('trainings.steps.store', $training), ['step' => 1])
        ->assertRedirect(route('trainings.show', $training))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success');

    expect(TrainingProgress::query()->first()?->completed_steps)->toBe([1]);

    $this->actingAs($applicant)
        ->post(route('trainings.steps.store', $training), ['step' => 2])
        ->assertRedirect(route('trainings.show', $training));

    $progress = TrainingProgress::query()->first();

    expect($progress?->completed_steps)->toBe([1, 2])
        ->and($progress?->completed_at)->not->toBeNull();
});

it('rejects a step number outside the module over HTTP', function () {
    $applicant = User::factory()->applicant()->create();
    $training = Training::factory()->create();

    $this->actingAs($applicant)
        ->post(route('trainings.steps.store', $training), ['step' => 99])
        ->assertSessionHasErrors('step');

    expect(TrainingProgress::query()->count())->toBe(0);
});

it('allows verified users to read trainings while redirecting guests and blocking admin progress', function () {
    $training = Training::factory()->create();

    $this->get(route('trainings.index'))->assertRedirect(route('login'));

    $this->actingAs(User::factory()->general()->create())
        ->get(route('trainings.index'))
        ->assertOk();

    $this->actingAs(User::factory()->employer()->create())
        ->get(route('trainings.show', $training))
        ->assertOk();

    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)
        ->get(route('trainings.index'))
        ->assertOk()
        ->assertSee('Mode baca saja');

    $this->actingAs($admin)
        ->post(route('trainings.steps.store', $training), ['step' => 1])
        ->assertForbidden();
});

it('suggests trainings for missing skills on the job detail page', function () {
    $applicant = User::factory()->applicant()->create();
    $employer = User::factory()->employer()->create();
    $excel = Skill::factory()->create(['name' => 'Microsoft Excel']);

    $job = Job::factory()->approved()->create(['employer_id' => $employer->id]);
    $job->skills()->attach($excel, ['type' => SkillType::Required->value]);

    $training = Training::factory()->create(['title' => 'Belajar Excel untuk Administrasi']);
    $training->skills()->attach($excel);

    $this->actingAs($applicant)
        ->get(route('jobs.show', $job))
        ->assertOk()
        ->assertSee('Pelatihan yang disarankan')
        ->assertSee('Belajar Excel untuk Administrasi')
        ->assertSee('Membantu keahlian: Microsoft Excel');
});

it('hides training suggestions when the applicant already matches every skill', function () {
    $applicant = User::factory()->applicant()->create();
    $employer = User::factory()->employer()->create();
    $excel = Skill::factory()->create(['name' => 'Microsoft Excel']);
    $applicant->skills()->attach($excel);

    $job = Job::factory()->approved()->create(['employer_id' => $employer->id]);
    $job->skills()->attach($excel, ['type' => SkillType::Required->value]);

    $training = Training::factory()->create(['title' => 'Belajar Excel untuk Administrasi']);
    $training->skills()->attach($excel);

    $this->actingAs($applicant)
        ->get(route('jobs.show', $job))
        ->assertOk()
        ->assertDontSee('Pelatihan yang disarankan');
});

it('shows the interview answer practice only on the answer building module', function () {
    $applicant = User::factory()->applicant()->create();
    $practice = Training::factory()->create(['slug' => 'penyusunan-jawaban-wawancara']);
    $other = Training::factory()->create(['slug' => 'modul-lainnya']);

    $this->actingAs($applicant)
        ->get(route('trainings.show', $practice))
        ->assertOk()
        ->assertSee('Latihan menyusun jawaban wawancara')
        ->assertSee('Pertanyaan umum')
        ->assertSee('Jawaban Anda')
        ->assertSee('tidak disimpan di server');

    $this->actingAs($applicant)
        ->get(route('trainings.show', $other))
        ->assertOk()
        ->assertDontSee('Latihan menyusun jawaban wawancara');
});

it('offers a read-aloud button on training steps and the job description', function () {
    $applicant = User::factory()->applicant()->create();
    $training = Training::factory()->create();

    $this->actingAs($applicant)
        ->get(route('trainings.show', $training))
        ->assertOk()
        ->assertSee('Bacakan')
        ->assertSee('data-speak-target="step-body-1"', false)
        ->assertSee('data-speak-target="step-body-2"', false);

    $employer = User::factory()->employer()->create();
    $job = Job::factory()->approved()->create(['employer_id' => $employer->id]);

    $this->actingAs($applicant)
        ->get(route('jobs.show', $job))
        ->assertOk()
        ->assertSee('Bacakan')
        ->assertSee('data-speak-target="job-description"', false)
        ->assertSee('id="job-description"', false);
});

<?php

declare(strict_types=1);

use App\Enums\ApplicationStatus;
use App\Enums\JobStatus;
use App\Enums\SkillType;
use App\Models\Application;
use App\Models\Job;
use App\Models\Skill;
use App\Models\User;
use App\Services\Applications\ApplicationService;

it('applies once to an approved unexpired job with an optional message', function () {
    $applicant = User::factory()->applicant()->create();
    $employer = User::factory()->employer()->create();
    $job = Job::factory()->approved()->create([
        'employer_id' => $employer->id,
        'deadline_at' => now()->addDays(7),
    ]);

    $application = app(ApplicationService::class)->apply(
        $applicant,
        $job,
        '  Saya siap untuk bergabung.  ',
    );

    expect($application->status)->toBe(ApplicationStatus::Submitted)
        ->and($application->message)->toBe('Saya siap untuk bergabung.')
        ->and($application->job_id)->toBe($job->id)
        ->and($application->user_id)->toBe($applicant->id);
});

it('rejects duplicate application, pending job, expired job, and non-applicant', function () {
    $applicant = User::factory()->applicant()->create();
    $employer = User::factory()->employer()->create();

    $approved = Job::factory()->approved()->create([
        'employer_id' => $employer->id,
        'deadline_at' => now()->addDay(),
    ]);
    app(ApplicationService::class)->apply($applicant, $approved);

    app(ApplicationService::class)->apply($applicant, $approved);
})->throws(InvalidArgumentException::class);

it('rejects pending and expired jobs and non-applicant roles', function () {
    $applicant = User::factory()->applicant()->create();
    $employer = User::factory()->employer()->create();
    $pending = Job::factory()->create([
        'employer_id' => $employer->id,
        'status' => JobStatus::Pending,
    ]);

    app(ApplicationService::class)->apply($applicant, $pending);
})->throws(InvalidArgumentException::class);

it('rejects an expired job through the service', function () {
    $applicant = User::factory()->applicant()->create();
    $employer = User::factory()->employer()->create();
    $expired = Job::factory()->approved()->create([
        'employer_id' => $employer->id,
        'deadline_at' => now()->subDay(),
    ]);

    app(ApplicationService::class)->apply($applicant, $expired);
})->throws(InvalidArgumentException::class);

it('rejects a non-applicant through the service', function () {
    $employer = User::factory()->employer()->create();
    $job = Job::factory()->approved()->create(['employer_id' => $employer->id]);

    app(ApplicationService::class)->apply($employer, $job);
})->throws(InvalidArgumentException::class);

it('shows an applicant history with status labels', function () {
    $applicant = User::factory()->applicant()->create();
    $employer = User::factory()->employer()->create();
    $job = Job::factory()->approved()->create([
        'employer_id' => $employer->id,
        'title' => 'Staf Administrasi',
    ]);
    Application::factory()->create([
        'job_id' => $job->id,
        'user_id' => $applicant->id,
        'status' => ApplicationStatus::Interview,
    ]);

    $this->actingAs($applicant)
        ->get(route('applications.index'))
        ->assertOk()
        ->assertSee('Staf Administrasi')
        ->assertSee('Wawancara');
});

it('submits and finds an application over HTTP', function () {
    $applicant = User::factory()->applicant()->create();
    $employer = User::factory()->employer()->create();
    $job = Job::factory()->approved()->create(['employer_id' => $employer->id]);

    $this->actingAs($applicant)
        ->post(route('jobs.apply', $job), ['message' => 'Saya tertarik.'])
        ->assertRedirect(route('applications.index'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success');

    expect(app(ApplicationService::class)->findForApplicant($applicant, $job)?->message)
        ->toBe('Saya tertarik.');

    $this->actingAs($applicant)
        ->post(route('jobs.apply', $job), [])
        ->assertForbidden();

    expect(Application::query()->count())->toBe(1);
});

it('orders applicants by match percentage and allows the owner employer to update status', function () {
    $employer = User::factory()->employer()->create();
    $excel = Skill::factory()->create(['name' => 'Microsoft Excel']);
    $writing = Skill::factory()->create(['name' => 'Komunikasi Tulis']);
    $job = Job::factory()->approved()->create(['employer_id' => $employer->id]);
    $job->skills()->attach($excel, ['type' => SkillType::Required->value]);
    $job->skills()->attach($writing, ['type' => SkillType::Optional->value]);

    $highApplicant = User::factory()->applicant()->create([
        'name' => 'Pelamar Tinggi',
        'email' => 'pelamar-tinggi@contoh.id',
        'phone' => '081234567890',
    ]);
    $highApplicant->skills()->attach([$excel->id, $writing->id]);
    $lowApplicant = User::factory()->applicant()->create([
        'name' => 'Pelamar Rendah',
        'email' => 'pelamar-rendah@contoh.id',
        'phone' => '089876543210',
    ]);

    $high = Application::factory()->create(['job_id' => $job->id, 'user_id' => $highApplicant->id]);
    $low = Application::factory()->create(['job_id' => $job->id, 'user_id' => $lowApplicant->id]);

    $scored = app(ApplicationService::class)->forJob($job);

    expect(array_map(
        static fn ($item): int => $item->application->id,
        $scored->all(),
    ))->toBe([$high->id, $low->id]);

    $this->actingAs($employer)
        ->get(route('employer.jobs.applications', $job))
        ->assertOk()
        ->assertSee('Pelamar Tinggi')
        ->assertSee('Pelamar Rendah')
        ->assertDontSee('pelamar-tinggi@contoh.id')
        ->assertDontSee('081234567890')
        ->assertDontSee('pelamar-rendah@contoh.id')
        ->assertDontSee('089876543210')
        ->assertSee('Kontak pelamar ditampilkan setelah status diubah menjadi Wawancara atau Diterima.')
        ->assertSee('Komunikasi Tulis')
        ->assertSee('Belum mengisi keahlian.');

    $this->actingAs($employer)
        ->put(route('employer.jobs.applications.status', $high), [
            'status' => ApplicationStatus::Interview->value,
        ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect($high->refresh()->status)->toBe(ApplicationStatus::Interview);

    $this->actingAs($employer)
        ->get(route('employer.jobs.applications', $job))
        ->assertOk()
        ->assertSee('pelamar-tinggi@contoh.id')
        ->assertSee('081234567890')
        ->assertDontSee('pelamar-rendah@contoh.id')
        ->assertDontSee('089876543210');
});

it('hides applicant management on other employers jobs with not found', function () {
    $owner = User::factory()->employer()->create();
    $intruder = User::factory()->employer()->create();
    $applicant = User::factory()->applicant()->create();
    $job = Job::factory()->approved()->create(['employer_id' => $owner->id]);
    $application = Application::factory()->create([
        'job_id' => $job->id,
        'user_id' => $applicant->id,
    ]);

    $this->actingAs($intruder)
        ->get(route('employer.jobs.applications', $job))
        ->assertNotFound();

    $this->actingAs($intruder)
        ->put(route('employer.jobs.applications.status', $application), ['status' => 'reviewed'])
        ->assertNotFound();

    $this->actingAs($applicant)
        ->get(route('employer.jobs.applications', $job))
        ->assertNotFound();

    expect($application->refresh()->status)->toBe(ApplicationStatus::Submitted);
});

it('validates application status enum over HTTP', function () {
    $owner = User::factory()->employer()->create();
    $applicant = User::factory()->applicant()->create();
    $job = Job::factory()->approved()->create(['employer_id' => $owner->id]);
    $application = Application::factory()->create([
        'job_id' => $job->id,
        'user_id' => $applicant->id,
    ]);

    $this->actingAs($owner)
        ->put(route('employer.jobs.applications.status', $application), ['status' => 'unknown'])
        ->assertSessionHasErrors('status');

    expect($application->refresh()->status)->toBe(ApplicationStatus::Submitted);
});

it('summarizes and filters the applicant history by status', function () {
    $applicant = User::factory()->applicant()->create();
    $other = User::factory()->applicant()->create();
    $employer = User::factory()->employer()->create();
    $interviewJob = Job::factory()->approved()->create([
        'employer_id' => $employer->id,
        'title' => 'Operator Gudang',
    ]);
    $submittedJob = Job::factory()->approved()->create([
        'employer_id' => $employer->id,
        'title' => 'Staf Administrasi',
    ]);

    Application::factory()->create([
        'job_id' => $interviewJob->id,
        'user_id' => $applicant->id,
        'status' => ApplicationStatus::Interview,
    ]);
    Application::factory()->create([
        'job_id' => $submittedJob->id,
        'user_id' => $applicant->id,
        'status' => ApplicationStatus::Submitted,
    ]);
    Application::factory()->create([
        'job_id' => $submittedJob->id,
        'user_id' => $other->id,
        'status' => ApplicationStatus::Accepted,
    ]);

    $summary = app(ApplicationService::class)->summaryForApplicant($applicant);

    expect($summary->total)->toBe(2)
        ->and($summary->inProgress())->toBe(1)
        ->and($summary->countFor(ApplicationStatus::Interview))->toBe(1)
        ->and($summary->countFor(ApplicationStatus::Rejected))->toBe(0);

    $this->actingAs($applicant)
        ->get(route('applications.index'))
        ->assertOk()
        ->assertSee('Total lamaran')
        ->assertSee('Dalam proses')
        ->assertSee('Operator Gudang')
        ->assertSee('Staf Administrasi');

    $this->actingAs($applicant)
        ->get(route('applications.index', ['status' => 'interview']))
        ->assertOk()
        ->assertSee('Operator Gudang')
        ->assertDontSee('Staf Administrasi')
        ->assertSee('?status=interview', false);
});

it('shows job details, timeline, message, and rejection notice on application cards', function () {
    $applicant = User::factory()->applicant()->create();
    $employer = User::factory()->employer()->create(['name' => 'PT Sinar Inklusif']);
    $job = Job::factory()->approved()->create([
        'employer_id' => $employer->id,
        'title' => 'Staf Administrasi',
        'location' => 'Jakarta Selatan',
        'work_type' => 'hybrid',
        'salary_note' => 'Rp4.500.000 - Rp5.500.000',
        'deadline_at' => '2026-12-25',
    ]);
    Application::factory()->create([
        'job_id' => $job->id,
        'user_id' => $applicant->id,
        'status' => ApplicationStatus::Reviewed,
        'message' => 'Saya siap bergabung.',
    ]);
    Application::factory()->create([
        'job_id' => Job::factory()->approved()->create([
            'employer_id' => $employer->id,
            'title' => 'Desainer Grafis Junior',
        ])->id,
        'user_id' => $applicant->id,
        'status' => ApplicationStatus::Rejected,
    ]);

    $this->actingAs($applicant)
        ->get(route('applications.index'))
        ->assertOk()
        ->assertSee('PT Sinar Inklusif')
        ->assertSee('Jakarta Selatan')
        ->assertSee('Hybrid')
        ->assertSee('Rp4.500.000 - Rp5.500.000')
        ->assertSee('25 Des 2026')
        ->assertSee('Saya siap bergabung.')
        ->assertSee('Tahapan seleksi lamaran')
        ->assertSee('aria-current="step"', false)
        ->assertSee('Lamaran tidak dilanjutkan')
        ->assertSee('Pesan lamaran Anda');
});

it('offers a reset link when a status filter has no results', function () {
    $applicant = User::factory()->applicant()->create();
    $employer = User::factory()->employer()->create();
    $job = Job::factory()->approved()->create(['employer_id' => $employer->id]);
    Application::factory()->create([
        'job_id' => $job->id,
        'user_id' => $applicant->id,
        'status' => ApplicationStatus::Submitted,
    ]);

    $this->actingAs($applicant)
        ->get(route('applications.index', ['status' => 'accepted']))
        ->assertOk()
        ->assertSee('Belum ada lamaran berstatus ini')
        ->assertSee('Lihat semua lamaran');
});

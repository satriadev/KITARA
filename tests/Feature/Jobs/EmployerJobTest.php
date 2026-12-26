<?php

declare(strict_types=1);

use App\Data\Jobs\JobData;
use App\Data\Jobs\JobDetailsData;
use App\Data\Jobs\JobTermsData;
use App\Enums\ApplicationStatus;
use App\Enums\JobStatus;
use App\Enums\Role;
use App\Enums\SkillType;
use App\Enums\WorkType;
use App\Models\Accommodation;
use App\Models\Application;
use App\Models\Job;
use App\Models\Skill;
use App\Models\User;
use App\Services\Jobs\EmployerJobDashboardService;
use App\Services\Jobs\JobService;

function jobDataPayload(array $overrides = []): array
{
    return array_merge([
        'title' => 'Staf Administrasi',
        'description' => 'Mengelola arsip digital dan entri data.',
        'location' => 'Jakarta Selatan',
        'work_type' => 'hybrid',
        'salary_note' => 'Rp4.500.000 - Rp5.500.000',
        'deadline_at' => now()->addDays(14)->toDateString(),
    ], $overrides);
}

function sampleJobData(array $requiredSkillIds = [], array $optionalSkillIds = [], array $accommodationIds = []): JobData
{
    return new JobData(
        details: new JobDetailsData(
            title: 'Staf Administrasi',
            description: 'Mengelola arsip digital dan entri data.',
            location: 'Jakarta Selatan',
            workType: WorkType::Hybrid,
        ),
        terms: new JobTermsData(
            salaryNote: 'Rp4.500.000',
            deadlineAt: null,
            requiredSkillIds: $requiredSkillIds,
            optionalSkillIds: $optionalSkillIds,
            accommodationIds: $accommodationIds,
        ),
    );
}

it('creates a pending job with typed skills and accommodations via the service', function () {
    $employer = User::factory()->employer()->create();
    $required = Skill::factory()->create();
    $optional = Skill::factory()->create();
    $accommodation = Accommodation::factory()->create();

    $job = app(JobService::class)->create(
        $employer,
        sampleJobData([$required->id], [$optional->id], [$accommodation->id]),
    );

    expect($job->employer_id)->toBe($employer->id)
        ->and($job->status)->toBe(JobStatus::Pending)
        ->and($job->work_type)->toBe(WorkType::Hybrid)
        ->and($job->skills()->wherePivot('type', SkillType::Required->value)->pluck('skills.id')->all())
        ->toBe([$required->id])
        ->and($job->skills()->wherePivot('type', SkillType::Optional->value)->pluck('skills.id')->all())
        ->toBe([$optional->id])
        ->and($job->accommodations()->pluck('accommodations.id')->all())
        ->toBe([$accommodation->id]);
});

it('sends an edited job back to pending and clears the previous review', function () {
    $employer = User::factory()->employer()->create();
    $reviewer = User::factory()->admin()->create();
    $oldSkill = Skill::factory()->create();
    $job = Job::factory()->approved()->create([
        'employer_id' => $employer->id,
        'moderation_note' => 'Catatan lama',
        'reviewed_by' => $reviewer->id,
    ]);
    $job->skills()->attach($oldSkill, ['type' => SkillType::Required->value]);

    $newSkill = Skill::factory()->create();
    app(JobService::class)->update($job, sampleJobData([], [$newSkill->id]));

    $job->refresh();

    expect($job->status)->toBe(JobStatus::Pending)
        ->and($job->moderation_note)->toBeNull()
        ->and($job->reviewed_by)->toBeNull()
        ->and($job->reviewed_at)->toBeNull()
        ->and($job->skills()->pluck('skills.id')->all())->toBe([$newSkill->id]);
});

it('refuses to edit a closed job and can close an open job', function () {
    $closed = Job::factory()->closed()->create();

    app(JobService::class)->update($closed, sampleJobData());
})->throws(InvalidArgumentException::class);

it('closes a job through the service', function () {
    $job = Job::factory()->approved()->create();

    app(JobService::class)->close($job);

    expect($job->refresh()->status)->toBe(JobStatus::Closed);
});

it('lets an employer create a job over HTTP and lists only own jobs', function () {
    $employer = User::factory()->employer()->create();
    $other = User::factory()->employer()->create();
    Job::factory()->create([
        'employer_id' => $other->id,
        'title' => 'Lowongan Milik Lain',
    ]);

    $this->actingAs($employer)
        ->post(route('employer.jobs.store'), jobDataPayload())
        ->assertRedirect(route('employer.jobs.index'))
        ->assertSessionHasNoErrors();

    $job = Job::query()->where('employer_id', $employer->id)->firstOrFail();

    expect($job->status)->toBe(JobStatus::Pending)
        ->and($job->title)->toBe('Staf Administrasi');

    $this->actingAs($employer)
        ->get(route('employer.jobs.index'))
        ->assertOk()
        ->assertSee('Staf Administrasi')
        ->assertSee('Lihat Pelamar')
        ->assertSee('Tutup Lowongan')
        ->assertSee('text-danger hover:bg-danger hover:text-white', false)
        ->assertSee(route('employer.jobs.applications', $job), false)
        ->assertDontSee('Lowongan Milik Lain');
});

it('forbids non-employer roles from employer job pages', function (Role $role) {
    $user = User::factory()->create(['role' => $role, 'disability_type' => null]);
    $job = Job::factory()->create();

    $this->actingAs($user)->get(route('employer.jobs.index'))->assertForbidden();
    $this->actingAs($user)->post(route('employer.jobs.store'), jobDataPayload())->assertForbidden();
    $this->actingAs($user)->put(route('employer.jobs.update', $job), jobDataPayload())->assertForbidden();
})->with([Role::Applicant, Role::General, Role::Admin]);

it('forbids an employer from editing another employers job', function () {
    $owner = User::factory()->employer()->create();
    $intruder = User::factory()->employer()->create();
    $job = Job::factory()->create(['employer_id' => $owner->id]);

    $this->actingAs($intruder)
        ->get(route('employer.jobs.edit', $job))
        ->assertForbidden();

    $this->actingAs($intruder)
        ->put(route('employer.jobs.update', $job), jobDataPayload())
        ->assertForbidden();

    $this->actingAs($intruder)
        ->post(route('employer.jobs.close', $job))
        ->assertForbidden();

    expect($job->refresh()->status)->not->toBe(JobStatus::Closed);
});

it('validates work type, deadline, and referenced ids', function () {
    $employer = User::factory()->employer()->create();

    $this->actingAs($employer)
        ->post(route('employer.jobs.store'), jobDataPayload([
            'work_type' => 'semua-tempat',
            'deadline_at' => '2000-01-01',
            'required_skill_ids' => [999999],
            'accommodation_ids' => [999999],
        ]))
        ->assertSessionHasErrors(['work_type', 'deadline_at', 'required_skill_ids.0', 'accommodation_ids.0']);

    expect(Job::query()->count())->toBe(0);
});

it('rejects the same skill as required and optional at once', function () {
    $employer = User::factory()->employer()->create();
    $skill = Skill::factory()->create();

    $this->actingAs($employer)
        ->post(route('employer.jobs.store'), jobDataPayload([
            'required_skill_ids' => [$skill->id],
            'optional_skill_ids' => [$skill->id],
        ]))
        ->assertSessionHasErrors('optional_skill_ids');
});

it('shows required and optional skill groups plus accommodations on the create form', function () {
    $employer = User::factory()->employer()->create();
    Skill::factory()->create(['name' => 'Microsoft Excel', 'category' => 'Administrasi']);
    Accommodation::factory()->create(['name' => 'Akses Kursi Roda']);

    $this->actingAs($employer)
        ->get(route('employer.jobs.create'))
        ->assertOk()
        ->assertSee('Wajib — Administrasi')
        ->assertSee('Pelengkap — Administrasi')
        ->assertSee('Microsoft Excel')
        ->assertSee('Akomodasi yang disediakan')
        ->assertSee('Akses Kursi Roda')
        ->assertSee('placeholder="Contoh: Staf administrasi"', false)
        ->assertSee('placeholder="Jelaskan tugas, kualifikasi, dan cara kerja sehari-hari"', false)
        ->assertSee('placeholder="Contoh: Bandung, Jawa Barat"', false)
        ->assertSee('Pilih tipe kerja')
        ->assertSee('placeholder="Contoh: Rp4.500.000–Rp5.500.000 per bulan"', false)
        ->assertSee('Pilih tanggal melalui kalender.');
});

it('stores required and optional skills submitted from the employer form', function () {
    $employer = User::factory()->employer()->create();
    $required = Skill::factory()->create();
    $optional = Skill::factory()->create();
    $accommodation = Accommodation::factory()->create();

    $this->actingAs($employer)
        ->post(route('employer.jobs.store'), jobDataPayload([
            'required_skill_ids' => [$required->id],
            'optional_skill_ids' => [$optional->id],
            'accommodation_ids' => [$accommodation->id],
        ]))
        ->assertRedirect(route('employer.jobs.index'))
        ->assertSessionHasNoErrors();

    $job = Job::query()->firstOrFail();

    expect($job->skills()->wherePivot('type', 'required')->pluck('skills.id')->all())->toBe([$required->id])
        ->and($job->skills()->wherePivot('type', 'optional')->pluck('skills.id')->all())->toBe([$optional->id])
        ->and($job->accommodations()->pluck('accommodations.id')->all())->toBe([$accommodation->id]);
});

it('prefills the edit form with the current skills and accommodations checked', function () {
    $employer = User::factory()->employer()->create();
    $required = Skill::factory()->create(['category' => 'Administrasi']);
    $accommodation = Accommodation::factory()->create();
    $job = Job::factory()->create(['employer_id' => $employer->id]);
    $job->skills()->attach($required, ['type' => SkillType::Required->value]);
    $job->accommodations()->attach($accommodation);

    $this->actingAs($employer)
        ->get(route('employer.jobs.edit', $job))
        ->assertOk()
        ->assertViewHas('selectedRequiredSkillIds', [$required->id])
        ->assertViewHas('selectedAccommodationIds', [$accommodation->id])
        ->assertSee('checked', false);
});

it('closes an own job over HTTP', function () {
    $employer = User::factory()->employer()->create();
    $job = Job::factory()->approved()->create(['employer_id' => $employer->id]);

    $this->actingAs($employer)
        ->post(route('employer.jobs.close', $job))
        ->assertRedirect(route('employer.jobs.index'));

    expect($job->refresh()->status)->toBe(JobStatus::Closed);
});

it('summarizes job activity and filters jobs by status', function () {
    $employer = User::factory()->employer()->create();
    $approved = Job::factory()->approved()->create([
        'employer_id' => $employer->id,
        'title' => 'Staf Administrasi',
    ]);
    Job::factory()->create([
        'employer_id' => $employer->id,
        'title' => 'Operator Gudang',
    ]);
    $otherJob = Job::factory()->approved()->create();
    Application::factory()->create([
        'job_id' => $approved->id,
        'status' => ApplicationStatus::Submitted,
    ]);
    Application::factory()->create([
        'job_id' => $approved->id,
        'status' => ApplicationStatus::Interview,
    ]);
    Application::factory()->create(['job_id' => $otherJob->id]);

    $summary = app(EmployerJobDashboardService::class)->summaryForEmployer($employer);

    expect($summary->total)->toBe(2)
        ->and($summary->countFor(JobStatus::Approved))->toBe(1)
        ->and($summary->countFor(JobStatus::Pending))->toBe(1)
        ->and($summary->totalApplications())->toBe(2)
        ->and($summary->newApplications())->toBe(1);

    $this->actingAs($employer)
        ->get(route('employer.jobs.index'))
        ->assertOk()
        ->assertSee('Total lowongan')
        ->assertSee('Lamaran masuk')
        ->assertSee('1 baru')
        ->assertSee('Staf Administrasi')
        ->assertSee('Operator Gudang');

    $this->actingAs($employer)
        ->get(route('employer.jobs.index', ['status' => 'pending']))
        ->assertOk()
        ->assertSee('Operator Gudang')
        ->assertDontSee('Staf Administrasi')
        ->assertSee('?status=pending', false);
});

it('shows applicant breakdown, deadline urgency, and moderator notes on job cards', function () {
    $employer = User::factory()->employer()->create();
    $expired = Job::factory()->approved()->create([
        'employer_id' => $employer->id,
        'title' => 'Operator Gudang',
        'deadline_at' => now()->subDays(2),
    ]);
    Job::factory()->approved()->create([
        'employer_id' => $employer->id,
        'title' => 'Customer Service Chat',
        'deadline_at' => now()->addDays(3),
    ]);
    Job::factory()->create([
        'employer_id' => $employer->id,
        'title' => 'Asisten Media Sosial',
        'status' => JobStatus::Rejected,
        'moderation_note' => 'Deskripsi lowongan belum menjelaskan tugas harian secara rinci.',
    ]);
    Application::factory()->create([
        'job_id' => $expired->id,
        'status' => ApplicationStatus::Submitted,
    ]);
    Application::factory()->create([
        'job_id' => $expired->id,
        'status' => ApplicationStatus::Rejected,
    ]);

    $this->actingAs($employer)
        ->get(route('employer.jobs.index'))
        ->assertOk()
        ->assertSee('Tenggat lewat 2 hari')
        ->assertSee('Tenggat 3 hari lagi')
        ->assertSee('Belum ada pelamar')
        ->assertSee('Deskripsi lowongan belum menjelaskan tugas harian secara rinci.')
        ->assertSee('Perbaiki lowongan, lalu simpan untuk mengajukan moderasi ulang.');
});

it('offers a reset link when a status filter has no jobs', function () {
    $employer = User::factory()->employer()->create();
    Job::factory()->approved()->create(['employer_id' => $employer->id]);

    $this->actingAs($employer)
        ->get(route('employer.jobs.index', ['status' => 'rejected']))
        ->assertOk()
        ->assertSee('Tidak ada lowongan berstatus ini')
        ->assertSee('Lihat semua lowongan');
});

it('explains the moderation state on the edit form', function () {
    $employer = User::factory()->employer()->create();
    $rejected = Job::factory()->create([
        'employer_id' => $employer->id,
        'status' => JobStatus::Rejected,
        'moderation_note' => 'Lengkapi deskripsi pekerjaan harian.',
    ]);
    $approved = Job::factory()->approved()->create(['employer_id' => $employer->id]);

    $this->actingAs($employer)
        ->get(route('employer.jobs.edit', $rejected))
        ->assertOk()
        ->assertSee('Lowongan ditolak moderator')
        ->assertSee('Catatan moderator:')
        ->assertSee('Lengkapi deskripsi pekerjaan harian.');

    $this->actingAs($employer)
        ->get(route('employer.jobs.edit', $approved))
        ->assertOk()
        ->assertSee('Lowongan sedang tayang')
        ->assertSee('moderasi ulang');
});

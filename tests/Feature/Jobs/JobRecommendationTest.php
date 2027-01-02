<?php

declare(strict_types=1);

use App\Data\Jobs\JobFilter;
use App\Enums\JobStatus;
use App\Enums\MatchScope;
use App\Enums\SkillType;
use App\Enums\WorkType;
use App\Models\Accommodation;
use App\Models\Job;
use App\Models\Skill;
use App\Models\User;
use App\Services\Jobs\JobRecommendationService;

function approvedJobWithSkills(User $employer, array $required = [], array $optional = [], array $attributes = []): Job
{
    $job = Job::factory()->approved()->create(array_merge([
        'employer_id' => $employer->id,
    ], $attributes));

    foreach ($required as $skill) {
        $job->skills()->attach($skill, ['type' => SkillType::Required->value]);
    }

    foreach ($optional as $skill) {
        $job->skills()->attach($skill, ['type' => SkillType::Optional->value]);
    }

    return $job;
}

function scoredJobIds($paginator): array
{
    return array_map(
        static fn ($scored): int => $scored->job->id,
        $paginator->items(),
    );
}

it('orders approved jobs by match percentage descending', function () {
    $employer = User::factory()->employer()->create();
    $applicant = User::factory()->applicant()->create();
    $excel = Skill::factory()->create();
    $writing = Skill::factory()->create();
    $design = Skill::factory()->create();
    $applicant->skills()->attach([$excel->id, $design->id]);

    $full = approvedJobWithSkills($employer, [$excel]);
    $partial = approvedJobWithSkills($employer, [$excel, $writing], [$design]);
    $none = approvedJobWithSkills($employer, [$writing]);
    $noRequirements = approvedJobWithSkills($employer);

    Job::factory()->create([
        'employer_id' => $employer->id,
        'status' => JobStatus::Pending,
        'title' => 'Masih Pending',
    ]);

    $result = app(JobRecommendationService::class)->forApplicant(
        $applicant,
        new JobFilter(null, null, [], [], MatchScope::All),
    );

    $orderedIds = scoredJobIds($result);
    $topTwo = [$orderedIds[0], $orderedIds[1]];
    sort($topTwo);

    $expectedTopTwo = [$full->id, $noRequirements->id];
    sort($expectedTopTwo);

    expect($topTwo)->toBe($expectedTopTwo)
        ->and(array_slice($orderedIds, 2))->toBe([$partial->id, $none->id])
        ->and($result->items()[2]->match->percentage)->toBe(57);
});

it('hides zero percent matches when only matched jobs are requested', function () {
    $employer = User::factory()->employer()->create();
    $applicant = User::factory()->applicant()->create();
    $skill = Skill::factory()->create();

    $matching = approvedJobWithSkills($employer, [$skill]);
    approvedJobWithSkills($employer, [Skill::factory()->create()]);
    $applicant->skills()->attach($skill);

    $result = app(JobRecommendationService::class)->forApplicant(
        $applicant,
        new JobFilter(null, null, [], [], MatchScope::Matched),
    );

    expect(scoredJobIds($result))->toBe([$matching->id]);
});

it('filters by keyword, work type, accommodations, and excludes expired jobs', function () {
    $employer = User::factory()->employer()->create();
    $applicant = User::factory()->applicant()->create();
    $wheelchair = Accommodation::factory()->create(['name' => 'Akses Kursi Roda']);
    $remoteSupport = Accommodation::factory()->create(['name' => 'Kerja Jarak Jauh']);

    $match = approvedJobWithSkills($employer, [], [], [
        'title' => 'Staf Administrasi',
        'work_type' => WorkType::Remote->value,
    ]);
    $match->accommodations()->attach([$wheelchair->id, $remoteSupport->id]);

    $wrongType = approvedJobWithSkills($employer, [], [], [
        'title' => 'Staf Administrasi Lapangan',
        'work_type' => WorkType::Onsite->value,
    ]);
    $wrongType->accommodations()->attach([$wheelchair->id, $remoteSupport->id]);

    $missingAccommodation = approvedJobWithSkills($employer, [], [], [
        'title' => 'Staf Administrasi',
        'work_type' => WorkType::Remote->value,
    ]);
    $missingAccommodation->accommodations()->attach($wheelchair->id);

    approvedJobWithSkills($employer, [], [], [
        'title' => 'Staf Administrasi Kedaluwarsa',
        'work_type' => WorkType::Remote->value,
        'deadline_at' => now()->subDay(),
    ]);

    $result = app(JobRecommendationService::class)->forApplicant(
        $applicant,
        new JobFilter('administrasi', WorkType::Remote, [$wheelchair->id, $remoteSupport->id], [], MatchScope::All),
    );

    expect(scoredJobIds($result))->toBe([$match->id]);
});

it('searches jobs by title, location, and work type and filters by skill', function () {
    $employer = User::factory()->employer()->create();
    $applicant = User::factory()->applicant()->create();
    $excel = Skill::factory()->create(['name' => 'Microsoft Excel']);
    $canva = Skill::factory()->create(['name' => 'Canva']);

    $byLocation = approvedJobWithSkills($employer, [], [], [
        'title' => 'Staf Gudang',
        'location' => 'Bandung',
        'work_type' => WorkType::Onsite->value,
    ]);
    $byWorkType = approvedJobWithSkills($employer, [], [], [
        'title' => 'Customer Service',
        'location' => 'Surabaya',
        'work_type' => WorkType::Remote->value,
    ]);
    $bySkill = approvedJobWithSkills($employer, [$excel], [], [
        'title' => 'Admin Keuangan',
        'location' => 'Jakarta',
        'work_type' => WorkType::Hybrid->value,
    ]);
    approvedJobWithSkills($employer, [$canva], [], [
        'title' => 'Desainer Grafis',
        'location' => 'Jakarta',
        'work_type' => WorkType::Onsite->value,
    ]);

    $service = app(JobRecommendationService::class);

    expect(scoredJobIds($service->forApplicant($applicant, new JobFilter('bandung', null, [], [], MatchScope::All))))
        ->toBe([$byLocation->id])
        ->and(scoredJobIds($service->forApplicant($applicant, new JobFilter('remote', null, [], [], MatchScope::All))))
        ->toBe([$byWorkType->id])
        ->and(scoredJobIds($service->forApplicant($applicant, new JobFilter('hybrid', null, [], [], MatchScope::All))))
        ->toBe([$bySkill->id])
        ->and(scoredJobIds($service->forApplicant($applicant, new JobFilter(null, null, [], [$excel->id], MatchScope::All))))
        ->toBe([$bySkill->id]);
});

it('paginates recommendations at ten per page', function () {
    $employer = User::factory()->employer()->create();
    $applicant = User::factory()->applicant()->create();

    for ($i = 1; $i <= 12; $i++) {
        approvedJobWithSkills($employer, [], [], ['title' => "Lowongan {$i}"]);
    }

    $service = app(JobRecommendationService::class);

    expect($service->forApplicant($applicant, new JobFilter(null, null, []), 1)->total())->toBe(12)
        ->and($service->forApplicant($applicant, new JobFilter(null, null, []), 1)->items())->toHaveCount(10)
        ->and($service->forApplicant($applicant, new JobFilter(null, null, []), 2)->items())->toHaveCount(2);
});

it('does not show approved closed jobs or expired approved jobs', function () {
    $employer = User::factory()->employer()->create();
    $applicant = User::factory()->applicant()->create();

    Job::factory()->closed()->create([
        'employer_id' => $employer->id,
        'title' => 'Lowongan Ditutup',
    ]);
    approvedJobWithSkills($employer, [], [], [
        'title' => 'Lowongan Kedaluwarsa',
        'deadline_at' => now()->subDay(),
    ]);

    $result = app(JobRecommendationService::class)->forApplicant(
        $applicant,
        new JobFilter(null, null, [], [], MatchScope::All),
    );

    expect(scoredJobIds($result))->toBe([]);
});

it('shows the scored job list and detail to applicants over HTTP', function () {
    $employer = User::factory()->employer()->create();
    $applicant = User::factory()->applicant()->create();
    $skill = Skill::factory()->create();
    $applicant->skills()->attach($skill);
    $job = approvedJobWithSkills($employer, [$skill], [], ['title' => 'Staf Administrasi']);

    $this->actingAs($applicant)
        ->get(route('jobs.index'))
        ->assertOk()
        ->assertSee('Staf Administrasi')
        ->assertSee('Kecocokan 100%');

    $this->actingAs($applicant)
        ->get(route('jobs.show', $job))
        ->assertOk()
        ->assertSee('Staf Administrasi')
        ->assertSee('Kecocokan 100%');
});

it('shows matched, missing skills, accommodations, and filters over HTTP', function () {
    $employer = User::factory()->employer()->create();
    $applicant = User::factory()->applicant()->create();
    $excel = Skill::factory()->create(['name' => 'Microsoft Excel']);
    $canva = Skill::factory()->create(['name' => 'Canva']);
    $wheelchair = Accommodation::factory()->create(['name' => 'Akses Kursi Roda']);
    $applicant->skills()->attach($excel);

    $matching = approvedJobWithSkills($employer, [$excel], [$canva], [
        'title' => 'Staf Administrasi',
        'work_type' => WorkType::Remote->value,
    ]);
    $matching->accommodations()->attach($wheelchair);

    approvedJobWithSkills($employer, [$canva], [], [
        'title' => 'Desainer Tidak Cocok',
        'work_type' => WorkType::Onsite->value,
    ]);

    $this->actingAs($applicant)
        ->get(route('jobs.index', ['q' => 'administrasi', 'work_type' => 'remote', 'accommodations' => [$wheelchair->id]]))
        ->assertOk()
        ->assertSee('role="search"', false)
        ->assertSee('placeholder="Cari nama lowongan, lokasi, atau tipe kerja"', false)
        ->assertSee('aria-controls="job-filter-menu"', false)
        ->assertSee('hidden min-w-0 space-y-4 lg:sticky lg:top-24 lg:block', false)
        ->assertSee('lg:col-span-3', false)
        ->assertSee('aria-label="Filter lowongan"', false)
        ->assertSee('id="sidebar-work-type"', false)
        ->assertSee('<label for="sidebar-work-type"', false)
        ->assertSee('id="sidebar-only-matched"', false)
        ->assertSee('id="menu-work-type"', false)
        ->assertSee('name="q" value="administrasi"', false)
        ->assertSee('Terapkan Filter')
        ->assertSee('Reset Filter')
        ->assertSee('max-w-[calc(100vw-3rem)]', false)
        ->assertSee('md:left-auto md:right-0', false)
        ->assertSee('name="skills[]"', false)
        ->assertSee('Cari')
        ->assertSee('Staf Administrasi')
        ->assertSee('Microsoft Excel')
        ->assertSee('Canva')
        ->assertSee('Akses Kursi Roda')
        ->assertDontSee('Desainer Tidak Cocok');

    $this->actingAs($applicant)
        ->get(route('jobs.index', ['skills' => [$excel->id], 'only_matched' => '0']))
        ->assertOk()
        ->assertSee('Staf Administrasi')
        ->assertDontSee('Desainer Tidak Cocok');

    $this->actingAs($applicant)
        ->get(route('jobs.index', ['only_matched' => '0']))
        ->assertOk()
        ->assertSee('Desainer Tidak Cocok')
        ->assertSee('Kecocokan 0%');

    $this->actingAs($applicant)
        ->get(route('jobs.show', $matching))
        ->assertOk()
        ->assertSee('<div class="bg-surface py-8">', false)
        ->assertSee('Keahlian yang cocok')
        ->assertSee('Masih kurang')
        ->assertSee('Akomodasi yang Disediakan');
});

it('hides pending job detail from non-owners and shows approved jobs to employers without match data', function () {
    $employer = User::factory()->employer()->create();
    $applicant = User::factory()->applicant()->create();
    $pending = Job::factory()->create([
        'employer_id' => $employer->id,
        'status' => JobStatus::Pending,
    ]);
    $approved = Job::factory()->approved()->create([
        'employer_id' => $employer->id,
        'title' => 'Staf Arsip Terbuka',
    ]);

    $this->actingAs($applicant)
        ->get(route('jobs.show', $pending))
        ->assertNotFound();

    $this->actingAs($employer)
        ->get(route('jobs.index'))
        ->assertOk()
        ->assertSee('Staf Arsip Terbuka')
        ->assertDontSee('Kecocokan');

    $this->actingAs($employer)
        ->get(route('jobs.show', $approved))
        ->assertOk()
        ->assertSee('Hanya akun pelamar yang dapat melamar.')
        ->assertDontSee('Kecocokan');
});

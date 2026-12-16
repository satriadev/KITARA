<?php

declare(strict_types=1);

use App\Enums\JobStatus;
use App\Models\Job;
use App\Models\User;
use App\Services\Jobs\JobModerationService;

function pendingJob(array $attributes = []): Job
{
    return Job::factory()->create(array_merge([
        'status' => JobStatus::Pending,
        'moderation_note' => null,
        'reviewed_by' => null,
        'reviewed_at' => null,
    ], $attributes));
}

it('approves a pending job and records the reviewer and note', function () {
    $admin = User::factory()->admin()->create();
    $job = pendingJob();

    app(JobModerationService::class)->approve($job, $admin, '  Sesuai kualifikasi.  ');

    expect($job->refresh()->status)->toBe(JobStatus::Approved)
        ->and($job->moderation_note)->toBe('Sesuai kualifikasi.')
        ->and($job->reviewed_by)->toBe($admin->id)
        ->and($job->reviewed_at)->not->toBeNull();
});

it('rejects a pending job with a required note', function () {
    $admin = User::factory()->admin()->create();
    $job = pendingJob();

    app(JobModerationService::class)->reject($job, $admin, 'Deskripsi belum jelas.');

    expect($job->refresh()->status)->toBe(JobStatus::Rejected)
        ->and($job->moderation_note)->toBe('Deskripsi belum jelas.')
        ->and($job->reviewed_by)->toBe($admin->id);
});

it('refuses to reject a job without a note', function () {
    $admin = User::factory()->admin()->create();
    $job = pendingJob();

    app(JobModerationService::class)->reject($job, $admin, '   ');
})->throws(InvalidArgumentException::class);

it('refuses to moderate a job that is no longer pending', function () {
    $admin = User::factory()->admin()->create();
    $job = Job::factory()->approved()->create();

    app(JobModerationService::class)->approve($job, $admin, null);
})->throws(InvalidArgumentException::class);

it('lists only pending jobs in the queue, oldest first, searchable by title', function () {
    $oldest = pendingJob(['title' => 'Staf Administrasi']);
    $newest = pendingJob(['title' => 'Desainer Grafis']);
    $approved = Job::factory()->approved()->create(['title' => 'Lowongan Disetujui']);

    $service = app(JobModerationService::class);

    expect(array_column($service->pending()->items(), 'id'))->toBe([$oldest->id, $newest->id])
        ->and(array_column($service->pending('desainer')->items(), 'id'))->toBe([$newest->id])
        ->and($service->pending('disetujui')->total())->toBe(0);
});

it('approves a job from the admin queue over HTTP', function () {
    $admin = User::factory()->admin()->create();
    $job = pendingJob(['title' => 'Staf Administrasi']);
    Job::factory()->approved()->create(['title' => 'Lowongan Disetujui Lain']);

    $this->actingAs($admin)
        ->get(route('admin.jobs.pending'))
        ->assertOk()
        ->assertSee('Staf Administrasi')
        ->assertDontSee('Lowongan Disetujui Lain');

    $this->actingAs($admin)
        ->post(route('admin.jobs.approve', $job), ['note' => 'Lengkap'])
        ->assertRedirect(route('admin.jobs.pending'))
        ->assertSessionHasNoErrors();

    expect($job->refresh()->status)->toBe(JobStatus::Approved)
        ->and($job->moderation_note)->toBe('Lengkap');
});

it('filters the queue by keyword over HTTP', function () {
    $admin = User::factory()->admin()->create();
    pendingJob(['title' => 'Staf Administrasi']);
    pendingJob(['title' => 'Desainer Grafis']);

    $this->actingAs($admin)
        ->get(route('admin.jobs.pending', ['q' => 'desainer']))
        ->assertOk()
        ->assertSee('Desainer Grafis')
        ->assertDontSee('Staf Administrasi');
});

it('requires a note when rejecting over HTTP', function () {
    $admin = User::factory()->admin()->create();
    $job = pendingJob();

    $this->actingAs($admin)
        ->post(route('admin.jobs.reject', $job), ['note' => ''])
        ->assertSessionHasErrors('note');

    expect($job->refresh()->status)->toBe(JobStatus::Pending);
});

it('forbids non-admins from moderating jobs', function () {
    $employer = User::factory()->employer()->create();
    $job = pendingJob();

    $this->actingAs($employer)
        ->post(route('admin.jobs.approve', $job), [])
        ->assertForbidden();

    $this->actingAs($employer)
        ->get(route('admin.jobs.pending'))
        ->assertForbidden();
});

it('forbids moderating a job that is no longer pending over HTTP', function () {
    $admin = User::factory()->admin()->create();
    $job = Job::factory()->approved()->create();

    $this->actingAs($admin)
        ->post(route('admin.jobs.approve', $job), ['note' => 'Lagi'])
        ->assertForbidden();

    expect($job->refresh()->status)->toBe(JobStatus::Approved);
});

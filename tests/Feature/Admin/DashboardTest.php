<?php

declare(strict_types=1);

use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\Job;
use App\Models\User;
use App\Services\Admin\DashboardService;

it('counts pending jobs and users per role in the dashboard summary', function () {
    $employer = User::factory()->employer()->create();

    Job::factory()->count(2)->create([
        'status' => JobStatus::Pending,
        'employer_id' => $employer->id,
    ]);
    Job::factory()->create([
        'status' => JobStatus::Approved,
        'employer_id' => $employer->id,
    ]);
    Job::factory()->create([
        'status' => JobStatus::Closed,
        'employer_id' => $employer->id,
    ]);
    User::factory()->applicant()->count(2)->create();
    User::factory()->admin()->create();

    $summary = app(DashboardService::class)->summary();

    $totals = [];

    foreach ($summary->userCounts as $count) {
        $totals[$count['role']->value] = $count['total'];
    }

    expect($summary->pendingJobs)->toBe(2)
        ->and($totals)->toBe([
            'applicant' => 2,
            'general' => 0,
            'employer' => 1,
            'admin' => 1,
        ]);
});

it('shows the summary to a verified admin', function () {
    Job::factory()->create(['status' => JobStatus::Pending]);

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Dashboard Admin')
        ->assertSee('Lowongan menunggu moderasi')
        ->assertSee('Acara menunggu moderasi')
        ->assertSee('Laporan terbuka');
});

it('forbids non-admin roles from the admin dashboard', function (Role $role) {
    $user = User::factory()->create(['role' => $role, 'disability_type' => null]);

    $this->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
})->with([
    Role::Applicant,
    Role::General,
    Role::Employer,
]);

it('redirects guests to login and unverified admins to OTP', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

    $admin = User::factory()->admin()->unverified()->create();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertRedirect(route('otp.notice'));
});

it('labels every role in Indonesian', function () {
    expect(Role::Applicant->label())->toBe('Pelamar')
        ->and(Role::General->label())->toBe('Umum')
        ->and(Role::Employer->label())->toBe('Pemberi Kerja')
        ->and(Role::Admin->label())->toBe('Admin');
});

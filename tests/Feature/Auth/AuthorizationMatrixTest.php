<?php

declare(strict_types=1);

use App\Enums\Role;
use App\Models\User;

it('enforces the role matrix on main protected routes', function (Role $role, string $routeName, int $status) {
    if ($role === Role::General) {
        $user = User::factory()->general()->create();
    } elseif ($role === Role::Employer) {
        $user = User::factory()->employer()->create();
    } elseif ($role === Role::Admin) {
        $user = User::factory()->admin()->create();
    } else {
        $user = User::factory()->applicant()->create();
    }

    $response = $this->actingAs($user)->get(route($routeName));

    if ($status === 403) {
        $response->assertForbidden();
    } else {
        $response->assertOk();
    }
})->with([
    'applicant can open jobs' => [Role::Applicant, 'jobs.index', 200],
    'applicant cannot open admin' => [Role::Applicant, 'admin.dashboard', 403],
    'general cannot open jobs' => [Role::General, 'jobs.index', 403],
    'employer can open own jobs' => [Role::Employer, 'employer.jobs.index', 200],
    'employer cannot open applicant jobs' => [Role::Employer, 'jobs.index', 403],
    'admin can open dashboard' => [Role::Admin, 'admin.dashboard', 200],
    'admin cannot open employer jobs' => [Role::Admin, 'employer.jobs.index', 403],
]);

it('redirects guests away from protected main routes', function () {
    $this->get(route('profile.edit'))->assertRedirect(route('login'));
    $this->get(route('jobs.index'))->assertRedirect(route('login'));
    $this->get(route('employer.jobs.index'))->assertRedirect(route('login'));
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
});

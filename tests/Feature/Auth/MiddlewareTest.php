<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    Route::middleware(['web', 'auth', 'otp.verified'])
        ->get('/_test/otp-protected', fn () => 'verified-ok');

    Route::middleware(['web', 'auth', 'otp.verified', 'role:employer,admin'])
        ->get('/_test/role-protected', fn () => 'role-ok');
});

it('redirects unverified users to the otp notice page', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->get('/_test/otp-protected')
        ->assertRedirect(route('otp.notice'));
});

it('returns forbidden json for unverified api requests', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->getJson('/_test/otp-protected')
        ->assertForbidden();
});

it('allows otp verified users through otp middleware', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/_test/otp-protected')
        ->assertOk()
        ->assertSee('verified-ok');
});

it('allows users with matching roles and blocks others', function () {
    $employer = User::factory()->employer()->create();
    $admin = User::factory()->admin()->create();
    $applicant = User::factory()->applicant()->create();

    $this->actingAs($employer)
        ->get('/_test/role-protected')
        ->assertOk();

    $this->actingAs($admin)
        ->get('/_test/role-protected')
        ->assertOk();

    $this->actingAs($applicant)
        ->get('/_test/role-protected')
        ->assertForbidden();
});

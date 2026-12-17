<?php

declare(strict_types=1);

use App\Enums\Role;
use App\Models\User;

it('logs in a verified user, regenerates session, and redirects home', function () {
    $user = User::factory()->create([
        'email' => 'pelamar@kitara.test',
        'password' => 'kata-sandi-rahasia',
    ]);

    $initialToken = session()->token();

    $response = $this->post(route('login.store'), [
        'email' => 'PELAMAR@kitara.test',
        'password' => 'kata-sandi-rahasia',
    ]);

    $response->assertRedirect(route('jobs.index'))
        ->assertSessionHasNoErrors();

    $this->assertAuthenticatedAs($user);
    expect(session()->token())->not->toBe($initialToken);
});

it('redirects an unverified user to the otp notice page after login', function () {
    $user = User::factory()->unverified()->create([
        'email' => 'baru@kitara.test',
        'password' => 'kata-sandi-rahasia',
    ]);

    $this->post(route('login.store'), [
        'email' => 'baru@kitara.test',
        'password' => 'kata-sandi-rahasia',
    ])->assertRedirect(route('otp.notice'));

    $this->assertAuthenticatedAs($user);
});

it('returns the same generic error whether the email exists or password is wrong', function () {
    User::factory()->create([
        'email' => 'ada@kitara.test',
        'password' => 'kata-sandi-rahasia',
    ]);

    $wrongPassword = $this->post(route('login.store'), [
        'email' => 'ada@kitara.test',
        'password' => 'salah-sekali',
    ]);
    $wrongPassword->assertSessionHasErrors('email');
    $wrongPasswordMessage = session('errors')->first('email');

    $unknownEmail = $this->post(route('login.store'), [
        'email' => 'tidak-ada@kitara.test',
        'password' => 'salah-sekali',
    ]);
    $unknownEmail->assertSessionHasErrors('email');
    $unknownEmailMessage = session('errors')->first('email');

    $this->assertGuest();
    expect($wrongPasswordMessage)->toBe($unknownEmailMessage);
});

it('rate limits login after five failed attempts within a minute', function () {
    User::factory()->create([
        'email' => 'pelamar@kitara.test',
        'password' => 'kata-sandi-rahasia',
    ]);

    for ($attempt = 1; $attempt <= 5; $attempt++) {
        $this->post(route('login.store'), [
            'email' => 'pelamar@kitara.test',
            'password' => 'salah-terus',
        ])->assertSessionHasErrors('email');
    }

    $response = $this->post(route('login.store'), [
        'email' => 'pelamar@kitara.test',
        'password' => 'kata-sandi-rahasia',
    ]);

    $response->assertSessionHasErrors('email');
    expect(session('errors')->first('email'))->toContain('Terlalu banyak percobaan masuk');
    $this->assertGuest();
});

it('redirects employer and admin users to their dashboards after login', function (string $role, string $routeName) {
    $user = User::factory()->create([
        'email' => $role.'@kitara.test',
        'password' => 'kata-sandi-rahasia',
        'role' => Role::from($role),
        'disability_type' => null,
    ]);

    $this->post(route('login.store'), [
        'email' => $role.'@kitara.test',
        'password' => 'kata-sandi-rahasia',
    ])->assertRedirect(route($routeName));

    $this->assertAuthenticatedAs($user);
})->with([
    ['employer', 'employer.jobs.index'],
    ['admin', 'admin.dashboard'],
]);

it('logs out an authenticated user and invalidates the session', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect('/')
        ->assertSessionHas('status');

    $this->assertGuest();
});

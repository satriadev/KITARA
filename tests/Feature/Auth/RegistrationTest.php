<?php

declare(strict_types=1);

use App\Data\Auth\RegistrationData;
use App\Enums\DisabilityType;
use App\Enums\Role;
use App\Mail\OtpMail;
use App\Models\User;
use App\Services\Auth\RegistrationService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

function registerPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Rina Kartika',
        'email' => 'rina@kitara.test',
        'password' => 'kata-sandi-rahasia',
        'password_confirmation' => 'kata-sandi-rahasia',
        'role' => Role::Applicant->value,
        'disability_type' => DisabilityType::Deaf->value,
        'accepted' => '1',
    ], $overrides);
}

it('registers an applicant with a disability type and a hashed password', function () {
    Mail::fake();

    $response = $this->post(route('register.store'), registerPayload([
        'email' => 'RINA@kitara.test',
    ]));

    $response->assertRedirect(route('otp.notice'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success');

    $user = User::query()->where('email', 'rina@kitara.test')->firstOrFail();

    $this->assertAuthenticatedAs($user);

    expect($user->name)->toBe('Rina Kartika')
        ->and($user->role)->toBe(Role::Applicant)
        ->and($user->disability_type)->toBe(DisabilityType::Deaf)
        ->and($user->email_verified_at)->toBeNull()
        ->and($user->otpCodes()->count())->toBe(1)
        ->and(Hash::check('kata-sandi-rahasia', $user->password))->toBeTrue()
        ->and($user->password)->not->toBe('kata-sandi-rahasia');

    Mail::assertSent(OtpMail::class, fn (OtpMail $mail): bool => $mail->hasTo('rina@kitara.test'));
});

it('requires acceptance of terms and privacy policy', function () {
    $this->post(route('register.store'), registerPayload([
        'accepted' => null,
    ]))->assertSessionHasErrors('accepted');

    expect(User::query()->count())->toBe(0);
});

it('registers an employer without a disability type', function () {
    $this->post(route('register.store'), registerPayload([
        'email' => 'hrd@kitara.test',
        'role' => Role::Employer->value,
        'disability_type' => null,
    ]))->assertSessionHasNoErrors();

    $user = User::query()->where('email', 'hrd@kitara.test')->firstOrFail();

    expect($user->role)->toBe(Role::Employer)
        ->and($user->disability_type)->toBeNull();
});

it('registers an employer when disability type field is omitted', function () {
    $payload = registerPayload([
        'email' => 'rekrut@kitara.test',
        'role' => Role::Employer->value,
    ]);
    unset($payload['disability_type']);

    $this->post(route('register.store'), $payload)
        ->assertSessionHasNoErrors();

    $user = User::query()->where('email', 'rekrut@kitara.test')->firstOrFail();

    expect($user->role)->toBe(Role::Employer)
        ->and($user->disability_type)->toBeNull();
});

it('requires a disability type for applicants', function () {
    $this->post(route('register.store'), registerPayload([
        'disability_type' => null,
    ]))->assertSessionHasErrors('disability_type');

    expect(User::query()->count())->toBe(0);
});

it('rejects an unknown disability type', function () {
    $this->post(route('register.store'), registerPayload([
        'disability_type' => 'unknown',
    ]))->assertSessionHasErrors('disability_type');

    expect(User::query()->count())->toBe(0);
});

it('rejects a disability type for non-applicant roles', function () {
    $this->post(route('register.store'), registerPayload([
        'role' => Role::General->value,
        'disability_type' => DisabilityType::Physical->value,
    ]))->assertSessionHasErrors('disability_type');

    expect(User::query()->count())->toBe(0);
});

it('does not allow public registration as admin', function () {
    $this->post(route('register.store'), registerPayload([
        'role' => Role::Admin->value,
        'disability_type' => null,
    ]))->assertSessionHasErrors('role');

    expect(User::query()->where('role', Role::Admin->value)->count())->toBe(0);
});

it('rejects a duplicate email address', function () {
    User::factory()->create(['email' => 'rina@kitara.test']);

    $this->post(route('register.store'), registerPayload())
        ->assertSessionHasErrors('email');

    expect(User::query()->count())->toBe(1);
});

it('rejects a password shorter than eight characters', function () {
    $this->post(route('register.store'), registerPayload([
        'password' => 'pendek',
        'password_confirmation' => 'pendek',
    ]))->assertSessionHasErrors('password');

    expect(User::query()->count())->toBe(0);
});

it('rejects a mismatched password confirmation', function () {
    $this->post(route('register.store'), registerPayload([
        'password_confirmation' => 'kata-sandi-lain',
    ]))->assertSessionHasErrors('password');

    expect(User::query()->count())->toBe(0);
});

it('registration service refuses to create an admin user', function () {
    app(RegistrationService::class)->register(new RegistrationData(
        name: 'Calon Admin',
        email: 'admin-baru@kitara.test',
        password: 'kata-sandi-rahasia',
        role: Role::Admin,
        disabilityType: null,
    ));
})->throws(InvalidArgumentException::class);

it('registration service ignores a disability type for non-applicant roles', function () {
    $user = app(RegistrationService::class)->register(new RegistrationData(
        name: 'Relawan Umum',
        email: 'relawan@kitara.test',
        password: 'kata-sandi-rahasia',
        role: Role::General,
        disabilityType: DisabilityType::Physical,
    ));

    expect($user->role)->toBe(Role::General)
        ->and($user->disability_type)->toBeNull();
});

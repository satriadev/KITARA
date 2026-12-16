<?php

declare(strict_types=1);

use App\Mail\OtpMail;
use App\Models\User;
use App\Services\Auth\OtpService;
use Illuminate\Support\Facades\Mail;

it('verifies a valid six-digit otp and marks the user as verified', function () {
    Mail::fake();
    $user = User::factory()->unverified()->create();
    $issuedCode = '';

    app(OtpService::class)->issue($user);

    Mail::assertSent(OtpMail::class, function (OtpMail $mail) use (&$issuedCode): bool {
        $issuedCode = $mail->code;

        return true;
    });

    $this->actingAs($user)
        ->post(route('otp.verify'), ['code' => $issuedCode])
        ->assertRedirect('/')
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success');

    expect($user->fresh()->email_verified_at)->not->toBeNull();
});

it('returns an error for an invalid otp code', function () {
    Mail::fake();
    $user = User::factory()->unverified()->create();
    app(OtpService::class)->issue($user);

    $this->actingAs($user)
        ->from(route('otp.notice'))
        ->post(route('otp.verify'), ['code' => '000000'])
        ->assertRedirect(route('otp.notice'))
        ->assertSessionHasErrors('code');

    expect($user->fresh()->email_verified_at)->toBeNull();
});

it('throttles otp resend within sixty seconds and allows resend afterwards', function () {
    Mail::fake();
    $user = User::factory()->unverified()->create();
    app(OtpService::class)->issue($user);

    $this->actingAs($user)
        ->from(route('otp.notice'))
        ->post(route('otp.resend'))
        ->assertRedirect(route('otp.notice'))
        ->assertSessionHasErrors('resend');

    $this->travel(60)->seconds();

    $this->actingAs($user)
        ->from(route('otp.notice'))
        ->post(route('otp.resend'))
        ->assertRedirect(route('otp.notice'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success');
});

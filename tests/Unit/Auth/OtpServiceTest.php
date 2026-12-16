<?php

declare(strict_types=1);

use App\Exceptions\OtpThrottledException;
use App\Mail\OtpMail;
use App\Models\User;
use App\Services\Auth\OtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('issues a hashed six-digit otp valid for five minutes and sends email', function () {
    Mail::fake();
    $user = User::factory()->unverified()->create(['email' => 'pelamar@kitara.test']);
    $service = app(OtpService::class);

    $service->issue($user);

    $otp = $user->otpCodes()->firstOrFail();

    expect($otp->attempts)->toBe(0)
        ->and($otp->used_at)->toBeNull()
        ->and((int) round($otp->created_at->diffInMinutes($otp->expires_at)))->toBe(5);

    Mail::assertSent(OtpMail::class, function (OtpMail $mail) use ($user, $otp): bool {
        return $mail->hasTo($user->email)
            && preg_match('/^\d{6}$/', $mail->code) === 1
            && Hash::check($mail->code, $otp->code_hash);
    });
});

it('verifies a valid otp once and marks the user email as verified', function () {
    Mail::fake();
    $user = User::factory()->unverified()->create();
    $service = app(OtpService::class);
    $issuedCode = '';

    $service->issue($user);

    Mail::assertSent(OtpMail::class, function (OtpMail $mail) use (&$issuedCode): bool {
        $issuedCode = $mail->code;

        return true;
    });

    expect($service->verify($user, $issuedCode))->toBeTrue();

    $user->refresh();
    $otp = $user->otpCodes()->firstOrFail();

    expect($user->email_verified_at)->not->toBeNull()
        ->and($otp->used_at)->not->toBeNull()
        ->and($service->verify($user, $issuedCode))->toBeFalse();
});

it('rejects an expired otp code', function () {
    Mail::fake();
    $user = User::factory()->unverified()->create();
    $service = app(OtpService::class);
    $issuedCode = '';

    $service->issue($user);

    Mail::assertSent(OtpMail::class, function (OtpMail $mail) use (&$issuedCode): bool {
        $issuedCode = $mail->code;

        return true;
    });

    $this->travel(5)->minutes();
    $this->travel(1)->seconds();

    expect($service->verify($user, $issuedCode))->toBeFalse()
        ->and($user->fresh()->email_verified_at)->toBeNull();
});

it('locks out verification after five failed attempts', function () {
    Mail::fake();
    $user = User::factory()->unverified()->create();
    $service = app(OtpService::class);
    $issuedCode = '';

    $service->issue($user);

    Mail::assertSent(OtpMail::class, function (OtpMail $mail) use (&$issuedCode): bool {
        $issuedCode = $mail->code;

        return true;
    });

    $wrongCode = $issuedCode === '000000' ? '999999' : '000000';

    for ($attempt = 1; $attempt <= 5; $attempt++) {
        expect($service->verify($user, $wrongCode))->toBeFalse();
    }

    expect($user->otpCodes()->firstOrFail()->attempts)->toBe(5)
        ->and($service->verify($user, $issuedCode))->toBeFalse()
        ->and($user->fresh()->email_verified_at)->toBeNull();
});

it('throttles otp resend within sixty seconds and allows resend afterwards', function () {
    Mail::fake();
    $user = User::factory()->unverified()->create();
    $service = app(OtpService::class);

    $service->issue($user);

    expect($service->secondsUntilResend($user))->toBeGreaterThan(0);

    expect(fn () => $service->issue($user))->toThrow(OtpThrottledException::class);

    $this->travel(60)->seconds();

    expect($service->secondsUntilResend($user))->toBe(0);

    $service->issue($user);

    expect($user->otpCodes()->count())->toBe(2)
        ->and($user->otpCodes()->whereNull('used_at')->count())->toBe(1);
});

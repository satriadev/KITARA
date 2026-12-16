<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Exceptions\OtpThrottledException;
use App\Mail\OtpMail;
use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    public const EXPIRY_MINUTES = 5;

    public const MAX_ATTEMPTS = 5;

    public const RESEND_COOLDOWN_SECONDS = 60;

    public function issue(User $user): void
    {
        $cooldown = $this->secondsUntilResend($user);

        if ($cooldown > 0) {
            throw new OtpThrottledException($cooldown);
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::transaction(function () use ($user, $code): void {
            $user->otpCodes()->whereNull('used_at')->update(['used_at' => now()]);

            $user->otpCodes()->create([
                'code_hash' => Hash::make($code),
                'expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
                'attempts' => 0,
            ]);
        });

        Mail::to($user->email)->send(new OtpMail(
            code: $code,
            recipientName: $user->name,
            expiresInMinutes: self::EXPIRY_MINUTES,
        ));
    }

    public function verify(User $user, string $code): bool
    {
        $otp = $user->otpCodes()
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if ($otp === null || $this->isUnavailable($otp)) {
            return false;
        }

        if (! Hash::check(trim($code), $otp->code_hash)) {
            $otp->increment('attempts');

            return false;
        }

        $this->markVerified($user, $otp);

        return true;
    }

    public function secondsUntilResend(User $user): int
    {
        $latest = $user->otpCodes()->latest('id')->first();

        if ($latest === null || $latest->created_at === null) {
            return 0;
        }

        $availableAt = $latest->created_at->copy()->addSeconds(self::RESEND_COOLDOWN_SECONDS);

        if (now()->greaterThanOrEqualTo($availableAt)) {
            return 0;
        }

        return max(1, (int) ceil(now()->diffInSeconds($availableAt, false)));
    }

    private function isUnavailable(OtpCode $otp): bool
    {
        return $otp->expires_at->isPast() || $otp->attempts >= self::MAX_ATTEMPTS;
    }

    private function markVerified(User $user, OtpCode $otp): void
    {
        DB::transaction(function () use ($user, $otp): void {
            $otp->update(['used_at' => now()]);

            if ($user->email_verified_at === null) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }
        });
    }
}

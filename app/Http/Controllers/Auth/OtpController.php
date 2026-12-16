<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Exceptions\OtpThrottledException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\VerifyOtpRequest;
use App\Services\Auth\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OtpController extends Controller
{
    public function verify(VerifyOtpRequest $request, OtpService $otpService): RedirectResponse
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->route('login');
        }

        if (! $otpService->verify($user, $request->string('code')->toString())) {
            return back()->withErrors([
                'code' => 'Kode OTP tidak valid, kedaluwarsa, atau melebihi batas percobaan.',
            ]);
        }

        return redirect()->intended('/')->with('success', 'Email Anda berhasil diverifikasi.');
    }

    public function resend(Request $request, OtpService $otpService): RedirectResponse
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->route('login');
        }

        if ($user->email_verified_at !== null) {
            return redirect('/')->with('status', 'Email Anda sudah terverifikasi.');
        }

        try {
            $otpService->issue($user);
        } catch (OtpThrottledException $exception) {
            return back()->withErrors(['resend' => $exception->getMessage()]);
        }

        return back()->with('success', 'Kode OTP baru telah dikirim ke email Anda.');
    }
}

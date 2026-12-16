<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOtpVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->route('login');
        }

        if ($user->email_verified_at !== null) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            abort(403, 'Akun Anda belum terverifikasi OTP.');
        }

        return redirect()->route('otp.notice')
            ->with('warning', 'Silakan verifikasi kode OTP terlebih dahulu.');
    }
}

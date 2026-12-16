<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\Auth\LoginService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function store(LoginRequest $request, LoginService $loginService): RedirectResponse
    {
        $request->ensureIsNotRateLimited();

        $user = $loginService->authenticate(
            $request->string('email')->toString(),
            $request->string('password')->toString(),
        );

        if ($user === null) {
            $request->hitRateLimiter();

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        $request->clearRateLimiter();
        Auth::login($user);
        $request->session()->regenerate();

        return $user->email_verified_at === null
            ? redirect()->route('otp.notice')
            : redirect()->intended('/');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Anda telah keluar.');
    }
}

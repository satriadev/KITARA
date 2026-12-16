<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Data\Auth\RegistrationData;
use App\Enums\DisabilityType;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\Auth\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function store(RegisterRequest $request, RegistrationService $registrationService): RedirectResponse
    {
        $validated = $request->validated();
        $disabilityType = $validated['disability_type'] ?? null;

        $user = $registrationService->register(new RegistrationData(
            name: $validated['name'],
            email: $validated['email'],
            password: $validated['password'],
            role: Role::from($validated['role']),
            disabilityType: $disabilityType === null
                ? null
                : DisabilityType::from($disabilityType),
        ));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('otp.notice')
            ->with('success', 'Registrasi berhasil. Silakan verifikasi kode OTP yang dikirim ke email Anda.');
    }
}

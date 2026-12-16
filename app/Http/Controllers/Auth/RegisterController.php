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

class RegisterController extends Controller
{
    public function store(RegisterRequest $request, RegistrationService $registrationService): RedirectResponse
    {
        $validated = $request->validated();
        $disabilityType = $validated['disability_type'] ?? null;

        $registrationService->register(new RegistrationData(
            name: $validated['name'],
            email: $validated['email'],
            password: $validated['password'],
            role: Role::from($validated['role']),
            disabilityType: $disabilityType === null
                ? null
                : DisabilityType::from($disabilityType),
        ));

        return redirect('/')->with('success', 'Registrasi berhasil. Silakan verifikasi kode OTP yang dikirim ke email Anda.');
    }
}

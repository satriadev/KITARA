<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Data\Auth\RegistrationData;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class RegistrationService
{
    public function __construct(
        private OtpService $otpService,
    ) {}

    public function register(RegistrationData $data): User
    {
        if ($data->role === Role::Admin) {
            throw new InvalidArgumentException('Public registration cannot create an admin user.');
        }

        $user = User::create([
            'name' => $data->name,
            'email' => $data->email,
            'password' => Hash::make($data->password),
            'role' => $data->role,
            'disability_type' => $data->role === Role::Applicant ? $data->disabilityType : null,
        ]);

        $this->otpService->issue($user);

        return $user;
    }
}

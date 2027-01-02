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

        $user = new User;
        $user->name = $data->name;
        $user->email = $data->email;
        $user->password = Hash::make($data->password);
        $user->role = $data->role;
        $user->disability_type = $data->role === Role::Applicant ? $data->disabilityType : null;
        $user->save();

        $this->otpService->issue($user);

        return $user;
    }
}

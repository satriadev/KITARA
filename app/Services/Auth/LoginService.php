<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginService
{
    public function authenticate(string $email, string $password): ?User
    {
        $normalizedEmail = mb_strtolower(trim($email));

        $user = User::query()->where('email', $normalizedEmail)->first();

        if ($user === null || ! Hash::check($password, $user->password)) {
            return null;
        }

        return $user;
    }
}

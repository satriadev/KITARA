<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Role;
use App\Models\Training;
use App\Models\User;

class TrainingPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Training $training): bool
    {
        return true;
    }

    public function saveProgress(User $user): bool
    {
        return $user->role !== Role::Admin;
    }
}

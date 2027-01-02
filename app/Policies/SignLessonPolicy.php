<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Role;
use App\Models\SignLesson;
use App\Models\User;

class SignLessonPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, SignLesson $signLesson): bool
    {
        return true;
    }

    public function submit(User $user, ?SignLesson $signLesson = null): bool
    {
        return $user->role !== Role::Admin;
    }
}

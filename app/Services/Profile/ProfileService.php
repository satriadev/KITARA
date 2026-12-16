<?php

declare(strict_types=1);

namespace App\Services\Profile;

use App\Data\Profile\ProfileData;
use App\Models\User;

class ProfileService
{
    public function update(User $user, ProfileData $data): User
    {
        $user->fill([
            'name' => $data->name,
            'phone' => $data->phone,
            'bio' => $data->bio,
        ])->save();

        return $user;
    }
}

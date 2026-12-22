<?php

declare(strict_types=1);

namespace App\Services\Profile;

use App\Models\User;
use App\Services\Events\EvidenceStorageService;

final class AccountDeletionService
{
    public function __construct(private EvidenceStorageService $evidenceStorage) {}

    public function delete(User $user): void
    {
        $events = $user->organizedEvents()->get();

        foreach ($events as $event) {
            $this->evidenceStorage->deletePath($event->evidence_path);
        }

        User::query()->whereKey($user->getKey())->delete();
    }
}

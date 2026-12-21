<?php

declare(strict_types=1);

namespace App\Enums;

enum EventDecision: string
{
    case Approved = 'approved';
    case RevisionRequested = 'revision_requested';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Approved => 'Disetujui',
            self::RevisionRequested => 'Minta Revisi',
            self::Rejected => 'Ditolak',
        };
    }
}

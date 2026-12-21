<?php

declare(strict_types=1);

namespace App\Enums;

enum EventStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case RevisionRequested = 'revision_requested';
    case Rejected = 'rejected';
    case Finished = 'finished';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu Moderasi',
            self::Approved => 'Disetujui',
            self::RevisionRequested => 'Minta Revisi',
            self::Rejected => 'Ditolak',
            self::Finished => 'Selesai',
        };
    }
}

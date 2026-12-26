<?php

declare(strict_types=1);

namespace App\Enums;

enum JobStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu Moderasi',
            self::Approved => 'Disetujui',
            self::Rejected => 'Ditolak',
            self::Closed => 'Ditutup',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Approved => 'success',
            self::Rejected => 'danger',
            self::Closed => 'neutral',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Pending => 'clock',
            self::Approved => 'check-circle',
            self::Rejected => 'x-circle',
            self::Closed => 'lock-closed',
        };
    }

    public function guidance(): string
    {
        return match ($this) {
            self::Pending => 'Lowongan sedang ditinjau moderator dan tayang setelah disetujui.',
            self::Approved => 'Lowongan tayang dan sedang menerima lamaran.',
            self::Rejected => 'Perbaiki lowongan, lalu simpan untuk mengajukan moderasi ulang.',
            self::Closed => 'Lowongan ditutup dan tidak menerima lamaran baru.',
        };
    }
}

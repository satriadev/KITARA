<?php

declare(strict_types=1);

namespace App\Enums;

use App\Support\Enums\HasOptions;

enum ApplicationStatus: string
{
    use HasOptions;
    case Submitted = 'submitted';
    case Reviewed = 'reviewed';
    case Interview = 'interview';
    case Accepted = 'accepted';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Submitted => 'Dikirim',
            self::Reviewed => 'Ditinjau',
            self::Interview => 'Wawancara',
            self::Accepted => 'Diterima',
            self::Rejected => 'Ditolak',
        };
    }
}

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

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Submitted => 'neutral',
            self::Reviewed => 'warning',
            self::Interview => 'brand',
            self::Accepted => 'success',
            self::Rejected => 'danger',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Submitted => 'paper-airplane',
            self::Reviewed => 'eye',
            self::Interview => 'chat-bubble-left-right',
            self::Accepted => 'check-circle',
            self::Rejected => 'x-circle',
        };
    }

    public function progressPosition(): ?int
    {
        return match ($this) {
            self::Submitted => 0,
            self::Reviewed => 1,
            self::Interview => 2,
            self::Accepted => 3,
            self::Rejected => null,
        };
    }

    /**
     * @return list<self>
     */
    public static function track(): array
    {
        return [self::Submitted, self::Reviewed, self::Interview, self::Accepted];
    }
}

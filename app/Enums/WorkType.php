<?php

declare(strict_types=1);

namespace App\Enums;

use App\Support\Enums\HasOptions;

enum WorkType: string
{
    use HasOptions;
    case Onsite = 'onsite';
    case Remote = 'remote';
    case Hybrid = 'hybrid';

    public function label(): string
    {
        return match ($this) {
            self::Onsite => 'Di lokasi perusahaan',
            self::Remote => 'Jarak jauh (remote)',
            self::Hybrid => 'Hybrid',
        };
    }
}

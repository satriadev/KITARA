<?php

declare(strict_types=1);

namespace App\Enums;

use App\Support\Enums\HasOptions;

enum EventNeedType: string
{
    use HasOptions;
    case Volunteer = 'volunteer';
    case Goods = 'goods';
    case Fund = 'fund';

    public function label(): string
    {
        return match ($this) {
            self::Volunteer => 'Relawan',
            self::Goods => 'Barang',
            self::Fund => 'Dana',
        };
    }
}

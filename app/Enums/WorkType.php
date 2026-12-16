<?php

declare(strict_types=1);

namespace App\Enums;

enum WorkType: string
{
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

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $type) {
            $options[$type->value] = $type->label();
        }

        return $options;
    }
}

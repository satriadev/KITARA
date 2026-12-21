<?php

declare(strict_types=1);

namespace App\Support\Enums;

/**
 * Shared value-to-label map for string-backed enums that expose a
 * label() per case, so every select box can reuse the same shape.
 */
trait HasOptions
{
    abstract public function label(): string;

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}

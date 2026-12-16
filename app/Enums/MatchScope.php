<?php

declare(strict_types=1);

namespace App\Enums;

enum MatchScope: string
{
    case Matched = 'matched';
    case All = 'all';
}

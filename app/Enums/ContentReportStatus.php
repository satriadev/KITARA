<?php

declare(strict_types=1);

namespace App\Enums;

enum ContentReportStatus: string
{
    case Open = 'open';
    case Actioned = 'actioned';
    case Dismissed = 'dismissed';
}

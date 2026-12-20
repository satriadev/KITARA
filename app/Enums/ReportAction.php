<?php

declare(strict_types=1);

namespace App\Enums;

enum ReportAction: string
{
    case Actioned = 'actioned';
    case Dismissed = 'dismissed';

    public function status(): ContentReportStatus
    {
        return match ($this) {
            self::Actioned => ContentReportStatus::Actioned,
            self::Dismissed => ContentReportStatus::Dismissed,
        };
    }
}

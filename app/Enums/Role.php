<?php

declare(strict_types=1);

namespace App\Enums;

enum Role: string
{
    case Applicant = 'applicant';
    case General = 'general';
    case Employer = 'employer';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Applicant => 'Pelamar',
            self::General => 'Umum',
            self::Employer => 'Pemberi Kerja',
            self::Admin => 'Admin',
        };
    }
}

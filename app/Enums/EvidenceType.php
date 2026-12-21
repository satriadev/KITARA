<?php

declare(strict_types=1);

namespace App\Enums;

use App\Support\Enums\HasOptions;

enum EvidenceType: string
{
    use HasOptions;
    case IdentityCard = 'identity_card';
    case IntroductionLetter = 'introduction_letter';
    case SocialLink = 'social_link';

    public function label(): string
    {
        return match ($this) {
            self::IdentityCard => 'Kartu Identitas atau Pelajar',
            self::IntroductionLetter => 'Surat Pengantar',
            self::SocialLink => 'Tautan Media Sosial Komunitas',
        };
    }
}

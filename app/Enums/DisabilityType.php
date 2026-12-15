<?php

declare(strict_types=1);

namespace App\Enums;

enum DisabilityType: string
{
    case Physical = 'physical';
    case Deaf = 'deaf';
    case SpeechImpaired = 'speech_impaired';
}

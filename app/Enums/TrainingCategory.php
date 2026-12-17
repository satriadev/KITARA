<?php

declare(strict_types=1);

namespace App\Enums;

enum TrainingCategory: string
{
    case Interview = 'interview';
    case AnswerBuilding = 'answer_building';
    case Technical = 'technical';

    public function label(): string
    {
        return match ($this) {
            self::Interview => 'Wawancara',
            self::AnswerBuilding => 'Penyusunan Jawaban',
            self::Technical => 'Teknis',
        };
    }
}

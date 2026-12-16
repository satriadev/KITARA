<?php

declare(strict_types=1);

namespace App\Data\Matching;

use App\Enums\SkillType;

readonly class SkillRequirement
{
    public function __construct(
        public int $skillId,
        public SkillType $type,
    ) {}
}

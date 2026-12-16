<?php

declare(strict_types=1);

namespace App\Data\Matching;

readonly class MatchResult
{
    /**
     * @param  list<int>  $matchedSkillIds
     * @param  list<int>  $missingSkillIds
     */
    public function __construct(
        public int $percentage,
        public array $matchedSkillIds,
        public array $missingSkillIds,
    ) {}
}

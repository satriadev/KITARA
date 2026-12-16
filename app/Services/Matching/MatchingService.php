<?php

declare(strict_types=1);

namespace App\Services\Matching;

use App\Data\Matching\MatchResult;
use App\Data\Matching\SkillRequirement;
use App\Enums\SkillType;

class MatchingService
{
    public function __construct(
        private int $requiredWeight,
        private int $optionalWeight,
    ) {}

    /**
     * Pure scoring: weighted percentage of the job requirements covered
     * by the applicant skills. A job without requirements scores 100.
     *
     * @param  list<int>  $applicantSkillIds
     * @param  list<SkillRequirement>  $requirements
     */
    public function score(array $applicantSkillIds, array $requirements): MatchResult
    {
        $totalWeight = 0;
        $matchedWeight = 0;
        $matchedSkillIds = [];
        $missingSkillIds = [];

        foreach ($requirements as $requirement) {
            $weight = $this->weightOf($requirement);
            $totalWeight += $weight;

            $isMatched = in_array($requirement->skillId, $applicantSkillIds, true);

            if ($isMatched) {
                $matchedWeight += $weight;
                $matchedSkillIds[] = $requirement->skillId;
            }

            if (! $isMatched) {
                $missingSkillIds[] = $requirement->skillId;
            }
        }

        return new MatchResult(
            percentage: $this->percentage($matchedWeight, $totalWeight),
            matchedSkillIds: $matchedSkillIds,
            missingSkillIds: $missingSkillIds,
        );
    }

    private function percentage(int $matchedWeight, int $totalWeight): int
    {
        if ($totalWeight === 0) {
            return 100;
        }

        return (int) round($matchedWeight / $totalWeight * 100);
    }

    private function weightOf(SkillRequirement $requirement): int
    {
        return match ($requirement->type) {
            SkillType::Required => $this->requiredWeight,
            SkillType::Optional => $this->optionalWeight,
        };
    }
}

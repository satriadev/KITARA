<?php

declare(strict_types=1);

use App\Data\Matching\SkillRequirement;
use App\Enums\SkillType;
use App\Services\Matching\MatchingService;

const EXCEL = 1;
const WRITTEN_COMMUNICATION = 2;
const BASIC_DESIGN = 3;

it('calculates the weighted match percentage', function () {
    $service = new MatchingService(requiredWeight: 3, optionalWeight: 1);
    $requirements = [
        new SkillRequirement(skillId: EXCEL, type: SkillType::Required),
        new SkillRequirement(skillId: WRITTEN_COMMUNICATION, type: SkillType::Required),
        new SkillRequirement(skillId: BASIC_DESIGN, type: SkillType::Optional),
    ];

    $result = $service->score(applicantSkillIds: [EXCEL, BASIC_DESIGN], requirements: $requirements);

    expect($result->percentage)->toBe(57)
        ->and($result->matchedSkillIds)->toBe([EXCEL, BASIC_DESIGN])
        ->and($result->missingSkillIds)->toBe([WRITTEN_COMMUNICATION]);
});

it('returns 100 when every requirement is matched', function () {
    $service = new MatchingService(requiredWeight: 3, optionalWeight: 1);
    $requirements = [new SkillRequirement(EXCEL, SkillType::Required), new SkillRequirement(BASIC_DESIGN, SkillType::Optional)];

    expect($service->score([EXCEL, BASIC_DESIGN], $requirements)->percentage)->toBe(100);
});

it('returns 0 when nothing is matched', function () {
    $service = new MatchingService(requiredWeight: 3, optionalWeight: 1);
    $requirements = [new SkillRequirement(EXCEL, SkillType::Required)];

    $result = $service->score([], $requirements);

    expect($result->percentage)->toBe(0)->and($result->missingSkillIds)->toBe([EXCEL]);
});

it('treats a job without requirements as a full match', function () {
    $service = new MatchingService(requiredWeight: 3, optionalWeight: 1);

    expect($service->score([EXCEL], [])->percentage)->toBe(100);
});

it('ignores applicant skills the job does not ask for', function () {
    $service = new MatchingService(requiredWeight: 3, optionalWeight: 1);
    $requirements = [new SkillRequirement(EXCEL, SkillType::Required)];

    expect($service->score([EXCEL, BASIC_DESIGN, WRITTEN_COMMUNICATION], $requirements)->percentage)->toBe(100);
});

it('penalises a missing required skill more than a missing optional one', function () {
    $service = new MatchingService(requiredWeight: 3, optionalWeight: 1);
    $requirements = [
        new SkillRequirement(EXCEL, SkillType::Required),
        new SkillRequirement(BASIC_DESIGN, SkillType::Optional),
    ];

    $missingRequired = $service->score([BASIC_DESIGN], $requirements)->percentage;
    $missingOptional = $service->score([EXCEL], $requirements)->percentage;

    expect($missingOptional)->toBeGreaterThan($missingRequired);
});

<?php

declare(strict_types=1);

use App\Enums\ApplicationStatus;
use App\Enums\DisabilityType;
use App\Enums\JobStatus;
use App\Enums\Role;
use App\Enums\SkillType;
use App\Enums\TrainingCategory;

it('defines the expected role values', function () {
    expect(array_column(Role::cases(), 'value'))
        ->toBe(['applicant', 'general', 'employer', 'admin']);
});

it('defines the expected disability type values', function () {
    expect(array_column(DisabilityType::cases(), 'value'))
        ->toBe(['physical', 'deaf', 'speech_impaired']);
});

it('defines the expected job status values', function () {
    expect(array_column(JobStatus::cases(), 'value'))
        ->toBe(['pending', 'approved', 'rejected', 'closed']);
});

it('defines the expected skill type values', function () {
    expect(array_column(SkillType::cases(), 'value'))->toBe(['required', 'optional']);
});

it('defines the expected application status values', function () {
    expect(array_column(ApplicationStatus::cases(), 'value'))
        ->toBe(['submitted', 'reviewed', 'interview', 'accepted', 'rejected']);
});

it('defines the expected training category values', function () {
    expect(array_column(TrainingCategory::cases(), 'value'))
        ->toBe(['interview', 'answer_building', 'technical']);
});

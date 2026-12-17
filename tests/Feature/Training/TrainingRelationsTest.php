<?php

declare(strict_types=1);

use App\Enums\TrainingCategory;
use App\Models\Skill;
use App\Models\Training;
use App\Models\TrainingProgress;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;

it('links trainings to skills and progress, and users to their progress', function () {
    $applicant = User::factory()->applicant()->create();
    $training = Training::factory()->create(['category' => TrainingCategory::Technical]);
    $skill = Skill::factory()->create();
    $training->skills()->attach($skill);
    $progress = TrainingProgress::factory()->create([
        'user_id' => $applicant->id,
        'training_id' => $training->id,
        'completed_steps' => [1, 2],
    ]);

    $training->load('skills', 'progress');
    $progress->load('user', 'training');

    expect($training->category)->toBe(TrainingCategory::Technical)
        ->and($training->skills->first()?->is($skill))->toBeTrue()
        ->and($training->progress->first()?->is($progress))->toBeTrue()
        ->and($progress->completed_steps)->toBe([1, 2])
        ->and($progress->completed_at)->toBeNull()
        ->and($progress->user->is($applicant))->toBeTrue()
        ->and($progress->training->is($training))->toBeTrue()
        ->and($applicant->trainingProgress()->first()?->is($progress))->toBeTrue()
        ->and($skill->trainings()->first()?->is($training))->toBeTrue();
});

it('prevents duplicate progress for the same user and training', function () {
    $progress = TrainingProgress::factory()->create();

    TrainingProgress::factory()->create([
        'user_id' => $progress->user_id,
        'training_id' => $progress->training_id,
    ]);
})->throws(UniqueConstraintViolationException::class);

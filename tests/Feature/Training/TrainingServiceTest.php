<?php

declare(strict_types=1);

use App\Enums\TrainingCategory;
use App\Models\Training;
use App\Models\TrainingProgress;
use App\Models\User;
use App\Services\Training\TrainingService;

it('lists modules with only the given user progress', function () {
    $applicant = User::factory()->applicant()->create();
    $other = User::factory()->applicant()->create();

    $beta = Training::factory()->create([
        'title' => 'Beta',
        'category' => TrainingCategory::Technical,
    ]);
    $alpha = Training::factory()->create([
        'title' => 'Alpha',
        'category' => TrainingCategory::Technical,
    ]);
    TrainingProgress::factory()->create([
        'user_id' => $applicant->id,
        'training_id' => $alpha->id,
        'completed_steps' => [1],
    ]);
    TrainingProgress::factory()->create([
        'user_id' => $other->id,
        'training_id' => $alpha->id,
        'completed_steps' => [1, 2],
    ]);

    $trainings = app(TrainingService::class)->list($applicant);

    expect($trainings->modelKeys())->toBe([$alpha->id, $beta->id])
        ->and($trainings->firstWhere('id', $alpha->id)?->progress->first()?->completed_steps)
        ->toBe([1])
        ->and($trainings->firstWhere('id', $beta->id)?->progress)->toBeEmpty();
});

it('marks steps in order, keeps marking idempotent, and completes the module', function () {
    $applicant = User::factory()->applicant()->create();
    $training = Training::factory()->create([
        'steps' => [
            ['title' => 'Satu', 'body' => 'Isi satu'],
            ['title' => 'Dua', 'body' => 'Isi dua'],
            ['title' => 'Tiga', 'body' => 'Isi tiga'],
        ],
    ]);
    $service = app(TrainingService::class);

    $progress = $service->markStepDone($applicant, $training, 2);

    expect($progress->completed_steps)->toBe([2])
        ->and($progress->completed_at)->toBeNull();

    $progress = $service->markStepDone($applicant, $training, 2);
    $progress = $service->markStepDone($applicant, $training, 1);

    expect($progress->completed_steps)->toBe([1, 2])
        ->and($progress->completed_at)->toBeNull()
        ->and(TrainingProgress::query()->count())->toBe(1);

    $progress = $service->markStepDone($applicant, $training, 3);

    expect($progress->completed_steps)->toBe([1, 2, 3])
        ->and($progress->completed_at)->not->toBeNull();
});

it('rejects a step outside the module steps', function (int $step) {
    $applicant = User::factory()->applicant()->create();
    $training = Training::factory()->create();

    app(TrainingService::class)->markStepDone($applicant, $training, $step);
})->with([0, 3, -1])->throws(InvalidArgumentException::class);

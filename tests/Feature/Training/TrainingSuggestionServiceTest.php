<?php

declare(strict_types=1);

use App\Models\Skill;
use App\Models\Training;
use App\Services\Training\TrainingSuggestionService;

it('suggests each module once for the missing skills it covers', function () {
    $excel = Skill::factory()->create(['name' => 'Microsoft Excel']);
    $writing = Skill::factory()->create(['name' => 'Komunikasi Tulis']);
    $design = Skill::factory()->create(['name' => 'Desain Dasar']);

    $excelTraining = Training::factory()->create(['title' => 'Belajar Excel']);
    $excelTraining->skills()->attach([$excel->id, $writing->id]);

    $writingTraining = Training::factory()->create(['title' => 'Menulis Surat']);
    $writingTraining->skills()->attach($writing);

    $designTraining = Training::factory()->create(['title' => 'Dasar Desain']);
    $designTraining->skills()->attach($design);

    $suggestions = app(TrainingSuggestionService::class)
        ->forMissingSkills([$excel->id, $writing->id]);

    expect($suggestions->modelKeys())->toBe([$excelTraining->id, $writingTraining->id])
        ->and($suggestions->firstWhere('id', $excelTraining->id)?->skills->modelKeys())
        ->toBe([$writing->id, $excel->id]);
});

it('returns no suggestions when no missing skill has a module', function () {
    $design = Skill::factory()->create(['name' => 'Desain Dasar']);
    Training::factory()->create(['title' => 'Belajar Excel'])
        ->skills()->attach($design);
    $service = app(TrainingSuggestionService::class);

    expect($service->forMissingSkills([]))->toBeEmpty()
        ->and($service->forMissingSkills([9999]))->toBeEmpty();
});

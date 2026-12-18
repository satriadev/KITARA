<?php

declare(strict_types=1);

use App\Enums\TrainingCategory;
use App\Models\Skill;
use App\Models\Training;
use Database\Seeders\SkillSeeder;
use Database\Seeders\TrainingSeeder;

it('seeds eight training modules with steps and mapped skills', function () {
    $this->seed([SkillSeeder::class, TrainingSeeder::class]);

    expect(Training::query()->count())->toBe(8)
        ->and(Training::query()->where('category', TrainingCategory::Interview)->count())->toBe(1)
        ->and(Training::query()->where('category', TrainingCategory::AnswerBuilding)->count())->toBe(2)
        ->and(Training::query()->where('category', TrainingCategory::Technical)->count())->toBe(5);

    foreach (Training::query()->with('skills')->get() as $training) {
        expect($training->steps)->toHaveCount(5)
            ->and($training->skills)->not->toBeEmpty();

        foreach ($training->steps as $step) {
            expect($step)->toHaveKeys(['title', 'body'])
                ->and($step['title'])->not->toBeEmpty()
                ->and($step['body'])->not->toBeEmpty();
        }
    }

    $excel = Training::query()->where('slug', 'excel-dasar-untuk-pekerjaan-administrasi')->firstOrFail();
    $excelSkill = Skill::query()->where('name', 'Microsoft Excel')->firstOrFail();

    expect($excel->skills->pluck('name')->all())
        ->toContain('Microsoft Excel', 'Entri Data')
        ->and($excelSkill->trainings()->whereKey($excel->id)->exists())->toBeTrue();
});

it('can run the training seeder more than once without duplicating data', function () {
    $this->seed([SkillSeeder::class, TrainingSeeder::class]);
    $this->seed([SkillSeeder::class, TrainingSeeder::class]);

    expect(Training::query()->count())->toBe(8)
        ->and(Skill::query()->count())->toBe(30);
});

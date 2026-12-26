<?php

declare(strict_types=1);

use App\Models\QuizQuestion;
use App\Models\SignLesson;
use Database\Seeders\SignLessonSeeder;

it('seeds seven lessons with thirty-one questions from the content pack', function () {
    $this->seed(SignLessonSeeder::class);

    expect(SignLesson::query()->count())->toBe(7)
        ->and(QuizQuestion::query()->count())->toBe(31)
        ->and(SignLesson::query()->where('level', 1)->count())->toBe(3)
        ->and(SignLesson::query()->where('level', 2)->count())->toBe(2)
        ->and(SignLesson::query()->where('level', 3)->count())->toBe(2);

    foreach (SignLesson::query()->with('questions')->get() as $lesson) {
        expect($lesson->description)->not->toBeEmpty()
            ->and($lesson->transcript)->not->toBeEmpty()
            ->and($lesson->questions)->not->toBeEmpty();

        if ($lesson->video_url !== null) {
            expect($lesson->video_url)->toStartWith('https://www.youtube.com/watch?v=');
        }

        foreach ($lesson->questions as $question) {
            expect($question->options)->toHaveCount(4)
                ->and(array_unique($question->options))->toHaveCount(4)
                ->and($question->correct_index)->toBeBetween(0, 3)
                ->and($question->explanation)->not->toBeEmpty();
        }
    }
});

it('can run the sign lesson seeder more than once without duplicating data', function () {
    $this->seed(SignLessonSeeder::class);
    $this->seed(SignLessonSeeder::class);

    expect(SignLesson::query()->count())->toBe(7)
        ->and(QuizQuestion::query()->count())->toBe(31);
});

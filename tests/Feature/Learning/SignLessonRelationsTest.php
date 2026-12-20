<?php

declare(strict_types=1);

use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\SignLesson;
use App\Models\User;

it('links lessons to questions and attempts, and users to their attempts', function () {
    $applicant = User::factory()->applicant()->create();
    $lesson = SignLesson::factory()->create(['level' => 2]);
    $question = QuizQuestion::factory()->create([
        'sign_lesson_id' => $lesson->id,
        'options' => ['Satu', 'Dua', 'Tiga', 'Empat'],
        'correct_index' => 2,
    ]);
    $attempt = QuizAttempt::factory()->create([
        'user_id' => $applicant->id,
        'sign_lesson_id' => $lesson->id,
        'score' => 3,
        'total' => 4,
        'answers' => [2, 0, 1, 3],
    ]);

    $lesson->load('questions', 'attempts');
    $question->load('signLesson');
    $attempt->load('user', 'signLesson');

    expect($lesson->level)->toBe(2)
        ->and($lesson->video_url)->toBeNull()
        ->and($lesson->questions->first()?->is($question))->toBeTrue()
        ->and($lesson->attempts->first()?->is($attempt))->toBeTrue()
        ->and($question->options)->toBe(['Satu', 'Dua', 'Tiga', 'Empat'])
        ->and($question->correct_index)->toBe(2)
        ->and($question->signLesson->is($lesson))->toBeTrue()
        ->and($attempt->answers)->toBe([2, 0, 1, 3])
        ->and($attempt->user->is($applicant))->toBeTrue()
        ->and($attempt->signLesson->is($lesson))->toBeTrue()
        ->and($applicant->quizAttempts()->first()?->is($attempt))->toBeTrue();
});

it('deletes questions and attempts when their lesson is deleted', function () {
    $lesson = SignLesson::factory()->create();
    QuizQuestion::factory()->create(['sign_lesson_id' => $lesson->id]);
    QuizAttempt::factory()->create(['sign_lesson_id' => $lesson->id]);

    $lesson->delete();

    expect(QuizQuestion::query()->count())->toBe(0)
        ->and(QuizAttempt::query()->count())->toBe(0);
});

it('deletes attempts when their user is deleted', function () {
    $applicant = User::factory()->applicant()->create();
    QuizAttempt::factory()->create(['user_id' => $applicant->id]);

    $applicant->delete();

    expect(QuizAttempt::query()->count())->toBe(0);
});

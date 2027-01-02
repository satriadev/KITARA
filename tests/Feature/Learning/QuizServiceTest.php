<?php

declare(strict_types=1);

use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\SignLesson;
use App\Models\User;
use App\Services\Learning\QuizService;

/**
 * @param  list<int>  $correctIndexes
 */
function lessonWithQuiz(array $correctIndexes): SignLesson
{
    $lesson = SignLesson::factory()->create();

    foreach ($correctIndexes as $correctIndex) {
        QuizQuestion::factory()->create([
            'sign_lesson_id' => $lesson->id,
            'options' => ['Satu', 'Dua', 'Tiga', 'Empat'],
            'correct_index' => $correctIndex,
        ]);
    }

    return $lesson;
}

it('stores a submission with the number of correct answers as the score', function () {
    $applicant = User::factory()->applicant()->create();
    $lesson = lessonWithQuiz([0, 1, 2]);

    $attempt = app(QuizService::class)->submit($applicant, $lesson, [0, 0, 2]);

    expect($attempt->user_id)->toBe($applicant->id)
        ->and($attempt->sign_lesson_id)->toBe($lesson->id)
        ->and($attempt->score)->toBe(2)
        ->and($attempt->total)->toBe(3)
        ->and($attempt->answers)->toBe([0, 0, 2]);
});

it('rejects answers that do not match the questions', function () {
    $applicant = User::factory()->applicant()->create();
    $lesson = lessonWithQuiz([0, 1]);

    app(QuizService::class)->submit($applicant, $lesson, [0]);
})->throws(InvalidArgumentException::class, 'Jumlah jawaban tidak sesuai dengan jumlah soal.');

it('rejects an answer outside the options', function () {
    $applicant = User::factory()->applicant()->create();
    $lesson = lessonWithQuiz([0, 1]);

    app(QuizService::class)->submit($applicant, $lesson, [0, 9]);
})->throws(InvalidArgumentException::class, 'Jawaban tidak valid.');

it('rejects a lesson without questions', function () {
    $applicant = User::factory()->applicant()->create();
    $lesson = SignLesson::factory()->create();

    app(QuizService::class)->submit($applicant, $lesson, []);
})->throws(InvalidArgumentException::class, 'Tidak ada soal untuk materi ini.');

it('records a quiz attempt posted by an applicant', function () {
    $applicant = User::factory()->applicant()->create();
    $lesson = lessonWithQuiz([0, 1, 2]);

    $this->actingAs($applicant)
        ->post(route('sign-lessons.quiz.store', $lesson), ['answers' => [0, 0, 2]])
        ->assertRedirect()
        ->assertSessionHas('success', 'Kuis selesai. Skor Anda 2 dari 3.');

    $this->assertDatabaseHas('quiz_attempts', [
        'user_id' => $applicant->id,
        'sign_lesson_id' => $lesson->id,
        'score' => 2,
        'total' => 3,
    ]);
});

it('requires every question to be answered over HTTP', function () {
    $applicant = User::factory()->applicant()->create();
    $lesson = lessonWithQuiz([0, 1, 2]);

    $this->actingAs($applicant)
        ->post(route('sign-lessons.quiz.store', $lesson), ['answers' => [0, 1]])
        ->assertSessionHasErrors('answers');

    expect(QuizAttempt::query()->count())->toBe(0);
});

it('allows employers to submit a quiz and forbids admins', function () {
    $employer = User::factory()->employer()->create();
    $admin = User::factory()->admin()->create();
    $lesson = lessonWithQuiz([0, 1]);

    $this->actingAs($admin)
        ->post(route('sign-lessons.quiz.store', $lesson), ['answers' => [0, 1]])
        ->assertForbidden();

    expect(QuizAttempt::query()->count())->toBe(0);

    $this->actingAs($employer)
        ->post(route('sign-lessons.quiz.store', $lesson), ['answers' => [0, 1]])
        ->assertRedirect();

    expect(QuizAttempt::query()->count())->toBe(1);
});

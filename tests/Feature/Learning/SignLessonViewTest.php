<?php

declare(strict_types=1);

use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\SignLesson;
use App\Models\User;

it('shows sign lessons to applicants and general users', function (string $role) {
    $user = match ($role) {
        'applicant' => User::factory()->applicant()->create(),
        'general' => User::factory()->general()->create(),
    };

    SignLesson::factory()->create(['title' => 'Materi Salam']);

    $this->actingAs($user)
        ->get(route('sign-lessons.index'))
        ->assertOk()
        ->assertSee('Materi Salam');
})->with(['applicant', 'general']);

it('shows lesson transcript and quiz with attempt history', function () {
    $applicant = User::factory()->applicant()->create();
    $lesson = SignLesson::factory()->create([
        'title' => 'Dasar Alfabet',
        'transcript' => 'Transkrip materi dasar.',
    ]);

    QuizQuestion::factory()->create([
        'sign_lesson_id' => $lesson->id,
        'question' => 'Apa bentuk isyarat ini?',
        'options' => ['A', 'B', 'C', 'D'],
        'correct_index' => 0,
    ]);

    QuizAttempt::factory()->create([
        'user_id' => $applicant->id,
        'sign_lesson_id' => $lesson->id,
        'score' => 3,
        'total' => 4,
    ]);

    $this->actingAs($applicant)
        ->get(route('sign-lessons.show', $lesson))
        ->assertOk()
        ->assertSee('Dasar Alfabet')
        ->assertSee('Transkrip materi dasar.')
        ->assertSee('Apa bentuk isyarat ini?')
        ->assertSee('3 dari 4');
});

it('does not show another users attempt history', function () {
    $applicant = User::factory()->applicant()->create();
    $otherApplicant = User::factory()->applicant()->create();
    $lesson = SignLesson::factory()->create();

    QuizAttempt::factory()->create([
        'user_id' => $otherApplicant->id,
        'sign_lesson_id' => $lesson->id,
        'score' => 1,
        'total' => 4,
    ]);

    $this->actingAs($applicant)
        ->get(route('sign-lessons.show', $lesson))
        ->assertOk()
        ->assertDontSee('1 dari 4');
});

it('uses a separate radio group for every quiz question', function () {
    $applicant = User::factory()->applicant()->create();
    $lesson = SignLesson::factory()->create(['title' => 'Kuis Terpisah']);

    QuizQuestion::factory()->count(2)->create([
        'sign_lesson_id' => $lesson->id,
        'options' => ['Pertama', 'Kedua', 'Ketiga', 'Keempat'],
        'correct_index' => 0,
    ]);

    $this->actingAs($applicant)
        ->get(route('sign-lessons.show', $lesson))
        ->assertOk()
        ->assertSee('name="answers[0]"', false)
        ->assertSee('name="answers[1]"', false)
        ->assertDontSee('name="answers[]"', false);
});

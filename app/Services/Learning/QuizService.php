<?php

declare(strict_types=1);

namespace App\Services\Learning;

use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\SignLesson;
use App\Models\User;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class QuizService
{
    /**
     * Score a quiz submission and store it as an attempt (F4-A3).
     *
     * Answers are positional: the answer at index i is for the i-th
     * question of the lesson in id order. The stored score is the
     * number of correct answers out of the total questions.
     *
     * @param  list<int>  $answers
     */
    public function submit(User $user, SignLesson $lesson, array $answers): QuizAttempt
    {
        $questions = $lesson->questions()->orderBy('id')->get();
        $this->ensureAnswersMatch($answers, $questions);

        $score = 0;
        foreach ($questions as $index => $question) {
            if ($answers[$index] === $question->correct_index) {
                $score++;
            }
        }

        return QuizAttempt::query()->create([
            'user_id' => $user->id,
            'sign_lesson_id' => $lesson->id,
            'score' => $score,
            'total' => $questions->count(),
            'answers' => $answers,
        ]);
    }

    /**
     * @param  list<int>  $answers
     * @param  Collection<int, QuizQuestion>  $questions
     */
    private function ensureAnswersMatch(array $answers, Collection $questions): void
    {
        if ($questions->isEmpty()) {
            throw new InvalidArgumentException('Tidak ada soal untuk materi ini.');
        }

        if (count($answers) !== $questions->count()) {
            throw new InvalidArgumentException('Jumlah jawaban tidak sesuai dengan jumlah soal.');
        }

        foreach ($questions as $index => $question) {
            $answer = $answers[$index];
            if ($answer < 0 || $answer >= count($question->options)) {
                throw new InvalidArgumentException('Jawaban tidak valid.');
            }
        }
    }
}

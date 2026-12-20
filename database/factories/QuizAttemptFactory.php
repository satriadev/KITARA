<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\QuizAttempt;
use App\Models\SignLesson;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuizAttempt>
 */
class QuizAttemptFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->applicant(),
            'sign_lesson_id' => SignLesson::factory(),
            'score' => 0,
            'total' => 4,
            'answers' => [0, 1, 2, 3],
        ];
    }
}

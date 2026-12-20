<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\QuizQuestion;
use App\Models\SignLesson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuizQuestion>
 */
class QuizQuestionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $options = [];
        for ($index = 0; $index < 4; $index++) {
            $options[] = fake()->unique()->sentence(3);
        }

        return [
            'sign_lesson_id' => SignLesson::factory(),
            'question' => fake()->sentence().'?',
            'options' => $options,
            'correct_index' => fake()->numberBetween(0, 3),
            'explanation' => fake()->sentence(),
        ];
    }
}

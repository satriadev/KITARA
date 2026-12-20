<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\SignLesson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SignLesson>
 */
class SignLessonFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(3),
            'level' => fake()->numberBetween(1, 3),
            'description' => fake()->sentence(),
            'video_url' => null,
            'transcript' => fake()->paragraphs(2, true),
        ];
    }
}

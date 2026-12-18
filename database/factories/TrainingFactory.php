<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TrainingCategory;
use App\Models\Training;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Training>
 */
class TrainingFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = Str::title(fake()->unique()->words(3, true));

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'category' => fake()->randomElement(TrainingCategory::cases()),
            'summary' => fake()->sentence(),
            'steps' => [
                ['title' => 'Langkah pertama', 'body' => fake()->paragraph()],
                ['title' => 'Langkah kedua', 'body' => fake()->paragraph()],
            ],
        ];
    }
}

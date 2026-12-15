<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\JobStatus;
use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Job>
 */
class JobFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employer_id' => User::factory()->employer(),
            'title' => fake()->jobTitle(),
            'description' => fake()->paragraph(),
            'location' => fake()->city(),
            'work_type' => fake()->randomElement(['onsite', 'remote', 'hybrid']),
            'salary_note' => fake()->optional()->sentence(4),
            'deadline_at' => now()->addDays(30),
            'status' => JobStatus::Pending,
            'moderation_note' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => JobStatus::Approved,
            'reviewed_at' => now(),
        ]);
    }

    public function closed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => JobStatus::Closed,
        ]);
    }
}

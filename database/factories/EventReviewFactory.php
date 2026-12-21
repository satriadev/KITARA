<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\EventDecision;
use App\Models\Event;
use App\Models\EventReview;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EventReview>
 */
class EventReviewFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'admin_id' => User::factory()->admin(),
            'decision' => EventDecision::Approved,
            'note' => fake()->sentence(),
        ];
    }
}

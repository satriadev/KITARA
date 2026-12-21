<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\EventStatus;
use App\Enums\EvidenceType;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organizer_id' => User::factory()->general(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'starts_at' => now()->addDays(14),
            'location' => fake()->city(),
            'is_online' => false,
            'needs' => [
                'types' => ['volunteer'],
                'notes' => fake()->sentence(),
            ],
            'fund_plan' => fake()->optional()->sentence(),
            'organizer_name' => fake()->company(),
            'city' => fake()->city(),
            'whatsapp_number' => fake()->numerify('62812########'),
            'contact_consent' => true,
            'evidence_type' => EvidenceType::SocialLink,
            'evidence_path' => null,
            'evidence_url' => fake()->url(),
            'status' => EventStatus::Pending,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => EventStatus::Approved,
        ]);
    }

    public function online(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_online' => true,
            'location' => null,
        ]);
    }
}

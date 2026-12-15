<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\DisabilityType;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => Role::Applicant,
            'disability_type' => DisabilityType::Physical,
            'phone' => fake()->optional()->phoneNumber(),
            'bio' => fake()->optional()->sentence(),
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => Role::Admin,
            'disability_type' => null,
        ]);
    }

    public function employer(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => Role::Employer,
            'disability_type' => null,
        ]);
    }

    public function general(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => Role::General,
            'disability_type' => null,
        ]);
    }

    public function applicant(DisabilityType $type = DisabilityType::Physical): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => Role::Applicant,
            'disability_type' => $type,
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }
}

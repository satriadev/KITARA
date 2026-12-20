<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ContentReportStatus;
use App\Models\ContentReport;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ContentReport> */
class ContentReportFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'reporter_id' => User::factory(),
            'reportable_type' => Post::class,
            'reportable_id' => Post::factory(),
            'reason' => fake()->sentence(),
            'status' => ContentReportStatus::Open,
            'handled_by' => null,
            'handled_at' => null,
        ];
    }
}

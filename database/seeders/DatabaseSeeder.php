<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SkillSeeder::class,
            TrainingSeeder::class,
            SignLessonSeeder::class,
            AccommodationSeeder::class,
            DemoUserSeeder::class,
            JobSeeder::class,
            ApplicationSeeder::class,
            EventSeeder::class,
            CommunityDemoSeeder::class,
            DemoActivitySeeder::class,
        ]);
    }
}

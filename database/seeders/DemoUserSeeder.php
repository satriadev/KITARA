<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\DisabilityType;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'email' => 'admin@kitara.test',
                'name' => 'Admin KITARA',
                'role' => Role::Admin,
                'disability_type' => null,
            ],
            [
                'email' => 'employer@kitara.test',
                'name' => 'PT Sinar Inklusif',
                'role' => Role::Employer,
                'disability_type' => null,
            ],
            [
                'email' => 'applicant.deaf@kitara.test',
                'name' => 'Rina Kartika',
                'role' => Role::Applicant,
                'disability_type' => DisabilityType::Deaf,
            ],
            [
                'email' => 'applicant.physical@kitara.test',
                'name' => 'Budi Santoso',
                'role' => Role::Applicant,
                'disability_type' => DisabilityType::Physical,
            ],
            [
                'email' => 'volunteer@kitara.test',
                'name' => 'Dewi Relawan',
                'role' => Role::General,
                'disability_type' => null,
            ],
        ];

        foreach ($users as $user) {
            User::query()->updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => 'password',
                    'role' => $user['role'],
                    'disability_type' => $user['disability_type'],
                    'email_verified_at' => now(),
                ],
            );
        }
    }
}

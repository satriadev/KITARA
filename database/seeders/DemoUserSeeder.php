<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\DisabilityType;
use App\Enums\Role;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /** @var list<array{email: string, name: string, role: Role, disability_type: ?DisabilityType, phone: string, bio: string, skills: list<string>}> $accounts */
        $accounts = require database_path('seeders/data/demo_users.php');
        $skillIds = Skill::query()->pluck('id', 'name');

        foreach ($accounts as $account) {
            $user = $this->upsertUser($account);
            $this->syncApplicantSkills($user, $account['skills'], $skillIds->all());
        }
    }

    /**
     * @param  array{email: string, name: string, role: Role, disability_type: ?DisabilityType, phone: string, bio: string, skills: list<string>}  $account
     */
    private function upsertUser(array $account): User
    {
        return User::query()->updateOrCreate(
            ['email' => $account['email']],
            [
                'name' => $account['name'],
                'password' => 'password',
                'role' => $account['role'],
                'disability_type' => $account['disability_type'],
                'phone' => $account['phone'],
                'bio' => $account['bio'],
                'email_verified_at' => now(),
            ],
        );
    }

    /**
     * @param  list<string>  $skillNames
     * @param  array<string, int>  $skillIdsByName
     */
    private function syncApplicantSkills(User $user, array $skillNames, array $skillIdsByName): void
    {
        if ($skillNames === []) {
            return;
        }

        $ids = [];
        foreach ($skillNames as $name) {
            if (isset($skillIdsByName[$name])) {
                $ids[] = $skillIdsByName[$name];
            }
        }

        $user->skills()->sync($ids);
    }
}

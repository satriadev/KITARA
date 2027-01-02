<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /** @var list<array{job_title: string, applicant: string, status: ApplicationStatus, days_ago: int, message: string}> $applications */
        $applications = require database_path('seeders/data/demo_applications.php');

        $jobIds = Job::query()->pluck('id', 'title')->all();
        $userIds = User::query()->pluck('id', 'email')->all();

        foreach ($applications as $data) {
            $application = Application::query()->updateOrCreate(
                [
                    'job_id' => $jobIds[$data['job_title']],
                    'user_id' => $userIds[$data['applicant']],
                ],
                [
                    'status' => $data['status'],
                    'message' => $data['message'],
                ],
            );

            $application->setAttribute('created_at', Carbon::now()->subDays($data['days_ago']));
            $application->save();
        }
    }
}

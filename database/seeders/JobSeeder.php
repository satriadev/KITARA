<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\JobStatus;
use App\Enums\SkillType;
use App\Models\Accommodation;
use App\Models\Job;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /** @var list<array{employer: string, title: string, description: string, location: string, work_type: string, salary_note: string, deadline_days: int, status: JobStatus, moderation_note: ?string, required: list<string>, optional: list<string>, accommodations: list<string>}> $jobs */
        $jobs = require database_path('seeders/data/demo_jobs.php');

        $admin = User::query()->where('email', 'admin@kitara.test')->firstOrFail();
        $employerIds = User::query()->whereIn('email', ['hr@kitara.test', 'hr2@kitara.test', 'hr3@kitara.test'])->pluck('id', 'email')->all();
        $skillIds = Skill::query()->pluck('id', 'name')->all();
        $accommodationIds = Accommodation::query()->pluck('id', 'slug')->all();

        foreach ($jobs as $data) {
            $job = Job::query()->updateOrCreate(
                ['employer_id' => $employerIds[$data['employer']], 'title' => $data['title']],
                $this->attributesFor($data, $admin->id),
            );

            $job->skills()->sync($this->skillSyncFor($data, $skillIds));
            $job->accommodations()->sync($this->accommodationIdsFor($data['accommodations'], $accommodationIds));
        }
    }

    /**
     * @param  array{description: string, location: string, work_type: string, salary_note: string, deadline_days: int, status: JobStatus, moderation_note: ?string}  $data
     * @return array<string, mixed>
     */
    private function attributesFor(array $data, int $adminId): array
    {
        $isPending = $data['status'] === JobStatus::Pending;

        return [
            'description' => $data['description'],
            'location' => $data['location'],
            'work_type' => $data['work_type'],
            'salary_note' => $data['salary_note'],
            'deadline_at' => now()->addDays($data['deadline_days']),
            'status' => $data['status'],
            'moderation_note' => $data['moderation_note'],
            'reviewed_by' => $isPending ? null : $adminId,
            'reviewed_at' => $isPending ? null : now(),
        ];
    }

    /**
     * @param  array{required: list<string>, optional: list<string>}  $data
     * @param  array<string, int>  $skillIdsByName
     * @return array<int, array{type: string}>
     */
    private function skillSyncFor(array $data, array $skillIdsByName): array
    {
        $sync = [];

        foreach ($data['required'] as $name) {
            $sync[$skillIdsByName[$name]] = ['type' => SkillType::Required->value];
        }

        foreach ($data['optional'] as $name) {
            $sync[$skillIdsByName[$name]] = ['type' => SkillType::Optional->value];
        }

        return $sync;
    }

    /**
     * @param  list<string>  $slugs
     * @param  array<string, int>  $accommodationIdsBySlug
     * @return list<int>
     */
    private function accommodationIdsFor(array $slugs, array $accommodationIdsBySlug): array
    {
        $ids = [];

        foreach ($slugs as $slug) {
            $ids[] = $accommodationIdsBySlug[$slug];
        }

        return $ids;
    }
}

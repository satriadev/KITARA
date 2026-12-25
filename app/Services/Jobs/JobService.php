<?php

declare(strict_types=1);

namespace App\Services\Jobs;

use App\Data\Jobs\JobData;
use App\Enums\JobStatus;
use App\Enums\SkillType;
use App\Enums\WorkType;
use App\Models\Accommodation;
use App\Models\Job;
use App\Models\User;
use App\Services\Profile\SkillChecklistService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class JobService
{
    public function __construct(
        private SkillChecklistService $checklist,
    ) {}

    public function create(User $employer, JobData $data): Job
    {
        return DB::transaction(function () use ($employer, $data): Job {
            $job = Job::create([
                ...$this->attributes($data),
                'employer_id' => $employer->id,
                'status' => JobStatus::Pending,
            ]);

            $this->syncRelations($job, $data);

            return $job;
        });
    }

    public function update(Job $job, JobData $data): Job
    {
        if ($job->status === JobStatus::Closed) {
            throw new InvalidArgumentException('Closed jobs cannot be edited.');
        }

        return DB::transaction(function () use ($job, $data): Job {
            // Any employer edit sends the job back to moderation so the
            // public listing never shows unreviewed changes.
            $job->fill([
                ...$this->attributes($data),
                'status' => JobStatus::Pending,
                'moderation_note' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
            ])->save();

            $this->syncRelations($job, $data);

            return $job;
        });
    }

    public function close(Job $job): void
    {
        $job->update(['status' => JobStatus::Closed]);
    }

    /**
     * @return LengthAwarePaginator<int, Job>
     */
    public function forEmployer(User $employer): LengthAwarePaginator
    {
        return Job::query()
            ->where('employer_id', $employer->id)
            ->with(['skills', 'accommodations'])
            ->latest()
            ->paginate(10);
    }

    /**
     * Everything the employer job form needs, including the current
     * selection split by skill type when editing an existing job.
     *
     * @return array{
     *     workTypes: array<string, string>,
     *     skillOptionGroups: array<string, array<int, string>>,
     *     accommodationOptions: array<int, string>,
     *     selectedRequiredSkillIds: list<int>,
     *     selectedOptionalSkillIds: list<int>,
     *     selectedAccommodationIds: list<int>
     * }
     */
    public function formOptions(?Job $job): array
    {
        $job?->loadMissing(['skills', 'accommodations']);

        return [
            'workTypes' => WorkType::options(),
            'skillOptionGroups' => $this->checklist->groupedOptions(),
            'accommodationOptions' => $this->accommodationOptions(),
            'selectedRequiredSkillIds' => $this->skillIdsOfType($job, SkillType::Required),
            'selectedOptionalSkillIds' => $this->skillIdsOfType($job, SkillType::Optional),
            'selectedAccommodationIds' => $job === null
                ? []
                : $job->accommodations->modelKeys(),
        ];
    }

    /**
     * @return list<int>
     */
    private function skillIdsOfType(?Job $job, SkillType $type): array
    {
        if ($job === null) {
            return [];
        }

        return $job->skills()
            ->wherePivot('type', $type->value)
            ->pluck('skills.id')
            ->map(fn (mixed $id): int => (int) $id)
            ->all();
    }

    /**
     * @return array<int, string>
     */
    public function accommodationOptions(): array
    {
        return Accommodation::query()
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }

    /**
     * @return array<int, string>
     */
    public function skillOptions(): array
    {
        $options = [];

        foreach ($this->checklist->groupedOptions() as $skills) {
            foreach ($skills as $skillId => $name) {
                $options[$skillId] = $name;
            }
        }

        return $options;
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(JobData $data): array
    {
        return [
            'title' => $data->details->title,
            'description' => $data->details->description,
            'location' => $data->details->location,
            'work_type' => $data->details->workType,
            'salary_note' => $data->terms->salaryNote,
            'deadline_at' => $data->terms->deadlineAt,
        ];
    }

    private function syncRelations(Job $job, JobData $data): void
    {
        $job->skills()->sync($this->skillSync($data));
        $job->accommodations()->sync($data->terms->accommodationIds);
    }

    /**
     * @return array<int, array{type: string}>
     */
    private function skillSync(JobData $data): array
    {
        $sync = [];

        foreach ($data->terms->requiredSkillIds as $skillId) {
            $sync[$skillId] = ['type' => SkillType::Required->value];
        }

        foreach ($data->terms->optionalSkillIds as $skillId) {
            if (! isset($sync[$skillId])) {
                $sync[$skillId] = ['type' => SkillType::Optional->value];
            }
        }

        return $sync;
    }
}

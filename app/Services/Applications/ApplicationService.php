<?php

declare(strict_types=1);

namespace App\Services\Applications;

use App\Data\Applications\ScoredApplication;
use App\Data\Matching\SkillRequirement;
use App\Enums\ApplicationStatus;
use App\Enums\SkillType;
use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use App\Services\Matching\MatchingService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class ApplicationService
{
    private const PER_PAGE = 10;

    public function __construct(
        private MatchingService $matching,
    ) {}

    public function apply(User $applicant, Job $job, ?string $message = null): Application
    {
        $this->ensureCanApply($applicant, $job);

        $cleaned = $message === null ? null : trim($message);

        return Application::create([
            'job_id' => $job->id,
            'user_id' => $applicant->id,
            'message' => $cleaned === '' ? null : $cleaned,
            'status' => ApplicationStatus::Submitted,
        ]);
    }

    public function updateStatus(Application $application, ApplicationStatus $status): Application
    {
        $application->update(['status' => $status]);

        return $application;
    }

    /**
     * @return LengthAwarePaginator<int, Application>
     */
    public function forApplicant(User $applicant): LengthAwarePaginator
    {
        return Application::query()
            ->where('user_id', $applicant->id)
            ->with(['job.employer'])
            ->latest()
            ->paginate(self::PER_PAGE);
    }

    public function findForApplicant(User $applicant, Job $job): ?Application
    {
        return Application::query()
            ->where('user_id', $applicant->id)
            ->where('job_id', $job->id)
            ->first();
    }

    /**
     * Applicants for an employer's job, ordered by skill match percentage descending.
     *
     * @return Collection<int, ScoredApplication>
     */
    public function forJob(Job $job): Collection
    {
        $requirements = $this->requirementsOf($job);

        return Application::query()
            ->where('job_id', $job->id)
            ->with(['user.skills'])
            ->oldest()
            ->get()
            ->map(function (Application $application) use ($requirements): ScoredApplication {
                $skillIds = $application->user->skills->modelKeys();

                return new ScoredApplication(
                    application: $application,
                    match: $this->matching->score($skillIds, $requirements),
                );
            })
            ->sortByDesc(fn (ScoredApplication $scored): int => $scored->match->percentage)
            ->values();
    }

    private function ensureCanApply(User $applicant, Job $job): void
    {
        if ($applicant->role->value !== 'applicant') {
            throw new InvalidArgumentException('Only applicants can apply to jobs.');
        }

        if ($job->status->value !== 'approved') {
            throw new InvalidArgumentException('Only approved jobs accept applications.');
        }

        if ($job->deadline_at !== null && $job->deadline_at->isPast()) {
            throw new InvalidArgumentException('The application deadline has passed.');
        }

        $alreadyApplied = Application::query()
            ->where('job_id', $job->id)
            ->where('user_id', $applicant->id)
            ->exists();

        if ($alreadyApplied) {
            throw new InvalidArgumentException('Applicant has already applied to this job.');
        }
    }

    /**
     * @return list<SkillRequirement>
     */
    private function requirementsOf(Job $job): array
    {
        $job->loadMissing(['skills']);

        return $job->skills->map(
            fn ($skill): SkillRequirement => new SkillRequirement(
                skillId: $skill->id,
                type: SkillType::from((string) $skill->pivot->getAttribute('type')),
            ),
        )->all();
    }
}

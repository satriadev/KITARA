<?php

declare(strict_types=1);

namespace App\Services\Applications;

use App\Data\Applications\ApplicationSummary;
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
    public function forApplicant(User $applicant, ?ApplicationStatus $status = null): LengthAwarePaginator
    {
        $query = Application::query()
            ->where('user_id', $applicant->id)
            ->with(['job.employer'])
            ->latest();

        if ($status !== null) {
            $query->where('status', $status->value);
        }

        return $query->paginate(self::PER_PAGE)->withQueryString();
    }

    public function summaryForApplicant(User $applicant): ApplicationSummary
    {
        $counts = Application::query()
            ->where('user_id', $applicant->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $countsByStatus = [];

        foreach (ApplicationStatus::cases() as $status) {
            $countsByStatus[$status->value] = (int) ($counts[$status->value] ?? 0);
        }

        return new ApplicationSummary(
            total: array_sum($countsByStatus),
            countsByStatus: $countsByStatus,
        );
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
        $applications = $this->applicationsForJob($job);
        $this->attachContactDetails($applications);

        return $applications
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

    /**
     * Applications for a job with only the applicant fields the employer may see.
     *
     * @return Collection<int, Application>
     */
    private function applicationsForJob(Job $job): Collection
    {
        return Application::query()
            ->where('job_id', $job->id)
            ->with([
                'user' => fn ($query) => $query->select('id', 'name'),
                'user.skills',
            ])
            ->oldest()
            ->get();
    }

    /**
     * Contact details are only loaded once the employer moves the application
     * to interview or accepted (rule 3.4).
     *
     * @param  Collection<int, Application>  $applications
     */
    private function attachContactDetails(Collection $applications): void
    {
        $contactIds = $applications
            ->filter(fn (Application $application): bool => in_array(
                $application->status,
                [ApplicationStatus::Interview, ApplicationStatus::Accepted],
                true,
            ))
            ->pluck('user_id')
            ->unique();

        if ($contactIds->isEmpty()) {
            return;
        }

        $contacts = User::query()
            ->whereIn('id', $contactIds)
            ->get(['id', 'email', 'phone'])
            ->keyBy('id');

        foreach ($applications as $application) {
            $contact = $contacts->get($application->user_id);
            $user = $application->user;

            if ($contact !== null && $user !== null) {
                $user->setAttribute('email', $contact->getAttribute('email'));
                $user->setAttribute('phone', $contact->getAttribute('phone'));
            }
        }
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

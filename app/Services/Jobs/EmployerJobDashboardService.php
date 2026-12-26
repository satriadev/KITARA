<?php

declare(strict_types=1);

namespace App\Services\Jobs;

use App\Data\Jobs\EmployerJobSummary;
use App\Enums\ApplicationStatus;
use App\Enums\JobStatus;
use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class EmployerJobDashboardService
{
    private const PER_PAGE = 10;

    /**
     * @return LengthAwarePaginator<int, Job>
     */
    public function forEmployer(User $employer, ?JobStatus $status = null): LengthAwarePaginator
    {
        $query = Job::query()
            ->where('employer_id', $employer->id)
            ->withCount([
                'skills',
                'accommodations',
                'applications',
                ...$this->applicationCountDefinitions(),
            ])
            ->latest();

        if ($status !== null) {
            $query->where('status', $status->value);
        }

        return $query->paginate(self::PER_PAGE)->withQueryString();
    }

    public function summaryForEmployer(User $employer): EmployerJobSummary
    {
        $jobCounts = $this->jobStatusCounts($employer);
        $applicantCounts = $this->applicationStatusCounts($employer);

        return new EmployerJobSummary(
            total: array_sum($jobCounts),
            countsByStatus: $jobCounts,
            applicantCountsByStatus: $applicantCounts,
        );
    }

    /**
     * @return array<string, callable(Builder<Application>): Builder<Application>>
     */
    private function applicationCountDefinitions(): array
    {
        $counts = [];

        foreach (ApplicationStatus::cases() as $status) {
            $counts['applications as '.$status->value.'_applications_count'] = static fn (Builder $query): Builder => $query->where(
                'status',
                $status->value,
            );
        }

        return $counts;
    }

    /**
     * @return array<string, int>
     */
    private function jobStatusCounts(User $employer): array
    {
        $counts = Job::query()
            ->where('employer_id', $employer->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        return $this->normalizeCounts($counts, JobStatus::cases());
    }

    /**
     * @return array<string, int>
     */
    private function applicationStatusCounts(User $employer): array
    {
        $counts = Application::query()
            ->join('jobs', 'jobs.id', '=', 'applications.job_id')
            ->where('jobs.employer_id', $employer->id)
            ->selectRaw('applications.status as application_status, COUNT(*) as total')
            ->groupBy('applications.status')
            ->pluck('total', 'application_status')
            ->all();

        return $this->normalizeCounts($counts, ApplicationStatus::cases());
    }

    /**
     * @param  array<string, mixed>  $counts
     * @param  list<JobStatus>|list<ApplicationStatus>  $cases
     * @return array<string, int>
     */
    private function normalizeCounts(array $counts, array $cases): array
    {
        $normalized = [];

        foreach ($cases as $case) {
            $normalized[$case->value] = (int) ($counts[$case->value] ?? 0);
        }

        return $normalized;
    }
}

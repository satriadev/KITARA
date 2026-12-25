<?php

declare(strict_types=1);

namespace App\Services\Jobs;

use App\Data\Jobs\JobFilter;
use App\Data\Jobs\ScoredJob;
use App\Data\Matching\SkillRequirement;
use App\Enums\MatchScope;
use App\Enums\SkillType;
use App\Models\Job;
use App\Models\User;
use App\Services\Matching\MatchingService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class JobRecommendationService
{
    private const PER_PAGE = 10;

    public function __construct(
        private MatchingService $matching,
        private JobQueryService $query,
    ) {}

    /**
     * Approved, unexpired jobs scored for the applicant, best match first.
     *
     * @return LengthAwarePaginator<int, ScoredJob>
     */
    public function forApplicant(User $applicant, JobFilter $filter, int $page = 1): LengthAwarePaginator
    {
        $applicantSkillIds = $this->applicantSkillIds($applicant);

        $scored = $this->query->approved($filter)
            ->get()
            ->map(fn (Job $job): ScoredJob => $this->scoreJobWithSkills($job, $applicantSkillIds))
            ->when($filter->matchScope === MatchScope::Matched, fn ($jobs) => $jobs->filter(
                fn (ScoredJob $scored): bool => $scored->match->percentage > 0,
            ))
            ->sortByDesc(fn (ScoredJob $scored) => $scored->job->created_at)
            ->sortByDesc(fn (ScoredJob $scored): int => $scored->match->percentage)
            ->values();

        return $this->paginate($scored, $page);
    }

    public function scoreJob(Job $job, User $applicant): ScoredJob
    {
        return $this->scoreJobWithSkills($job, $this->applicantSkillIds($applicant));
    }

    /**
     * @return list<int>
     */
    private function applicantSkillIds(User $applicant): array
    {
        return $applicant->skills()
            ->pluck('skills.id')
            ->map(fn (mixed $id): int => (int) $id)
            ->all();
    }

    /**
     * @param  list<int>  $applicantSkillIds
     */
    private function scoreJobWithSkills(Job $job, array $applicantSkillIds): ScoredJob
    {
        $job->loadMissing(['skills', 'accommodations', 'employer']);

        $requirements = $job->skills->map(
            fn ($skill): SkillRequirement => new SkillRequirement(
                skillId: $skill->id,
                type: SkillType::from((string) $skill->pivot->getAttribute('type')),
            ),
        )->all();

        return new ScoredJob(
            job: $job,
            match: $this->matching->score($applicantSkillIds, $requirements),
        );
    }

    /**
     * @param  Collection<int, ScoredJob>  $scored
     * @return LengthAwarePaginator<int, ScoredJob>
     */
    private function paginate(Collection $scored, int $page): LengthAwarePaginator
    {
        $currentPage = max(1, $page);
        $items = $scored->slice(($currentPage - 1) * self::PER_PAGE, self::PER_PAGE)->values();

        return (new LengthAwarePaginator($items->all(), $scored->count(), self::PER_PAGE, $currentPage))
            ->withQueryString();
    }
}

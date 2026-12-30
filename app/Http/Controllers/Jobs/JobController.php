<?php

declare(strict_types=1);

namespace App\Http\Controllers\Jobs;

use App\Data\Jobs\JobFilter;
use App\Enums\MatchScope;
use App\Enums\Role;
use App\Enums\WorkType;
use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Services\Jobs\JobRecommendationService;
use App\Services\Jobs\JobService;
use App\Services\Training\TrainingSuggestionService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index(Request $request, JobRecommendationService $recommendations, JobService $jobs): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $isApplicant = $user->role === Role::Applicant;
        $filter = $this->filterFrom($request, $isApplicant);
        $page = (int) $request->query('page', '1');

        return view('jobs.index')
            ->with('scoredJobs', $recommendations->forUser($user, $filter, $page))
            ->with('filter', $filter)
            ->with('isApplicant', $isApplicant)
            ->with('hasChecklist', $isApplicant && $user->skills()->exists())
            ->with('workTypes', WorkType::options())
            ->with('skillOptions', $jobs->skillOptions())
            ->with('accommodationOptions', $jobs->accommodationOptions());
    }

    public function show(
        Request $request,
        JobRecommendationService $recommendations,
        TrainingSuggestionService $suggestions,
        Job $job,
    ): View {
        $user = $request->user();
        abort_if($user === null, 401);

        $scoredJob = $recommendations->scoreJob($job, $user);
        $trainingSuggestions = $scoredJob->match === null
            ? collect()
            : $suggestions->forMissingSkills($scoredJob->match->missingSkillIds);

        return view('jobs.show')
            ->with('scoredJob', $scoredJob)
            ->with('isApplicant', $user->role === Role::Applicant)
            ->with('trainingSuggestions', $trainingSuggestions);
    }

    private function filterFrom(Request $request, bool $isApplicant): JobFilter
    {
        $workType = $request->query('work_type');

        return new JobFilter(
            keyword: $this->queryString($request, 'q'),
            workType: is_string($workType) ? WorkType::tryFrom($workType) : null,
            accommodationIds: $this->queryIds($request, 'accommodations'),
            skillIds: $this->queryIds($request, 'skills'),
            matchScope: $isApplicant && $request->query('only_matched', '1') === '1'
                ? MatchScope::Matched
                : MatchScope::All,
        );
    }

    private function queryString(Request $request, string $key): ?string
    {
        $value = $request->query($key);

        return is_string($value) && trim($value) !== '' ? $value : null;
    }

    /**
     * @return list<int>
     */
    private function queryIds(Request $request, string $key): array
    {
        $values = $request->query($key);

        if (! is_array($values)) {
            return [];
        }

        return array_values(array_map(
            static fn (mixed $id): int => (int) $id,
            $values,
        ));
    }
}

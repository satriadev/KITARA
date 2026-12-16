<?php

declare(strict_types=1);

namespace App\Services\Jobs;

use App\Data\Jobs\JobFilter;
use App\Enums\JobStatus;
use App\Models\Job;
use Illuminate\Database\Eloquent\Builder;

class JobQueryService
{
    /**
     * Approved, unexpired jobs matching the given filter, with relations
     * needed for scoring already eager loaded.
     *
     * @return Builder<Job>
     */
    public function approved(JobFilter $filter): Builder
    {
        $query = Job::query()
            ->where('status', JobStatus::Approved->value)
            ->where(function (Builder $query): void {
                $query->whereNull('deadline_at')
                    ->orWhere('deadline_at', '>=', now());
            })
            ->with(['employer', 'skills', 'accommodations']);

        $this->applyKeyword($query, $filter->keyword);
        $this->requireAccommodations($query, $filter->accommodationIds);

        if ($filter->workType !== null) {
            $query->where('work_type', $filter->workType->value);
        }

        return $query;
    }

    /**
     * @param  Builder<Job>  $query
     */
    private function applyKeyword(Builder $query, ?string $keyword): void
    {
        $keyword = $keyword === null ? '' : trim($keyword);

        if ($keyword === '') {
            return;
        }

        $query->where(function (Builder $query) use ($keyword): void {
            $query->where('title', 'like', "%{$keyword}%")
                ->orWhere('description', 'like', "%{$keyword}%");
        });
    }

    /**
     * @param  Builder<Job>  $query
     * @param  list<int>  $accommodationIds
     */
    private function requireAccommodations(Builder $query, array $accommodationIds): void
    {
        foreach ($accommodationIds as $accommodationId) {
            $query->whereHas(
                'accommodations',
                fn ($accommodations) => $accommodations->where('accommodations.id', $accommodationId),
            );
        }
    }
}

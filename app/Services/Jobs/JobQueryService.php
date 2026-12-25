<?php

declare(strict_types=1);

namespace App\Services\Jobs;

use App\Data\Jobs\JobFilter;
use App\Enums\JobStatus;
use App\Enums\WorkType;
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
        $this->requireAll($query, 'accommodations', 'accommodations.id', $filter->accommodationIds);
        $this->requireAll($query, 'skills', 'skills.id', $filter->skillIds);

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

        $pattern = "%{$keyword}%";
        $lower = mb_strtolower($keyword);
        $workTypes = array_values(array_map(
            static fn (WorkType $type): string => $type->value,
            array_filter(
                WorkType::cases(),
                static fn (WorkType $type): bool => str_contains(mb_strtolower($type->label()), $lower)
                    || str_contains($type->value, $lower),
            ),
        ));

        $query->where(function (Builder $query) use ($pattern, $workTypes): void {
            $query->where('title', 'like', $pattern)
                ->orWhere('location', 'like', $pattern);

            if ($workTypes !== []) {
                $query->orWhereIn('work_type', $workTypes);
            }
        });
    }

    /**
     * @param  Builder<Job>  $query
     * @param  list<int>  $ids
     */
    private function requireAll(Builder $query, string $relation, string $column, array $ids): void
    {
        foreach ($ids as $id) {
            $query->whereHas(
                $relation,
                fn ($related) => $related->where($column, $id),
            );
        }
    }
}

<?php

declare(strict_types=1);

namespace App\Services\Training;

use App\Models\Training;
use Illuminate\Support\Collection;

class TrainingSuggestionService
{
    /**
     * Training modules that cover any of the missing skills, each
     * module once. The matching skills are eager loaded so the view
     * can show which missing skill each suggestion addresses (F3-A3).
     *
     * @param  list<int>  $skillIds
     * @return Collection<int, Training>
     */
    public function forMissingSkills(array $skillIds): Collection
    {
        $skillIds = array_values(array_unique($skillIds));

        return Training::query()
            ->whereHas('skills', fn ($query) => $query->whereIn('skills.id', $skillIds))
            ->with([
                'skills' => fn ($query) => $query
                    ->whereIn('skills.id', $skillIds)
                    ->orderBy('skills.name'),
            ])
            ->orderBy('title')
            ->get();
    }
}

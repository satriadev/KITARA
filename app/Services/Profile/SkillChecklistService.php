<?php

declare(strict_types=1);

namespace App\Services\Profile;

use App\Enums\Role;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class SkillChecklistService
{
    /**
     * Replace the applicant's skills with the submitted checklist.
     *
     * @param  list<int>  $skillIds
     */
    public function sync(User $user, array $skillIds): void
    {
        if ($user->role !== Role::Applicant) {
            throw new InvalidArgumentException('Only applicants have a skill checklist.');
        }

        $user->skills()->sync(array_values(array_unique($skillIds)));
    }

    /**
     * All skills grouped by category, for the checklist form.
     *
     * @return Collection<string, EloquentCollection<int, Skill>>
     */
    public function grouped(): Collection
    {
        return Skill::query()
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');
    }

    /**
     * Grouped options (skill id => name) per category, ready for a
     * checkbox group component in the view.
     *
     * @return array<string, array<int, string>>
     */
    public function groupedOptions(): array
    {
        $options = [];

        foreach ($this->grouped() as $category => $skills) {
            foreach ($skills as $skill) {
                $options[$category][$skill->id] = $skill->name;
            }
        }

        return $options;
    }

    /**
     * @return list<int>
     */
    public function selectedIds(User $user): array
    {
        return $user->skills()
            ->pluck('skills.id')
            ->map(fn (mixed $id): int => (int) $id)
            ->all();
    }
}

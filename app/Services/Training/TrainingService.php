<?php

declare(strict_types=1);

namespace App\Services\Training;

use App\Models\Training;
use App\Models\TrainingProgress;
use App\Models\User;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class TrainingService
{
    /**
     * All training modules with only the given user's progress loaded,
     * so the list view can show each user's own progress (F3-A1).
     *
     * @return Collection<int, Training>
     */
    public function list(User $user): Collection
    {
        return Training::query()
            ->with([
                'progress' => fn ($query) => $query
                    ->where('user_id', $user->id),
            ])
            ->orderBy('category')
            ->orderBy('title')
            ->get();
    }

    /**
     * The given user's progress on one module, if they started it.
     */
    public function progressFor(User $user, Training $training): ?TrainingProgress
    {
        return TrainingProgress::query()
            ->where('user_id', $user->id)
            ->where('training_id', $training->id)
            ->first();
    }

    /**
     * Mark one step (numbered from 1) as done for the user. Marking a
     * step that is already done keeps the same progress, and the
     * module is completed once every step is done (F3-A2).
     */
    public function markStepDone(User $user, Training $training, int $step): TrainingProgress
    {
        $totalSteps = count($training->steps);
        $this->ensureStepInRange($step, $totalSteps);

        $progress = TrainingProgress::query()
            ->where('user_id', $user->id)
            ->where('training_id', $training->id)
            ->first();

        $completedSteps = $this->completedStepsWith($progress, $step, $totalSteps);

        return TrainingProgress::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'training_id' => $training->id,
            ],
            [
                'completed_steps' => $completedSteps,
                'completed_at' => $this->completedAt($progress, $completedSteps, $totalSteps),
            ],
        );
    }

    private function ensureStepInRange(int $step, int $totalSteps): void
    {
        if ($step < 1 || $step > $totalSteps) {
            throw new InvalidArgumentException('The training step does not exist.');
        }
    }

    /**
     * @return list<int>
     */
    private function completedStepsWith(?TrainingProgress $progress, int $step, int $totalSteps): array
    {
        $done = $progress->completed_steps ?? [];
        $done[] = $step;

        $done = array_filter($done, fn (int $doneStep): bool => $doneStep >= 1 && $doneStep <= $totalSteps);
        $done = array_values(array_unique($done));
        sort($done);

        return $done;
    }

    /**
     * @param  list<int>  $completedSteps
     */
    private function completedAt(?TrainingProgress $progress, array $completedSteps, int $totalSteps): ?\DateTimeInterface
    {
        $isComplete = $totalSteps > 0 && count($completedSteps) === $totalSteps;

        if (! $isComplete) {
            return null;
        }

        return $progress->completed_at ?? now();
    }
}

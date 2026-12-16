<?php

declare(strict_types=1);

namespace App\Services\Jobs;

use App\Enums\JobStatus;
use App\Models\Job;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use InvalidArgumentException;

class JobModerationService
{
    public function approve(Job $job, User $admin, ?string $note): void
    {
        $this->ensurePending($job);

        $job->update([
            'status' => JobStatus::Approved,
            'moderation_note' => $this->cleanNote($note),
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
        ]);
    }

    public function reject(Job $job, User $admin, string $note): void
    {
        $this->ensurePending($job);

        $cleaned = $this->cleanNote($note);

        if ($cleaned === null) {
            throw new InvalidArgumentException('Rejecting a job requires a moderation note.');
        }

        $job->update([
            'status' => JobStatus::Rejected,
            'moderation_note' => $cleaned,
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
        ]);
    }

    /**
     * Pending jobs in submission order, optionally filtered by keyword
     * against the job title and employer name.
     *
     * @return LengthAwarePaginator<int, Job>
     */
    public function pending(?string $search = null): LengthAwarePaginator
    {
        $keyword = $search === null ? '' : trim($search);

        return Job::query()
            ->where('status', JobStatus::Pending->value)
            ->when($keyword !== '', function ($query) use ($keyword): void {
                $query->where(function ($query) use ($keyword): void {
                    $query->where('title', 'like', "%{$keyword}%")
                        ->orWhereHas(
                            'employer',
                            fn ($employer) => $employer->where('name', 'like', "%{$keyword}%"),
                        );
                });
            })
            ->with(['employer', 'skills', 'accommodations'])
            ->oldest()
            ->paginate(10)
            ->withQueryString();
    }

    private function ensurePending(Job $job): void
    {
        if ($job->status !== JobStatus::Pending) {
            throw new InvalidArgumentException('Only pending jobs can be moderated.');
        }
    }

    private function cleanNote(?string $note): ?string
    {
        if ($note === null) {
            return null;
        }

        $cleaned = trim($note);

        return $cleaned === '' ? null : $cleaned;
    }
}

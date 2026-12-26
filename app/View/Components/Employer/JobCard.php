<?php

declare(strict_types=1);

namespace App\View\Components\Employer;

use App\Enums\ApplicationStatus;
use App\Enums\JobStatus;
use App\Models\Job;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

final class JobCard extends Component
{
    /** @var list<array{label: string, count: int, emphasize: bool}> */
    public array $applicants;

    /** @var array{label: string, tone: string, icon: string}|null */
    public ?array $deadline;

    public function __construct(public readonly Job $job)
    {
        $this->applicants = $this->applicantsByStatus();
        $this->deadline = $this->deadlineState();
    }

    public function render(): View
    {
        return view('components.employer.job-card');
    }

    /**
     * @return list<array{label: string, count: int, emphasize: bool}>
     */
    private function applicantsByStatus(): array
    {
        $rows = [];

        foreach (ApplicationStatus::cases() as $status) {
            $count = (int) $this->job->getAttribute($status->value.'_applications_count');

            if ($count === 0) {
                continue;
            }

            $rows[] = [
                'label' => $status === ApplicationStatus::Submitted ? 'Baru' : $status->label(),
                'count' => $count,
                'emphasize' => $status === ApplicationStatus::Submitted,
            ];
        }

        return $rows;
    }

    /**
     * @return array{label: string, tone: string, icon: string}|null
     */
    private function deadlineState(): ?array
    {
        $deadline = $this->job->deadline_at;

        if ($deadline === null) {
            return null;
        }

        $date = $deadline->translatedFormat('d M Y');

        if ($this->job->status !== JobStatus::Approved) {
            return ['label' => 'Tenggat '.$date, 'tone' => 'muted', 'icon' => 'calendar-days'];
        }

        $days = (int) now()->startOfDay()->diffInDays($deadline->copy()->startOfDay(), false);

        return match (true) {
            $days < 0 => ['label' => 'Tenggat lewat '.abs($days).' hari', 'tone' => 'danger', 'icon' => 'exclamation-triangle'],
            $days === 0 => ['label' => 'Tenggat hari ini', 'tone' => 'warning', 'icon' => 'clock'],
            $days <= 7 => ['label' => 'Tenggat '.$days.' hari lagi', 'tone' => 'warning', 'icon' => 'clock'],
            default => ['label' => 'Tenggat '.$date, 'tone' => 'muted', 'icon' => 'calendar-days'],
        };
    }
}

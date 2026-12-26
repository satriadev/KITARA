<?php

declare(strict_types=1);

namespace App\View\Components\Application;

use App\Enums\ApplicationStatus;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

final class StatusRail extends Component
{
    public ?int $position;

    /** @var list<ApplicationStatus> */
    public array $steps;

    public function __construct(public readonly ApplicationStatus $status)
    {
        $this->position = $status->progressPosition();
        $this->steps = ApplicationStatus::track();
    }

    public function stateOf(ApplicationStatus $step): string
    {
        if ($this->position === null || $step->progressPosition() > $this->position) {
            return 'upcoming';
        }

        return $step->progressPosition() === $this->position ? 'current' : 'completed';
    }

    public function render(): View
    {
        return view('components.application.status-rail');
    }
}

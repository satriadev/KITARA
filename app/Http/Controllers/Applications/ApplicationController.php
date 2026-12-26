<?php

declare(strict_types=1);

namespace App\Http\Controllers\Applications;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Applications\ApplyJobRequest;
use App\Models\Job;
use App\Services\Applications\ApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class ApplicationController extends Controller
{
    public function index(Request $request, ApplicationService $applications): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $status = $this->statusFilter($request);

        return view('applications.index')
            ->with('applications', $applications->forApplicant($user, $status))
            ->with('summary', $applications->summaryForApplicant($user))
            ->with('activeStatus', $status)
            ->with('statuses', ApplicationStatus::cases());
    }

    public function store(ApplyJobRequest $request, ApplicationService $applications, Job $job): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);

        try {
            $applications->apply($user, $job, $request->validated('message'));
        } catch (InvalidArgumentException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()->route('applications.index')
            ->with('success', 'Lamaran berhasil dikirim.');
    }

    private function statusFilter(Request $request): ?ApplicationStatus
    {
        $status = $request->query('status');

        return is_string($status) ? ApplicationStatus::tryFrom($status) : null;
    }
}

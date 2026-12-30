<?php

declare(strict_types=1);

namespace App\Http\Controllers\Applications;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Applications\UpdateApplicationStatusRequest;
use App\Models\Application;
use App\Models\Job;
use App\Services\Applications\ApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EmployerApplicationController extends Controller
{
    public function index(ApplicationService $applications, Job $job): View
    {
        return view('employer.applications.index')
            ->with('job', $job)
            ->with('applications', $applications->forJob($job))
            ->with('statusOptions', ApplicationStatus::options());
    }

    public function update(
        UpdateApplicationStatusRequest $request,
        ApplicationService $applications,
        Application $application,
    ): RedirectResponse {
        $applications->updateStatus(
            $application,
            ApplicationStatus::from($request->validated('status')),
        );

        return back()->with('success', 'Status lamaran berhasil diperbarui.');
    }
}

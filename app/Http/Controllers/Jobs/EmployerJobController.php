<?php

declare(strict_types=1);

namespace App\Http\Controllers\Jobs;

use App\Enums\JobStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Jobs\StoreJobRequest;
use App\Http\Requests\Jobs\UpdateJobRequest;
use App\Models\Job;
use App\Services\Jobs\EmployerJobDashboardService;
use App\Services\Jobs\JobService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployerJobController extends Controller
{
    public function index(Request $request, EmployerJobDashboardService $dashboard): View
    {
        $user = $request->user();
        abort_if($user === null, 401);
        $status = $this->statusFilter($request);

        return view('employer.jobs.index')
            ->with('jobs', $dashboard->forEmployer($user, $status))
            ->with('summary', $dashboard->summaryForEmployer($user))
            ->with('activeStatus', $status)
            ->with('statuses', JobStatus::cases());
    }

    public function create(JobService $jobs): View
    {
        return $this->formView(null, $jobs);
    }

    public function store(StoreJobRequest $request, JobService $jobs): RedirectResponse
    {
        $jobs->create($request->user(), $request->toJobData());

        return redirect()->route('employer.jobs.index')
            ->with('success', 'Lowongan berhasil dibuat dan menunggu moderasi.');
    }

    public function edit(Request $request, JobService $jobs, Job $job): View
    {
        abort_unless($request->user()?->can('update', $job) === true, 403);

        return $this->formView($job, $jobs);
    }

    public function update(UpdateJobRequest $request, JobService $jobs, Job $job): RedirectResponse
    {
        $jobs->update($job, $request->toJobData());

        return redirect()->route('employer.jobs.index')
            ->with('success', 'Lowongan berhasil diperbarui dan menunggu moderasi ulang.');
    }

    public function close(Request $request, JobService $jobs, Job $job): RedirectResponse
    {
        abort_unless($request->user()?->can('update', $job) === true, 403);

        $jobs->close($job);

        return redirect()->route('employer.jobs.index')
            ->with('success', 'Lowongan berhasil ditutup.');
    }

    private function statusFilter(Request $request): ?JobStatus
    {
        $status = $request->query('status');

        return is_string($status) ? JobStatus::tryFrom($status) : null;
    }

    private function formView(?Job $job, JobService $jobs): View
    {
        return view('employer.jobs.form')
            ->with('job', $job)
            ->with($jobs->formOptions($job));
    }
}

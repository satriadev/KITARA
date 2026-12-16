<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApproveJobRequest;
use App\Http\Requests\Admin\RejectJobRequest;
use App\Models\Job;
use App\Services\Jobs\JobModerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobModerationController extends Controller
{
    public function queue(Request $request, JobModerationService $moderation): View
    {
        $search = $request->query('q');
        $keyword = is_string($search) ? $search : null;

        return view('admin.jobs.queue')
            ->with('jobs', $moderation->pending($keyword))
            ->with('search', $keyword ?? '');
    }

    public function approve(ApproveJobRequest $request, JobModerationService $moderation, Job $job): RedirectResponse
    {
        $moderation->approve($job, $request->user(), $request->validated('note'));

        return redirect()->route('admin.jobs.pending')
            ->with('success', 'Lowongan berhasil disetujui.');
    }

    public function reject(RejectJobRequest $request, JobModerationService $moderation, Job $job): RedirectResponse
    {
        $moderation->reject($job, $request->user(), $request->validated('note'));

        return redirect()->route('admin.jobs.pending')
            ->with('success', 'Lowongan berhasil ditolak.');
    }
}

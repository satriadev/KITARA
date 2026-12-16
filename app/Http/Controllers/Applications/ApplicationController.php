<?php

declare(strict_types=1);

namespace App\Http\Controllers\Applications;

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

        return view('applications.index')
            ->with('applications', $applications->forApplicant($user));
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
}

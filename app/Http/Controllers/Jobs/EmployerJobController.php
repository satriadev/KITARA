<?php

declare(strict_types=1);

namespace App\Http\Controllers\Jobs;

use App\Data\Jobs\JobData;
use App\Data\Jobs\JobDetailsData;
use App\Data\Jobs\JobTermsData;
use App\Enums\WorkType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Jobs\StoreJobRequest;
use App\Http\Requests\Jobs\UpdateJobRequest;
use App\Models\Job;
use App\Services\Jobs\JobService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployerJobController extends Controller
{
    public function index(Request $request, JobService $jobs): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        return view('employer.jobs.index')
            ->with('jobs', $jobs->forEmployer($user));
    }

    public function create(JobService $jobs): View
    {
        return $this->formView(null, $jobs);
    }

    public function store(StoreJobRequest $request, JobService $jobs): RedirectResponse
    {
        $jobs->create($request->user(), $this->toJobData($request->validated()));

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
        $jobs->update($job, $this->toJobData($request->validated()));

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

    private function formView(?Job $job, JobService $jobs): View
    {
        return view('employer.jobs.form')
            ->with('job', $job)
            ->with($jobs->formOptions($job));
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function toJobData(array $validated): JobData
    {
        return new JobData(
            details: new JobDetailsData(
                title: $validated['title'],
                description: $validated['description'],
                location: $validated['location'],
                workType: WorkType::from($validated['work_type']),
            ),
            terms: new JobTermsData(
                salaryNote: $validated['salary_note'] ?? null,
                deadlineAt: $validated['deadline_at'] ?? null,
                requiredSkillIds: $this->idList($validated, 'required_skill_ids'),
                optionalSkillIds: $this->idList($validated, 'optional_skill_ids'),
                accommodationIds: $this->idList($validated, 'accommodation_ids'),
            ),
        );
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return list<int>
     */
    private function idList(array $validated, string $key): array
    {
        $values = $validated[$key] ?? [];

        if (! is_array($values)) {
            return [];
        }

        return array_values(array_unique(array_map(
            static fn (mixed $id): int => (int) $id,
            $values,
        )));
    }
}

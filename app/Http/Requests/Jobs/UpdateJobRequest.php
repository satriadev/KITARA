<?php

declare(strict_types=1);

namespace App\Http\Requests\Jobs;

use App\Models\Job;

class UpdateJobRequest extends JobFormRequest
{
    public function authorize(): bool
    {
        $job = $this->route('job');

        return $job instanceof Job
            && $this->user()?->can('update', $job) === true;
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Requests\Jobs;

use App\Models\Job;

class StoreJobRequest extends JobFormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Job::class) === true;
    }
}

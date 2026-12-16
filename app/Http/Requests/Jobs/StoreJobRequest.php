<?php

declare(strict_types=1);

namespace App\Http\Requests\Jobs;

use App\Enums\Role;

class StoreJobRequest extends JobFormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === Role::Employer;
    }
}

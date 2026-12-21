<?php

declare(strict_types=1);

namespace App\Http\Requests\Events;

use App\Enums\Role;

class StoreEventRequest extends EventFormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === Role::General;
    }

    protected function evidenceFileRequired(): bool
    {
        return true;
    }
}

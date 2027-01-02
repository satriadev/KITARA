<?php

declare(strict_types=1);

namespace App\Http\Requests\Events;

use App\Models\Event;

class StoreEventRequest extends EventFormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Event::class) === true;
    }

    protected function evidenceFileRequired(): bool
    {
        return true;
    }
}

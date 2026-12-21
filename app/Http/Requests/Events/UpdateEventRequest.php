<?php

declare(strict_types=1);

namespace App\Http\Requests\Events;

use App\Models\Event;

class UpdateEventRequest extends EventFormRequest
{
    public function authorize(): bool
    {
        $event = $this->route('event');

        return $event instanceof Event
            && $this->user()?->can('update', $event) === true;
    }

    protected function evidenceFileRequired(): bool
    {
        return false;
    }
}

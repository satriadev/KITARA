<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;

abstract class ModerateEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        $event = $this->route('event');

        return $event instanceof Event
            && $this->user()?->can('moderate', $event) === true;
    }

    public function messages(): array
    {
        return [
            'note.max' => 'Catatan moderator maksimal 1000 karakter.',
            'note.required' => 'Catatan moderator wajib diisi untuk keputusan ini.',
        ];
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

final class RevisionEventRequest extends ModerateEventRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['note' => ['required', 'string', 'max:1000']];
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

final class ApproveEventRequest extends ModerateEventRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['note' => ['nullable', 'string', 'max:1000']];
    }
}

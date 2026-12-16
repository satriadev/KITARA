<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

class RejectJobRequest extends ModerateJobRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'note' => ['required', 'string', 'max:1000'],
        ];
    }
}

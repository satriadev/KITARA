<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Job;
use Illuminate\Foundation\Http\FormRequest;

abstract class ModerateJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        $job = $this->route('job');

        return $job instanceof Job
            && $this->user()?->can('moderate', $job) === true;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'note.max' => 'Catatan moderator maksimal 1000 karakter.',
            'note.required' => 'Catatan moderator wajib diisi saat menolak lowongan.',
        ];
    }
}

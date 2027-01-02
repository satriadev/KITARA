<?php

declare(strict_types=1);

namespace App\Http\Requests\Applications;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Foundation\Http\FormRequest;

class ApplyJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        $job = $this->route('job');

        return $job instanceof Job
            && $this->user()?->can('create', [Application::class, $job]) === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'message.max' => 'Pesan lamaran maksimal 2000 karakter.',
        ];
    }
}

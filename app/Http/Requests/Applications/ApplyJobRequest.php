<?php

declare(strict_types=1);

namespace App\Http\Requests\Applications;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;

class ApplyJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === Role::Applicant;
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

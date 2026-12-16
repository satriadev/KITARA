<?php

declare(strict_types=1);

namespace App\Http\Requests\Profile;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        // An unticked checklist submits no "skills" field at all; treat it
        // as an explicit empty selection so the checklist can be cleared.
        if ($this->user()?->role === Role::Applicant && $this->input('skills') === null) {
            $this->merge(['skills' => []]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isApplicant = $this->user()?->role === Role::Applicant;

        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:500'],
            'skills' => [
                Rule::prohibitedIf(! $isApplicant),
                'nullable',
                'array',
            ],
            'skills.*' => ['integer', Rule::exists('skills', 'id')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'bio.max' => 'Bio maksimal 500 karakter.',
            'skills.array' => 'Keahlian harus berupa daftar pilihan.',
            'skills.prohibited' => 'Checklist keahlian hanya untuk pelamar.',
            'skills.*.integer' => 'Keahlian yang dipilih tidak valid.',
            'skills.*.exists' => 'Keahlian yang dipilih tidak tersedia.',
        ];
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use App\Enums\DisabilityType;
use App\Enums\Role;
use Illuminate\Validation\Rule;

class RegisterRequest extends AuthRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $registerableRoles = array_values(array_diff(
            array_column(Role::cases(), 'value'),
            [Role::Admin->value],
        ));

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in($registerableRoles)],
            'accepted' => ['accepted'],
            'disability_type' => [
                Rule::requiredIf($this->input('role') === Role::Applicant->value),
                'nullable',
                Rule::prohibitedIf($this->input('role') !== Role::Applicant->value),
                Rule::in(array_column(DisabilityType::cases(), 'value')),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'name.required' => 'Nama wajib diisi.',
            'email.unique' => 'Alamat email sudah digunakan.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'role.required' => 'Peran wajib dipilih.',
            'role.in' => 'Peran yang dipilih tidak tersedia.',
            'accepted.accepted' => 'Anda wajib menyetujui Syarat & Ketentuan dan Kebijakan Privasi.',
            'disability_type.required_if' => 'Jenis disabilitas wajib dipilih untuk pelamar.',
            'disability_type.prohibited_if' => 'Jenis disabilitas hanya untuk pelamar.',
            'disability_type.in' => 'Jenis disabilitas yang dipilih tidak tersedia.',
        ]);
    }
}

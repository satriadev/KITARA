<?php

declare(strict_types=1);

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class DeleteAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'password' => ['required', 'string', 'current_password'],
            'confirmation' => ['required', 'accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'password.required' => 'Masukkan kata sandi akun Anda.',
            'password.current_password' => 'Kata sandi tidak sesuai.',
            'confirmation.required' => 'Konfirmasi penghapusan akun diperlukan.',
            'confirmation.accepted' => 'Anda harus menyetujui penghapusan akun.',
        ];
    }
}

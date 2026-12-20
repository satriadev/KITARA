<?php

declare(strict_types=1);

namespace App\Http\Requests\Community;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Shared text validation for community posts, comments, and reports:
 * one required text field of at most 1.000 characters (F5-A1). Each
 * concrete request only names its field and label.
 */
abstract class CommunityTextRequest extends FormRequest
{
    abstract protected function field(): string;

    abstract protected function label(): string;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            $this->field() => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $field = $this->field();
        $label = $this->label();

        return [
            "{$field}.required" => "{$label} wajib diisi.",
            "{$field}.string" => "{$label} harus berupa teks.",
            "{$field}.max" => "{$label} maksimal 1.000 karakter.",
        ];
    }

    protected function text(): string
    {
        return trim((string) $this->validated($this->field()));
    }
}

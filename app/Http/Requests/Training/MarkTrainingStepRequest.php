<?php

declare(strict_types=1);

namespace App\Http\Requests\Training;

use App\Models\Training;
use Illuminate\Foundation\Http\FormRequest;

class MarkTrainingStepRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('saveProgress', Training::class) === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $training = $this->route('training');
        $totalSteps = $training instanceof Training ? count($training->steps) : 0;

        return [
            'step' => ['required', 'integer', 'min:1', 'max:'.$totalSteps],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'step.required' => 'Langkah wajib dipilih.',
            'step.integer' => 'Langkah tidak valid.',
            'step.min' => 'Langkah tidak valid.',
            'step.max' => 'Langkah tidak tersedia pada modul ini.',
        ];
    }
}

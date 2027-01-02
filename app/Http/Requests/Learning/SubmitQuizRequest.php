<?php

declare(strict_types=1);

namespace App\Http\Requests\Learning;

use App\Models\SignLesson;
use Illuminate\Foundation\Http\FormRequest;

class SubmitQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        $lesson = $this->route('signLesson');

        return $lesson instanceof SignLesson
            && $this->user()?->can('submit', $lesson) === true;
    }

    /**
     * One positional answer per question, each a 0-3 option index.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $lesson = $this->route('signLesson');
        $total = $lesson instanceof SignLesson ? $lesson->questions()->count() : 0;

        return [
            'answers' => ['required', 'array', 'size:'.$total],
            'answers.*' => ['required', 'integer', 'min:0', 'max:3'],
        ];
    }

    /**
     * Indonesian messages for an unanswered or invalid quiz submission.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'answers.size' => 'Semua soal wajib dijawab.',
            'answers.*.integer' => 'Jawaban yang dipilih tidak valid.',
            'answers.*.max' => 'Jawaban yang dipilih tidak valid.',
        ];
    }

    /**
     * Positional answers, one selected option index per question.
     *
     * @return list<int>
     */
    public function answers(): array
    {
        $answers = (array) $this->validated('answers');

        return array_values(array_map(static fn (mixed $answer): int => (int) $answer, $answers));
    }
}

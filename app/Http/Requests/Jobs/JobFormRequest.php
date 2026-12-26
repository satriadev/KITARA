<?php

declare(strict_types=1);

namespace App\Http\Requests\Jobs;

use App\Data\Jobs\JobData;
use App\Data\Jobs\JobDetailsData;
use App\Data\Jobs\JobTermsData;
use App\Enums\WorkType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

abstract class JobFormRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        // Unchecked checkbox groups submit no field at all; normalize them
        // to empty lists so a saved job can clear previous selections.
        $this->merge([
            'required_skill_ids' => $this->input('required_skill_ids') ?? [],
            'optional_skill_ids' => $this->input('optional_skill_ids') ?? [],
            'accommodation_ids' => $this->input('accommodation_ids') ?? [],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['required', 'string', 'max:255'],
            'work_type' => ['required', Rule::enum(WorkType::class)],
            'salary_note' => ['nullable', 'string', 'max:255'],
            'deadline_at' => ['nullable', 'date', 'after_or_equal:today'],
            'required_skill_ids' => ['nullable', 'array'],
            'required_skill_ids.*' => ['integer', Rule::exists('skills', 'id')],
            'optional_skill_ids' => ['nullable', 'array'],
            'optional_skill_ids.*' => ['integer', Rule::exists('skills', 'id')],
            'accommodation_ids' => ['nullable', 'array'],
            'accommodation_ids.*' => ['integer', Rule::exists('accommodations', 'id')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul lowongan wajib diisi.',
            'title.max' => 'Judul lowongan maksimal 255 karakter.',
            'description.required' => 'Deskripsi lowongan wajib diisi.',
            'description.max' => 'Deskripsi lowongan maksimal 5000 karakter.',
            'location.required' => 'Lokasi wajib diisi.',
            'location.max' => 'Lokasi maksimal 255 karakter.',
            'work_type.required' => 'Tipe kerja wajib dipilih.',
            'work_type.enum' => 'Tipe kerja yang dipilih tidak tersedia.',
            'salary_note.max' => 'Catatan gaji maksimal 255 karakter.',
            'deadline_at.date' => 'Tenggat harus berupa tanggal yang benar.',
            'deadline_at.after_or_equal' => 'Tenggat tidak boleh berada di masa lalu.',
            'required_skill_ids.array' => 'Keahlian wajib harus berupa daftar pilihan.',
            'required_skill_ids.*.integer' => 'Keahlian wajib yang dipilih tidak valid.',
            'required_skill_ids.*.exists' => 'Keahlian wajib yang dipilih tidak tersedia.',
            'optional_skill_ids.array' => 'Keahlian pelengkap harus berupa daftar pilihan.',
            'optional_skill_ids.*.integer' => 'Keahlian pelengkap yang dipilih tidak valid.',
            'optional_skill_ids.*.exists' => 'Keahlian pelengkap yang dipilih tidak tersedia.',
            'accommodation_ids.array' => 'Akomodasi harus berupa daftar pilihan.',
            'accommodation_ids.*.integer' => 'Akomodasi yang dipilih tidak valid.',
            'accommodation_ids.*.exists' => 'Akomodasi yang dipilih tidak tersedia.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $overlap = array_intersect(
                $this->idList('required_skill_ids'),
                $this->idList('optional_skill_ids'),
            );

            if ($overlap !== []) {
                $validator->errors()->add(
                    'optional_skill_ids',
                    'Keahlian yang sama tidak dapat menjadi wajib dan pelengkap sekaligus.',
                );
            }
        });
    }

    public function toJobData(): JobData
    {
        /** @var array<string, mixed> $validated */
        $validated = $this->validated();

        return new JobData(
            details: new JobDetailsData(
                title: $validated['title'],
                description: $validated['description'],
                location: $validated['location'],
                workType: WorkType::from($validated['work_type']),
            ),
            terms: new JobTermsData(
                salaryNote: $validated['salary_note'] ?? null,
                deadlineAt: $validated['deadline_at'] ?? null,
                requiredSkillIds: $this->idList('required_skill_ids'),
                optionalSkillIds: $this->idList('optional_skill_ids'),
                accommodationIds: $this->idList('accommodation_ids'),
            ),
        );
    }

    /**
     * @return list<int>
     */
    private function idList(string $key): array
    {
        $values = $this->input($key);

        if (! is_array($values)) {
            return [];
        }

        return array_values(array_map(
            static fn (mixed $id): int => (int) $id,
            $values,
        ));
    }
}

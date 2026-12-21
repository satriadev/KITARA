<?php

declare(strict_types=1);

namespace App\Http\Requests\Events;

use App\Enums\EventNeedType;
use App\Enums\EvidenceType;
use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

abstract class EventFormRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        // Unchecked checkboxes submit no field at all; normalize them to
        // booleans so "online" and the contact consent stay explicit.
        $checkboxes = collect(['is_online', 'contact_consent'])
            ->mapWithKeys(fn (string $field): array => [$field => $this->boolean($field)])
            ->all();

        $this->merge([...$checkboxes, 'needs_types' => $this->input('needs_types') ?? []]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'starts_at' => ['required', 'date', 'after_or_equal:now'],
            'is_online' => ['boolean'],
            'location' => ['nullable', 'string', 'max:255'],
            'needs_types' => ['required', 'array', 'min:1'],
            'needs_types.*' => [Rule::enum(EventNeedType::class)],
            'needs_notes' => ['required', 'string', 'max:1000'],
            'fund_plan' => ['nullable', 'string', 'max:1000'],
            'organizer_name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'whatsapp_number' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9\s-]+$/'],
            'contact_consent' => ['required', 'accepted'],
            'evidence_type' => ['required', Rule::enum(EvidenceType::class)],
            'evidence_url' => ['nullable', 'url', 'max:255'],
            'evidence_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul acara wajib diisi.',
            'description.required' => 'Deskripsi acara wajib diisi.',
            'starts_at.required' => 'Waktu mulai acara wajib diisi.',
            'starts_at.date' => 'Waktu mulai acara harus berupa tanggal dan jam yang benar.',
            'starts_at.after_or_equal' => 'Waktu mulai acara tidak boleh berada di masa lalu.',
            'needs_types.required' => 'Pilih minimal satu jenis kebutuhan.',
            'needs_types.min' => 'Pilih minimal satu jenis kebutuhan.',
            'needs_notes.required' => 'Keterangan kebutuhan wajib diisi.',
            'organizer_name.required' => 'Nama penyelenggara wajib diisi.',
            'city.required' => 'Kota wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp_number.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda hubung, dan awalan +.',
            'contact_consent.required' => 'Persetujuan penayangan nomor wajib dicentang.',
            'contact_consent.accepted' => 'Persetujuan penayangan nomor wajib dicentang.',
            'evidence_type.required' => 'Jenis bukti pendukung wajib dipilih.',
            'evidence_type.enum' => 'Jenis bukti pendukung yang dipilih tidak tersedia.',
            'evidence_url.url' => 'Tautan media sosial harus berupa URL yang benar.',
            'evidence_file.mimes' => 'Bukti pendukung harus berformat JPG, PNG, atau PDF.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $this->requireLocationUnlessOnline($validator);
            $this->requireFundPlanWhenFundNeeded($validator);
            $this->requireEvidence($validator);
        });
    }

    abstract protected function evidenceFileRequired(): bool;

    private function requireLocationUnlessOnline(Validator $validator): void
    {
        if ($this->boolean('is_online') || $this->filled('location')) {
            return;
        }

        $validator->errors()->add('location', 'Lokasi wajib diisi untuk acara tatap muka.');
    }

    private function requireFundPlanWhenFundNeeded(Validator $validator): void
    {
        if (! $this->needsFund() || $this->filled('fund_plan')) {
            return;
        }

        $validator->errors()->add('fund_plan', 'Rencana penggunaan dana wajib diisi bila kebutuhan mencakup dana.');
    }

    private function requireEvidence(Validator $validator): void
    {
        if ($this->input('evidence_type') === EvidenceType::SocialLink->value) {
            $this->requireEvidenceUrl($validator);

            return;
        }

        if (! $this->hasFile('evidence_file') && $this->evidenceFileMissing()) {
            $validator->errors()->add('evidence_file', 'Bukti pendukung wajib diunggah.');
        }
    }

    private function evidenceFileMissing(): bool
    {
        if ($this->evidenceFileRequired()) {
            return true;
        }

        // Editing keeps the previously uploaded evidence, unless the
        // event never had a file (e.g. it used a social link before).
        $event = $this->route('event');

        return $event instanceof Event && blank($event->evidence_path);
    }

    private function requireEvidenceUrl(Validator $validator): void
    {
        if ($this->filled('evidence_url')) {
            return;
        }

        $validator->errors()->add('evidence_url', 'Tautan media sosial wajib diisi.');
    }

    private function needsFund(): bool
    {
        $types = $this->input('needs_types');

        return is_array($types) && in_array(EventNeedType::Fund->value, $types, true);
    }
}

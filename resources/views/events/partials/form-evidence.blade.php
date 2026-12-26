<x-form.field name="evidence_type" label="Jenis bukti pendukung">
    <x-ui.select
        name="evidence_type"
        placeholder="Pilih jenis bukti"
        :options="$evidenceTypeOptions"
        :selected="$event?->evidence_type?->value"
        required
    />
</x-form.field>

<x-form.field name="evidence_url" label="Tautan media sosial komunitas" hint="Diisi bila jenis bukti berupa tautan media sosial.">
    <x-ui.input
        name="evidence_url"
        type="url"
        :value="$event?->evidence_url"
        placeholder="https://instagram.com/nama-komunitas"
    />
</x-form.field>

<x-form.field
    name="evidence_file"
    label="Berkas bukti pendukung"
    :hint="'JPG, PNG, atau PDF, maksimal 5 MB. '.($event ? 'Biarkan kosong bila bukti tetap sama.' : 'Wajib diunggah bila jenis bukti bukan tautan media sosial.')"
>
    <x-ui.input name="evidence_file" type="file" accept=".jpg,.jpeg,.png,.pdf" />
</x-form.field>

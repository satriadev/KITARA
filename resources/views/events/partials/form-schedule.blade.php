<x-form.field name="starts_at" label="Waktu mulai" hint="Gunakan waktu setempat acara berlangsung.">
    <x-ui.input
        name="starts_at"
        type="datetime-local"
        :value="$event?->starts_at?->format('Y-m-d\TH:i')"
        required
    />
</x-form.field>

<x-form.checkbox
    name="is_online"
    :checked="old('is_online', $event?->is_online) === true || old('is_online') === '1'"
    hint="Bila dicentang, lokasi tidak wajib diisi."
>
    Acara berlangsung daring
</x-form.checkbox>

<x-form.field name="location" label="Lokasi" hint="Wajib diisi untuk acara tatap muka.">
    <x-ui.input
        name="location"
        type="text"
        :value="$event?->location"
        placeholder="Contoh: Aula Kelurahan Kebayoran Baru"
    />
</x-form.field>

<x-form.field name="organizer_name" label="Nama penyelenggara atau komunitas">
    <x-ui.input
        name="organizer_name"
        type="text"
        :value="$event?->organizer_name"
        placeholder="Contoh: Komunitas Peduli Tuli"
        required
    />
</x-form.field>

<div class="grid gap-5 sm:grid-cols-2">
    <x-form.field name="city" label="Kota">
        <x-ui.input
            name="city"
            type="text"
            :value="$event?->city"
            placeholder="Contoh: Jakarta Selatan"
            required
        />
    </x-form.field>

    <x-form.field name="whatsapp_number" label="Nomor WhatsApp">
        <x-ui.input
            name="whatsapp_number"
            type="tel"
            :value="$event?->whatsapp_number"
            placeholder="Contoh: 0812 3456 7890"
            required
        />
    </x-form.field>
</div>

<x-form.checkbox
    name="contact_consent"
    :checked="old('contact_consent', $event?->contact_consent) === true || old('contact_consent') === '1'"
    required
    hint="Nomor hanya ditampilkan di halaman acara setelah Anda menyetujui."
>
    Saya menyetujui nomor WhatsApp ditampilkan pada halaman acara
</x-form.checkbox>

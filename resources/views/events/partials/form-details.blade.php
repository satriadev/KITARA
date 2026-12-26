<x-form.field name="title" label="Judul acara">
    <x-ui.input
        name="title"
        type="text"
        :value="$event?->title"
        placeholder="Contoh: Pelatihan bahasa isyarat untuk relawan"
        required
    />
</x-form.field>

<x-form.field
    name="description"
    label="Deskripsi acara"
    hint="Ceritakan tujuan, peserta yang dapat hadir, dan kegiatan utama."
>
    <x-ui.textarea
        name="description"
        :value="$event?->description"
        :rows="5"
        :maxlength="5000"
        placeholder="Contoh: Pelatihan dasar bahasa isyarat untuk relawan dan masyarakat umum."
        required
    />
</x-form.field>

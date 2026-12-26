<x-ui.checkbox-group
    name="needs_types"
    legend="Jenis kebutuhan"
    hint="Pilih satu atau lebih kebutuhan acara."
    :options="$needTypeOptions"
    :selected="$selectedNeedTypes"
    :columns="3"
/>

<x-form.field
    name="needs_notes"
    label="Keterangan kebutuhan"
    hint="Jelaskan jumlah dan bentuk dukungan yang dibutuhkan."
>
    <x-ui.textarea
        name="needs_notes"
        :value="$event?->needs['notes'] ?? ''"
        :maxlength="1000"
        placeholder="Contoh: Dibutuhkan 2 relawan pendamping dan kursi roda"
        required
    />
</x-form.field>

<x-form.field
    name="fund_plan"
    label="Rencana penggunaan dana"
    hint="Diisi bila kebutuhan acara mencakup dana. KITARA tidak memproses dana; rencana ini ditujukan bagi calon kontributor."
>
    <x-ui.textarea
        name="fund_plan"
        :value="$event?->fund_plan"
        :rows="3"
        :maxlength="1000"
        placeholder="Contoh: Konsumsi peserta dan sewa kursi roda"
    />
</x-form.field>

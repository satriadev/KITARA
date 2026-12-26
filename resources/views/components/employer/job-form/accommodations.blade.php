@props([
    'options',
    'selected' => [],
])

<section aria-labelledby="job-accommodations-heading" class="rounded-xl border border-line bg-surface p-5 shadow-sm md:p-6">
    <header class="space-y-1">
        <h2 id="job-accommodations-heading" class="text-lg font-bold text-ink">
            Akomodasi yang disediakan
        </h2>
        <p class="max-w-2xl text-sm text-ink-muted">
            Pilih dukungan yang disiapkan perusahaan untuk menjalankan pekerjaan ini. Boleh dikosongkan jika belum ada.
        </p>
    </header>

    <x-ui.checkbox-group
        name="accommodation_ids"
        legend="Dukungan untuk kandidat"
        :options="$options"
        :selected="$selected"
        :columns="3"
        class="mt-4"
    />
</section>

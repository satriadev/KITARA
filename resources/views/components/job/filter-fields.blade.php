@props([
    'filter',
    'workTypes',
    'skillOptions',
    'accommodationOptions',
    'isApplicant' => true,
    'idPrefix' => 'job-filter',
])
<div class="space-y-4">
    <x-ui.checkbox-group
        name="skills"
        legend="Keahlian"
        :options="$skillOptions"
        :selected="$filter->skillIds"
        :id-prefix="$idPrefix.'-skills'"
    />

    <x-form.field name="work_type" :id="$idPrefix.'-work-type'" label="Tipe kerja">
        <x-ui.select
            name="work_type"
            :id="$idPrefix.'-work-type'"
            placeholder="Semua tipe kerja"
            :options="$workTypes"
            :selected="$filter->workType?->value"
        />
    </x-form.field>

    @if ($isApplicant)
        <div>
            <input type="hidden" name="only_matched" value="0">
            <label for="{{ $idPrefix }}-only-matched" class="flex min-h-11 cursor-pointer items-center gap-2 text-ink">
                <input
                    id="{{ $idPrefix }}-only-matched"
                    type="checkbox"
                    name="only_matched"
                    value="1"
                    class="size-5 shrink-0 accent-brand"
                    @checked($filter->matchScope->value === 'matched')
                />
                <span>Hanya yang cocok</span>
            </label>
        </div>
    @endif

    <x-ui.checkbox-group
        name="accommodations"
        legend="Akomodasi"
        hint="Tampilkan lowongan yang menyediakan semua akomodasi terpilih."
        :options="$accommodationOptions"
        :selected="$filter->accommodationIds"
        :id-prefix="$idPrefix.'-accommodations'"
    />
</div>

@props([
    'action',
    'filter',
    'workTypes',
    'skillOptions',
    'accommodationOptions',
    'isApplicant' => true,
])
<form
    method="get"
    action="{{ $action }}"
    role="search"
    aria-label="Cari lowongan"
    {{ $attributes->merge(['class' => 'flex flex-col gap-2 sm:flex-row sm:items-start']) }}
>
    <div class="min-w-0 flex-1">
        <label for="q" class="sr-only">Cari lowongan berdasarkan nama lowongan, lokasi, atau tipe kerja</label>
        <x-ui.input
            id="q"
            name="q"
            type="search"
            placeholder="Cari nama lowongan, lokasi, atau tipe kerja"
            :value="$filter->keyword"
        />
    </div>

    <div class="flex items-start gap-2">
        <div x-data="navDropdown" @click.outside="close()" class="relative flex-1 sm:flex-none lg:hidden">
            <button
                type="button"
                @click="toggle()"
                :aria-expanded="open.toString()"
                aria-haspopup="true"
                aria-controls="job-filter-menu"
                :class="open ? 'border-brand bg-brand-soft text-brand' : 'border-line-strong bg-surface text-ink hover:bg-brand-soft'"
                class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-lg border px-4 font-bold"
            >
                <x-heroicon-o-funnel class="size-5" aria-hidden="true" />
                Filter
                <span :class="{ 'rotate-180': open }" class="inline-flex">
                    <x-heroicon-o-chevron-down class="size-5" aria-hidden="true" />
                </span>
            </button>

            <div
                id="job-filter-menu"
                x-show="open"
                x-cloak
                @keydown.escape.window="close()"
                class="absolute left-0 top-full z-50 mt-2 max-h-[70vh] w-80 max-w-[calc(100vw-3rem)] space-y-4 overflow-y-auto rounded-lg border border-line bg-surface p-4 text-left shadow-lg md:left-auto md:right-0 md:max-w-none"
            >
                <x-job.filter-fields
                    :filter="$filter"
                    :work-types="$workTypes"
                    :skill-options="$skillOptions"
                    :accommodation-options="$accommodationOptions"
                    :is-applicant="$isApplicant"
                    id-prefix="menu"
                />
            </div>
        </div>

        <x-ui.button type="submit" variant="primary" class="flex-1 sm:flex-none">
            <x-heroicon-o-magnifying-glass class="size-5" aria-hidden="true" />
            Cari
        </x-ui.button>
    </div>
</form>

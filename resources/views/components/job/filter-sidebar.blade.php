@props([
    'action',
    'filter',
    'workTypes',
    'skillOptions',
    'accommodationOptions',
    'isApplicant' => true,
])
<aside
    aria-label="Filter lowongan"
    {{ $attributes->merge(['class' => 'hidden min-w-0 space-y-4 lg:sticky lg:top-24 lg:block lg:max-h-[calc(100vh-7rem)] lg:overflow-y-auto lg:overscroll-contain lg:pr-1 lg:[scrollbar-width:thin]']) }}
>
    <x-ui.card class="border-t-4 border-t-brand">
        <div class="flex items-center gap-2.5 border-b border-line pb-3">
            <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-lg bg-brand-soft text-brand" aria-hidden="true">
                <x-heroicon-o-adjustments-horizontal class="size-5" />
            </span>
            <h2 class="text-base font-bold text-ink">Filter Lowongan</h2>
        </div>

        <p class="mt-3 text-sm text-ink-muted">
            Pilih kriteria untuk menyaring lowongan yang sesuai dengan kebutuhan Anda.
        </p>

        <form method="get" action="{{ $action }}" aria-label="Filter lowongan" class="mt-4 space-y-4">
            @if ($filter->keyword !== null)
                <input type="hidden" name="q" value="{{ $filter->keyword }}">
            @endif

            <x-job.filter-fields
                :filter="$filter"
                :work-types="$workTypes"
                :skill-options="$skillOptions"
                :accommodation-options="$accommodationOptions"
                :is-applicant="$isApplicant"
                id-prefix="sidebar"
            />

            <div class="space-y-2 border-t border-line pt-4">
                <x-ui.button type="submit" variant="primary" class="w-full">
                    <x-heroicon-o-funnel class="size-5" aria-hidden="true" />
                    Terapkan Filter
                </x-ui.button>
                <x-ui.button :href="route('jobs.index')" variant="secondary" class="w-full">
                    <x-heroicon-o-arrow-path class="size-5" aria-hidden="true" />
                    Reset Filter
                </x-ui.button>
            </div>
        </form>
    </x-ui.card>
</aside>

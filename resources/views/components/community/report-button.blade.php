@props([
    'id',
    'action',
    'triggerLabel',
    'iconOnly' => false,
])
<x-ui.modal :id="'report-'.$id" title="Laporkan konten">
    <x-slot:trigger>
        <x-ui.button
            type="button"
            variant="danger-ghost"
            size="sm"
            :icon-only="$iconOnly"
            :aria-label="$triggerLabel"
        >
            <x-heroicon-o-flag class="size-4" aria-hidden="true" />
            @unless ($iconOnly)
                Laporkan
            @endunless
        </x-ui.button>
    </x-slot:trigger>

    <form method="post" action="{{ $action }}" class="space-y-4">
        @csrf

        <div class="flex items-start gap-2.5 rounded-lg border border-line bg-surface-alt p-3 text-sm text-ink-muted">
            <x-heroicon-o-shield-check class="mt-0.5 size-5 shrink-0 text-brand" aria-hidden="true" />
            <p>Ceritakan alasan Anda melaporkan konten ini. Laporan hanya dilihat Admin.</p>
        </div>

        <x-form.field name="reason" :id="'reason-'.$id" label="Alasan laporan (wajib)">
            <x-ui.textarea
                name="reason"
                :id="'reason-'.$id"
                rows="3"
                maxlength="1000"
                required
            />
        </x-form.field>

        <x-ui.button type="submit" variant="primary">
            <x-heroicon-o-paper-airplane class="size-5" aria-hidden="true" />
            Kirim laporan
        </x-ui.button>
    </form>
</x-ui.modal>

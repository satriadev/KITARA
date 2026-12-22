@props([
    'id',
    'action',
    'triggerLabel',
])
<x-ui.modal :id="'report-'.$id" title="Laporkan konten">
    <x-slot:trigger>
        <x-ui.button type="button" variant="ghost" :aria-label="$triggerLabel">Laporkan</x-ui.button>
    </x-slot:trigger>

    <form method="post" action="{{ $action }}" class="space-y-4">
        @csrf

        <p class="text-ink-muted">
            Ceritakan alasan Anda melaporkan konten ini. Laporan hanya dilihat Admin.
        </p>

        <x-form.field name="reason" :id="'reason-'.$id" label="Alasan laporan (wajib)">
            <x-ui.textarea
                name="reason"
                :id="'reason-'.$id"
                rows="3"
                maxlength="1000"
                required
            />
        </x-form.field>

        <x-ui.button type="submit">Kirim laporan</x-ui.button>
    </form>
</x-ui.modal>

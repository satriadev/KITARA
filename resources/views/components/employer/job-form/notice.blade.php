@use('App\Enums\JobStatus')

@props([
    'job' => null,
])

@if ($job?->status === JobStatus::Rejected)
    <x-ui.alert variant="danger" title="Lowongan ditolak moderator">
        <p>{{ $job->status->guidance() }} Pastikan seluruh informasi di bawah sudah sesuai.</p>
        @if ($job->moderation_note)
            <p class="mt-1"><span class="font-bold">Catatan moderator:</span> {{ $job->moderation_note }}</p>
        @endif
    </x-ui.alert>
@elseif ($job?->status === JobStatus::Pending)
    <x-ui.alert variant="warning" title="Lowongan menunggu moderasi">
        {{ $job->status->guidance() }} Anda tetap dapat memperbarui informasi sambil menunggu keputusan.
    </x-ui.alert>
@elseif ($job?->status === JobStatus::Approved)
    <x-ui.alert variant="info" title="Lowongan sedang tayang">
        Menyimpan perubahan akan mengirim lowongan ini ke moderasi ulang sebelum tayang kembali.
    </x-ui.alert>
@endif

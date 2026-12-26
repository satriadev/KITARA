@if ($embedUrl = $embedUrl())
    <div class="space-y-4">
        <div class="aspect-video overflow-hidden rounded-xl border border-line bg-black shadow-xs">
            <iframe
                src="{{ $embedUrl }}"
                title="{{ $title }}"
                class="size-full"
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"
                allow="encrypted-media; picture-in-picture"
                allowfullscreen
            ></iframe>
        </div>
        @if ($slot->isNotEmpty())
            <p class="text-sm text-ink-muted">{{ $slot }}</p>
        @endif
    </div>
@else
    <x-ui.alert variant="info" title="Video belum tersedia">Pelajari materi lewat transkrip dan kuis di bawah.</x-ui.alert>
@endif

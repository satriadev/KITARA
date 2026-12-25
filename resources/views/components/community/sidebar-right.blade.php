<aside aria-label="Panduan dan informasi komunitas" class="space-y-4">
    <x-ui.card class="border-t-4 border-t-brand">
        <h2 class="flex items-center gap-2.5 text-base font-bold text-ink">
            <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-soft text-brand" aria-hidden="true">
                <x-heroicon-o-shield-check class="size-5" />
            </span>
            <span>Panduan Komunitas Inklusif</span>
        </h2>

        <ul class="mt-3 space-y-2.5 text-sm text-ink-muted">
            <li class="flex items-start gap-2.5">
                <span class="mt-0.5 inline-flex size-5 shrink-0 items-center justify-center rounded-full bg-brand-soft text-brand" aria-hidden="true">
                    <x-heroicon-o-heart class="size-3.5" />
                </span>
                <span>Saling menghormati sesama anggota</span>
            </li>
            <li class="flex items-start gap-2.5">
                <span class="mt-0.5 inline-flex size-5 shrink-0 items-center justify-center rounded-full bg-brand-soft text-brand" aria-hidden="true">
                    <x-heroicon-o-chat-bubble-oval-left-ellipsis class="size-3.5" />
                </span>
                <span>Gunakan bahasa yang santun dan jelas</span>
            </li>
            <li class="flex items-start gap-2.5">
                <span class="mt-0.5 inline-flex size-5 shrink-0 items-center justify-center rounded-full bg-brand-soft text-brand" aria-hidden="true">
                    <x-heroicon-o-lock-closed class="size-3.5" />
                </span>
                <span>Hormati privasi diri dan orang lain</span>
            </li>
            <li class="flex items-start gap-2.5">
                <span class="mt-0.5 inline-flex size-5 shrink-0 items-center justify-center rounded-full bg-brand-soft text-brand" aria-hidden="true">
                    <x-heroicon-o-flag class="size-3.5" />
                </span>
                <span>Laporkan konten yang tidak pantas</span>
            </li>
        </ul>
    </x-ui.card>

    <x-ui.card class="border-t-4 border-t-accent">
        <h2 class="flex items-center gap-2.5 text-base font-bold text-ink">
            <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg bg-accent text-on-accent" aria-hidden="true">
                <x-heroicon-o-calendar-days class="size-5" />
            </span>
            <span>Acara Komunitas Terdekat</span>
        </h2>

        <p class="mt-2 text-sm text-ink-muted">
            Ikuti webinar, pelatihan kerja, dan sesi berbagi pengalaman bersama komunitas inklusif KITARA.
        </p>

        <div class="mt-4">
            <x-ui.button :href="route('events.index')" variant="secondary" class="w-full">
                Lihat semua acara
                <x-heroicon-o-arrow-right class="size-5" aria-hidden="true" />
            </x-ui.button>
        </div>
    </x-ui.card>

    <x-ui.card class="border-t-4 border-t-brand">
        <h2 class="flex items-center gap-2.5 text-base font-bold text-ink">
            <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-soft text-brand" aria-hidden="true">
                <x-heroicon-o-speaker-wave class="size-5" />
            </span>
            <span>Dukungan Aksesibilitas</span>
        </h2>

        <p class="mt-2 text-sm text-ink-muted">
            Tekan tombol <strong>Bacakan</strong> di setiap postingan untuk mendengarkan isi diskusi secara audio, atau sesuaikan ukuran huruf dan kontras di panel aksesibilitas.
        </p>
    </x-ui.card>
</aside>

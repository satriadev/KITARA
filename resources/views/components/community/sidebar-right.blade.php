<aside aria-label="Panduan dan informasi komunitas" class="space-y-4">
    <x-ui.card>
        <h2 class="flex items-center gap-2 text-base font-bold text-ink">
            <x-heroicon-o-shield-check class="size-5 shrink-0 text-brand" aria-hidden="true" />
            <span>Panduan Komunitas Inklusif</span>
        </h2>

        <ul class="mt-3 space-y-2.5 text-sm text-ink-muted">
            <li class="flex items-start gap-2.5">
                <x-heroicon-o-heart class="mt-0.5 size-4 shrink-0 text-brand" aria-hidden="true" />
                <span>Saling menghormati sesama anggota</span>
            </li>
            <li class="flex items-start gap-2.5">
                <x-heroicon-o-chat-bubble-oval-left-ellipsis class="mt-0.5 size-4 shrink-0 text-brand" aria-hidden="true" />
                <span>Gunakan bahasa yang santun dan jelas</span>
            </li>
            <li class="flex items-start gap-2.5">
                <x-heroicon-o-lock-closed class="mt-0.5 size-4 shrink-0 text-brand" aria-hidden="true" />
                <span>Hormati privasi diri dan orang lain</span>
            </li>
            <li class="flex items-start gap-2.5">
                <x-heroicon-o-flag class="mt-0.5 size-4 shrink-0 text-brand" aria-hidden="true" />
                <span>Laporkan konten yang tidak pantas</span>
            </li>
        </ul>
    </x-ui.card>

    <x-ui.card>
        <h2 class="flex items-center gap-2 text-base font-bold text-ink">
            <x-heroicon-o-calendar-days class="size-5 shrink-0 text-brand" aria-hidden="true" />
            <span>Acara Komunitas Terdekat</span>
        </h2>

        <p class="mt-2 text-sm text-ink-muted">
            Ikuti webinar, pelatihan kerja, dan sesi berbagi pengalaman bersama komunitas inklusif KITARA.
        </p>

        <div class="mt-4">
            <x-ui.button :href="route('events.index')" variant="secondary" class="w-full">
                Lihat semua acara
            </x-ui.button>
        </div>
    </x-ui.card>

    <x-ui.card>
        <h2 class="flex items-center gap-2 text-base font-bold text-ink">
            <x-heroicon-o-speaker-wave class="size-5 shrink-0 text-brand" aria-hidden="true" />
            <span>Dukungan Aksesibilitas</span>
        </h2>

        <p class="mt-2 text-sm text-ink-muted">
            Tekan tombol <strong>Bacakan</strong> di setiap postingan untuk mendengarkan isi diskusi secara audio, atau sesuaikan ukuran huruf dan kontras di panel aksesibilitas.
        </p>
    </x-ui.card>
</aside>

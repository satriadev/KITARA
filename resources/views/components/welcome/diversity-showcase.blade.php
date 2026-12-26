<section aria-labelledby="diversity-heading" class="border-t border-line bg-surface-alt">
    <div class="mx-auto w-full max-w-6xl px-4 py-16 md:py-24">
        <x-welcome.section-header
            id="diversity-heading"
            intro="Setiap ragam disabilitas membutuhkan fasilitas kerja yang berbeda. Rincian akomodasi tampil di setiap lowongan sebelum Anda melamar."
        >
            Akomodasi untuk tiga ragam disabilitas
        </x-welcome.section-header>

        <div class="mt-10 border-t border-line md:mt-12">
            <article class="grid gap-4 border-b border-line py-8 md:grid-cols-12 md:gap-8">
                <div class="md:col-span-4">
                    <h3 class="text-xl font-bold text-ink">Disabilitas fisik</h3>
                </div>
                <div class="md:col-span-8">
                    <p class="max-w-2xl text-base leading-relaxed text-ink">
                        Untuk pelamar yang memerlukan akses mobilitas di lokasi kerja atau memilih bekerja dari rumah.
                    </p>
                    <ul class="mt-4 max-w-2xl space-y-2 text-base leading-relaxed text-ink">
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-check class="mt-1 size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                            <span>Filter akomodasi: akses kursi roda, peralatan kerja ergonomis, waktu terapi rutin</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-check class="mt-1 size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                            <span>Lowongan dengan tipe kerja onsite, hybrid, atau remote</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-check class="mt-1 size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                            <span>Rincian akomodasi terlihat di setiap kartu lowongan</span>
                        </li>
                    </ul>
                </div>
            </article>

            <article class="grid gap-4 border-b border-line py-8 md:grid-cols-12 md:gap-8">
                <div class="md:col-span-4">
                    <h3 class="text-xl font-bold text-ink">Disabilitas rungu</h3>
                </div>
                <div class="md:col-span-8">
                    <p class="max-w-2xl text-base leading-relaxed text-ink">
                        Untuk teman Tuli yang berkomunikasi secara visual, lewat teks, dan bahasa isyarat Bisindo.
                    </p>
                    <ul class="mt-4 max-w-2xl space-y-2 text-base leading-relaxed text-ink">
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-check class="mt-1 size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                            <span>Akomodasi tercatat: rapat dengan transkrip teks, penerjemah bahasa isyarat, instruksi kerja tertulis</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-check class="mt-1 size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                            <span>Tujuh materi Bisindo level 1 sampai 3 dengan transkrip teks dan kuis pilihan ganda</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-check class="mt-1 size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                            <span>Tombol Bacakan membacakan teks lowongan dan langkah pelatihan</span>
                        </li>
                    </ul>
                    <a href="{{ route('sign-lessons.index') }}" class="mt-3 inline-flex min-h-11 items-center gap-2 font-bold text-brand underline-offset-4 hover:underline">
                        Buka modul Bisindo
                        <x-heroicon-o-arrow-right class="size-5" aria-hidden="true" />
                    </a>
                </div>
            </article>

            <article class="grid gap-4 py-8 md:grid-cols-12 md:gap-8">
                <div class="md:col-span-4">
                    <h3 class="text-xl font-bold text-ink">Disabilitas wicara</h3>
                </div>
                <div class="md:col-span-8">
                    <p class="max-w-2xl text-base leading-relaxed text-ink">
                        Untuk pelamar yang berkomunikasi secara tertulis dan membutuhkan alat bantu suara saat wawancara.
                    </p>
                    <ul class="mt-4 max-w-2xl space-y-2 text-base leading-relaxed text-ink">
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-check class="mt-1 size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                            <span>Tombol Bacakan mengubah teks menjadi suara bahasa Indonesia di lowongan, pelatihan, postingan, dan acara</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-check class="mt-1 size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                            <span>Modul Penyusunan Jawaban Wawancara untuk menulis jawaban lalu membacakannya</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-check class="mt-1 size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                            <span>Akomodasi instruksi kerja tertulis tercatat di lowongan</span>
                        </li>
                    </ul>
                    <a href="{{ route('trainings.index') }}" class="mt-3 inline-flex min-h-11 items-center gap-2 font-bold text-brand underline-offset-4 hover:underline">
                        Buka modul pelatihan
                        <x-heroicon-o-arrow-right class="size-5" aria-hidden="true" />
                    </a>
                </div>
            </article>
        </div>
    </div>
</section>

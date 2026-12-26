<section aria-labelledby="features-heading" class="border-t border-line">
    <div class="mx-auto w-full max-w-6xl px-4 py-16 md:py-24">
        <x-welcome.section-header
            id="features-heading"
            intro="Kecocokan dihitung dari bobot keahlian, kekurangan diarahkan ke modul pelatihan, dan materi bahasa isyarat tersedia dengan transkrip."
        >
            Dari keahlian ke lamaran kerja
        </x-welcome.section-header>

        <div class="mt-10 grid gap-10 md:mt-12 lg:grid-cols-12 lg:gap-8">
            <article class="flex flex-col rounded-lg border border-line bg-surface-alt p-6 md:p-8 lg:col-span-5 lg:self-start">
                <x-heroicon-o-scale class="size-6 text-ink-muted" aria-hidden="true" />
                <h3 class="mt-4 text-xl font-bold text-ink">Skor kecocokan kerja</h3>
                <p class="mt-3 text-base leading-relaxed text-ink-muted">
                    Keahlian wajib berbobot 3 dan keahlian pelengkap berbobot 1. Persentase kecocokan adalah bobot keahlian yang cocok dibagi total bobot yang dibutuhkan lowongan.
                </p>
                <dl class="mt-6 grid grid-cols-2 gap-4 border-t border-line pt-5">
                    <div>
                        <dt class="text-sm text-ink-muted">Bobot keahlian wajib</dt>
                        <dd class="mt-1 text-3xl font-bold tabular-nums text-ink">3</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-ink-muted">Bobot keahlian pelengkap</dt>
                        <dd class="mt-1 text-3xl font-bold tabular-nums text-ink">1</dd>
                    </div>
                </dl>
                <p class="mt-5 border-t border-line pt-5 text-sm leading-relaxed text-ink-muted">
                    Contoh: lowongan butuh dua keahlian wajib dan satu pelengkap (total bobot 7). Jika satu wajib dan satu pelengkap cocok, bobot cocok 4 dari 7 = 57%.
                </p>
                <a href="{{ route('jobs.index') }}" class="mt-6 inline-flex min-h-11 items-center gap-2 self-start font-bold text-brand underline-offset-4 hover:underline">
                    Cari lowongan
                    <x-heroicon-o-arrow-right class="size-5" aria-hidden="true" />
                </a>
            </article>

            <ul class="border-t border-line lg:col-span-7">
                <li class="grid gap-2 border-b border-line py-6 sm:grid-cols-[1.75rem_1fr] sm:gap-x-4">
                    <x-heroicon-o-academic-cap class="mt-1 size-5 text-ink-muted" aria-hidden="true" />
                    <div>
                        <h3 class="text-lg font-bold text-ink">Modul latihan kerja</h3>
                        <p class="mt-2 text-base leading-relaxed text-ink-muted">
                            Pelajari langkah-langkah persiapan wawancara dan tulis jawaban latihan, lalu dengarkan lewat tombol Bacakan.
                        </p>
                        <a href="{{ route('trainings.index') }}" class="mt-1 inline-flex min-h-11 items-center gap-2 font-bold text-brand underline-offset-4 hover:underline">
                            Buka pelatihan
                            <x-heroicon-o-arrow-right class="size-5" aria-hidden="true" />
                        </a>
                    </div>
                </li>
                <li class="grid gap-2 border-b border-line py-6 sm:grid-cols-[1.75rem_1fr] sm:gap-x-4">
                    <x-heroicon-o-hand-raised class="mt-1 size-5 text-ink-muted" aria-hidden="true" />
                    <div>
                        <h3 class="text-lg font-bold text-ink">Bahasa isyarat Bisindo</h3>
                        <p class="mt-2 text-base leading-relaxed text-ink-muted">
                            Tujuh materi video level 1 sampai 3 dengan transkrip teks dan 31 soal kuis pilihan ganda.
                        </p>
                        <a href="{{ route('sign-lessons.index') }}" class="mt-1 inline-flex min-h-11 items-center gap-2 font-bold text-brand underline-offset-4 hover:underline">
                            Materi Bisindo
                            <x-heroicon-o-arrow-right class="size-5" aria-hidden="true" />
                        </a>
                    </div>
                </li>
                <li class="grid gap-2 py-6 sm:grid-cols-[1.75rem_1fr] sm:gap-x-4">
                    <x-heroicon-o-calendar-days class="mt-1 size-5 text-ink-muted" aria-hidden="true" />
                    <div>
                        <h3 class="text-lg font-bold text-ink">Komunitas dan acara</h3>
                        <p class="mt-2 text-base leading-relaxed text-ink-muted">
                            Bagikan pengalaman di forum komunitas dan ikut acara inklusif yang sudah diverifikasi admin.
                        </p>
                        <a href="{{ route('community.index') }}" class="mt-1 inline-flex min-h-11 items-center gap-2 font-bold text-brand underline-offset-4 hover:underline">
                            Masuk komunitas
                            <x-heroicon-o-arrow-right class="size-5" aria-hidden="true" />
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</section>

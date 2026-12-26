<section aria-labelledby="a11y-heading" data-surface="brand" class="bg-primary-900 text-white">
    <div class="mx-auto grid w-full max-w-6xl gap-10 px-4 py-16 md:py-24 lg:grid-cols-12 lg:gap-8">
        <div class="lg:col-span-7">
            <h2 id="a11y-heading" class="max-w-2xl text-2xl font-bold tracking-tight text-white sm:text-3xl">
                Dibangun untuk <span class="box-decoration-clone rounded-sm bg-accent px-1 text-ink">aksesibilitas</span> WCAG 2.2 AA
            </h2>
            <p class="mt-4 max-w-2xl text-base leading-relaxed text-primary-100">
                Panel ukuran teks, mode kontras tinggi, tautan lewati, dan fokus keyboard berlaku di semua halaman. Tombol Bacakan hadir di detail lowongan, langkah pelatihan, postingan, dan acara.
            </p>

            <ul class="mt-8 grid gap-x-8 gap-y-6 border-t border-primary-700 pt-8 sm:grid-cols-2">
                <li class="flex items-start gap-3">
                    <x-heroicon-o-adjustments-horizontal class="mt-0.5 size-5 shrink-0 text-primary-200" aria-hidden="true" />
                    <div>
                        <h3 class="font-bold text-white">Tiga ukuran teks</h3>
                        <p class="mt-1 text-sm leading-relaxed text-primary-100">
                            Pilihan Normal, Besar, dan Terbesar yang ikut menskalakan seluruh halaman
                        </p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <x-heroicon-o-eye class="mt-0.5 size-5 shrink-0 text-primary-200" aria-hidden="true" />
                    <div>
                        <h3 class="font-bold text-white">Mode kontras tinggi</h3>
                        <p class="mt-1 text-sm leading-relaxed text-primary-100">
                            Teks hitam di atas putih, garis batas 2 px, tautan selalu bergaris bawah
                        </p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <x-heroicon-o-key class="mt-0.5 size-5 shrink-0 text-primary-200" aria-hidden="true" />
                    <div>
                        <h3 class="font-bold text-white">Navigasi keyboard</h3>
                        <p class="mt-1 text-sm leading-relaxed text-primary-100">
                            Tautan lewati ke konten utama dan cincin fokus 3 px di setiap kontrol
                        </p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <x-heroicon-o-speaker-wave class="mt-0.5 size-5 shrink-0 text-primary-200" aria-hidden="true" />
                    <div>
                        <h3 class="font-bold text-white">Tombol Bacakan</h3>
                        <p class="mt-1 text-sm leading-relaxed text-primary-100">
                            Membacakan teks lowongan, langkah pelatihan, postingan, dan acara dengan suara bahasa Indonesia
                        </p>
                    </div>
                </li>
            </ul>
        </div>

        <div class="lg:col-span-5">
            <div class="rounded-lg bg-primary-800 p-6 md:p-8">
                <h3 class="text-xl font-bold text-white">Mulai gunakan KITARA</h3>
                <p class="mt-2 text-base leading-relaxed text-primary-100">
                    Daftar akun gratis dengan verifikasi email OTP.
                </p>

                @guest
                    <div class="mt-6 flex flex-col gap-3">
                        <a
                            href="{{ route('register') }}"
                            class="inline-flex min-h-12 items-center justify-center rounded-lg bg-accent px-6 text-lg font-bold text-on-accent transition-colors hover:bg-yellow-300"
                        >
                            Buat akun gratis
                        </a>
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex min-h-12 items-center justify-center rounded-lg border border-primary-300 px-6 text-lg font-bold text-white transition-colors hover:bg-primary-700"
                        >
                            Masuk ke akun
                        </a>
                    </div>
                @endguest

                @auth
                    <div class="mt-6">
                        <a
                            href="{{ route('jobs.index') }}"
                            class="inline-flex min-h-12 w-full items-center justify-center rounded-lg bg-accent px-6 text-lg font-bold text-on-accent transition-colors hover:bg-yellow-300"
                        >
                            Lihat daftar lowongan
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</section>

<x-layout.app title="Materi Bahasa Isyarat">
    <div
        x-data="signLessons"
        aria-labelledby="lessons-heading"
        class="space-y-8"
    >
        <!-- Header Banner -->
        <header class="relative overflow-hidden rounded-2xl border border-line bg-surface p-6 shadow-xs sm:p-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-ui.badge variant="brand">BISINDO & SIBI</x-ui.badge>
                        <x-ui.badge variant="accent">Inklusif & Aksesibel</x-ui.badge>
                    </div>
                    <h1 id="lessons-heading" class="text-2xl font-bold tracking-tight text-ink sm:text-3xl lg:text-4xl">
                        Materi Bahasa Isyarat
                    </h1>
                    <p class="text-base leading-relaxed text-ink-muted">
                        Pusat edukasi bahasa isyarat Indonesia komprehensif. Pelajari modul kurikulum bertahap, eksplorasi abjad jari interaktif, kuasai frasa komunikasi harian dengan video peragaan, dan uji pemahaman lewat kuis terstandar.
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-2 lg:gap-3">
                    <div class="rounded-xl border border-line bg-surface-alt p-3.5 text-center">
                        <div class="text-2xl font-bold text-brand">7</div>
                        <div class="text-xs font-medium text-ink-muted">Modul Kuis</div>
                    </div>
                    <div class="rounded-xl border border-line bg-surface-alt p-3.5 text-center">
                        <div class="text-2xl font-bold text-brand">26</div>
                        <div class="text-xs font-medium text-ink-muted">Abjad Jari A-Z</div>
                    </div>
                    <div class="rounded-xl border border-line bg-surface-alt p-3.5 text-center">
                        <div class="text-2xl font-bold text-brand">15+</div>
                        <div class="text-xs font-medium text-ink-muted">Frasa Harian</div>
                    </div>
                    <div class="rounded-xl border border-line bg-surface-alt p-3.5 text-center">
                        <div class="text-2xl font-bold text-brand">100%</div>
                        <div class="text-xs font-medium text-ink-muted">Video Kurasi</div>
                    </div>
                </div>
            </div>

            <!-- Key Feature Badges -->
            <div class="mt-6 grid gap-3 border-t border-line/60 pt-5 sm:grid-cols-3">
                <div class="flex items-center gap-3 text-sm text-ink">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-soft text-brand">
                        <x-heroicon-o-book-open class="size-5" aria-hidden="true" />
                    </span>
                    <div>
                        <div class="font-semibold">Kurikulum Terstruktur</div>
                        <div class="text-xs text-ink-muted">Level 1 hingga Level 3</div>
                    </div>
                </div>
                <div class="flex items-center gap-3 text-sm text-ink">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-soft text-brand">
                        <x-heroicon-o-video-camera class="size-5" aria-hidden="true" />
                    </span>
                    <div>
                        <div class="font-semibold">Video Peragaan Penutur Tuli</div>
                        <div class="text-xs text-ink-muted">Player responsif & transkrip teks</div>
                    </div>
                </div>
                <div class="flex items-center gap-3 text-sm text-ink">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-soft text-brand">
                        <x-heroicon-o-academic-cap class="size-5" aria-hidden="true" />
                    </span>
                    <div>
                        <div class="font-semibold">Kuis Pemahaman & Riwayat</div>
                        <div class="text-xs text-ink-muted">Evaluasi hasil belajar langsung</div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Navigation Tabs -->
        <nav aria-label="Navigasi bagian materi pembelajaran" class="border-b border-line">
            <div class="flex space-x-2 overflow-x-auto pb-px" role="tablist">
                <button
                    type="button"
                    role="tab"
                    :aria-selected="activeTab === 'lessons'"
                    @click="activeTab = 'lessons'"
                    class="inline-flex shrink-0 items-center gap-2 border-b-2 px-4 py-3 text-sm font-semibold transition-colors"
                    :class="activeTab === 'lessons' ? 'border-brand text-brand' : 'border-transparent text-ink-muted hover:border-line hover:text-ink'"
                >
                    <x-heroicon-o-book-open class="size-4" aria-hidden="true" />
                    <span>Modul & Kuis ({{ $lessons->count() }})</span>
                </button>
                <button
                    type="button"
                    role="tab"
                    :aria-selected="activeTab === 'alphabet'"
                    @click="activeTab = 'alphabet'"
                    class="inline-flex shrink-0 items-center gap-2 border-b-2 px-4 py-3 text-sm font-semibold transition-colors"
                    :class="activeTab === 'alphabet' ? 'border-brand text-brand' : 'border-transparent text-ink-muted hover:border-line hover:text-ink'"
                >
                    <x-heroicon-o-hand-raised class="size-4" aria-hidden="true" />
                    <span>Kamus Abjad & Angka Jari</span>
                </button>
                <button
                    type="button"
                    role="tab"
                    :aria-selected="activeTab === 'phrases'"
                    @click="activeTab = 'phrases'"
                    class="inline-flex shrink-0 items-center gap-2 border-b-2 px-4 py-3 text-sm font-semibold transition-colors"
                    :class="activeTab === 'phrases' ? 'border-brand text-brand' : 'border-transparent text-ink-muted hover:border-line hover:text-ink'"
                >
                    <x-heroicon-o-chat-bubble-left-right class="size-4" aria-hidden="true" />
                    <span>Frasa & Komunikasi Harian</span>
                </button>
                <button
                    type="button"
                    role="tab"
                    :aria-selected="activeTab === 'guide'"
                    @click="activeTab = 'guide'"
                    class="inline-flex shrink-0 items-center gap-2 border-b-2 px-4 py-3 text-sm font-semibold transition-colors"
                    :class="activeTab === 'guide' ? 'border-brand text-brand' : 'border-transparent text-ink-muted hover:border-line hover:text-ink'"
                >
                    <x-heroicon-o-information-circle class="size-4" aria-hidden="true" />
                    <span>Panduan BISINDO vs SIBI</span>
                </button>
            </div>
        </nav>

        <!-- TAB 1: MODUL & KUIS -->
        <div x-show="activeTab === 'lessons'" class="space-y-6">
            <!-- Filter Pills -->
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-line bg-surface p-4 shadow-xs">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-ink-muted">Filter Level:</span>
                    <button
                        type="button"
                        @click="filterLevel = 'all'"
                        class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors"
                        :class="filterLevel === 'all' ? 'bg-brand text-white shadow-xs' : 'bg-surface-alt text-ink hover:bg-neutral-200'"
                    >Semua</button>
                    <button
                        type="button"
                        @click="filterLevel = '1'"
                        class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors"
                        :class="filterLevel === '1' ? 'bg-brand text-white shadow-xs' : 'bg-surface-alt text-ink hover:bg-neutral-200'"
                    >Level 1 (Dasar)</button>
                    <button
                        type="button"
                        @click="filterLevel = '2'"
                        class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors"
                        :class="filterLevel === '2' ? 'bg-brand text-white shadow-xs' : 'bg-surface-alt text-ink hover:bg-neutral-200'"
                    >Level 2 (Menengah)</button>
                    <button
                        type="button"
                        @click="filterLevel = '3'"
                        class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors"
                        :class="filterLevel === '3' ? 'bg-brand text-white shadow-xs' : 'bg-surface-alt text-ink hover:bg-neutral-200'"
                    >Level 3 (Lanjutan & Kerja)</button>
                </div>
                <div class="text-xs text-ink-muted">
                    Menampilkan materi terverifikasi dengan kuis
                </div>
            </div>

            @if ($lessons->isEmpty())
                <x-ui.empty-state title="Belum ada materi" icon="academic-cap">
                    Materi bahasa isyarat akan tampil di sini setelah tersedia.
                </x-ui.empty-state>
            @else
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($lessons as $lesson)
                        <div
                            x-show="filterLevel === 'all' || filterLevel === '{{ $lesson->level }}'"
                            class="flex flex-col justify-between rounded-xl border border-line bg-surface p-5 shadow-xs transition-shadow hover:shadow-md"
                        >
                            <div class="space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5">
                                        <x-ui.badge variant="brand">Level {{ $lesson->level }}</x-ui.badge>
                                        <span class="rounded-md bg-neutral-100 px-2 py-0.5 text-xs font-semibold text-neutral-700">
                                            {{ $lesson->system_tag }}
                                        </span>
                                    </div>
                                    <span class="flex items-center gap-1 text-xs font-semibold text-ink-muted">
                                        <x-heroicon-m-academic-cap class="size-4 text-brand" aria-hidden="true" />
                                        {{ $lesson->questions_count }} Soal
                                    </span>
                                </div>

                                <div class="text-xs font-medium text-brand">{{ $lesson->category }}</div>
                                <h2 class="text-lg font-bold leading-snug text-ink">{{ $lesson->title }}</h2>
                                <p class="line-clamp-2 text-sm leading-relaxed text-ink-muted">{{ $lesson->description }}</p>
                            </div>

                            <div class="mt-5 space-y-3 border-t border-line/60 pt-4">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-ink-muted">
                                    <div class="flex items-center gap-3">
                                        <span class="inline-flex items-center gap-1 text-emerald-700 font-medium">
                                            <x-heroicon-m-video-camera class="size-3.5 text-emerald-600" aria-hidden="true" />
                                            Video Kurasi
                                        </span>
                                        <span class="inline-flex items-center gap-1 text-ink-muted">
                                            <x-heroicon-m-document-text class="size-3.5 text-brand" aria-hidden="true" />
                                            Transkrip
                                        </span>
                                    </div>
                                    <span class="text-xs text-ink-muted font-medium">{{ $lesson->estimated_duration }}</span>
                                </div>

                                <x-ui.button
                                    :href="route('sign-lessons.show', $lesson)"
                                    :aria-label="'Buka materi: '.$lesson->title"
                                    variant="secondary"
                                    class="w-full justify-between"
                                >
                                    <span>Buka materi</span>
                                    <x-heroicon-m-arrow-right class="size-4" aria-hidden="true" />
                                </x-ui.button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- TAB 2: KAMUS ABJAD & ANGKA JARI -->
        <div x-show="activeTab === 'alphabet'" x-cloak class="space-y-6">
            <!-- Interactive Alphabet Grid & Detail Card -->
            <div class="grid gap-6 lg:grid-cols-3">
                <!-- A-Z Selector -->
                <div class="rounded-xl border border-line bg-surface p-5 shadow-xs lg:col-span-2 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-3">
                        <div>
                            <h3 class="text-base font-bold text-ink">Pilih Huruf Abjad (A - Z)</h3>
                            <p class="text-xs text-ink-muted">Klik salah satu huruf untuk melihat panduan gestur dan perbedaan sistem.</p>
                        </div>
                        <span class="rounded-full bg-brand-soft px-3 py-1 text-xs font-bold text-brand">
                            BISINDO (2 Tangan & 1 Tangan)
                        </span>
                    </div>

                    <div class="grid grid-cols-6 gap-2 sm:grid-cols-9 md:grid-cols-9">
                        <template x-for="item in alphabetList" :key="item.letter">
                            <button
                                type="button"
                                @click="selectedLetter = item.letter"
                                class="flex h-12 flex-col items-center justify-center rounded-lg border text-base font-bold transition-all"
                                :class="selectedLetter === item.letter ? 'border-brand bg-brand text-white shadow-sm ring-2 ring-brand/30' : 'border-line bg-surface-alt text-ink hover:border-brand hover:bg-brand-soft hover:text-brand'"
                            >
                                <span x-text="item.letter"></span>
                                <span class="text-[9px] font-normal opacity-80" x-text="item.hands + ' Tangan'"></span>
                            </button>
                        </template>
                    </div>

                    <!-- Latihan Mengeja Nama -->
                    <div class="mt-4 rounded-xl border border-line/80 bg-surface-alt p-4 space-y-3">
                        <h4 class="text-sm font-bold text-ink flex items-center gap-2">
                            <x-heroicon-o-pencil-square class="size-4 text-brand" aria-hidden="true" />
                            <span>Simulasi Eja Nama Sendiri (Fingerspelling)</span>
                        </h4>
                        <div class="flex flex-col sm:flex-row gap-2">
                            <input
                                type="text"
                                x-model="practiceWord"
                                maxlength="15"
                                placeholder="Ketik nama atau kata..."
                                class="flex-1 rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink font-semibold uppercase tracking-wider focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
                            />
                            <button
                                type="button"
                                @click="practiceWord = 'KITARA'"
                                class="rounded-lg border border-line bg-surface px-3 py-2 text-xs font-semibold text-ink hover:bg-neutral-100"
                            >Reset "KITARA"</button>
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5 pt-1">
                            <span class="text-xs font-medium text-ink-muted">Urutan Huruf:</span>
                            <template x-for="(charObj, idx) in getPracticeLetters()" :key="idx">
                                <button
                                    type="button"
                                    @click="selectedLetter = charObj.letter"
                                    class="inline-flex size-7 items-center justify-center rounded-md font-bold text-xs transition-colors"
                                    :class="selectedLetter === charObj.letter ? 'bg-brand text-white' : 'bg-surface border border-line text-ink hover:bg-brand-soft hover:text-brand'"
                                    x-text="charObj.letter"
                                ></button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Active Letter Detail Card -->
                <div class="rounded-xl border border-line bg-surface p-5 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b border-line pb-3">
                        <div class="flex items-center gap-3">
                            <div class="flex size-14 items-center justify-center rounded-xl bg-brand font-black text-3xl text-white shadow-xs">
                                <span x-text="getSelectedLetter().letter"></span>
                            </div>
                            <div>
                                <div class="text-xs font-bold uppercase tracking-wider text-ink-muted">Huruf Terpilih</div>
                                <div class="text-lg font-bold text-ink" x-text="'Huruf ' + getSelectedLetter().letter"></div>
                            </div>
                        </div>
                        <span
                            class="rounded-full px-2.5 py-1 text-xs font-bold"
                            :class="getSelectedLetter().hands === 2 ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800'"
                            x-text="getSelectedLetter().hands + ' Tangan'"
                        ></span>
                    </div>

                    <div class="space-y-3 text-sm">
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-ink-muted mb-1">Panduan Pembentukan BISINDO</div>
                            <p class="leading-relaxed text-ink" x-text="getSelectedLetter().desc"></p>
                        </div>

                        <div class="rounded-lg bg-surface-alt p-3 space-y-1 text-xs">
                            <div class="font-bold text-ink">Perbedaan dengan SIBI:</div>
                            <p class="text-ink-muted" x-text="getSelectedLetter().sibiDiff"></p>
                        </div>

                        <div class="space-y-1 text-xs text-ink-muted border-t border-line/60 pt-3">
                            <div class="flex items-center gap-1.5 font-semibold text-ink">
                                <x-heroicon-o-check-circle class="size-4 text-emerald-600" aria-hidden="true" />
                                <span>Petunjuk Visual:</span>
                            </div>
                            <ul class="list-inside list-disc space-y-0.5">
                                <li>Posisikan tangan di depan dada setinggi bahu.</li>
                                <li>Arahkan telapak tangan ke lawan bicara.</li>
                                <li>Pertahankan bentuk jari tetap stabil selama 1-2 detik saat mengeja nama.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Numbers Reference (1 to 10) -->
            <section class="rounded-xl border border-line bg-surface p-5 shadow-xs space-y-4">
                <div class="border-b border-line pb-3">
                    <h3 class="text-lg font-bold text-ink flex items-center gap-2">
                        <x-heroicon-o-calculator class="size-5 text-brand" aria-hidden="true" />
                        <span>Isyarat Angka Dasar (1 Sampai 10)</span>
                    </h3>
                    <p class="text-xs text-ink-muted">Angka 1-10 umumnya menggunakan satu tangan dominan di depan dada.</p>
                </div>
                <div class="grid gap-3 sm:grid-cols-2 md:grid-cols-5">
                    <template x-for="n in numbersList" :key="n.num">
                        <div class="rounded-lg border border-line bg-surface-alt p-3.5 space-y-1.5 hover:border-brand transition-colors">
                            <div class="flex items-center justify-between">
                                <span class="flex size-7 items-center justify-center rounded-md bg-brand font-bold text-sm text-white" x-text="n.num"></span>
                                <span class="text-[10px] font-semibold text-ink-muted">Angka</span>
                            </div>
                            <p class="text-xs leading-relaxed text-ink" x-text="n.desc"></p>
                        </div>
                    </template>
                </div>
            </section>
        </div>

        <!-- TAB 3: FRASA & KOMUNIKASI HARIAN -->
        <div x-show="activeTab === 'phrases'" x-cloak class="space-y-6">
            <!-- Phrase Category Filter & Cards -->
            <div class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-ink-muted">Kategori Frasa:</span>
                        <button
                            type="button"
                            @click="phraseCategory = 'all'"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors"
                            :class="phraseCategory === 'all' ? 'bg-brand text-white shadow-xs' : 'bg-surface border border-line text-ink hover:bg-neutral-100'"
                        >Semua Frasa</button>
                        <button
                            type="button"
                            @click="phraseCategory = 'greetings'"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors"
                            :class="phraseCategory === 'greetings' ? 'bg-brand text-white shadow-xs' : 'bg-surface border border-line text-ink hover:bg-neutral-100'"
                        >Salam & Sapaan</button>
                        <button
                            type="button"
                            @click="phraseCategory = 'polite'"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors"
                            :class="phraseCategory === 'polite' ? 'bg-brand text-white shadow-xs' : 'bg-surface border border-line text-ink hover:bg-neutral-100'"
                        >Ungkapan Sopan</button>
                        <button
                            type="button"
                            @click="phraseCategory = 'common'"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors"
                            :class="phraseCategory === 'common' ? 'bg-brand text-white shadow-xs' : 'bg-surface border border-line text-ink hover:bg-neutral-100'"
                        >Pertanyaan & Perkenalan</button>
                        <button
                            type="button"
                            @click="phraseCategory = 'workplace'"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors"
                            :class="phraseCategory === 'workplace' ? 'bg-brand text-white shadow-xs' : 'bg-surface border border-line text-ink hover:bg-neutral-100'"
                        >Dunia Kerja</button>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <template x-for="(phrase, idx) in getFilteredPhrases()" :key="idx">
                        <div class="flex flex-col justify-between rounded-xl border border-line bg-surface p-5 shadow-xs hover:border-brand transition-all">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="rounded-full bg-brand-soft px-2.5 py-0.5 text-xs font-bold text-brand uppercase" x-text="phrase.category"></span>
                                    <x-heroicon-o-chat-bubble-bottom-center-text class="size-4 text-ink-muted" aria-hidden="true" />
                                </div>
                                <h3 class="text-lg font-bold text-ink" x-text="phrase.title"></h3>
                                
                                <div class="rounded-lg bg-surface-alt p-2.5 text-xs space-y-1">
                                    <div class="font-bold text-brand flex items-center gap-1">
                                        <x-heroicon-o-face-smile class="size-3.5" aria-hidden="true" />
                                        <span>Ekspresi Wajah:</span>
                                    </div>
                                    <p class="text-ink-muted" x-text="phrase.expression"></p>
                                </div>

                                <p class="text-xs leading-relaxed text-ink" x-text="phrase.desc"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- TAB 4: PANDUAN BISINDO VS SIBI -->
        <div x-show="activeTab === 'guide'" x-cloak class="space-y-6">
            <section class="rounded-xl border border-line bg-surface p-6 shadow-xs space-y-6">
                <div>
                    <h2 class="text-xl font-bold text-ink">Perbandingan Sistem Isyarat di Indonesia</h2>
                    <p class="mt-1 text-sm text-ink-muted">
                        Memahami perbedaan mendasar antara BISINDO dan SIBI sangat penting agar Anda dapat berkomunikasi dengan tepat dan menghargai identitas budaya komunitas Tuli.
                    </p>
                </div>

                <div class="overflow-x-auto rounded-xl border border-line">
                    <table class="w-full border-collapse text-left text-sm">
                        <caption class="sr-only">Tabel perbandingan BISINDO dan SIBI</caption>
                        <thead>
                            <tr class="border-b border-line bg-surface-alt text-ink">
                                <th scope="col" class="p-3.5 font-bold">Karakteristik</th>
                                <th scope="col" class="p-3.5 font-bold text-brand">BISINDO (Bahasa Isyarat Indonesia)</th>
                                <th scope="col" class="p-3.5 font-bold text-neutral-800">SIBI (Sistem Isyarat Bahasa Indonesia)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr class="hover:bg-neutral-50">
                                <th scope="row" class="p-3.5 font-semibold text-ink">Sifat Bahasa</th>
                                <td class="p-3.5 text-ink">Bahasa alami yang tumbuh organik di komunitas Tuli Indonesia.</td>
                                <td class="p-3.5 text-ink">Sistem isyarat buatan yang disusun pemerintah untuk pengajaran formal.</td>
                            </tr>
                            <tr class="hover:bg-neutral-50">
                                <th scope="row" class="p-3.5 font-semibold text-ink">Abjad Jari</th>
                                <td class="p-3.5 text-ink">Banyak melibatkan dua tangan, dengan sebagian huruf satu tangan (C, E, I, J, L, O, R, U, V, Z).</td>
                                <td class="p-3.5 text-ink">Seluruhnya menggunakan satu tangan (mengadopsi sistem ASL Amerika).</td>
                            </tr>
                            <tr class="hover:bg-neutral-50">
                                <th scope="row" class="p-3.5 font-semibold text-ink">Tata Bahasa</th>
                                <td class="p-3.5 text-ink">Mengikuti logika visual spasial dan konteks makna, bukan urutan kata bahasa lisan.</td>
                                <td class="p-3.5 text-ink">Mengikuti tata bahasa Indonesia lisan kata demi kata, lengkap dengan imbuhan (me-, di-, -kan).</td>
                            </tr>
                            <tr class="hover:bg-neutral-50">
                                <th scope="row" class="p-3.5 font-semibold text-ink">Peran Ekspresi Wajah</th>
                                <td class="p-3.5 text-ink">Wajib dan merupakan bagian integral tata bahasa (menentukan intonasi, tanya, sanggahan).</td>
                                <td class="p-3.5 text-ink">Lebih sebagai pelengkap gestur tangan.</td>
                            </tr>
                            <tr class="hover:bg-neutral-50">
                                <th scope="row" class="p-3.5 font-semibold text-ink">Penggunaan Utama</th>
                                <td class="p-3.5 text-ink">Percakapan sehari-hari, interaksi sosial komunitas Tuli, dan komunikasi tempat kerja inklusif.</td>
                                <td class="p-3.5 text-ink">Instruksi belajar mengajar di Sekolah Luar Biasa (SLB).</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-line bg-surface-alt p-4 space-y-2">
                        <div class="flex items-center gap-2 font-bold text-ink">
                            <x-heroicon-o-light-bulb class="size-5 text-accent" aria-hidden="true" />
                            <span>Mengapa KITARA Berfokus pada BISINDO?</span>
                        </div>
                        <p class="text-xs leading-relaxed text-ink-muted">
                            BISINDO adalah bahasa ibu dan bahasa percakapan sehari-hari yang digunakan oleh mayoritas rekan Tuli di lingkungan sosial maupun dunia kerja. Menguasai BISINDO membuka komunikasi yang luwes, ramah, dan setara tanpa kekakuan tata bahasa lisan.
                        </p>
                    </div>
                    <div class="rounded-xl border border-line bg-surface-alt p-4 space-y-2">
                        <div class="flex items-center gap-2 font-bold text-ink">
                            <x-heroicon-o-building-office-2 class="size-5 text-brand" aria-hidden="true" />
                            <span>Dukungan Komunitas Resmi</span>
                        </div>
                        <p class="text-xs leading-relaxed text-ink-muted">
                            Untuk memperdalam bahasa isyarat langsung dari penutur asli Tuli, Anda dapat bergabung dalam kelas yang diselenggarakan oleh <strong>Pusbisindo</strong> (Pusat Bahasa Isyarat Indonesia) di bawah naungan <strong>Gerkatin</strong>.
                        </p>
                    </div>
                </div>
            </section>
        </div>

        <!-- Tips Belajar Footer -->
        <footer class="rounded-xl border border-line bg-surface-alt p-5 sm:p-6">
            <h2 class="flex items-center gap-2 text-base font-bold text-ink">
                <x-heroicon-o-light-bulb class="size-5 text-accent" aria-hidden="true" />
                Tips Belajar Bahasa Isyarat
            </h2>
            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-ink-muted">
                <li>Amati peragaan gerakan tangan dan ekspresi wajah pada video dengan seksama.</li>
                <li>Gunakan fitur transkrip teks lengkap untuk meninjau arti dan ejaan isyarat.</li>
                <li>Kerjakan kuis pemahaman setelah mempelajari setiap materi untuk memperkuat ingatan.</li>
                <li>Gunakan fitur latihan eja nama pada kamus abjad untuk melatih keluwesan jari setiap hari.</li>
            </ul>
        </footer>
    </div>
</x-layout.app>

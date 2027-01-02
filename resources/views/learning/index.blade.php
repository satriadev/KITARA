<x-layout.app title="Materi Bahasa Isyarat">
    <div x-data="signLessons" aria-labelledby="lessons-heading" class="space-y-8">
        <header class="space-y-3 border-b border-line pb-6">
            <h1 id="lessons-heading" class="text-3xl font-bold leading-tight text-ink">Materi Bahasa Isyarat</h1>
            <p class="max-w-2xl text-base leading-relaxed text-ink-muted">
                Pelajari BISINDO lewat modul bertahap, abjad jari, frasa sehari-hari, dan kuis singkat.
            </p>
        </header>

        @cannot('submit', \App\Models\SignLesson::class)
            <x-ui.alert variant="info" title="Mode baca saja">
                Akun admin dapat membaca materi bahasa isyarat, tetapi tidak dapat mengerjakan kuis atau menyimpan hasil belajar.
            </x-ui.alert>
        @endcannot

        <nav aria-label="Navigasi bagian materi pembelajaran" class="border-b border-line">
            <div class="flex gap-6 overflow-x-auto" role="tablist">
                <x-learning.section-tab tab="lessons" :label="'Modul & kuis ('.$lessons->count().')'" />
                <x-learning.section-tab tab="alphabet" label="Abjad & angka" />
                <x-learning.section-tab tab="phrases" label="Frasa harian" />
                <x-learning.section-tab tab="guide" label="BISINDO vs SIBI" />
            </div>
        </nav>

        <div
            x-show="activeTab === 'lessons'"
            id="tab-lessons"
            role="tabpanel"
            aria-labelledby="tab-button-lessons"
            class="space-y-6"
        >
            <div class="flex flex-wrap items-center gap-2">
                <span class="mr-1 text-sm text-ink-muted">Level</span>
                <x-learning.filter-button model="filterLevel" value="all" label="Semua" />
                <x-learning.filter-button model="filterLevel" value="1" label="Dasar" />
                <x-learning.filter-button model="filterLevel" value="2" label="Menengah" />
                <x-learning.filter-button model="filterLevel" value="3" label="Lanjutan & kerja" />
            </div>

            @if ($lessons->isEmpty())
                <x-ui.empty-state title="Belum ada materi" icon="academic-cap">
                    Materi bahasa isyarat akan tampil di sini setelah tersedia.
                </x-ui.empty-state>
            @else
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($lessons as $lesson)
                        <x-learning.lesson-card :lesson="$lesson" />
                    @endforeach
                </div>
            @endif
        </div>

        <x-learning.alphabet-panel />
        <x-learning.phrases-panel />
        <x-learning.guide-panel />

        <section aria-labelledby="tips-heading" class="border-t border-line pt-6">
            <h2 id="tips-heading" class="text-lg font-bold text-ink">Tips belajar</h2>
            <ul class="mt-3 list-disc space-y-1 pl-5 text-sm leading-relaxed text-ink-muted">
                <li>Amati peragaan tangan dan ekspresi wajah pada video dengan saksama.</li>
                <li>Gunakan transkrip teks untuk meninjau arti dan ejaan isyarat.</li>
                <li>Kerjakan kuis pemahaman setelah mempelajari setiap materi.</li>
                <li>Latih eja nama di kamus abjad setiap hari.</li>
            </ul>
        </section>
    </div>
</x-layout.app>

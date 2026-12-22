<x-layout.app title="Materi Bahasa Isyarat">
    <section aria-labelledby="lessons-heading" class="space-y-6">
        <div>
            <h1 id="lessons-heading" class="text-2xl font-bold text-ink">Materi Bahasa Isyarat</h1>
            <p class="mt-2 max-w-prose text-ink-muted">
                Pelajari materi bertahap dan uji pemahaman melalui kuis pilihan ganda.
            </p>
        </div>

        @if ($lessons->isEmpty())
            <x-ui.empty-state title="Belum ada materi" icon="academic-cap">
                Materi bahasa isyarat akan tampil di sini setelah tersedia.
            </x-ui.empty-state>
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($lessons as $lesson)
                    <x-ui.card as="article">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-3">
                                <x-ui.badge variant="brand">Level {{ $lesson->level }}</x-ui.badge>
                                <span class="text-sm text-ink-muted">{{ $lesson->questions_count }} soal</span>
                            </div>
                            <h2 class="text-lg font-bold text-ink">{{ $lesson->title }}</h2>
                            <p class="text-ink-muted">{{ $lesson->description }}</p>
                            <x-ui.button
                                :href="route('sign-lessons.show', $lesson)"
                                :aria-label="'Buka materi: '.$lesson->title"
                                variant="secondary"
                                class="w-full"
                            >Buka materi</x-ui.button>
                        </div>
                    </x-ui.card>
                @endforeach
            </div>
        @endif
    </section>
</x-layout.app>

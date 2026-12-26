<x-layout.app :title="$lesson->title">
    <article
        x-data="quiz"
        x-init="$el.querySelectorAll('input[type=radio]:checked').forEach(r => { const m = r.name.match(/\[(\d+)\]/); if (m) select(parseInt(m[1]), parseInt(r.value)); })"
        aria-labelledby="lesson-title"
        class="mx-auto max-w-4xl space-y-6"
    >
        <p>
            <a href="{{ route('sign-lessons.index') }}" class="inline-flex items-center gap-1.5 font-bold text-brand underline hover:text-brand-hover">
                <x-heroicon-o-arrow-left class="size-4" aria-hidden="true" />
                <span>Kembali ke daftar materi</span>
            </a>
        </p>

        <header class="rounded-xl border border-line bg-surface p-5 shadow-xs sm:p-6 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.badge variant="brand">Level {{ $lesson->level }}</x-ui.badge>
                    <span class="rounded-md bg-neutral-100 px-2 py-0.5 text-xs font-semibold text-neutral-700">
                        {{ $lesson->system_tag }}
                    </span>
                    <span class="rounded-md bg-brand-soft px-2 py-0.5 text-xs font-semibold text-brand">
                        {{ $lesson->category }}
                    </span>
                    <span class="inline-flex items-center gap-1 text-xs font-medium text-ink-muted">
                        <x-heroicon-o-academic-cap class="size-4 text-brand" aria-hidden="true" />
                        {{ $lesson->questions->count() }} Soal Kuis
                    </span>
                </div>
                @if ($attempts->isNotEmpty() && $attempts->max('score') === $attempts->first()->total)
                    <x-ui.badge variant="success"><x-heroicon-s-check-circle class="size-3.5" aria-hidden="true" /> Lulus Sempurna</x-ui.badge>
                @elseif ($attempts->isNotEmpty())
                    <x-ui.badge variant="accent">Skor Terbaik: {{ $attempts->max('score') }}/{{ $attempts->first()->total }}</x-ui.badge>
                @endif
            </div>
            <h1 id="lesson-title" class="text-2xl font-bold text-ink sm:text-3xl">{{ $lesson->title }}</h1>
            <p class="text-ink-muted leading-relaxed">{{ $lesson->description }}</p>
        </header>

        @if ($lesson->image_path)
            <figure class="overflow-hidden rounded-xl border border-line bg-surface-alt p-3 shadow-xs">
                <img src="{{ asset($lesson->image_path) }}" alt="{{ $lesson->image_alt }}" class="mx-auto max-h-96 w-full rounded-lg object-contain">
                @if ($lesson->image_alt)
                    <figcaption class="mt-2 text-center text-xs text-ink-muted">
                        {{ $lesson->image_alt }}
                    </figcaption>
                @endif
            </figure>
        @endif

        @if ($lesson->video_url)
            <section aria-labelledby="video-heading" class="rounded-xl border border-line bg-surface p-5 shadow-xs space-y-4">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <h2 id="video-heading" class="flex items-center gap-2 text-xl font-bold text-ink">
                        <x-heroicon-o-video-camera class="size-5 text-brand" aria-hidden="true" />
                        <span>Video materi</span>
                    </h2>
                    <div class="flex items-center gap-3 text-xs">
                        <span class="text-ink-muted">Peragaan Penutur Tuli</span>
                        <a
                            href="{{ $lesson->video_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-bold text-brand underline hover:text-brand-hover inline-flex items-center gap-1"
                        >
                            <span>Buka di tab baru</span>
                            <x-heroicon-m-arrow-top-right-on-square class="size-3.5" aria-hidden="true" />
                        </a>
                    </div>
                </div>

                <x-learning.video :url="$lesson->video_url" :title="'Video '.$lesson->title" />

                <!-- Video Learning Visual Cues -->
                <div class="grid gap-3 rounded-lg border border-line/70 bg-surface-alt p-3.5 sm:grid-cols-3 text-xs">
                    <div class="flex items-start gap-2">
                        <x-heroicon-o-eye class="size-4 text-brand shrink-0 mt-0.5" aria-hidden="true" />
                        <div>
                            <span class="font-bold text-ink">Kontak Mata:</span>
                            <p class="text-ink-muted">Tatap langsung wajah dan ruang tangan pembicara.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-2">
                        <x-heroicon-o-face-smile class="size-4 text-brand shrink-0 mt-0.5" aria-hidden="true" />
                        <div>
                            <span class="font-bold text-ink">Ekspresi Wajah:</span>
                            <p class="text-ink-muted">Berperan penting membawa makna dan menandai jenis kalimat.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-2">
                        <x-heroicon-o-hand-raised class="size-4 text-brand shrink-0 mt-0.5" aria-hidden="true" />
                        <div>
                            <span class="font-bold text-ink">Ruang Isyarat:</span>
                            <p class="text-ink-muted">Gerakan tangan terpusat di depan dada setinggi bahu.</p>
                        </div>
                    </div>
                </div>
            </section>
        @else
            <x-ui.alert variant="info">Video belum tersedia. Anda tetap dapat mempelajari transkrip teks di bawah.</x-ui.alert>
        @endif

        <section aria-labelledby="transcript-heading" class="space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h2 id="transcript-heading" class="flex items-center gap-2 text-xl font-bold text-ink">
                    <x-heroicon-o-document-text class="size-5 text-brand" aria-hidden="true" />
                    <span>Transkrip teks</span>
                </h2>
                <x-a11y.speak-button target="transcript-content" />
            </div>
            <x-ui.card as="div">
                <div id="transcript-content" class="prose max-w-none leading-relaxed text-ink">{!! nl2br(e($lesson->transcript)) !!}</div>
            </x-ui.card>
        </section>

        <section aria-labelledby="quiz-heading" class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 id="quiz-heading" class="flex items-center gap-2 text-xl font-bold text-ink">
                    <x-heroicon-o-academic-cap class="size-5 text-brand" aria-hidden="true" />
                    <span>Kuis pemahaman</span>
                </h2>
                @if ($lesson->questions->isNotEmpty())
                    <div class="rounded-lg border border-line bg-surface-alt px-3 py-1 text-sm font-medium text-ink" x-cloak>
                        Dijawab: <span x-text="Object.keys(answers).length" class="font-bold text-brand">0</span> / {{ $lesson->questions->count() }}
                    </div>
                @endif
            </div>

            @if ($lesson->questions->isEmpty())
                <x-ui.alert variant="warning">Kuis belum tersedia untuk materi ini.</x-ui.alert>
            @else
                @auth
                    <x-form.errors />
                    <form method="post" action="{{ route('sign-lessons.quiz.store', $lesson) }}" class="space-y-4">
                        @csrf
                        @foreach ($lesson->questions as $question)
                            <fieldset class="rounded-xl border border-line bg-surface p-4 shadow-xs sm:p-5">
                                <legend class="px-2 font-bold text-ink">{{ $loop->iteration }}. {{ $question->question }}</legend>
                                <div class="mt-3 space-y-2">
                                    @foreach ($question->options as $optionIndex => $option)
                                        <label class="flex min-h-11 cursor-pointer items-center gap-3 rounded-lg border p-3 transition-colors" :class="isSelected({{ $loop->parent->index }}, {{ $optionIndex }}) ? 'border-brand bg-brand-soft ring-1 ring-brand font-semibold text-ink' : 'border-line bg-surface hover:bg-neutral-50 text-ink'">
                                            <input type="radio" name="answers[{{ $loop->parent->index }}]" value="{{ $optionIndex }}" class="size-5 text-brand" @change="select({{ $loop->parent->index }}, {{ $optionIndex }})" @if (old('answers.'.($loop->parent->index)) !== null && (int) old('answers.'.($loop->parent->index)) === $optionIndex) checked @endif required>
                                            <span>{{ $option }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endforeach
                        <div class="flex items-center justify-end pt-2">
                            <x-ui.button type="submit">Kirim jawaban</x-ui.button>
                        </div>
                    </form>
                @else
                    <div class="rounded-xl border border-line bg-surface p-5 text-center shadow-xs space-y-3">
                        <x-heroicon-o-lock-closed class="mx-auto size-8 text-ink-muted" aria-hidden="true" />
                        <h3 class="text-base font-bold text-ink">Masuk untuk Mengikuti Kuis</h3>
                        <p class="text-sm text-ink-muted">Silakan masuk ke akun Anda untuk mengerjakan kuis pemahaman dan menyimpan skor evaluasi hasil belajar.</p>
                        <x-ui.button :href="route('login')">Masuk Sekarang</x-ui.button>
                    </div>
                @endauth
            @endif
        </section>

        <section aria-labelledby="attempt-heading" class="space-y-3">
            <h2 id="attempt-heading" class="flex items-center gap-2 text-xl font-bold text-ink">
                <x-heroicon-o-clock class="size-5 text-brand" aria-hidden="true" />
                <span>Riwayat percobaan</span>
            </h2>
            @if ($attempts->isEmpty())
                <p class="text-ink-muted">Belum ada percobaan kuis.</p>
            @else
                <div class="overflow-x-auto rounded-xl border border-line bg-surface">
                    <table class="w-full border-collapse text-left">
                        <caption class="sr-only">Riwayat 10 percobaan kuis terakhir</caption>
                        <thead>
                            <tr class="border-b border-line bg-surface-alt text-sm font-bold text-ink">
                                <th scope="col" class="p-3">Waktu</th>
                                <th scope="col" class="p-3">Skor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line text-sm">
                            @foreach ($attempts as $attempt)
                                <tr class="hover:bg-neutral-50">
                                    <td class="p-3 text-ink">{{ $attempt->created_at->translatedFormat('d M Y, H:i') }}</td>
                                    <td class="p-3 font-bold text-ink">{{ $attempt->score }} dari {{ $attempt->total }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </article>
</x-layout.app>

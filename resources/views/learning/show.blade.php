<x-layout.app :title="$lesson->title">
    <article x-data="quiz" aria-labelledby="lesson-title" class="mx-auto max-w-4xl space-y-6">
        <p>
            <a href="{{ route('sign-lessons.index') }}" class="font-bold text-brand underline hover:text-brand-hover">
                Kembali ke daftar materi
            </a>
        </p>

        <header class="space-y-3">
            <x-ui.badge variant="brand">Level {{ $lesson->level }}</x-ui.badge>
            <h1 id="lesson-title" class="text-2xl font-bold text-ink">{{ $lesson->title }}</h1>
            <p class="text-ink">{{ $lesson->description }}</p>
        </header>

        @if ($lesson->image_path)
            <figure>
                <img
                    src="{{ asset($lesson->image_path) }}"
                    alt="{{ $lesson->image_alt }}"
                    class="w-full rounded-lg border border-line"
                >
            </figure>
        @endif

        @if ($lesson->video_url)
            <section aria-labelledby="video-heading" class="space-y-3">
                <h2 id="video-heading" class="text-xl font-bold text-ink">Video materi</h2>
                <iframe
                    class="aspect-video w-full rounded-lg border border-line"
                    src="{{ $lesson->video_url }}"
                    title="Video {{ $lesson->title }}"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                ></iframe>
            </section>
        @else
            <x-ui.alert variant="info">Video belum tersedia. Anda tetap dapat mempelajari transkrip teks di bawah.</x-ui.alert>
        @endif

        <section aria-labelledby="transcript-heading" class="space-y-3">
            <h2 id="transcript-heading" class="text-xl font-bold text-ink">Transkrip teks</h2>
            <x-ui.card as="div">
                <div class="prose max-w-none text-ink">
                    {!! nl2br(e($lesson->transcript)) !!}
                </div>
            </x-ui.card>
        </section>

        <section aria-labelledby="quiz-heading" class="space-y-4">
            <h2 id="quiz-heading" class="text-xl font-bold text-ink">Kuis pemahaman</h2>

            @if ($lesson->questions->isEmpty())
                <x-ui.alert variant="warning">Kuis belum tersedia untuk materi ini.</x-ui.alert>
            @else
                <x-form.errors />
                <form method="post" action="{{ route('sign-lessons.quiz.store', $lesson) }}" class="space-y-4">
                    @csrf
                    @foreach ($lesson->questions as $question)
                        <fieldset class="rounded-lg border border-line bg-surface p-4">
                            <legend class="px-2 font-bold text-ink">
                                {{ $loop->iteration }}. {{ $question->question }}
                            </legend>
                            <div class="mt-3 space-y-2">
                                @foreach ($question->options as $optionIndex => $option)
                                    <label class="flex min-h-11 items-center gap-3 rounded-lg px-3 hover:bg-brand-soft">
                                        <input
                                            type="radio"
                                            name="answers[{{ $loop->parent->index }}]"
                                            value="{{ $optionIndex }}"
                                            class="size-5"
                                            @change="select({{ $loop->parent->index }}, {{ $optionIndex }})"
                                            @if (old('answers.'.($loop->parent->index)) !== null && (int) old('answers.'.($loop->parent->index)) === $optionIndex) checked @endif
                                            required
                                        >
                                        <span>{{ $option }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach

                    <x-ui.button type="submit">Kirim jawaban</x-ui.button>
                </form>
            @endif
        </section>

        <section aria-labelledby="attempt-heading" class="space-y-3">
            <h2 id="attempt-heading" class="text-xl font-bold text-ink">Riwayat percobaan</h2>
            @if ($attempts->isEmpty())
                <p class="text-ink-muted">Belum ada percobaan kuis.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <caption class="sr-only">Riwayat 10 percobaan kuis terakhir</caption>
                        <thead>
                            <tr class="border-b border-line">
                                <th scope="col" class="p-3">Waktu</th>
                                <th scope="col" class="p-3">Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($attempts as $attempt)
                                <tr class="border-b border-line">
                                    <td class="p-3">{{ $attempt->created_at->translatedFormat('d M Y, H:i') }}</td>
                                    <td class="p-3 font-bold">{{ $attempt->score }} dari {{ $attempt->total }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </article>
</x-layout.app>

<x-layout.app :title="$training->title">
    <article aria-labelledby="training-title" class="mx-auto max-w-3xl space-y-6">
        <nav aria-label="Kembali">
            <a
                href="{{ route('trainings.index') }}"
                class="inline-flex items-center gap-1.5 font-bold text-brand hover:text-brand-hover focus-visible:rounded"
            >
                <x-heroicon-o-arrow-left class="size-4" aria-hidden="true" />
                <span>Kembali ke daftar pelatihan</span>
            </a>
        </nav>

        <header class="overflow-hidden rounded-xl border border-line bg-surface p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <x-ui.badge variant="brand">{{ $training->category->label() }}</x-ui.badge>
                @if ($isCompleted)
                    <x-ui.badge variant="success">
                        <x-heroicon-s-check-circle class="size-3.5" aria-hidden="true" />
                        <span>Selesai</span>
                    </x-ui.badge>
                @endif
            </div>

            <h1 id="training-title" class="mt-3 text-2xl font-bold text-ink sm:text-3xl">
                {{ $training->title }}
            </h1>

            <p class="mt-2 text-base leading-relaxed text-ink">
                {{ $training->summary }}
            </p>

            @cannot('saveProgress', \App\Models\Training::class)
                <div class="mt-5">
                    <x-ui.alert variant="info" title="Mode baca saja">
                        Akun admin dapat membaca modul pelatihan, tetapi tidak dapat menandai langkah atau menyimpan progres belajar.
                    </x-ui.alert>
                </div>
            @else
                <div class="mt-5 space-y-2 border-t border-line/60 pt-4">
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-bold text-ink">Progres Penyelesaian</span>
                        <span class="text-ink-muted">
                            {{ count($completedSteps) }} dari {{ count($training->steps) }} langkah selesai.
                            @if ($isCompleted)
                                Modul ini sudah Anda selesaikan.
                            @endif
                        </span>
                    </div>

                    <progress
                        class="h-2.5 w-full overflow-hidden rounded-full bg-neutral-200 accent-brand [&::-moz-progress-bar]:bg-brand [&::-webkit-progress-bar]:rounded-full [&::-webkit-progress-bar]:bg-neutral-200 [&::-webkit-progress-value]:rounded-full [&::-webkit-progress-value]:bg-brand"
                        value="{{ count($completedSteps) }}"
                        max="{{ count($training->steps) }}"
                        aria-label="Progres pelatihan {{ $training->title }}"
                    ></progress>
                </div>

                @if ($isCompleted)
                    <div class="mt-4 flex items-center gap-3 rounded-lg border border-success-line bg-success-surface p-4 text-success-ink">
                        <x-heroicon-s-check-badge class="size-7 shrink-0 text-success-icon" aria-hidden="true" />
                        <div>
                            <p class="font-bold">Selamat! Modul ini telah selesai.</p>
                            <p class="text-sm">Anda dapat meninjau kembali setiap langkah kapan saja untuk memperdalam pemahaman.</p>
                        </div>
                    </div>
                @endif
            @endcannot
        </header>

        <section aria-labelledby="steps-list-heading" class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 id="steps-list-heading" class="text-lg font-bold text-ink">
                    Langkah Pembelajaran
                </h2>
                <span class="text-sm text-ink-muted">
                    Total {{ count($training->steps) }} Langkah
                </span>
            </div>

            <ol class="space-y-4">
                @foreach ($training->steps as $step)
                    <li>
                        <x-training.step-card
                            :step="$step"
                            :iteration="$loop->iteration"
                            :is-completed="in_array($loop->iteration, $completedSteps, true)"
                            :training="$training"
                        />
                    </li>
                @endforeach
            </ol>
        </section>

        @if ($training->slug === 'penyusunan-jawaban-wawancara')
            @include('trainings.partials.interview-practice')
        @endif
    </article>
</x-layout.app>

<x-layout.app :title="$training->title">
    <article aria-labelledby="training-title" class="mx-auto max-w-3xl space-y-6">
        <p>
            <a href="{{ route('trainings.index') }}" class="font-bold text-brand underline hover:text-brand-hover">
                Kembali ke daftar pelatihan
            </a>
        </p>

        <div class="flex flex-wrap items-start justify-between gap-3">
            <h1 id="training-title" class="text-2xl font-bold text-ink">{{ $training->title }}</h1>
            <x-ui.badge variant="brand">{{ $training->category->label() }}</x-ui.badge>
        </div>

        <p class="text-ink">{{ $training->summary }}</p>

        <p class="text-ink-muted">
            {{ count($completedSteps) }} dari {{ count($training->steps) }} langkah selesai.
            @if ($isCompleted)
                Modul ini sudah Anda selesaikan.
            @endif
        </p>

        <ol class="space-y-4">
            @foreach ($training->steps as $step)
                <li>
                    <x-ui.card as="section" :aria-labelledby="'step-heading-'.$loop->iteration">
                        <h2 id="step-heading-{{ $loop->iteration }}" class="font-bold text-ink">
                            Langkah {{ $loop->iteration }}: {{ $step['title'] }}
                        </h2>
                        <p id="step-body-{{ $loop->iteration }}" class="mt-2 text-ink">{{ $step['body'] }}</p>

                        <div class="mt-3 flex items-center gap-3">
                            @if (in_array($loop->iteration, $completedSteps, true))
                                <x-ui.badge variant="success">Selesai</x-ui.badge>
                            @else
                                <form method="post" action="{{ route('trainings.steps.store', $training) }}">
                                    @csrf
                                    <input type="hidden" name="step" value="{{ $loop->iteration }}">
                                    <x-ui.button type="submit" variant="secondary">
                                        Tandai langkah selesai
                                    </x-ui.button>
                                </form>
                            @endif
                            <x-a11y.speak-button target="step-body-{{ $loop->iteration }}" />
                        </div>
                    </x-ui.card>
                </li>
            @endforeach
        </ol>

        @if ($training->slug === 'penyusunan-jawaban-wawancara')
            @include('trainings.partials.interview-practice')
        @endif
    </article>
</x-layout.app>

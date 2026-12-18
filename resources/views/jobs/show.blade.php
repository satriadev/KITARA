<x-layout.app :title="$scoredJob->job->title">
    <article aria-labelledby="job-title" class="mx-auto max-w-3xl space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <h1 id="job-title" class="text-2xl font-bold text-ink">{{ $scoredJob->job->title }}</h1>
            <x-job.match-badge :percentage="$scoredJob->match->percentage" />
        </div>

        <p class="text-ink-muted">
            {{ $scoredJob->job->employer->name }} &middot; {{ $scoredJob->job->location }}
            &middot; {{ $scoredJob->job->work_type->label() }}
            @if ($scoredJob->job->salary_note)
                &middot; {{ $scoredJob->job->salary_note }}
            @endif
            @if ($scoredJob->job->deadline_at)
                &middot; Tenggat {{ $scoredJob->job->deadline_at->translatedFormat('d M Y') }}
            @endif
        </p>

        <section aria-labelledby="description-heading">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 id="description-heading" class="font-bold text-ink">Deskripsi</h2>
                <x-a11y.speak-button target="job-description" />
            </div>
            <p id="job-description" class="mt-2 text-ink">{{ $scoredJob->job->description }}</p>
        </section>

        <div class="grid gap-4 sm:grid-cols-2">
            <section aria-labelledby="matched-heading">
                <h2 id="matched-heading" class="font-bold text-ink">Keahlian yang cocok</h2>
                <ul class="mt-2 list-disc pl-5 text-ink">
                    @foreach ($scoredJob->job->skills as $skill)
                        @if (in_array($skill->id, $scoredJob->match->matchedSkillIds, true))
                            <li>{{ $skill->name }}</li>
                        @endif
                    @endforeach
                </ul>
                @if ($scoredJob->match->matchedSkillIds === [])
                    <p class="mt-2 text-ink-muted">Belum ada keahlian yang cocok untuk lowongan ini.</p>
                @endif
            </section>

            <section aria-labelledby="missing-heading">
                <h2 id="missing-heading" class="font-bold text-ink">Masih kurang</h2>
                <ul class="mt-2 list-disc pl-5 text-ink">
                    @foreach ($scoredJob->job->skills as $skill)
                        @if (in_array($skill->id, $scoredJob->match->missingSkillIds, true))
                            <li>
                                {{ $skill->name }}
                                @if ($skill->pivot->type === 'required')
                                    <span class="text-ink-muted">(wajib)</span>
                                @endif
                            </li>
                        @endif
                    @endforeach
                </ul>
                @if ($scoredJob->match->missingSkillIds === [])
                    <p class="mt-2 text-ink-muted">Semua syarat keahlian terpenuhi.</p>
                @endif
            </section>
        </div>

        @if ($trainingSuggestions->isNotEmpty())
            <section aria-labelledby="training-suggestions-heading" class="space-y-3">
                <h2 id="training-suggestions-heading" class="font-bold text-ink">Pelatihan yang disarankan</h2>
                <p class="text-ink-muted">
                    Modul berikut membantu keahlian yang masih kurang pada lowongan ini.
                </p>
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($trainingSuggestions as $training)
                        <x-training.suggestion-card :training="$training" />
                    @endforeach
                </div>
            </section>
        @endif

        @if ($scoredJob->job->accommodations->isNotEmpty())
            <section aria-labelledby="accommodations-heading">
                <h2 id="accommodations-heading" class="font-bold text-ink">Akomodasi yang Disediakan</h2>
                <ul class="mt-2 flex flex-wrap gap-1">
                    @foreach ($scoredJob->job->accommodations as $accommodation)
                        <li><x-ui.badge variant="accent">{{ $accommodation->name }}</x-ui.badge></li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if (auth()->user()?->role->value === 'applicant')
            <form method="post" action="{{ route('jobs.apply', $scoredJob->job) }}" class="space-y-3">
                @csrf
                <x-form.field name="message" label="Pesan lamaran (opsional)" hint="Sampaikan singkat relevansi pengalaman Anda.">
                    <x-ui.textarea name="message" :maxlength="2000" />
                </x-form.field>
                <x-ui.button type="submit" variant="primary">Kirim Lamaran</x-ui.button>
            </form>
        @endif

        <p>
            <a href="{{ route('jobs.index') }}" class="font-bold text-brand underline hover:text-brand-hover">
                Kembali ke daftar lowongan
            </a>
        </p>
    </article>
</x-layout.app>

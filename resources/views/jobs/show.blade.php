<x-layout.app :title="$scoredJob->job->title" :fluid="true">
    <div class="bg-surface py-8">
        <div class="mx-auto w-full max-w-6xl space-y-6 px-4">
            <nav aria-label="Breadcrumb">
                <a
                    href="{{ route('jobs.index') }}"
                    class="inline-flex min-h-11 items-center gap-2 text-sm font-bold text-brand underline hover:text-brand-hover"
                >
                    <x-heroicon-o-arrow-left class="size-4 shrink-0" aria-hidden="true" />
                    <span>Kembali ke Daftar Lowongan</span>
                </a>
                <span class="mx-1.5 text-sm text-ink-muted" aria-hidden="true">/</span>
                <span class="text-sm text-ink-muted">{{ $scoredJob->job->title }}</span>
            </nav>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
                <div class="space-y-6 lg:col-span-8">
                    <x-ui.card as="article" class="rounded-xl p-2 md:p-4">
                        <div class="space-y-6">
                            <x-job.detail-header :job="$scoredJob->job" />

                            <section aria-labelledby="description-heading" class="space-y-2">
                                <h2 id="description-heading" class="text-lg font-bold text-ink">Deskripsi Pekerjaan</h2>
                                <p id="job-description" class="leading-relaxed text-ink">
                                    {{ $scoredJob->job->description }}
                                </p>
                            </section>

                            @if ($scoredJob->match !== null)
                                <section aria-labelledby="matched-heading" class="space-y-2.5">
                                    <h2 id="matched-heading" class="text-lg font-bold text-ink">Keahlian yang cocok</h2>
                                    @if ($scoredJob->match->matchedSkillIds === [])
                                        <p class="text-sm text-ink-muted">Belum ada keahlian yang cocok untuk lowongan ini.</p>
                                    @else
                                        <ul class="flex flex-wrap gap-2">
                                            @foreach ($scoredJob->job->skills as $skill)
                                                @if (in_array($skill->id, $scoredJob->match->matchedSkillIds, true))
                                                    <li>
                                                        <x-ui.badge variant="success">
                                                            <x-heroicon-o-check class="size-3.5 shrink-0" aria-hidden="true" />
                                                            <span>{{ $skill->name }}</span>
                                                        </x-ui.badge>
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    @endif
                                </section>

                                <section aria-labelledby="missing-heading" class="space-y-2.5">
                                    <h2 id="missing-heading" class="text-lg font-bold text-ink">Masih kurang</h2>
                                    @if ($scoredJob->match->missingSkillIds === [])
                                        <p>
                                            <x-ui.badge variant="success">
                                                <x-heroicon-o-check-circle class="size-4 shrink-0" aria-hidden="true" />
                                                <span>Semua syarat keahlian terpenuhi</span>
                                            </x-ui.badge>
                                        </p>
                                    @else
                                        <ul class="flex flex-wrap gap-2">
                                            @foreach ($scoredJob->job->skills as $skill)
                                                @if (in_array($skill->id, $scoredJob->match->missingSkillIds, true))
                                                    <li>
                                                        <x-ui.badge variant="neutral">
                                                            <span>{{ $skill->name }}</span>
                                                            @if ($skill->pivot->type === 'required')
                                                                <span class="font-normal">(wajib)</span>
                                                            @endif
                                                        </x-ui.badge>
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    @endif
                                </section>
                            @else
                                <section aria-labelledby="required-skills-heading" class="space-y-2.5">
                                    <h2 id="required-skills-heading" class="text-lg font-bold text-ink">Keahlian yang dibutuhkan</h2>
                                    @if ($scoredJob->job->skills->isEmpty())
                                        <p class="text-sm text-ink-muted">Lowongan ini tidak mencantumkan keahlian khusus.</p>
                                    @else
                                        <ul class="flex flex-wrap gap-2">
                                            @foreach ($scoredJob->job->skills as $skill)
                                                <li>
                                                    <x-ui.badge variant="neutral">
                                                        <span>{{ $skill->name }}</span>
                                                        <span class="font-normal">
                                                            ({{ $skill->pivot->type === 'required' ? 'wajib' : 'pelengkap' }})
                                                        </span>
                                                    </x-ui.badge>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </section>
                            @endif

                            @if ($scoredJob->job->accommodations->isNotEmpty())
                                <section aria-labelledby="accommodations-heading" class="space-y-2.5">
                                    <h2 id="accommodations-heading" class="text-lg font-bold text-ink">
                                        Akomodasi yang Disediakan (Inklusif)
                                    </h2>
                                    <ul class="flex flex-wrap gap-2">
                                        @foreach ($scoredJob->job->accommodations as $accommodation)
                                            <li><x-ui.badge variant="accent">{{ $accommodation->name }}</x-ui.badge></li>
                                        @endforeach
                                    </ul>
                                </section>
                            @endif

                            @if ($trainingSuggestions->isNotEmpty())
                                <section aria-labelledby="training-suggestions-heading" class="space-y-3 border-t border-line pt-5">
                                    <h2 id="training-suggestions-heading" class="text-lg font-bold text-ink">
                                        Pelatihan yang disarankan
                                    </h2>
                                    <p class="text-sm text-ink-muted">
                                        Modul berikut membantu keahlian yang masih kurang pada lowongan ini.
                                    </p>
                                    <div class="grid gap-4 sm:grid-cols-2">
                                        @foreach ($trainingSuggestions as $training)
                                            <x-training.suggestion-card :training="$training" />
                                        @endforeach
                                    </div>
                                </section>
                            @endif
                        </div>
                    </x-ui.card>
                </div>

                <div class="lg:col-span-4">
                    <x-job.apply-card :scored-job="$scoredJob" :is-applicant="$isApplicant" />
                </div>
            </div>
        </div>
    </div>
</x-layout.app>

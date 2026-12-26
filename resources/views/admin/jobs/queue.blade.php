<x-layout.admin title="Antrian Lowongan">
    <section aria-labelledby="queue-heading" class="space-y-6">
        <header class="flex flex-col gap-1 border-b border-line pb-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="space-y-1">
                <h1 id="queue-heading" class="text-2xl font-semibold tracking-tight text-ink">Antrian lowongan</h1>
                <p class="text-sm text-ink-muted">Periksa detail dan akomodasi sebelum lowongan tampil kepada pelamar.</p>
            </div>
            <p class="text-sm font-medium text-ink-muted tabular-nums">
                {{ $jobs->total() }} menunggu
            </p>
        </header>

        <div class="rounded-xl border border-line bg-surface-alt p-4">
            <x-form.filter-bar :action="route('admin.jobs.pending')" label="Cari lowongan menunggu" class="items-end">
                <div class="min-w-60 flex-1">
                    <x-form.field name="q" label="Cari lowongan">
                        <x-ui.input name="q" type="search" :value="$search" placeholder="Judul atau nama pemberi kerja" />
                    </x-form.field>
                </div>
                @if ($search !== '')
                    <a
                        href="{{ route('admin.jobs.pending') }}"
                        class="inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-medium text-ink-muted transition-colors hover:text-ink"
                    >
                        Hapus filter
                    </a>
                @endif
            </x-form.filter-bar>
        </div>

        <div class="space-y-4">
            @forelse ($jobs as $job)
                <article
                    aria-labelledby="job-title-{{ $job->id }}"
                    class="overflow-hidden rounded-xl border border-line bg-surface"
                >
                    <header class="flex flex-wrap items-start justify-between gap-3 border-b border-line px-5 py-4 sm:px-6">
                        <div class="min-w-0 space-y-1">
                            <h2 id="job-title-{{ $job->id }}" class="text-lg font-semibold text-ink">{{ $job->title }}</h2>
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-ink-muted">
                                <span class="inline-flex items-center gap-1.5">
                                    <x-heroicon-o-building-office-2 class="size-4 shrink-0" aria-hidden="true" />
                                    <span>{{ $job->employer->name }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <x-heroicon-o-map-pin class="size-4 shrink-0" aria-hidden="true" />
                                    <span>{{ $job->location }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <x-heroicon-o-briefcase class="size-4 shrink-0" aria-hidden="true" />
                                    <span>{{ $job->work_type->label() }}</span>
                                </span>
                                @if ($job->deadline_at)
                                    <span class="inline-flex items-center gap-1.5 tabular-nums">
                                        <x-heroicon-o-calendar class="size-4 shrink-0" aria-hidden="true" />
                                        <span>Tenggat {{ $job->deadline_at->translatedFormat('d M Y') }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <x-ui.badge variant="warning">{{ $job->status->label() }}</x-ui.badge>
                    </header>

                    <div class="space-y-5 px-5 py-5 sm:px-6">
                        <p class="max-w-prose text-sm leading-relaxed text-ink">{{ $job->description }}</p>

                        <div @class([
                            'rounded-lg border px-4 py-3',
                            'border-line bg-brand-soft' => $job->accommodations->isNotEmpty(),
                            'border-warning-line bg-warning-surface' => $job->accommodations->isEmpty(),
                        ])>
                            <p @class([
                                'flex items-center gap-1.5 text-xs font-medium',
                                'text-brand' => $job->accommodations->isNotEmpty(),
                                'text-warning-ink' => $job->accommodations->isEmpty(),
                            ])>
                                <x-heroicon-o-shield-check class="size-4 shrink-0" aria-hidden="true" />
                                <span>Akomodasi yang disediakan</span>
                            </p>
                            @if ($job->accommodations->isNotEmpty())
                                <ul class="mt-2 flex flex-wrap gap-2" aria-label="Daftar akomodasi">
                                    @foreach ($job->accommodations as $accommodation)
                                        <li class="rounded-md border border-line bg-surface px-2.5 py-1 text-xs font-medium text-ink">
                                            {{ $accommodation->name }}
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="mt-1 text-sm text-warning-ink">Belum mencantumkan akomodasi.</p>
                            @endif
                        </div>

                        <dl class="grid gap-4 border-t border-line pt-4 sm:grid-cols-2">
                            <div class="space-y-1">
                                <dt class="text-xs font-medium text-ink-muted">Keahlian wajib</dt>
                                <dd class="text-sm text-ink">
                                    {{ $job->skills->where('pivot.type', 'required')->pluck('name')->join(', ') ?: '—' }}
                                </dd>
                            </div>
                            <div class="space-y-1">
                                <dt class="text-xs font-medium text-ink-muted">Keahlian pelengkap</dt>
                                <dd class="text-sm text-ink">
                                    {{ $job->skills->where('pivot.type', 'optional')->pluck('name')->join(', ') ?: '—' }}
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <footer class="border-t border-line bg-surface-alt px-5 py-4 sm:px-6">
                        <x-admin.decision-form
                            :approve-action="route('admin.jobs.approve', $job)"
                            :reject-action="route('admin.jobs.reject', $job)"
                            :decision-id="'decision-'.$job->id"
                            :note-id="'note-'.$job->id"
                            :title="$job->title"
                        />
                    </footer>
                </article>
            @empty
                <x-ui.empty-state title="Tidak ada lowongan menunggu">
                    @if ($search !== '')
                        Tidak ada hasil untuk pencarian "{{ $search }}".
                    @else
                        Lowongan yang menunggu moderasi akan tampil di sini.
                    @endif
                </x-ui.empty-state>
            @endforelse
        </div>

        {{ $jobs->links() }}
    </section>
</x-layout.admin>

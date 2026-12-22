<x-layout.admin title="Antrian Lowongan">
    <section aria-labelledby="queue-heading" class="space-y-6">
        <h1 id="queue-heading" class="text-2xl font-bold text-ink">Antrian Lowongan</h1>

        <x-form.filter-bar :action="route('admin.jobs.pending')" label="Cari lowongan menunggu">
            <x-form.field name="q" label="Kata kunci judul atau pemberi kerja">
                <x-ui.input name="q" type="search" :value="$search" />
            </x-form.field>
        </x-form.filter-bar>

        @forelse ($jobs as $job)
            <x-ui.card>
                <x-slot:header>
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <h2 class="font-bold text-ink">{{ $job->title }}</h2>
                            <p class="mt-1 text-sm text-ink-muted">
                                {{ $job->employer->name }} &middot; {{ $job->location }} &middot; {{ $job->work_type->label() }}
                            </p>
                        </div>
                        <x-ui.badge variant="warning">{{ $job->status->label() }}</x-ui.badge>
                    </div>
                </x-slot:header>

                <div class="space-y-3">
                    <p class="text-ink">{{ $job->description }}</p>

                    <dl class="grid gap-2 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="font-bold text-ink">Keahlian wajib</dt>
                            <dd class="text-ink-muted">
                                {{ $job->skills->where('pivot.type', 'required')->pluck('name')->join(', ') ?: '—' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="font-bold text-ink">Keahlian pelengkap</dt>
                            <dd class="text-ink-muted">
                                {{ $job->skills->where('pivot.type', 'optional')->pluck('name')->join(', ') ?: '—' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="font-bold text-ink">Akomodasi</dt>
                            <dd class="text-ink-muted">{{ $job->accommodations->pluck('name')->join(', ') ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="font-bold text-ink">Tenggat</dt>
                            <dd class="text-ink-muted">{{ $job->deadline_at?->translatedFormat('d M Y') ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>

                <x-slot:footer>
                    <div class="grid gap-4 md:grid-cols-2">
                        <x-admin.note-form
                            :action="route('admin.jobs.approve', $job)"
                            :field-id="'approve-note-'.$job->id"
                            label="Catatan persetujuan (opsional)"
                            button="Setujui"
                            :button-label="'Setujui lowongan: '.$job->title"
                        />
                        <x-admin.note-form
                            :action="route('admin.jobs.reject', $job)"
                            :field-id="'reject-note-'.$job->id"
                            label="Alasan penolakan (wajib)"
                            button="Tolak"
                            :button-label="'Tolak lowongan: '.$job->title"
                            variant="danger"
                            required
                        />
                    </div>
                </x-slot:footer>
            </x-ui.card>
        @empty
            <x-ui.empty-state title="Tidak ada lowongan menunggu">
                Lowongan yang menunggu moderasi akan tampil di sini.
            </x-ui.empty-state>
        @endforelse

        {{ $jobs->links() }}
    </section>
</x-layout.admin>

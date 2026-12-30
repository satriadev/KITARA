@use('App\Enums\ApplicationStatus')

<x-layout.app title="Pelamar — {{ $job->title }}">
    <section aria-labelledby="applicants-heading" class="space-y-6">
        <div>
            <h1 id="applicants-heading" class="text-2xl font-bold text-ink">Pelamar: {{ $job->title }}</h1>
            <p class="mt-1 text-sm text-ink-muted">Urutan berdasarkan persentase kecocokan keahlian.</p>
        </div>

        @forelse ($applications as $scoredApplication)
            <x-ui.card>
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-ink">{{ $scoredApplication->application->user->name }}</h2>
                        <p class="mt-1 text-sm text-ink-muted">{{ $scoredApplication->application->created_at->translatedFormat('d M Y') }}</p>
                    </div>
                    <x-job.match-badge :percentage="$scoredApplication->match->percentage" />
                </div>

                @if (in_array($scoredApplication->application->status, [ApplicationStatus::Interview, ApplicationStatus::Accepted], true))
                    <dl class="mt-3 grid gap-1 text-sm sm:grid-cols-2">
                        <div class="flex flex-wrap gap-x-2">
                            <dt class="font-bold text-ink">Email:</dt>
                            <dd class="break-all text-ink">
                                <a href="mailto:{{ $scoredApplication->application->user->email }}" class="text-brand underline hover:text-brand-hover">
                                    {{ $scoredApplication->application->user->email }}
                                </a>
                            </dd>
                        </div>
                        <div class="flex flex-wrap gap-x-2">
                            <dt class="font-bold text-ink">No. telepon:</dt>
                            <dd class="text-ink">{{ $scoredApplication->application->user->phone ?: 'Belum diisi' }}</dd>
                        </div>
                    </dl>
                @else
                    <p class="mt-3 text-sm text-ink-muted">
                        Kontak pelamar ditampilkan setelah status diubah menjadi Wawancara atau Diterima.
                    </p>
                @endif

                <div class="mt-3">
                    <p class="text-sm font-bold text-ink">Keahlian</p>
                    @if ($scoredApplication->application->user->skills->isNotEmpty())
                        <ul class="mt-1 flex flex-wrap gap-1" aria-label="Keahlian pelamar">
                            @foreach ($scoredApplication->application->user->skills as $skill)
                                <li><x-ui.badge variant="neutral">{{ $skill->name }}</x-ui.badge></li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-1 text-sm text-ink-muted">Belum mengisi keahlian.</p>
                    @endif
                </div>

                @if ($scoredApplication->application->message)
                    <p class="mt-3 text-ink">Pesan: {{ $scoredApplication->application->message }}</p>
                @endif

                <form
                    method="post"
                    action="{{ route('employer.jobs.applications.status', $scoredApplication->application) }}"
                    class="mt-4 flex flex-wrap items-end gap-3"
                >
                    @csrf
                    @method('put')
                    <x-form.field name="status" label="Status lamaran">
                        <x-ui.select
                            name="status"
                            :options="$statusOptions"
                            :selected="$scoredApplication->application->status->value"
                            required
                        />
                    </x-form.field>
                    <x-ui.button type="submit" variant="primary">Simpan Status</x-ui.button>
                </form>
            </x-ui.card>
        @empty
            <x-ui.empty-state title="Belum ada pelamar">
                Belum ada pelamar untuk lowongan ini.
            </x-ui.empty-state>
        @endforelse

        <a href="{{ route('employer.jobs.index') }}" class="font-bold text-brand underline hover:text-brand-hover">
            Kembali ke lowongan saya
        </a>
    </section>
</x-layout.app>

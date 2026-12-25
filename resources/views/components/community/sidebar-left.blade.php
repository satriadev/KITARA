<aside aria-label="Navigasi dan topik komunitas" class="space-y-4 lg:sticky lg:top-24">
    <x-ui.card>
        <div class="space-y-4">
            <div class="flex items-center gap-3">
                <x-community.avatar :name="auth()->user()->name" />
                <div class="min-w-0">
                    <p class="truncate font-bold text-ink">Halo, {{ auth()->user()->name }}!</p>
                    <x-ui.badge variant="brand" class="mt-1">
                        {{ auth()->user()->role->label() }}
                    </x-ui.badge>
                </div>
            </div>

            <nav aria-label="Menu komunitas" class="space-y-1 border-t border-line pt-3">
                <a
                    href="#community-feed"
                    class="flex min-h-11 items-center gap-2.5 rounded-lg bg-brand-soft px-3 py-2 text-sm font-bold text-brand"
                >
                    <x-heroicon-o-chat-bubble-left-right class="size-5 shrink-0" aria-hidden="true" />
                    <span>Semua Diskusi</span>
                </a>
                <a
                    href="#new-post-body"
                    class="flex min-h-11 items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-bold text-ink hover:bg-surface-alt"
                >
                    <x-heroicon-o-pencil-square class="size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                    <span>Buat Postingan</span>
                </a>
                <a
                    href="{{ route('events.index') }}"
                    class="flex min-h-11 items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-bold text-ink hover:bg-surface-alt"
                >
                    <x-heroicon-o-calendar-days class="size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                    <span>Acara Komunitas</span>
                </a>
                @if (in_array(auth()->user()->role->value, ['applicant', 'general'], true))
                    <a
                        href="{{ route('sign-lessons.index') }}"
                        class="flex min-h-11 items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-bold text-ink hover:bg-surface-alt"
                    >
                        <x-heroicon-o-hand-raised class="size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                        <span>Belajar Isyarat (BISINDO)</span>
                    </a>
                @endif
                @if (auth()->user()->role->value === 'applicant')
                    <a
                        href="{{ route('jobs.index') }}"
                        class="flex min-h-11 items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-bold text-ink hover:bg-surface-alt"
                    >
                        <x-heroicon-o-briefcase class="size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                        <span>Info Lowongan</span>
                    </a>
                    <a
                        href="{{ route('trainings.index') }}"
                        class="flex min-h-11 items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-bold text-ink hover:bg-surface-alt"
                    >
                        <x-heroicon-o-academic-cap class="size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                        <span>Pelatihan Keahlian</span>
                    </a>
                @endif
            </nav>

            <div class="border-t border-line pt-3">
                <h2 class="text-sm font-bold text-ink">Topik Populer</h2>
                <ul class="mt-2.5 flex flex-wrap gap-2">
                    <li><x-ui.badge>#TipsInterview</x-ui.badge></li>
                    <li><x-ui.badge>#Aksesibilitas</x-ui.badge></li>
                    <li><x-ui.badge>#BISINDO</x-ui.badge></li>
                    <li><x-ui.badge>#PelatihanKeahlian</x-ui.badge></li>
                    <li><x-ui.badge>#KerjaDariRumah</x-ui.badge></li>
                </ul>
            </div>
        </div>
    </x-ui.card>
</aside>

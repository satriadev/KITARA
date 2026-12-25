<aside aria-label="Navigasi dan topik komunitas" class="space-y-4">
    <x-ui.card class="border-t-4 border-t-brand">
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
                    class="flex min-h-11 items-center gap-2.5 rounded-lg border border-brand bg-brand-soft px-3 py-2 text-sm font-bold text-brand"
                >
                    <x-heroicon-o-chat-bubble-left-right class="size-5 shrink-0" aria-hidden="true" />
                    <span>Semua Diskusi</span>
                </a>
                <a
                    href="#new-post-body"
                    class="group flex min-h-11 items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-bold text-ink hover:bg-brand-soft hover:text-brand"
                >
                    <x-heroicon-o-pencil-square class="size-5 shrink-0 text-ink-muted group-hover:text-brand" aria-hidden="true" />
                    <span>Buat Postingan</span>
                </a>
                <a
                    href="{{ route('events.index') }}"
                    class="group flex min-h-11 items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-bold text-ink hover:bg-brand-soft hover:text-brand"
                >
                    <x-heroicon-o-calendar-days class="size-5 shrink-0 text-ink-muted group-hover:text-brand" aria-hidden="true" />
                    <span>Acara Komunitas</span>
                </a>
                @if (in_array(auth()->user()->role->value, ['applicant', 'general'], true))
                    <a
                        href="{{ route('sign-lessons.index') }}"
                        class="group flex min-h-11 items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-bold text-ink hover:bg-brand-soft hover:text-brand"
                    >
                        <x-heroicon-o-hand-raised class="size-5 shrink-0 text-ink-muted group-hover:text-brand" aria-hidden="true" />
                        <span>Belajar Isyarat (BISINDO)</span>
                    </a>
                @endif
                @if (auth()->user()->role->value === 'applicant')
                    <a
                        href="{{ route('jobs.index') }}"
                        class="group flex min-h-11 items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-bold text-ink hover:bg-brand-soft hover:text-brand"
                    >
                        <x-heroicon-o-briefcase class="size-5 shrink-0 text-ink-muted group-hover:text-brand" aria-hidden="true" />
                        <span>Info Lowongan</span>
                    </a>
                    <a
                        href="{{ route('trainings.index') }}"
                        class="group flex min-h-11 items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-bold text-ink hover:bg-brand-soft hover:text-brand"
                    >
                        <x-heroicon-o-academic-cap class="size-5 shrink-0 text-ink-muted group-hover:text-brand" aria-hidden="true" />
                        <span>Pelatihan Keahlian</span>
                    </a>
                @endif
            </nav>

            <div class="border-t border-line pt-3">
                <h2 class="flex items-center gap-2 text-sm font-bold text-ink">
                    <x-heroicon-o-hashtag class="size-4 shrink-0 text-brand" aria-hidden="true" />
                    <span>Topik Populer</span>
                </h2>
                <ul class="mt-2.5 flex flex-wrap gap-2">
                    <li><x-ui.badge variant="brand">#TipsInterview</x-ui.badge></li>
                    <li><x-ui.badge variant="brand">#Aksesibilitas</x-ui.badge></li>
                    <li><x-ui.badge variant="brand">#BISINDO</x-ui.badge></li>
                    <li><x-ui.badge variant="brand">#PelatihanKeahlian</x-ui.badge></li>
                    <li><x-ui.badge variant="brand">#KerjaDariRumah</x-ui.badge></li>
                </ul>
            </div>
        </div>
    </x-ui.card>
</aside>

<x-layout.app title="Profil Saya" :fluid="true">
    <div class="bg-surface-alt py-8">
        <section
            aria-labelledby="profile-heading"
            @class(['mx-auto w-full space-y-6 px-4', 'max-w-5xl' => $isApplicant, 'max-w-xl' => ! $isApplicant])
        >
            <nav aria-label="Breadcrumb">
                <a
                    href="{{ url('/') }}"
                    class="inline-flex min-h-11 items-center gap-2 text-sm font-bold text-brand underline hover:text-brand-hover"
                >
                    <x-heroicon-o-arrow-left class="size-4 shrink-0" aria-hidden="true" />
                    <span>Beranda</span>
                </a>
                <span class="mx-1.5 text-sm text-ink-muted" aria-hidden="true">/</span>
                <span class="text-sm text-ink-muted">Pengaturan Profil</span>
            </nav>

            <header class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 id="profile-heading" class="text-2xl font-bold text-ink">Profil Saya</h1>
                    <p class="mt-1 text-sm text-ink-muted">
                        {{ $user->email }} &middot; Akun {{ $user->role->label() }}
                    </p>
                </div>

                @if ($isApplicant)
                    <x-ui.badge variant="success">
                        <x-heroicon-o-check-circle class="size-4 shrink-0" aria-hidden="true" />
                        <span>{{ count($selectedSkillIds) }} Keahlian Terpilih</span>
                    </x-ui.badge>
                @endif
            </header>

            <x-ui.card class="rounded-xl">
                <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                    @csrf
                    @method('put')

                    <x-form.errors />

                    <div @class(['grid gap-6 lg:grid-cols-2' => $isApplicant, 'space-y-5' => ! $isApplicant])>
                        <div class="space-y-5">
                            <div>
                                <h2 class="text-lg font-bold text-ink">Identitas dan Kontak</h2>
                                <p class="mt-1 text-sm text-ink-muted">Informasi dasar yang tampil di profil Anda.</p>
                            </div>

                            <div class="flex flex-col gap-5 sm:flex-row sm:items-start">
                                <div class="flex shrink-0 flex-col items-center gap-2">
                                    <span
                                        aria-hidden="true"
                                        class="inline-flex size-16 items-center justify-center rounded-full border border-line bg-brand-soft text-xl font-bold text-brand"
                                    >{{ mb_strtoupper(mb_substr(trim($user->name), 0, 2)) }}</span>
                                    <x-ui.badge variant="brand">{{ $user->role->label() }}</x-ui.badge>
                                </div>

                                <div class="min-w-0 flex-1 space-y-5">
                                    <x-form.field name="name" label="Nama lengkap (wajib)">
                                        <x-ui.input name="name" type="text" autocomplete="name" :value="$user->name" required />
                                    </x-form.field>

                                    <x-form.field name="phone" label="Nomor telepon" hint="Opsional. Hanya digunakan untuk keperluan platform.">
                                        <x-ui.input name="phone" type="tel" autocomplete="tel" :value="$user->phone" />
                                    </x-form.field>

                                    <x-form.field name="bio" label="Bio singkat" hint="Opsional, maksimal 500 karakter.">
                                        <x-ui.textarea name="bio" :value="$user->bio" :maxlength="500" rows="4" />
                                    </x-form.field>
                                </div>
                            </div>
                        </div>

                        @if ($isApplicant)
                            <div class="space-y-4 lg:border-l lg:border-line lg:pl-6">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div>
                                        <h2 class="text-lg font-bold text-ink">Checklist keahlian</h2>
                                        <p class="mt-1 text-sm text-ink-muted">
                                            Pilih keahlian yang Anda miliki untuk mencocokkan lowongan kerja.
                                        </p>
                                    </div>
                                    <x-ui.badge variant="brand">
                                        {{ count($selectedSkillIds) }} dipilih
                                    </x-ui.badge>
                                </div>

                                <div
                                    class="max-h-[24rem] space-y-4 overflow-y-auto pr-2"
                                    tabindex="0"
                                    role="group"
                                    aria-label="Daftar keahlian"
                                >
                                    @forelse ($skillOptionGroups as $category => $options)
                                        <x-ui.checkbox-group
                                            name="skills"
                                            :id-prefix="'skills-'.$loop->index"
                                            :legend="$category"
                                            :options="$options"
                                            :selected="$selectedSkillIds"
                                            :columns="2"
                                        />
                                    @empty
                                        <x-ui.empty-state heading="p" title="Belum ada keahlian tersedia">
                                            Daftar keahlian akan muncul di sini setelah ditambahkan.
                                        </x-ui.empty-state>
                                    @endforelse
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line pt-5">
                        <p class="text-xs text-ink-muted">
                            Pastikan perubahan Anda sudah sesuai sebelum menyimpan.
                        </p>

                        <div class="flex flex-wrap items-center gap-2">
                            <x-ui.button :href="url('/')" variant="secondary">Batal</x-ui.button>
                            <x-ui.button type="submit" variant="primary">Simpan Perubahan</x-ui.button>
                        </div>
                    </div>
                </form>
            </x-ui.card>

            <x-profile.delete-account-card />
        </section>
    </div>
</x-layout.app>

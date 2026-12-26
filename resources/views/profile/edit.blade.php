<x-layout.app title="Profil Saya" :fluid="true">
    <div class="bg-surface py-8">
        <section
            aria-labelledby="profile-heading"
            @class(['mx-auto w-full space-y-6 px-4', 'max-w-5xl' => $isApplicant, 'max-w-xl' => ! $isApplicant])
        >
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-sm">
                <a
                    href="{{ url('/') }}"
                    class="inline-flex min-h-11 items-center gap-2 font-bold text-brand underline-offset-4 hover:text-brand-hover hover:underline"
                >
                    <x-heroicon-o-arrow-left class="size-4 shrink-0" aria-hidden="true" />
                    <span>Beranda</span>
                </a>
                <span class="text-ink-muted" aria-hidden="true">/</span>
                <span class="text-ink-muted">Pengaturan profil</span>
            </nav>

            <header class="flex flex-col gap-4 border-b border-line pb-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4">
                    <span
                        aria-hidden="true"
                        class="inline-flex size-14 shrink-0 items-center justify-center rounded-xl border border-brand/20 bg-brand-soft text-lg font-bold text-brand"
                    >{{ mb_strtoupper(mb_substr(trim($user->name), 0, 2)) }}</span>
                    <div class="min-w-0">
                        <h1 id="profile-heading" class="text-3xl font-bold leading-tight text-ink">Profil Saya</h1>
                        <p class="mt-1 truncate text-sm text-ink-muted">
                            {{ $user->email }} &middot; Akun {{ $user->role->label() }}
                        </p>
                    </div>
                </div>

                @if ($isApplicant)
                    <p class="text-sm text-ink-muted sm:text-right">
                        <span class="font-bold tabular-nums text-ink">{{ count($selectedSkillIds) }}</span>
                        keahlian dipilih
                    </p>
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

                            <x-form.field name="name" label="Nama lengkap (wajib)">
                                <x-ui.input
                                    name="name"
                                    type="text"
                                    autocomplete="name"
                                    :value="$user->name"
                                    placeholder="Nama lengkap"
                                    required
                                />
                            </x-form.field>

                            <x-form.field name="phone" label="Nomor telepon" hint="Opsional. Hanya digunakan untuk keperluan platform.">
                                <x-ui.input
                                    name="phone"
                                    type="tel"
                                    autocomplete="tel"
                                    :value="$user->phone"
                                    placeholder="Contoh: 0812 3456 7890"
                                />
                            </x-form.field>

                            <x-form.field name="bio" label="Bio singkat" hint="Opsional, maksimal 500 karakter.">
                                <x-ui.textarea
                                    name="bio"
                                    :value="$user->bio"
                                    :maxlength="500"
                                    rows="4"
                                    placeholder="Ceritakan singkat pengalaman dan minat kerja Anda"
                                />
                            </x-form.field>
                        </div>

                        @if ($isApplicant)
                            <div class="space-y-4 lg:border-l lg:border-line lg:pl-6">
                                <div>
                                    <h2 class="text-lg font-bold text-ink">Checklist keahlian</h2>
                                    <p class="mt-1 text-sm text-ink-muted">
                                        Pilih keahlian yang Anda miliki untuk mencocokkan lowongan kerja.
                                    </p>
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

                    <div class="flex flex-wrap items-center justify-end gap-2 border-t border-line pt-5">
                        <x-ui.button :href="url('/')" variant="secondary">Batal</x-ui.button>
                        <x-ui.button type="submit" variant="primary">Simpan perubahan</x-ui.button>
                    </div>
                </form>
            </x-ui.card>

            <x-profile.delete-account-card />
        </section>
    </div>
</x-layout.app>

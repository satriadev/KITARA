<x-layout.app title="Profil Saya">
    <section
        aria-labelledby="profile-heading"
        @class(['mx-auto', 'max-w-5xl' => $isApplicant, 'max-w-xl' => ! $isApplicant])
    >
        <x-ui.card>
            <x-slot:header>
                <h1 id="profile-heading" class="text-2xl font-bold text-ink">Profil Saya</h1>
                <p class="mt-1 text-sm text-ink-muted">{{ $user->email }}</p>
            </x-slot:header>

            <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
                @csrf
                @method('put')

                <x-form.errors />

                <div @class(['lg:grid-cols-2' => $isApplicant, 'grid gap-6' => $isApplicant, 'space-y-5' => ! $isApplicant])>
                    <div class="space-y-5">
                        <div>
                            <h2 class="font-bold text-ink">Identitas dan Kontak</h2>
                            <p class="mt-1 text-sm text-ink-muted">Informasi dasar yang tampil di profil Anda.</p>
                        </div>

                        <x-form.field name="name" label="Nama lengkap (wajib)">
                            <x-ui.input name="name" type="text" autocomplete="name" :value="$user->name" required />
                        </x-form.field>

                        <x-form.field name="phone" label="Nomor telepon" hint="Opsional. Hanya digunakan untuk keperluan platform.">
                            <x-ui.input name="phone" type="tel" autocomplete="tel" :value="$user->phone" />
                        </x-form.field>

                        <x-form.field name="bio" label="Bio singkat" hint="Opsional, maksimal 500 karakter.">
                            <x-ui.textarea name="bio" :value="$user->bio" :maxlength="500" />
                        </x-form.field>
                    </div>

                    @if ($isApplicant)
                        <div class="space-y-4 lg:border-l lg:border-line lg:pl-6">
                            <div>
                                <h2 class="font-bold text-ink">Checklist keahlian</h2>
                                <p class="mt-1 text-sm text-ink-muted">
                                    Centang keahlian yang Anda miliki. Anda dapat mengubahnya kapan saja.
                                </p>
                            </div>

                            <div
                                class="max-h-[24rem] space-y-3 overflow-y-auto pr-2"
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

                <x-ui.button type="submit" variant="primary">Simpan Perubahan</x-ui.button>
            </form>
        </x-ui.card>

        <x-ui.card class="mt-6">
            <details class="group">
                <summary class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-3">
                    <h2 class="text-lg font-bold text-ink">Hapus Akun</h2>
                    <x-heroicon-o-chevron-down class="size-5 text-ink-muted transition-transform group-open:rotate-180" aria-hidden="true" />
                </summary>

                <div class="mt-3 space-y-5">
                    <p class="text-sm text-ink-muted">
                        Tindakan ini menghapus profil, lamaran, postingan, dan data terkait secara permanen.
                    </p>

                    <form method="post" action="{{ route('profile.destroy') }}" class="space-y-5">
                        @csrf
                        @method('delete')

                        <x-form.field name="password" label="Kata sandi (wajib)">
                            <x-ui.input name="password" type="password" autocomplete="current-password" required />
                        </x-form.field>

                        <label for="account-delete-confirmation" class="flex min-h-11 cursor-pointer items-start gap-2 text-ink">
                            <input
                                id="account-delete-confirmation"
                                name="confirmation"
                                type="checkbox"
                                value="1"
                                class="mt-1 size-5 shrink-0 accent-brand"
                                required
                            />
                            <span>Saya memahami bahwa penghapusan akun tidak dapat dibatalkan.</span>
                        </label>

                        <x-ui.button type="submit" variant="danger">Hapus Akun Saya</x-ui.button>
                    </form>
                </div>
            </details>
        </x-ui.card>
    </section>
</x-layout.app>

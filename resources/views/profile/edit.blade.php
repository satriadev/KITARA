<x-layout.app title="Profil Saya">
    <section aria-labelledby="profile-heading" class="mx-auto max-w-xl">
        <x-ui.card>
            <x-slot:header>
                <h1 id="profile-heading" class="text-2xl font-bold text-ink">Profil Saya</h1>
                <p class="mt-1 text-sm text-ink-muted">{{ $user->email }}</p>
            </x-slot:header>

            <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
                @csrf
                @method('put')

                <x-form.errors />

                <x-form.field name="name" label="Nama lengkap (wajib)">
                    <x-ui.input name="name" type="text" autocomplete="name" :value="$user->name" required />
                </x-form.field>

                <x-form.field name="phone" label="Nomor telepon" hint="Opsional. Hanya digunakan untuk keperluan platform.">
                    <x-ui.input name="phone" type="tel" autocomplete="tel" :value="$user->phone" />
                </x-form.field>

                <x-form.field name="bio" label="Bio singkat" hint="Opsional, maksimal 500 karakter.">
                    <x-ui.textarea name="bio" :value="$user->bio" :maxlength="500" />
                </x-form.field>

                @if ($user->role->value === 'applicant')
                    <div class="space-y-4">
                        <h2 class="font-bold text-ink">Checklist keahlian</h2>
                        <p class="text-sm text-ink-muted">
                            Centang keahlian yang Anda miliki. Anda dapat mengubahnya kapan saja.
                        </p>

                        @forelse ($skillOptionGroups as $category => $options)
                            <x-ui.checkbox-group
                                name="skills"
                                :id-prefix="'skills-'.$loop->index"
                                :legend="$category"
                                :options="$options"
                                :selected="$selectedSkillIds"
                            />
                        @empty
                            <x-ui.empty-state heading="p" title="Belum ada keahlian tersedia">
                                Daftar keahlian akan muncul di sini setelah ditambahkan.
                            </x-ui.empty-state>
                        @endforelse
                    </div>
                @endif

                <x-ui.button type="submit" variant="primary">Simpan Perubahan</x-ui.button>
            </form>
        </x-ui.card>
    </section>
</x-layout.app>

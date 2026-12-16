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
                    <x-ui.input name="name" type="text" autocomplete="name" required />
                </x-form.field>

                <x-form.field name="phone" label="Nomor telepon" hint="Opsional. Hanya digunakan untuk keperluan platform.">
                    <x-ui.input name="phone" type="tel" autocomplete="tel" />
                </x-form.field>

                <x-form.field name="bio" label="Bio singkat" hint="Opsional, maksimal 500 karakter.">
                    <x-ui.textarea name="bio" :maxlength="500" />
                </x-form.field>

                @if ($user->role->value === 'applicant')
                    <div class="space-y-4">
                        <h2 class="font-bold text-ink">Checklist keahlian</h2>

                        @foreach ($skillGroups as $category => $skills)
                            <fieldset>
                                <legend class="font-bold text-ink">{{ $category }}</legend>
                                <div class="mt-1">
                                    @foreach ($skills as $skill)
                                        <label for="skill-{{ $skill->id }}" class="flex min-h-11 cursor-pointer items-center gap-2 text-ink">
                                            <input
                                                id="skill-{{ $skill->id }}"
                                                type="checkbox"
                                                name="skills[]"
                                                value="{{ $skill->id }}"
                                                class="size-5 shrink-0 accent-brand"
                                                @checked(in_array($skill->id, $selectedSkillIds, true))
                                            />
                                            <span>{{ $skill->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endforeach

                        @if ($errors->has('skills') || $errors->has('skills.*'))
                            <p class="flex items-center gap-1 text-sm font-bold text-danger-ink">
                                <x-heroicon-o-exclamation-circle class="size-5 shrink-0 text-danger-icon" aria-hidden="true" />
                                <span>{{ $errors->first('skills') ?: $errors->first('skills.*') }}</span>
                            </p>
                        @endif
                    </div>
                @endif

                <x-ui.button type="submit" variant="primary">Simpan Perubahan</x-ui.button>
            </form>
        </x-ui.card>
    </section>
</x-layout.app>

<x-layout.app title="Daftar Akun" fluid>
    <section aria-labelledby="register-heading" class="grid bg-surface lg:min-h-[calc(100vh_-_4rem)] lg:grid-cols-2">
        <div class="flex items-center justify-center px-4 py-10 sm:px-6 lg:order-2 lg:py-16">
            <div class="w-full max-w-xl">
                <x-ui.card>
                    <x-slot:header>
                        <h1 id="register-heading" class="text-2xl font-bold text-ink">Daftar Akun <span class="text-brand">KITARA</span></h1>
                        <p class="mt-1 text-sm text-ink-muted">
                            Buat akun sesuai peran Anda. Setelah mendaftar, kami akan mengirim kode OTP ke email Anda.
                        </p>
                    </x-slot:header>

                    <form
                        method="post"
                        action="{{ route('register.store') }}"
                        x-data="registrationForm(@js(old('role', '')))"
                        class="space-y-5"
                    >
                        @csrf

                        <x-form.errors />

                        <x-form.field name="name" label="Nama lengkap (wajib)">
                            <x-ui.input name="name" type="text" autocomplete="name" placeholder="Nama lengkap" required />
                        </x-form.field>

                        <x-form.field name="email" label="Alamat email (wajib)" hint="Kode verifikasi OTP akan dikirim ke email ini.">
                            <x-ui.input name="email" type="email" autocomplete="email" placeholder="nama@contoh.id" required />
                        </x-form.field>

                        <x-form.field name="role" label="Peran akun (wajib)">
                            <x-ui.select
                                name="role"
                                placeholder="— Pilih peran —"
                                x-model="role"
                                required
                                :options="[
                                    'applicant' => 'Pelamar kerja (penyandang disabilitas)',
                                    'general' => 'Masyarakat umum / relawan',
                                    'employer' => 'Pemberi kerja',
                                ]"
                            />
                        </x-form.field>

                        <div x-show="isApplicant()" x-cloak>
                            <x-form.field
                                name="disability_type"
                                label="Jenis disabilitas (wajib untuk pelamar)"
                                hint="Digunakan untuk menyesuaikan dukungan akomodasi."
                            >
                                <x-ui.select
                                    name="disability_type"
                                    placeholder="— Pilih jenis disabilitas —"
                                    x-bind:disabled="!isApplicant()"
                                    x-bind:required="isApplicant()"
                                    :options="[
                                        'physical' => 'Disabilitas fisik',
                                        'deaf' => 'Tunarungu',
                                        'speech_impaired' => 'Tunawicara',
                                    ]"
                                />
                            </x-form.field>
                        </div>

                        <x-form.field name="password" label="Kata sandi (wajib)" hint="Minimal 8 karakter.">
                            <x-ui.input name="password" type="password" autocomplete="new-password" placeholder="Minimal 8 karakter" required />
                        </x-form.field>

                        <x-form.field name="password_confirmation" label="Konfirmasi kata sandi (wajib)">
                            <x-ui.input name="password_confirmation" type="password" autocomplete="new-password" placeholder="Ulangi kata sandi" required />
                        </x-form.field>

                        <label for="accepted" class="flex min-h-11 cursor-pointer items-start gap-2 text-ink">
                            <input id="accepted" type="checkbox" name="accepted" value="1" class="mt-1 size-5 shrink-0 accent-brand" required @checked(old('accepted') === '1')>
                            <span>
                                Saya menyetujui
                                <a href="{{ route('terms') }}" class="font-bold text-brand underline" target="_blank" rel="noopener">Syarat & Ketentuan</a>
                                dan
                                <a href="{{ route('privacy') }}" class="font-bold text-brand underline" target="_blank" rel="noopener">Kebijakan Privasi</a>
                                KITARA.
                            </span>
                        </label>

                        <div class="flex flex-col items-center gap-3 pt-2">
                            <x-ui.button type="submit" variant="primary" class="w-full">
                                <x-heroicon-o-user-plus class="size-5" aria-hidden="true" />
                                Daftar
                            </x-ui.button>
                            <a href="{{ route('login') }}" class="font-bold text-brand underline hover:text-brand-hover">
                                Sudah punya akun? Masuk
                            </a>
                        </div>
                    </form>
                </x-ui.card>
            </div>
        </div>

        <x-auth.panel
            heading="Mulai perjalanan menuju dunia yang setara"
            illustration="images/view/register.webp"
            illustration-alt="Ilustrasi untuk halaman pendaftaran akun KITARA"
        />
    </section>
</x-layout.app>

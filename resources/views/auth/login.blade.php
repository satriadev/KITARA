<x-layout.app title="Masuk" fluid>
    <section aria-labelledby="login-heading" class="grid bg-surface lg:min-h-[calc(100vh_-_4rem)] lg:grid-cols-2">
        <div class="flex items-center justify-center px-4 py-10 sm:px-6 lg:order-2 lg:py-16">
            <div class="w-full max-w-xl">
                <x-ui.card>
                    <x-slot:header>
                        <h1 id="login-heading" class="text-2xl font-bold text-ink">Masuk ke <span class="text-brand">KITARA</span></h1>
                        <p class="mt-1 text-sm text-ink-muted">
                            Gunakan email dan kata sandi yang sudah terdaftar.
                        </p>
                    </x-slot:header>

                    <form method="post" action="{{ route('login.store') }}" class="space-y-5">
                        @csrf

                        <x-form.errors />

                        <x-form.field name="email" label="Alamat email (wajib)">
                            <x-ui.input name="email" type="email" autocomplete="email" placeholder="nama@contoh.id" required />
                        </x-form.field>

                        <x-form.field name="password" label="Kata sandi (wajib)">
                            <x-ui.input name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required />
                        </x-form.field>

                        <div class="flex flex-col items-center gap-3 pt-2">
                            <x-ui.button type="submit" variant="primary" class="w-full">
                                <x-heroicon-o-arrow-right-on-rectangle class="size-5" aria-hidden="true" />
                                Masuk
                            </x-ui.button>
                            <a href="{{ route('register') }}" class="font-bold text-brand underline hover:text-brand-hover">
                                Belum punya akun? Daftar
                            </a>
                        </div>
                    </form>
                </x-ui.card>
            </div>
        </div>

        <x-auth.panel
            illustration="images/view/login.webp"
            illustration-alt="Ilustrasi untuk halaman masuk KITARA"
        />
    </section>
</x-layout.app>

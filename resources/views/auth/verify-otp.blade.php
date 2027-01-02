<x-layout.app title="Verifikasi OTP">
    <section aria-labelledby="otp-heading" class="mx-auto max-w-md space-y-5">
        <x-ui.card>
            <x-slot:header>
                <h1 id="otp-heading" class="text-2xl font-semibold text-ink">Verifikasi kode OTP</h1>
                <p class="mt-2 text-sm text-ink-muted">
                    Masukkan kode 6 digit yang dikirim ke <span class="font-medium text-ink">{{ auth()->user()?->email }}</span>.
                    Kode berlaku selama 5 menit.
                </p>
            </x-slot:header>

            <form method="post" action="{{ route('otp.verify') }}" class="space-y-5">
                @csrf

                <x-form.errors />

                @if (app()->environment('local'))
                    <x-ui.alert variant="info" title="Versi demo">
                        Kode verifikasi dapat dilihat di <code class="font-mono">storage/logs/laravel.log</code>
                    </x-ui.alert>
                @endif

                <x-form.field name="code" label="Kode OTP 6 digit (wajib)" hint="Masukkan tepat enam angka">
                    <x-ui.input
                        name="code"
                        type="text"
                        inputmode="numeric"
                        maxlength="6"
                        pattern="[0-9]{6}"
                        autocomplete="one-time-code"
                        class="text-lg tabular-nums"
                        required
                    />
                </x-form.field>

                <x-ui.button type="submit" variant="primary" class="w-full">Verifikasi</x-ui.button>
            </form>

            <x-slot:footer>
                <form method="post" action="{{ route('otp.resend') }}" class="flex flex-wrap items-center justify-between gap-3">
                    @csrf
                    <span class="text-sm text-ink-muted">Belum menerima kode?</span>
                    <x-ui.button id="resend" type="submit" variant="secondary">Kirim ulang OTP</x-ui.button>
                </form>
            </x-slot:footer>
        </x-ui.card>
    </section>
</x-layout.app>

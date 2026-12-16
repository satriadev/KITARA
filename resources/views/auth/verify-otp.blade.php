<x-layout.app title="Verifikasi OTP">
    <section aria-labelledby="otp-heading" class="mx-auto max-w-md space-y-5">
        <x-ui.card>
            <x-slot:header>
                <h1 id="otp-heading" class="text-2xl font-bold text-ink">Verifikasi Kode OTP</h1>
                <p class="mt-1 text-sm text-ink-muted">
                    Masukkan kode 6 digit yang kami kirim ke <span class="font-bold text-ink">{{ auth()->user()?->email }}</span>.
                    Kode berlaku selama 5 menit.
                </p>
            </x-slot:header>

            <form method="post" action="{{ route('otp.verify') }}" class="space-y-5">
                @csrf

                <x-form.errors />

                <x-form.field name="code" label="Kode OTP 6 digit (wajib)" hint="Contoh: 123456">
                    <x-ui.input
                        name="code"
                        type="text"
                        inputmode="numeric"
                        maxlength="6"
                        autocomplete="one-time-code"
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

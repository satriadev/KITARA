<x-ui.card class="rounded-xl">
    <details class="group">
        <summary class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-3">
            <h2 class="flex items-center gap-2 text-lg font-bold text-ink">
                <x-heroicon-o-exclamation-triangle class="size-5 shrink-0 text-danger-icon" aria-hidden="true" />
                <span>Hapus akun</span>
            </h2>
            <x-heroicon-o-chevron-down class="size-5 text-ink-muted transition-transform group-open:rotate-180" aria-hidden="true" />
        </summary>

        <div class="mt-4 space-y-5 border-t border-line pt-4">
            <p class="text-sm text-ink-muted">
                Tindakan ini menghapus profil, lamaran, postingan, dan data terkait secara permanen.
            </p>

            <form method="post" action="{{ route('profile.destroy') }}" class="space-y-5">
                @csrf
                @method('delete')

                <x-form.field name="password" label="Kata sandi (wajib)">
                    <x-ui.input
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi saat ini"
                        required
                    />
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

                <x-ui.button type="submit" variant="danger">Hapus akun saya</x-ui.button>
            </form>
        </div>
    </details>
</x-ui.card>

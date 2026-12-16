<section aria-labelledby="sg-form">
    <h2 id="sg-form" class="text-2xl font-bold">Formulir</h2>
    <p class="mt-1 max-w-prose text-ink-muted">
        Contoh keadaan galat untuk email dan keahlian ditampilkan agar ikatan label, petunjuk, dan galat bisa diperiksa.
    </p>

    <form method="post" class="mt-4 max-w-xl space-y-5">
        @csrf

        <x-form.errors />

        <x-form.field name="email" label="Email (wajib)" hint="Kami hanya memakai email ini untuk akun Anda.">
            <x-ui.input name="email" type="email" autocomplete="email" placeholder="nama@contoh.id" required />
        </x-form.field>

        <x-form.field name="bio" label="Tentang saya" hint="Ceritakan pengalaman Anda secara singkat.">
            <x-ui.textarea name="bio" rows="3" maxlength="160" />
        </x-form.field>

        <x-form.field name="city" label="Kota (wajib)">
            <x-ui.select
                name="city"
                placeholder="— Pilih kota —"
                :options="['Jakarta' => 'Jakarta', 'Bandung' => 'Bandung', 'Surabaya' => 'Surabaya']"
            />
        </x-form.field>

        <x-ui.checkbox-group
            name="skills"
            legend="Keahlian"
            hint="Pilih keahlian yang Anda miliki."
            required
            :options="['excel' => 'Microsoft Excel', 'canva' => 'Canva', 'kasir' => 'Kasir']"
        />

        <x-form.field name="password" label="Kata sandi (wajib)">
            <x-ui.input name="password" type="password" autocomplete="new-password" required />
        </x-form.field>

        <x-ui.button type="submit" variant="primary">Simpan contoh</x-ui.button>
    </form>
</section>

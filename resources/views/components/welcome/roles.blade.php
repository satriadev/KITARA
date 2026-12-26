<section aria-labelledby="roles-heading" class="border-t border-line">
    <div class="mx-auto w-full max-w-6xl px-4 py-16 md:py-24">
        <x-welcome.section-header
            id="roles-heading"
            intro="Daftar sesuai peran untuk membuka fitur pencarian kerja, pemasangan lowongan, atau kegiatan relawan."
        >
            Pilih peran akun Anda
        </x-welcome.section-header>

        <div class="mt-10 grid gap-8 md:mt-12 lg:grid-cols-3 lg:gap-0">
            <x-welcome.role-column
                first
                eyebrow="Untuk pencari kerja"
                title="Pelamar disabilitas"
                :items="[
                    'Checklist keahlian dan persentase kecocokan',
                    'Latihan wawancara kerja dengan tombol Bacakan',
                    'Materi dan kuis bahasa isyarat Bisindo',
                ]"
                :href="route('register')"
                variant="primary"
                action="Daftar sebagai pelamar"
            >
                Untuk penyandang disabilitas fisik, rungu, atau wicara yang mencari pekerjaan sesuai keahlian.
            </x-welcome.role-column>

            <x-welcome.role-column
                eyebrow="Untuk pemberi kerja"
                title="Perusahaan dan instansi"
                :items="[
                    'Formulir keahlian wajib dan pelengkap',
                    'Pencatatan akomodasi kerja yang tersedia',
                    'Daftar pelamar terurut persentase kecocokan',
                ]"
                :href="route('register')"
                action="Daftar sebagai pemberi kerja"
            >
                Untuk perusahaan atau organisasi yang membuka lowongan kerja ramah disabilitas.
            </x-welcome.role-column>

            <x-welcome.role-column
                eyebrow="Untuk masyarakat umum"
                title="Relawan dan pemerhati"
                :items="[
                    'Pembuatan dan pendaftaran acara inklusif',
                    'Forum berbagi cerita di komunitas',
                    'Materi dan kuis bahasa isyarat Bisindo',
                ]"
                :href="route('register')"
                action="Daftar sebagai relawan"
            >
                Untuk relawan yang ingin menyelenggarakan kegiatan inklusif dan belajar bahasa isyarat.
            </x-welcome.role-column>
        </div>
    </div>
</section>

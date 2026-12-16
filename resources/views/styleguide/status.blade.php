<section aria-labelledby="sg-status">
    <h2 id="sg-status" class="text-2xl font-bold">Alert dan lencana</h2>

    <div class="mt-4 max-w-3xl space-y-3">
        <x-ui.alert variant="success" title="Lamaran terkirim">
            Lamaran Anda sudah tersimpan dan menunggu tanggapan pemberi kerja.
        </x-ui.alert>
        <x-ui.alert variant="info" title="Informasi">
            KITARA tidak memproses dana dalam bentuk apa pun.
        </x-ui.alert>
        <x-ui.alert variant="warning" title="Perhatian">
            Periksa kembali isian sebelum mengirim.
        </x-ui.alert>
        <x-ui.alert variant="danger" title="Gagal menyimpan">
            Terjadi kesalahan. Silakan coba lagi beberapa saat.
        </x-ui.alert>
    </div>

    <div class="mt-4 flex flex-wrap gap-2">
        <x-ui.badge variant="neutral">Netral</x-ui.badge>
        <x-ui.badge variant="brand">Brand</x-ui.badge>
        <x-ui.badge variant="accent">Aksen</x-ui.badge>
        <x-ui.badge variant="success">Disetujui</x-ui.badge>
        <x-ui.badge variant="warning">Menunggu</x-ui.badge>
        <x-ui.badge variant="danger">Ditolak</x-ui.badge>
    </div>
</section>

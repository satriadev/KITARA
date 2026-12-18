<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\TrainingCategory;
use App\Models\Skill;
use App\Models\Training;
use Illuminate\Database\Seeder;

class TrainingSeeder extends Seeder
{
    /**
     * Module content mirrors docs/TRAINING-CONTENT.md (task C-01).
     *
     * @var list<array{slug: string, title: string, summary: string, category: TrainingCategory, skills: list<string>, steps: list<array{0: string, 1: string}>}>
     */
    private const MODULES = [
        [
            'slug' => 'persiapan-menghadapi-wawancara-kerja',
            'title' => 'Persiapan Menghadapi Wawancara Kerja',
            'summary' => 'Langkah praktis sebelum, saat, dan sesudah wawancara kerja.',
            'category' => TrainingCategory::Interview,
            'skills' => ['Komunikasi Verbal', 'Presentasi'],
            'steps' => [
                ['Pelajari lowongan dan perusahaan', 'Baca ulang syarat lowongan. Cari tahu bidang perusahaan dan tugas yang akan Anda kerjakan. Siapkan dua atau tiga alasan mengapa Anda cocok.'],
                ['Latihan memperkenalkan diri', 'Siapkan perkenalan singkat berisi nama, pengalaman, dan keahlian utama. Ucapkan dengan jelas. Berlatih boleh di depan cermin, keluarga, atau rekaman suara.'],
                ['Siapkan berkas dan penampilan', 'Bawa berkas yang diminta, misalnya KTP, ijazah, dan CV. Pilih pakaian yang rapi dan bersih. Datang lebih awal, sekitar 15 menit sebelum jadwal.'],
                ['Komunikasi kebutuhan akomodasi', 'Jika perlu bantuan akses, sampaikan dengan sopan sebelum hari wawancara, misalnya permintaan juru bahasa isyarat, ruang yang mudah diakses, atau bahan tertulis. Ini adalah hak Anda, bukan beban.'],
                ['Tutup dan tindak lanjuti', 'Di akhir, ucapkan terima kasih dan tanyakan langkah berikutnya. Setelah wawancara, catat pertanyaan yang muncul dan jawaban yang perlu diperbaiki untuk latihan berikutnya.'],
            ],
        ],
        [
            'slug' => 'penyusunan-jawaban-wawancara',
            'title' => 'Penyusunan Jawaban Wawancara',
            'summary' => 'Cara menjawab pertanyaan umum dengan struktur STAR yang jelas.',
            'category' => TrainingCategory::AnswerBuilding,
            'skills' => ['Komunikasi Verbal', 'Komunikasi Tulis'],
            'steps' => [
                ['Kenali pertanyaan umum', 'Pewawancara sering bertanya tentang perkenalan diri, kelebihan dan kekurangan, pengalaman sulit, dan alasan melamar. Siapkan jawaban singkat untuk tiap tema.'],
                ['Gunakan struktur STAR', 'Ceritakan Situasi (keadaan saat itu), Tugas (tanggung jawab Anda), Aksi (yang Anda lakukan), dan Hasil (dampaknya). Struktur ini membuat cerita mudah diikuti.'],
                ['Tulis jawaban berisi contoh nyata', 'Tulis jawaban secara tertulis terlebih dahulu. Pakai contoh dari pengalaman kerja, pelatihan, organisasi, atau kegiatan sehari-hari. Hindari kalimat terlalu umum.'],
                ['Latihan dengan suara dan teks', 'Bacakan jawaban Anda dengan lantang, atau gunakan tombol Bacakan di KITARA. Perhatikan durasi: jawaban yang baik biasanya 1 sampai 2 menit.'],
                ['Perbaiki jawaban yang lemah', 'Tandai bagian yang berputar-putar atau tidak menjawab pertanyaan. Tulis ulang dengan satu pesan utama di awal, lalu contoh STAR sebagai bukti.'],
            ],
        ],
        [
            'slug' => 'menulis-email-lamaran-dan-komunikasi-kerja',
            'title' => 'Menulis Email Lamaran dan Komunikasi Kerja',
            'summary' => 'Cara menulis email yang sopan, jelas, dan mudah dibaca.',
            'category' => TrainingCategory::AnswerBuilding,
            'skills' => ['Penulisan Email', 'Komunikasi Tulis'],
            'steps' => [
                ['Tentukan tujuan dan subjek', 'Tulis tujuan email dalam satu kalimat. Subjek harus menyebutkan isi, misalnya "Lamaran Kerja Staf Administrasi — Nama Anda".'],
                ['Buka dengan salam yang tepat', 'Gunakan salam sesuai konteks, contohnya "Yth. Bapak/Ibu Tim Rekrutmen". Sebutkan nama dan posisi yang dilamar pada kalimat pertama.'],
                ['Isi singkat dan terstruktur', 'Sampaikan maksud dalam paragraf pendek: siapa Anda, keahlian yang relevan dengan lowongan, dan contoh bukti singkat. Satu paragraf satu gagasan.'],
                ['Tutup dengan ajakan jelas', 'Akhiri dengan ucapan terima kasih dan kesiapan mengikuti proses berikutnya. Tulis nama lengkap dan nomor telepon yang aktif.'],
                ['Periksa sebelum mengirim', 'Baca ulang nama penerima, ejaan, dan lampiran. Pastikan lampiran benar dibuka dan namanya jelas, misalnya `CV-NamaAnda.pdf`. Minta bantuan membaca ulang bila ragu.'],
            ],
        ],
        [
            'slug' => 'excel-dasar-untuk-pekerjaan-administrasi',
            'title' => 'Excel Dasar untuk Pekerjaan Administrasi',
            'summary' => 'Membuat tabel, rumus dasar, dan ringkasan data di Excel.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Microsoft Excel', 'Entri Data'],
            'steps' => [
                ['Kenali bagian lembar kerja', 'Pelajari baris, kolom, dan sel. Ketik judul data di baris pertama. Simpan pelajaran pertama: data yang rapi selalu punya judul kolom yang jelas.'],
                ['Masukkan dan rapikan data', 'Ketik data satu baris per catatan. Gunakan format tanggal dan angka yang konsisten. Hindari menggabungkan sel pada area data.'],
                ['Gunakan rumus dasar', 'Latihan `SUM`, `AVERAGE`, `COUNT`, dan `IF` pada contoh data sederhana, misalnya total penjualan atau jumlah peserta. Klik sel sumber agar rumus tidak salah ketik.'],
                ['Buat ringkasan dengan tabel pivot', 'Kelompokkan data menurut kategori, misalnya total per kota. Periksa apakah total akhir sama dengan jumlah manual pada data kecil.'],
                ['Simpan dan bagikan dengan benar', 'Simpan dengan nama jelas dan tanggal. Sebelum mengirim, periksa rumus yang menampilkan `#VALUE!` atau kosong. Kirim salinan, simpan berkas asli sebagai cadangan.'],
            ],
        ],
        [
            'slug' => 'microsoft-word-dan-dokumen-rapi',
            'title' => 'Microsoft Word dan Membuat Dokumen Rapi',
            'summary' => 'Membuat surat dan laporan sederhana yang mudah dibaca.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Microsoft Word'],
            'steps' => [
                ['Atur halaman dan margin', 'Pilih ukuran kertas yang diminta. Atur margin tidak terlalu sempit agar teks nyaman dibaca dan dicetak.'],
                ['Gunakan gaya judul dan isi', 'Pakai Heading 1 untuk judul utama, Heading 2 untuk subjudul, dan Normal untuk isi. Gaya yang konsisten membuat dokumen mudah dinavigasi pembaca layar.'],
                ['Tulis paragraf yang jelas', 'Satu paragraf satu gagasan. Gunakan daftar bernomor untuk langkah dan daftar poin untuk hal yang tidak berurutan.'],
                ['Periksa tabel dan gambar', 'Beri judul pada tabel. Pastikan gambar punya keterangan bila informasinya penting. Jangan menaruh teks penting hanya di dalam gambar.'],
                ['Baca ulang dan simpan sebagai PDF', 'Jalankan pemeriksaan ejaan, lalu baca dokumen dari awal sampai akhir. Simpan sebagai PDF untuk dikirim agar tampilannya tidak berubah di perangkat penerima.'],
            ],
        ],
        [
            'slug' => 'pengarsipan-dan-penjadwalan-rapat-yang-rapi',
            'title' => 'Pengarsipan dan Penjadwalan Rapat yang Rapi',
            'summary' => 'Menyimpan berkas agar mudah ditemukan dan menyiapkan rapat.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Pengarsipan', 'Penjadwalan Rapat'],
            'steps' => [
                ['Tentukan struktur folder', 'Buat kategori besar, lalu subfolder per tahun atau proyek. Struktur tetap lebih baik daripada nama berkas yang kreatif.'],
                ['Beri nama berkas yang konsisten', 'Gunakan pola `YYYY-MM-DD_Jenis_Nama`, misalnya `2026-12-01_Notulen-Rapat-Tim.pdf`. Hindari spasi dan karakter khusus.'],
                ['Catat berkas penting di daftar arsip', 'Buat daftar berisi nama berkas, tanggal, dan pemiliknya. Daftar ini membantu saat berkas dicari orang lain.'],
                ['Siapkan agenda sebelum rapat', 'Tulis tujuan rapat, daftar hal yang dibahas, penanggung jawab, dan waktu mulai serta selesai. Bagikan agenda sebelum rapat dimulai.'],
                ['Tulis notulen dan tindak lanjut', 'Catat keputusan dan tugas tiap orang beserta batas waktunya. Kirim ringkasan sesudah rapat dan simpan bersama agenda pada folder yang sama.'],
            ],
        ],
        [
            'slug' => 'dasar-desain-grafis-dengan-canva',
            'title' => 'Dasar Desain Grafis dengan Canva',
            'summary' => 'Membuat poster acara sederhana yang jelas dan mudah dibaca.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Canva', 'Desain Grafis Dasar'],
            'steps' => [
                ['Tentukan pesan utama', 'Tulis satu pesan yang paling penting, misalnya nama acara dan tanggalnya. Semua elemen lain mendukung pesan itu.'],
                ['Pilih templat yang sederhana', 'Mulai dari templat poster yang tidak ramai. Hapus elemen yang tidak perlu sebelum mulai mengganti teks.'],
                ['Atur hierarki teks', 'Judul paling besar, lalu tanggal dan tempat, lalu keterangan kecil. Batasi jenis huruf menjadi satu atau dua. Pastikan kontras teks terhadap latar cukup kuat.'],
                ['Gunakan gambar dengan bijak', 'Pilih gambar yang relevan dan legal digunakan. Jangan menaruh teks penting di atas bagian gambar yang ramai.'],
                ['Unduh dan periksa hasil', 'Unduh sebagai PNG untuk dibagikan atau PDF untuk dicetak. Lihat hasilnya dalam ukuran kecil di ponsel; bila judul tidak terbaca, perbesar atau sederhanakan.'],
            ],
        ],
        [
            'slug' => 'layanan-pelanggan-yang-ramah-dan-jelas',
            'title' => 'Layanan Pelanggan yang Ramah dan Jelas',
            'summary' => 'Dasar melayani pelanggan melalui chat, telepon, dan tatap muka.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Layanan Pelanggan', 'Customer Service'],
            'steps' => [
                ['Dengarkan dulu sampai selesai', 'Baca atau dengarkan keluhan pelanggan tanpa menyela. Catat hal penting: nama, masalah, dan yang sudah pelanggan coba lakukan.'],
                ['Ulangi pemahaman Anda', 'Ringkas masalah dengan kalimat Anda sendiri, misalnya "Jadi, paket belum tiba sejak Senin, begitu?" Pelanggan merasa didengar dan kesalahpahaman berkurang.'],
                ['Jawab dengan jelas dan jujur', 'Sampaikan solusi yang benar-benar bisa dilakukan beserta waktu tunggunya. Bila belum tahu, katakan akan memeriksa dahulu dan kapan akan memberi kabar.'],
                ['Tangani keluhan dengan tenang', 'Tetap sopan walau pelanggan marah. Fokus pada masalah, bukan pribadi. Tawarkan langkah penyelesaian dan minta maaf atas ketidaknyamanan.'],
                ['Tutup dan catat hasil', 'Pastikan pelanggan paham langkah berikutnya. Catat masalah dan penyelesaian di sistem atau buku catatan agar tim lain bisa melanjutkan bila perlu.'],
            ],
        ],
    ];

    public function run(): void
    {
        $skills = Skill::query()->get()->keyBy('name');
        foreach (self::MODULES as $module) {
            $training = Training::query()->updateOrCreate(
                ['slug' => $module['slug']],
                [
                    'title' => $module['title'],
                    'category' => $module['category'],
                    'summary' => $module['summary'],
                    'steps' => $this->stepsOf($module),
                ],
            );
            $training->skills()->sync($this->skillIdsOf($module['skills'], $skills));
        }
    }

    /**
     * @param  array{steps: list<array{0: string, 1: string}>}  $module
     * @return list<array{title: string, body: string}>
     */
    private function stepsOf(array $module): array
    {
        $steps = [];
        foreach ($module['steps'] as [$title, $body]) {
            $steps[] = ['title' => $title, 'body' => $body];
        }

        return $steps;
    }

    /**
     * @param  list<string>  $names
     * @param  iterable<string, Skill>  $skills
     * @return list<int>
     */
    private function skillIdsOf(array $names, iterable $skills): array
    {
        $ids = [];
        foreach ($names as $name) {
            $ids[] = $skills[$name]->id;
        }

        return $ids;
    }
}

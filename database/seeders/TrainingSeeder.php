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
        [
            'slug' => 'membuat-poster-promosi-dengan-adobe-photoshop',
            'title' => 'Membuat Poster Promosi dengan Adobe Photoshop',
            'summary' => 'Membuat poster promosi produk sederhana menggunakan fitur dasar Adobe Photoshop.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Adobe Photoshop'],
            'steps' => [
                ['Menyiapkan Kanvas Desain', 'Buat dokumen baru sesuai kebutuhan poster, misalnya 1080 × 1080 piksel untuk unggahan persegi. Pilih latar sederhana, gunakan mode warna RGB, lalu simpan proyek sebagai berkas PSD di folder kerja. Beri nama berkas sesuai produk atau pekerjaan. Hasil: kanvas memiliki ukuran yang sesuai dan berkas sumber tersimpan untuk diedit kembali.'],
                ['Memasukkan dan Memotong Foto', 'Pilih File > Place Embedded untuk memasukkan foto produk ke dalam kanvas. Atur ukuran foto dari bagian sudut agar bentuknya tidak berubah. Potong foto seperlunya agar ruang kosong berkurang. Pastikan bagian penting produk tetap terlihat. Hasil: foto utama terlihat jelas dan menempati area poster secara proporsional.'],
                ['Menyusun Teks dan Elemen Desain', 'Gunakan alat Type untuk menambahkan nama produk, harga, dan informasi promosi. Pisahkan foto, judul, harga, dan hiasan ke dalam lapisan berbeda. Beri nama pada setiap lapisan melalui panel Layers agar mudah ditemukan. Hasil: seluruh elemen poster tersusun rapi dan dapat diubah tanpa mengganggu elemen lainnya.'],
                ['Mengatur Warna dan Kecerahan', 'Pilih lapisan penyesuaian Brightness/Contrast untuk mengatur kecerahan dan perbedaan terang-gelap foto. Gunakan Hue/Saturation bila warna produk perlu diperbaiki. Lakukan perubahan sedikit demi sedikit sambil membandingkan hasilnya dengan foto asli. Hasil: poster terlihat lebih jelas dan warna produk tetap mendekati warna aslinya.'],
                ['Memeriksa dan Mengekspor Poster', 'Periksa kembali ejaan, keterbacaan harga, jarak antarunsur, dan posisi teks agar tidak menutupi produk. Simpan proyek PSD, kemudian pilih File > Export > Export As untuk membuat salinan JPG atau PNG. Buka kembali hasil ekspor untuk memastikan tampilannya sesuai. Hasil: poster siap digunakan dan berkas sumber tetap tersedia.'],
            ],
        ],
        [
            'slug' => 'menyunting-video-promosi-singkat',
            'title' => 'Menyunting Video Promosi Singkat',
            'summary' => 'Menghasilkan video promosi pendek dengan potongan gambar, teks, dan pengaturan sederhana.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Editing Video'],
            'steps' => [
                ['Menyiapkan Bahan Video', 'Tentukan tujuan video, misalnya memperkenalkan satu produk dalam durasi 15–30 detik. Kumpulkan tiga sampai lima klip milik sendiri, seperti tampilan produk, detail produk, dan cara penggunaannya. Simpan seluruh klip dalam satu folder agar mudah ditemukan. Hasil: bahan video lengkap dan memiliki pesan utama yang jelas.'],
                ['Menyusun Urutan Klip', 'Buka CapCut, pilih New Project, lalu masukkan video yang sudah dikumpulkan. Tempatkan klip pada garis waktu sesuai urutan cerita: pembukaan, tampilan produk, detail, dan penutup. Geser klip untuk memperbaiki urutannya. Hasil: seluruh klip membentuk alur video yang mudah diikuti.'],
                ['Memotong Bagian yang Tidak Diperlukan', 'Pilih klip pada garis waktu, kemudian gunakan Trim untuk memperpendek bagian awal atau akhir. Gunakan Split untuk memisahkan bagian tertentu sebelum menghapus potongan yang tidak dibutuhkan. Periksa sambungan antarklip agar tidak ada bagian kosong atau pengulangan. Hasil: video lebih singkat dan berisi informasi penting.'],
                ['Menambahkan Teks dan Penjelasan Visual', 'Pilih menu Text untuk memasukkan judul, nama produk, harga, atau informasi lainnya. Atur ukuran dan posisi teks agar mudah dibaca. Cantumkan semua informasi penting dalam bentuk tulisan sehingga penonton tetap memahami video tanpa suara. Hasil: video memiliki penjelasan tertulis yang jelas dan dapat dipahami tanpa mendengarkan audio.'],
                ['Mengekspor dan Memeriksa Video', 'Pilih Export, kemudian gunakan resolusi 1080p apabila tersedia dan sesuai kebutuhan. Simpan video dengan nama berkas yang mudah dikenali. Buka hasil ekspor, lalu periksa ketepatan urutan gambar, keterbacaan teks, dan durasi setiap potongan. Hasil: video promosi tersimpan dan siap dikirim kepada tim atau diunggah.'],
            ],
        ],
        [
            'slug' => 'menghasilkan-foto-produk-untuk-katalog',
            'title' => 'Menghasilkan Foto Produk untuk Katalog',
            'summary' => 'Menghasilkan foto produk yang terang, tajam, dan menarik menggunakan kamera smartphone.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Fotografi Produk'],
            'steps' => [
                ['Menyiapkan Produk dan Latar', 'Pilih satu produk yang akan difoto, kemudian bersihkan permukaannya menggunakan bahan yang sesuai. Hilangkan debu, noda, dan label yang tidak diperlukan. Gunakan latar polos berwarna putih atau warna netral agar perhatian tertuju pada produk. Hasil: produk terlihat bersih dengan latar yang tidak mengganggu tampilan.'],
                ['Mengatur Pencahayaan', 'Letakkan produk di dekat jendela yang mendapatkan cahaya alami tidak langsung. Hindari sinar matahari langsung yang menghasilkan bayangan terlalu keras. Letakkan karton putih atau kertas putih di sisi berlawanan dari jendela untuk memantulkan cahaya ke bagian gelap produk. Hasil: produk mendapatkan pencahayaan lebih merata dan detailnya terlihat.'],
                ['Mengatur Kamera Smartphone', 'Bersihkan lensa kamera menggunakan kain lembut. Tempatkan smartphone pada penyangga atau tripod agar posisinya stabil, lalu pilih kamera utama dan hindari pembesaran digital. Ketuk bagian produk pada layar untuk mengatur fokus. Hasil: objek terlihat tajam, tidak buram, dan tidak berubah bentuk karena pembesaran berlebihan.'],
                ['Mengambil Foto dari Beberapa Sudut', 'Ambil foto dari bagian depan, sudut sekitar 45 derajat, bagian samping, dan detail khusus produk. Untuk benda yang memiliki bentuk datar, ambil juga foto dari atas. Pertahankan pencahayaan dan latar yang sama pada setiap pengambilan gambar. Hasil: tersedia beberapa foto yang menunjukkan bentuk dan detail produk secara lengkap.'],
                ['Memeriksa dan Memilih Foto Terbaik', 'Buka seluruh foto dan periksa ketajaman, warna, posisi produk, serta kebersihan latar. Hapus foto yang buram atau memiliki objek pengganggu, lalu ambil ulang bila diperlukan. Pilih foto terbaik dan simpan menggunakan nama yang jelas, seperti produk-depan dan produk-detail. Hasil: tersedia kumpulan foto produk yang siap digunakan untuk katalog.'],
            ],
        ],
        [
            'slug' => 'menyiapkan-dan-mengelola-konten-media-sosial',
            'title' => 'Menyiapkan dan Mengelola Konten Media Sosial',
            'summary' => 'Merencanakan, menyiapkan, dan menjadwalkan konten untuk akun media sosial bisnis.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Media Sosial'],
            'steps' => [
                ['Menentukan Tujuan Konten', 'Tentukan tujuan satu unggahan, misalnya memperkenalkan produk baru, memberikan informasi promosi, atau meningkatkan kunjungan toko. Kenali calon pembaca berdasarkan kebutuhan dan minat mereka. Tuliskan satu pesan utama yang harus dipahami pembaca setelah melihat unggahan. Hasil: tersedia tujuan, sasaran pembaca, dan pesan utama yang jelas.'],
                ['Membuat Jadwal Konten', 'Buka kalender atau lembar kerja untuk mencatat tanggal unggahan, topik, jenis konten, dan tujuan setiap unggahan. Buat rencana sederhana untuk beberapa hari ke depan. Berikan jarak yang sesuai antarunggahan dan hindari mengisi jadwal dengan konten yang sama. Hasil: tersedia kalender konten yang dapat digunakan sebagai panduan pekerjaan.'],
                ['Menyiapkan Gambar dan Teks', 'Pilih foto atau desain yang sesuai dengan topik unggahan. Tulis keterangan singkat yang menjelaskan produk, manfaat, informasi harga bila diperlukan, serta ajakan melakukan tindakan. Pastikan informasi penting juga tersedia dalam tulisan, bukan hanya tertanam pada gambar. Hasil: tersedia materi visual dan keterangan unggahan yang mudah dipahami.'],
                ['Memeriksa Konten Sebelum Diterbitkan', 'Buka pratinjau unggahan dan periksa ejaan, harga, nama produk, tautan, serta kesesuaian gambar. Pastikan unggahan menggunakan akun bisnis yang benar dan tidak menampilkan informasi pribadi tanpa izin. Periksa kembali apakah teks mudah dibaca pada layar smartphone. Hasil: konten sudah diperiksa dan tidak memiliki kesalahan yang terlihat.'],
                ['Menjadwalkan dan Mengevaluasi Unggahan', 'Buka Meta Business Suite, pilih akun yang sesuai, lalu gunakan fitur Planner untuk membuat atau menjadwalkan unggahan. Tentukan tanggal dan waktu penerbitan, kemudian periksa daftar konten terjadwal. Setelah diterbitkan, buka bagian Insights untuk melihat jangkauan dan interaksi. Hasil: konten terjadwal atau diterbitkan, serta tersedia catatan kinerja unggahan.'],
            ],
        ],
        [
            'slug' => 'menggunakan-smartphone-untuk-tugas-kerja-harian',
            'title' => 'Menggunakan Smartphone untuk Tugas Kerja Harian',
            'summary' => 'Menggunakan smartphone untuk komunikasi tertulis, pengiriman berkas, koneksi internet, dan penyimpanan data pekerjaan.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Penggunaan Smartphone'],
            'steps' => [
                ['Menyiapkan Pengaturan Smartphone', 'Buka menu Setelan pada smartphone Android, kemudian cari bagian Aksesibilitas. Atur ukuran teks dan tampilan agar informasi mudah dibaca. Pelajari Menu Aksesibilitas atau fitur bantuan lain yang tersedia pada perangkat untuk memudahkan penggunaan kontrol. Hasil: tampilan dan pengaturan perangkat sesuai dengan kebutuhan penggunaan sehari-hari.'],
                ['Menghubungkan Smartphone ke Internet', 'Buka Setelan, pilih Jaringan dan Internet, lalu masuk ke menu Internet atau Wi-Fi. Pilih jaringan yang tersedia dan masukkan kata sandi apabila diminta. Pastikan nama jaringan menunjukkan status terhubung. Hasil: smartphone dapat mengakses internet untuk membuka aplikasi, mengirim pesan, dan mengirim dokumen pekerjaan.'],
                ['Mengirim Pesan Kerja secara Tertulis', 'Buka Google Messages atau aplikasi pesan yang tersedia, kemudian pilih kontak penerima. Ketik pesan yang menjelaskan tujuan, informasi, atau kebutuhan pekerjaan dengan kalimat singkat dan jelas. Hindari ketergantungan pada panggilan suara; gunakan pesan tertulis untuk komunikasi yang membutuhkan jawaban atau konfirmasi. Hasil: pesan terkirim kepada kontak yang benar.'],
                ['Mengelola dan Mengirim Berkas', 'Buka aplikasi Files atau Pengelola File, kemudian cari foto, dokumen, atau berkas yang dibutuhkan. Periksa nama dan isi berkas sebelum dikirim. Sentuh dan tahan berkas, pilih Share atau Bagikan, lalu pilih aplikasi dan penerima yang sesuai. Hasil: berkas pekerjaan berhasil dibagikan tanpa salah memilih dokumen.'],
                ['Menyimpan Cadangan Foto dan Dokumen', 'Buka Google Photos, masuk menggunakan akun Google, lalu pilih pengaturan Backup atau Cadangan. Aktifkan pencadangan apabila sesuai kebutuhan dan kapasitas penyimpanan akun. Periksa status pencadangan hingga menunjukkan bahwa proses telah selesai. Hasil: foto dan video yang dipilih memiliki salinan cadangan di akun Google.'],
            ],
        ],
        [
            'slug' => 'mencatat-dan-mengendalikan-persediaan-barang',
            'title' => 'Mencatat dan Mengendalikan Persediaan Barang',
            'summary' => 'Mencatat penerimaan, pengeluaran, jumlah, dan lokasi persediaan barang secara teratur.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Manajemen Stok'],
            'steps' => [
                ['Membuat Daftar Persediaan', 'Siapkan buku catatan, spreadsheet, atau aplikasi persediaan. Buat kolom kode barang, nama barang, satuan, lokasi penyimpanan, jumlah tersedia, dan batas minimum stok. Masukkan setiap jenis barang sebagai satu baris terpisah agar mudah dicari dan diperiksa. Hasil: tersedia daftar persediaan dengan informasi dasar yang lengkap.'],
                ['Mencatat Barang Masuk', 'Saat barang datang, cocokkan jumlah dan jenis barang dengan daftar pesanan atau dokumen pengiriman. Hitung jumlah barang yang diterima dan periksa kondisi kemasannya. Apabila terdapat selisih atau kerusakan, catat dan sampaikan kepada penanggung jawab melalui laporan tertulis. Hasil: jumlah barang masuk tercatat dan setiap perbedaan memiliki keterangan.'],
                ['Memberi Label dan Mencatat Lokasi', 'Kelompokkan barang berdasarkan kode atau jenisnya, kemudian berikan label yang mudah dibaca pada rak atau tempat penyimpanan. Catat lokasi penyimpanan pada daftar persediaan. Untuk barang berat atau sulit dijangkau, gunakan alat bantu atau minta bantuan petugas sesuai prosedur, tanpa memaksakan pengangkatan sendiri. Hasil: barang memiliki lokasi penyimpanan yang jelas dan mudah ditemukan.'],
                ['Mencatat Barang Keluar', 'Ketika barang dijual, digunakan, atau dipindahkan, catat kode barang, jumlah, tanggal, dan tujuan pengeluaran. Kurangi jumlah pada daftar persediaan sesuai jumlah barang yang benar-benar keluar. Periksa kembali angka sebelum menyimpan perubahan. Hasil: jumlah stok dalam catatan mencerminkan transaksi barang keluar.'],
                ['Memeriksa dan Memperbarui Jumlah Stok', 'Pilih satu kelompok barang untuk diperiksa secara berkala. Bandingkan jumlah fisik di lokasi penyimpanan dengan catatan pada spreadsheet atau aplikasi. Jika ditemukan perbedaan, periksa riwayat barang masuk dan keluar, kemudian laporkan hasilnya kepada penanggung jawab. Hasil: tersedia catatan pemeriksaan, selisih stok, dan daftar barang yang perlu ditambah.'],
            ],
        ],
        [
            'slug' => 'melaksanakan-kepatuhan-keselamatan-kerja',
            'title' => 'Melaksanakan Kepatuhan Keselamatan Kerja',
            'summary' => 'Menerapkan prosedur keselamatan, mengenali bahaya, dan melaporkan risiko di tempat kerja.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Kepatuhan Keselamatan Kerja'],
            'steps' => [
                ['Memahami Prosedur Keselamatan', 'Sebelum memulai pekerjaan, baca instruksi kerja dan prosedur keselamatan yang berlaku pada bagian tempat bekerja. Periksa tanda peringatan, aturan penggunaan peralatan, serta informasi keadaan darurat. Minta salinan tertulis atau penjelasan dalam bentuk visual apabila informasi hanya diberikan secara lisan. Hasil: tersedia pemahaman tertulis mengenai prosedur yang harus diikuti.'],
                ['Mengenali Bahaya di Area Kerja', 'Periksa area dan peralatan yang akan digunakan. Perhatikan kemungkinan bahaya seperti lantai licin, kabel melintang, benda tajam, tumpukan barang tidak stabil, atau peralatan bergerak. Jangan mencoba menangani bahaya yang belum dipahami. Catat lokasi dan jenis bahayanya untuk dilaporkan kepada penanggung jawab. Hasil: tersedia daftar kondisi berbahaya yang perlu diperiksa atau diperbaiki.'],
                ['Memastikan Pengendalian Risiko', 'Cocokkan setiap bahaya yang ditemukan dengan langkah pengendalian yang ditetapkan dalam prosedur kerja. Pastikan pelindung mesin, jalur kerja, tanda peringatan, dan alat bantu tersedia dan berfungsi. Periksa juga apakah ruang kerja dapat digunakan dengan aman. Hasil: pengendalian risiko terpasang dan ruang kerja aman dipakai sebelum pekerjaan dimulai.'],
                ['Memeriksa Peralatan Pelindung', 'Periksa alat pelindung diri yang diwajibkan untuk tugas, seperti sarung tangan, sepatu keselamatan, atau pelindung lainnya. Pastikan kondisinya baik dan sesuai dengan petunjuk penggunaan. Apabila alat tidak sesuai dengan kebutuhan pekerjaan atau sulit digunakan secara aman, hentikan persiapan dan minta alternatif yang sesuai. Hasil: perlengkapan pelindung yang diperlukan telah diperiksa sebelum digunakan.'],
                ['Melaksanakan dan Melaporkan Pekerjaan', 'Lakukan tugas sesuai prosedur yang telah ditetapkan. Hentikan pekerjaan dan laporkan kepada penanggung jawab apabila muncul kondisi berbahaya atau perubahan yang belum diketahui cara penanganannya. Gunakan laporan tertulis atau saluran komunikasi visual bila komunikasi lisan tidak dapat digunakan. Hasil: pekerjaan mengikuti prosedur dan temuan keselamatan memiliki catatan laporan.'],
            ],
        ],
        [
            'slug' => 'menyelesaikan-tugas-secara-kolaboratif',
            'title' => 'Menyelesaikan Tugas secara Kolaboratif',
            'summary' => 'Bekerja sama melalui pembagian tugas, komunikasi jelas, dan penyelesaian pekerjaan bersama.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Kerja Tim'],
            'steps' => [
                ['Memahami Tujuan Tim', 'Saat menerima tugas kelompok, baca instruksi pekerjaan dan catat hasil yang harus dicapai. Periksa batas waktu serta ketentuan penyelesaian yang diberikan. Jika ada informasi yang belum jelas, ajukan pertanyaan melalui pesan tertulis atau dokumen bersama. Hasil: setiap anggota memiliki pemahaman yang sama mengenai tujuan dan hasil akhir pekerjaan.'],
                ['Membagi Tanggung Jawab', 'Buat daftar pekerjaan yang perlu diselesaikan, kemudian bagi menjadi beberapa tugas sesuai kemampuan dan tanggung jawab anggota. Tentukan satu penanggung jawab untuk setiap tugas dan tetapkan batas waktu. Sesuaikan pembagian pekerjaan dengan kebutuhan anggota, termasuk penggunaan alat bantu atau pengaturan kerja. Hasil: setiap anggota mengetahui tugas, tanggung jawab, dan tenggat waktunya.'],
                ['Menggunakan Komunikasi yang Mudah Diakses', 'Sepakati saluran komunikasi yang dapat digunakan semua anggota, seperti grup pesan, dokumen bersama, atau papan tugas digital. Tulis informasi penting secara jelas dan hindari menyampaikan instruksi hanya melalui suara. Untuk rapat daring, gunakan teks, takarir, atau catatan tertulis agar informasi tetap dapat diikuti. Hasil: informasi pekerjaan tersedia dalam bentuk yang dapat diakses seluruh anggota.'],
                ['Melaporkan Kemajuan Pekerjaan', 'Perbarui status tugas secara berkala melalui papan tugas atau pesan tertulis. Gunakan keterangan sederhana seperti belum dimulai, sedang dikerjakan, dan selesai. Apabila mengalami kendala, tuliskan masalah yang ditemukan dan bantuan yang dibutuhkan. Hasil: anggota tim dapat mengetahui perkembangan pekerjaan dan hambatan yang perlu diselesaikan.'],
                ['Memeriksa dan Menyerahkan Hasil Bersama', 'Setelah seluruh tugas selesai, periksa apakah hasil setiap anggota sudah sesuai dengan kebutuhan pekerjaan. Gabungkan berkas, periksa nama dan kelengkapannya, lalu pastikan tidak ada bagian yang tertinggal. Sampaikan hasil akhir kepada penanggung jawab melalui saluran komunikasi yang disepakati. Hasil: pekerjaan terkumpul secara lengkap dan status penyelesaian dapat diperiksa bersama.'],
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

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
            'summary' => 'Panduan praktis persiapan teknis, mental, dan komunikasi akomodasi aksesibilitas untuk wawancara kerja inklusif.',
            'category' => TrainingCategory::Interview,
            'skills' => ['Komunikasi Verbal', 'Presentasi'],
            'steps' => [
                ['Riset Perusahaan dan Kebutuhan Posisi', 'Pelajari profil perusahaan, produk atau layanan utama, serta tanggung jawab posisi yang dilamar dari deskripsi lowongan. Catat dua sampai tiga keahlian utama Anda yang paling relevan dengan kebutuhan pekerjaan tersebut. Siapkan catatan ringkas dalam format yang nyaman bagi Anda (dokumen digital ramah pembaca layar atau catatan fisik). Hasil: pemahaman yang jelas mengenai peran yang dilamar serta poin kecocokan profil Anda.'],
                ['Menyusun dan Melatih Perkenalan Diri (Pitch 1 Menit)', 'Susun perkenalan diri terstruktur dalam 60–90 detik mencakup salam, nama, latar belakang pendidikan atau pelatihan, keahlian utama, dan motivasi melamar. Latihlah pelafalan atau penyampaian isyarat secara berulang di depan cermin, rekaman audio smartphone, atau bersama rekan. Gunakan kalimat lugas tanpa istilah yang berbelit-belit. Hasil: pengenalan diri yang percaya diri, ringkas, dan fokus pada keunggulan kerja Anda.'],
                ['Mengomunikasikan Kebutuhan Akomodasi Aksesibilitas', 'Hubungi tim rekrutmen atau HRD 2–3 hari sebelum jadwal wawancara untuk mengonfirmasi aksesibilitas yang Anda butuhkan secara profesional. Contohnya: akses jalur kursi roda/lift tanpa tangga, pendamping juru bahasa isyarat (JBI), teks tertutup (closed caption) pada panggilan video, atau pencahayaan yang memadai bagi low-vision. Akomodasi adalah hak kerja inklusif yang membantu Anda menampilkan potensi terbaik. Hasil: kepastian fasilitas akomodasi yang siap pakai pada hari wawancara.'],
                ['Menyiapkan Berkas dan Simulasi Logistik', 'Siapkan dokumen yang diminta (KTP, salinan CV terbaru, portofolio karya, dan surat referensi) dalam satu map rapi atau folder digital siap kirim. Pilih pakaian kerja formal atau semi-formal yang bersih dan nyaman. Periksa rute perjalanan dan transportasi agar tiba 15–20 menit lebih awal, atau periksa koneksi internet, mikrofon, dan kamera jika wawancara berlangsung daring. Hasil: kesiapan berkas dan kehadiran tepat waktu tanpa terburu-buru.'],
                ['Menutup Wawancara dan Melakukan Tindak Lanjut Profesional', 'Saat pewawancara memberi kesempatan bertanya, ajukan 1–2 pertanyaan berbobot mengenai budaya tim atau pelatihan karyawan. Sampaikan apresiasi tulus atas kesempatan wawancara dan tanyakan tahapan rekrutmen berikutnya. Kirimkan email ucapan terima kasih singkat dalam waktu 24 jam setelah sesi selesai. Hasil: kesan akhir yang positif, profesional, dan menunjukkan antusiasme kerja yang kuat.'],
            ],
        ],
        [
            'slug' => 'penyusunan-jawaban-wawancara',
            'title' => 'Penyusunan Jawaban Wawancara',
            'summary' => 'Menyusun jawaban wawancara kerja yang terstruktur, meyakinkan, dan berbasis bukti menggunakan metode STAR.',
            'category' => TrainingCategory::AnswerBuilding,
            'skills' => ['Komunikasi Verbal', 'Komunikasi Tulis'],
            'steps' => [
                ['Membedah Pertanyaan Wawancara yang Sering Muncul', 'Kenali kelompok pertanyaan umum seperti perkenalan diri, alasan melamar, penanganan situasi sulit, kerja sama tim, serta kelebihan dan area pengembangan diri. Sadari bahwa pewawancara ingin melihat cara berpikir dan kemampuan problem-solving Anda. Catat kata kunci dari setiap pertanyaan agar jawaban Anda tetap fokus pada inti pertanyaan. Hasil: daftar pertanyaan kunci beserta arah jawaban yang relevan untuk posisi yang dituju.'],
                ['Menerapkan Struktur STAR (Situation, Task, Action, Result)', 'Susun cerita pengalaman kerja, magang, pelatihan, atau organisasi menggunakan format empat tahap: Situation (jelaskan latar belakang masalah dalam 1–2 kalimat), Task (tanggung jawab Anda), Action (langkah konkret yang Anda ambil, termasuk adaptasi alat bantu atau cara kerja mandiri), dan Result (dampak positif atau hasil terukur yang dicapai). Hasil: alur jawaban yang sistematis, runtut, dan mudah dipahami pewawancara.'],
                ['Menuliskan Naskah Jawaban dengan Contoh Konkret', 'Tuliskan jawaban lengkap untuk setiap pertanyaan umum ke dalam dokumen teks atau aplikasi latihan KITARA. Gunakan contoh nyata, misalnya keberhasilan menyelesaikan entri 500 data arsip dengan akurat atau mengoordinasikan acara komunitas. Hindari klaim abstrak tanpa bukti. Jelaskan pula solusi adaptif yang Anda terapkan jika menghadapi kendala aksesibilitas. Hasil: draf jawaban tertulis yang autentik, solid, dan sarat bukti nyata.'],
                ['Melatih Penyampaian dan Manajemen Durasi', 'Latihlah penyampaian jawaban dengan target waktu 1,5 hingga 2 menit per respons. Manfaatkan fitur Bacakan di KITARA untuk mendengarkan ritme kalimat, atau rekam video/suara Anda sendiri untuk mengevaluasi kejelasan artikulasi dan tempo. Bagi pengguna bahasa isyarat, latih kelancaran gerak dan kejelasan ekspresi visual. Jaga agar tidak terlalu cepat atau bertele-tele. Hasil: penyampaian jawaban yang tenang, terukur durasinya, dan artikulatif.'],
                ['Mengevaluasi dan Menajamkan Poin Kekuatan Diri', 'Periksa kembali draf jawaban untuk memangkas pengulangan kata atau detail yang tidak perlu. Pastikan bagian Result (Hasil) menonjolkan kontribusi pribadi Anda secara proporsional. Siapkan strategi menjawab pertanyaan sulit mengenai kelemahan dengan menyertakan langkah nyata yang telah Anda lakukan untuk memperbaikinya. Hasil: kumpulan respons wawancara yang tajam, profesional, dan siap digunakan saat seleksi.'],
            ],
        ],
        [
            'slug' => 'menulis-email-lamaran-dan-komunikasi-kerja',
            'title' => 'Menulis Email Lamaran dan Komunikasi Kerja',
            'summary' => 'Menulis pesan email profesional, surat pengantar lamaran, dan komunikasi kantor yang jelas, sopan, dan efektif.',
            'category' => TrainingCategory::AnswerBuilding,
            'skills' => ['Penulisan Email', 'Komunikasi Tulis'],
            'steps' => [
                ['Menentukan Subjek Email yang Informatif dan Standar', 'Gunakan format subjek yang baku dan mudah disaring oleh perekrut atau rekan kerja. Contoh untuk lamaran: "Lamaran Kerja - [Posisi] - [Nama Lengkap]" atau untuk urusan kantor: "Laporan Mingguan Administrasi - [Tanggal] - [Nama]". Hindari subjek kosong atau hanya bertuliskan "Halo" atau "CV". Hasil: email memiliki identitas subjek yang profesional dan langsung dikenali penerima.'],
                ['Menyusun Salam Pembuka dan Paragraf Pembuka yang Tepat', 'Gunakan sapaan formal seperti "Yth. Bapak/Ibu Tim Rekrutmen [Nama Perusahaan]" atau sebutkan nama penerima jika sudah diketahui. Pada kalimat pertama, sebutkan secara lugas tujuan penulisan email dan sumber informasi lowongan atau topik yang dibahas tanpa berbelit-belit. Hasil: pembukaan surat yang santun, formal, dan segera menyampaikan konteks pesan.'],
                ['Menyusun Inti Pesan dengan Bahasa Jelas dan Terstruktur', 'Bagi isi email ke dalam 2–3 paragraf pendek dengan satu gagasan per paragraf. Jelaskan kualifikasi utama, pengalaman yang relevan, atau informasi pekerjaan yang ingin disampaikan. Gunakan poin-poin (bullet points) jika memuat daftar rincian agar mudah dipindai di layar komputer maupun smartphone. Jika ada kebutuhan komunikasi khusus (seperti preferensi koordinasi tertulis), cantumkan dengan lugas. Hasil: badan email yang padat informasi, mudah dicerna, dan terstruktur rapi.'],
                ['Mengelola Lampiran Berkas secara Rapi dan Aman', 'Simpan dokumen pendukung (CV, surat lamaran, atau laporan) dalam format PDF dengan ukuran file di bawah 2 MB agar mudah diunduh. Berikan nama berkas yang informatif, seperti `CV_NamaLengkap_Posisi.pdf`. Pastikan berkas sudah terlampir sebelum menekan tombol kirim dan konfirmasi bahwa tautan yang disertakan dapat dibuka tanpa kendala izin akses. Hasil: lampiran dokumen yang rapi, mudah diakses, dan sesuai instruksi penerima.'],
                ['Melakukan Proofreading dan Memasang Penutup Profesional', 'Tutup email dengan kalimat harapan tindak lanjut yang ramah dan tanda tangan profesional (nama lengkap, nomor telepon/WhatsApp aktif, domisili, dan tautan portofolio/LinkedIn jika ada). Baca ulang seluruh teks untuk memeriksa salah ketik (typo), kesesuaian nama penerima, dan kejelasan kalimat. Manfaatkan alat pemeriksa ejaan atau pembaca layar sebelum mengirim. Hasil: surat elektronik yang bebas galat, berwibawa, dan siap dikirimkan.'],
            ],
        ],
        [
            'slug' => 'excel-dasar-untuk-pekerjaan-administrasi',
            'title' => 'Excel Dasar untuk Pekerjaan Administrasi',
            'summary' => 'Mengelola lembar kerja, menyusun data tabel terstruktur, menggunakan rumus dasar, dan menyajikan ringkasan laporan di Microsoft Excel.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Microsoft Excel', 'Entri Data'],
            'steps' => [
                ['Memahami Navigasi Lembar Kerja dan Tata Letak Data', 'Pelajari konsep baris, kolom, sel aktif, dan navigasi menggunakan keyboard (tombol panah, Tab, Enter, dan pintasan Ctrl+Panah). Tempatkan judul tabel di baris pertama tanpa menggabungkan sel (merge cells) di area data agar kompatibel dengan pembaca layar dan fitur pengurutan data. Beri nama lembar kerja (worksheet) secara deskriptif. Hasil: lembar kerja yang rapi, terstruktur, dan mudah dinavigasi secara mandiri.'],
                ['Melakukan Entri dan Validasi Format Data', 'Ketik data secara konsisten satu baris untuk satu catatan. Tetapkan tipe data yang tepat pada setiap kolom, seperti Text untuk nama/kode, Date untuk tanggal transaksi, dan Currency/Accounting untuk angka keuangan. Manfaatkan fitur Text Alignment dan Number Formatting agar tampilan angka seragam tanpa mengetik manual simbol mata uang. Hasil: data terinput secara konsisten tanpa kesalahan tipe data atau format penulisan.'],
                ['Menerapkan Rumus Aritmatika dan Fungsi Dasar (SUM, AVERAGE, COUNT)', 'Gunakan rumus dasar dengan tanda sama dengan (=). Terapkan `=SUM(range)` untuk total angka, `=AVERAGE(range)` untuk rata-rata, `=COUNT(range)` untuk menghitung jumlah entri data, serta `=IF(kondisi, nilai_benar, nilai_salah)` untuk logika sederhana seperti status "Lulus" atau "Perlu Dicek". Gunakan tombol F4 untuk mengunci referensi sel mutlak ($) jika rumus akan disalin ke bawah. Hasil: perhitungan otomatis yang akurat tanpa kesalahan kalkulasi manual.'],
                ['Menyortir, Memfilter, dan Mengelompokkan Data dengan Tabel Pivot', 'Pilih seluruh rentang data lalu tekan Ctrl+T untuk mengubahnya menjadi Tabel Resmi Excel yang memiliki fitur filter otomatis. Gunakan filter untuk menampilkan data berdasarkan kriteria tertentu (misalnya status atau wilayah). Buat Pivot Table sederhana untuk merangkum ringkasan jumlah barang atau total transaksi per kategori dalam beberapa klik. Hasil: tabel data yang dinamis, mudah disaring, dan menghasilkan ringkasan laporan yang informatif.'],
                ['Memeriksa Galat, Mengatur Tata Cetak, dan Menyimpan Berkas', 'Periksa seluruh sel untuk memastikan tidak ada pesan kesalahan seperti `#VALUE!`, `#REF!`, atau `#####` (kolom kurang lebar). Atur area cetak (Page Layout) ke orientasi Landscape dan pilih "Fit All Columns on One Page" agar tabel tidak terpotong saat dicetak atau diekspor. Simpan berkas dengan nama terstandar dan cadangkan salinan cadangan sebelum dikirim. Hasil: buku kerja Excel yang bersih, siap dilaporkan kepada atasan, dan mudah dibagikan.'],
            ],
        ],
        [
            'slug' => 'microsoft-word-dan-dokumen-rapi',
            'title' => 'Microsoft Word dan Membuat Dokumen Rapi',
            'summary' => 'Menyusun dokumen surat dinas, laporan administrasi, dan dokumen kerja terstruktur yang rapi, berstandar industri, dan aksesibel.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Microsoft Word', 'Literasi Komputer'],
            'steps' => [
                ['Mengatur Tata Letak Halaman dan Margin Standar', 'Buka dokumen baru Microsoft Word lalu tentukan ukuran kertas standar kantor (A4) melalui menu Layout > Size. Atur batas margin ke ukuran normal (2,54 cm di setiap sisi) atau sesuaikan dengan pedoman surat kantor. Pilih orientasi dokumen Portrait untuk laporan teks. Pastikan dokumen tersimpan sejak awal di folder kerja dengan nama berkas yang jelas. Hasil: format halaman dokumen yang memenuhi standar perkantoran dan siap diisi teks.'],
                ['Menerapkan Gaya Judul (Styles) untuk Hierarki Aksesibel', 'Gunakan panel Styles di tab Home daripada memperbesar huruf secara manual. Terapkan Heading 1 untuk judul utama bab, Heading 2 untuk subjudul, dan Normal untuk teks isi paragraf. Penggunaan Styles yang konsisten memudahkan navigasi dokumen bagi pembaca layar (screen reader), pembuatan daftar isi otomatis, dan penataan dokumen panjang. Hasil: struktur dokumen yang rapi, aksesibel, dan mudah dibaca oleh semua orang.'],
                ['Memformat Paragraf, Tipografi, dan Daftar Berbutir', 'Gunakan jenis huruf yang mudah dibaca seperti Calibri, Arial, atau Atkinson Hyperlegible dengan ukuran 11–12 pt untuk isi dan spasi baris 1,15–1,5. Terapkan perataan kiri (Align Left) agar jarak antarhuruf tetap konsisten dan nyaman untuk penyandang disleksia atau low-vision. Gunakan Bulleted List untuk rincian lepas dan Numbered List untuk instruksi berurutan. Hasil: teks yang tertata elegan, tidak melelahkan mata, dan nyaman dipindai.'],
                ['Menyisipkan Tabel Terstruktur dan Teks Alternatif Gambar', 'Saat menyisipkan tabel, pastikan baris pertama ditandai sebagai Header Row (Repeat Header Rows) agar judul kolom terbaca ulang jika tabel berpindah halaman. Untuk setiap gambar atau diagram yang disisipkan, klik kanan dan pilih "Edit Alt Text" lalu ketik penjelasan singkat tentang informasi penting yang termuat di dalam visual tersebut. Hasil: konten visual dan tabel yang informatif serta terbaca sempurna oleh pengguna teknologi asistif.'],
                ['Pemeriksaan Ejaan, Daftar Isi Otomatis, dan Ekspor PDF', 'Jalankan fitur Review > Spelling & Grammar untuk mengoreksi saltik (typo). Masukkan Daftar Isi otomatis melalui References > Table of Contents bila dokumen lebih dari 5 halaman. Simpan berkas dokumen master (.docx), lalu ekspor sebagai berkas PDF (.pdf) agar format tampilan tidak bergeser saat dibuka di berbagai perangkat atasan atau klien. Hasil: dokumen kerja profesional siap distribusi dalam format docx dan PDF.'],
            ],
        ],
        [
            'slug' => 'pengarsipan-dan-penjadwalan-rapat-yang-rapi',
            'title' => 'Pengarsipan dan Penjadwalan Rapat yang Rapi',
            'summary' => 'Mengelola tata kelola berkas digital, penamaan arsip terstandar, penjadwalan kalender kerja inklusif, dan penulisan notula rapat.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Pengarsipan', 'Penjadwalan Rapat', 'Manajemen Waktu'],
            'steps' => [
                ['Membangun Struktur Folder dan Skema Penamaan Berkas', 'Buat hierarki folder terstruktur di penyimpanan lokal atau cloud (Google Drive/OneDrive) berdasarkan kategori, tahun, dan proyek (contoh: `Arsip_2026/Surat_Masuk`). Terapkan konvensi penamaan standar `YYYY-MM-DD_JenisDokumen_NamaPihak_v01` tanpa spasi atau simbol aneh. Skema ini memastikan berkas otomatis berurutan secara kronologis dan mudah ditemukan oleh seluruh anggota tim. Hasil: sistem penyimpanan digital yang rapi, tertib, dan mempercepat pencarian arsip.'],
                ['Membuat Buku Log Indeks Arsip Dokumen Masuk dan Keluar', 'Buat lembar kerja spreadsheet untuk mencatat nomor surat, tanggal terima/kirim, perihal, pengirim/penerima, format berkas, lokasi penyimpanan folder, serta status tindak lanjut. Perbarui buku log ini setiap kali ada dokumen baru yang diproses. Berikan label status yang jelas (misalnya: Baru, Diproses, Diarsipkan). Hasil: catatan riwayat dokumen lengkap yang memudahkan audit dan pelaporan berkala.'],
                ['Menyiapkan Undangan Rapat dan Aksesibilitas Pertemuan', 'Saat menjadwalkan rapat melalui Google Calendar atau Outlook, tuliskan judul rapat yang spesifik, tanggal, waktu mulai dan selesai, serta tautan konferensi video (Zoom/Meet) atau lokasi ruangan fisik. Cantumkan catatan aksesibilitas, seperti ruang bebas hambatan, tautan takarir langsung (live caption), atau juru bahasa isyarat. Lampirkan dokumen materi minimal 1 hari sebelum rapat. Hasil: jadwal rapat terkonfirmasi dengan rincian aksesibilitas lengkap bagi seluruh peserta.'],
                ['Mencatat Notula Rapat Berorientasi Tindakan (Action Items)', 'Gunakan templat notula rapat sederhana mencakup: waktu/tanggal rapat, daftar peserta hadir, pokok bahasan, keputusan yang disepakati, serta tabel tindak lanjut (Action Items). Pada tabel tindak lanjut, cantumkan secara spesifik apa tugasnya, siapa penanggung jawabnya, dan kapan tenggat waktu penyelesaiannya. Tuliskan ringkasan dengan kalimat aktif yang singkat dan padat. Hasil: dokumen notula yang jelas, memuat keputusan inti tanpa bias opini pribadi.'],
                ['Mendistribusikan Notula dan Mengarsipkan Dokumentasi Rapat', 'Segera setelah rapat usai (maksimal 24 jam), baca ulang notula untuk memastikan tidak ada salah nama atau tanggal. Konversi notula ke format PDF dan kirimkan ringkasannya melalui email atau grup kerja kepada semua peserta. Simpan dokumen notula, daftar hadir, dan materi presentasi ke dalam folder arsip rapat terkait. Hasil: notula terdistribusi tepat waktu dan arsip kegiatan terdokumentasi dengan rapi.'],
            ],
        ],
        [
            'slug' => 'dasar-desain-grafis-dengan-canva',
            'title' => 'Dasar Desain Grafis dengan Canva',
            'summary' => 'Merancang materi visual promosi, media sosial, dan poster pengumuman yang menarik, harmonis, dan memenuhi standar aksesibilitas visual.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Canva', 'Desain Grafis Dasar'],
            'steps' => [
                ['Memilih Dimensi Kanvas dan Templat Desain yang Tepat', 'Buka Canva dan buat desain baru sesuai media publikasi yang dituju, misalnya ukuran Instagram Post (1080 × 1080 px) atau Poster A4 (21 × 29,7 cm). Telusuri templat yang memiliki tata letak bersih dan tidak terlalu ramai elemen dekoratif. Hapus elemen grafis latar belakang yang berlebihan agar pesan utama tidak terganggu. Hasil: kanvas kerja siap pakai dengan ukuran yang presisi dan tata ruang yang bersih.'],
                ['Menyusun Hierarki Tipografi dan Keterbacaan Teks', 'Pilih maksimal dua jenis huruf (font) yang mudah dibaca, seperti kombinasi sans-serif untuk judul dan isi. Atur ukuran font secara hierarkis: Judul Utama (paling besar dan tebal), Subjudul (menjelaskan konteks atau waktu/tempat), dan Teks Isi (informasi pelengkap). Jaga spasi baris agar kalimat tidak berhimpitan dan hindari penggunaan huruf sambung (dekoratif) untuk informasi krusial. Hasil: struktur teks informasi yang berurutan jelas dan langsung terbaca oleh audiens.'],
                ['Menerapkan Kontras Warna Aksesibel (Standar WCAG)', 'Gunakan kombinasi warna teks dan latar belakang yang memiliki kontras kuat, misalnya teks gelap di atas latar terang atau teks putih di atas latar biru dongker tua. Hindari menaruh teks tipis di atas foto dengan warna yang bervariasi karena menyulitkan penyandang low-vision atau buta warna. Beri kotak alas (shape box) di belakang teks bila diperlukan untuk mempertegas kontras. Hasil: desain visual yang nyaman dipandang dan memenuhi standar kontras keterbacaan tinggi.'],
                ['Memilih dan Menata Elemen Visual Pendukung', 'Gunakan foto, ilustrasi, atau ikon resmi dari perpustakaan Canva yang relevan langsung dengan topik pesan. Pertahankan ruang kosong (white space) di sekeliling elemen agar desain tampak lapang dan profesional. Sejajarkan posisi elemen menggunakan garis bantu otomatis (alignment guides) agar posisi objek seimbang dan simetris. Hasil: komposisi visual yang harmonis, rapi, dan mendukung pesan utama secara efektif.'],
                ['Memeriksa Hasil dan Mengekspor Berkas Sesuai Kebutuhan', 'Tinjau kembali tampilan desain dalam ukuran kecil (zoom out) untuk memastikan judul dan nomor kontak/tanggal tetap terbaca jelas. Ekspor desain dengan memilih format PNG untuk kebutuhan media sosial atau PDF Print untuk dicetak. Beri nama berkas yang informatif sebelum diunggah atau diserahkan kepada tim pemasaran. Hasil: materi grafis siap terbit dengan resolusi tajam dan kualitas visual optimal.'],
            ],
        ],
        [
            'slug' => 'layanan-pelanggan-yang-ramah-dan-jelas',
            'title' => 'Layanan Pelanggan yang Ramah dan Jelas',
            'summary' => 'Keterampilan melayani pelanggan secara inklusif, ramah, dan solutif melalui saluran teks (chat/email), telepon, maupun tatap muka.',
            'category' => TrainingCategory::Technical,
            'skills' => ['Layanan Pelanggan', 'Customer Service', 'Pemecahan Masalah'],
            'steps' => [
                ['Menerapkan Etika Salam dan Mendengarkan Aktif', 'Awali setiap interaksi dengan sapaan hangat, menyebutkan nama Anda atau perusahaan secara sopan (contoh di chat: "Halo, selamat pagi dengan [Nama], ada yang bisa saya bantu hari ini?"). Simak atau baca keluhan pelanggan secara tuntas tanpa menyela atau terburu-buru menghakimi. Catat detail penting seperti nomor pesanan, nama produk, dan inti masalah yang dihadapi. Hasil: pelanggan merasa dihargai dan duduk perkara masalah tercatat dengan akurat.'],
                ['Melakukan Konfirmasi Pemahaman dan Parafrasa Masalah', 'Sebelum memberikan jawaban, ulangi pemahaman Anda terhadap keluhan pelanggan menggunakan kalimat sendiri (contoh: "Baik Bapak/Ibu, kami memahami bahwa pesanan belum tiba sejak hari Selasa dan nomor resi belum dapat dilacak, betul demikian?"). Langkah ini mencegah kesalahpahaman dan meyakinkan pelanggan bahwa Anda benar-benar memahami masalah mereka. Hasil: keselarasan informasi masalah antara petugas dan pelanggan.'],
                ['Menyampaikan Informasi Solusi secara Jelas dan Terukur', 'Sampaikan panduan solusi dengan langkah-langkah yang mudah diikuti, tanpa menggunakan istilah teknis internal kantor yang membingungkan. Jika memerlukan waktu untuk memeriksa sistem, sampaikan estimasi waktu tunggu yang realistis (misalnya: "Mohon ditunggu 2 sampai 3 menit, saya sedang memeriksa status pengiriman Anda"). Jika belum mengetahui jawabannya, katakan dengan jujur dan janjikan waktu tindak lanjut. Hasil: komunikasi yang transparan, menenangkan, dan memberikan kepastian kepada pelanggan.'],
                ['Menangani Keluhan Pelanggan dengan Teknik De-eskalasi', 'Ketika menghadapi pelanggan yang kecewa atau marah, tetaplah tenang dan kendalikan emosi tanpa terbawa nada ketus. Tunjukkan empati tulus atas ketidaknyamanan yang mereka alami ("Kami sangat memahami betapa pentingnya paket ini bagi Bapak/Ibu, dan kami mohon maaf atas keterlambatan ini"). Fokuslah sepenuhnya pada solusi dan tindakan perbaikan, bukan mencari siapa yang salah. Hasil: tensi keluhan menurun dan percakapan kembali mengarah ke penyelesaian masalah.'],
                ['Menutup Percakapan dan Mendokumentasikan Tiket Layanan', 'Tanyakan apakah masih ada pertanyaan atau kebutuhan lain sebelum mengakhiri layanan. Ucapkan terima kasih dan doa terbaik bagi pelanggan. Segera catat ringkasan keluhan, solusi yang diberikan, serta status penyelesaian pada sistem CRM, spreadsheet, atau buku catatan layanan agar tim lain dapat menindaklanjutinya jika ada pertanyaan lanjutan. Hasil: tiket layanan tercatat rapi dan pelanggan mendapatkan pengalaman akhir yang menyenangkan.'],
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

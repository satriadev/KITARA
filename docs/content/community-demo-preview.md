# Pratinjau data demo Komunitas dan acara (C-03)

Semua data fiktif. Sumber: `database/seeders/data/community_demo.php`.

## Akun tambahan

- Ayu Lestari (`volunteer2@kitara.test`, general)
- Akun Contoh (spam) (`spam.demo@kitara.test`, general)

## Postingan

**[0] applicant.deaf@kitara.test** (6 hari lalu)

> Hari ini saya selesai latihan wawancara dari modul pelatihan KITARA. Yang paling membantu: menyiapkan jawaban tertulis untuk pertanyaan "ceritakan tentang diri Anda". Ada yang punya pengalaman wawancara dengan juru bahasa isyarat?

   - volunteer@kitara.test: Terima kasih sudah berbagi! Di kelas isyarat yang kami adakan nanti, kami juga membahas simulasi wawancara.
   - applicant.physical@kitara.test: Saya minta pertanyaan dikirim tertulis lebih dulu, dan itu cukup membantu.

**[1] applicant.physical@kitara.test** (5 hari lalu)

> Tips untuk teman-teman: saat melihat lowongan, cek label akomodasinya (akses kursi roda, jam kerja fleksibel). Ada yang tahu cara sopan menanyakan hal ini ke HRD?

   - employer@kitara.test: Dari sisi pemberi kerja, kami senang ditanya sejak awal. Tulis saja di pesan lamaran apa yang membantu Anda bekerja optimal.

**[2] volunteer@kitara.test** (4 hari lalu)

> Kami membuka Kelas Bahasa Isyarat Dasar untuk pemula. Detail dan pendaftaran ada di menu Acara. Mohon bantu bagikan ya!

   - applicant.deaf@kitara.test: Keren! Semoga ada sesi untuk keluarga teman dengar juga.

**[3] employer@kitara.test** (3 hari lalu)

> Kami membuka lowongan admin data dan desain dasar, terbuka untuk pelamar penyandang disabilitas. Tersedia jam kerja fleksibel dan komunikasi tertulis. Silakan cek menu Lowongan.

   - spam.demo@kitara.test: Lowongan ini percuma, kalian cuma cari muka. Tidak ada gunanya sama sekali.

**[4] applicant.deaf@kitara.test** (2 hari lalu)

> Saya mengajari keluarga BISINDO di rumah, tetapi mereka sering lupa abjad jari. Ada tips latihan sehari-hari?

   - volunteer2@kitara.test: Coba mengeja nama benda di sekitar rumah setiap hari, lima menit saja, lalu minta teman Tuli mengoreksi.
   - applicant.physical@kitara.test: Setuju, konsisten lebih penting daripada lama.

**[5] spam.demo@kitara.test** (1 hari lalu)

> PELUANG KERJA DARI RUMAH!!! Gaji Rp10 juta per minggu tanpa pengalaman. Cukup transfer biaya administrasi Rp200.000 ke rekening 0000-00-000000-0 (contoh) lalu kirim bukti. Slot terbatas, buruan!



## Acara

| # | Judul | Penyelenggara | Status | Mulai | Peserta |
|---|---|---|---|---|---|
| 0 | Kelas Bahasa Isyarat Dasar (BISINDO) untuk Pemula | volunteer@kitara.test | `approved` | +14 hari, 09:00 | 3 |
| 1 | Temu Kerja Inklusif: Simulasi Wawancara bersama Pemberi Kerja | volunteer2@kitara.test | `pending` | +21 hari, 13:00 | 0 |
| 2 | Donasi Kursi Roda dan Alat Bantu Dengar | volunteer@kitara.test | `revision_requested` | +30 hari, 10:00 | 0 |

Alur demo yang didukung: acara 0 sudah `approved` dan punya peserta; acara 1 `pending` untuk disetujui Admin secara langsung; acara 2 `revision_requested` untuk menunjukkan catatan Admin dan alur revisi.

## Laporan konten

- applicant.physical@kitara.test melaporkan `post` ({'type': 'post', 'post_index': 5}) : Penipuan: meminta transfer uang dengan janji gaji yang tidak masuk akal.
- employer@kitara.test melaporkan `comment` ({'type': 'comment', 'post_index': 3, 'comment_index': 0}) : Komentar kasar dan tidak membangun.

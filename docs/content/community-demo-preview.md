# Pratinjau data demo Komunitas dan acara (C-03)

Semua data fiktif. Sumber: `database/seeders/data/community_demo.php` (akun terpusat di `database/seeders/data/demo_users.php`).

## Ringkasan akun terkait

- Dewi Lestari (`dewi@kitara.test`, general)
- Ayu Pratama (`ayu@kitara.test`, general)
- Raka Wijaya (`spam@kitara.test`, general)
- Rina Kartika (`rina@kitara.test`, applicant — deaf)
- Budi Santoso (`budi@kitara.test`, applicant — physical)
- Sari Wulandari (`sari@kitara.test`, applicant — speech_impaired)
- PT Sinar Inklusif (`hr@kitara.test`, employer)
- CV Karya Mandiri (`hr2@kitara.test`, employer)
- Ruang Kopi Setara (`hr3@kitara.test`, employer)
- Admin KITARA (`admin@kitara.test`, admin)

## Postingan (12 postingan, 18 komentar)

- **10 postingan komunitas positif** seputar persiapan wawancara, tips menanyakan akomodasi ke HRD, kelas BISINDO, lowongan inklusif, format email lamaran, komunikasi visual di kasir, pencarian relawan JBI, aplikasi pencatat stok, dan takarir video.
- **2 postingan bermasalah** oleh `spam@kitara.test` (Raka Wijaya): indeks 5 (lowongan penipuan transfer biaya administrasi) dan indeks 11 (tawaran sertifikat pelatihan palsu).
- **1 komentar bermasalah** oleh `spam@kitara.test` pada postingan indeks 3 (komentar 0).

## Acara di `community_demo.php` (7 acara, melengkapi 7 acara `approved` di `EventSeeder`)

| # | Judul | Penyelenggara | Status | Mulai | Peserta |
|---|---|---|---|---|---|
| 0 | Kelas Bahasa Isyarat Dasar (BISINDO) untuk Pemula | `dewi@kitara.test` | `approved` | +14 hari, 09:00 | 5 |
| 1 | Klinik CV dan Portofolio Ramah Pembaca Layar | `ayu@kitara.test` | `approved` | +16 hari, 19:00 | 4 |
| 2 | Temu Kerja Inklusif: Simulasi Wawancara bersama Pemberi Kerja | `ayu@kitara.test` | `pending` | +21 hari, 13:00 | 0 |
| 3 | Pelatihan Takarir Video dan Konten Aksesibel | `dewi@kitara.test` | `pending` | +27 hari, 10:00 | 0 |
| 4 | Donasi Kursi Roda dan Alat Bantu Dengar | `dewi@kitara.test` | `revision_requested` | +30 hari, 10:00 | 0 |
| 5 | Seminar Rahasia Cepat Kaya Kerja Daring | `spam@kitara.test` | `rejected` | +12 hari, 20:00 | 0 |
| 6 | Diskusi Terbuka: Aksesibilitas Transportasi Kota | `dewi@kitara.test` | `finished` | -10 hari, 15:00 | 3 |

Total keseluruhan setelah `DatabaseSeeder`: **14 acara** (9 `approved`, 2 `pending`, 1 `revision_requested`, 1 `rejected`, 1 `finished`).

## Laporan konten (5 laporan)

| Reporter | Target | Status | Keterangan |
|---|---|---|---|
| `budi@kitara.test` | post indeks 5 | `open` | Penipuan transfer biaya administrasi |
| `hr@kitara.test` | post indeks 3, komentar 0 | `open` | Komentar kasar |
| `ayu@kitara.test` | post indeks 11 | `open` | Jasa sertifikat palsu |
| `sari@kitara.test` | post indeks 11, komentar 0 | `dismissed` | Sudah ditinjau sebagai peringatan wajar |
| `dewi@kitara.test` | post indeks 5 | `actioned` | Riwayat tindakan moderasi admin |

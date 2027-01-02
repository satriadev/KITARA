# KITARA

KITARA adalah platform kerja inklusif untuk penyandang disabilitas fisik, tunarungu, dan tunawicara. Aplikasi ini
membantu pelamar menemukan pekerjaan berdasarkan keahlian, menyarankan pelatihan untuk menutup kesenjangan keahlian,
serta menyediakan pembelajaran bahasa isyarat, komunitas, dan acara inklusif yang dimoderasi.

Fitur mencakup F1 (akun + OTP), F2 (lowongan dan lamaran), F3 (pelatihan dan analisis kesenjangan keahlian),
F4 (bahasa isyarat), F5 (komunitas dan acara), F6 (aksesibilitas), dan F7 (moderasi serta dashboard admin).
Rencana dan status backlog tersedia di `docs/TASKS.md`.

Dokumen rujukan:

- [Arsitektur](docs/ARCHITECTURE.md)
- [PRD](docs/PRD.md)
- [Daftar tugas](docs/TASKS.md)
- [Laporan audit](docs/AUDIT.md)
- [Panduan demo dan wawancara](docs/DEMO-AND-INTERVIEW.md)

## Persyaratan

| Kebutuhan | Versi |
|---|---|
| PHP | 8.3 atau 8.5 (`composer.json` meminta `^8.3`; CI menguji keduanya) |
| Composer | 2.x |
| Node.js + npm | Node 22+ (CI memakai Node 24) |
| MySQL | 9.7 untuk pengembangan (tes memakai SQLite in-memory) |
| Ekstensi PHP | mbstring, intl, bcmath, pdo_mysql, pdo_sqlite |

Kode ditulis agar tetap kompatibel dengan PHP 8.3: fitur PHP 8.4+ tidak dipakai.

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan kredensial MySQL pada `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`),
buat database kosongnya, lalu:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Buka `http://localhost:8000`. Dengan `MAIL_MAILER=log`, kode OTP untuk registrasi
baru tertulis di `storage/logs/laravel.log`.

## Akun demo

Semua akun memakai kata sandi `password`, sudah terverifikasi OTP, serta dilengkapi nomor telepon dan bio (tiga akun pelamar juga sudah memiliki checklist keahlian tercentang).

| Email | Peran | Nama |
|---|---|---|
| `rina@kitara.test` | applicant (deaf) | Rina Kartika |
| `budi@kitara.test` | applicant (physical) | Budi Santoso |
| `sari@kitara.test` | applicant (speech_impaired) | Sari Wulandari |
| `hr@kitara.test` | employer | PT Sinar Inklusif |
| `hr2@kitara.test` | employer | CV Karya Mandiri |
| `hr3@kitara.test` | employer | Ruang Kopi Setara |
| `dewi@kitara.test` | general | Dewi Lestari |
| `ayu@kitara.test` | general | Ayu Pratama |
| `spam@kitara.test` | general | Raka Wijaya |
| `admin@kitara.test` | admin | Admin KITARA |

## Perintah

```bash
php artisan serve        # jalankan server lokal
composer check           # gerbang mutu: Pint, Larastan, PHPMD, guard, Pest, JSCPD
composer fix             # format PHP dengan Pint
php artisan test         # tes Pest (SQLite in-memory)
npm run lint             # ESLint
npm run build            # build aset Vite
php artisan migrate:fresh --seed
```

## Produksi

```bash
APP_DEBUG=false          # di .env produksi
php artisan optimize     # cache konfigurasi, rute, dan event
```

Jangan pernah membagikan `.env` atau `APP_KEY`. Hanya `.env.example` yang terdaftar di git.

## Arsitektur singkat

Alur permintaan satu arah:

```
routes/{domain}.php → middleware (auth, otp.verified, role)
→ FormRequest → Controller (tipis) → Service → Model → Blade Components
```

- `app/Services/{Domain}/` — logika bisnis; tidak bergantung pada request/session.
  Contoh: `MatchingService` (murni, tanpa DB), `JobRecommendationService`,
  `TrainingService`, `TrainingSuggestionService`, `ApplicationService`.
- `app/Http/Requests/{Domain}/` — semua validasi; pesan galat berbahasa Indonesia.
- `app/Enums/` — enum string-backed; `app/Data/` — DTO `readonly`.
- `routes/web.php` hanya memuat `require` ke rute per domain (auth, profile, jobs, training, admin).
- Blade tanpa `@php`/query; perilaku UI memakai `Alpine.data()` di `resources/js/alpine/`.

Batas mutu ditegakkan alat: method ≤ 25 baris, kompleksitas siklomatik ≤ 10,
nesting ≤ 3, Larastan level 6 tanpa baseline, duplikasi JSCPD < 5%, dan tes arsitektur
(`tests/Unit/ArchTest.php`) untuk aturan lapisan.

## Aksesibilitas

- Panel aksesibilitas di setiap halaman: ukuran teks 3 tingkat dan kontras tinggi
  (tersimpan di `localStorage`).
- Tombol **Bacakan** (TTS `id-ID`) pada deskripsi lowongan dan langkah pelatihan,
  dengan pesan cadangan bila peramban tidak mendukung.
- Skip-link, landmark semantik, satu `h1` per halaman, label pada semua bidang,
  fokus terlihat, target sentuh minimum 44 px, dan mode kontras tinggi.
- Detail dan angka audit: [docs/AUDIT.md](docs/AUDIT.md).

## Status mutu akhir

| Alat | Hasil |
|---|---|
| Pest | 302 tes, 1.782 assertion |
| Larastan | Level 6 tanpa baseline |
| PHPMD | Bersih |
| JSCPD | 4,79% duplikasi baris, di bawah ambang 5% |
| ESLint | Bersih |
| Vite | Build produksi berhasil |

CI menjalankan gerbang `composer check`, ESLint, dan build Vite pada matriks PHP 8.3 dan 8.5.
Bukti audit aksesibilitas dan performa tersedia di [docs/AUDIT.md](docs/AUDIT.md).

## Hook pre-commit

```bash
git config core.hooksPath .githooks
```

Hook menjalankan `composer check`, `npm run lint`, dan `npm run build` sebelum commit.

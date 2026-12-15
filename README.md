# KITARA

KITARA adalah platform kerja inklusif untuk penyandang disabilitas fisik, tunarungu, dan tunawicara. Aplikasi ini
membantu pelamar menemukan pekerjaan berdasarkan keahlian, menyarankan pelatihan untuk menutup kesenjangan keahlian,
serta menyediakan komunitas dan acara inklusif yang dimoderasi.

Dokumen rujukan:

- [Arsitektur](docs/ARCHITECTURE.md)
- [PRD](docs/PRD.md)
- [Daftar tugas](docs/TASKS.md)
- [Panduan demo dan wawancara](docs/DEMO-AND-INTERVIEW.md)

## Stack

- PHP 8.3+ (Laravel 13), MySQL (tes memakai SQLite in-memory)
- Blade + Blade Components, Alpine.js 3, Tailwind CSS 4, Vite 8
- Pest 4, Larastan level 6, PHPMD, Pint, ESLint, Prettier, JSCPD

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
```

Sesuaikan kredensial MySQL pada `.env` sebelum menjalankan migrasi.

## Perintah

```bash
php artisan serve        # jalankan server lokal
composer check           # lint, analyse, mess, guard, test, dup
composer fix             # format PHP dengan Pint
php artisan test         # tes Pest
npm run lint             # ESLint
npm run build            # build aset Vite
php artisan migrate:fresh --seed
```

## Akun demo

Semua akun memakai kata sandi `password`.

| Email | Peran |
|---|---|
| `admin@kitara.test` | admin |
| `employer@kitara.test` | employer |
| `applicant.deaf@kitara.test` | applicant (deaf) |
| `applicant.physical@kitara.test` | applicant (physical) |
| `volunteer@kitara.test` | general |

## Hook pre-commit

```bash
git config core.hooksPath .githooks
```

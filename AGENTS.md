# AGENTS.md — KITARA

KITARA adalah platform kerja inklusif untuk penyandang disabilitas (Laravel monolit MVC), karya Tim Banzaii
untuk Lomba Clean Code INFORMIND FEST Vol. II. Kode dinilai mesin (DRY, kompleksitas, arsitektur, ukuran fungsi,
nesting, kualitas HTML/CSS, kode mati, aturan stack Laravel) lalu dibedah juri secara langsung.

**Prinsip utama: kode yang sederhana, rapi, dan bisa dijelaskan manusia lebih penting daripada kode yang pintar.**
Dua anggota tim harus mampu menjelaskan setiap file. Hindari abstraksi yang tidak dibutuhkan tugas saat ini.

## Stack

- PHP runtime 8.5, tetapi `composer.json` memakai `"php": "^8.3"`. **Jangan** memakai fitur PHP 8.4 ke atas:
  property hooks, asymmetric visibility, `new Foo()->bar()` tanpa kurung, `array_find/any/all`, pipe operator `|>`,
  `clone with`, `#[\NoDiscard]`, `array_first/array_last`.
- Laravel 13, Blade + Blade Components, Alpine.js 3, Tailwind CSS 4, Vite 8, MySQL 9.7 (tes: SQLite in-memory).
- Tooling: Pint, Larastan (level 6), PHPMD, Pest 4 (+ arch test), ESLint 10, Prettier, JSCPD.
- Bahasa: kode, komentar, dan pesan commit dalam **Inggris**. Teks antarmuka dan pesan validasi dalam **Indonesia**.

## Perintah

```
composer check            # lint + analyse + mess + guard + test + dup  -> WAJIB hijau sebelum tugas dinyatakan selesai
composer fix              # format otomatis (Pint)
php artisan test          # Pest
npm run lint              # ESLint
npm run build             # Vite
php artisan migrate:fresh --seed
```

## Arsitektur (aturan keras)

Alur satu arah: `routes` -> middleware -> `FormRequest` -> `Controller` -> `Service` -> `Model` -> `View`.

- **Controller:** hanya menerima request, memanggil satu service, mengembalikan view/redirect. Maksimal 25 baris per method.
  Tanpa query Eloquent, tanpa logika bisnis, tanpa `DB::`.
- **FormRequest:** semua validasi dan `authorize()` dasar. Pesan galat dalam bahasa Indonesia.
- **Service** (`app/Services/{Domain}/XxxService.php`): logika bisnis. Satu tanggung jawab per kelas, injeksi lewat constructor,
  tidak memakai `request()`, `auth()`, atau facade `Auth` (kirim data lewat parameter atau DTO).
- **Model:** relasi, `casts`, query scope. Tanpa logika bisnis dan tanpa ketergantungan ke lapisan HTTP.
- **DTO / value object:** `app/Data/**` berupa `readonly class`. **Enum:** `app/Enums/**`, string-backed.
- **Policy:** otorisasi per model (`app/Policies`). Middleware `role:` hanya untuk pembatasan kasar.
- Rute dipecah per domain: `routes/web.php` hanya memuat `require` ke `routes/{domain}.php`.
- Hindari N+1: gunakan eager loading dan paginasi. Jangan memanggil query di dalam loop.

## Batas kualitas (diukur otomatis)

| Hal | Batas |
|---|---|
| Panjang method | ≤ 25 baris (keras 30) |
| Kompleksitas siklomatik | ≤ 10 per method |
| Kedalaman nesting | ≤ 3 (gunakan guard clause, early return, `match`) |
| Parameter method | ≤ 4 |
| Panjang kelas | ≤ 250 baris |
| Duplikasi kode (JSCPD) | < 5% |
| Panjang file Blade | ≤ 150 baris (pecah jadi komponen) |
| Larastan | level 6, tanpa baseline |

## Blade, CSS, dan JavaScript

- **Dilarang** `@php`, query, atau logika berat di Blade. Siapkan data di controller/service/View Composer.
- Gunakan Blade Components (`<x-ui.button>`, dst.) untuk markup berulang. Satu komponen = satu tanggung jawab.
- **Dilarang** atribut `style="..."` dan event inline (`onclick`, `onchange`, ...). Gaya lewat kelas Tailwind.
- Alpine: daftarkan perilaku dengan `Alpine.data('nama', ...)` di `resources/js/alpine/*.js`. Di HTML cukup `x-data="nama"`
  dan pemanggilan method; tanpa blok `x-data` panjang.
- HTML semantik: landmark (`header`, `nav`, `main`, `footer`), satu `h1` per halaman, hierarki heading benar, setiap input punya `label`,
  `alt` pada gambar, fokus terlihat, bisa dioperasikan keyboard, `lang="id"`.
- JavaScript: tanpa `var`, tanpa `console.*`, fungsi pendek, tanpa variabel global.

## Keamanan dan data pribadi

- Kata sandi di-hash (bawaan Laravel). Validasi lewat FormRequest. Proteksi CSRF aktif. Rate limiting pada login, OTP, dan pelaporan.
- Dokumen verifikasi acara hanya di disk privat (`verification`), hanya Admin yang dapat mengakses, dihapus saat keputusan final.
- Jangan menulis data pribadi (email, telepon, jenis disabilitas) ke log.
- KITARA **tidak** memproses dana. Jangan membuat fitur pembayaran.

## Tes

- Setiap service punya tes Pest (unit untuk logika murni, feature untuk alur HTTP). Tes arsitektur ada di `tests/Unit/ArchTest.php`.
- Tes memakai SQLite in-memory dan factory. Jangan bergantung pada MySQL atau jaringan.

## Yang DILARANG (dianggap pelanggaran integritas)

- `eslint-disable`, `@phpstan-ignore`, `phpcs:ignore`, `@SuppressWarnings`, berkas baseline PHPStan. (`php scripts/guard.php` akan gagal.)
- Kode yang dikomentari, `dd()`, `dump()`, `var_dump()`, import atau variabel tak terpakai.
- Menyalin kode dari repo lain. Menulis ulang dengan struktur sendiri.

## Alur kerja per tugas

1. Ambil satu tugas dari `docs/TASKS.md` (satu tugas = satu branch `feat/T-xx-slug`).
2. Baca fitur terkait di `docs/PRD.md`. Rencanakan dulu, kode kemudian.
3. Kerjakan dalam irisan kecil: migrasi -> model -> service -> controller -> view -> tes.
4. Jalankan `composer check` sampai hijau. Perbaiki akar masalah, jangan menekan aturan.
5. Perbarui status di `docs/TASKS.md`. Commit kecil dengan format `feat(T-12): short description`.
6. Jangan push, jangan menambah dependensi, dan jangan mengubah file di luar lingkup tugas **tanpa bertanya**.

Dependensi yang sudah disetujui: `pestphp/pest`, `pest-plugin-laravel`, `pest-plugin-arch`, `larastan/larastan`,
`phpmd/phpmd`, `laravel/pint`, `laravel/boost` (dev); `blade-ui-kit/blade-heroicons` (runtime); `alpinejs`, `eslint`, `@eslint/js`, `globals`, `prettier`, `jscpd`, `@fontsource/atkinson-hyperlegible` (npm).
Selain itu: tanya dulu.

## Dokumen rujukan

- `docs/ARCHITECTURE.md` (selalu dimuat): struktur folder, lapisan, skema data, daftar service.
- `docs/PRD.md`: kebutuhan fitur F1-F7 beserta kriteria penerimaan. Baca bagian fitur yang sedang dikerjakan.
- `docs/TASKS.md`: daftar tugas, pemilik, dan definisi selesai.
- `docs/DEMO-AND-INTERVIEW.md`: skrip demo juri dan bank pertanyaan bedah kode.

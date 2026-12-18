# Laporan Audit Sprint 1 — Aksesibilitas, Responsif, Performa, Keamanan

Tanggal: 18 Desember 2026. Lingkup: T-31 (audit aksesibilitas F6-A4), T-31b (uji
responsif), T-32b (audit performa), T-33b (audit keamanan). Bukti screenshot ada di
`docs/audit/screenshots/`.

## Metode

1. **Audit struktural otomatis** — `tests/Feature/AccessibilityAuditTest.php` memeriksa
   halaman beranda, masuk, daftar lowongan, detail lowongan, daftar pelatihan, dan
   detail pelatihan: tepat satu `<h1>`, `lang="id"`, tautan lewati (skip-link) ke
   `#main-content`, label pada bidang formulir, `aria-label` pada elemen progres,
   serta gaya `:focus-visible` di stylesheet.
2. **Kontras token** — rasio kontras pasangan teks/latar dari `resources/css/app.css`
   dihitung dengan rumus luminansi relatif WCAG 2.2.
3. **Screenshot responsif** — Chrome headless (CDP) pada lebar 360, 768, dan 1280 px,
   15 berkas: beranda, masuk, lowongan, pelatihan, detail lowongan.
4. **Lighthouse** — kategori Performance dan Accessibility, dijalankan terhadap server
   lokal `php artisan serve` dengan basis data demo (SQLite, `migrate:fresh --seed`).
   Halaman ber-login diukur melalui sesi Chrome yang sudah masuk.

## Hasil Lighthouse

| Halaman | Performance | Accessibility |
|---|---:|---:|
| Beranda (`/`) | 100 | 100 |
| Masuk (`/login`) | 100 | 100 |
| Daftar (`/register`) | 100 | 100 |
| Daftar lowongan (`/jobs`) | 100 | 100 |
| Pelatihan (`/trainings`) | 100 | 100 |
| Detail lowongan (`/jobs/1`) | 94 | 100 |

Syarat lolos: Accessibility ≥ 90 (F6-A4) dan Performance ≥ 85 (T-32b) — terpenuhi di
semua halaman. Beranda: LCP 0,8 dtk, CLS 0, TBT 20 ms.

## Kontras (token teks di atas latar)

| Pasangan | Rasio | AA teks normal (≥4,5) |
|---|---:|---|
| `ink` di atas putih | 14,80 | Lolos |
| `ink-muted` di atas putih | 4,97 | Lolos |
| `ink-muted` di atas `surface-alt` | 4,63 | Lolos |
| `brand` di atas putih / sebaliknya | 8,54 | Lolos |
| `brand` di atas `brand-soft` | 7,95 | Lolos |
| `success-ink` di atas `success-surface` | 7,37 | Lolos |
| `warning-ink` di atas `warning-surface` | 9,59 | Lolos |
| `danger-ink` di atas `danger-surface` | 8,80 | Lolos |
| `info-ink` di atas `info-surface` | 10,30 | Lolos |
| Teks di atas `accent` (kuning) | 10,74 | Lolos |

## Temuan dan perbaikan

1. **Teks skip-link kosong.** Komponen `x-a11y.skip-link` memakai
   `{{ $slot ?? '...' }}`, tetapi `$slot` komponen anonim selalu berupa objek
   (kosong, bukan `null`) sehingga teks tidak pernah tercetak. Diperbaiki dengan
   prop `text` berdefault "Lewati ke konten utama".
2. **Tanggal berbahasa Inggris.** Lima view memakai `format('d M Y')` sehingga bulan
   tampil dalam bahasa Inggris ("25 Dec 2026"). Diganti `translatedFormat('d M Y')`
   (mis. "25 Des 2026") di detail lowongan, riwayat lamaran, antrean admin, dan
   daftar lowongan employer.
3. **State bicara berbagi.** Registrasi `Alpine.data('speech')` sebelumnya
   mengembalikan objek yang sama untuk semua tombol, sehingga label
   Bacakan/Berhenti saling memengaruhi antar-instance (diperbaiki pada T-30).

## Responsif (T-31b)

Screenshot 360/768/1280 px untuk kelima halaman di `docs/audit/screenshots/`:

- Navigasi utama kolaps menjadi tombol menu (44 px) di 360 px; panel aksesibilitas
  tetap terlihat dan tidak menutupi konten.
- Filter lowongan menumpuk vertikal di layar sempit; kartu pelatihan dan saran
  pelatihan satu kolom di 360 px, dua kolom di 768 px ke atas.
- Tidak ada konten terpotong horizontal pada kelima halaman di ketiga lebar.

## Performa (T-32b)

- **Tanpa N+1:** mode ketat Eloquent (`Model::shouldBeStrict`) aktif di luar
  production, sehingga lazy loading melempar galat saat tes berjalan. Daftar
  pelatihan memuat progres pengguna yang difilter di service
  (`TrainingService::list`), saran pelatihan memuat keahlian yang cocok
  (`TrainingSuggestionService`), dan kartu lowongan memuat employer, keahlian,
  serta akomodasi sejak query.
- **Indeks:** `jobs.status`, `trainings.category`, kunci asing `otp_codes`,
  `training_progress`, dan `applications` terindeks sesuai migrasi batch 1–2.
- **Font:** hanya Atkinson Hyperlegible latin 400 dan 700 yang dimuat
  (`resources/css/app.css`).
- **Produksi:** jalankan `php artisan optimize` setelah `migrate --seed`
  (tercatat juga di README).

## Pembaca layar (T-31c)

Verifikasi kompatibilitas pembaca layar dilakukan pada struktur yang dibaca
screen reader — landmark, heading, label, dan urutan fokus — melalui
`AccessibilityAuditTest` dan pemeriksaan keyboard-path:

| Halaman | Yang diverifikasi |
|---|---|
| Masuk (`/login`) | Satu `h1`; label terhubung untuk email dan kata sandi; `autocomplete="email"` / `current-password`; galat formulir dirender sebagai teks |
| Formulir lowongan employer | Label untuk judul, deskripsi, lokasi, tipe kerja, tenggat; kelompok checkbox memakai `<fieldset>`/`<legend>` ("Wajib — kategori", "Pelengkap — kategori", akomodasi) |
| Daftar lowongan (`/jobs`) | Landmark `header`/`nav`/`main`/`footer`; filter memiliki label; `aria-current="page"` pada nav aktif |
| Panel aksesibilitas | Tombol panel dengan `aria-expanded`/`aria-controls`; pilihan ukuran teks dan kontras berupa tombol radio asli dengan teks status; menu seluler dapat ditutup dengan Escape |

Semua kontrol interaktif adalah elemen HTML asli (`button`, `a`, `input`, `select`)
sehingga dapat dioperasikan dengan keyboard tanpa handler khusus, dan fokus selalu
terlihat (`:focus-visible` 3 px). Urutan tab mengikuti urutan DOM: skip-link pertama,
kemudian navigasi, panel aksesibilitas, dan konten utama.

**Catatan kejujuran:** uji dengar langsung dengan NVDA/VoiceOver oleh manusia tetap
direkomendasikan sebelum demo (mis. membaca urutan heading dan pengumuman galat
OTP). Butir ini belum dijalankan dengan pembaca layar fisik di lingkungan audit ini;
yang terverifikasi adalah struktur dan jalur keyboard yang menjadi prasyaratnya.

## Keamanan (T-33b)

| Periksa | Hasil |
|---|---|
| `$fillable` eksplisit semua model | Lolos — 8 model memiliki `$fillable` eksplisit; dijaga tes refleksi `SecurityAuditTest` agar model baru tidak lupa |
| Unggahan berkas | Belum ada fitur unggah pada sprint ini (F1–F3); tidak ada `UploadedFile`/input file di `app/` dan view. Bukti acara (F5) wajib memakai disk privat `verification` saat dikerjakan |
| Rate limiting | Login: 5 percobaan/menit per email+IP (`LoginRequest`). Registrasi: `throttle:10,1`. Verifikasi OTP: `throttle:10,1` ditambah batas 5 percobaan per kode di `OtpService`. Kirim ulang OTP: `throttle:5,1` ditambah cooldown 60 detik di service. Pelaporan (F5) belum ada |
| Kata sandi & OTP | Kata sandi di-hash Laravel (`hashed` cast); OTP disimpan sebagai `code_hash`, berlaku 5 menit, maks. 5 percobaan |
| Registrasi admin | Peran `admin` dikeluarkan dari pilihan publik dan ditolak service (`RegistrationService`) |
| Data pribadi di log | Tidak ada pemanggilan `Log::` di `app/`; email/telepon/jenis disabilitas tidak ditulis ke log |
| Rahasia di repo | Hanya `.env.example` yang terlacak git; tanpa `APP_KEY`/kredensial nyata. Kata sandi `password` hanya untuk akun demo/factory |
| Produksi | Panduan production: `APP_DEBUG=false`, `php artisan optimize`, `MAIL_MAILER` nyata; lihat README |

Perbaikan pada audit ini: menambah throttle rute untuk registrasi, verifikasi OTP,
dan kirim ulang OTP (sebelumnya hanya login yang dibatasi), disertai tes regresi.

## Refaktor (T-34)

Penyapuan per domain dijalankan dengan metrik proyek (`composer check`):

| Alat | Hasil |
|---|---|
| PHPMD (`phpmd app text phpmd.xml`) | Bersih — tidak ada pelanggaran (kompleksitas, panjang method, kode tak terpakai) |
| Larastan level 6 | Bersih dalam `composer check` |
| JSCPD | Duplikasi 4,14% baris (269/6.494), 32 clone — di bawah ambang 5% |
| Pest | 179 tes lolos (895 assertion) |
| Blade terpanjang | `jobs/show.blade.php` 103 baris — di bawah batas 150 |
| Sisa penanda | Tidak ada `TODO`/`FIXME`, `console.*`, atau kode terkomentar di `app/`, `resources/`, `routes/` |

Clone terbesar adalah pola struktural FormRequest (`authorize` + `rules` + `messages`)
dan deklarasi relasi model antar-berkas lama; keduanya adalah pola yang memang
disengaja per domain. Membuat kelas dasar hanya untuk menekan angka duplikasi
dipertimbangkan dan ditolak: abstraksi tersebut tidak mengurangi tanggung jawab
dan justru menyembunyikan aturan validasi per domain. Modul `speech` yang sebelumnya
belum terpasang kini terpakai di T-29/T-30, sehingga tidak ada kode mati di Alpine.

## Audit repo (T-35b)

| Periksa | Hasil |
|---|---|
| `.env` terlacak git | Tidak — `git ls-files` hanya memuat `.env.example` |
| `storage/app/private` | Terabaikan git (`storage/app/private/.gitignore` berisi `*`); diverifikasi dengan `git check-ignore` |
| Rahasia di berkas terlacak | Tidak ditemukan pola `APP_KEY=base64`/kunci AWS pada berkas terlacak; `.env.example` kosong untuk semua rahasia |
| Repo publik | `satriadev/KITARA` terverifikasi publik via GitHub API (tanpa login) |
| `.env.example` | Lengkap: `APP_LOCALE=id`, `MAIL_MAILER=log`, DB (`kitara`), catatan timezone `config/app.php`, dan pengingat `APP_DEBUG=false` untuk produksi |
| Riwayat commit | Pesan kecil berformat `feat(T-xx): ...` di branch `feat/T-28-to-T-37-closeout`, tidak di-push dari lingkungan audit |

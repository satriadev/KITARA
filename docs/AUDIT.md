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

## Audit lanjutan F4/F5 dan penyapuan refaktor kedua (B-15)

Tanggal: 23 Desember 2026. Lingkup: halaman bahasa isyarat (F4), Komunitas dan
Acara (F5), antrean Admin F7-A3/F7-A4, seeder demo, dan metrik duplikasi.

### Metode

1. **Audit struktural** — empat tes baru di `tests/Feature/AccessibilityAuditTest.php`
   memeriksa daftar dan detail materi, Komunitas, daftar dan detail acara, serta
   antrean acara dan laporan Admin: tepat satu `<h1>`, `lang="id"`, skip-link,
   label terhubung pada posting/komentar/laporan/catatan moderasi, `fieldset`/
   `legend` kuis, pesan "Video belum tersedia" saat `video_url` kosong, dan
   panel aksesibilitas di layout Admin.
2. **Screenshot 360 px** — Chromium headless dengan basis data demo hasil
   `migrate:fresh --seed`: `bahasa-isyarat-360.png`, `detail-materi-360.png`,
   `komunitas-360.png`, `acara-360.png`, `detail-acara-360.png` di
   `docs/audit/screenshots/`. Lebar konten terukur sama dengan lebar layar
   (360 px) pada kelima halaman; tidak ada luapan horizontal.
3. **Seeder** — `php artisan migrate:fresh --seed` pada SQLite menghasilkan
   6 postingan, 7 komentar, 2 laporan terbuka, 3 acara (disetujui, menunggu,
   revisi), 3 peserta, dan 1 percobaan kuis demo.

### Temuan dan perbaikan

1. **Label generik berulang membingungkan pembaca layar.** Tautan "Buka materi",
   "Lihat Detail", serta tombol "Hapus postingan", "Hapus komentar", dan
   "Laporkan" muncul berkali-kali tanpa konteks. Kini masing-masing membawa
   `aria-label` spesifik, misalnya "Buka materi: Salam Sehari-hari" dan
   "Laporkan postingan oleh <nama>". Hal yang sama berlaku untuk tombol
   Setujui/Tolak/Minta revisi di antrean Admin dan Tindak lanjuti/Abaikan di
   antrean laporan.
2. **Tautan tab baru tidak diumumkan.** Tombol WhatsApp penyelenggara membuka
   tab baru (`target="_blank"`); kini ada teks tersembunyi "(membuka tab baru)".
3. **Panel aksesibilitas tidak ada di layout Admin.** `x-layout.admin` kini
   memasang `x-a11y.panel` seperti halaman pengguna.
4. **Catatan moderasi memakai `textarea` mentah tidak konsisten.** Antrean acara
   memakai textarea polos sedangkan antrean lowongan memakai input teks.
   Keduanya diganti satu komponen `x-admin.note-form` berbasis `x-ui.textarea`
   (dengan penghitung karakter dan `aria-describedby`), satu bentuk untuk
   semua aksi moderasi.
5. **Nilai kebutuhan acara demo tidak cocok dengan enum (500).** Berkas data
   C-03 memakai `funds`, padahal `EventNeedType` bernilai `fund`; halaman daftar
   dan detail acara hasil seeding gagal tampil. Diperbaiki di data demo,
   dijaga tes `ContentPackTest` (nilai kebutuhan harus anggota enum) dan
   `CommunityDemoSeederTest` (halaman acara hasil seed harus 200).

**Catatan kejujuran:** skor Lighthouse F4/F5 tidak diukur ulang pada audit ini
(alat tersebut tidak terpasang di lingkungan kerja); yang terverifikasi adalah
struktur, label, jalur keyboard melalui elemen HTML asli, dan tampilan 360 px.
Uji dengar NVDA/VoiceOver oleh manusia tetap direkomendasikan sebelum demo,
seperti catatan T-31c.

### Seeder demo (B-15)

`CommunityDemoSeeder` kini mengonsumsi `database/seeders/data/community_demo.php`
yang ditulis pada C-03: dua akun tambahan (`volunteer2@kitara.test`,
`spam.demo@kitara.test`), 6 postingan beserta komentar, 3 acara beserta ulasan
Admin dan peserta, 2 laporan terbuka, ditambah satu percobaan kuis untuk akun
`applicant.deaf@kitara.test` (skor total−1) agar riwayat percobaan terisi pada
demo. Seeder bersifat idempoten (`updateOrCreate` pada kunci alami); jumlah
akun demo menjadi 7 dan tes `DatabaseSeederTest` diperbarui mengikuti hal itu.

### Refaktor kedua (metrik)

| Alat | Sebelum B-15 | Sesudah B-15 |
|---|---|---|
| JSCPD | 5,14% baris duplikat (507/9.860), 62 clone — **gagal** ambang 5% | 4,79% (475/9.919), 58 clone — lolos |
| PHPMD | Bersih | Bersih |
| Larastan level 6 | Bersih | Bersih |
| Pest | 294 tes | 302 tes (1.782 assertion) |
| Blade terpanjang | `events/form.blade.php` 121 baris | Tetap 121 baris — di bawah batas 150 |

Komponen baru yang menghilangkan duplikasi nyata: `x-event.meta-line`
(baris tanggal/lokasi/kota pada kartu, "Acara saya", dan detail acara),
`x-event.need-badges` (daftar kebutuhan pada kartu dan detail), dan
`x-admin.note-form` (formulir catatan pada antrean lowongan dan acara).
Clone sisanya adalah pola struktural FormRequest dan deklarasi relasi model
per domain, sama seperti keputusan T-34: abstraksi tambahan hanya untuk
menekan angka tidak dibuat.

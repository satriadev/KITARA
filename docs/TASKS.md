# TASKS KITARA

Pemilik: **S** = Satria (Backend & Arsitektur), **P** = Putra (Frontend & Pengujian), **S+P** = berdua.
Status: `TODO` · `DOING` · `DONE`. Satu tugas = satu branch `feat/T-xx-slug`, sekitar 1-2 jam.
Perbarui status setiap selesai (command `/done T-xx`). Gunakan `/next-task S` atau `/next-task P` untuk memilih tugas.

## Definition of Done (berlaku untuk semua tugas)

- [ ] `composer check` hijau (Pint, Larastan, PHPMD, guard, Pest, JSCPD), `npm run lint` dan `npm run build` hijau
- [ ] Tes Pest untuk perilaku baru
- [ ] Tanpa penekan linter, kode mati, `@php` di Blade, style/event inline
- [ ] Bagian relevan di `docs/PRD.md` terpenuhi (kriteria penerimaan)
- [ ] Pembuat dan rekannya bisa menjelaskan setiap file yang berubah
- [ ] Status di berkas ini diperbarui, commit kecil dengan format `feat(T-xx): ...`
- [ ] Tampilan diuji di 360 px
- [ ] Teks UI tanpa kata Inggris yang tidak perlu

---

## Hari 1 (Sen 7 Des): Setup dan fondasi

| ID | Tugas | Pemilik | Bergantung | Status |
|---|---|---|---|---|
| T-01 | Scaffold Laravel 13 (`laravel new kitara`: tanpa starter kit, Pest, MySQL), salin starter kit, `git init`, repo GitHub, set `php ^8.3` | S+P | - | DONE |
| T-02 | Pasang tooling (Pest + arch, Larastan, PHPMD, ESLint, Prettier, JSCPD, Boost), skrip `composer check`, `composer check` hijau di proyek kosong | S | T-01 | DONE |
| T-03 | Aktifkan CI (GitHub Actions matriks PHP 8.3 + 8.5), hook pre-commit, kerangka README | P | T-01 | DONE |
| T-04 | Migrasi batch 1: users (+role, disability_type), otp_codes, skills, user_skills, accommodations, jobs, job_skills, job_accommodations, applications | S | T-02 | DONE |
| T-05 | Enum (Role, DisabilityType, JobStatus, SkillType, ApplicationStatus), model + relasi + factory batch 1, tes relasi | S | T-04 | DONE |
| T-05b | **(Wajib)** Konfigurasi Eloquent ketat di `AppServiceProvider` (`Model::shouldBeStrict(! app()->isProduction())`: cegah lazy loading, atribut hilang, dan atribut diabaikan); audit indeks dan foreign key migrasi batch 1; tes bahwa lazy loading melempar galat | S | T-05 | DONE |
| T-06 | Seeder: skills (~30), accommodations (~8), akun demo (lihat PRD §6), contoh lowongan | S | T-05 | DONE |
| T-07 | Layout dasar: `x-layout.app`, header/nav responsif, footer, skip-link, flash alert, token warna Tailwind yang lolos kontras AA | P | T-03 | DONE |
| T-07c | **(Wajib)** Aset merek: logo SVG (penuh, putih, mark "K"), `favicon.svg` + `favicon.ico`, `apple-touch-icon.png`, `og-image.png` di `public/`; komponen `x-brand.logo`; meta `<head>` (title per halaman, description, Open Graph) | P | T-07b | DONE |
| T-07d | **(Wajib)** Lokalisasi Indonesia: `lang/id` (validation, auth, pagination, passwords), `APP_LOCALE=id`, `Carbon::setLocale('id')`, format tanggal Indonesia (`translatedFormat`) | S | T-01 | DONE |
| T-08 | Komponen UI: button, input, textarea, select, checkbox-group, alert, badge, card, modal, empty-state, form errors | P | T-07 | DONE |
| T-08d | **(Wajib)** `x-ui.pagination`: publikasikan `laravel-pagination`, ganti view bawaan dengan versi Indonesia (`nav aria-label`, `aria-current="page"`, Sebelumnya/Berikutnya, target 44 px), set `Paginator::defaultView` di `AppServiceProvider` | P | T-08b | DONE |
| T-09 | Modul Alpine `accessibilityPanel` (tampilan panel aksesibilitas: tombol tetap, pilihan ukuran teks 3 tingkat + kontras tinggi) | P | T-08 | DONE |
| T-09b | **(Wajib)** Sisi tampilan panel aksesibilitas: komponen `x-a11y.panel` (tombol tetap, pilihan ukuran teks 3 tingkat + kontras tinggi), pasang di `x-layout.app`, terapkan preferensi saat halaman dimuat, uji keyboard. T-09 hanya mencakup sisi Alpine | P | T-09 | DONE |

## Hari 2 (Sel 8 Des): F1 Akun + kerangka Admin  ·  Kirim laporan hari ini

| ID | Tugas | Pemilik | Bergantung | Status |
|---|---|---|---|---|
| R-01 | Beli materai, isi dan tanda tangani surat orisinalitas, pindai PDF | S+P | - | TODO |
| R-02 | Perbaiki typo laporan (accommodations, event_participants, F1 pemberi kerja, butir 4.5), ekspor PDF, **kirim sebelum 9 Des 23:59** | S+P | R-01 | TODO |
| T-10 | `RegisterRequest`, `RegistrationService`, controller registrasi (pilihan peran, disability_type) | S | T-06 | DONE |
| T-11 | `OtpService` (hash, 5 menit, 5 percobaan, throttle kirim ulang) + `OtpMail` + unit test | S | T-10 | DONE |
| T-12 | Halaman auth: registrasi, login, verifikasi OTP, kirim ulang; galat aksesibel | P | T-08, T-10 | DONE |
| T-12b | **(Wajib)** Beranda tamu: hero + pratinjau kecocokan, masalah, cara kerja 3 langkah, fitur, kontrol aksesibilitas, peran, kepercayaan, ajakan akhir. `HomeController` hanya mengembalikan view, tanpa query (redesain sesuai `docs/redesign-welcome/`) | P | T-08b, T-12 | DONE |
| T-12c | **(Wajib)** Halaman statis: Tentang KITARA, Kebijakan Privasi (mengacu UU 27/2022), Syarat & Ketentuan. Tambahkan checkbox persetujuan pada registrasi (aturan `accepted` di `RegisterRequest`) yang menautkan ke halaman itu | P (+S validasi) | T-12 | DONE |

Catatan: halaman Tentang (`/tentang`) diperbarui sesuai F1-A8 dan `docs/ABOUT-PAGE.md` (controller tipis `AboutController`, `config/about.php`, `lang/id/about.php`, komponen `x-about.*`, tautan "Kredit gambar" di footer, dan `tests/Feature/AboutTest.php`).
| T-12d | **(Disarankan)** Halaman galat 403, 404, 419, 429, 500 berbahasa Indonesia, aksesibel, dengan tautan kembali (`resources/views/errors/`) | P | T-07b | DONE |
| T-13 | Login/logout, middleware `EnsureOtpVerified` dan `EnsureRole`, rate limit login, tes feature | S | T-11 | DONE |
| T-13b | **(Wajib)** Pengalihan setelah login sesuai peran: applicant → daftar lowongan, employer → lowongan miliknya, admin → dashboard, general → Komunitas. Sementara rute belum ada, arahkan ke profil lalu perbarui | S | T-13 | DONE |
| T-14 | `SkillChecklistService::sync` + `ProfileController` + `UpdateProfileRequest` | S | T-13 | DONE |
| T-15 | Halaman profil + checklist keahlian per kategori (view) | P | T-14 | DONE |
| T-16 | Kerangka Admin: rute `admin.php`, middleware peran, dashboard ringkasan (F7-A1, F7-A5) | S | T-13 | DONE |
| T-16b | **(Wajib)** View dashboard Admin: kartu ringkasan lowongan menunggu, acara menunggu, laporan terbuka, pengguna per peran (F7-A1). T-16 hanya mencakup sisi server | P | T-16, T-17 | DONE |
| T-17 | `x-layout.admin` dan tabel/filter admin yang aksesibel | P | T-16 | DONE |

## Hari 3 (Rab 9 Des): F2 Lowongan

| ID | Tugas | Pemilik | Bergantung | Status |
|---|---|---|---|---|
| T-18 | `JobService`, `JobPolicy`, `StoreJobRequest`, CRUD lowongan employer + tes | S | T-13 | DONE |
| T-19 | Form lowongan employer (keahlian wajib/pelengkap, akomodasi) + daftar lowongan milik employer | P | T-18 | DONE |
| T-20 | `JobModerationService` + antrean persetujuan lowongan di Admin (F2-A2, F7-A2) | S | T-16, T-18 | DONE |
| T-20b | **(Wajib)** View antrean persetujuan lowongan di Admin: daftar `pending`, detail, aksi setujui/tolak dengan catatan (F7-A2) | P | T-17, T-20 | DONE |
| T-21 | `MatchingService` + `config/matching.php` + DTO; salin `docs/specs/MatchingServiceTest.php.stub`; tes hijau | S | T-05 | DONE |
| T-22 | `JobRecommendationService` + `JobController`: daftar urut kecocokan, filter akomodasi/tipe/kata kunci, paginasi; **lowongan tanpa persyaratan keahlian = 100%** | S | T-20, T-21 | DONE |
| T-22b | **(Disarankan)** Lowongan lewat tenggat atau berstatus `closed` tidak tampil di daftar dan tidak bisa dilamar; tes | S | T-22, T-24 | DONE |
| T-23 | View daftar dan detail lowongan: `x-job.card`, `x-job.match-badge`, filter yang bisa dipakai keyboard | P | T-22 | DONE |
| T-23b | **(Disarankan)** *Empty state*: pelamar belum mengisi checklist → ajak ke profil; hasil filter kosong → saran ubah filter | P | T-23 | DONE |
| T-24 | `ApplicationService` (apply, updateStatus, riwayat) + tes | S | T-22 | DONE |
| T-25 | View lamaran: riwayat pelamar, daftar pelamar employer terurut kecocokan | P | T-24 | DONE |
| T-25b | **(Digantikan oleh A-05)** Tes otorisasi lama (model ketat peran); digantikan suite Model Otorisasi Campuran di `tests/Feature/Authorization/` | S | T-25 | DONE |

## Hari 4 (Kam 10 Des): F3 Pelatihan + F6 Aksesibilitas

| ID | Tugas | Pemilik | Bergantung | Status |
|---|---|---|---|---|
|---|---|---|---|---|
| C-01 | **(Wajib)** Tulis konten pelatihan: ±8 modul (judul, ringkasan, 4–6 langkah) berbahasa Indonesia sederhana (wawancara, penyusunan jawaban, Excel dasar, komunikasi tulis, desain dasar, input data, dll.) beserta pemetaan keahlian → modul untuk seeder T-26. Kerjakan **sebelum** T-26 | P | - | DONE |
| T-26 | Migrasi batch 2: trainings, skill_trainings, training_progress; model, factory, seeder konten (~8 modul) | S | T-05, C-01 | DONE |
| T-31b | **(Wajib)** Uji responsif pada 360, 768, 1280 px untuk semua halaman: navigasi seluler, tabel bisa digulir mendatar, filter tidak menutup layar. Simpan tangkapan layar sebagai bukti | P | T-28 | DONE |
| T-32b | **(Wajib)** Audit performa: tanpa N+1, indeks, eager loading; Lighthouse Performance ≥ 85 pada beranda dan daftar lowongan; font hanya latin 400/700; catat `php artisan optimize` di README | S | T-28 | DONE |
| T-27 | `TrainingService`, `TrainingSuggestionService` (saran dari keahlian yang kurang) + tes | S | T-26, T-21 | DONE |
| T-28 | View pelatihan: daftar, detail bertahap, progres; kartu saran pelatihan di detail lowongan | P | T-27, T-23 | DONE |
| T-29 | Modul "Penyusunan Jawaban Wawancara" (F3-A4) | P | T-28 | DONE |
| T-30 | `Alpine.data('speech')` + `x-a11y.speak-button` (TTS id-ID, tombol berhenti, fallback) dipasang di lowongan dan pelatihan | P | T-09, T-23 | DONE |
| T-31 | Audit aksesibilitas: keyboard, fokus, kontras, label, heading; Lighthouse ≥ 90 pada 5 halaman (F6-A4) | P | T-28, T-30 | DONE |
| T-32 | Tes feature alur utama: registrasi->OTP->checklist->rekomendasi->lamar | S | T-24, T-27 | DONE |

## Hari 5 (Jum 11 Des): Pemantapan

| ID | Tugas | Pemilik | Bergantung | Status |
|---|---|---|---|---|
| T-landing | Landing page utama (hero, tiga CTA peran, statistik cepat) | S | - | DONE |
| T-31c | **(Disarankan)** Uji manual pembaca layar (NVDA atau VoiceOver) pada login, formulir lowongan, daftar lowongan, dan panel aksesibilitas; catat dan perbaiki temuan | P | T-31 | DONE* |
| T-33b | **(Wajib)** Audit keamanan: `$fillable`/guarded pada semua model, validasi unggahan (mime, ukuran), rate limit (login, OTP, kirim ulang, lapor), `APP_DEBUG=false` pada panduan produksi, tanpa data pribadi di log, tanpa rahasia di repo | S | T-32 | DONE |
| T-34 | Penyapuan refaktor: jalankan `/review` per domain, perbaiki temuan, ukur metrik (JSCPD, PHPMD) | S+P | T-32 | DONE |
| T-35b | **(Wajib)** `.env.example` lengkap (`APP_LOCALE=id`, `MAIL_MAILER=log`, DB, timezone) dan audit repo: tanpa `.env` dan kredensial, `.gitignore` benar (termasuk `storage/app/private`), repo publik, riwayat commit rapi | P | T-35 | DONE |
| T-35 | README final: versi PHP 8.3/8.5, Node.js, MySQL, langkah instalasi, akun demo, perintah `php artisan optimize`, arsitektur singkat, cara tes | P | T-33 | DONE |
| T-36 | Bedah kode silang: masing-masing menjelaskan 3 file acak ke rekan; rapikan nama yang membingungkan; tag `sprint-1` | S+P | T-34 | DONE* |
| T-37 | Retro dan rencanakan F4/F5 untuk 12 Des (perbarui backlog di bawah) | S+P | T-36 | DONE |

\* T-31c: verifikasi struktur pembaca layar (landmark, label, jalur keyboard) selesai dan teruji otomatis; uji dengar NVDA/VoiceOver oleh manusia tetap direkomendasikan sebelum demo — lihat `docs/AUDIT.md`. T-36: paket bedah silang siap di `docs/REVIEW-SPRINT-1.md`; sesi lisan S+P dan tag `sprint-1` (di HEAD penutup) dijalankan berdua.

\* C-02/C-03: konten selesai sebagai berkas data (`database/seeders/data/sign_lessons.php`, `community_demo.php`) + pratinjau di `docs/content/`, divalidasi `tests/Unit/ContentPackTest.php`. `video_url` sengaja `null` dan materi berstatus draf (belum ditinjau penutur Tuli); fakta kuota UU 8/2016 Pasal 53 sudah dicek. Seeder materi dikerjakan pada B-01 dan seeder komunitas & acara pada B-15 — lihat checklist di `docs/content/README.md`.

---

## Backlog pasca-sprint (12 Des – 1 Jan): F4 dan F5

| ID | Tugas | Pemilik | Bergantung | Status |
|---|---|---|---|---|
| B-01 | Migrasi + model + seeder: sign_lessons, quiz_questions, quiz_attempts | S | T-05, C-02 | DONE |
| C-02 | **(Wajib untuk F4)** Konten bahasa isyarat: ≥ 6 materi (level 1–3), sumber video yang boleh disematkan (mis. `youtube-nocookie.com` atau tautan resmi), transkrip teks wajib, 3–5 soal kuis + penjelasan per materi. Kerjakan sebelum seeder B-01 | P | - | DONE* |
| B-02 | `QuizService` + tes; rute/controller bahasa isyarat | S | B-01 | DONE |
| B-03 | View materi (video + transkrip) dan kuis (`Alpine.data('quiz')`), riwayat percobaan | P | B-02 | DONE |
| B-04 | Migrasi + model: posts, comments, content_reports | S | T-05 | DONE |
| B-05 | `PostService`, `ReportService` + tes; Komunitas controller | S | B-04 | DONE |
| B-06 | View Komunitas: feed, komentar, lapor konten | P | B-05 | DONE |
| B-07 | Migrasi + model: events, event_participants, event_reviews | S | T-05 | DONE |
| B-08 | `EvidenceStorageService` (disk privat `verification`, hapus saat keputusan final) + tes | S | B-07 | DONE |
| C-03 | **(Disarankan)** Data demo Komunitas dan acara: 5 postingan, 3 acara (`pending`, `approved`, `revision_requested`), 2 laporan konten, 1 acara dengan peserta | S | B-04, B-07 | DONE* |
| B-09 | `EventService`, `StoreEventRequest`, `EventPolicy`, controller acara + tes | S | B-07, B-08 | DONE |
| B-09b | **(Wajib)** Penyelenggara dapat mengedit dan mengirim ulang acara setelah `revision_requested` (status kembali `pending`, catatan Admin terlihat) + halaman "Acara saya" (F5-A3) | S | B-09, B-11 | DONE |
| B-10 | Form dan halaman acara: daftar, detail, tombol WhatsApp (`wa.me`), peringatan dana, daftar peserta | P | B-09 | DONE |
| B-10b | **(Wajib)** View "Acara saya" dan formulir revisi | P | B-09b | DONE |
| B-11 | `EventModerationService` + antrean acara Admin (setujui/revisi/tolak, catatan) | S | B-09, T-16 | DONE |
| B-11b | **(Wajib)** Rute aman bagi Admin untuk melihat bukti pendukung: dialirkan dari disk privat lewat Policy, tanpa URL publik; tes bahwa non-admin ditolak (F7-A3) | S | B-08, B-11 | DONE |
| B-12 | Antrean laporan konten Admin (F7-A4) | S | B-05, B-11 | DONE |
| B-13 | View antrean acara dan laporan di Admin | P | B-11, B-12 | DONE |
| B-14 | Keamanan dan privasi: rate limit pelaporan/OTP, persetujuan nomor, tidak ada data pribadi di log, hak hapus akun | S | B-11 | DONE |
| B-15 | Audit aksesibilitas F4/F5, perbarui seeder demo, penyapuan refaktor kedua | S+P | B-13 | DONE |
| B-16 | Pemantapan akhir: `composer check`, CI hijau di 8.3 dan 8.5, README, **code freeze 4 Jan 23:59** | S+P | B-15 | DONE |
| B-17 | **(Opsional)** Penutupan acara otomatis: command terjadwal (`routes/console.php`) menandai `finished` setelah waktu lewat; tes | S | B-07 | DONE |
| B-18 | **(Disarankan)** Rekap metrik akhir di README: JSCPD %, PHPMD, level Larastan, Lighthouse (a11y, performa), jumlah tes | S+P | B-15 | TODO |
| S-01 | **(Wajib)** Kumpulkan tautan repositori GitHub publik lewat formulir panitia sebelum **4 Jan 2027** (konfirmasi jam batas ke narahubung). Pastikan CI hijau di PHP 8.3 dan 8.5, README lengkap, dan repo terbuka (uji dari jendela samaran) | S+P | B-16 | TODO |
| F-01 | **(Wajib)** Setelah rapor audit (5–6 Jan): triase temuan per kategori, refaktor **tanpa fitur baru** (code freeze), commit kecil, `composer check` tetap hijau; catat argumen refaktor untuk juri | S+P | S-01 | TODO |
| D-01 | **(Disarankan)** Dek presentasi 8–10 slide: masalah, solusi, arsitektur, demo singkat, hasil metrik, rencana lanjutan | S+P | B-18 | TODO |
| D-02 | **(Wajib)** Latihan demo 3× dengan pewaktu (8 menit) mengikuti `docs/DEMO-AND-INTERVIEW.md`, dan latihan bergantian 20 pertanyaan bedah kode | S+P | D-01 | TODO |
| D-03 | **(Disarankan)** Rekaman layar demo sebagai cadangan + daftar periksa lingkungan demo (pengisi daya, `migrate:fresh --seed`, akun demo, dua peramban, `MAIL_MAILER=log` dan terminal untuk OTP, koneksi cadangan) | S+P | D-02 | TODO |

**Urutan mulai Sprint 2 (hasil T-37, detail di `docs/SPRINT-1-RETRO.md`):**

1. Paralel hari pertama: S mengerjakan **B-04** lalu **B-07**; P mengerjakan **C-02** (konten bahasa isyarat, sebelum seeder B-01).
2. F4: B-01 → B-02 → B-03.
3. F5 Komunitas: B-05 (dengan rate limit pelaporan sejak awal) → B-06.
4. F5 Acara: B-08 (disk privat `verification`) → B-09 → B-11 **bersama B-11b** (rute bukti aman, tidak dipisahkan) → B-09b/B-10b → B-10.
5. Penutup: B-12/B-13 → B-14 → B-15 → B-18 → B-16 (code freeze 4 Jan). B-17 hanya bila B-15 selesai.

---

## Model Otorisasi Campuran (A-01 s.d. A-07)

| ID | Tugas | Pemilik | Bergantung | Status |
|---|---|---|---|---|
| A-01 | Audit rute dan tulis `docs/authz/ROUTE-ACCESS.md` (Langkah 1) | S | - | DONE |
| A-02 | Policy dan Gate sesuai bagian 6; hapus middleware peran dari rute baca | S | A-01 | DONE |
| A-03 | Pembatasan di query (scope kepemilikan) dan penyesuaian service untuk non-pelamar | S | A-02 | DONE |
| A-04 | Antarmuka per peran: navigasi, `@can`, pesan penjelas, `match = null` | P | A-02 | DONE |
| A-05 | Tes otorisasi (bagian 8), ganti T-25b | S | A-02, A-03 | DONE |
| A-06 | Penyelarasan dokumen (bagian 9) | S+P | A-05 | DONE |
| A-07 | Regresi: `composer check`, `npm run lint`, `npm run build`, `php artisan test`, uji manual tiap peran | S+P | A-06 | DONE* |

---
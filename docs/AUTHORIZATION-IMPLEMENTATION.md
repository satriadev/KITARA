# Tugas agen: terapkan Model Otorisasi Campuran

Berkas ini adalah **tambahan dan rencana implementasi** untuk `docs/AUTHORIZATION.md` (Model Otorisasi Campuran). Dokumen dasar itu tetap menjadi sumber untuk
prinsip dan matriks akses. Berkas ini (a) menutup celah yang belum diputuskan di sana, (b) memetakan matriks ke rute, Policy, FormRequest, dan tes,
dan (c) menjadwalkan pekerjaannya. **Jika berkas ini bertentangan dengan dokumen dasar, hentikan pekerjaan dan tanyakan.**
Jika `docs/AUTHORIZATION.md` belum ada di repo, minta pengguna menaruhnya terlebih dulu.

## 0. Cara memakai

Tempel ke Opencode:

> Kerjakan `docs/AUTHORIZATION-IMPLEMENTATION.md`. Mulai dari Langkah 1 dan **berhenti setelah Langkah 2** untuk saya setujui hasil audit dan rencananya. Jangan commit dan jangan push.

## 1. Ringkasan model

- Semua pengguna non-admin yang **login dan lolos OTP** boleh **membaca** halaman fitur umum. Peran hanya menentukan **aksi** dan **data milik**.
- Halaman publik (tanpa login) hanya yang disebut di bagian 3.1.
- Keputusan akses selalu di server (route middleware `can:` + Policy + FormRequest). Menyembunyikan tombol hanya kenyamanan antarmuka.
- Admin mengakses panel dan moderasi. Admin **tidak** otomatis boleh melakukan aksi peran lain (tanpa `Gate::before`).

## 2. Batas pekerjaan

**Boleh diubah:** `routes/*.php`, `app/Policies`, `app/Http/Requests`, `app/Http/Middleware`, controller (hanya menambah deklarasi otorisasi dan menyesuaikan data ke view; tetap tipis),
service yang terdampak (bagian 6), `app/Providers/AppServiceProvider.php` (pendaftaran Policy/Gate), view dan komponen (aksi per peran, pesan penjelas), `tests/`, dokumen.
**Dilarang:** migrasi dan skema, logika bisnis di controller/model/Blade, `Gate::before` untuk memberi admin hak penuh, menambah dependensi, menekan aturan linter.
Perubahan ini **melonggarkan** akses baca; pastikan tidak ada aksi tulis yang ikut terlonggarkan.

## 3. Keputusan tambahan (menutup celah di dokumen dasar)

Keputusan bertanda ⚠ adalah **default saya**; ubah bila Anda tidak setuju sebelum agen mulai.

### 3.1 Rute publik vs terproteksi
- **Publik (tanpa login):** beranda `/`, Tentang, Kebijakan Privasi, Syarat dan Ketentuan, registrasi, login, halaman verifikasi OTP, halaman galat.
- **Terproteksi (login + OTP):** semua yang lain, termasuk daftar dan detail lowongan, pelatihan, bahasa isyarat, Komunitas, acara, profil.
- Tamu yang membuka rute terproteksi diarahkan ke login. Pengguna login yang belum lolos OTP diarahkan ke halaman OTP. Tidak ada tampilan "baca saja" untuk tamu.
- Jadikan **daftar rute publik** satu sumber (konstanta di `tests/` atau `config/authz.php`) yang dipakai tes audit rute (bagian 8).

### 3.2 Visibilitas menurut status
| Objek | Siapa boleh melihat |
|---|---|
| Lowongan `approved` dan belum lewat tenggat | semua pengguna terverifikasi |
| Lowongan `pending`, `rejected`, `closed` | pemilik (employer) dan admin saja |
| Acara `approved` | semua pengguna terverifikasi |
| Acara `pending`, `revision_requested`, `rejected` | penyelenggara dan admin saja |
| Bukti pendukung acara | **admin saja**, lewat rute yang dilindungi Policy |
| Lamaran | pelamar pemilik lamaran dan employer pemilik lowongan (admin **tidak**) |

### 3.3 Rekomendasi dan kecocokan untuk non-pelamar
- Persentase kecocokan, "keahlian kurang", dan saran pelatihan **hanya untuk `applicant`** (butuh checklist keahlian).
- Bagi `general`, `employer`, dan `admin`: daftar lowongan tanpa lencana kecocokan, urut terbaru, tanpa filter "Hanya yang cocok". View menerima `match = null` dan menyesuaikan tampilan.
- Detail lowongan untuk non-pelamar menampilkan keahlian yang dibutuhkan apa adanya, dan satu pesan: "Hanya akun pelamar yang dapat melamar."

### 3.4 Data yang terlihat antar pengguna ⚠
- **Komunitas dan acara:** hanya nama tampilan penulis atau penyelenggara. Jangan menampilkan email, telepon, `role`, atau `disability_type`. Nomor WhatsApp penyelenggara tampil hanya pada acara `approved` (F5-A4).
- **Employer melihat pelamar:** nama, keahlian yang dicentang, pesan lamaran, tanggal, status, dan persentase kecocokan. **Bukan** `disability_type`, bio, email, atau telepon pelamar. Kontak pelamar baru terlihat ketika employer mengubah status ke `interview` atau `accepted` (⚠ keputusan produk; jika ditolak, sembunyikan kontak sepenuhnya dan sediakan jalur komunikasi lain).
- Tidak ada halaman profil publik untuk pengguna lain.

### 3.5 Respons penolakan ⚠
- Tamu: redirect ke login. Belum OTP: redirect ke OTP.
- Objek milik orang lain yang diakses lewat ID (lowongan, lamaran, acara pribadi, bukti): **404** (`Response::denyAsNotFound()` pada Policy) agar keberadaan data tidak bocor.
- Aksi yang dilarang bagi peran tertentu pada objek yang boleh dilihat (mis. non-pelamar menekan "Lamar"): **403**.
- Panel Admin oleh non-admin: **403**.

### 3.6 Peran dan penetapan peran
- Registrasi hanya boleh memilih `applicant`, `general`, `employer` (`Rule::in`). `admin` tidak pernah bisa dipilih lewat formulir.
- `role` dan setiap atribut hak akses **tidak boleh** mass-assignable dan tidak ada di form profil. Tes harus membuktikannya.
- Satu pengguna = satu peran (batasan yang diterima: seorang pelamar yang ingin menjadi relawan memakai akun terpisah).

### 3.7 Admin ⚠
Mengikuti matriks dokumen dasar: admin boleh membaca semua halaman umum, membuat postingan/komentar, melaporkan konten, dan melihat serta ikut acara. Admin **tidak** boleh melamar, membuat lowongan atau acara,
dan tidak menyimpan progres belajar. (Pertimbangkan: admin ikut acara menambah noise pada jumlah peserta; boleh dilarang bila ingin lebih bersih.)
Admin dapat menghapus konten orang lain hanya lewat aksi moderasi yang tercatat (admin, waktu, alasan).

### 3.8 Penyelenggara acara
Boleh membuat dan mengelola acara miliknya (`general`) dan melihat daftar peserta acaranya. Mengubah bidang kritis (waktu, lokasi, nomor WhatsApp) pada acara `approved` mengembalikan status ke `pending` (selaras B-09b).
Penyelenggara tidak otomatis menjadi peserta acaranya sendiri.

### 3.9 Antarmuka per peran
- Navigasi menampilkan halaman baca untuk semua, dan aksi sesuai peran lewat `@can`. Tombol yang tidak berlaku **disembunyikan dan diganti penjelasan** singkat (teks, bukan tombol `disabled` tanpa keterangan) agar tidak membingungkan pengguna pembaca layar.
- Pesan penjelas memakai `x-ui.alert variant="info"` dan bahasa Indonesia yang jelas.

## 4. Langkah 1: audit kondisi saat ini (hanya membaca)

1. Baca `docs/AUTHORIZATION.md`, `docs/ARCHITECTURE.md` §6, `docs/PRD.md`, tes otorisasi yang ada (T-25b), `AGENTS.md`.
2. Jalankan `php artisan route:list --json --except-vendor` dan baca middleware, Policy, dan `authorize()` yang berlaku sekarang.
3. Tulis `docs/authz/ROUTE-ACCESS.md`: tabel **setiap rute** (nama, URL, metode, middleware sekarang, otorisasi sekarang, akses **target** menurut matriks, perubahan yang diperlukan).
   Tandai rute yang akan **dilonggarkan**, yang **harus tetap ketat**, dan rute yang belum punya otorisasi sama sekali (temuan keamanan).
4. Daftar komponen, view, dan tes yang terdampak, serta bagian dokumen yang bertentangan (bagian 9).

## 5. Langkah 2: rencana, lalu berhenti

Keluarkan rencana: daftar Policy yang dibuat/diubah, perubahan kelompok rute, perubahan service dan view, daftar tes, dan pertanyaan terbuka (terutama butir ⚠). **Tunggu persetujuan.**

## 6. Pemetaan matriks ke implementasi

Gunakan `->can('ability', Model::class)` pada rute dan FormRequest `authorize()` agar controller tetap tipis. (Controller dasar Laravel tidak menyertakan trait `AuthorizesRequests`;
jangan menambahkannya hanya untuk ini.) **Jangan** memakai `Gate::before`.

| Matriks | Rute / middleware | Policy / ability | Catatan |
|---|---|---|---|
| Baca halaman fitur umum | `auth`, `otp.verified` tanpa middleware peran | `viewAny`/`view` mengizinkan semua pengguna terverifikasi | hapus middleware peran dari rute baca |
| Lowongan: baca | grup `auth`+`otp.verified` | `JobPolicy::viewAny` (semua), `view` (approved atau pemilik atau admin) | status menurut 3.2 |
| Lamar dan riwayat sendiri | `->can('create', [Application::class, $job])` | `ApplicationPolicy::create` (applicant, lowongan terbuka, belum melamar), `view` (pelamar pemilik) | admin, general, employer: 403 |
| Kelola lowongan sendiri | `->can('update', 'job')`, `->can('create', Job::class)` | `JobPolicy::create` (employer), `update/close` (pemilik) | pemilik lain: 404 |
| Lihat pelamar | `->can('viewApplicants', 'job')` | `JobPolicy::viewApplicants` (pemilik) | kolom data menurut 3.4 |
| Ubah status lamaran | `->can('updateStatus', 'application')` | `ApplicationPolicy::updateStatus` (employer pemilik lowongan) | |
| Pelatihan dan bahasa isyarat: baca | grup `auth`+`otp.verified` | `viewAny`/`view` untuk semua pengguna terverifikasi | konten non-pelamar tanpa saran kesenjangan |
| Simpan progres/hasil | `->can('saveProgress', Training::class)` dan `->can('submit', QuizQuestion::class)`/setara | semua non-admin | admin: 403 |
| Postingan, komentar | `->can('create', Post::class)` | `PostPolicy::create` (semua terverifikasi), `delete` (pemilik atau admin lewat jalur moderasi) | |
| Lapor konten | `->can('create', ContentReport::class)` | semua terverifikasi | |
| Acara: lihat/ikut | grup terverifikasi | `EventPolicy::view` (approved, atau pemilik, atau admin), `join` | |
| Acara: buat/kelola | `->can('create', Event::class)` | `EventPolicy::create` (general), `update` (pemilik), `viewParticipants` (pemilik) | |
| Bukti acara | rute khusus admin | `EventPolicy::viewEvidence` (admin) | bagian dari moderasi |
| Panel/moderasi Admin | `->can('access-admin')` | `Gate::define('access-admin', ...)` | satu-satunya jalur ke `/admin/*` |

Struktur rute (contoh):

```php
Route::middleware(['auth', 'otp.verified'])->group(function () {
    // halaman baca + aksi ber-Policy (->can(...)) per rute
});

Route::middleware(['auth', 'otp.verified', 'can:access-admin'])->prefix('admin')->group(function () {
    // seluruh panel dan moderasi
});
```

Layanan: `JobRecommendationService` harus menerima pengguna non-pelamar dan mengembalikan daftar **tanpa** data kecocokan (3.3). `MatchingService` tetap murni dan tidak berubah.
Query daftar milik pengguna (lowongan employer, lamaran pelamar, acara penyelenggara) harus **dibatasi di query** (scope), bukan disaring di view.

## 7. Perubahan antarmuka

- Navigasi per peran dan aksi dengan `@can`/`@cannot` (bukan `@php`). Pesan penjelas untuk aksi yang tidak berlaku (3.9).
- Daftar dan detail lowongan menangani `match = null` untuk non-pelamar.
- Halaman pelatihan dan bahasa isyarat dapat dibuka semua peran; tombol progres/kuis disembunyikan untuk admin dengan penjelasan.
- Tidak ada penambahan gaya inline atau logika di Blade.

## 8. Tes (Pest) di `tests/Feature/Authorization/`

1. **Matriks baca:** dataset peran (applicant, general, employer, admin) × rute baca utama → 200 untuk terverifikasi.
2. **Tamu dan belum OTP:** semua rute terproteksi → redirect ke login atau OTP; rute publik → 200.
3. **Aksi per peran:** hanya applicant yang bisa melamar (general, employer, admin: 403); hanya employer yang membuat lowongan; hanya general yang membuat acara; hanya admin yang menyetujui dan memoderasi.
4. **IDOR:** employer B tidak bisa melihat/mengubah lowongan atau pelamar employer A (404 dan `assertDontSee` data pelamar); pengguna tidak bisa membaca lamaran atau progres pengguna lain; non-pemilik tidak bisa mengelola acara; bukti acara hanya admin.
5. **Visibilitas status:** lowongan/acara non-`approved` tidak muncul bagi non-pemilik dan non-admin (daftar dan akses langsung).
6. **Kebocoran data:** HTML Komunitas dan acara tidak memuat email, telepon, atau `disability_type` pengguna lain; tampilan employer atas pelamar mengikuti 3.4.
7. **Penetapan peran:** registrasi dengan `role=admin` ditolak (422); pembaruan profil tidak dapat mengubah `role`.
8. **Audit rute (penjaga permanen):** tes yang mengiterasi `Route::getRoutes()` dan memastikan setiap rute bernama di luar daftar publik (3.1) memakai middleware autentikasi, dan setiap rute di prefiks `admin` memakai `can:access-admin`. Tes ini mencegah rute baru lolos tanpa perlindungan.
9. **Non-pelamar:** daftar lowongan untuk employer/general tidak memuat persentase kecocokan; detail menampilkan pesan "Hanya akun pelamar yang dapat melamar."

Perbarui dan ganti tes T-25b lama. Tes tidak boleh bergantung pada urutan atau data seeder yang berubah; gunakan factory.

## 9. Penyelarasan dokumen (wajib, bagian dari tugas)

- `docs/ARCHITECTURE.md` §6: ganti matriks dengan versi campuran (rujuk `docs/AUTHORIZATION.md`).
- `docs/PRD.md` §2 (tabel peran) dan kriteria yang membatasi per peran: F3 (kini terbaca semua peran), F4-A4 (kini semua peran), F2-A3/A5 (kecocokan hanya applicant), F5-A5 (peserta semua peran terverifikasi).
- `docs/TASKS.md`: ganti T-25b; tambahkan tugas pada bagian 10.
- `docs/design/SCREENS.md`: kolom Peran setiap layar; `docs/DESIGN-BRIEF`/Figma: navigasi per peran dan keadaan "bukan peran Anda".
- `docs/DEMO-AND-INTERVIEW.md`: kini satu akun mana pun bisa menjelajahi halaman umum; sesuaikan skrip demo dan akun demo.
- Laporan proposal tidak perlu diubah (persona dan kontrak fitur tidak membatasi baca).

## 10. Tugas untuk `docs/TASKS.md`

| ID | Tugas | Pemilik | Bergantung | Status |
|---|---|---|---|---|
| A-01 | Audit rute dan tulis `docs/authz/ROUTE-ACCESS.md` (Langkah 1) | S | - | TODO |
| A-02 | Policy dan Gate sesuai bagian 6; hapus middleware peran dari rute baca | S | A-01 | TODO |
| A-03 | Pembatasan di query (scope kepemilikan) dan penyesuaian service untuk non-pelamar | S | A-02 | TODO |
| A-04 | Antarmuka per peran: navigasi, `@can`, pesan penjelas, `match = null` | P | A-02 | TODO |
| A-05 | Tes otorisasi (bagian 8), ganti T-25b | S | A-02, A-03 | TODO |
| A-06 | Penyelarasan dokumen (bagian 9) | S+P | A-05 | TODO |
| A-07 | Regresi: `composer check`, `php artisan test`, uji manual tiap peran di peramban terpisah | S+P | A-06 | TODO |

## 11. Definisi selesai

- [ ] Setiap rute di `ROUTE-ACCESS.md` punya akses target dan sudah sesuai kode
- [ ] Tidak ada aksi tulis yang terlonggarkan; tes IDOR dan tes audit rute hijau
- [ ] Tanpa `Gate::before`, tanpa middleware peran pada rute baca, tanpa logika otorisasi di Blade selain `@can`
- [ ] `composer check`, `npm run lint`, `npm run build`, `php artisan test` hijau; `guard.php` hijau
- [ ] Dokumen pada bagian 9 sudah selaras
- [ ] Setiap peran diuji manual: bisa membaca halaman umum, tidak melihat aksi yang tidak berlaku, dan melihat penjelasan yang jelas

## 12. Laporan akhir agen

Ringkasan dalam bahasa Indonesia: rute yang dilonggarkan dan yang tetap ketat, Policy yang berubah, temuan keamanan dari audit (rute tanpa otorisasi), keputusan ⚠ yang diterapkan,
hasil perintah pemeriksaan, dan hal yang harus diperiksa manusia. Jangan commit dan jangan push.

# Tugas agen: halaman Tentang (`/tentang`)

Terkait: F1-A8, T-12c, U-04. Berkas ini adalah **spesifikasi lengkap** satu layar. Baca seluruhnya sebelum menulis kode.

## 0. Cara memakai

Tempel ke Opencode:

> Kerjakan `docs/design/ABOUT-PAGE.md`. Mulai dari Langkah 1 dan **berhenti setelah Langkah 2** untuk saya setujui rencananya. Jangan commit dan jangan push.

Jika ada desain Figma untuk layar ini (frame `SCR-xx`), desain itu menang untuk visual; berkas ini menang untuk **isi, struktur, batasan teknis, dan aksesibilitas**. Jika bertentangan, hentikan dan tanyakan.

## 1. Tujuan dan pembaca

Halaman publik yang menjawab tiga pertanyaan: **Apa itu KITARA? Mengapa bisa dipercaya? Siapa dan bagaimana ia dibuat?** Pembacanya:
1. Calon pengguna (pelamar, pemberi kerja, relawan): perlu memahami manfaat, aksesibilitas, dan keamanan data.
2. Juri dan peninjau teknis: perlu melihat alur arsitektur, tumpukan teknologi, dan batas kualitas kode dalam sekitar 30 detik.
Halaman ini juga menjadi tempat **kredit** (font, ikon, gambar, sumber rujukan) yang ditautkan dari footer.

**Batas:** halaman statis. Tanpa query database, tanpa formulir, tanpa fitur atau rute baru selain `about` (`GET /tentang`).
**Boleh diubah:** `routes/` (hanya menambah rute `about` bila belum ada), controller tipis `AboutController` (invokable), `resources/views`, `resources/css`, `resources/js/alpine`, `lang/id/about.php`, `config/about.php`, `tests/`, dokumen.
**Dilarang:** `app/Services`, `app/Models`, migrasi, menambah dependensi, logika di Blade.
Halaman ini **publik**: dapat dibuka tamu dan pengguna yang sudah login dari peran mana pun, **tanpa pengalihan** (berbeda dari beranda).

## 2. Langkah 1: temukan kondisi saat ini (hanya membaca)

1. Baca `AGENTS.md`, `docs/DESIGN.md`, `docs/PRD.md` (F1-A8, F6), `docs/AUTHORIZATION.md`, `docs/design/NAVIGATION-REDESIGN.md`, `docs/design/WELCOME-REDESIGN.md` (bila ada), `docs/content/`, `docs/ASSETS.md` (bila ada), `README.md`.
2. Periksa apakah rute dan view Tentang sudah ada, layout dan footer yang dipakai, serta komponen yang bisa dipakai ulang (`x-home.section`, `x-home.feature-card`, `x-ui.*`, `x-brand.logo`). **Pakai ulang** pembungkus bagian yang sudah ada (ganti namanya menjadi generik seperti `x-layout.section` bila perlu) alih-alih membuat yang baru.
3. Periksa `config/showcase.php` (status fitur `ready`/`soon`) karena bagian "Yang kami bangun" memakai data yang sama.
4. Cek nama rute yang akan ditautkan (`register`, `login`, Kebijakan Privasi, Syarat dan Ketentuan). **Jangan menebak.**

## 3. Langkah 2: rencana, lalu berhenti

Keluarkan rencana: berkas yang dibuat/diubah, komponen yang dipakai ulang dan yang baru, isi setiap bagian yang belum bisa diisi (butir ⚠ pada bagian 7), dan pertanyaan terbuka. **Tunggu persetujuan.**

## 4. Struktur halaman (urut dari atas)

Satu `h1`; tiap bagian `h2` dengan `id`. Di bawah `h1` ada daftar isi **"Isi halaman"** (`<nav aria-label="Isi halaman">`) berisi tautan jangkar ke semua bagian.
Teks di bawah adalah **usulan isi**; simpan di `lang/id/about.php`, bukan di Blade.

| # | `id` | Bagian | Isi singkat |
|---|---|---|---|
| 1 | `tentang` | Pengantar | Apa itu KITARA, arti nama, satu tautan "Lompat ke bagian teknis" |
| 2 | `latar-belakang` | Latar belakang | Masalah dan sumbernya |
| 3 | `yang-kami-bangun` | Yang kami bangun | Empat pilar dengan status jujur |
| 4 | `nilai` | Nilai kami | Empat prinsip |
| 5 | `aksesibilitas` | Komitmen aksesibilitas | Target, fitur, batas yang diketahui, cara melapor |
| 6 | `kepercayaan` | Kepercayaan dan privasi | Verifikasi, dana, data pribadi |
| 7 | `tim` | Tim | Pembuat, konteks karya, catatan versi demo |
| 8 | `teknis` | Di balik layar | Alur permintaan, tumpukan teknologi, batas kualitas |
| 9 | `kredit` | Kredit dan sumber | Font, ikon, gambar, rujukan |
| 10 | `kontak` | Kontak dan umpan balik | Email dan cara melapor kendala |

Di akhir halaman: tombol "Daftar gratis" dan "Masuk" (bila belum login).

### Isi per bagian

**1. Pengantar** (h1: "Tentang KITARA")
"KITARA (Kita Setara) adalah platform kerja inklusif yang mempertemukan penyandang disabilitas dengan lowongan, pelatihan, dan komunitas yang setara.
Kami percaya seseorang dinilai dari keahliannya, bukan keterbatasannya."
Tautan teks: "Lompat ke bagian teknis" (`#teknis`).

**2. Latar belakang** (h2: "Mengapa KITARA ada")
"Undang-Undang Nomor 8 Tahun 2016 menjamin hak penyandang disabilitas untuk memperoleh pekerjaan tanpa diskriminasi. Kenyataannya, dari sekitar 17 juta penyandang disabilitas usia produktif,
sekitar 45 persen yang bekerja dan sebagian besar berada di sektor nonformal. Proses rekrutmen yang belum aksesibel dan minimnya informasi persiapan kerja menjadi hambatan.
KITARA dirancang untuk menurunkan hambatan itu."
Tautkan sumber ke Daftar Pustaka laporan [1], [2], [3] (lihat bagian Kredit). Tautan eksternal tidak membuka tab baru; bila perlu, beri teks "(situs eksternal)".

**3. Yang kami bangun** (h2: "Yang kami bangun")
Empat kartu, memakai **data dan komponen yang sama dengan beranda** (`config('showcase.features')`): Lowongan berbobot keahlian, Pelatihan dan analisis kesenjangan, Bahasa isyarat dan kuis, Komunitas dan acara inklusif.
Kartu `status = soon` menampilkan lencana "Segera" dan **tanpa tautan**. Jangan menyebut fitur yang belum ada sebagai tersedia.

**4. Nilai** (h2: "Nilai kami"), daftar empat butir:
- **Keahlian lebih dulu:** kecocokan dihitung dari keahlian, bukan jabatan atau pengalaman formal.
- **Aksesibilitas sejak awal:** dirancang untuk teks besar, kontras tinggi, keyboard, dan pembaca layar.
- **Transparan:** akomodasi kerja tertulis pada setiap lowongan, status lamaran bisa dilacak, acara diverifikasi Admin.
- **Menghormati privasi:** data seperlunya, persetujuan eksplisit, dokumen verifikasi dihapus setelah keputusan.

**5. Komitmen aksesibilitas** (h2: "Komitmen aksesibilitas")
- Paragraf: "Kami menargetkan kesesuaian dengan WCAG 2.2 level AA. Yang sudah tersedia: ukuran teks tiga tingkat, mode kontras tinggi, fitur Bacakan, navigasi penuh dengan keyboard, dan font Atkinson Hyperlegible yang dirancang untuk keterbacaan."
- Subjudul (`h3`) **"Batas yang kami ketahui"**: daftar dari `config('about.known_limitations')` (bagian 6). Bagian ini **jujur dan boleh kosong**; bila kosong, sembunyikan subjudulnya.
- Paragraf penutup: "Menemukan kendala? Beri tahu kami lewat [Kontak](#kontak)."

**6. Kepercayaan dan privasi** (h2: "Kepercayaan dan privasi"), daftar tiga butir. **Hanya yang benar pada kode saat ini.**
- "Lowongan dan acara diperiksa Admin sebelum tampil."
- "KITARA tidak memproses dana. Kontribusi dikoordinasikan langsung dengan penyelenggara yang terverifikasi."
- "Data pribadi dilindungi sesuai UU Nomor 27 Tahun 2022. Dokumen verifikasi disimpan privat dan dihapus setelah keputusan."
Tautan: Kebijakan Privasi dan Syarat dan Ketentuan.

**7. Tim** (h2: "Tim di balik KITARA")
- Teks: "KITARA dibuat oleh Tim Banzaii sebagai karya Lomba Clean Code INFORMIND FEST Vol. II (subtema SOCIOTECH)."
- Anggota (dari `config('about.team')`): nama dan peran (I Putu Satria Mahatama, Backend dan Arsitektur; I Komang Putra Mahardika, Frontend dan Pengujian). **Tanpa foto** kecuali ada persetujuan tertulis dan berkas siap; tanpa nomor telepon atau email pribadi.
- Institusi dari `config('about.institution')`; **sembunyikan bila kosong** (jangan menulis institusi yang belum dipastikan).
- **Catatan versi demo** (`x-ui.alert variant="info"`), tampil bila `config('about.demo_notice')` bernilai `true`: "Ini versi demo. Lowongan, acara, dan postingan yang tampil adalah data contoh."

**8. Di balik layar** (h2: "Di balik layar")
- **Alur permintaan** sebagai daftar bernomor (`<ol>`, bukan gambar): Rute → Middleware (auth, OTP, Policy) → FormRequest (validasi) → Controller tipis → Service (logika bisnis) → Model (relasi, scope) → View Blade + Komponen.
  Tiap langkah punya satu kalimat penjelasan. Komponen `x-about.flow`.
- **Tumpukan teknologi**: tabel dengan `<caption>` dan `<th scope>`:

| Lapisan | Teknologi |
|---|---|
| Bahasa | PHP 8.5 (kode kompatibel PHP ≥ 8.3) |
| Kerangka | Laravel 13 (arsitektur MVC berlapis service) |
| Tampilan | Blade Components, Tailwind CSS 4.3, Alpine.js 3 |
| Basis data | MySQL 9.7 LTS (tes memakai SQLite) |
| Build | Vite 8, Node.js 24 LTS |
| Kualitas kode | Pint, Larastan (level 6), PHPMD, Pest 4, ESLint, JSCPD |
| CI | GitHub Actions (PHP 8.3 dan 8.5) |

- **Batas kualitas yang ditegakkan di CI** (tulis sebagai *ambang batas*, **bukan hasil ukur**, agar tidak basi): method ≤ 25 baris, kompleksitas siklomatik ≤ 10, nesting ≤ 3, duplikasi < 5%, tanpa penekan linter.
  Angka hasil ukur hanya boleh ditampilkan bila dibaca dari sumber yang selalu terbarui; jika tidak, letakkan di `README.md`.
- **Tautan repositori**: tampil hanya bila `config('about.repo_url')` terisi (repo publik).
Versi dan ambang ada di `config/about.php`; perbarui bila stack berubah.

**9. Kredit dan sumber** (h2: "Kredit dan sumber"), daftar dari `config('about.credits')`:
- **Font:** Atkinson Hyperlegible (Braille Institute), lisensi SIL Open Font License.
- **Ikon:** Heroicons, lisensi MIT.
- **Gambar:** satu baris per gambar: judul, pembuat, sumber (URL), lisensi (diambil dari `docs/ASSETS.md`).
- **Bahasa isyarat:** kredit video dan rujukan materi (bila ada).
- **Sumber rujukan:** UU Nomor 8 Tahun 2016; BPS dilaporkan Liputan6 (15 Des 2025); Kemnaker dilaporkan Katadata (22 Mei 2025); W3C WCAG 2; Laravel Documentation; UU Nomor 27 Tahun 2022. Gunakan URL yang sama dengan Daftar Pustaka laporan.
- **Ucapan terima kasih** (opsional, `config('about.acknowledgements')`): isi hanya bila benar dan sudah disepakati pihak yang disebut.
Footer "Kredit gambar" menaut ke `/tentang#kredit`.

**10. Kontak dan umpan balik** (h2: "Kontak dan umpan balik")
"Punya pertanyaan, saran, atau menemukan kendala aksesibilitas? Tulis kepada kami." Tautan `mailto:` dari `config('about.contact_email')`. **Bagian ini disembunyikan seluruhnya bila email belum diisi**, dan tautan "Kontak" di bagian 5 ikut disembunyikan.
Tanpa formulir kontak (akan menjadi fitur baru).

## 5. Komponen

Pakai ulang sebelum membuat. Komponen baru yang wajar:

| Komponen | Fungsi |
|---|---|
| `x-about.toc` | Daftar isi halaman (`nav aria-label="Isi halaman"`, daftar tautan jangkar) |
| `x-about.value` | Satu butir nilai (judul tebal + kalimat) |
| `x-about.team-member` | Nama + peran |
| `x-about.flow` | Daftar bernomor alur permintaan |
| `x-about.tech-table` | Tabel tumpukan teknologi dengan `caption` |
| `x-about.credit-list` | Daftar kredit dengan kelompok |
Aturan: tanpa `@php`, `style=`, event inline; satu tanggung jawab per komponen; berkas Blade ≤ 150 baris; ikon lewat `<x-heroicon-o-... aria-hidden="true">`; tanpa menyalin markup dari beranda.

## 6. Data dan teks

Teks di `lang/id/about.php`; data di `config/about.php`. **Jangan mengarang nilai**; kosongkan bila belum diketahui. Bentuk:

```php
<?php // config/about.php

declare(strict_types=1);

return [
    'demo_notice' => true,
    'institution' => null,          // ⚠ isi sesuai laporan; null = disembunyikan
    'contact_email' => null,        // ⚠ alamat tim; null = bagian Kontak disembunyikan
    'repo_url' => null,             // ⚠ URL repositori publik; null = tautan disembunyikan
    'team' => [
        ['name' => 'I Putu Satria Mahatama', 'role' => 'Backend dan Arsitektur'],
        ['name' => 'I Komang Putra Mahardika', 'role' => 'Frontend dan Pengujian'],
    ],
    'known_limitations' => [
        // ⚠ sesuaikan dengan kenyataan saat rilis, contoh:
        'Materi bahasa isyarat disusun dari sumber publik dan belum ditinjau penutur Tuli.',
    ],
    'tech' => [
        ['layer' => 'Bahasa', 'value' => 'PHP 8.5 (kode kompatibel PHP 8.3 ke atas)'],
        // ... lihat tabel bagian 4
    ],
    'quality_limits' => [
        'method_lines' => 25,
        'cyclomatic' => 10,
        'nesting' => 3,
        'duplication_percent' => 5,
    ],
    'credits' => [
        'fonts' => [['name' => 'Atkinson Hyperlegible', 'author' => 'Braille Institute', 'license' => 'SIL OFL 1.1']],
        'icons' => [['name' => 'Heroicons', 'author' => 'Tailwind Labs', 'license' => 'MIT']],
        'images' => [],             // diisi dari docs/ASSETS.md
        'references' => [],         // judul + URL sama dengan Daftar Pustaka laporan
    ],
    'acknowledgements' => [],
];
```

## 7. Butir ⚠ yang perlu keputusan manusia (jangan diisi sendiri oleh agen)

1. Institusi tim, alamat email kontak, dan URL repositori publik.
2. Daftar "batas yang diketahui" dan apakah catatan versi demo tetap ditampilkan.
3. Ada atau tidaknya ucapan terima kasih/kemitraan yang boleh disebut (jangan menyiratkan dukungan dari Gerkatin, Pusbisindo, atau pihak lain tanpa izin).
4. Foto tim (default: tidak ada).
Bila belum diketahui, biarkan `null`/kosong; view **menyembunyikan** bagian terkait dan agen melaporkannya.

## 8. Aksesibilitas (wajib)

- Satu `h1`; hierarki `h2`/`h3` berurutan; landmark `header`, `main#main-content`, `footer`; tautan "Lewati ke konten utama" dari layout.
- Daftar isi dan semua jangkar berfungsi dengan keyboard; `scroll-padding-top` dari `theme.css` mencegah judul tertutup header.
- Tabel memakai `<caption>` dan `<th scope>`; daftar memakai `<ul>`/`<ol>`; tautan berteks bermakna (bukan "klik di sini"). Tautan eksternal memakai `rel="noopener noreferrer"`.
- Ikon dekoratif `aria-hidden="true"`; informasi tidak hanya lewat warna.
- Lebar baris paragraf `max-w-prose`; tata letak tetap utuh pada teks 125% dan mode kontras tinggi; tanpa teks di atas gambar.
- Kontras hanya memakai pasangan lulus di `docs/DESIGN.md` bagian 3.

## 9. Aturan visual dan performa

- Token semantik saja (`bg-surface`, `text-ink`, `bg-brand`, ...). Bagian bergantian `bg-surface` dan `bg-surface-alt`. Oranye logo hanya dekoratif.
- Kolom tunggal dengan lebar baca nyaman; pada `lg` daftar isi boleh menjadi kolom samping **tanpa** `position: sticky` yang menutupi konten pada teks besar (atau biarkan di atas).
- Tanpa foto wajib. Bila ada gambar: format WebP, `width` dan `height`, `loading="lazy"`.
- Tanpa permintaan jaringan eksternal; font hasil build Vite. Target Lighthouse (mobile): Accessibility ≥ 90 (usahakan 95), Performance ≥ 85.

## 10. Tes (Pest) di `tests/Feature/AboutTest.php`

1. Tamu dan setiap peran yang login membuka `/tentang`: status 200, **tanpa pengalihan**.
2. Tepat satu `<h1`, dan setiap `id` bagian pada bagian 4 ada di halaman; tautan di daftar isi menuju `id` yang ada.
3. Tanpa query database (`DB::enableQueryLog()` lalu log kosong; sesuaikan driver sesi pada tes bila perlu).
4. Bagian Kontak dan tautan "Kontak" tersembunyi bila `contact_email` kosong; tampil dengan `mailto:` bila terisi.
5. Nama anggota tim tampil; institusi tersembunyi bila kosong; catatan demo tampil hanya bila `demo_notice` true.
6. Kartu fitur `soon` tidak punya tautan, dan kartu `ready` menaut ke rute yang ada (`Route::has`).
7. Tabel teknologi punya `<caption>`; tautan eksternal memuat `rel="noopener noreferrer"`.
8. Footer memuat tautan "Kredit gambar" ke `/tentang#kredit`.

## 11. Urutan kerja

1. Langkah 1 dan 2. **Berhenti untuk persetujuan.**
2. Siapkan `lang/id/about.php` dan `config/about.php` (nilai ⚠ dibiarkan kosong).
3. Rute dan `AboutController` invokable (tipis, hanya `return view('about')`).
4. Komponen `x-about.*`, lalu bagian 1 sampai 10.
5. Tautkan footer "Kredit gambar" dan butir "Tentang" di navigasi (bagi tamu: lihat `NAVIGATION-REDESIGN.md`).
6. Tes (bagian 10), lalu `composer check`, `npm run lint`, `npm run build`, `php artisan test` sampai hijau tanpa menekan aturan.
7. Perbarui `docs/PRD.md` (F1-A8), `docs/design/SCREENS.md` (bila ada), dan status di `docs/TASKS.md`.

## 12. Definisi selesai

- [ ] Semua bagian tampil sesuai bagian 4; bagian yang datanya kosong tersembunyi rapi
- [ ] Tidak ada klaim yang tidak benar pada kode atau kenyataan (fitur `soon`, kemitraan, angka ukur)
- [ ] Tanpa `@php`, `style=`, event inline; `php scripts/guard.php` hijau; JSCPD < 5%
- [ ] Tanpa query database; `/tentang` publik tanpa pengalihan
- [ ] Diperiksa pada 360, 768, 1280 px, teks "Sangat besar", dan kontras tinggi; keyboard saja
- [ ] Lighthouse sesuai target; `composer check`, lint, build, dan tes hijau
- [ ] Butir ⚠ dilaporkan, bukan diisi sendiri

## 13. Laporan akhir agen

Ringkasan Indonesia: berkas yang berubah, komponen dipakai ulang vs baru, bagian yang **disembunyikan karena data kosong**, butir ⚠ yang perlu saya isi, hasil perintah pemeriksaan, dan hal yang harus dilihat manusia secara visual. Jangan commit dan jangan push.

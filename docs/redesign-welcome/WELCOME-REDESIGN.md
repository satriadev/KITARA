# Tugas agen: redesain halaman Beranda (welcome) KITARA

Terkait: F1-A7, T-12b, U-04. Berkas ini adalah **spesifikasi lengkap** untuk satu layar. Baca seluruhnya sebelum menulis kode.

## 0. Cara memakai

Tempel ke Opencode:

> Kerjakan `docs/design/WELCOME-REDESIGN.md`. Mulai dari Langkah 1 dan **berhenti setelah Langkah 2** untuk saya setujui rencananya. Jangan commit dan jangan push.

Jika ada desain Figma untuk layar ini (frame `SCR-xx`), **desain itu menang untuk urusan visual** (tata letak, ukuran, jarak). Dokumen ini menang untuk
**isi, struktur bagian, batasan teknis, dan aksesibilitas**. Jika keduanya bertentangan, hentikan pekerjaan dan tanyakan.

## 1. Tujuan dan batas

**Tujuan.** Beranda tamu yang menjadi "peta produk" statis: dalam 60-90 detik gulir, juri memahami masalah, solusi, dan seluruh fitur KITARA, lalu
masuk ke demo langsung. Beranda **membawa pesan dan bukti**, bukan menjalankan fitur.

**Boleh diubah:** `resources/views` (view beranda dan komponen `x-home.*`), `resources/css`, `resources/js/alpine`, `public/images`, `lang/id/home.php`, `config/showcase.php`, `tests/`, dan dokumen.

**Dilarang diubah:** `routes/` (kecuali rute beranda **sudah ada** dan hanya perlu diarahkan ke view yang benar), `app/Services`, `app/Models`, migrasi,
controller selain `HomeController` (tipis, tanpa logika dan tanpa query). Tidak menambah dependensi. Tidak menambah fitur atau rute baru.

**Pengguna yang sudah login** tidak melihat beranda tamu (dialihkan sesuai peran; lihat T-13b). Jangan mengubah perilaku itu. Jika pengalihan belum ada, catat saja.

## 2. Langkah 1: temukan kondisi saat ini (hanya membaca)

1. Baca `AGENTS.md`, `docs/DESIGN.md`, `docs/PRD.md` (F1-A7, F6), `docs/design/SCREENS.md` dan `COMPONENTS.md` bila ada, `resources/css/theme.css`.
2. Temukan rute `/`, controller, dan view beranda saat ini; daftar komponen Blade yang ada (`x-ui.*`, `x-job.*`, `x-a11y.*`, `x-brand.*`, `x-layout.*`).
3. Pastikan nama rute yang akan ditautkan benar-benar ada: `register`, `login`, dan halaman Tentang/Kebijakan Privasi/Syarat bila sudah dibuat. **Jangan menebak nama rute.**
4. Periksa fitur mana yang **sudah ada dan berjalan** (F2, F3, F4, F5, F6, F7) lewat rute dan view. Hasilnya menentukan status kartu `ready` atau `soon` pada bagian Fitur.
5. Periksa bagaimana state aksesibilitas (ukuran teks, kontras tinggi) dan fitur "Bacakan" diimplementasikan, supaya bagian 6 tidak menduplikasi logika.

## 3. Langkah 2: tulis rencana, lalu berhenti

Keluarkan rencana singkat: berkas yang dibuat atau diubah, daftar komponen baru, status tiap kartu fitur beserta alasannya, pilihan untuk bagian aksesibilitas,
dan pertanyaan terbuka. **Tunggu persetujuan.**

## 4. Struktur halaman (urut dari atas)

Satu `h1` pada hero; tiap bagian berikutnya `h2` dengan `id` untuk tautan jangkar. Pembungkus tiap bagian adalah `<section aria-labelledby="...">`.
Teks di tabel adalah **usulan isi**; simpan di `lang/id/home.php` (lihat bagian 6), bukan di Blade.

| # | `id` | Isi | Latar (token) |
|---|---|---|---|
| 1 | `hero` | h1 + subjudul + 2 tombol + pratinjau kartu kecocokan | `bg-brand-soft` atau `bg-surface` |
| 2 | `masalah` | 3 angka dengan sumber | `bg-surface` |
| 3 | `cara-kerja` | 3 langkah bernomor | `bg-surface-alt` |
| 4 | `fitur` | Kartu fitur (F2-F7) | `bg-surface` |
| 5 | `aksesibilitas` | Kontrol aksesibilitas yang bisa dicoba + contoh "Bacakan" | `bg-surface-alt` |
| 6 | `peran` | 3 kartu peran dengan tombol daftar | `bg-surface` |
| 7 | `kepercayaan` | 3 butir kepercayaan | `bg-surface-alt` |
| 8 | `mulai` | Ajakan akhir (dua tombol) | `bg-brand text-on-brand` dengan `data-surface="brand"` pada wadahnya |

### Isi per bagian

**1. Hero**
- h1: "Kerja sesuai keahlian, bukan keterbatasan."
- Subjudul: "KITARA mempertemukan penyandang disabilitas dengan lowongan, pelatihan, dan komunitas yang setara."
- Tombol utama: "Daftar gratis" (`register`). Tombol sekunder: "Masuk" (`login`). Tautan teks: "Lihat cara kerja" (`#cara-kerja`).
- Pratinjau (statis, dari `config('showcase.preview')`): kartu lowongan contoh dengan lencana **Kecocokan 57%**, daftar "Sudah cocok" (Excel, Desain dasar),
  "Perlu dilatih" (Komunikasi tulis) dengan tautan teks ke pelatihan yang disarankan, dan label akomodasi (Jam kerja fleksibel, Komunikasi tertulis).
  Beri keterangan kecil di bawahnya: "Contoh tampilan. Data fiktif."
- Pratinjau **tidak interaktif** (bukan tautan, tanpa tombol palsu) dan `aria-hidden` **tidak boleh** dipakai bila isinya bermakna: beri `figure` dengan `figcaption`.

**2. Masalah** (h2: "Mengapa KITARA ada")
Tiga angka, masing-masing dengan teks pendek dan sumber kecil (tanpa membandingkan angka yang indikatornya berbeda):
- "±17 juta" penyandang disabilitas usia produktif di Indonesia.
- "±45%" di antaranya bekerja, sebagian besar di sektor nonformal. Sumber: BPS, dilaporkan Liputan6 (15 Des 2025).
- "944" tenaga kerja penyandang disabilitas terserap di 16 provinsi pada 2024. Sumber: Kemnaker, dilaporkan Katadata (22 Mei 2025).
Tautkan sumber ke URL yang ada di Daftar Pustaka laporan [2] dan [3]. Tautan eksternal memakai `rel="noopener noreferrer"` dan teks yang jelas (bukan "klik di sini").

**3. Cara kerja** (h2: "Tiga langkah menuju pekerjaan yang cocok")
Daftar bernomor (`<ol>`):
1. "Isi keahlian Anda": "Centang keahlian dari daftar. Tidak perlu CV yang rumit."
2. "Lihat kecocokan": "Setiap lowongan menampilkan persentase kecocokan, keahlian yang sudah cocok, dan yang masih kurang."
3. "Latih, lalu lamar": "Keahlian yang kurang langsung terhubung ke modul pelatihan. Setelah siap, lamar dan pantau statusnya."

**4. Fitur** (h2: "Satu tempat untuk bekerja, belajar, dan terhubung")
Kartu (ikon Heroicons outline, judul, satu kalimat, tautan opsional). Kartu dengan `status = soon` **tidak punya tautan**, menampilkan lencana "Segera", dan tidak boleh tampil bila fitur belum ada sama sekali **dan** belum akan dikerjakan.
| Kunci | Ikon | Judul | Kalimat |
|---|---|---|---|
| `jobs` | `briefcase` | Lowongan berbobot keahlian | "Cocokkan keahlian wajib dan pelengkap, lengkap dengan label akomodasi kerja." |
| `training` | `academic-cap` | Pelatihan dan analisis kesenjangan | "Tahu keahlian apa yang kurang, lalu latihan dengan modul yang tepat." |
| `sign` | `hand-raised` | Bahasa isyarat dan kuis | "Belajar BISINDO bertahap dengan transkrip teks dan kuis." |
| `community` | `user-group` | Komunitas dan acara inklusif | "Berbagi cerita dan ikut acara yang dibuat relawan dan diverifikasi Admin." |
| `a11y` | `eye` | Aksesibilitas | "Teks besar, kontras tinggi, dan fitur Bacakan di halaman penting." |
| `admin` | `shield-check` | Diverifikasi Admin | "Lowongan dan acara diperiksa sebelum tampil." |

**5. Coba aksesibilitas** (h2: "Sesuaikan tampilan sesuai kebutuhan Anda")
- Teks pengantar: "Coba sekarang, tanpa perlu akun."
- Kontrol: **Ukuran teks** (Normal, Besar, Sangat besar) dan **Kontras tinggi** (aktif/nonaktif). Perubahan berlaku seketika pada seluruh halaman dan tersimpan.
- Contoh paragraf: "KITARA membantu Anda menemukan pekerjaan sesuai keahlian." dengan tombol **Bacakan** dan **Berhenti**. Tampilkan pesan jelas bila peramban tidak mendukung suara.
- **Jangan menduplikasi logika.** Pakai ulang `Alpine.data('accessibilityPanel')` dan `speech`. Bila panel melayang yang ada tidak bisa dipakai dua kali,
  refaktor ke `Alpine.store('a11y')` yang dipakai bersama, di `resources/js/alpine/`. Dua kontrol harus selalu sinkron.

**6. Peran** (h2: "Untuk siapa KITARA?")
Tiga kartu, masing-masing satu tombol "Daftar" ke rute `register` (tanpa mengubah formulir pendaftaran atau controller):
- **Pelamar:** "Cari lowongan, latihan kerja, belajar bahasa isyarat, dan bergabung di komunitas."
- **Pemberi kerja:** "Pasang lowongan dengan akomodasi yang jelas dan lihat pelamar paling cocok lebih dulu."
- **Relawan:** "Selenggarakan acara untuk penyandang disabilitas, diverifikasi Admin." (beri lencana "Segera" bila F5 belum berjalan)

**7. Kepercayaan** (h2: "Dibangun dengan hati-hati")
- "Lowongan dan acara diperiksa Admin sebelum tampil."
- "KITARA tidak memproses dana. Kontribusi dikoordinasikan langsung dengan penyelenggara yang terverifikasi."
- "Data pribadi dilindungi sesuai UU 27/2022. Dokumen verifikasi disimpan privat dan dihapus setelah keputusan."
Hanya tampilkan butir yang **benar pada kode saat ini**; hapus butir yang fiturnya belum ada.

**8. Ajakan akhir** (h2: "Mulai dari keahlian yang sudah Anda punya")
Dua tombol: "Daftar gratis" dan "Masuk". Tombol pada latar biru memakai varian yang kontrasnya lulus (lihat `docs/DESIGN.md`, mis. tombol putih atau kuning dengan teks gelap).

Footer memakai komponen layout yang ada (Tentang, Kebijakan Privasi, Syarat dan Ketentuan, kredit gambar).

## 5. Komponen

Buat sesedikit mungkin dan jangan menyalin markup. Pakai komponen yang ada (`x-ui.button`, `x-ui.badge`, `x-ui.card`, `x-ui.alert`, `x-a11y.*`, `x-brand.logo`) sebelum membuat yang baru.

| Komponen baru | Fungsi |
|---|---|
| `x-home.hero` | Hero dan slot pratinjau |
| `x-home.match-preview` | Pratinjau kartu kecocokan (presentasional, props dari config; menyusun `x-ui.card`, `x-ui.badge`, `x-job.match-badge` bila ada) |
| `x-home.stat` | Satu angka + keterangan + sumber |
| `x-home.step` | Satu langkah bernomor |
| `x-home.feature-card` | Kartu fitur (`status` = `ready` atau `soon`) |
| `x-home.role-card` | Kartu peran |
| `x-home.section` | Pembungkus bagian (`id`, `heading`, `variant` latar) agar markup bagian tidak berulang |

Aturan: tanpa `@php`, tanpa `style=` dan event inline, ikon lewat `<x-heroicon-o-... aria-hidden="true">`, satu tanggung jawab per komponen, file Blade ≤ 150 baris.

## 6. Data dan teks

Teks ada di `lang/id/home.php`, struktur dan data contoh di `config/showcase.php`. Contoh bentuk:

```php
<?php // config/showcase.php

declare(strict_types=1);

return [
    'preview' => [
        'job_title' => 'Staf Administrasi Data',
        'employer' => 'Toko Maju Bersama (contoh)',
        'location' => 'Bandung · Hibrida',
        'requirements' => [
            ['name' => 'Excel', 'type' => 'required'],
            ['name' => 'Komunikasi tulis', 'type' => 'required'],
            ['name' => 'Desain dasar', 'type' => 'optional'],
        ],
        'applicant_skills' => ['Excel', 'Desain dasar'],
        'match_percentage' => 57,
        'matched_skills' => ['Excel', 'Desain dasar'],
        'missing_skills' => ['Komunikasi tulis'],
        'accommodations' => ['Jam kerja fleksibel', 'Komunikasi tertulis'],
        'suggested_training' => 'Komunikasi Tulis di Tempat Kerja',
    ],
    'features' => [
        ['key' => 'jobs', 'icon' => 'briefcase', 'status' => 'ready'],
        ['key' => 'training', 'icon' => 'academic-cap', 'status' => 'ready'],
        ['key' => 'sign', 'icon' => 'hand-raised', 'status' => 'soon'],
        ['key' => 'community', 'icon' => 'user-group', 'status' => 'soon'],
        ['key' => 'a11y', 'icon' => 'eye', 'status' => 'ready'],
        ['key' => 'admin', 'icon' => 'shield-check', 'status' => 'ready'],
    ],
    'sources' => [
        'workforce' => ['label' => 'BPS, dilaporkan Liputan6 (15 Des 2025)', 'url' => 'ISI DARI DAFTAR PUSTAKA [2]'],
        'absorbed' => ['label' => 'Kemnaker, dilaporkan Katadata (22 Mei 2025)', 'url' => 'ISI DARI DAFTAR PUSTAKA [3]'],
    ],
];
```

`status` fitur **harus** disesuaikan dengan kenyataan di kode (hasil Langkah 1), jangan diisi sesuai contoh. Teks dalam `lang/id/home.php` dikelompokkan
`home.hero.*`, `home.problem.*`, `home.steps.*`, `home.features.{key}.title|description`, `home.accessibility.*`, `home.roles.*`, `home.trust.*`, `home.cta.*`.
Beranda **tidak** melakukan query ke database.

## 7. Aturan visual

- Token semantik saja (`bg-surface`, `text-ink`, `bg-brand`, ...). **Tanpa heks bebas** dan tanpa warna bawaan Tailwind. Oranye logo hanya dekoratif.
- Wadah `mx-auto max-w-6xl px-4 sm:px-6`, jarak bagian `py-12 md:py-16`. Hero dua kolom pada `lg`, satu kolom di bawahnya (pratinjau di bawah teks).
- Judul: h1 `text-3xl md:text-4xl font-bold`, h2 `text-2xl font-bold`. Paragraf `max-w-prose`. Rata kiri.
- Kartu `rounded-lg border border-line bg-surface`; jangan hanya mengandalkan bayangan.
- Tombol minimal 44 px, fokus terlihat; pada latar biru wadah diberi `data-surface="brand"`.
- Foto: maksimal 1-3 dan hanya bila disediakan (`x-ui.photo`), tanpa teks di atas foto. Tanpa foto pun halaman harus utuh.
- Tanpa animasi selain transisi warna pendek. Hormati `prefers-reduced-motion`.
- Mode kontras tinggi dan ukuran teks "Sangat besar" tidak boleh merusak tata letak (tanpa teks terpotong atau tumpang tindih).

## 8. Aksesibilitas (wajib)

- Satu `h1`, hierarki `h2`/`h3` berurutan, landmark `header`, `main#main-content`, `footer`, serta tautan "Lewati ke konten utama" (dari layout).
- Daftar langkah memakai `<ol>`, kartu fitur memakai `<ul>`/`<li>`. Tautan berteks bermakna. Tombol dan tautan tidak berlabel ganda.
- Ikon dekoratif `aria-hidden="true"`; informasi tidak hanya lewat warna (lencana selalu bertulis).
- Urutan fokus mengikuti urutan visual; semua kontrol bisa dioperasikan keyboard, termasuk kontrol aksesibilitas dan Bacakan.
- Perubahan ukuran teks atau kontras diumumkan lewat label tombol yang berubah (`aria-pressed`), bukan hanya visual.
- Kontras hanya memakai pasangan yang lulus di `docs/DESIGN.md` bagian 3.

## 9. Performa

- Tanpa permintaan jaringan eksternal (kecuali tautan sumber yang diklik pengguna). Font latin 400/700 saja, hasil build Vite.
- Pratinjau dan ikon dirender sebagai HTML/SVG dari paket, bukan gambar besar.
- Bila ada foto hero: WebP ≤ 150 KB, `width` dan `height` tertulis, `fetchpriority="high"`, tanpa `loading="lazy"`; foto lain `loading="lazy"`.
- Target Lighthouse (mobile): Accessibility ≥ 90 (usahakan 95), Performance ≥ 85, Best Practices ≥ 90.

## 10. Tes (Pest) di `tests/Feature/HomeTest.php`

1. Tamu mengakses `/`: status 200, melihat teks h1 dan tautan ke `register` dan `login`.
2. Halaman memuat **tepat satu** `<h1` dan memuat `<main id="main-content"`.
3. Tanpa query database untuk tamu (`DB::enableQueryLog()` lalu `expect(DB::getQueryLog())->toBeEmpty()`); jika sesi memakai driver database, sesuaikan driver sesi pada tes.
4. Setiap kartu berstatus `ready` memiliki tautan ke rute yang ada (`Route::has(...)`), dan kartu `soon` tidak memiliki tautan.
5. Pengguna yang sudah login dialihkan dari `/` (hanya jika pengalihan T-13b sudah ada).
6. **Konsistensi pratinjau:** persentase di `config('showcase.preview.match_percentage')` sama dengan hasil `MatchingService` untuk `requirements` dan `applicant_skills` pada config:

```php
it('keeps the showcase match percentage consistent with MatchingService', function () {
    $preview = config('showcase.preview');
    $names = array_column($preview['requirements'], 'name');
    $requirements = array_map(
        fn (array $item, int $id) => new SkillRequirement($id, SkillType::from($item['type'])),
        $preview['requirements'],
        array_keys($names),
    );
    $applicantIds = array_keys(array_intersect($names, $preview['applicant_skills']));

    $result = (new MatchingService(requiredWeight: 3, optionalWeight: 1))->score($applicantIds, $requirements);

    expect($result->percentage)->toBe($preview['match_percentage']);
});
```
Sesuaikan namespace `SkillRequirement`, `SkillType`, `MatchingService` dengan kode yang ada.

## 11. Urutan kerja

1. Langkah 1 dan 2 (temukan dan rencana). **Berhenti untuk persetujuan.**
2. Siapkan `lang/id/home.php` dan `config/showcase.php`.
3. Buat komponen `x-home.*` satu per satu, mulai dari `x-home.section`, lalu bagian 1 sampai 8.
4. Rakit view beranda dan `HomeController` tipis.
5. Bagian aksesibilitas (bagian 5), termasuk refaktor store bila perlu.
6. Tes (bagian 10).
7. Jalankan `composer check`, `npm run lint`, `npm run build`, `php artisan test`. Perbaiki sampai hijau tanpa menekan aturan.
8. Perbarui `docs/PRD.md` (F1-A7), `docs/design/SCREENS.md` bila ada, dan status di `docs/TASKS.md`.

## 12. Definisi selesai

- [ ] Semua bagian 1-8 tampil; kartu fitur dan peran sesuai kenyataan kode
- [ ] Tanpa `@php`, `style=`, event inline; `php scripts/guard.php` hijau
- [ ] `composer check`, lint, build, dan tes hijau; JSCPD < 5% (tidak ada markup yang disalin)
- [ ] Beranda tanpa query database
- [ ] Diperiksa pada 360, 768, 1280 px, teks "Sangat besar", dan kontras tinggi
- [ ] Lighthouse sesuai target pada bagian 9
- [ ] Keyboard saja: seluruh halaman bisa dijelajahi dan kontrol aksesibilitas berfungsi

## 13. Laporan akhir agen

Tulis ringkasan dalam bahasa Indonesia: berkas yang berubah, keputusan desain, status tiap kartu fitur beserta alasannya, hasil perintah pemeriksaan,
perbedaan terhadap desain Figma (jika ada), dan **hal yang harus dilihat manusia secara visual**. Jangan commit dan jangan push.

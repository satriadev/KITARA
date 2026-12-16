# DESIGN KITARA (sistem desain)

Sumber kebenaran visual: `resources/css/app.css` (token) dan Blade Components. Dokumen ini menjelaskan keputusan di baliknya.
Semua rasio kontras di bawah dihitung dengan rumus luminansi relatif WCAG 2.x dari nilai heks aktual, bukan perkiraan.

## 1. Identitas dari logo

Warna diambil langsung dari logo dan ornamen sampul laporan KITARA:

| Warna | Heks | Peran di UI |
|---|---|---|
| Biru | `#28469E` | **Primer**: tombol utama, tautan, navigasi aktif, identitas |
| Kuning | `#FFC700` | **Aksen**: lencana, sorotan, cincin fokus di atas latar biru |
| Emas | `#F5A220` | Dekoratif (ilustrasi, ornamen) |
| Oranye | `#F27533` | Dekoratif (ilustrasi, garis, ikon besar) |

Aturan penting dari hasil pengukuran:
- **Biru #28469E** berkontras 8,54:1 di atas putih, jadi aman untuk teks, tautan, dan tombol berteks putih.
- **Kuning #FFC700** hanya boleh menjadi *latar* dengan teks gelap (9,46:1). Jangan dipakai sebagai warna teks di atas putih.
- **Oranye #F27533** gagal dengan teks putih (2,85:1). Pakai hanya sebagai elemen dekoratif; bila harus ada teks di atasnya, gunakan `neutral-900` (5,19:1). Untuk teks beroranye gunakan `orange-700`/`orange-800`, bukan oranye logo.

## 2. Token warna

Palet bawaan Tailwind dinonaktifkan (`--color-*: initial`), sehingga hanya warna di bawah yang tersedia. Skala dibuat di ruang OKLCH dari warna jangkar logo
(biru jangkar di langkah 700, kuning di 400, oranye di 500).

**Primary (biru)**

| 50 | 100 | 200 | 300 | 400 | 500 | 600 | 700 | 800 | 900 | 950 |
|---|---|---|---|---|---|---|---|---|---|---|
| `#f3f7ff` | `#ceddfe` | `#a8c3ff` | `#83a8ff` | `#688eec` | `#5175d2` | `#3c5db8` | `#28469e` | `#19348a` | `#0c2077` | `#061556` |

**Yellow (aksen logo)**

| 50 | 100 | 200 | 300 | 400 | 500 | 600 | 700 | 800 | 900 | 950 |
|---|---|---|---|---|---|---|---|---|---|---|
| `#fff6e2` | `#ffebbc` | `#fee098` | `#fed467` | `#ffc700` | `#d6a816` | `#b08a13` | `#8c6c06` | `#695003` | `#483601` | `#291e01` |

**Orange (dekoratif)**

| 50 | 100 | 200 | 300 | 400 | 500 | 600 | 700 | 800 | 900 | 950 |
|---|---|---|---|---|---|---|---|---|---|---|
| `#fff4f0` | `#ffdccd` | `#ffc3a9` | `#fea982` | `#fe8c55` | `#f27533` | `#d25802` | `#a6470d` | `#813301` | `#5b2201` | `#381201` |

**Neutral**

| 50 | 100 | 200 | 300 | 400 | 500 | 600 | 700 | 800 | 900 | 950 |
|---|---|---|---|---|---|---|---|---|---|---|
| `#f3f7ff` | `#e8f0ff` | `#dce3f2` | `#c5ccdb` | `#a6acbb` | `#878e9c` | `#6a707d` | `#515763` | `#393e4a` | `#222833` | `#121721` |

**Success**

| 50 | 100 | 200 | 300 | 400 | 500 | 600 | 700 | 800 | 900 | 950 |
|---|---|---|---|---|---|---|---|---|---|---|
| `#e5ffea` | `#c1efcc` | `#9adfac` | `#6fd08c` | `#5abb79` | `#44a665` | `#2d9252` | `#0c7e40` | `#085f2f` | `#05421f` | `#022710` |

**Warning**

| 50 | 100 | 200 | 300 | 400 | 500 | 600 | 700 | 800 | 900 | 950 |
|---|---|---|---|---|---|---|---|---|---|---|
| `#fff5e9` | `#fee1b9` | `#fecc83` | `#fcb542` | `#eba52d` | `#da950b` | `#b47a0d` | `#906104` | `#6c4803` | `#4b3102` | `#2d1b00` |

**Danger**

| 50 | 100 | 200 | 300 | 400 | 500 | 600 | 700 | 800 | 900 | 950 |
|---|---|---|---|---|---|---|---|---|---|---|
| `#fff4f3` | `#fed5d0` | `#fdb5ac` | `#fe9286` | `#fc6a5f` | `#e74f46` | `#cf3732` | `#b7191c` | `#8f090f` | `#680006` | `#420103` |

### Token semantik (yang dipakai komponen)

Komponen **tidak** memakai angka palet langsung (`bg-primary-700`), melainkan token semantik agar mode kontras tinggi bekerja otomatis.

| Utilitas Tailwind | Arti | Nilai normal |
|---|---|---|
| `bg-surface`, `bg-surface-alt`, `bg-surface-sunken` | Latar halaman, kartu/seksi, area cekung | putih, neutral-50, neutral-100 |
| `text-ink`, `text-ink-muted` | Teks utama, teks sekunder | neutral-900, neutral-600 |
| `border-line`, `border-line-strong` | Pemisah dekoratif, batas kontrol formulir | neutral-300, neutral-500 |
| `bg-brand text-on-brand`, `hover:bg-brand-hover`, `bg-brand-soft` | Aksi utama, tautan (`text-brand`) | primary-700 / 800 / 50 |
| `bg-accent text-on-accent` | Aksen kuning | yellow-400, neutral-900 |
| `bg-danger`, `hover:bg-danger-hover` | Aksi merusak | danger-700 / 800 |
| `bg-{success\|warning\|danger\|info}-surface text-…-ink border-…-line text-…-icon` | Alert dan status | lihat tabel kontras |

## 3. Kontras terverifikasi

Batas: teks ≥ 4,5:1 (AA), komponen/ikon bermakna ≥ 3:1, mode kontras tinggi ≥ 7:1 (AAA).

| Kelompok | Pasangan | Latar depan | Latar belakang | Rasio | Syarat | Status |
|---|---|---|---|---|---|---|
| Teks | ink (neutral-900) di surface putih | `#222833` | `#ffffff` | 14.8:1 | ≥ 4.5:1 | Lulus |
| Teks | ink di surface-alt (neutral-50) | `#222833` | `#f3f7ff` | 13.78:1 | ≥ 4.5:1 | Lulus |
| Teks | ink-muted (neutral-600) di putih | `#6a707d` | `#ffffff` | 4.97:1 | ≥ 4.5:1 | Lulus |
| Teks | ink-muted (neutral-600) di surface-alt | `#6a707d` | `#f3f7ff` | 4.63:1 | ≥ 4.5:1 | Lulus |
| Teks | Tautan/brand (primary-700) di putih | `#28469e` | `#ffffff` | 8.54:1 | ≥ 4.5:1 | Lulus |
| Teks | Tautan/brand (primary-700) di surface-alt | `#28469e` | `#f3f7ff` | 7.95:1 | ≥ 4.5:1 | Lulus |
| Tombol | Primer: putih di primary-700 | `#ffffff` | `#28469e` | 8.54:1 | ≥ 4.5:1 | Lulus |
| Tombol | Primer hover: putih di primary-800 | `#ffffff` | `#19348a` | 11.06:1 | ≥ 4.5:1 | Lulus |
| Tombol | Sekunder: primary-700 di putih | `#28469e` | `#ffffff` | 8.54:1 | ≥ 4.5:1 | Lulus |
| Tombol | Sekunder hover: primary-800 di primary-50 | `#19348a` | `#f3f7ff` | 10.3:1 | ≥ 4.5:1 | Lulus |
| Tombol | Bahaya: putih di danger-700 | `#ffffff` | `#b7191c` | 6.63:1 | ≥ 4.5:1 | Lulus |
| Tombol | Bahaya hover: putih di danger-800 | `#ffffff` | `#8f090f` | 9.49:1 | ≥ 4.5:1 | Lulus |
| Tombol | Aksen: neutral-900 di kuning logo (#ffc700) | `#222833` | `#ffc700` | 9.46:1 | ≥ 4.5:1 | Lulus |
| Tombol | Nonaktif: neutral-700 di neutral-200 | `#515763` | `#dce3f2` | 5.64:1 | ≥ 4.5:1 | Lulus |
| Status | Sukses: success-800 di success-50 | `#085f2f` | `#e5ffea` | 7.37:1 | ≥ 4.5:1 | Lulus |
| Status | Peringatan: warning-900 di warning-100 | `#4b3102` | `#fee1b9` | 9.59:1 | ≥ 4.5:1 | Lulus |
| Status | Galat: danger-800 di danger-50 | `#8f090f` | `#fff4f3` | 8.8:1 | ≥ 4.5:1 | Lulus |
| Status | Info: primary-800 di primary-50 | `#19348a` | `#f3f7ff` | 10.3:1 | ≥ 4.5:1 | Lulus |
| Status | Teks galat di bawah input: danger-700 di putih | `#b7191c` | `#ffffff` | 6.63:1 | ≥ 4.5:1 | Lulus |
| Lencana | Lencana aksen: primary-950 di kuning (#ffc700) | `#061556` | `#ffc700` | 10.74:1 | ≥ 4.5:1 | Lulus |
| Lencana | Lencana netral: neutral-800 di neutral-100 | `#393e4a` | `#e8f0ff` | 9.35:1 | ≥ 4.5:1 | Lulus |
| Lencana | Lencana oranye: orange-900 di orange-100 | `#5b2201` | `#ffdccd` | 9.78:1 | ≥ 4.5:1 | Lulus |
| Dekoratif | Oranye logo (#f27533): neutral-900 di atasnya | `#222833` | `#f27533` | 5.19:1 | ≥ 4.5:1 | Lulus |
| Dekoratif | Oranye logo (#f27533): putih di atasnya (DILARANG) | `#ffffff` | `#f27533` | 2.85:1 | ≥ 4.5:1 | Dilarang |
| Non-teks | Batas input line-strong (neutral-500) di putih | `#878e9c` | `#ffffff` | 3.29:1 | ≥ 3.0:1 | Lulus |
| Non-teks | Batas input line-strong di surface-alt | `#878e9c` | `#f3f7ff` | 3.07:1 | ≥ 3.0:1 | Lulus |
| Non-teks | Cincin fokus primary-700 di putih | `#28469e` | `#ffffff` | 8.54:1 | ≥ 3.0:1 | Lulus |
| Non-teks | Cincin fokus kuning di latar primary-800 | `#ffc700` | `#19348a` | 7.07:1 | ≥ 3.0:1 | Lulus |
| Non-teks | Ikon sukses success-700 di putih | `#0c7e40` | `#ffffff` | 5.15:1 | ≥ 3.0:1 | Lulus |
| Kontras tinggi | Hitam di putih | `#000000` | `#ffffff` | 21.0:1 | ≥ 7.0:1 | Lulus |
| Kontras tinggi | Tombol primer: putih di primary-900 | `#ffffff` | `#0c2077` | 14.11:1 | ≥ 7.0:1 | Lulus |
| Kontras tinggi | Tautan primary-900 di putih | `#0c2077` | `#ffffff` | 14.11:1 | ≥ 7.0:1 | Lulus |

Catatan: batas input memakai `line-strong` (neutral-500, 3,29:1) bukan `line`, karena batas kontrol wajib ≥ 3:1 (WCAG 1.4.11).
Warna **tidak** boleh menjadi satu-satunya penanda: galat selalu disertai ikon dan teks, status wajib berlabel.

## 4. Tipografi

- **Atkinson Hyperlegible** (Braille Institute, lisensi OFL), dirancang untuk keterbacaan penyandang low vision. Cocok dengan misi KITARA.
  Dipasang dari npm (`@fontsource/atkinson-hyperlegible`) sehingga di-*host* sendiri: tanpa CDN pihak ketiga, tetap jalan saat demo luring.
  Hanya bobot 400 dan 700, subset latin (cukup untuk bahasa Indonesia).
- Satu keluarga huruf untuk judul dan isi; cadangan: font sistem.
- Skala (memakai utilitas Tailwind, semua dalam `rem` agar ikut pengaturan ukuran teks):

| Peran | Kelas | Ukuran | Catatan |
|---|---|---|---|
| Teks isi | `text-base` | 1rem | `leading-relaxed` (1,6) |
| Teks kecil | `text-sm` | 0,875rem | batas terkecil; jangan lebih kecil |
| Judul halaman (h1) | `text-3xl font-bold` | 1,875rem | satu per halaman |
| Judul seksi (h2) | `text-2xl font-bold` | 1,5rem | |
| Sub-judul (h3) | `text-xl font-bold` | 1,25rem | |
| Label formulir | `text-base font-bold` | 1rem | selalu terlihat, bukan placeholder |

- Panjang baris paragraf maksimal `max-w-prose` (±65 karakter). Rata kiri, tanpa justify.
- Ukuran teks pengguna (F6-A1): `data-text-size` = `md` (100%), `lg` (112,5%), `xl` (125%) pada `<html>`.

## 5. Bentuk, jarak, interaksi

- Radius: `rounded-lg` untuk kontrol dan kartu, `rounded-full` untuk lencana. Bayangan secukupnya (`shadow-sm`); jangan mengandalkan bayangan sebagai satu-satunya pemisah.
- Target sentuh minimal 44×44 px (`min-h-11 min-w-11`), jarak antar target ≥ 8 px.
- Fokus: cincin 3 px `--focus` dengan offset 2 px; di wadah `data-surface="brand"` berubah kuning. Tidak boleh `outline-none` tanpa pengganti.
- Gerak: hanya transisi warna/opasitas pendek; `prefers-reduced-motion` dihormati.
- Keadaan hover tidak boleh menjadi satu-satunya penanda (selalu ada fokus dan label).

## 6. Mode tampilan

- **Kontras tinggi** (`data-contrast="high"`): hitam di atas putih, batas hitam 2 px, tautan selalu bergaris bawah, fokus hitam, biru tua untuk aksi (≥ 14:1).
- **Ukuran teks**: tiga tingkat di atas.
- **Mode gelap: tidak dibuat.** Arsitektur dan laporan hanya menjanjikan kontras tinggi (F6). Token semantik membuat mode gelap mungkin ditambah nanti, tetapi jangan dikerjakan sebelum inti selesai.
- Keduanya disimpan di `localStorage` dan diterapkan sebagai atribut `<html>` oleh `Alpine.data('accessibilityPanel')`.

## 7. Ikon

Keputusan: **`blade-ui-kit/blade-heroicons`** (MIT), gaya outline: `<x-heroicon-o-check class="size-5" aria-hidden="true" />`.

- Mengapa paket, bukan salin SVG: SVG inline yang disalin ke `resources/views` masuk hitungan duplikasi JSCPD dan menambah file; paket merender dari `vendor/` (tidak dipindai).
- Ikon dekoratif `aria-hidden="true"`; ikon yang berdiri sendiri wajib `aria-label` atau teks tersembunyi (`sr-only`).
- Ukuran: `size-5` (di dalam teks/tombol), `size-6` (judul/empty state).
- Perlu persetujuan dependensi sesuai `AGENTS.md` (sudah disetujui di dokumen ini, lihat bagian 10). Pastikan `composer require blade-ui-kit/blade-heroicons` berhasil di Laravel 13; paket ini memakai Blade Icons.

## 8. Figma dan katalog komponen

Tidak ada Figma. Sumber kebenaran adalah `app.css` + Blade Components. Gantinya, buat halaman **`/styleguide`** (hanya `APP_ENV=local`, rute di `routes/web.php`
dibungkus `if (app()->isLocal())`) yang menampilkan palet, tipografi, dan setiap komponen dalam semua varian dan keadaan. Halaman ini menjadi katalog hidup,
alat uji visual, dan bahan latihan demo. Tambahkan juga ke Lighthouse sebagai halaman uji. Jika di kemudian hari ingin Figma, samakan nama variabelnya dengan token pada bagian 2.

## 9. Spesifikasi komponen (T-07, T-08)

Prinsip DRY: **`x-form.field`** membungkus label, petunjuk, dan galat sekali saja; `x-ui.input|textarea|select|checkbox-group` hanya menggambar kontrolnya.

| Komponen | Props / slot | Varian & keadaan | Aturan aksesibilitas |
|---|---|---|---|
| `x-form.field` | `name`, `label`, `hint?` | galat otomatis dari `$errors->first($name)` | `<label for>` selalu; `hint` dan galat diberi `id` (`{name}-hint`, `{name}-error`); kontrol menerima `aria-describedby` berisi id yang ada dan `aria-invalid="true"` saat galat; field wajib ditandai dengan menulis "(wajib)" pada teks label (bukan hanya tanda bintang) — tidak ada prop boolean `required` karena PHPMD melarangnya pada konstruktor; galat = ikon + teks (bukan warna saja) |
| `x-ui.input` | `name`, `type`, `value` (default `old()`), `autocomplete?` | normal, fokus, galat, nonaktif (`disabled`) | batas `line-strong`; `autocomplete` untuk email/sandi; tinggi min 44 px |
| `x-ui.textarea` | `name`, `rows`, `maxlength?` | seperti input | hitung karakter lewat `aria-live="polite"` bila `maxlength` |
| `x-ui.select` | `name`, `options` (array), `placeholder?` | seperti input | `<select>` native (aksesibel secara bawaan) |
| `x-ui.checkbox-group` | `name`, `legend`, `options`, `selected` | normal, galat | `<fieldset>` + `<legend>`; tiap opsi `<label>` terhubung; galat grup di bawah fieldset |
| `x-ui.button` | `variant` (`primary`, `secondary`, `danger`, `ghost`), `size` (`md`, `lg`), `type`, `href?` | normal, hover, fokus, `disabled` | dengan `href` dirender `<a>`; nonaktif memakai atribut `disabled` (tombol) atau `aria-disabled="true"` + tanpa `href` (tautan); label teks wajib, ikon opsional (`aria-hidden`) |
| `x-ui.alert` | `variant` (`success`, `info`, `warning`, `danger`), `title?` | 4 varian | `role="status"` untuk success/info, `role="alert"` untuk warning/danger; ikon + judul + isi; tidak hilang otomatis |
| `x-ui.badge` | `variant` (`neutral`, `brand`, `accent`, `success`, `warning`, `danger`) | 6 varian | teks selalu ada (tidak hanya warna); kontras sesuai tabel |
| `x-ui.card` | slot `header?`, `footer?`; `as` (`div`/`article`/`section`) | normal | gunakan heading di dalam kartu bila berdiri sendiri |
| `x-ui.modal` | `id`, `title` | tertutup/terbuka | memakai elemen native `<dialog>` + `Alpine.data('modal')` (`showModal()`/`close()`): jebakan fokus dan Esc ditangani peramban, tanpa dependensi tambahan; judul dihubungkan lewat `aria-labelledby`; fokus kembali ke pemicu |
| `x-ui.empty-state` | `icon?`, `title`, slot isi, slot `action?` | - | judul memakai heading yang sesuai hierarki |
| `x-form.errors` | otomatis dari `$errors` | tersembunyi bila tanpa galat | ringkasan galat di atas formulir: `role="alert"`, `tabindex="-1"` dan difokuskan saat halaman dimuat; tiap butir adalah tautan ke `#id` kontrol |

Pengikatan galat (contoh kontrak di `x-form.field`):

```blade
@props(['name', 'label', 'hint' => null, 'required' => false])
{-- id kontrol = $name; hint = "$name-hint"; galat = "$name-error" --}
```
Detail implementasi (menghitung `aria-describedby`) ditaruh pada satu kelas `View Component` PHP atau `@aware`, bukan di tiap kontrol, agar tidak duplikat.

### `x-layout.app` (T-07)

- `<html lang="id" data-text-size="md" data-contrast="normal">` (nilai awal dari preferensi tersimpan diterapkan oleh `accessibilityPanel` saat dimuat).
- Urutan: `x-a11y.skip-link` (menuju `#main-content`) → `<header>` (logo KITARA, `<nav aria-label="Utama">`, `aria-current="page"` pada tautan aktif, menu seluler lewat `Alpine.data('dropdown')` dengan `aria-expanded`) → area flash (`x-ui.alert`, `aria-live`) → `<main id="main-content" tabindex="-1">` → `<footer>`.
- Header: latar putih dengan garis bawah `border-line`. Footer: `bg-neutral-900 text-white`; karena latarnya gelap, tandai wadahnya `data-surface="brand"` agar cincin fokus berubah kuning.
- Logo: taruh berkas logo KITARA di `public/images/` (SVG lebih baik) dengan `alt="KITARA"`; favicon dari ikon "K".
- Satu `<h1>` per halaman, dipasok oleh tiap view (bukan layout).

## 10. Keputusan dan perubahan yang perlu Anda terapkan

Tambahkan ke daftar dependensi disetujui pada `AGENTS.md`:

- composer (dev tidak perlu, dipakai di runtime): `blade-ui-kit/blade-heroicons`
- npm: `@fontsource/atkinson-hyperlegible`

Bersihkan `package.json`: hapus dependensi ganjil lalu pastikan build tetap hijau.

```
npm uninstall alpine js
npm i @fontsource/atkinson-hyperlegible
composer require blade-ui-kit/blade-heroicons
npm run build
```

Pecah tugas agar lebih cepat (perbarui `docs/TASKS.md`):

| ID | Tugas | Pemilik |
|---|---|---|
| T-07a | Token di `app.css`, impor font, bersihkan `package.json`, halaman `/styleguide` kosong | P |
| T-07b | `x-layout.app` + `x-a11y.skip-link` + area flash + logo | P |
| T-08a | `x-form.field`, `x-ui.input`, `textarea`, `select`, `checkbox-group`, `x-form.errors` | P |
| T-08b | `x-ui.button`, `alert`, `badge`, `card` | P |
| T-08c | `x-ui.modal` (`<dialog>`), `empty-state`, lengkapi `/styleguide` | P |
| T-09 | `accessibilityPanel` (ukuran teks + kontras tinggi + localStorage) | P |

## 11. Yang tetap perlu keputusan/pemeriksaan manual

- **Lihat langsung di layar.** Kontras sudah dihitung, tetapi keserasian visual (proporsi, kerapatan) perlu dinilai mata; sesuaikan skala hanya dengan menjalankan ulang pengecekan kontras.
- **Verifikasi independen:** tempel pasangan penting ke WebAIM Contrast Checker untuk memastikan.
- **Berkas logo:** belum ada berkas logo terpisah di materi yang saya terima (hanya di PDF); siapkan SVG/PNG latar transparan.
- **Uji pembaca layar** (NVDA/VoiceOver) pada formulir login dan formulir lowongan sebelum 4 Jan.

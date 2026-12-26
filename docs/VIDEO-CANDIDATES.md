# Kandidat video YouTube untuk materi bahasa isyarat (C-02)

**Status: kandidat, belum diverifikasi.** YouTube memblokir pengambilan halaman otomatis dari lingkungan saya (halaman captcha dan batas laju),
jadi saya hanya bisa memastikan judul dan deskripsi dari hasil pencarian. **Kanal, durasi, siapa pembawa acara, ketersediaan teks, dan
apakah video boleh disematkan harus Anda cek sendiri** sebelum dipasang. Tautan di bawah **sengaja belum dimasukkan** ke `sign_lessons.php`.

## 1. Kandidat per materi

| # | Materi | Kandidat | Yang terkonfirmasi dari pencarian | Perlu dicek |
|---|---|---|---|---|
| 1 | Mengenal SIBI dan BISINDO | `https://www.youtube.com/watch?v=bEwC4D18vdA` ("[Tutorial] Abjad dalam Bisindo dan SIBI") | Membandingkan abjad BISINDO dan SIBI; sekitar 2021 | Kanal dan pembawa (Tuli atau bukan), akurasi, bisa disematkan |
| 2 | Etika berkomunikasi dengan teman Tuli | **Tidak ditemukan** | - | Biarkan `video_url = null` (teks sudah lengkap) |
| 3 | Abjad jari dan mengeja nama | **Utama:** `https://www.youtube.com/watch?v=AZ8pT075NFI` ("Belajar Bahasa Isyarat (Perkenalan Dasar Abjad & Jari)") | Dibuat haiDokter **bersama GERKATIN dan PUSBISINDO**; terkait Hari Tuli Nasional; sekitar 2017-2018 | Bisa disematkan; isyarat bisa berbeda dari penggunaan sekarang |
| 3 | (alternatif) | `https://www.youtube.com/watch?v=HMdsgt8XbsY` ("Huruf Abjad Bahasa Isyarat Indonesia") | Seri #BelajarBahasaIsyarat; menyebut abjad dipakai untuk menyebut nama; sekitar 2020 | Kanal dan pembawa |
| 4 | Salam dan ungkapan sehari-hari | **Utama:** `https://www.youtube.com/watch?v=2sx_2jCwVv0` ("Bisindo - Nama Kamu Siapa?") | "Belajar bisindo gratis" oleh **DPC Gerkatin Kab. Magelang**; sekitar 2017 | Bisa disematkan; variasi daerah (Magelang) |
| 4 | (alternatif) | `https://www.youtube.com/watch?v=NaafQwd0XEY` ("Kalimat Sehari-hari dalam BISINDO part 1") | Sapaan hingga percakapan sederhana; sekitar awal 2025 | Kanal dan pembawa |
| 4 | (kosakata tambahan) | `https://www.youtube.com/watch?v=mJvS1Geo6gc` ("Belajar Bahasa Isyarat Part 2: Angka, Hari, Hubungan Manusia & Keluarga") | haiDokter bersama GERKATIN dan PUSBISINDO; sekitar 2017 | Bisa disematkan |
| 5 | Bahasa isyarat di tempat kerja | **Tidak ditemukan** | - | Biarkan `null`; lihat bagian 3 |
| 6 | Bekerja dengan JBI | **Tidak ditemukan** | - | Biarkan `null` |
| 7 | Tempat kerja inklusif | **Tidak ditemukan** | - | Biarkan `null` |

Kandidat lain yang saya temukan tetapi **tidak saya sarankan** sebagai video utama:
- `98qP-m8kLR4` ("Kosa Kata BISINDO", kanal LP2M Sumbar, September 2025): kanal ini unit lembaga, belum jelas apakah pembawanya penutur Tuli.
- `1WsLO12KHyE` (peragaan abjad A-Z, tampaknya tugas mahasiswa): kualitas tidak terjamin.
- `IEGdc-INVco` (video pembukaan situs Pusbisindo): promosi, bukan materi pelajaran.
- `HrZRylIFL2s` (liputan acara Hari Bahasa Isyarat Internasional): berita, bukan materi pelajaran.

## 2. Sumber resmi yang lebih aman (cek dulu)

- **pusbisindo.org**: di menu situs terdapat *Kamus video Bisindo*, *Video cerita anak berisyarat*, dan *Literasi Bahasa Isyarat*. Hubungi cabang Pusbisindo setempat
  untuk izin menyematkan atau menautkan. Ini jalur paling sah.
- **Amanda Farliany**, kreator YouTube Tuli yang mengajar BISINDO (dikonfirmasi oleh blog resmi YouTube dan penelitian komunikasi). Kanalnya dirujuk di sebuah skripsi UGM (2019):
  `https://www.youtube.com/channel/UC7AjKSPU849kEDdOTf9c9eQ`. Verifikasi dulu bahwa itu kanal yang aktif dan benar.
- **Gerkatin**: hubungi DPD atau DPC setempat untuk izin dan video resmi.

## 3. Jika tidak ada video yang cocok

- Biarkan `video_url = null` dan **jangan memaksa**. Halaman tetap berguna dengan transkrip dan kuis. Materi 2, 5, 6, dan 7 memang lebih bersifat konsep, etika, dan konteks kerja, sehingga teks sudah memadai.
- Tambahkan di akhir transkrip satu baris "Belajar lebih lanjut" yang menaut ke halaman resmi Pusbisindo (kelas, kamus video) alih-alih menyematkan video yang tidak jelas.
- Seperti catatan komunitas: belajar BISINDO sebaiknya langsung dari penutur Tuli. Video melengkapi, tidak menggantikan.

## 4. Daftar periksa per video (isi sebelum memasang)

- [ ] Judul dan kanal sesuai, kanal jelas pemiliknya (komunitas Tuli, Pusbisindo, Gerkatin, atau pembawa Tuli)
- [ ] Pembawa acara penutur Tuli atau diperagakan bersama penutur Tuli
- [ ] Menyajikan **BISINDO** (bukan hanya SIBI), kecuali materi 1 yang memang membandingkan
- [ ] Ada teks/subtitle atau narasi untuk penonton dengar, dan isyarat terlihat jelas (cahaya, latar, ukuran)
- [ ] Penyematan diizinkan (tombol Bagikan > Sematkan tersedia) atau ada izin tertulis dari pemilik
- [ ] Durasi wajar (≤ 10 menit) dan tahun rilis tidak terlalu tua; catat jika ada variasi daerah
- [ ] Dicatat di `docs/ASSETS.md`: judul, kanal, URL, tanggal cek, status izin
- [ ] Transkrip video ditulis dan ditambahkan pada `transcript` materi terkait

## 5. Cara memasang (setelah diverifikasi)

Di `database/seeders/data/sign_lessons.php`, ganti `'video_url' => null` pada materi terkait, contoh:

```php
'video_url' => 'https://www.youtube.com/watch?v=AZ8pT075NFI',
```

Tambahkan kredit pada akhir `transcript`, misalnya: "Sumber video: haiDokter bersama GERKATIN dan PUSBISINDO."

### Komponen video (disarankan: `x-learning.video`)

`App\View\Components\Learning\Video`:

```php
<?php

declare(strict_types=1);

namespace App\View\Components\Learning;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

final class Video extends Component
{
    private const HOSTS = ['www.youtube.com', 'youtube.com', 'm.youtube.com', 'youtu.be', 'www.youtube-nocookie.com'];

    public function __construct(public readonly string $url, public readonly string $title) {}

    public function embedUrl(): ?string
    {
        $id = $this->videoId();

        return $id === null ? null : 'https://www.youtube-nocookie.com/embed/'.$id;
    }

    public function render(): View
    {
        return view('components.learning.video');
    }

    private function videoId(): ?string
    {
        $parts = parse_url($this->url) ?: [];
        $host = $parts['host'] ?? '';

        if (! in_array($host, self::HOSTS, true)) {
            return null;
        }

        $candidate = $host === 'youtu.be' ? ltrim($parts['path'] ?? '', '/') : $this->queryId($parts['query'] ?? '');

        return preg_match('/^[A-Za-z0-9_-]{11}$/', $candidate) === 1 ? $candidate : null;
    }

    private function queryId(string $query): string
    {
        parse_str($query, $params);

        return (string) ($params['v'] ?? '');
    }
}
```

`resources/views/components/learning/video.blade.php`:

```blade
@if ($embedUrl = $embedUrl())
    <figure class="space-y-2">
        <div class="aspect-video overflow-hidden rounded-lg border border-line bg-surface-sunken">
            <iframe src="{{ $embedUrl }}" title="{{ $title }}" class="size-full" loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin" allow="encrypted-media; picture-in-picture" allowfullscreen></iframe>
        </div>
        <figcaption class="text-sm text-ink-muted">{{ $slot }}</figcaption>
    </figure>
@else
    <x-ui.alert variant="info" title="Video belum tersedia">Pelajari materi lewat transkrip dan kuis di bawah.</x-ui.alert>
@endif
```

Catatan: komponen hanya menerima host YouTube dan ID 11 karakter yang valid, memakai `youtube-nocookie.com`, dan memberi `title` pada iframe
(wajib untuk aksesibilitas). Kasus `video_url` kosong ditangani di view yang memanggilnya: `@if ($lesson->video_url) <x-learning.video ... /> @endif`.
Tambahkan tes Pest kecil untuk `embedUrl()` (watch URL, youtu.be, URL non-YouTube, ID tidak valid).
# Model Otorisasi Campuran

## Tujuan

Dokumen ini menetapkan model akses KITARA yang memberi semua peran non-admin akses
ke halaman fitur umum, sementara aksi dan data tetap dilindungi sesuai peran,
kepemilikan, status OTP, dan privasi.

## Prinsip

1. Peran menentukan aksi yang boleh dilakukan, bukan membatasi pengguna dari
   membaca halaman fitur umum.
2. Semua pengguna non-admin yang sudah login dan lolos verifikasi OTP dapat
   membaca halaman fitur umum. Halaman yang memang publik tetap dapat dibaca
   tanpa login.
3. Akses ke data pribadi atau data yang dimiliki pengguna lain tetap dibatasi
   oleh otorisasi kepemilikan dan Policy.
4. Panel Admin dan seluruh aksi moderasi hanya dapat diakses Admin.
5. Menyembunyikan tombol atau tautan di antarmuka bukan pengganti otorisasi di
   server.

## Matriks akses

| Halaman atau aksi | applicant | general (relawan) | employer | admin |
|---|:-:|:-:|:-:|:-:|
| Halaman umum, Komunitas, dan halaman baca fitur | Baca | Baca | Baca | Baca |
| Daftar dan detail lowongan yang disetujui | Baca | Baca | Baca | Baca |
| Membuat lamaran dan melihat riwayat lamaran sendiri | Ya | Tidak | Tidak | Tidak |
| Membuat dan mengelola lowongan sendiri | Tidak | Tidak | Ya | Tidak |
| Melihat pelamar pada lowongan sendiri | Tidak | Tidak | Ya | Tidak |
| Membaca pelatihan dan materi bahasa isyarat | Baca | Baca | Baca | Baca |
| Menyimpan progres atau hasil belajar sendiri | Ya | Ya | Ya | Tidak |
| Membuat postingan dan komentar | Ya | Ya | Ya | Ya |
| Menghapus postingan atau komentar sendiri | Ya | Ya | Ya | Ya |
| Melaporkan konten | Ya | Ya | Ya | Ya |
| Melihat acara yang disetujui dan ikut acara | Ya | Ya | Ya | Ya |
| Membuat dan mengelola acara sendiri | Tidak | Ya | Tidak | Tidak |
| Mengakses panel dan aksi moderasi Admin | Tidak | Tidak | Tidak | Ya |

Semua akses bertanda "Ya" pada fitur terproteksi mensyaratkan login dan
verifikasi OTP. Aksi membuat, mengubah, atau menghapus data hanya berlaku pada
data milik pengguna, kecuali aksi moderasi yang khusus untuk Admin.

## Perlindungan data

- Employer hanya dapat melihat pelamar dan lamaran yang terkait dengan
  lowongannya sendiri.
- Pengguna hanya dapat melihat atau mengubah profil, progres belajar, dan
  riwayat lamaran miliknya sendiri.
- Penyelenggara hanya dapat mengelola acara miliknya dan melihat peserta acara
  tersebut.
- Bukti acara dan antrean moderasi hanya dapat diakses Admin melalui rute yang
  dilindungi Policy.
- Akses baca lintas peran tidak membuka data privat yang tidak diperlukan untuk
  halaman tersebut.

## Penerapan di aplikasi

- Rute baca fitur umum menggunakan middleware autentikasi dan verifikasi OTP
  bila fiturnya terproteksi; jangan menambahkan middleware peran hanya untuk
  membatasi pembacaan halaman umum.
- Rute panel Admin tetap menggunakan middleware peran Admin.
- Gunakan Policy untuk memastikan aksi dan kepemilikan data, termasuk akses
  employer terhadap lowongan dan pelamarnya.
- FormRequest tetap memvalidasi masukan dan otorisasi dasar. Aksi sensitif harus
  ditolak di server meskipun dipanggil langsung tanpa antarmuka.
- Antarmuka boleh menyembunyikan aksi yang tidak tersedia bagi suatu peran,
  tetapi server tetap menjadi sumber keputusan otorisasi.

## Kriteria pengujian

- Setiap peran non-admin dapat membuka halaman baca fitur umum yang diizinkan.
- Hanya applicant yang dapat membuat lamaran; `general` dan employer ditolak.
- Employer tidak dapat melihat atau mengelola lowongan dan pelamar milik
  employer lain.
- Setiap pengguna hanya dapat mengubah atau membaca data pribadi miliknya.
- Pengguna non-admin ditolak saat membuka panel Admin atau menjalankan aksi
  moderasi secara langsung.
- Akses ke fitur terproteksi tanpa login atau tanpa verifikasi OTP tetap
  mengikuti alur autentikasi dan verifikasi yang berlaku.

## Penyelarasan dokumen

Dokumen ini adalah spesifikasi model akses campuran. Matriks otorisasi di
`docs/ARCHITECTURE.md`, definisi peran dan kriteria fitur di `docs/PRD.md`, serta
tes otorisasi T-25b di `docs/TASKS.md` perlu diselaraskan dengannya agar tidak
ada aturan yang saling bertentangan.

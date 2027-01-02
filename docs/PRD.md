# PRD KITARA (Product Requirements Document, versi lomba)

Sumber kebenaran fitur untuk pengembangan dan demo juri. Selaras dengan Kontrak Fitur Utama (F1-F7) pada laporan.
Prioritas: **Inti** = F1, F2, F3, F6, F7. **Pengembangan** = F4, F5 (dikerjakan setelah inti stabil).

## 1. Ringkasan

KITARA membantu penyandang disabilitas fisik, tunarungu, dan tunawicara menemukan pekerjaan berdasarkan keahlian,
bukan keterbatasan. Pelamar mengisi checklist keahlian, sistem menghitung persentase kecocokan terhadap lowongan,
menunjukkan keahlian yang kurang, dan menautkannya ke modul pelatihan. Komunitas menjadi ruang berbagi dan pusat
acara inklusif yang dibuat relawan dan diverifikasi Admin.

## 2. Peran pengguna

Semua pengguna yang login dan terverifikasi OTP dapat **membaca** halaman fitur umum (lowongan terbuka, pelatihan, bahasa isyarat, komunitas, dan acara `approved`). Peran menentukan **aksi** dan **data milik** (Model Otorisasi Campuran):

| Peran (`users.role`) | Siapa | Aksi utama |
|---|---|---|
| `applicant` | Penyandang disabilitas pencari kerja | Profil + checklist keahlian, rekomendasi & melamar lowongan, simpan progres pelatihan/kuis, Komunitas, ikut acara |
| `general` | Masyarakat umum / relawan | Komunitas, buat & kelola acara sendiri, ikut acara, simpan progres pelatihan/kuis |
| `employer` | Pemberi kerja (instansi/individu) | Buat & kelola lowongan sendiri, lihat pelamar (kontak hanya setelah `interview`/`accepted`), Komunitas, ikut acara, simpan progres pelatihan/kuis |
| `admin` | Pengelola platform | Moderasi lowongan, acara, laporan konten; akses bukti acara; Komunitas & ikut acara; mode baca saja untuk pelatihan/kuis |

`applicant` memilih `disability_type`: `physical`, `deaf`, atau `speech_impaired`.

## 3. Aturan umum

- Semua fitur terproteksi butuh akun yang **terverifikasi OTP email**.
- Teks antarmuka bahasa Indonesia. Semua halaman memenuhi aturan aksesibilitas pada F6.
- KITARA tidak memproses dana. Kontribusi dana dikoordinasikan langsung lewat WhatsApp penyelenggara.

---

## F1. Akun dan Profil (Inti)

**Cerita:** Sebagai pengguna, saya mendaftar, memverifikasi email dengan OTP, login, dan melengkapi profil agar dapat memakai fitur sesuai peran saya.

- **F1-A1** Registrasi: nama, email (unik), kata sandi (min. 8 karakter), peran. Peran `applicant` wajib memilih `disability_type`.
- **F1-A2** Setelah registrasi, OTP 6 digit dikirim ke email (di lokal memakai `MAIL_MAILER=log`). OTP berlaku 5 menit, sekali pakai, di-hash, maksimal 5 percobaan salah, kirim ulang minimal 60 detik.
- **F1-A3** Akun yang belum terverifikasi diarahkan ke halaman OTP saat mengakses fitur terproteksi.
- **F1-A4** Login dan logout. Pesan galat jelas, tidak membocorkan apakah email terdaftar, dan dibacakan pembaca layar (`aria-live`). Rate limit login 5 percobaan/menit.
- **F1-A5** Profil: ubah nama, telepon, bio singkat. Untuk `applicant`: checklist keahlian (`user_skills`) dikelompokkan per kategori dan bisa disimpan ulang.
- **F1-A6** Kata sandi di-hash; sesi diregenerasi saat login.
- **F1-A7** Beranda tamu menjadi peta produk statis: hero dengan pratinjau kecocokan, masalah, cara kerja, fitur nyata, kontrol aksesibilitas yang dapat dicoba, peran, kepercayaan, dan ajakan akhir. Tanpa query database; teks di `lang/id/home.php` dan data contoh di `config/showcase.php`.
- **F1-A8** Halaman Tentang (`/tentang`) bersifat publik untuk tamu dan semua peran tanpa pengalihan, tanpa query database dan tanpa formulir. Memuat pengantar, daftar isi, latar belakang, empat pilar fitur dari `config('showcase.features')` (status `soon` tanpa tautan), nilai, komitmen dan batas aksesibilitas, kepercayaan, tim, alur teknis dan tabel teknologi, kredit, serta kontak. Teks di `lang/id/about.php`, data di `config/about.php`; bagian opsional disembunyikan bila datanya kosong. Footer menautkan "Kredit gambar" ke `/tentang#kredit`.

## F2. Lowongan, Rekomendasi, dan Lamaran (Inti)

**Cerita:** Sebagai pelamar, saya melihat lowongan yang cocok dengan keahlian saya beserta alasan kecocokannya. Sebagai pemberi kerja, saya memasang lowongan dan melihat pelamar terbaik lebih dulu.

- **F2-A1** `employer` membuat, mengubah, dan menutup lowongan: judul, deskripsi, lokasi, tipe kerja (`onsite`/`remote`/`hybrid`), catatan gaji (opsional), tenggat (opsional), keahlian yang dibutuhkan bertipe **wajib** atau **pelengkap**, dan akomodasi yang disediakan. Status awal `pending`.
- **F2-A2** `admin` menyetujui atau menolak lowongan dengan catatan. Hanya lowongan `approved` tampil publik. Employer melihat status dan catatan.
- **F2-A3** Daftar lowongan untuk `applicant` terurut kecocokan menurun; setiap kartu menampilkan persentase kecocokan, keahlian cocok/kurang, dan label akomodasi. Untuk peran non-pelamar (`general`, `employer`, `admin`), daftar lowongan diurutkan terbaru tanpa data kecocokan dan detail menampilkan pesan "Hanya akun pelamar yang dapat melamar." Paginasi 10 per halaman.
- **F2-A4** Filter: akomodasi (boleh lebih dari satu), tipe kerja, kata kunci. Dapat dioperasikan dengan keyboard. Pilihan "Hanya yang cocok" (default aktif) hanya untuk `applicant`.
- **F2-A5** Rumus kecocokan (khusus `applicant`): bobot wajib = 3, pelengkap = 1 (dari `config/matching.php`). `persen = round(bobot cocok / total bobot dibutuhkan x 100)`. Lowongan tanpa persyaratan keahlian = 100%. Contoh: Excel (wajib), komunikasi tulis (wajib), desain dasar (pelengkap); pelamar punya Excel dan desain -> (3+1)/(3+3+1) = **57%**.
- **F2-A6** Pelamar melamar satu kali per lowongan dengan pesan opsional. Riwayat lamaran menampilkan status: `submitted`, `reviewed`, `interview`, `accepted`, `rejected`.
- **F2-A7** Employer melihat pelamar per lowongannya, terurut persentase kecocokan, dan mengubah status lamaran. Kontak pelamar (email & telepon) baru tampil setelah status `interview` atau `accepted`; `disability_type` dan `bio` tidak pernah ditampilkan.

## F3. Pelatihan dan Analisis Kesenjangan Keahlian (Inti)

**Cerita:** Sebagai pelamar, saya tahu keahlian apa yang kurang dan modul pelatihan mana yang membantu menutupnya. Semua pengguna terverifikasi dapat membaca modul pelatihan.

- **F3-A1** Daftar modul pelatihan dengan kategori: `interview`, `answer_building`, `technical`. Dapat dibaca semua peran terverifikasi; setiap modul menampilkan progres milik pengguna (admin mode baca saja).
- **F3-A2** Modul berisi langkah-langkah berurutan. Menandai satu langkah selesai menyimpan progres bagi semua peran non-admin; modul selesai setelah semua langkah selesai.
- **F3-A3** Pada detail lowongan (khusus `applicant`), keahlian yang kurang ditampilkan dengan saran modul (relasi `skill_trainings`) dan tautan ke modul.
- **F3-A4** Modul "Penyusunan Jawaban Wawancara": pengguna memilih pertanyaan umum, menulis jawaban pada kolom teks, lalu menekan "Bacakan" (TTS dari F6). Jawaban tidak disimpan di server.

## F4. Pendidikan Bahasa Isyarat (Pengembangan)

**Cerita:** Sebagai pengguna, saya belajar bahasa isyarat bertahap dan menguji pemahaman lewat kuis.

- **F4-A1** Materi berjenjang (`level` 1-3): judul, deskripsi, video, dan **transkrip teks** (wajib, untuk aksesibilitas).
- **F4-A2** Setiap materi memiliki kuis pilihan ganda (4 opsi, satu benar, dengan penjelasan jawaban).
- **F4-A3** Hasil kuis (skor dan jawaban) disimpan sebagai percobaan; pengguna dapat mengulang dan melihat riwayat.
- **F4-A4** Dapat dibaca semua pengguna login dan terverifikasi OTP; pengerjaan kuis tersedia untuk semua peran non-admin (admin mode baca saja).

## F5. Komunitas dan Acara Inklusif (Pengembangan)

**Cerita:** Sebagai relawan, saya membuat acara untuk penyandang disabilitas; sebagai pengguna, saya mengikuti acara dan menghubungi penyelenggara untuk berkontribusi.

- **F5-A1** Komunitas: pengguna membuat postingan teks (maks. 1.000 karakter), mengomentari, menghapus miliknya, dan melaporkan konten dengan alasan.
- **F5-A2** `general` membuat acara: judul, deskripsi, waktu, lokasi atau daring, kebutuhan (relawan/barang/dana + keterangan), rencana penggunaan dana, nama penyelenggara atau komunitas, kota, nomor WhatsApp, **persetujuan penayangan nomor**, dan bukti pendukung (salah satu): foto kartu identitas/pelajar (data sensitif disamarkan), surat pengantar, atau tautan media sosial komunitas. Status awal `pending`.
- **F5-A3** Admin memverifikasi acara: **setujui**, **minta revisi**, atau **tolak** dengan catatan. Keputusan dicatat di `event_reviews` (admin, keputusan, catatan, waktu). Dokumen identitas dihapus dari penyimpanan privat saat keputusan `approved`/`rejected`.
- **F5-A4** Acara `approved` tampil bagi pengguna login dan terverifikasi: detail, jumlah peserta, tombol **Hubungi penyelenggara** (tautan `wa.me` dengan pesan awal), serta peringatan bahwa KITARA tidak memproses dana.
- **F5-A5** Semua pengguna terverifikasi (selain penyelenggara acara sendiri) dapat mendaftar atau batal mendaftar sebagai peserta acara `approved`. Penyelenggara hanya melihat daftar nama tampilan peserta.
- **F5-A6** Postingan, komentar, dan acara dapat dilaporkan (lihat F7).

## F6. Aksesibilitas (Inti)

**Cerita:** Sebagai pengguna dengan beragam kebutuhan, saya dapat menyesuaikan tampilan dan mendengarkan konten.

- **F6-A1** Panel aksesibilitas (tombol tetap, dapat dioperasikan keyboard): ukuran teks 3 tingkat dan mode kontras tinggi. Preferensi disimpan di `localStorage` dan diterapkan lewat atribut pada `<html>`.
- **F6-A2** Tombol **Bacakan** (Web Speech API, `lang=id-ID`) pada detail lowongan, langkah pelatihan, postingan, dan detail acara; tombol **Berhenti**; pesan jelas jika peramban tidak mendukung.
- **F6-A3** Semua halaman: tautan "Lewati ke konten utama", landmark semantik, satu `h1`, label pada setiap input, ringkasan galat formulir, fokus terlihat, kontras WCAG 2.2 AA, menghormati `prefers-reduced-motion`.
- **F6-A4** Skor Lighthouse Accessibility **≥ 90** pada: beranda, login, daftar lowongan, detail lowongan, daftar pelatihan.

## F7. Dashboard Admin (Inti)

**Cerita:** Sebagai admin, saya menjaga kualitas lowongan, acara, dan konten.

- **F7-A1** Ringkasan: jumlah lowongan menunggu, acara menunggu, laporan terbuka, pengguna per peran.
- **F7-A2** Antrean lowongan `pending` dengan aksi setujui/tolak + catatan.
- **F7-A3** Antrean acara `pending` dengan aksi setujui/minta revisi/tolak + catatan; melihat bukti pendukung lewat rute yang dilindungi Policy.
- **F7-A4** Antrean `content_reports`: tindak lanjuti (hapus konten atau turunkan acara) atau abaikan; mencatat admin dan waktu.
- **F7-A5** Seluruh rute `/admin/*` dilindungi `auth`, `otp.verified`, `can:access-admin`, dan Policy per aksi (tanpa `Gate::before`).

---

## 4. Persyaratan non-fungsional

- **Performa:** tanpa N+1 (eager loading), paginasi di semua daftar, indeks pada kolom filter dan foreign key.
- **Keamanan:** FormRequest di semua input, CSRF, rate limiting, Policy, penyimpanan privat untuk dokumen.
- **Privasi:** minimalkan data, persetujuan eksplisit penayangan nomor, hapus dokumen setelah verifikasi, tanpa data pribadi di log (UU 27/2022).
- **Kualitas kode:** batas pada `AGENTS.md`; `composer check` hijau.
- **Data demo:** `php artisan migrate:fresh --seed` selesai < 30 detik dan menghasilkan data realistis.

## 5. Di luar cakupan versi lomba

Pembayaran/donasi di dalam aplikasi, chat real-time, aplikasi mobile native, OTP via WhatsApp/SMS, katalog alat bantu,
unggah video buatan pengguna, notifikasi push.

## 6. Akun demo (seeder)

Semua kata sandi: `password` (semua akun sudah dilengkapi profil dan pelamar memiliki keahlian awal).
`admin@kitara.test` (admin) · `hr@kitara.test` · `hr2@kitara.test` · `hr3@kitara.test` (employer) · `rina@kitara.test` · `budi@kitara.test` · `sari@kitara.test` (applicant) · `dewi@kitara.test` · `ayu@kitara.test` · `spam@kitara.test` (general).

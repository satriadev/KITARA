# Paket konten C-02 dan C-03

Berisi data siap pakai untuk seeder. Data dipisah dari logika (berkas `return [...]` murni) agar seeder tetap pendek dan lolos aturan Clean Code.

| Berkas | Isi |
|---|---|
| `database/seeders/data/sign_lessons.php` | **C-02**: 7 materi bahasa isyarat (level 1: 3, level 2: 2, level 3: 2), transkrip, dan 31 soal kuis |
| `database/seeders/data/community_demo.php` | **C-03**: 12 postingan (10 wajar + 2 bermasalah), 18 komentar, 7 acara (melengkapi 7 acara di `EventSeeder`), dan 5 laporan konten (3 `open`, 1 `actioned`, 1 `dismissed`) |
| `docs/content/sign-lessons-preview.md` | Pratinjau materi dan kuis untuk dibaca dan ditinjau manusia |
| `docs/content/media-visuals-plan.md` | Rencana media: kriteria verifikasi video (Bagian A, belum ada yang lolos), spesifikasi visual isyarat (Bagian B), dan spesifikasi visual pelatihan (Bagian C). Visual situasi 1.a, 6.a, 7.a sudah dibuat di `public/images/sign-lessons/` dan terpasang pada materi 1, 6, 7; spesifikasi bentuk tangan menunggu guru Tuli |
| `docs/content/community-demo-preview.md` | Pratinjau data demo Komunitas dan acara |

Kedua berkas PHP sudah divalidasi sintaksnya dengan parser PHP dan memuat `declare(strict_types=1)` sesuai aturan Pint.

---

## C-02: Materi bahasa isyarat

### Pemetaan ke skema (`docs/ARCHITECTURE.md` bagian 5)

| Kunci di data | Tabel.kolom |
|---|---|
| `title`, `level`, `description`, `video_url`, `transcript` | `sign_lessons` |
| `questions[].question`, `options`, `correct_index`, `explanation` | `quiz_questions` (`options` bertipe json, tambahkan cast `array`) |

Contoh seeder (letakkan di `database/seeders/SignLessonSeeder.php`):

```php
final class SignLessonSeeder extends Seeder
{
    public function run(): void
    {
        foreach (require database_path('seeders/data/sign_lessons.php') as $data) {
            $lesson = SignLesson::create(Arr::except($data, ['questions']));
            $lesson->questions()->createMany($data['questions']);
        }
    }
}
```

### Hal yang perlu Anda putuskan atau lengkapi

1. **`video_url` sengaja `null`.** Saya tidak menemukan tautan video resmi yang bisa saya pastikan boleh disematkan, dan saya tidak akan mengarang tautan. Tampilan materi (B-03) **harus tetap berfungsi tanpa video**: tampilkan transkrip dan pesan "Video belum tersedia".
2. **Memilih video yang aman dipakai:**
   - Pilih video yang dibawakan **penutur Tuli**; BISINDO tumbuh di komunitas Tuli dan bervariasi antardaerah.
   - Sumber yang layak ditelusuri: situs resmi Pusbisindo (`pusbisindo.org`) dan akun resminya, serta kanal komunitas Tuli yang jelas pemiliknya. Pusbisindo didirikan pada 2009 di bawah naungan Gerkatin.
   - Pastikan pemilik mengizinkan penyematan (tombol *Bagikan > Sematkan* tersedia). Jika ragu, **minta izin tertulis** ke pemiliknya dan cantumkan kredit di halaman materi.
   - Sematkan dengan `https://www.youtube-nocookie.com/embed/<ID>` agar tidak memasang pelacak sebelum diputar.
   - Setelah memilih video, **tambahkan satu paragraf "Transkrip video"** pada `transcript` yang menuliskan isi video itu (PRD F4-A1 mewajibkan transkrip teks).
3. **Mintalah tinjauan penutur Tuli** (mis. lewat Gerkatin/Pusbisindo setempat) atas isi materi sebelum demo. Materi ini disusun dari sumber publik dan praktik umum berkomunikasi dengan Tuli, dan **belum ditinjau penutur Tuli**. Perlakukan sebagai draf yang bagus, bukan sebagai rujukan final. Sebutkan hal ini jujur bila juri bertanya.
4. **Cek dua fakta hukum** pada materi 7 langsung ke naskah UU 8/2016 sebelum dikunci: kuota swasta 1 persen dan pemerintah/BUMN/BUMD 2 persen (Pasal 53).
5. **Urutan opsi sudah diacak** dengan seed tetap (posisi jawaban benar tersebar 9/8/7/7) dan panjang opsi diseimbangkan agar jawaban tidak bisa ditebak dari panjangnya. Jangan mengacak lagi di UI kecuali memetakan ulang `correct_index`.

### Cakupan materi

| # | Level | Materi | Soal |
|---|---|---|---|
| 1 | 1 | Mengenal Bahasa Isyarat: SIBI dan BISINDO | 5 |
| 2 | 1 | Etika Berkomunikasi dengan Teman Tuli | 4 |
| 3 | 1 | Abjad Jari dan Mengeja Nama | 4 |
| 4 | 2 | Salam dan Ungkapan Sehari-hari | 4 |
| 5 | 2 | Bahasa Isyarat di Tempat Kerja | 4 |
| 6 | 3 | Bekerja dengan Juru Bahasa Isyarat (JBI) | 5 |
| 7 | 3 | Membangun Tempat Kerja Inklusif untuk Karyawan Tuli | 5 |

Teks materi memang tidak menguraikan bentuk tangan untuk tiap isyarat: bentuk isyarat harus dipelajari dari penutur Tuli atau video yang memperagakannya. Materi ini menyajikan konsep, etika, dan konteks kerja yang selaras dengan misi KITARA.

### Sumber rujukan fakta

- Perbedaan SIBI dan BISINDO (asal-usul, satu tangan versus dua tangan, tata bahasa): Good News from Indonesia (13 Des 2023), Telkom University Open Library, Medcom.
- Pusbisindo (didirikan 28 Februari 2009 di bawah Gerkatin, kelas dan variasi daerah): Good News from Indonesia, `pusbisindo.org`.
- Peran Gerkatin dan polemik SIBI di acara formal: The Jakarta Post (10 Nov 2014).
- UU Nomor 8 Tahun 2016 (akomodasi yang layak, kuota kerja): `peraturan.bpk.go.id/Details/37251/uu-no-8-tahun-2016`.

---

## C-03: Data demo Komunitas dan acara

Semua nama, organisasi, nomor, dan tautan **fiktif**. Nomor WhatsApp berformat `62812000000xx` dan domain `example.org` hanya contoh, **jangan diganti dengan nomor atau akun asli** (agar tidak ada orang nyata yang menerima pesan saat demo).

### Akun yang dibutuhkan

Semua akun demo (termasuk pemberi kerja, pelamar, dan komunitas) dikelola terpusat oleh `DemoUserSeeder` dari `database/seeders/data/demo_users.php`:

| Email | Peran | Fungsi |
|---|---|---|
| `ayu@kitara.test` | `general` | Penyelenggara acara kedua |
| `spam@kitara.test` | `general` | Raka Wijaya — pembuat konten bermasalah untuk demo moderasi |

### Isi dan skenario demo

- **Acara 0** `approved`: Kelas Bahasa Isyarat Dasar, punya 3 peserta, rencana anggaran rinci. Untuk menunjukkan tampilan acara, tombol **Hubungi penyelenggara** (`wa.me`), dan peringatan dana.
- **Acara 1** `pending`: Temu Kerja Inklusif. **Disetujui Admin secara langsung** saat demo (alur F5-A3).
- **Acara 2** `revision_requested`: Donasi Kursi Roda dan Alat Bantu Dengar, dengan rencana dana sengaja kurang rinci dan catatan Admin yang jelas. Untuk menunjukkan "Acara saya", catatan revisi, dan kirim ulang (B-09b).
- **Postingan 5** adalah penipuan contoh dan **komentar 0 pada postingan 3** adalah komentar kasar. Keduanya sudah dilaporkan (`status: open`) untuk demo antrean laporan di Admin (F7-A4).
- Tanggal acara memakai `starts_in_days` supaya selalu di masa depan, berapa pun waktu seeding dijalankan.
- Acara seed memakai `evidence_type = social_link` agar **tidak ada berkas di disk privat** yang dibutuhkan. Saat demo, unggah bukti secara langsung untuk memperlihatkan alur unggahan.

### Konversi di seeder (catatan)

| Data | Konversi |
|---|---|
| `author`, `reporter`, `organizer`, `admin`, `participants` | cari `User` lewat email (`User::where('email', $email)->firstOrFail()`) |
| `posted_days_ago`, `commented_days_ago`, `reviewed_days_ago` | `now()->subDays($n)` untuk `created_at` |
| `starts_in_days` + `start_time` | `now()->addDays($n)->setTimeFromTimeString($time)` menjadi `starts_at` |
| `needs` | kolom json `needs` (cast `array`) |
| `review` | satu baris `event_reviews` (decision, note, admin_id, `created_at`) |
| `reports[].target` | `type = post`: pakai postingan dengan indeks `post_index`; `type = comment`: komentar `comment_index` pada postingan `post_index`. Simpan sebagai relasi polimorfik `reportable_*` |

Saran struktur seeder (agar PHPMD tidak mengeluh): satu kelas `CommunityDemoSeeder` dengan method kecil `createExtraUsers`, `createPosts`, `createEvents`, `createReports`, masing-masing di bawah 25 baris.

### Privasi dan etika data demo

- Tidak ada data pribadi nyata. Jangan menambahkan nama, nomor, atau akun media sosial asli.
- Konten spam sengaja memakai rekening `0000-00-000000-0` yang tidak berfungsi.
- Seeder demo hanya untuk lokal dan demo; jangan dijalankan di lingkungan yang berisi data pengguna sungguhan.

## Checklist sebelum menutup C-02 dan C-03

- [x] Kedua berkas data dimuat tanpa galat lewat `php artisan migrate:fresh --seed` — seeder materi pada B-01 dan seeder komunitas & acara (`CommunityDemoSeeder`) pada B-15; struktur datanya divalidasi `tests/Unit/ContentPackTest.php`
- [ ] Setiap materi tampil dengan transkrip dan kuis; tanpa video tidak ada tampilan yang rusak — menunggu tampilan B-03
- [ ] Posisi jawaban benar sesuai (`correct_index`) saat kuis dinilai — rentang dan sebaran jawaban (9/8/7/7) sudah divalidasi tes unit; penilaian saat kuis menunggu B-02
- [x] Video sengaja dibiarkan tanpa video (`video_url` tetap `null`) sampai ada video penutur Tuli yang berizin disematkan
- [x] Isi materi dicatat sebagai draf: belum ditinjau penutur Tuli
- [x] Fakta UU 8/2016 pada materi 7 sudah dicek: Pasal 53 ayat (1) mewajibkan pemerintah/pemda/BUMN/BUMD mempekerjakan paling sedikit 2 persen penyandang disabilitas, dan ayat (2) mewajibkan perusahaan swasta paling sedikit 1 persen (diperiksa 20 Des 2026)
- [x] Skenario demo acara 0, 1, 2 dan antrean laporan dapat dijalankan — seeder B-15 (`CommunityDemoSeeder`), terverifikasi `tests/Feature/CommunityDemoSeederTest.php`

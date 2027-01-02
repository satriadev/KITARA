# Demo dan Wawancara Juri

Penilaian final (60% skor akhir): **Demonstrasi & Pitching 30** · **Kepemilikan & Bedah Kode 40** · **Etika & Komunikasi 30**.
Aturan penting dari Technical Meeting: gagal menjelaskan kode bernilai 0, finalis boleh refaktor tetapi **tidak boleh menambah fitur** (code freeze).

## 1. Skrip demo (target 8 menit, ikuti Kontrak Fitur)

| Menit | Langkah | Fitur |
|---|---|---|
| 0:00 | Masalah (angka dari laporan) dan solusi dalam 30 detik | - |
| 0:30 | Registrasi pelamar tunarungu, OTP, lengkapi checklist keahlian | F1 |
| 1:30 | Daftar lowongan terurut kecocokan, buka satu lowongan: persen, keahlian cocok/kurang, label akomodasi | F2 |
| 3:00 | Dari keahlian yang kurang, buka saran pelatihan, tandai satu langkah selesai | F3 |
| 3:45 | Aktifkan kontras tinggi dan teks besar, operasikan dengan keyboard, tekan Bacakan | F6 |
| 4:45 | Lamar lowongan, tampilkan riwayat status | F2 |
| 5:15 | Pindah akun employer: buka lowongan (tanpa kecocokan) dan lihat pelamar terurut kecocokan (kontak muncul setelah Wawancara/Diterima) | F2 |
| 5:45 | Akun admin: setujui lowongan dan acara, tindak satu laporan; tunjukkan mode baca saja pelatihan/kuis | F7 |
| 6:45 | (Jika selesai) bahasa isyarat + kuis; Komunitas dan acara + tombol WhatsApp | F4, F5 |
| 7:30 | Tunjukkan `composer check` hijau dan struktur kode (30 detik) | Clean Code |

Persiapan: `migrate:fresh --seed` sebelum tampil, dua peramban/profil (pelamar & admin; satu akun mana pun sudah bisa menjelajahi halaman baca umum), koneksi cadangan, `MAIL_MAILER=log` dan terminal siap menampilkan OTP.

## 2. Bank pertanyaan bedah kode (jawab dengan kata sendiri)

**Arsitektur**
1. Jelaskan alur sebuah request dari rute sampai tampilan. Di mana validasi dan otorisasi terjadi?
2. Mengapa logika kecocokan ada di `MatchingService`, bukan di controller atau model?
3. Mengapa `MatchingService` dibuat murni tanpa akses database? Apa untungnya untuk tes?
4. Bagaimana Model Otorisasi Campuran memakai Policy dan Gate `access-admin` tanpa `Gate::before` dan tanpa middleware `role:` pada rute baca?
5. Bagaimana Anda mencegah N+1 query?

**Data dan state**
6. Jelaskan skema data lowongan, keahlian, dan akomodasi. Mengapa `job_skills` punya kolom `type`?
7. Bagaimana status lowongan dan acara berpindah (pending -> approved/rejected)? Siapa yang boleh mengubahnya?
8. Di mana state UI aksesibilitas disimpan dan mengapa tidak di server?
9. Bagaimana OTP dibuat, disimpan, dan diverifikasi? Apa yang terjadi bila percobaan melebihi batas?

**Clean Code dan refaktor**
10. Tunjukkan satu tempat Anda menghapus duplikasi. Apa sebelum dan sesudahnya?
11. Bagaimana Anda menjaga controller tetap tipis? Perlihatkan satu contoh.
12. Bagaimana Anda memastikan Blade bebas logika PHP?
13. Apa argumen refaktor terbesar setelah rapor audit mesin?
14. Mengapa tidak memakai `eslint-disable`/baseline? Bagaimana Anda menangani temuan yang sulit?

**Keamanan, privasi, etika**
15. Bagaimana dokumen identitas penyelenggara acara dilindungi dan kapan dihapus?
16. Mengapa KITARA tidak memproses dana? Risiko apa yang dikurangi?
17. Bagaimana rumus kecocokan menghindari bias terhadap keahlian pelengkap?
18. Apa yang akan Anda perbaiki jika punya waktu dua minggu lagi? (jawab jujur, sebutkan batasan)

**Teknologi**
19. Mengapa Laravel dan bukan Next.js untuk proyek ini?
20. Mengapa `composer.json` menetapkan `php ^8.3` padahal Anda memakai PHP 8.5?

## 3. Kebiasaan latihan

- Harian 15 menit: pilih 3 file acak, jelaskan ke rekan tanpa melihat catatan, lalu pakai `/explain <path>` untuk membandingkan.
- Setiap anggota harus mampu menjelaskan **semua** domain, bukan hanya bagian yang ia tulis.
- Akui batasan dengan jujur dan terbuka pada kritik; juri menilai sikap (Etika & Komunikasi 30 poin).
- Tepat waktu: latihan presentasi dengan pengatur waktu.

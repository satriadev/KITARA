# Retro Sprint 1 dan Rencana F4/F5 (T-37)

Tanggal: 18 Desember 2026. Sprint 1 menutup F1 (akun + OTP), F2 (lowongan dan
lamaran), F3 (pelatihan), F6 (aksesibilitas), dan F7 (kerangka admin).

## Hasil terukur

| Ukuran | Hasil |
|---|---|
| Tes Pest | 179 passed (895 assertion), termasuk tes alur utama registrasi → OTP → checklist → rekomendasi → lamar |
| Larastan | Level 6 bersih, tanpa baseline |
| PHPMD | Bersih |
| JSCPD | 4,14% duplikasi baris (ambang < 5%) |
| Lighthouse (6 halaman) | Performance 94–100, Accessibility 100 |
| Screenshot responsif | 15 berkas pada 360/768/1280 px di `docs/audit/screenshots/` |

Detail bukti ada di `docs/AUDIT.md`. Paket bedah kode silang ada di
`docs/REVIEW-SPRINT-1.md`.

## Yang berjalan baik

- **Pola berlapis konsisten.** Controller tipis → satu service → model membuat
  fitur baru (pelatihan) selesai tanpa pola baru: `TrainingService` dan
  `TrainingSuggestionService` langsung terpakai view dan kartu saran di detail
  lowongan.
- **Audit menemukan bug nyata, bukan kosmetik.** Teks skip-link yang kosong,
  tanggal berbahasa Inggris di lima view, state TTS yang berbagi antar-tombol,
  dan rute OTP/registrasi tanpa throttle — semuanya diperbaiki dengan tes regresi.
- **Mode ketat Eloquent.** `shouldBeStrict` membuktikan tidak ada lazy loading
  tersembunyi pada halaman baru; pelanggaran akan gagal di tes, bukan di demo.
- **Komponen Blade dipakai ulang.** Kartu pelatihan meniru struktur kartu lowongan,
  sehingga perilaku responsif dan aksesibelnya ikut terbawa.

## Masalah dan pelajaran

1. **Modul ada ≠ modul terpasang.** `speech` dan `x-a11y.speak-button` sudah ada
   sejak fondasi (T-09/T-08) tetapi tidak dipakai halaman mana pun sampai T-30.
   Pelajaran: tugas fondasi harus menyertakan pemeriksaan "dipakai di mana?"
   pada penyapuan (T-34), bukan hanya "berhasil dibuat?".
2. **Klaim lokalisasi perlu bukti grep.** T-07d selesai dengan `lang/id` dan
   locale, tetapi lima view masih memakai `format('d M Y')`. Pelajaran: setiap
   klaim selesai-lokalisasi wajib menyertakan pencarian pola tanggal di seluruh view.
3. **Bukti audit manual terbatas oleh lingkungan.** Screenshot dan Lighthouse bisa
   dijalankan penuh (termasuk halaman ber-login via CDP), tetapi uji dengar
   NVDA/VoiceOver dan sesi bedah lisan berdua tidak bisa dijalankan dari
   lingkungan audit ini; keduanya dicatat eksplisit sebagai residu (T-31c, T-36)
   alih-alih diklaim selesai.
4. **Urutan baris tugas membingungkan.** T-31b/T-32b tercantum sebelum T-27
   padahal bergantung pada T-28, dan T-35b bergantung pada T-35 yang tercantum
   setelahnya. Di backlog Sprint 2 urutan pengerjaan ditulis eksplisit.

## Rencana Sprint 2 (F4 + F5) — mulai 12 Desember

Dikerjakan dalam irisan kecil per tugas (satu tugas satu branch, `composer check`
hijau, tes menyertai). Urutan mulai yang disepakati:

**Fondasi paralel (hari pertama):**

1. **S — B-04** migrasi + model Komunitas (`posts`, `comments`, `content_reports`).
2. **S — B-07** migrasi + model Acara (`events`, `event_participants`, `event_reviews`).
3. **P — C-02** konten bahasa isyarat (≥6 materi, transkrip wajib, sumber video
   yang boleh disematkan, 3–5 soal per materi). Tanpa ini seeder B-01 tidak boleh jalan.

**F4 Bahasa isyarat:** B-01 (migrasi + seeder dari C-02) → B-02 `QuizService` + rute
→ B-03 view materi/kuis (`Alpine.data('quiz')`, riwayat percobaan).

**F5 Komunitas:** B-05 `PostService`/`ReportService` + tes → B-06 view feed/komentar/lapor.
Rate limit pelaporan wajib sejak awal (pelajaran T-33b: throttle rute, bukan hanya service).

**F5 Acara:** B-08 `EvidenceStorageService` (disk privat `verification`, hapus saat
keputusan final) → B-09 `EventService`/`EventPolicy`/controller → B-11 moderasi admin,
dengan **B-11b** (rute bukti aman via Policy, tanpa URL publik, tes non-admin 403)
tidak boleh dipisahkan dari B-11 → B-09b/B-10b "Acara Saya" → B-10 form/halaman.
Urutan ini disengaja: bukti pendukung adalah data pribadi paling sensitif di sistem,
jadi penyimpanan privat dan rute amannya dibangun sebelum formulir acara dibuka.

**Penutup:** B-12/B-13 antrean laporan → B-14 keamanan dan privasi → B-15 audit
aksesibilitas F4/F5 + penyapuan kedua → B-18 rekap metrik → B-16 pemantapan dan
**code freeze 4 Januari 23:59**. B-17 (penutupan acara otomatis) hanya bila B-15 beres.

Risiko utama yang dipantau sejak sprint ini: lisensi/domain semat video materi (C-02),
kebocoran bukti acara (B-08/B-11b), dan nomor WhatsApp tanpa persetujuan (B-09/B-14).

# Bedah Kode Silang Sprint 1 (T-36)

Tiga berkas dipilih acak dari `app/` (`find app -name "*.php" | shuf -n 3`, 18 Desember 2026):

1. `app/Http/Requests/Applications/UpdateApplicationStatusRequest.php`
2. `app/Data/Jobs/JobDetailsData.php`
3. `app/Services/Profile/ProfileService.php`

Paket ini disiapkan untuk sesi pasangan: masing-masing anggota mempresentasikan
satu berkas ±10 menit (peran → alur → keputusan → jebakan), lalu pasangannya
mengajukan pertanyaan dari daftar di tiap berkas. Dokumen ini adalah bahan
bedahnya; sesi lisan S+P tetap dijalankan berdua di luar lingkungan audit ini.

## 1. UpdateApplicationStatusRequest

**Peran:** satu-satunya pintu validasi + otorisasi untuk aksi employer mengubah
status lamaran (`PUT /employer/jobs/applications/{application}/status`).

**Alur baca:**

- `authorize()` mengambil model hasil route binding (`$this->route('application')`),
  lalu mendelegasikan keputusan ke `ApplicationPolicy::updateStatus` lewat
  `$this->user()?->can(...)`. Nullsafe `?->` penting: pengguna tamu menghasilkan
  `null`, dibandingkan `=== true` sehingga jawaban aman.
- `rules()` hanya satu bidang: `status` wajib dan harus anggota enum
  `ApplicationStatus` (`Rule::enum`), sehingga string bebas ditolak sebelum controller.
- `messages()` menerjemahkan dua kegagalan itu ke bahasa Indonesia.

**Keputusan yang harus bisa dijelaskan:**

- *Mengapa otorisasi di FormRequest?* Konvensi proyek: controller tetap tipis dan
  policy adalah satu-satunya sumber aturan ("hanya employer pemilik lowongan").
  Policy yang sama dipakai `EmployerApplicationController`, jadi aturan tidak
  terduplikasi. Route middleware `role:employer` hanya pagar kasar.
- *Mengapa nama ability `updateStatus`, bukan `update` bawaan Laravel?* Agar tidak
  tertukar dengan menyunting isi lamaran (pesan pelamar tidak boleh diubah employer)
  dan agar niatnya terbaca di log/audit. Nama ini disengaja, bukan keliru.

**Pertanyaan pasangan/juri:** Apa yang terjadi bila employer lain mengirim request?
`can('updateStatus')` false → 403 sebelum validasi; status di basis data tidak berubah.

## 2. JobDetailsData

**Peran:** DTO `readonly` untuk separuh identitas lowongan — judul, deskripsi,
lokasi, tipe kerja. Separuhnya lagi (`JobTermsData`: gaji, tenggat, daftar ID
keahlian dan akomodasi) digabung dalam `JobData` oleh `EmployerJobController`.

**Alur baca:** kelas 17 baris tanpa method bisnis. Konstruktor mempromosikan properti
publik typed; `readonly` membuat instance tidak bisa diubah setelah dibuat,
sehingga service boleh memegangnya tanpa khawatir termutasi di tengah jalan.

**Keputusan yang harus bisa dijelaskan:**

- *Mengapa DTO, bukan array?* Larastan level 6 menuntut tipe yang jelas, dan
  pengelompokan `details`/`terms` menjaga parameter service tetap ≤ 4 sambil
  membuat batas "isi lowongan" vs "syarat lowongan" eksplisit di signature.
- *Mengapa `deadlineAt` bertipe `?string` (di JobTermsData)?* Nilai berasal dari
  input tanggal form dan langsung ditulis ke kolom datetime; string `Y-m-d` valid
  untuk MySQL/SQLite. Ini titik yang terlihat tidak simetris dengan `WorkType` enum —
  disengaja karena format tanggal form adalah kontrak input, bukan domain.

**Pertanyaan pasangan/juri:** Bisakah DTO ini diisi model langsung? Tidak — dibuat
eksplisit dari data tervalidasi controller, sehingga service tidak bergantung pada
request (`request()`/`auth()` dilarang di service dan dijaga ArchTest).

## 3. ProfileService

**Peran:** satu tanggung jawab sempit — memperbarui bidang identitas profil
(`name`, `phone`, `bio`) dari `ProfileData`, lalu mengembalikan `User` yang sama.

**Alur baca:** `$user->fill([...])->save()` dengan daftar putih eksplisit tiga
bidang itu. Bukan kebetulan email, peran, dan jenis disabilitas tidak ada di daftar:
ketiganya tidak boleh berubah dari halaman profil (peran diatur saat registrasi;
email terkait verifikasi OTP).

**Keputusan yang harus bisa dijelaskan:**

- *Mengapa service sekecil ini?* Karena sinkronisasi checklist keahlian adalah
  tanggung jawab lain (`SkillChecklistService::sync`) dan dipanggil controller
  bersebelahan. Satu kelas satu tanggung jawab membuat keduanya mudah dites dan
  dijelaskan — persis prinsip AGENTS.md.
- *Mengapa `fill()` bukan `update()`?* `$user` sudah ada; `fill()->save()->return $user`
  menyatakannya tanpa query ulang dan menghormati `$fillable` model sebagai lapis
  kedua di belakang daftar putih di sini.

**Pertanyaan pasangan/juri:** Apa yang mencegah pelamar mengubah perannya sendiri
lewat profil? `UpdateProfileRequest` tidak menerima `role`, dan service tidak
menulisnya; tes `ProfileUpdateTest` mengunci perilaku ini.

## Nama yang membingungkan — hasil penelaahan

Ketiga berkas serta nama domain sprint ini ditelaah. Dua nama yang tampak ganjil
ternyata kesepakatan yang disengaja dan dipertahankan: ability policy `updateStatus`
(verb-object, bukan `update`) dan pasangan DTO `JobDetailsData`/`JobTermsData`
(isi vs syarat). Tidak ditemukan nama lain yang menyesatkan; tidak ada rename yang
dilakukan semata demi angka metrik.

## Penutup sprint

Tag `sprint-1` dipasang pada HEAD penutup sprint (setelah T-37) agar tag menunjuk
keadaan akhir Sprint 1, bukan commit perantara.

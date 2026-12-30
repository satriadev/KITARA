# Audit Akses Rute (A-01)

Audit dilakukan pada kondisi sebelum perubahan A-02 (Laravel 13, `php artisan route:list --json --except-vendor`).
Acuan akses target: `docs/AUTHORIZATION-IMPLEMENTATION.md` bagian 3, 6, dan 7 (prinsip campuran di `docs/MODEL-OTORISASI-CAMPURAN.md`).

Keterangan kolom **Perubahan**:

- **Longgar** — rute baca yang sebelumnya dibatasi peran, kini terbuka untuk semua pengguna terverifikasi.
- **Ketat** — akses tetap ketat atau dipertahankan; wajib dilindungi Policy/role.
- **Temuan** — belum punya otorisasi memadai (celah keamanan) yang ditutup pada A-02/A-03.
- **Baru/proteksi** — rute publik yang harus dipindah ke balik login + OTP.

## Daftar Rute Publik (satu sumber: `config/authz.php`)

- **`public_routes` (tanpa login):** `home`, `about`, `privacy`, `terms`, `register`, `register.store`, `login`, `login.store` (ditambah halaman galat).
- **`auth_only_routes` (login tanpa OTP):** `otp.notice`, `otp.verify`, `otp.resend`, `logout`.

Semua rute bernama lain wajib melewati `auth` + `otp.verified`.

## Tabel Setiap Rute

| Nama | Metode | URL | Middleware sekarang | Otorisasi sekarang | Akses target | Perubahan |
|---|---|---|---|---|---|---|
| home | GET | / | web | — | Publik | Tetap ketat (publik) |
| about | GET | /tentang | web | — | Publik | Tetap ketat (publik) |
| privacy | GET | /privasi | web | — | Publik | Tetap ketat (publik) |
| terms | GET | /syarat-ketentuan | web | — | Publik | Tetap ketat (publik) |
| login | GET | /login | web, guest | — | Publik (tamu) | Tetap ketat (publik) |
| login.store | POST | /login | web, guest | FormRequest login + rate limit | Publik (tamu) | Tetap ketat (publik) |
| register | GET | /register | web, guest | — | Publik (tamu) | Tetap ketat (publik) |
| register.store | POST | /register | web, guest, throttle | FormRequest role non-admin | Publik (tamu) | Tetap ketat (publik) |
| otp.notice | GET | /otp/verify | web, auth | login | Login tanpa OTP | Tetap ketat (publik terautentikasi) |
| otp.verify | POST | /otp/verify | web, auth, throttle | OtpService | Login tanpa OTP | Tetap ketat |
| otp.resend | POST | /otp/resend | web, auth, throttle | OtpService | Login tanpa OTP | Tetap ketat |
| logout | POST | /logout | web, auth | login | Semua pengguna login | Tetap ketat |
| profile.edit | GET | /profile | web, auth, otp.verified | login + OTP | Semua terverifikasi (data diri) | Tetap ketat |
| profile.update | PUT | /profile | web, auth, otp.verified | FormRequest (login) | Semua terverifikasi (data diri) | Tetap ketat; role/atribut hak akses tidak mass-assignable |
| profile.destroy | DELETE | /profile | web, auth, otp.verified, throttle | FormRequest (login + password) | Semua terverifikasi (akun sendiri) | Tetap ketat |
| sign-lessons.index | GET | /sign-lessons | web | — | Semua terverifikasi | **Temuan/Baru proteksi**: sebelumnya publik; pindah ke auth+otp |
| sign-lessons.show | GET | /sign-lessons/{signLesson} | web | — | Semua terverifikasi | **Temuan/Baru proteksi**: sebelumnya publik; pindah ke auth+otp |
| sign-lessons.quiz.store | POST | /sign-lessons/{signLesson}/quiz | web, auth, otp.verified, role:applicant,general,employer,admin | cek role di FormRequest (applicant/general) | Semua non-admin | Longgar (bukan admin); Policy `submit`; admin 403 |
| community.index | GET | /community | web, auth, otp.verified | login + OTP | Semua terverifikasi | Tetap |
| community.posts.store | POST | /community/posts | web, auth, otp.verified | FormRequest `create` PostPolicy | Semua terverifikasi | Tetap; tambah `->can` |
| community.posts.destroy | DELETE | /community/posts/{post} | web, auth, otp.verified | controller `delete` PostPolicy | Pemilik postingan | Tetap; tambah `->can` |
| community.comments.store | POST | /community/posts/{post}/comments | web, auth, otp.verified | FormRequest `create` CommentPolicy | Semua terverifikasi | Tetap; tambah `->can` |
| community.comments.destroy | DELETE | /community/comments/{comment} | web, auth, otp.verified | controller `delete` CommentPolicy | Pemilik komentar | Tetap; tambah `->can` |
| community.posts.reports.store | POST | /community/posts/{post}/reports | web, auth, otp.verified, throttle | FormRequest hanya login + controller `report` | Semua terverifikasi, bukan milik sendiri | **Temuan**: `StoreReportRequest` tidak cek Policy; tambah `ContentReportPolicy::create` |
| community.comments.reports.store | POST | /community/comments/{comment}/reports | web, auth, otp.verified, throttle | FormRequest hanya login + controller `report` | Semua terverifikasi, bukan milik sendiri | **Temuan**: sama seperti laporan postingan |
| jobs.index | GET | /jobs | web, auth, otp.verified, role:applicant | role applicant | Semua terverifikasi | **Longgar**; `JobPolicy::viewAny`; non-pelamar tanpa kecocokan |
| jobs.show | GET | /jobs/{job} | web, auth, otp.verified, role:applicant | role applicant + controller `view` 403 | Semua terverifikasi; status approved+belum tenggat atau pemilik/admin | **Longgar**; `JobPolicy::view`; objek lain 404 |
| jobs.apply | POST | /jobs/{job}/apply | web, auth, otp.verified, role:applicant | role applicant + FormRequest role + service | Hanya applicant pada lowongan approved+belum tenggat dan belum melamar | Tetap ketat; `ApplicationPolicy::create` (403 peran lain) |
| applications.index | GET | /applications | web, auth, otp.verified, role:applicant | role applicant | Hanya applicant, data milik sendiri | Tetap ketat; `ApplicationPolicy::viewAny`; query scope pemilik |
| employer.jobs.index | GET | /employer/jobs | web, auth, otp.verified, role:employer | role employer | Hanya employer; lowongan milik sendiri | Tetap ketat; Scope query `employer_id` |
| employer.jobs.create | GET | /employer/jobs/create | web, auth, otp.verified, role:employer | role employer | Hanya employer | Tetap ketat; `JobPolicy::create` via `->can` |
| employer.jobs.store | POST | /employer/jobs | web, auth, otp.verified, role:employer | role employer di FormRequest | Hanya employer | Tetap ketat; `JobPolicy::create` via `->can` |
| employer.jobs.edit | GET | /employer/jobs/{job}/edit | web, auth, otp.verified, role:employer | controller `update` 403 | Employer pemilik; lainnya 404 | Tetap ketat; `->can('update')` + 404 |
| employer.jobs.update | PUT | /employer/jobs/{job} | web, auth, otp.verified, role:employer | FormRequest `update` | Employer pemilik & belum closed | Tetap ketat; `->can('update')` + 404 |
| employer.jobs.close | POST | /employer/jobs/{job}/close | web, auth, otp.verified, role:employer | controller `update` 403 | Employer pemilik & belum closed | Tetap ketat; ability `close` |
| employer.jobs.applications | GET | /employer/jobs/{job}/applications | web, auth, otp.verified, role:employer | controller `viewApplications` 403 | Employer pemilik lowongan | Tetap ketat; `JobPolicy::viewApplicants`; data 3.4 |
| employer.jobs.applications.status | PUT | /employer/jobs/applications/{application}/status | web, auth, otp.verified, role:employer | FormRequest `updateStatus` | Employer pemilik lowongan lamaran | Tetap ketat; 404 untuk lamaran lowongan orang lain |
| trainings.index | GET | /trainings | web, auth, otp.verified, role:applicant | role applicant | Semua terverifikasi | **Longgar**; `TrainingPolicy::viewAny` |
| trainings.show | GET | /trainings/{training:slug} | web, auth, otp.verified, role:applicant | role applicant | Semua terverifikasi | **Longgar**; `TrainingPolicy::view` |
| trainings.steps.store | POST | /trainings/{training:slug}/steps | web, auth, otp.verified, role:applicant | role applicant di FormRequest | Semua non-admin | **Longgar** (bukan admin); `TrainingPolicy::saveProgress`; admin 403 |
| events.index | GET | /events | web, auth, otp.verified, role:applicant,general,employer,admin | role (semua peran) | Semua terverifikasi | Tetap terbuka; `EventPolicy::viewAny`; hapus role |
| events.show | GET | /events/{event} | web, auth, otp.verified, role:applicant,general,employer,admin | role + controller `view` 403 | Approved untuk semua; pending/revisi/rejected hanya penyelenggara+admin | **Temuan**: 403→404 untuk objek lain; `EventPolicy::view` |
| events.join | POST | /events/{event}/join | web, auth, otp.verified, role:applicant,general,employer,admin | controller `join` | Semua terverifikasi, approved, bukan penyelenggara | Tetap; `->can('join')` |
| events.leave | POST | /events/{event}/leave | web, auth, otp.verified, role:applicant,general,employer,admin | **tidak ada cek Policy** | Peserta terdaftar (semua peran) | **Temuan**: tambah `EventPolicy::leave` |
| events.mine | GET | /events/mine | web, auth, otp.verified, role:general | role general | Hanya general (acara milik sendiri) | Tetap ketat; `->can('create', Event::class)`; scope organizer |
| events.create | GET | /events/create | web, auth, otp.verified, role:general | role general | Hanya general | Tetap ketat; `EventPolicy::create` |
| events.store | POST | /events | web, auth, otp.verified, role:general | role general di FormRequest | Hanya general | Tetap ketat; `EventPolicy::create` |
| events.edit | GET | /events/{event}/edit | web, auth, otp.verified, role:general | controller `update` 403 | Penyelenggara; status pending/approved/revision_requested | Diperluas sesuai 3.8; objek lain 404 |
| events.update | PUT | /events/{event} | web, auth, otp.verified, role:general | FormRequest `update` | Penyelenggara; status pending/approved/revision_requested | Diperluas sesuai 3.8; bidang kritis approved→pending |
| admin.dashboard | GET | /admin | web, auth, otp.verified, role:admin | role admin | Hanya admin | Tetap ketat; ganti `can:access-admin` |
| admin.jobs.pending | GET | /admin/jobs/pending | web, auth, otp.verified, role:admin | role admin | Hanya admin | Tetap ketat; `can:access-admin` |
| admin.jobs.approve | POST | /admin/jobs/{job}/approve | web, auth, otp.verified, role:admin | FormRequest moderate | Admin, job pending | Tetap ketat; `can:access-admin` + policy |
| admin.jobs.reject | POST | /admin/jobs/{job}/reject | web, auth, otp.verified, role:admin | FormRequest moderate | Admin, job pending | Tetap ketat; `can:access-admin` + policy |
| admin.events.pending | GET | /admin/events/pending | web, auth, otp.verified, role:admin | role admin | Hanya admin | Tetap ketat; `can:access-admin` |
| admin.events.approve | POST | /admin/events/{event}/approve | web, auth, otp.verified, role:admin | FormRequest moderate | Admin, event pending | Tetap ketat; `can:access-admin` + policy |
| admin.events.revision | POST | /admin/events/{event}/revision | web, auth, otp.verified, role:admin | FormRequest moderate | Admin, event pending | Tetap ketat; `can:access-admin` + policy |
| admin.events.reject | POST | /admin/events/{event}/reject | web, auth, otp.verified, role:admin | FormRequest moderate | Admin, event pending | Tetap ketat; `can:access-admin` + policy |
| admin.events.evidence | GET | /admin/events/{event}/evidence | web, auth, otp.verified, role:admin | controller `viewEvidence` 403 | Admin saja; path kosong 404 | **Temuan**: guard `evidence_path` null; `can:access-admin` |
| admin.reports.open | GET | /admin/reports/open | web, auth, otp.verified, role:admin | role admin | Hanya admin | Tetap ketat; `can:access-admin` |
| admin.reports.uphold | POST | /admin/reports/{report}/uphold | web, auth, otp.verified, role:admin | FormRequest moderate | Admin, laporan open | Tetap ketat; `can:access-admin` + policy |
| admin.reports.dismiss | POST | /admin/reports/{report}/dismiss | web, auth, otp.verified, role:admin | FormRequest moderate | Admin, laporan open | Tetap ketat; `can:access-admin` + policy |

Catatan: `styleguide` (GET `/styleguide`) hanya terdaftar saat `app()->isLocal()`, tanpa nama; bukan rute produksi.

## Temuan Keamanan / Ketidaksesuaian

1. `sign-lessons.index` dan `sign-lessons.show` GET **publik tanpa autentikasi** (melanggar 3.1). Diperbaiki A-02.
2. `EventController::leave` tidak memeriksa Policy — setiap pengguna login dapat memanggil `leave` acara mana pun. Diperbaiki A-02.
3. `JobController::show`, `EventController::show`, dan aksi kepemilikan lain mengembalikan **403** untuk objek milik orang lain; target 404. Diperbaiki dengan `Response::denyAsNotFound()`.
4. `EventModerationController::evidence` memanggil `Storage::download($event->evidence_path)` tanpa guard nilai null; `viewEvidence` Policy belum cukup sebagai jaminan path valid. Tambah guard 404.
5. `StoreJobRequest`, `ApplyJobRequest`, `StoreEventRequest`, `MarkTrainingStepRequest`, `SubmitQuizRequest` memeriksa `role` langsung, bukan Policy; `StoreReportRequest` hanya memeriksa login. Diselaraskan ke Policy.
6. `EventIndexRequest` tidak meng-override `authorize()` (default `true`); rute dilindungi middleware, ditambah `viewAny` Policy.
7. `admin.php` memakai `role:admin`, bukan `can:access-admin`; diganti.
8. `EmployerJobController::create/store` tidak memeriksa Policy di controller/request selain role; `close` memakai ability `update` bukan `close`.
9. `events.mine/create/store/edit/update` masih `role:general`; dipindah ke Policy + hapus role middleware dari rute baca.

## View, Komponen, dan Tes Terdampak

- Layout/navigasi: `components/layout/app.blade.php`, `nav-links.blade.php`, `footer.blade.php`, `account-menu.blade.php` — semua pengguna login mendapat menu akun/logout; tautan baca untuk semua; aksi peran via `@can`.
- Lowongan: `jobs/index.blade.php`, `jobs/show.blade.php`, `components/job/{card,apply-card,filter-fields}.blade.php` — dukung `match = null`, pesan non-pelamar, sembunyikan filter "Hanya yang cocok" untuk non-pelamar.
- Pelatihan/bahasa isyarat: `trainings/show.blade.php`, `components/training/step-card.blade.php`, `learning/show.blade.php` — admin melihat penjelasan dan tombol disembunyikan.
- Employer: `employer/applications/index.blade.php` — kontak pelamar hanya untuk status `interview`/`accepted`.
- Acara: `events/show.blade.php` (hapus email peserta), `events/mine.blade.php` (tombol ubah untuk pending/approved/revision_requested), `events/index.blade.php` (hapus cek role hardcode).
- Komunitas: `components/community/{post-card,comment-item,sidebar-left}.blade.php` — hapus tampilan role pengguna lain; tautan baca untuk semua.
- Tes: ganti `tests/Feature/Auth/AuthorizationMatrixTest.php`; tambah `tests/Feature/Authorization/*`; sesuaikan `ComponentsTest`, `HomeTest`, `SignLessonViewTest`, `TrainingViewsTest`, `JobRecommendationTest`, `ApplicationTest`, `EmployerJobTest`, `EventControllerTest`, `EventPagesTest`, `EventServiceTest`, `CommunityFeedViewTest`, `ProfileUpdateTest`, `SecurityAuditTest`, `Flows/MainFlowTest`.

## Bagian Dokumen yang Bertentangan

Tidak ada `docs/AUTHORIZATION.md` di repo; acuan prinsip dan matriks memakai `docs/MODEL-OTORISASI-CAMPURAN.md`.
`docs/ARCHITECTURE.md` §6, `docs/PRD.md` §2, `docs/TASKS.md` (T-25b lama), dan `docs/DEMO-AND-INTERVIEW.md` masih memuat pembatasan baca per peran; diselaraskan pada A-06.
`docs/design/SCREENS.md` dan `docs/DESIGN-BRIEF`/Figma dilewati sesuai instruksi pengguna.

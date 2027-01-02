# ARSITEKTUR KITARA

Monolit Laravel 13 (MVC berlapis service). Dokumen ini dimuat otomatis oleh agen. Baca bersama `AGENTS.md`.

## 1. Alur permintaan

```
Browser -> routes/{domain}.php -> Middleware (auth, otp.verified, can:)
        -> FormRequest (validasi) -> Controller (tipis)
        -> Service (logika bisnis) -> Model/Eloquent (relasi, scope) -> MySQL
        -> View Blade + Components (HTML semantik) -> Browser (Alpine.js, TTS)
```

## 2. Struktur folder

```
app/
  Data/                 readonly DTO/value object (mis. Matching/SkillRequirement, Matching/MatchResult)
  Enums/                string-backed enum (Role, DisabilityType, JobStatus, SkillType, ApplicationStatus, EventStatus, ...)
  Http/
    Controllers/{Domain}/XxxController.php
    Middleware/         EnsureOtpVerified, EnsureRole
    Requests/{Domain}/  FormRequest
  Models/
  Policies/
  Providers/            AppServiceProvider (preventLazyLoading), AuthServiceProvider/policies jika perlu
  Services/{Domain}/XxxService.php
config/matching.php     bobot keahlian wajib/pelengkap
database/{migrations,factories,seeders}
resources/
  views/{layouts,components,auth,jobs,training,learning,community,events,admin}
  js/{app.js, alpine/*.js}
  css/app.css
routes/{web.php, auth.php, jobs.php, training.php, learning.php, community.php, events.php, admin.php}
tests/{Unit,Feature}
```

`routes/web.php` hanya berisi `require` ke berkas rute domain.

## 3. Lapisan dan tanggung jawab

| Lapisan | Boleh | Tidak boleh |
|---|---|---|
| Controller | Menerima request tervalidasi, memanggil 1 service, mengembalikan view/redirect | Query Eloquent, `DB::`, logika bisnis, > 25 baris/method |
| FormRequest | Validasi, `authorize()` dasar, pesan Indonesia | Logika bisnis |
| Service | Logika bisnis, transaksi, memanggil model, event | `request()`, `auth()`, `Auth::`, merender view |
| Model | Relasi, casts, scope, accessor sederhana | Logika bisnis, memanggil Http layer |
| Policy | Otorisasi per aksi dan model | Query berat |
| Blade | Menampilkan data, memanggil komponen | `@php`, query, `style=`, event inline |
| Alpine | Perilaku UI lokal lewat `Alpine.data()` | Logika bisnis, fetch ke data sensitif |

## 4. Kontrak service

| Service | Method utama |
|---|---|
| `Auth\RegistrationService` | `register(RegistrationData): User` |
| `Auth\OtpService` | `issue(User): void`, `verify(User, string): bool` (hash, 5 menit, maks 5 percobaan) |
| `Profile\SkillChecklistService` | `sync(User, array $skillIds): void` |
| `Jobs\JobService` | `create(User, JobData): Job`, `update(Job, JobData): Job`, `close(Job): void` |
| `Jobs\JobModerationService` | `approve(Job, User, ?string)`, `reject(Job, User, string)` |
| `Matching\MatchingService` | `score(array $applicantSkillIds, array $requirements): MatchResult` (**murni**, tanpa DB) |
| `Jobs\JobRecommendationService` | `forApplicant(User, JobFilter): LengthAwarePaginator` |
| `Applications\ApplicationService` | `apply(User, Job, ?string): Application`, `updateStatus(Application, ApplicationStatus)` |
| `Training\TrainingService` | `list(User): Collection`, `markStepDone(User, Training, int $step)` |
| `Training\TrainingSuggestionService` | `forMissingSkills(array $skillIds): Collection` |
| `Learning\QuizService` | `submit(User, SignLesson, array $answers): QuizAttempt` |
| `Community\PostService` | `create/delete post, comment` |
| `Community\ReportService` | `report(User, Model, string): ContentReport`, `resolve(ContentReport, User, ReportAction)` |
| `Community\ReportModerationService` | `openReports(?string): LengthAwarePaginator`, `uphold(ContentReport, User): void` (hapus konten / turunkan acara), `dismiss(ContentReport, User): void` |
| `Events\EventService` | `create(User, EventData): Event`, `join/leave(User, Event)` |
| `Events\EventModerationService` | `decide(Event, User, EventDecision, ?string)` |
| `Events\EvidenceStorageService` | `store(UploadedFile): string`, `delete(Event)`, disk privat `verification` |

Kontrak `MatchingService` (bobot dari constructor, disediakan dari `config/matching.php` lewat service provider):

```php
final class MatchingService
{
    public function __construct(private int $requiredWeight, private int $optionalWeight) {}

    /** @param list<int> $applicantSkillIds  @param list<SkillRequirement> $requirements */
    public function score(array $applicantSkillIds, array $requirements): MatchResult;
}
// SkillRequirement(skillId: int, type: SkillType); MatchResult(percentage: int, matchedSkillIds: list<int>, missingSkillIds: list<int>)
```

Spesifikasi tes-nya ada di `docs/specs/MatchingServiceTest.php.stub` (salin ke `tests/Unit/` saat mengerjakan T-21).

## 5. Skema data (21 tabel domain)

| Tabel | Kolom penting | Catatan |
|---|---|---|
| `users` | name, email (unik), password, `role` (applicant/general/employer/admin), `disability_type` (nullable), phone, bio, email_verified_at | |
| `otp_codes` | user_id, code_hash, expires_at, attempts, used_at | indeks user_id |
| `skills` | name (unik), category | |
| `user_skills` | user_id, skill_id | PK gabungan |
| `accommodations` | name, slug | |
| `jobs` | employer_id, title, description, location, work_type, salary_note, deadline_at, `status` (pending/approved/rejected/closed), moderation_note, reviewed_by, reviewed_at | indeks status |
| `job_skills` | job_id, skill_id, `type` (required/optional) | PK gabungan |
| `job_accommodations` | job_id, accommodation_id | PK gabungan |
| `applications` | job_id, user_id, message, `status` | unik (job_id, user_id) |
| `trainings` | title, slug, category (interview/answer_building/technical), summary, `steps` (json: judul + isi) | |
| `skill_trainings` | skill_id, training_id | dasar saran kesenjangan |
| `training_progress` | user_id, training_id, completed_steps, completed_at | unik (user_id, training_id) |
| `sign_lessons` | title, level (1-3), description, video_url, transcript | |
| `quiz_questions` | sign_lesson_id, question, options (json), correct_index, explanation | |
| `quiz_attempts` | user_id, sign_lesson_id, score, total, answers (json) | |
| `events` | organizer_id, title, description, starts_at, location, is_online, needs (json), fund_plan, organizer_name, city, whatsapp_number, contact_consent, evidence_type, evidence_path/evidence_url, `status` (pending/approved/revision_requested/rejected/finished) | indeks status |
| `event_participants` | event_id, user_id, created_at | PK gabungan |
| `event_reviews` | event_id, admin_id, decision, note, created_at | riwayat audit |
| `posts` | user_id, body | |
| `comments` | post_id, user_id, body | |
| `content_reports` | reporter_id, reportable_type, reportable_id (polimorfik), reason, `status` (open/actioned/dismissed), handled_by, handled_at | |

Aturan: semua foreign key bertipe `constrained()` dengan `cascadeOnDelete` yang disengaja; `AppServiceProvider::boot()` memanggil
`Model::preventLazyLoading(! app()->isProduction())` agar N+1 ketahuan sejak dini.

## 6. Matriks otorisasi (Model Campuran)

Rujukan prinsip: `docs/MODEL-OTORISASI-CAMPURAN.md` dan `docs/AUTHORIZATION-IMPLEMENTATION.md`. Daftar rute publik satu sumber berada di `config/authz.php`. Semua rute fitur umum wajib `auth` + `otp.verified` dan memakai `->can(...)` / Policy (tanpa `role:` pada rute baca dan tanpa `Gate::before`).

| Aksi | applicant | general | employer | admin |
|---|:-:|:-:|:-:|:-:|
| Baca halaman umum (lowongan terbuka, pelatihan, bahasa isyarat, komunitas, acara `approved`) | ✔ | ✔ | ✔ | ✔ |
| Melamar lowongan & lihat riwayat lamaran sendiri | ✔ | | | |
| Rekomendasi & persentase kecocokan lowongan | ✔ | | | |
| Buat/kelola lowongan sendiri & lihat pelamar | | | ✔ | |
| Moderasi lowongan/acara/laporan & panel `/admin/*` (`can:access-admin`) | | | | ✔ |
| Bukti pendukung acara (`EventPolicy::viewEvidence`) | | | | ✔ |
| Tandai progres pelatihan & kirim kuis bahasa isyarat | ✔ | ✔ | ✔ | |
| Komunitas (post, komentar, lapor; hapus milik sendiri) | ✔ | ✔ | ✔ | ✔ |
| Buat & kelola acara sendiri (lihat daftar nama peserta) | | ✔ | | |
| Daftar/batal ke acara `approved` | ✔ | ✔ | ✔ | ✔ |

Respons penolakan: tamu → login, belum OTP → OTP, objek milik orang lain lewat ID → **404** (`Response::denyAsNotFound()`), aksi terlarang bagi peran atau panel admin non-admin → **403**.

## 7. Frontend

- Layout: `x-layout.app`, `x-layout.admin`. Komponen UI: `x-ui.button|input|textarea|select|checkbox-group|alert|badge|card|modal|empty-state`.
- Komponen domain: `x-job.card`, `x-job.match-badge`, `x-training.card`, `x-event.card`.
- Aksesibilitas: `x-a11y.skip-link`, `x-a11y.panel`, `x-a11y.speak-button`, `x-form.errors`.
- JavaScript: `resources/js/app.js` mendaftarkan `Alpine.data()` dari `resources/js/alpine/` (`accessibilityPanel`, `speech`, `dropdown`, `modal`, `quiz`).
- Preferensi aksesibilitas diterapkan sebagai `data-text-size` dan `data-contrast` pada `<html>`; gaya ada di `app.css`.

## 8. Strategi tes

- **Unit:** `MatchingService`, `OtpService`, enum, value object. Tanpa database.
- **Feature:** satu berkas per alur (auth, jobs, apply, moderation, events, community) memakai factory dan SQLite in-memory.
- **Arch:** `tests/Unit/ArchTest.php` menegakkan aturan lapisan.
- Setiap bug yang ditemukan mendapat tes regresi.

## 9. Pemetaan rubrik audit ke alat

| Aspek audit | Bobot | Alat / aturan |
|---|---|---|
| Duplikasi (DRY) | 20 | JSCPD < 5%, Blade Components, scope, service |
| Complexity (siklomatik) | 15 | PHPMD CyclomaticComplexity ≤ 10; ESLint `complexity` |
| Arsitektur & coupling | 15 | Larastan level 6, Pest arch test, injeksi constructor |
| Ukuran fungsi | 10 | PHPMD ExcessiveMethodLength (30), ESLint `max-lines-per-function` |
| Nesting | 10 | PHPMD ElseExpression + NPath, ESLint `max-depth` 3 |
| Kualitas web (HTML/CSS) | 10 | `guard.php`, Lighthouse ≥ 90, HTML semantik |
| Kode mati | 5 | PHPMD unusedcode, Larastan, ESLint `no-unused-vars` |
| Aturan stack Laravel | 15 | Controller tipis (arch test), Blade tanpa `@php` (guard) |

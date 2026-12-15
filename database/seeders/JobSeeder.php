<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\JobStatus;
use App\Enums\SkillType;
use App\Models\Accommodation;
use App\Models\Job;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    /**
     * @var list<array{
     *     title: string,
     *     description: string,
     *     location: string,
     *     work_type: string,
     *     salary_note: string,
     *     status: JobStatus,
     *     required: list<string>,
     *     optional: list<string>,
     *     accommodations: list<string>,
     * }>
     */
    private const JOBS = [
        [
            'title' => 'Staf Administrasi',
            'description' => 'Mengelola arsip digital, entri data, dan penjadwalan rapat tim operasional.',
            'location' => 'Jakarta Selatan',
            'work_type' => 'hybrid',
            'salary_note' => 'Rp4.500.000 - Rp5.500.000',
            'status' => JobStatus::Approved,
            'required' => ['Microsoft Excel', 'Entri Data'],
            'optional' => ['Komunikasi Tulis'],
            'accommodations' => ['akses-kursi-roda', 'instruksi-kerja-tertulis'],
        ],
        [
            'title' => 'Desainer Grafis Junior',
            'description' => 'Membuat materi promosi digital dan cetak untuk kampanye inklusif.',
            'location' => 'Bandung',
            'work_type' => 'remote',
            'salary_note' => 'Rp5.000.000 - Rp6.500.000',
            'status' => JobStatus::Approved,
            'required' => ['Desain Grafis Dasar', 'Canva'],
            'optional' => ['Adobe Photoshop', 'Editing Video'],
            'accommodations' => ['bekerja-jarak-jauh', 'jam-kerja-fleksibel'],
        ],
        [
            'title' => 'Customer Service Chat',
            'description' => 'Menjawab pertanyaan pelanggan melalui chat dan email dengan empati.',
            'location' => 'Surabaya',
            'work_type' => 'onsite',
            'salary_note' => 'Rp4.000.000 - Rp5.000.000',
            'status' => JobStatus::Approved,
            'required' => ['Komunikasi Tulis', 'Penulisan Email'],
            'optional' => ['Customer Service', 'Layanan Pelanggan'],
            'accommodations' => ['rapat-transkrip-teks', 'instruksi-kerja-tertulis'],
        ],
        [
            'title' => 'Operator Gudang',
            'description' => 'Mencatat stok masuk dan keluar serta memastikan keselamatan kerja di area gudang.',
            'location' => 'Semarang',
            'work_type' => 'onsite',
            'salary_note' => 'Rp4.200.000 - Rp5.000.000',
            'status' => JobStatus::Approved,
            'required' => ['Manajemen Stok', 'Kepatuhan Keselamatan Kerja'],
            'optional' => ['Kerja Tim'],
            'accommodations' => ['akses-kursi-roda', 'peralatan-kerja-ergonomis'],
        ],
        [
            'title' => 'Asisten Media Sosial',
            'description' => 'Menjadwalkan konten dan merespons pesan komunitas di media sosial.',
            'location' => 'Yogyakarta',
            'work_type' => 'remote',
            'salary_note' => 'Rp3.800.000 - Rp4.800.000',
            'status' => JobStatus::Pending,
            'required' => ['Media Sosial', 'Penggunaan Smartphone'],
            'optional' => ['Fotografi Produk'],
            'accommodations' => ['bekerja-jarak-jauh'],
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employer = User::query()->where('email', 'employer@kitara.test')->firstOrFail();
        $admin = User::query()->where('email', 'admin@kitara.test')->firstOrFail();
        $skills = Skill::query()->get()->keyBy('name');
        $accommodations = Accommodation::query()->get()->keyBy('slug');

        foreach (self::JOBS as $data) {
            $job = Job::query()->updateOrCreate(
                ['employer_id' => $employer->id, 'title' => $data['title']],
                [
                    'description' => $data['description'],
                    'location' => $data['location'],
                    'work_type' => $data['work_type'],
                    'salary_note' => $data['salary_note'],
                    'deadline_at' => now()->addDays(45),
                    'status' => $data['status'],
                    'reviewed_by' => $data['status'] === JobStatus::Pending ? null : $admin->id,
                    'reviewed_at' => $data['status'] === JobStatus::Pending ? null : now(),
                ],
            );

            $skillSync = [];
            foreach ($data['required'] as $name) {
                $skillSync[$skills->get($name)->id] = ['type' => SkillType::Required->value];
            }
            foreach ($data['optional'] as $name) {
                $skillSync[$skills->get($name)->id] = ['type' => SkillType::Optional->value];
            }
            $job->skills()->sync($skillSync);

            $accommodationIds = [];
            foreach ($data['accommodations'] as $slug) {
                $accommodationIds[] = $accommodations->get($slug)->id;
            }
            $job->accommodations()->sync($accommodationIds);
        }
    }
}

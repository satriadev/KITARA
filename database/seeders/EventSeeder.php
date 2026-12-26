<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\EventStatus;
use App\Enums\EvidenceType;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Realistic demo events across Indonesia with names, dates,
     * descriptions, categories, venues, and geographical coordinates.
     */
    private const DEMO_EVENTS = [
        [
            'title' => 'Job Fair Inklusif & Temu Bakat Disabilitas Nasional 2026',
            'category' => 'Karier & Ketenagakerjaan',
            'description' => 'Pameran kesempatan kerja inklusif yang mempertemukan lebih dari 20 perusahaan ramah disabilitas dengan pencari kerja Tuli, Netra, Daksa, dan Neurodivergen. Dilengkapi fasilitas juru bahasa isyarat, jalur landai kursi roda, pemandu tunanetra, dan sesi konseling karier langsung.',
            'starts_in_days' => 7,
            'start_time' => '08:30',
            'location' => 'Auditorium Perpustakaan Nasional RI Lt. 2, Jl. Medan Merdeka Selatan No. 11',
            'latitude' => -6.180495,
            'longitude' => 106.826880,
            'city' => 'Jakarta Pusat',
            'is_online' => false,
            'needs' => [
                'types' => ['volunteer', 'goods'],
                'notes' => 'Dibutuhkan 10 relawan pendamping mobilitas dan 4 juru bahasa isyarat (JBI).',
            ],
            'fund_plan' => 'Acara gratis tanpa pungutan biaya bagi pencari kerja.',
            'organizer_name' => 'Pusat Karier Difabel Mandiri',
            'whatsapp_number' => '6281211112222',
            'contact_consent' => true,
            'evidence_type' => EvidenceType::SocialLink,
            'evidence_url' => 'https://example.org/karir-difabel',
            'status' => EventStatus::Approved,
        ],
        [
            'title' => 'Lokakarya Aksesibilitas Web & UI/UX Ramah Pembaca Layar',
            'category' => 'Teknologi & Desain',
            'description' => 'Workshop praktis perancangan antarmuka digital berbasis pedoman WCAG 2.2. Mengajarkan pengujian pembaca layar (screen reader), navigasi keyboard penuh, dan rasio kontras warna untuk desainer dan pengembang web.',
            'starts_in_days' => 10,
            'start_time' => '10:00',
            'location' => 'Bandung Creative Hub (Ruang Workshop Lt. 3), Jl. Laswi No. 7',
            'latitude' => -6.919722,
            'longitude' => 107.628889,
            'city' => 'Bandung',
            'is_online' => false,
            'needs' => [
                'types' => ['volunteer'],
                'notes' => 'Dibutuhkan 3 relawan teknis pendamping praktik komputer.',
            ],
            'fund_plan' => 'Didukung oleh hibah ruang kreatif Kota Bandung.',
            'organizer_name' => 'Inklusi Digital Indonesia',
            'whatsapp_number' => '6281233334444',
            'contact_consent' => true,
            'evidence_type' => EvidenceType::SocialLink,
            'evidence_url' => 'https://example.org/inklusi-digital',
            'status' => EventStatus::Approved,
        ],
        [
            'title' => 'Pameran Seni Rupa & Kriya Inklusif: Karya Ragam Jiwa',
            'category' => 'Seni & Budaya',
            'description' => 'Pameran seni visual, patung taktil, dan kriya tekstil karya 30 seniman difabel. Seluruh area pameran dilengkapi deskripsi audio untuk pengunjung netra dan jalur pemandu lantai taktil.',
            'starts_in_days' => 18,
            'start_time' => '09:30',
            'location' => 'Galeri Balai Pemuda Surabaya, Jl. Gubernur Suryo No. 15',
            'latitude' => -7.262842,
            'longitude' => 112.744158,
            'city' => 'Surabaya',
            'is_online' => false,
            'needs' => [
                'types' => ['volunteer', 'fund'],
                'notes' => 'Dibutuhkan 6 relawan pemandu galeri dan bantuan dana cetak katalog braille.',
            ],
            'fund_plan' => 'Target dana Rp2.000.000 untuk pencetakan 100 eksemplar buklet braille dan narasi audio.',
            'organizer_name' => 'Sanggar Seni Difabel Harapan',
            'whatsapp_number' => '6281255556666',
            'contact_consent' => true,
            'evidence_type' => EvidenceType::SocialLink,
            'evidence_url' => 'https://example.org/seni-ragam-jiwa',
            'status' => EventStatus::Approved,
        ],
        [
            'title' => 'Festival Olahraga Adaptif & Lari Gembira Inklusif',
            'category' => 'Olahraga & Kesehatan',
            'description' => 'Ajang jalan sehat dan lari santai 3K/5K bersama buddy runner untuk penyandang tunanetra, pengguna kursi roda, dan peserta umum. Menumbuhkan semangat kebersamaan dan kesehatan fisik.',
            'starts_in_days' => 25,
            'start_time' => '06:30',
            'location' => 'Plaza Barat Stadion Manahan, Jl. Adi Sucipto No. 1',
            'latitude' => -7.553952,
            'longitude' => 110.803362,
            'city' => 'Surakarta',
            'is_online' => false,
            'needs' => [
                'types' => ['volunteer', 'goods'],
                'notes' => 'Dibutuhkan 15 relawan pendamping lari (buddy runner) dan 2 pos air mineral.',
            ],
            'fund_plan' => 'Didukung oleh swadaya komunitas pelari dan sponsor lokal.',
            'organizer_name' => 'Komunitas Olahraga Sehat Inklusif',
            'whatsapp_number' => '6281277778888',
            'contact_consent' => true,
            'evidence_type' => EvidenceType::SocialLink,
            'evidence_url' => 'https://example.org/olahraga-adaptif',
            'status' => EventStatus::Approved,
        ],
        [
            'title' => 'Temu Wicara Aksesibilitas Publik & Pelatihan Fasilitas Inklusif',
            'category' => 'Sosial & Advokasi',
            'description' => 'Dialog interaktif bersama perwakilan pengelola transportasi dan dinas terkait mengenai standarisasi jalur ramah difabel dan pelayanan publik inklusif di wilayah Bali.',
            'starts_in_days' => 20,
            'start_time' => '14:00',
            'location' => 'Wantilan Taman Budaya Bali (Art Center), Jl. Nusa Indah No. 1',
            'latitude' => -8.653421,
            'longitude' => 115.234152,
            'city' => 'Denpasar',
            'is_online' => false,
            'needs' => [
                'types' => ['volunteer'],
                'notes' => 'Dibutuhkan 2 relawan notulen dan penerima tamu.',
            ],
            'fund_plan' => 'Ruang pertemuan difasilitasi oleh pengelola Taman Budaya.',
            'organizer_name' => 'Forum Bali Ramah Disabilitas',
            'whatsapp_number' => '6281288889999',
            'contact_consent' => true,
            'evidence_type' => EvidenceType::SocialLink,
            'evidence_url' => 'https://example.org/bali-ramah-disabilitas',
            'status' => EventStatus::Approved,
        ],
        [
            'title' => 'Pelatihan Coding & Literasi AI untuk Talenta Disabilitas',
            'category' => 'Pendidikan & Teknologi',
            'description' => 'Pelatihan pemrograman dasar Python dan pemanfaatan perangkat AI modern untuk membantu otomatisasi pekerjaan administratif dan penulisan bagi talenta difabel.',
            'starts_in_days' => 12,
            'start_time' => '09:00',
            'location' => 'Gedung ICT Center Universitas Diponegoro, Jl. Prof. Sudarto No. 13',
            'latitude' => -7.050556,
            'longitude' => 110.438889,
            'city' => 'Semarang',
            'is_online' => false,
            'needs' => [
                'types' => ['volunteer', 'goods'],
                'notes' => 'Dibutuhkan 4 relawan mentor koding dasar.',
            ],
            'fund_plan' => 'Didukung oleh hibah laboratorium komputer kampus.',
            'organizer_name' => 'Komunitas Koding Inklusif Semarang',
            'whatsapp_number' => '6281244445555',
            'contact_consent' => true,
            'evidence_type' => EvidenceType::SocialLink,
            'evidence_url' => 'https://example.org/koding-inklusif',
            'status' => EventStatus::Approved,
        ],
        [
            'title' => 'Seminar Nasional: Menembus Batas Karier Remote Global untuk Talenta Difabel',
            'category' => 'Karier & Teknologi',
            'description' => 'Seminar tatap muka yang membahas peluang kerja jarak jauh internasional di bidang data, penulisan, dan desain. Peserta mempelajari tips portofolio, wawancara kerja, dan assistive technology dalam alur kerja profesional.',
            'starts_in_days' => 5,
            'start_time' => '13:30',
            'location' => 'Auditorium Perpustakaan Nasional RI, Jl. Medan Merdeka Selatan No. 11',
            'latitude' => -6.180495,
            'longitude' => 106.826880,
            'city' => 'Jakarta Pusat',
            'is_online' => false,
            'needs' => [
                'types' => ['volunteer'],
                'notes' => 'Dibutuhkan 2 juru bahasa isyarat dan operator acara.',
            ],
            'fund_plan' => 'Acara gratis dan terbuka untuk umum.',
            'organizer_name' => 'Talenta Inklusif Mandiri',
            'whatsapp_number' => '6281299990000',
            'contact_consent' => true,
            'evidence_type' => EvidenceType::SocialLink,
            'evidence_url' => 'https://example.org/talenta-inklusif',
            'status' => EventStatus::Approved,
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organizer = User::query()->where('email', 'volunteer@kitara.test')->first()
            ?? User::factory()->general()->create(['email' => 'volunteer@kitara.test', 'name' => 'Dewi Relawan']);

        Event::query()
            ->where('title', 'Webinar Nasional: Menembus Batas Karier Remote Global untuk Talenta Difabel')
            ->update(['title' => 'Seminar Nasional: Menembus Batas Karier Remote Global untuk Talenta Difabel']);

        $participants = User::query()->whereIn('email', [
            'applicant.deaf@kitara.test',
            'applicant.physical@kitara.test',
            'employer@kitara.test',
        ])->get();

        foreach (self::DEMO_EVENTS as $data) {
            $event = Event::query()->updateOrCreate(
                ['title' => $data['title']],
                [
                    'organizer_id' => $organizer->id,
                    'category' => $data['category'],
                    'description' => $data['description'],
                    'starts_at' => now()->addDays($data['starts_in_days'])
                        ->setTimeFromTimeString($data['start_time']),
                    'location' => $data['location'],
                    'latitude' => $data['latitude'],
                    'longitude' => $data['longitude'],
                    'is_online' => $data['is_online'],
                    'needs' => $data['needs'],
                    'fund_plan' => $data['fund_plan'],
                    'organizer_name' => $data['organizer_name'],
                    'city' => $data['city'],
                    'whatsapp_number' => $data['whatsapp_number'],
                    'contact_consent' => $data['contact_consent'],
                    'evidence_type' => $data['evidence_type'],
                    'evidence_path' => null,
                    'evidence_url' => $data['evidence_url'],
                    'status' => $data['status'],
                ],
            );

            if ($participants->isNotEmpty()) {
                $event->participants()->syncWithoutDetaching($participants->pluck('id')->all());
            }
        }
    }
}

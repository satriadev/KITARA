<?php

declare(strict_types=1);

/*
 * Data demo Komunitas dan acara (C-03). SEMUA nama, organisasi, nomor, dan tautan FIKTIF.
 * Nomor WhatsApp 62812000000xx dan domain example.org hanya contoh; jangan diganti dengan nomor atau akun asli.
 *
 * - extra_users: akun tambahan (kata sandi sama dengan akun demo lain).
 * - posts/comments: author, reporter, dan admin dirujuk lewat email akun.
 * - events: starts_in_days dihitung dari saat seeding (now()->addDays(n)), start_time format H:i.
 * - reports: target menunjuk indeks posts (dan comments) pada berkas ini.
 */
return [
    'extra_users' => [
        [
            'name' => 'Ayu Lestari',
            'email' => 'volunteer2@kitara.test',
            'role' => 'general',
        ],
        [
            'name' => 'Akun Contoh (spam)',
            'email' => 'spam.demo@kitara.test',
            'role' => 'general',
        ],
    ],
    'posts' => [
        [
            'author' => 'applicant.deaf@kitara.test',
            'posted_days_ago' => 6,
            'body' => 'Hari ini saya selesai latihan wawancara dari modul pelatihan KITARA. Yang paling membantu: menyiapkan jawaban tertulis untuk pertanyaan "ceritakan tentang diri Anda". Ada yang punya pengalaman wawancara dengan juru bahasa isyarat?',
            'comments' => [
                [
                    'author' => 'volunteer@kitara.test',
                    'commented_days_ago' => 5,
                    'body' => 'Terima kasih sudah berbagi! Di kelas isyarat yang kami adakan nanti, kami juga membahas simulasi wawancara.',
                ],
                [
                    'author' => 'applicant.physical@kitara.test',
                    'commented_days_ago' => 5,
                    'body' => 'Saya minta pertanyaan dikirim tertulis lebih dulu, dan itu cukup membantu.',
                ],
            ],
        ],
        [
            'author' => 'applicant.physical@kitara.test',
            'posted_days_ago' => 5,
            'body' => 'Tips untuk teman-teman: saat melihat lowongan, cek label akomodasinya (akses kursi roda, jam kerja fleksibel). Ada yang tahu cara sopan menanyakan hal ini ke HRD?',
            'comments' => [
                [
                    'author' => 'employer@kitara.test',
                    'commented_days_ago' => 4,
                    'body' => 'Dari sisi pemberi kerja, kami senang ditanya sejak awal. Tulis saja di pesan lamaran apa yang membantu Anda bekerja optimal.',
                ],
            ],
        ],
        [
            'author' => 'volunteer@kitara.test',
            'posted_days_ago' => 4,
            'body' => 'Kami membuka Kelas Bahasa Isyarat Dasar untuk pemula. Detail dan pendaftaran ada di menu Acara. Mohon bantu bagikan ya!',
            'comments' => [
                [
                    'author' => 'applicant.deaf@kitara.test',
                    'commented_days_ago' => 3,
                    'body' => 'Keren! Semoga ada sesi untuk keluarga teman dengar juga.',
                ],
            ],
        ],
        [
            'author' => 'employer@kitara.test',
            'posted_days_ago' => 3,
            'body' => 'Kami membuka lowongan admin data dan desain dasar, terbuka untuk pelamar penyandang disabilitas. Tersedia jam kerja fleksibel dan komunikasi tertulis. Silakan cek menu Lowongan.',
            'comments' => [
                [
                    'author' => 'spam.demo@kitara.test',
                    'commented_days_ago' => 2,
                    'body' => 'Lowongan ini percuma, kalian cuma cari muka. Tidak ada gunanya sama sekali.',
                ],
            ],
        ],
        [
            'author' => 'applicant.deaf@kitara.test',
            'posted_days_ago' => 2,
            'body' => 'Saya mengajari keluarga BISINDO di rumah, tetapi mereka sering lupa abjad jari. Ada tips latihan sehari-hari?',
            'comments' => [
                [
                    'author' => 'volunteer2@kitara.test',
                    'commented_days_ago' => 1,
                    'body' => 'Coba mengeja nama benda di sekitar rumah setiap hari, lima menit saja, lalu minta teman Tuli mengoreksi.',
                ],
                [
                    'author' => 'applicant.physical@kitara.test',
                    'commented_days_ago' => 1,
                    'body' => 'Setuju, konsisten lebih penting daripada lama.',
                ],
            ],
        ],
        [
            'author' => 'spam.demo@kitara.test',
            'posted_days_ago' => 1,
            'body' => 'PELUANG KERJA DARI RUMAH!!! Gaji Rp10 juta per minggu tanpa pengalaman. Cukup transfer biaya administrasi Rp200.000 ke rekening 0000-00-000000-0 (contoh) lalu kirim bukti. Slot terbatas, buruan!',
            'comments' => [],
        ],
    ],
    'events' => [
        [
            'organizer' => 'volunteer@kitara.test',
            'category' => 'Pendidikan & Bahasa',
            'title' => 'Kelas Bahasa Isyarat Dasar (BISINDO) untuk Pemula',
            'description' => 'Kelas pengenalan BISINDO selama setengah hari: abjad jari, salam sehari-hari, dan etika berkomunikasi dengan teman Tuli. Terbuka untuk umum dan keluarga penyandang disabilitas. Dipandu oleh penutur Tuli dari komunitas setempat.',
            'starts_in_days' => 14,
            'start_time' => '09:00',
            'location' => 'Taman Budaya Yogyakarta (Gedung Societet Militair), Jl. Sriwedani No. 1',
            'latitude' => -7.800185,
            'longitude' => 110.368541,
            'is_online' => false,
            'needs' => [
                'types' => ['volunteer', 'goods', 'fund'],
                'notes' => 'Dibutuhkan 4 relawan pendamping, 1 proyektor, dan bantuan konsumsi untuk sekitar 40 peserta.',
            ],
            'fund_plan' => 'Estimasi anggaran Rp1.250.000: konsumsi 40 peserta Rp600.000, cetak modul dan alat tulis Rp350.000, honor pengajar Rp300.000. Sisa dana (jika ada) dikembalikan ke kas komunitas dan dilaporkan di grup acara.',
            'organizer_name' => 'Komunitas Ruang Isyarat (contoh)',
            'city' => 'Yogyakarta',
            'whatsapp_number' => '6281200000001',
            'contact_consent' => true,
            'evidence_type' => 'social_link',
            'evidence_url' => 'https://example.org/ruang-isyarat',
            'status' => 'approved',
            'review' => [
                'admin' => 'admin@kitara.test',
                'decision' => 'approved',
                'note' => 'Identitas komunitas dan rencana anggaran sudah jelas.',
                'reviewed_days_ago' => 3,
            ],
            'participants' => [
                'applicant.deaf@kitara.test',
                'applicant.physical@kitara.test',
                'employer@kitara.test',
            ],
        ],
        [
            'organizer' => 'volunteer2@kitara.test',
            'category' => 'Karier & Ketenagakerjaan',
            'title' => 'Temu Kerja Inklusif: Simulasi Wawancara bersama Pemberi Kerja',
            'description' => 'Sesi daring untuk berlatih wawancara kerja. Pemberi kerja dari beberapa bidang akan memberi umpan balik. Tersedia juru bahasa isyarat dan teks langsung. Gratis untuk peserta.',
            'starts_in_days' => 21,
            'start_time' => '13:00',
            'location' => 'Daring (tautan dibagikan setelah mendaftar)',
            'is_online' => true,
            'needs' => [
                'types' => ['volunteer'],
                'notes' => 'Dibutuhkan 2 juru bahasa isyarat dan 3 relawan moderator.',
            ],
            'fund_plan' => 'Acara gratis dan tidak ada penggalangan dana.',
            'organizer_name' => 'Relawan Karier Setara (contoh)',
            'city' => 'Bandung',
            'whatsapp_number' => '6281200000003',
            'contact_consent' => true,
            'evidence_type' => 'social_link',
            'evidence_url' => 'https://example.org/relawan-karier-setara',
            'status' => 'pending',
            'review' => null,
            'participants' => [],
        ],
        [
            'organizer' => 'volunteer@kitara.test',
            'category' => 'Bantuan Sosial',
            'title' => 'Donasi Kursi Roda dan Alat Bantu Dengar',
            'description' => 'Kami mengumpulkan donasi dana dan barang untuk membantu pengadaan alat bantu bagi penyandang disabilitas yang membutuhkan.',
            'starts_in_days' => 30,
            'start_time' => '10:00',
            'location' => 'Sekretariat komunitas, Jl. Contoh No. 5',
            'latitude' => -7.275841,
            'longitude' => 112.755123,
            'is_online' => false,
            'needs' => [
                'types' => ['fund', 'goods'],
                'notes' => 'Mengumpulkan donasi dana dan barang untuk 5 penerima manfaat.',
            ],
            'fund_plan' => 'Dana akan dipakai untuk membeli alat bantu.',
            'organizer_name' => 'Peduli Alat Bantu (contoh)',
            'city' => 'Surabaya',
            'whatsapp_number' => '6281200000002',
            'contact_consent' => true,
            'evidence_type' => 'social_link',
            'evidence_url' => 'https://example.org/peduli-alat-bantu',
            'status' => 'revision_requested',
            'review' => [
                'admin' => 'admin@kitara.test',
                'decision' => 'revision_requested',
                'note' => 'Rencana penggunaan dana belum rinci. Mohon cantumkan target jumlah, rincian anggaran, gambaran penerima manfaat (tanpa data pribadi), dan bukti keberadaan komunitas.',
                'reviewed_days_ago' => 1,
            ],
            'participants' => [],
        ],
    ],
    'reports' => [
        [
            'reporter' => 'applicant.physical@kitara.test',
            'target' => [
                'type' => 'post',
                'post_index' => 5,
            ],
            'reason' => 'Penipuan: meminta transfer uang dengan janji gaji yang tidak masuk akal.',
            'status' => 'open',
        ],
        [
            'reporter' => 'employer@kitara.test',
            'target' => [
                'type' => 'comment',
                'post_index' => 3,
                'comment_index' => 0,
            ],
            'reason' => 'Komentar kasar dan tidak membangun.',
            'status' => 'open',
        ],
    ],
];

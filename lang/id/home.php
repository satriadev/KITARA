<?php

declare(strict_types=1);

return [
    'hero' => [
        'headline_prefix' => 'Kerja Sesuai ',
        'headline_highlight' => 'Keahlian,',
        'headline_suffix' => ' Menembus Keterbatasan',
        'subheadline' => 'KITARA mempertemukan penyandang disabilitas dengan lowongan, pelatihan, dan komunitas yang saling membangun menjunjung kesetaraan.',
        'cta_primary' => 'Daftar',
        'cta_secondary' => 'Cari Lowongan',
        'actions' => [
            'jobs' => 'Cari Lowongan',
            'trainings' => 'Lihat Pelatihan',
            'create_event' => 'Buat Acara',
            'events' => 'Lihat Acara',
            'create_job' => 'Pasang Lowongan',
            'employer_jobs' => 'Lowongan Saya',
            'admin_dashboard' => 'Panel Admin',
            'admin_jobs' => 'Moderasi Lowongan',
        ],
        'profile_link' => 'Buka profil',
        'illustration_alt' => 'Ilustrasi dua orang penyandang disabilitas dengan pakaian biru dan kuning, dikelilingi label Lowongan, Acara, Komunitas, dan Pelatihan.',
    ],

    'problem' => [
        'heading' => 'Mengapa KITARA ada',
        'lead' => 'Banyak penyandang disabilitas punya keahlian, tetapi proses rekrutmen dan informasi kerja belum dirancang untuk akses yang setara.',
        'stats' => [
            'productive' => [
                'value' => '±17 juta',
                'description' => 'Penyandang disabilitas usia produktif di Indonesia. Kelompok besar ini seharusnya punya akses kerja setara.',
                'source_label' => 'UU No. 8 Tahun 2016 / Laporan KITARA',
                'source_url' => null,
            ],
            'workforce' => [
                'value' => '±45%',
                'description' => 'Yang bekerja mayoritas masih di sektor nonformal. Sering kali bukan karena kurang mampu, melainkan karena saringan lowongan dan alur seleksi yang belum aksesibel.',
                'source_label' => 'BPS, dilaporkan Liputan6 (15 Des 2025)',
                'source_url' => 'https://www.liputan6.com/disabilitas/read/6236336/hanya-45-persen-penyandang-disabilitas-usia-kerja-yang-bekerja-mayoritas-di-sektor-nonformal',
            ],
            'absorbed' => [
                'value' => '944',
                'description' => 'Tenaga kerja terserap di 16 provinsi (2024). Hal ini menunjukkan jalur rekrutmen formal yang ramah disabilitas masih sangat sempit.',
                'source_label' => 'Kemnaker, dilaporkan Katadata (22 Mei 2025)',
                'source_url' => 'https://katadata.co.id/berita/industri/682eee2e588d7/menaker-godok-aturan-khusus-perusahaan-wajib-rekrut-minimal-1-karyawan-difabel',
            ],
        ],
    ],

    'steps' => [
        'heading' => 'Tiga langkah menuju pekerjaan yang cocok',
        'intro' => 'Setiap langkah menyiapkan Anda ke langkah berikutnya, dari mengisi keahlian sampai memantau lamaran.',
        'items' => [
            [
                'title' => 'Isi keahlian Anda',
                'description' => 'Centang keahlian dari daftar. Tidak perlu CV yang rumit.',
                'image' => 'images/view/welcome/how-it-works/isi-keahlian.webp',
                'image_alt' => 'Seseorang mencentang keahlian Data Entry, Desain Grafis, dan Administrasi pada daftar keahlian.',
                'image_width' => 677,
                'image_height' => 714,
            ],
            [
                'title' => 'Lihat kecocokan',
                'description' => 'Setiap lowongan menampilkan persentase kecocokan, keahlian yang sudah cocok, dan yang masih kurang.',
                'image' => 'images/view/welcome/how-it-works/lihat-kecocokan.webp',
                'image_alt' => 'Seseorang menunjuk kartu kecocokan lowongan 87 persen dengan label Excel dan Admin.',
                'image_width' => 656,
                'image_height' => 714,
            ],
            [
                'title' => 'Latih, lalu lamar',
                'description' => 'Keahlian yang kurang langsung terhubung ke modul pelatihan. Setelah siap, lamar dan pantau statusnya.',
                'image' => 'images/view/welcome/how-it-works/latih-lamar.webp',
                'image_alt' => 'Dua orang merayakan pelatihan selesai dan lamaran terkirim.',
                'image_width' => 711,
                'image_height' => 714,
            ],
        ],
    ],

    'features' => [
        'heading' => 'Satu tempat untuk bekerja, belajar, dan terhubung',
        'intro' => 'Empat fitur utama KITARA. Pilih kartu untuk melihat ilustrasi dan penjelasannya.',
        'open_label' => 'Lihat penjelasan',
        'items' => [
            'jobs' => [
                'title' => 'Lowongan berbobot keahlian',
                'description' => 'Cocokkan keahlian wajib dan pelengkap, lengkap dengan label akomodasi kerja.',
                'detail' => 'Temukan lowongan yang selaras dengan keahlian Anda. Setiap lowongan menampilkan persentase kecocokan, keahlian yang sudah cocok dan yang masih kurang, label akomodasi kerja, serta saran pelatihan sebelum Anda melamar.',
                'image' => 'images/view/welcome/feat/cari-lowongan.webp',
                'image_alt' => 'Ilustrasi seseorang mencari lowongan di KITARA dengan kartu kecocokan dan label akomodasi kerja.',
                'image_width' => 2928,
                'image_height' => 2215,
                'cta' => 'Cari lowongan',
            ],
            'training' => [
                'title' => 'Pelatihan dan bahasa isyarat',
                'description' => 'Analisis kesenjangan keahlian, modul pelatihan bertahap, dan pelajaran BISINDO dengan transkrip serta kuis.',
                'detail' => 'Lihat keahlian yang perlu ditingkatkan dari lowongan incaran, lalu pelajari modul pelatihan yang relevan langkah demi langkah. Pelajaran bahasa isyarat BISINDO tersedia dengan transkrip teks dan kuis untuk mengukur pemahaman.',
                'image' => 'images/view/welcome/feat/pelatihan-bahasa.webp',
                'image_alt' => 'Ilustrasi modul pelatihan KITARA dan pelajaran bahasa isyarat BISINDO dengan transkrip.',
                'image_width' => 2928,
                'image_height' => 2215,
                'cta' => 'Lihat pelatihan',
                'cta_secondary' => 'Belajar bahasa isyarat',
            ],
            'community' => [
                'title' => 'Komunitas inklusif',
                'description' => 'Berbagi cerita, saling menanggapi, dan belajar dari pengalaman komunitas yang dimoderasi.',
                'detail' => 'Tulis cerita atau pertanyaan, beri tanggapan yang saling menguatkan, dan temukan informasi seputar dunia kerja inklusif. Konten yang melanggar dapat dilaporkan dan diperiksa Admin agar ruang tetap aman.',
                'image' => 'images/view/welcome/feat/komunitas.webp',
                'image_alt' => 'Ilustrasi seseorang berbagi cerita di ruang komunitas KITARA.',
                'image_width' => 2928,
                'image_height' => 2243,
                'cta' => 'Buka komunitas',
            ],
            'events' => [
                'title' => 'Acara inklusif',
                'description' => 'Temukan acara yang diselenggarakan relawan dan terverifikasi Admin, lengkap dengan lokasi, kebutuhan, dan kontak penyelenggara.',
                'detail' => 'Lihat jadwal dan lokasi acara dalam daftar atau peta, lalu baca kebutuhan dukungan yang disiapkan penyelenggara. Setiap acara diperiksa Admin sebelum tampil, dan Anda dapat bergabung untuk mengikuti kabar terbarunya.',
                'image' => 'images/view/welcome/feat/acara.webp',
                'image_alt' => 'Ilustrasi seseorang mengumumkan acara inklusif di KITARA dengan peta lokasi dan daftar acara.',
                'image_width' => 2928,
                'image_height' => 2279,
                'cta' => 'Lihat acara',
            ],
        ],
    ],

    'accessibility' => [
        'heading' => 'Sesuaikan tampilan sesuai kebutuhan Anda',
        'intro' => 'Coba sekarang, tanpa perlu akun.',
        'font_size_label' => 'Ukuran teks',
        'font_sizes' => [
            'normal' => 'Normal',
            'large' => 'Besar',
            'xlarge' => 'Sangat besar',
        ],
        'high_contrast_label' => 'Kontras tinggi',
        'active' => 'aktif',
        'inactive' => 'nonaktif',
        'sample_text' => 'KITARA membantu Anda menemukan pekerjaan sesuai keahlian.',
        'speak' => 'Bacakan',
        'stop' => 'Berhenti',
        'unsupported_speech' => 'Peramban Anda belum mendukung fitur pembacaan suara otomatis.',
    ],

    'roles' => [
        'heading' => 'Untuk siapa KITARA?',
        'intro' => 'Tiga peran dalam satu ekosistem kerja yang saling terhubung dan diverifikasi.',
        'cta' => 'Daftar',
        'badge_soon' => 'Segera',
        'items' => [
            'applicant' => [
                'icon' => 'user',
                'title' => 'Pelamar',
                'description' => 'Cari lowongan, latihan kerja, belajar bahasa isyarat, dan bergabung di komunitas.',
                'points' => [
                    'Persentase kecocokan keahlian',
                    'Saran pelatihan dan pelajaran BISINDO',
                    'Komunitas inklusif yang dimoderasi',
                ],
            ],
            'employer' => [
                'icon' => 'building-office-2',
                'title' => 'Pemberi kerja',
                'description' => 'Pasang lowongan dengan akomodasi yang jelas dan lihat pelamar paling cocok lebih dulu.',
                'points' => [
                    'Label akomodasi kerja yang transparan',
                    'Pelamar paling cocok tampil lebih dulu',
                    'Moderasi Admin sebelum lowongan tayang',
                ],
            ],
            'volunteer' => [
                'icon' => 'hand-raised',
                'title' => 'Relawan',
                'description' => 'Selenggarakan acara untuk penyandang disabilitas, diverifikasi Admin.',
                'points' => [
                    'Publikasikan acara lengkap dengan lokasi',
                    'Verifikasi Admin sebelum tampil',
                    'Pantau daftar peserta yang bergabung',
                ],
            ],
        ],
    ],

    'trust' => [
        'heading' => 'Dibangun dengan hati-hati',
        'items' => [
            'Lowongan dan acara diperiksa Admin sebelum tampil.',
            'KITARA tidak memproses dana. Kontribusi dikoordinasikan langsung dengan penyelenggara yang terverifikasi.',
            'Data pribadi dilindungi sesuai UU 27/2022. Dokumen verifikasi disimpan privat dan dihapus setelah keputusan.',
        ],
    ],

    'cta' => [
        'heading' => 'Mulai dari keahlian yang sudah Anda punya',
        'description' => 'Buat profil singkat, lihat kecocokan lowongan secara transparan, dan terhubung dengan pelatihan maupun komunitas inklusif.',
        'primary' => 'Daftar gratis',
        'secondary' => 'Masuk',
        'points' => [
            'Gratis untuk mendaftar',
            'Lowongan dan acara terverifikasi',
            'Tanpa pemrosesan dana',
        ],
    ],
];

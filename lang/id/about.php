<?php

declare(strict_types=1);

return [
    'meta_description' => 'Apa itu KITARA, mengapa ia ada, komitmen aksesibilitas, cara kerja teknis, dan kredit di baliknya.',
    'external' => 'situs eksternal',

    'sections' => [
        'tentang' => 'Pengantar',
        'latar-belakang' => 'Latar belakang',
        'yang-kami-bangun' => 'Yang kami bangun',
        'nilai' => 'Nilai kami',
        'aksesibilitas' => 'Komitmen aksesibilitas',
        'kepercayaan' => 'Kepercayaan dan privasi',
        'tim' => 'Tim',
        'teknis' => 'Di balik layar',
        'kredit' => 'Kredit dan sumber',
        'kontak' => 'Kontak dan umpan balik',
    ],

    'toc' => [
        'label' => 'Isi halaman',
        'heading' => 'Isi halaman',
    ],

    'intro' => [
        'heading' => 'Tentang KITARA',
        'paragraphs' => [
            'KITARA (Kita Setara) adalah platform kerja inklusif yang mempertemukan penyandang disabilitas dengan lowongan, pelatihan, dan komunitas yang setara.',
            'Kami percaya seseorang dinilai dari keahliannya, bukan keterbatasannya.',
        ],
        'skip_to_tech' => 'Lompat ke bagian teknis',
    ],

    'background' => [
        'heading' => 'Mengapa KITARA ada',
        'paragraphs' => [
            'Undang-Undang Nomor 8 Tahun 2016 menjamin hak penyandang disabilitas untuk memperoleh pekerjaan tanpa diskriminasi. Kenyataannya, dari sekitar 17 juta penyandang disabilitas usia produktif, sekitar 45 persen yang bekerja dan sebagian besar berada di sektor nonformal.',
            'Proses rekrutmen yang belum aksesibel dan minimnya informasi persiapan kerja menjadi hambatan. KITARA dirancang untuk menurunkan hambatan itu.',
        ],
    ],

    'features' => [
        'heading' => 'Yang kami bangun',
    ],

    'values' => [
        'heading' => 'Nilai kami',
        'items' => [
            [
                'title' => 'Keahlian lebih dulu',
                'description' => 'Kecocokan dihitung dari keahlian, bukan jabatan atau pengalaman formal.',
            ],
            [
                'title' => 'Aksesibilitas sejak awal',
                'description' => 'Dirancang untuk teks besar, kontras tinggi, keyboard, dan pembaca layar.',
            ],
            [
                'title' => 'Transparan',
                'description' => 'Akomodasi kerja tertulis pada setiap lowongan, status lamaran bisa dilacak, acara diverifikasi Admin.',
            ],
            [
                'title' => 'Menghormati privasi',
                'description' => 'Data seperlunya, persetujuan eksplisit, dokumen verifikasi dihapus setelah keputusan.',
            ],
        ],
    ],

    'accessibility' => [
        'heading' => 'Komitmen aksesibilitas',
        'body' => 'Kami menargetkan kesesuaian dengan WCAG 2.2 level AA. Yang sudah tersedia: ukuran teks tiga tingkat, mode kontras tinggi, fitur Bacakan, navigasi penuh dengan keyboard, dan font Atkinson Hyperlegible yang dirancang untuk keterbacaan.',
        'limitations_heading' => 'Batas yang kami ketahui',
        'closing' => 'Menemukan kendala? Beri tahu kami lewat',
        'contact_link' => 'Kontak',
        'closing_no_contact' => 'Menemukan kendala? Kami belum mencantumkan alamat kontak di halaman ini.',
    ],

    'trust' => [
        'heading' => 'Kepercayaan dan privasi',
        'items' => [
            'Lowongan dan acara diperiksa Admin sebelum tampil.',
            'KITARA tidak memproses dana. Kontribusi dikoordinasikan langsung dengan penyelenggara yang terverifikasi.',
            'Data pribadi dilindungi sesuai UU Nomor 27 Tahun 2022. Dokumen verifikasi disimpan privat dan dihapus setelah keputusan.',
        ],
        'privacy_link' => 'Kebijakan Privasi',
        'terms_link' => 'Syarat dan Ketentuan',
    ],

    'team' => [
        'heading' => 'Tim di balik KITARA',
        'intro' => 'KITARA dibuat oleh Tim Banzai sebagai karya Lomba Clean Code INFORMIND FEST Vol. II (subtema SOCIOTECH).',
        'institution_label' => 'Institusi:',
        'demo_notice' => 'Ini versi demo. Lowongan, acara, dan postingan yang tampil adalah data contoh.',
    ],

    'tech' => [
        'heading' => 'Di balik layar',
        'flow_heading' => 'Alur permintaan',
        'flow' => [
            ['title' => 'Rute', 'description' => 'Permintaan masuk melalui rute domain yang sesuai.'],
            ['title' => 'Middleware', 'description' => 'Memeriksa autentikasi, verifikasi OTP, dan izin Policy.'],
            ['title' => 'FormRequest', 'description' => 'Memvalidasi masukan dan menyiapkan pesan galat berbahasa Indonesia.'],
            ['title' => 'Controller', 'description' => 'Menerima permintaan tervalidasi dan memanggil satu service.'],
            ['title' => 'Service', 'description' => 'Menjalankan logika bisnis dan transaksi data.'],
            ['title' => 'Model', 'description' => 'Mengelola relasi, scope, dan akses data melalui Eloquent.'],
            ['title' => 'View', 'description' => 'Merender halaman Blade dan komponen yang aksesibel.'],
        ],
        'stack_heading' => 'Tumpukan teknologi',
        'table_caption' => 'Tumpukan teknologi KITARA',
        'table_headers' => [
            'layer' => 'Lapisan',
            'tech' => 'Teknologi',
        ],
        'quality_heading' => 'Batas kualitas yang ditegakkan di CI',
        'quality' => [
            'method_lines' => 'Panjang method ≤ :limit baris',
            'cyclomatic' => 'Kompleksitas siklomatik ≤ :limit',
            'nesting' => 'Kedalaman nesting ≤ :limit',
            'duplication_percent' => 'Duplikasi kode < :limit%',
            'no_suppressions' => 'Tanpa penekan linter atau berkas baseline',
        ],
        'repo_label' => 'Repositori publik:',
    ],

    'credits' => [
        'heading' => 'Kredit dan sumber',
        'groups' => [
            'fonts' => 'Font',
            'icons' => 'Ikon',
            'images' => 'Gambar',
            'references' => 'Sumber rujukan',
        ],
        'source_link' => 'Lihat sumber',
    ],

    'contact' => [
        'heading' => 'Kontak dan umpan balik',
        'body' => 'Punya pertanyaan, saran, atau menemukan kendala aksesibilitas? Tulis kepada kami.',
    ],

    'cta' => [
        'heading' => 'Mulai dari keahlian yang sudah Anda punya',
        'primary' => 'Daftar gratis',
        'secondary' => 'Masuk',
    ],
];

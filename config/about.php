<?php

declare(strict_types=1);

return [
    'demo_notice' => false,
    'institution' => 'UNUD x INSTIKI',
    'contact_email' => null,
    'repo_url' => 'https://github.com/satriadev/KITARA',
    'team' => [
        ['name' => 'I Putu Satria Mahatama', 'role' => 'Backend dan Arsitektur'],
        ['name' => 'I Komang Putra Mahardika', 'role' => 'Frontend dan Pengujian'],
    ],
    'known_limitations' => [
        'Materi bahasa isyarat disusun dari sumber publik dan belum ditinjau penutur Tuli.',
        'Video bahasa isyarat belum tersedia; pelajaran memakai transkrip teks dan visual situasi.',
        'Peta acara memuat ubin dari OpenStreetMap sehingga membutuhkan koneksi internet.',
    ],
    'tech' => [
        ['layer' => 'Bahasa', 'value' => 'PHP 8.5 (kode kompatibel PHP 8.3 ke atas)'],
        ['layer' => 'Kerangka', 'value' => 'Laravel 13 (arsitektur MVC berlapis service)'],
        ['layer' => 'Tampilan', 'value' => 'Blade Components, Tailwind CSS 4.3, Alpine.js 3'],
        ['layer' => 'Basis data', 'value' => 'MySQL 9.7 LTS (tes memakai SQLite)'],
        ['layer' => 'Build', 'value' => 'Vite 8, Node.js 24 LTS'],
        ['layer' => 'Kualitas kode', 'value' => 'Pint, Larastan (level 6), PHPMD, Pest 4, ESLint, JSCPD'],
        ['layer' => 'CI', 'value' => 'GitHub Actions (PHP 8.3 dan 8.5)'],
    ],
    'quality_limits' => [
        'method_lines' => 25,
        'cyclomatic' => 10,
        'nesting' => 3,
        'duplication_percent' => 5,
    ],
    'credits' => [
        'fonts' => [
            ['name' => 'Atkinson Hyperlegible', 'author' => 'Braille Institute', 'license' => 'SIL OFL 1.1'],
        ],
        'icons' => [
            ['name' => 'Heroicons', 'author' => 'Tailwind Labs', 'license' => 'MIT'],
        ],
        'images' => [
            ['title' => 'Logo KITARA', 'author' => 'Tim Banzai', 'source' => null, 'license' => 'Belum dicatat'],
            ['title' => 'Ilustrasi beranda dan halaman masuk', 'author' => 'Tim Banzai', 'source' => null, 'license' => 'Belum dicatat'],
            ['title' => 'Visual situasi bahasa isyarat', 'author' => 'Tim Banzai', 'source' => null, 'license' => 'Belum dicatat'],
        ],
        'references' => [],
    ],
];

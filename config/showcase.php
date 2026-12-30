<?php

declare(strict_types=1);

return [
    'preview' => [
        'job_title' => 'Staf Administrasi Data',
        'employer' => 'Toko Maju Bersama (contoh)',
        'location' => 'Bandung · Hibrida',
        'requirements' => [
            ['name' => 'Excel', 'type' => 'required'],
            ['name' => 'Komunikasi tulis', 'type' => 'required'],
            ['name' => 'Desain dasar', 'type' => 'optional'],
        ],
        'applicant_skills' => ['Excel', 'Desain dasar'],
        'match_percentage' => 57,
        'matched_skills' => ['Excel', 'Desain dasar'],
        'missing_skills' => ['Komunikasi tulis'],
        'accommodations' => ['Jam kerja fleksibel', 'Komunikasi tertulis'],
        'suggested_training' => 'Komunikasi Tulis di Tempat Kerja',
    ],
    'features' => [
        ['key' => 'jobs', 'icon' => 'briefcase', 'status' => 'ready', 'route' => 'jobs.index'],
        ['key' => 'training', 'icon' => 'academic-cap', 'status' => 'ready', 'route' => 'trainings.index'],
        ['key' => 'sign', 'icon' => 'hand-raised', 'status' => 'ready', 'route' => 'sign-lessons.index'],
        ['key' => 'community', 'icon' => 'user-group', 'status' => 'ready', 'route' => 'community.index'],
        ['key' => 'a11y', 'icon' => 'eye', 'status' => 'ready', 'anchor' => '#aksesibilitas'],
        ['key' => 'admin', 'icon' => 'shield-check', 'status' => 'ready', 'route' => 'admin.dashboard'],
    ],
    'sources' => [
        'workforce' => [
            'label' => 'BPS, dilaporkan Liputan6 (15 Des 2025)',
            'url' => 'https://www.liputan6.com/disabilitas/read/6236336/hanya-45-persen-penyandang-disabilitas-usia-kerja-yang-bekerja-mayoritas-di-sektor-nonformal',
        ],
        'absorbed' => [
            'label' => 'Kemnaker, dilaporkan Katadata (22 Mei 2025)',
            'url' => 'https://katadata.co.id/berita/industri/682eee2e588d7/menaker-godok-aturan-khusus-perusahaan-wajib-rekrut-minimal-1-karyawan-difabel',
        ],
    ],
];

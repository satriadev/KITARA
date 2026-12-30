<?php

declare(strict_types=1);

return [
    'features' => [
        ['key' => 'jobs', 'icon' => 'briefcase', 'status' => 'ready', 'route' => 'jobs.index'],
        [
            'key' => 'training',
            'icon' => 'academic-cap',
            'status' => 'ready',
            'route' => 'trainings.index',
            'secondary_route' => 'sign-lessons.index',
        ],
        ['key' => 'community', 'icon' => 'user-group', 'status' => 'ready', 'route' => 'community.index'],
        ['key' => 'events', 'icon' => 'calendar-days', 'status' => 'ready', 'route' => 'events.index'],
    ],
    'hero_actions' => [
        'applicant' => [
            ['key' => 'jobs', 'route' => 'jobs.index', 'variant' => 'primary', 'icon' => 'briefcase'],
            ['key' => 'trainings', 'route' => 'trainings.index', 'variant' => 'secondary', 'icon' => 'academic-cap'],
        ],
        'general' => [
            ['key' => 'create_event', 'route' => 'events.create', 'variant' => 'primary', 'icon' => 'plus'],
            ['key' => 'events', 'route' => 'events.index', 'variant' => 'secondary', 'icon' => 'calendar-days'],
        ],
        'employer' => [
            ['key' => 'create_job', 'route' => 'employer.jobs.create', 'variant' => 'primary', 'icon' => 'plus'],
            ['key' => 'employer_jobs', 'route' => 'employer.jobs.index', 'variant' => 'secondary', 'icon' => 'briefcase'],
        ],
        'admin' => [
            ['key' => 'admin_dashboard', 'route' => 'admin.dashboard', 'variant' => 'primary', 'icon' => 'shield-check'],
            ['key' => 'admin_jobs', 'route' => 'admin.jobs.pending', 'variant' => 'secondary', 'icon' => 'clipboard-document-list'],
        ],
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

<?php

declare(strict_types=1);

/*
 * Demo learning activity: training progress (1-based steps) and sign-language
 * quiz attempts across multiple demo accounts.
 */
return [
    'training_progress' => [
        [
            'user' => 'rina@kitara.test',
            'training_slug' => 'excel-dasar-untuk-pekerjaan-administrasi',
            'completed_steps' => [1, 2, 3, 4, 5],
            'days_ago' => 7,
        ],
        [
            'user' => 'rina@kitara.test',
            'training_slug' => 'persiapan-menghadapi-wawancara-kerja',
            'completed_steps' => [1, 2, 3],
            'days_ago' => 2,
        ],
        [
            'user' => 'budi@kitara.test',
            'training_slug' => 'mencatat-dan-mengendalikan-persediaan-barang',
            'completed_steps' => [1, 2, 3, 4, 5],
            'days_ago' => 5,
        ],
        [
            'user' => 'budi@kitara.test',
            'training_slug' => 'layanan-pelanggan-yang-ramah-dan-jelas',
            'completed_steps' => [1, 2],
            'days_ago' => 1,
        ],
        [
            'user' => 'sari@kitara.test',
            'training_slug' => 'menulis-email-lamaran-dan-komunikasi-kerja',
            'completed_steps' => [1, 2, 3, 4, 5],
            'days_ago' => 4,
        ],
        [
            'user' => 'sari@kitara.test',
            'training_slug' => 'menyunting-video-promosi-singkat',
            'completed_steps' => [1, 2, 3, 4],
            'days_ago' => 1,
        ],
    ],
    'quiz_attempts' => [
        [
            'user' => 'rina@kitara.test',
            'lesson_title' => 'Mengenal Bahasa Isyarat: SIBI dan BISINDO',
            'wrong_count' => 1,
            'days_ago' => 6,
        ],
        [
            'user' => 'rina@kitara.test',
            'lesson_title' => 'Etika Berkomunikasi dengan Teman Tuli',
            'wrong_count' => 0,
            'days_ago' => 3,
        ],
        [
            'user' => 'budi@kitara.test',
            'lesson_title' => 'Etika Berkomunikasi dengan Teman Tuli',
            'wrong_count' => 1,
            'days_ago' => 4,
        ],
        [
            'user' => 'sari@kitara.test',
            'lesson_title' => 'Abjad Jari dan Mengeja Nama',
            'wrong_count' => 1,
            'days_ago' => 2,
        ],
        [
            'user' => 'dewi@kitara.test',
            'lesson_title' => 'Bekerja dengan Juru Bahasa Isyarat (JBI)',
            'wrong_count' => 0,
            'days_ago' => 1,
        ],
    ],
];

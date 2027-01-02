<?php

declare(strict_types=1);

use App\Enums\ApplicationStatus;

/*
 * Demo applications covering every ApplicationStatus so both applicants'
 * history and employers' candidate lists are populated immediately.
 */
return [
    [
        'job_title' => 'Staf Administrasi',
        'applicant' => 'rina@kitara.test',
        'status' => ApplicationStatus::Interview,
        'days_ago' => 6,
        'message' => 'Saya terbiasa mengelola spreadsheet Excel dan arsip digital. Mohon konfirmasi jika wawancara dapat dibantu teks tertulis.',
    ],
    [
        'job_title' => 'Desainer Grafis Junior',
        'applicant' => 'rina@kitara.test',
        'status' => ApplicationStatus::Accepted,
        'days_ago' => 10,
        'message' => 'Berikut minat saya untuk posisi desain junior. Saya rutin memakai Canva untuk poster edukasi dan konten aksesibel.',
    ],
    [
        'job_title' => 'Customer Service Chat',
        'applicant' => 'rina@kitara.test',
        'status' => ApplicationStatus::Reviewed,
        'days_ago' => 3,
        'message' => 'Saya nyaman berkomunikasi tertulis secara rapi, cepat, dan ramah kepada pelanggan.',
    ],
    [
        'job_title' => 'Admin Entri Data dan Arsip',
        'applicant' => 'rina@kitara.test',
        'status' => ApplicationStatus::Submitted,
        'days_ago' => 1,
        'message' => 'Tertarik bergabung sebagai admin data jarak jauh. Saya teliti menjaga konsistensi format tabel.',
    ],
    [
        'job_title' => 'Operator Gudang',
        'applicant' => 'budi@kitara.test',
        'status' => ApplicationStatus::Interview,
        'days_ago' => 5,
        'message' => 'Saya memiliki pengalaman pencatatan stok masuk-keluar serta selalu mematuhi prosedur keselamatan kerja.',
    ],
    [
        'job_title' => 'Kasir dan Admin Toko',
        'applicant' => 'budi@kitara.test',
        'status' => ApplicationStatus::Submitted,
        'days_ago' => 2,
        'message' => 'Siap bekerja sama dalam tim toko dan melayani pelanggan dengan ramah.',
    ],
    [
        'job_title' => 'Customer Service Chat',
        'applicant' => 'budi@kitara.test',
        'status' => ApplicationStatus::Rejected,
        'days_ago' => 9,
        'message' => 'Saya tertarik belajar melayani pelanggan melalui chat dan memiliki dasar layanan tatap muka.',
    ],
    [
        'job_title' => 'Spesialis Dukungan Email',
        'applicant' => 'sari@kitara.test',
        'status' => ApplicationStatus::Interview,
        'days_ago' => 4,
        'message' => 'Komunikasi tertulis adalah kekuatan utama saya. Saya terbiasa menjawab email terstruktur dan memecahkan kendala dasar.',
    ],
    [
        'job_title' => 'Editor Video Pendek',
        'applicant' => 'sari@kitara.test',
        'status' => ApplicationStatus::Reviewed,
        'days_ago' => 3,
        'message' => 'Saya sering menyunting video promosi singkat lengkap dengan teks takarir yang jelas.',
    ],
    [
        'job_title' => 'Fotografer Katalog Produk',
        'applicant' => 'sari@kitara.test',
        'status' => ApplicationStatus::Rejected,
        'days_ago' => 8,
        'message' => 'Saya senang memotret katalog produk menggunakan pencahayaan alami dan smartphone.',
    ],
];

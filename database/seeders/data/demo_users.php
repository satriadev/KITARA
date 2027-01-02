<?php

declare(strict_types=1);

use App\Enums\DisabilityType;
use App\Enums\Role;

/*
 * Master demo accounts for KITARA. All passwords are "password" and all
 * contacts are fictional (0812000000xx, @kitara.test).
 */
return [
    [
        'email' => 'admin@kitara.test',
        'name' => 'Admin KITARA',
        'role' => Role::Admin,
        'disability_type' => null,
        'phone' => '081200000001',
        'bio' => 'Pengelola moderasi lowongan, acara, dan keamanan komunitas KITARA.',
        'skills' => [],
    ],
    [
        'email' => 'hr@kitara.test',
        'name' => 'PT Sinar Inklusif',
        'role' => Role::Employer,
        'disability_type' => null,
        'phone' => '081200000002',
        'bio' => 'Perusahaan layanan bisnis yang berkomitmen membuka akses kerja inklusif dan akomodasi layak.',
        'skills' => [],
    ],
    [
        'email' => 'hr2@kitara.test',
        'name' => 'CV Karya Mandiri',
        'role' => Role::Employer,
        'disability_type' => null,
        'phone' => '081200000003',
        'bio' => 'Studio kreatif dan operasional digital dengan budaya kerja fleksibel serta komunikasi tertulis.',
        'skills' => [],
    ],
    [
        'email' => 'hr3@kitara.test',
        'name' => 'Ruang Kopi Setara',
        'role' => Role::Employer,
        'disability_type' => null,
        'phone' => '081200000004',
        'bio' => 'Jaringan kedai kopi dan ritel lokal yang memberdayakan barista serta staf layanan disabilitas.',
        'skills' => [],
    ],
    [
        'email' => 'rina@kitara.test',
        'name' => 'Rina Kartika',
        'role' => Role::Applicant,
        'disability_type' => DisabilityType::Deaf,
        'phone' => '081200000011',
        'bio' => 'Lulusan administrasi perkantoran yang teliti mengolah data, membuat dokumen rapi, dan desain visual dasar.',
        'skills' => [
            'Microsoft Excel',
            'Microsoft Word',
            'Entri Data',
            'Pengarsipan',
            'Komunikasi Tulis',
            'Canva',
            'Desain Grafis Dasar',
            'Literasi Komputer',
            'Manajemen Waktu',
        ],
    ],
    [
        'email' => 'budi@kitara.test',
        'name' => 'Budi Santoso',
        'role' => Role::Applicant,
        'disability_type' => DisabilityType::Physical,
        'phone' => '081200000012',
        'bio' => 'Berpengalaman mengelola persediaan barang, pelayanan pelanggan ramah, dan operasional harian berbasis tim.',
        'skills' => [
            'Manajemen Stok',
            'Kepatuhan Keselamatan Kerja',
            'Kerja Tim',
            'Kasir',
            'Customer Service',
            'Layanan Pelanggan',
            'Penggunaan Smartphone',
            'Kemandirian',
        ],
    ],
    [
        'email' => 'sari@kitara.test',
        'name' => 'Sari Wulandari',
        'role' => Role::Applicant,
        'disability_type' => DisabilityType::SpeechImpaired,
        'phone' => '081200000013',
        'bio' => 'Pegiat konten digital dan komunikasi tertulis yang terbiasa menyunting video pendek serta mengelola media sosial.',
        'skills' => [
            'Media Sosial',
            'Penulisan Email',
            'Komunikasi Tulis',
            'Fotografi Produk',
            'Editing Video',
            'Penggunaan Smartphone',
            'Keamanan Digital',
            'Pemrograman Dasar',
            'Pemecahan Masalah',
        ],
    ],
    [
        'email' => 'dewi@kitara.test',
        'name' => 'Dewi Lestari',
        'role' => Role::General,
        'disability_type' => null,
        'phone' => '081200000021',
        'bio' => 'Relawan komunitas dan koordinator kelas pengenalan BISINDO untuk keluarga serta masyarakat umum.',
        'skills' => [],
    ],
    [
        'email' => 'ayu@kitara.test',
        'name' => 'Ayu Pratama',
        'role' => Role::General,
        'disability_type' => null,
        'phone' => '081200000022',
        'bio' => 'Penggerak acara temu karier inklusif dan fasilitator simulasi wawancara kerja bersama pemberi kerja.',
        'skills' => [],
    ],
    [
        'email' => 'spam@kitara.test',
        'name' => 'Raka Wijaya',
        'role' => Role::General,
        'disability_type' => null,
        'phone' => '081200000099',
        'bio' => 'Anggota komunitas yang gemar berdiskusi seputar peluang kerja daring.',
        'skills' => [],
    ],
];

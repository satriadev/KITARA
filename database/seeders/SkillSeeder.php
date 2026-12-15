<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * @var array<string, list<string>>
     */
    private const SKILLS = [
        'Administrasi' => [
            'Microsoft Excel',
            'Microsoft Word',
            'Pengarsipan',
            'Entri Data',
            'Penjadwalan Rapat',
        ],
        'Komunikasi' => [
            'Komunikasi Tulis',
            'Komunikasi Verbal',
            'Layanan Pelanggan',
            'Penulisan Email',
            'Presentasi',
        ],
        'Desain' => [
            'Desain Grafis Dasar',
            'Canva',
            'Adobe Photoshop',
            'Fotografi Produk',
            'Editing Video',
        ],
        'Teknologi' => [
            'Literasi Komputer',
            'Media Sosial',
            'Pemrograman Dasar',
            'Penggunaan Smartphone',
            'Keamanan Digital',
        ],
        'Layanan' => [
            'Kasir',
            'Manajemen Stok',
            'Customer Service',
            'Pramuwisata',
            'Barista',
        ],
        'Keterampilan Kerja' => [
            'Manajemen Waktu',
            'Kerja Tim',
            'Pemecahan Masalah',
            'Kemandirian',
            'Kepatuhan Keselamatan Kerja',
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::SKILLS as $category => $names) {
            foreach ($names as $name) {
                Skill::query()->firstOrCreate(['name' => $name], ['category' => $category]);
            }
        }
    }
}

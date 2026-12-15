<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Accommodation;
use Illuminate\Database\Seeder;

class AccommodationSeeder extends Seeder
{
    /**
     * @var array<string, string>
     */
    private const ACCOMMODATIONS = [
        'Akses kursi roda' => 'akses-kursi-roda',
        'Penerjemah bahasa isyarat' => 'penerjemah-bahasa-isyarat',
        'Rapat dengan transkrip teks' => 'rapat-transkrip-teks',
        'Jam kerja fleksibel' => 'jam-kerja-fleksibel',
        'Bekerja jarak jauh' => 'bekerja-jarak-jauh',
        'Peralatan kerja ergonomis' => 'peralatan-kerja-ergonomis',
        'Instruksi kerja tertulis' => 'instruksi-kerja-tertulis',
        'Waktu terapi rutin' => 'waktu-terapi-rutin',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::ACCOMMODATIONS as $name => $slug) {
            Accommodation::query()->firstOrCreate(['slug' => $slug], ['name' => $name]);
        }
    }
}

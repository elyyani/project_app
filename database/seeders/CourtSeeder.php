<?php

namespace Database\Seeders;

use App\Models\Court;
use Illuminate\Database\Seeder;

class CourtSeeder extends Seeder
{
    public function run(): void
    {
        Court::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Lapangan 1 (Vinyl Indoor)',
                'type' => 'Vinyl',
                'description' => 'Lantai vinyl berkualitas standar turnamen, nyaman untuk kontrol bola.',
                'off_peak_rate' => 120000.00,
                'peak_rate' => 160000.00,
                'is_active' => true,
            ]
        );

        Court::updateOrCreate(
            ['id' => 2],
            [
                'name' => 'Lapangan 2 (Rumput Sintetis)',
                'type' => 'Rumput Sintetis',
                'description' => 'Rumput sintetis halus dengan peredam kejut rubber, cocok untuk permainan cepat.',
                'off_peak_rate' => 130000.00,
                'peak_rate' => 170000.00,
                'is_active' => true,
            ]
        );
    }
}

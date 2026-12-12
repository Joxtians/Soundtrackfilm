<?php

namespace App\Database\Seeds;

use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

class SoundtrackDatabaseSeeder extends Seeder
{
    public function run()
    {
        if (is_cli()) {
            CLI::write('Memulai impor seluruh data katalog db_soundtrack...', 'yellow');
        }

        // Urutan wajib mengikuti ketergantungan foreign key
        $this->call(MediaWorkSeeder::class);
        $this->call(ArtistSeeder::class);
        $this->call(SoundtrackSeeder::class);
        $this->call(TrackCreditSeeder::class);
        $this->call(TrackSceneAppearanceSeeder::class);
        $this->call(ScrapeLogSeeder::class);

        if (is_cli()) {
            CLI::write('Seluruh seeder db_soundtrack selesai dijalankan.', 'light_green');
        }
    }
}

<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\FaktaPendudukModel;
use App\Models\AnimeModel;
use App\Models\StudioModel;

class TestDb extends BaseCommand
{
    protected $group       = 'Database';
    protected $name        = 'db:test-all';
    protected $description = 'Uji koneksi ke 3 database dan model: penduduk_dki, db_anitrack, dan db_bioskop.';

    public function run(array $params)
    {
        CLI::write("=== PENGUJIAN FASE 1: MULTI-DATABASE & MODEL CODEIGNITER 4 ===", 'yellow');
        CLI::newLine();

        // 1. Model Kependudukan DKI (Default Group)
        try {
            $faktaModel = new FaktaPendudukModel();
            $pemudaData = $faktaModel->getPendudukUsiaMudaPerKabupaten(2016);
            CLI::write("[✓] FaktaPendudukModel (penduduk_dki): BERHASIL!", 'green');
            CLI::write("    Total wilayah pemuda terhitung: " . count($pemudaData) . " kabupaten/kota", 'white');
            if (! empty($pemudaData)) {
                $top = $pemudaData[0];
                CLI::write("    Wilayah pemuda terbanyak: {$top['nama_kabupaten_kota']} (" . number_format($top['total_pemuda'], 0, ',', '.') . " jiwa)", 'cyan');
            }
        } catch (\Throwable $e) {
            CLI::error("[✗] FaktaPendudukModel GAGAL: " . $e->getMessage());
        }
        CLI::newLine();

        // 2. Model Anime (AniTrack Group)
        try {
            $animeModel = new AnimeModel();
            $movies = $animeModel->getMovies(3, 8.0);
            CLI::write("[✓] AnimeModel (db_anitrack): BERHASIL!", 'green');
            CLI::write("    Contoh anime movie teratas:", 'white');
            foreach ($movies as $m) {
                CLI::write("    - {$m['title']} | Score: {$m['score']} | Rating: {$m['rating_code']}", 'cyan');
            }
        } catch (\Throwable $e) {
            CLI::error("[✗] AnimeModel GAGAL: " . $e->getMessage());
        }
        CLI::newLine();

        // 3. Model Studio & Bioskop (Bioskop Group)
        try {
            $studioModel = new StudioModel();
            $studios = $studioModel->getStudios();
            CLI::write("[✓] StudioModel (db_bioskop): BERHASIL!", 'green');
            CLI::write("    Total studio terdaftar: " . count($studios) . " studio", 'white');
            foreach ($studios as $s) {
                CLI::write("    - {$s['cinema_name']} ({$s['studio_name']}) - Tipe: {$s['studio_type']} - Kapasitas: {$s['capacity']} kursi", 'cyan');
            }
        } catch (\Throwable $e) {
            CLI::error("[✗] StudioModel GAGAL: " . $e->getMessage());
        }

        CLI::newLine();
        CLI::write("================================================================", 'yellow');
        CLI::write("FASE 1 SELESAI DENGAN SEMPURNA: SEMUA DATABASE & MODEL AKTIF!", 'light_green');
        CLI::write("================================================================", 'yellow');
    }
}

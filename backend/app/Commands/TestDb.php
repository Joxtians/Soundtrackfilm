<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;

class TestDb extends BaseCommand
{
    protected $group       = 'Database';
    protected $name        = 'db:test-all';
    protected $description = 'Uji koneksi database PostgreSQL db_soundtrack beserta jumlah baris tabel dan contoh lookup partner.';

    public function run(array $params)
    {
        CLI::write('=== PENGUJIAN KONEKSI DATABASE: db_soundtrack ===', 'yellow');
        CLI::newLine();

        try {
            $koneksi = Database::connect();
            $koneksi->initialize();

            $daftarTabel = [
                'media_works',
                'artists',
                'soundtracks',
                'track_credits',
                'track_scene_appearances',
                'users',
                'user_sessions',
                'audio_play_logs',
                'scrape_logs',
            ];

            CLI::write('[OK] Koneksi ke database "' . $koneksi->getDatabase() . '" berhasil.', 'green');
            CLI::newLine();

            foreach ($daftarTabel as $namaTabel) {
                $jumlahBaris = $koneksi->table($namaTabel)->countAllResults();
                CLI::write('  - ' . str_pad($namaTabel, 25) . ': ' . number_format($jumlahBaris, 0, ',', '.') . ' baris', 'white');
            }

            CLI::newLine();
            CLI::write('Contoh data dari view v_soundtracks_detail:', 'yellow');

            // Uji lookup partner ANITRACK (MAL ID: 16498)
            $contohAnitrack = $koneksi->table('v_soundtracks_detail')
                ->where('partner_source', 'ANITRACK')
                ->where('partner_media_id', '16498')
                ->limit(1)
                ->get()
                ->getRowArray();

            if ($contohAnitrack) {
                CLI::write("  [ANITRACK 16498] {$contohAnitrack['media_title']} -> {$contohAnitrack['track_title']} ({$contohAnitrack['usage_type']})", 'cyan');
            } else {
                CLI::write('  [ANITRACK 16498] Tidak ditemukan data contoh.', 'red');
            }

            // Uji lookup partner BIOSKOP (TMDB ID: 1423191)
            $contohBioskop = $koneksi->table('v_soundtracks_detail')
                ->where('partner_source', 'BIOSKOP')
                ->where('partner_media_id', '1423191')
                ->limit(1)
                ->get()
                ->getRowArray();

            if ($contohBioskop) {
                CLI::write("  [BIOSKOP 1423191] {$contohBioskop['media_title']} -> {$contohBioskop['track_title']} ({$contohBioskop['usage_type']})", 'cyan');
            } else {
                CLI::write('  [BIOSKOP 1423191] Tidak ditemukan data contoh.', 'red');
            }

            CLI::newLine();
            CLI::write('=== PENGUJIAN db_soundtrack SELESAI ===', 'light_green');
        } catch (\Throwable $kesalahan) {
            CLI::error('[GAGAL] Tidak dapat terhubung ke db_soundtrack: ' . $kesalahan->getMessage());
        }
    }
}

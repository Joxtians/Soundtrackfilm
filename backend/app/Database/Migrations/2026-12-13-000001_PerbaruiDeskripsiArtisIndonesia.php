<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

class PerbaruiDeskripsiArtisIndonesia extends Migration
{
    public function up()
    {
        // Baca daftar artis Bahasa Indonesia terbaru dari arsip seed terkompresi
        $pathSeed = APPPATH . 'Database/Seeds/data/artists.json.gz';
        if (! is_file($pathSeed)) {
            throw new RuntimeException("File seed artis tidak ditemukan: $pathSeed");
        }

        $isiTerkompresi = file_get_contents($pathSeed);
        if ($isiTerkompresi === false) {
            throw new RuntimeException("Gagal membaca file seed artis: $pathSeed");
        }

        $isiJson = gzdecode($isiTerkompresi);
        if ($isiJson === false) {
            throw new RuntimeException('Gagal mendekode arsip gzip artists.json.gz.');
        }

        $daftarArtis = json_decode($isiJson, true);
        if (! is_array($daftarArtis)) {
            throw new RuntimeException('Format JSON pada artists.json.gz tidak valid.');
        }

        if (empty($daftarArtis)) {
            return;
        }

        // Jalankan pembaruan per batch di dalam satu transaksi agar aman untuk VM yang sudah berisi data
        $potonganBatch = array_chunk($daftarArtis, 200);
        $this->db->transStart();

        foreach ($potonganBatch as $batch) {
            $daftarPlaceholder = [];
            $nilaiParameter    = [];

            foreach ($batch as $baris) {
                $idArtis   = (int) ($baris['artist_id'] ?? 0);
                $deskripsi = (string) ($baris['short_description'] ?? '');

                if ($idArtis <= 0) {
                    continue;
                }

                $daftarPlaceholder[] = '(?::bigint, ?::varchar(500))';
                $nilaiParameter[]    = $idArtis;
                $nilaiParameter[]    = $deskripsi;
            }

            if (empty($daftarPlaceholder)) {
                continue;
            }

            $sql = 'UPDATE public.artists AS a '
                . 'SET short_description = v.deskripsi, updated_at = CURRENT_TIMESTAMP '
                . 'FROM (VALUES ' . implode(', ', $daftarPlaceholder) . ') AS v(id_artis, deskripsi) '
                . 'WHERE a.artist_id = v.id_artis';

            $this->db->query($sql, $nilaiParameter);
        }

        $this->db->transComplete();

        if (! $this->db->transStatus()) {
            throw new RuntimeException('Gagal memperbarui deskripsi artis ke Bahasa Indonesia.');
        }
    }

    public function down()
    {
        // Tidak mengubah atau menghapus data artis agar isi katalog database tetap terjaga
    }
}

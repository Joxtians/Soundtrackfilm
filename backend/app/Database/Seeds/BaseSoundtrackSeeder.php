<?php

namespace App\Database\Seeds;

use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;
use RuntimeException;

abstract class BaseSoundtrackSeeder extends Seeder
{
    /**
     * Mengimpor seluruh baris dari file JSON terkompresi (.json.gz) ke PostgreSQL secara batch dan idempoten.
     */
    protected function imporDariGzipJson(
        string $namaFile,
        string $namaTabel,
        array $daftarKolom,
        string $kolomKonflik,
        array $kolomBoolean = [],
        int $ukuranBatch = 200,
        array $kolomUpdateKonflik = []
    ): int {
        $pathFile = APPPATH . 'Database/Seeds/data/' . $namaFile;
        if (! is_file($pathFile)) {
            throw new RuntimeException("File seed tidak ditemukan: $pathFile");
        }

        $isiTerkompresi = file_get_contents($pathFile);
        if ($isiTerkompresi === false) {
            throw new RuntimeException("Gagal membaca file seed: $pathFile");
        }

        $isiJson = gzdecode($isiTerkompresi);
        if ($isiJson === false) {
            throw new RuntimeException("Gagal mendekode gzip pada file seed: $namaFile");
        }

        $daftarBaris = json_decode($isiJson, true);
        if (! is_array($daftarBaris)) {
            throw new RuntimeException("Format JSON tidak valid pada file seed: $namaFile");
        }

        if (empty($daftarBaris)) {
            return 0;
        }

        $daftarKolomSql  = implode(', ', $daftarKolom);
        $placeholderBaris = '(' . implode(', ', array_fill(0, count($daftarKolom), '?')) . ')';
        $potonganBatch   = array_chunk($daftarBaris, max(1, $ukuranBatch));

        // Tentukan aksi konflik: perbarui kolom tertentu atau abaikan baris yang sudah ada
        if (! empty($kolomUpdateKonflik)) {
            $bagianUpdate = [];
            foreach ($kolomUpdateKonflik as $kolom) {
                $bagianUpdate[] = $kolom . ' = EXCLUDED.' . $kolom;
            }
            $klausaKonflik = ' ON CONFLICT (' . $kolomKonflik . ') DO UPDATE SET ' . implode(', ', $bagianUpdate);
        } else {
            $klausaKonflik = ' ON CONFLICT (' . $kolomKonflik . ') DO NOTHING';
        }

        $this->db->transStart();

        foreach ($potonganBatch as $batch) {
            $nilaiParameter    = [];
            $daftarPlaceholder = [];

            foreach ($batch as $baris) {
                $daftarPlaceholder[] = $placeholderBaris;

                foreach ($daftarKolom as $namaKolom) {
                    $nilai = $baris[$namaKolom] ?? null;

                    // Normalisasi kolom boolean agar diterima driver PostgreSQL tanpa error tipe
                    if (in_array($namaKolom, $kolomBoolean, true) && $nilai !== null) {
                        $nilai = filter_var($nilai, FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false';
                    }

                    $nilaiParameter[] = $nilai;
                }
            }

            $sql = 'INSERT INTO public.' . $namaTabel
                . ' (' . $daftarKolomSql . ') VALUES '
                . implode(', ', $daftarPlaceholder)
                . $klausaKonflik;

            $this->db->query($sql, $nilaiParameter);
        }

        $this->db->transComplete();

        if (! $this->db->transStatus()) {
            throw new RuntimeException("Transaksi seed gagal untuk tabel $namaTabel.");
        }

        $jumlahBaris = count($daftarBaris);
        if (is_cli()) {
            CLI::write("  [OK] $namaTabel: $jumlahBaris baris diproses dari $namaFile", 'green');
        }

        return $jumlahBaris;
    }

    /**
     * Menyelaraskan sequence PostgreSQL agar insert data baru berikutnya tidak bertabrakan dengan PK lama.
     */
    protected function sinkronkanSequence(string $namaTabel, string $kolomPk, string $namaSequence): void
    {
        $sql = "SELECT setval('public.{$namaSequence}', COALESCE((SELECT MAX({$kolomPk}) FROM public.{$namaTabel}), 1), (SELECT COUNT(*) > 0 FROM public.{$namaTabel}))";
        $this->db->query($sql);
    }
}

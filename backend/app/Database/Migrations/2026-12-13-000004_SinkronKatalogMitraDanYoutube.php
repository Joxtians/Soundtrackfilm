<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Menyelaraskan database VM/server yang sudah terisi data dengan katalog bersih 100% mitra
 * serta menyuntikkan ID pemutar resmi YouTube (durasi penuh) dari file seed .json.gz.
 * Pada instalasi baru yang masih kosong, migrasi ini otomatis dilewati karena ditangani seeder.
 */
class SinkronKatalogMitraDanYoutube extends Migration
{
    public function up()
    {
        $jumlahSoundtrack = (int) $this->db->table('soundtracks')->countAllResults();
        if ($jumlahSoundtrack === 0) {
            return;
        }

        $folderData = APPPATH . 'Database/Seeds/data/';
        $artisList  = $this->bacaGzipJson($folderData . 'artists.json.gz');
        $laguList   = $this->bacaGzipJson($folderData . 'soundtracks.json.gz');
        $kreditList = $this->bacaGzipJson($folderData . 'track_credits.json.gz');
        $adeganList = $this->bacaGzipJson($folderData . 'track_scene_appearances.json.gz');

        if (empty($laguList) || empty($artisList)) {
            return;
        }

        $daftarIdLaguValid = [];
        foreach ($laguList as $baris) {
            if (! empty($baris['track_id'])) {
                $daftarIdLaguValid[] = (int) $baris['track_id'];
            }
        }

        $this->db->transStart();

        // 1. Hapus soundtrack di luar daftar mitra aktif (tabel users & user_sessions tetap utuh)
        if (! empty($daftarIdLaguValid)) {
            $idValidSql = implode(',', $daftarIdLaguValid);
            $this->db->query("DELETE FROM public.track_credits WHERE track_id NOT IN ($idValidSql)");
            $this->db->query("DELETE FROM public.track_scene_appearances WHERE track_id NOT IN ($idValidSql)");
            $this->db->query("DELETE FROM public.soundtracks WHERE track_id NOT IN ($idValidSql)");
        }

        // 2. Upsert data artis terbaru
        $this->upsertBatch(
            'artists',
            ['artist_id', 'name', 'country', 'photo_url', 'short_description', 'created_at', 'updated_at'],
            $artisList,
            'artist_id',
            [],
            ['name', 'country', 'photo_url', 'short_description', 'updated_at']
        );

        // 3. Upsert seluruh soundtrack mitra beserta youtube_video_id & duration_ms penuh
        $this->upsertBatch(
            'soundtracks',
            [
                'track_id', 'work_id', 'media_type', 'partner_source', 'partner_media_id', 'media_title',
                'release_year', 'country', 'poster_url', 'slug', 'track_title', 'usage_type',
                'sequence_number', 'album_name', 'duration_ms', 'release_date', 'audio_url',
                'audio_mime_type', 'preview_url', 'cover_image_url', 'description', 'episode_context',
                'scene_timestamp', 'scene_context', 'is_audio_gated', 'youtube_video_id',
                'playback_provider', 'is_full_version', 'source_name', 'source_url', 'created_at', 'updated_at',
            ],
            $laguList,
            'track_id',
            ['is_audio_gated', 'is_full_version'],
            [
                'media_type', 'partner_source', 'partner_media_id', 'media_title', 'release_year',
                'country', 'poster_url', 'duration_ms', 'audio_url', 'cover_image_url',
                'description', 'youtube_video_id', 'playback_provider', 'is_full_version', 'updated_at',
            ]
        );

        // 4. Pastikan kredit dan kemunculan adegan lengkap untuk trek baru
        $this->upsertBatch(
            'track_credits',
            ['credit_id', 'track_id', 'artist_id', 'credit_role'],
            $kreditList,
            'credit_id',
            [],
            ['credit_role']
        );

        $this->upsertBatch(
            'track_scene_appearances',
            ['appearance_id', 'track_id', 'episode_number', 'timestamp_start_sec', 'timestamp_end_sec', 'scene_description', 'created_at'],
            $adeganList,
            'appearance_id',
            [],
            ['scene_description']
        );

        // 5. Bersihkan artis yatim yang tidak lagi dipakai kredit mana pun
        $this->db->query('DELETE FROM public.artists a WHERE NOT EXISTS (SELECT 1 FROM public.track_credits tc WHERE tc.artist_id = a.artist_id)');

        // 6. Sinkronkan sequence PostgreSQL
        $this->db->query("SELECT setval('public.artists_artist_id_seq', COALESCE((SELECT MAX(artist_id) FROM public.artists), 1), true)");
        $this->db->query("SELECT setval('public.soundtracks_track_id_seq', COALESCE((SELECT MAX(track_id) FROM public.soundtracks), 1), true)");
        $this->db->query("SELECT setval('public.track_credits_credit_id_seq', COALESCE((SELECT MAX(credit_id) FROM public.track_credits), 1), true)");
        $this->db->query("SELECT setval('public.track_scene_appearances_appearance_id_seq', COALESCE((SELECT MAX(appearance_id) FROM public.track_scene_appearances), 1), true)");

        $this->db->transComplete();
    }

    public function down()
    {
        // Tidak membatalkan penyelarasan katalog agar data pengguna & log tetap aman
    }

    private function bacaGzipJson(string $pathFile): array
    {
        if (! is_file($pathFile)) {
            return [];
        }
        $mentah = file_get_contents($pathFile);
        $json   = $mentah !== false ? gzdecode($mentah) : false;
        $data   = $json !== false ? json_decode($json, true) : null;

        return is_array($data) ? $data : [];
    }

    private function upsertBatch(
        string $namaTabel,
        array $daftarKolom,
        array $daftarBaris,
        string $kolomKonflik,
        array $kolomBoolean,
        array $kolomUpdate
    ): void {
        if (empty($daftarBaris)) {
            return;
        }

        $kolomSql        = implode(', ', $daftarKolom);
        $placeholderSatu = '(' . implode(', ', array_fill(0, count($daftarKolom), '?')) . ')';

        $bagianUpdate = [];
        foreach ($kolomUpdate as $kolom) {
            $bagianUpdate[] = $kolom . ' = EXCLUDED.' . $kolom;
        }
        $klausaKonflik = ! empty($bagianUpdate)
            ? ' ON CONFLICT (' . $kolomKonflik . ') DO UPDATE SET ' . implode(', ', $bagianUpdate)
            : ' ON CONFLICT (' . $kolomKonflik . ') DO NOTHING';

        foreach (array_chunk($daftarBaris, 200) as $batch) {
            $placeholders = [];
            $nilaiParam   = [];

            foreach ($batch as $baris) {
                $placeholders[] = $placeholderSatu;
                foreach ($daftarKolom as $kolom) {
                    $nilai = $baris[$kolom] ?? null;
                    if (in_array($kolom, $kolomBoolean, true) && $nilai !== null) {
                        $nilai = filter_var($nilai, FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false';
                    }
                    $nilaiParam[] = $nilai;
                }
            }

            $sql = 'INSERT INTO public.' . $namaTabel . ' (' . $kolomSql . ') VALUES ' . implode(', ', $placeholders) . $klausaKonflik;
            $this->db->query($sql, $nilaiParam);
        }
    }
}

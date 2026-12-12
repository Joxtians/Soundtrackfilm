<?php

namespace App\Models;

use CodeIgniter\Model;

class TrackSceneAppearanceModel extends Model
{
    protected $table            = 'track_scene_appearances';
    protected $primaryKey       = 'appearance_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'track_id',
        'episode_number',
        'timestamp_start_sec',
        'timestamp_end_sec',
        'scene_description',
    ];
    protected $useTimestamps = false;

    /**
     * Mengambil daftar kemunculan adegan sebuah soundtrack terurut menurut episode dan waktu mulai.
     */
    public function ambilAdeganBerdasarkanTrack(int $trackId): array
    {
        $daftarBaris = $this->db->table('track_scene_appearances')
            ->select('appearance_id, track_id, episode_number, timestamp_start_sec, timestamp_end_sec, scene_description, created_at')
            ->where('track_id', $trackId)
            ->orderBy('episode_number', 'ASC NULLS LAST', false)
            ->orderBy('timestamp_start_sec', 'ASC NULLS LAST', false)
            ->orderBy('appearance_id', 'ASC')
            ->get()
            ->getResultArray();

        $daftarAdegan = [];
        foreach ($daftarBaris as $baris) {
            $baris['appearance_id']       = (int) $baris['appearance_id'];
            $baris['track_id']            = (int) $baris['track_id'];
            $baris['episode_number']      = $baris['episode_number'] !== null ? (int) $baris['episode_number'] : null;
            $baris['timestamp_start_sec'] = $baris['timestamp_start_sec'] !== null ? (int) $baris['timestamp_start_sec'] : null;
            $baris['timestamp_end_sec']   = $baris['timestamp_end_sec'] !== null ? (int) $baris['timestamp_end_sec'] : null;
            $daftarAdegan[]               = $baris;
        }

        return $daftarAdegan;
    }
}

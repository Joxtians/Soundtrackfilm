<?php

namespace App\Models;

use CodeIgniter\Model;

class AudioPlayLogModel extends Model
{
    protected $table            = 'audio_play_logs';
    protected $primaryKey       = 'play_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'user_id',
        'track_id',
        'played_at',
    ];
    protected $useTimestamps = false;

    /**
     * Mencatat pemutaran audio terproteksi ke tabel audio_play_logs.
     */
    public function catatPemutaran(int $userId, int $trackId): array
    {
        $waktuPutar = gmdate('Y-m-d H:i:sP');

        $this->insert([
            'user_id'   => $userId,
            'track_id'  => $trackId,
            'played_at' => $waktuPutar,
        ]);

        return [
            'play_id'   => (int) $this->getInsertID(),
            'user_id'   => $userId,
            'track_id'  => $trackId,
            'played_at' => $waktuPutar,
        ];
    }

    /**
     * Menghitung total pemutaran audio yang pernah dilakukan oleh pengguna.
     */
    public function hitungTotalPutarPengguna(int $userId): int
    {
        return (int) $this->db->table('audio_play_logs')
            ->where('user_id', $userId)
            ->countAllResults();
    }

    /**
     * Mengambil riwayat pemutaran terbaru milik pengguna (tanpa mengekspos audio_url).
     */
    public function ambilRiwayatPutarPengguna(int $userId, int $batas = 10): array
    {
        $daftarBaris = $this->db->table('audio_play_logs apl')
            ->select('apl.play_id, apl.track_id, apl.played_at, vsd.slug, vsd.track_title, vsd.usage_type, vsd.media_type, vsd.media_title, vsd.cover_image_url')
            ->join('v_soundtracks_detail vsd', 'vsd.track_id = apl.track_id', 'left')
            ->where('apl.user_id', $userId)
            ->orderBy('apl.played_at', 'DESC')
            ->orderBy('apl.play_id', 'DESC')
            ->limit(max(1, $batas))
            ->get()
            ->getResultArray();

        $riwayat = [];
        foreach ($daftarBaris as $baris) {
            $baris['play_id']  = (int) $baris['play_id'];
            $baris['track_id'] = (int) $baris['track_id'];
            $riwayat[]         = $baris;
        }

        return $riwayat;
    }
}

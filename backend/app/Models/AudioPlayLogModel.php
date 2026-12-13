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
     * Mengambil riwayat pemutaran terbaru milik pengguna beserta metadata karya (tanpa mengekspos audio_url).
     */
    public function ambilRiwayatPutarPengguna(int $userId, int $batas = 25): array
    {
        $daftarBaris = $this->db->table('audio_play_logs apl')
            ->select(
                'apl.play_id, apl.track_id, apl.played_at, vsd.slug, vsd.track_title, vsd.usage_type, '
                . 'vsd.media_type, vsd.partner_source, vsd.partner_media_id, vsd.media_title, vsd.duration_ms, '
                . 'vsd.cover_image_url, vsd.poster_url, vsd.artists_credits, vsd.playback_provider, vsd.is_full_version'
            )
            ->join('v_soundtracks_detail vsd', 'vsd.track_id = apl.track_id', 'left')
            ->where('apl.user_id', $userId)
            ->orderBy('apl.played_at', 'DESC')
            ->orderBy('apl.play_id', 'DESC')
            ->limit(max(1, $batas))
            ->get()
            ->getResultArray();

        $riwayat = [];
        foreach ($daftarBaris as $baris) {
            $baris['play_id']         = (int) $baris['play_id'];
            $baris['track_id']        = (int) $baris['track_id'];
            $baris['duration_ms']     = $baris['duration_ms'] !== null ? (int) $baris['duration_ms'] : null;
            $baris['is_full_version'] = in_array(strtolower(trim((string) ($baris['is_full_version'] ?? ''))), ['t', 'true', '1'], true);
            $riwayat[]                = $baris;
        }

        return $riwayat;
    }

    /**
     * Menghitung ringkasan statistik dengar pribadi milik pengguna (lagu unik, anime vs film, kategori favorit).
     */
    public function ambilStatistikPutarPengguna(int $userId): array
    {
        $barisRingkas = $this->db->query(
            "SELECT
                COUNT(*)::int AS total_diputar,
                COUNT(DISTINCT apl.track_id)::int AS total_lagu_unik,
                SUM(CASE WHEN s.media_type = 'ANIME' THEN 1 ELSE 0 END)::int AS jumlah_anime,
                SUM(CASE WHEN s.media_type = 'FILM' THEN 1 ELSE 0 END)::int AS jumlah_film
             FROM public.audio_play_logs apl
             LEFT JOIN public.soundtracks s ON s.track_id = apl.track_id
             WHERE apl.user_id = ?",
            [$userId]
        )->getRowArray();

        $daftarKategori = $this->db->query(
            "SELECT COALESCE(s.usage_type, 'OST_TRACK') AS usage_type, COUNT(*)::int AS total
             FROM public.audio_play_logs apl
             LEFT JOIN public.soundtracks s ON s.track_id = apl.track_id
             WHERE apl.user_id = ?
             GROUP BY 1
             ORDER BY 2 DESC
             LIMIT 4",
            [$userId]
        )->getResultArray();

        foreach ($daftarKategori as &$kat) {
            $kat['total'] = (int) $kat['total'];
        }
        unset($kat);

        return [
            'total_diputar'     => (int) ($barisRingkas['total_diputar'] ?? 0),
            'total_lagu_unik'   => (int) ($barisRingkas['total_lagu_unik'] ?? 0),
            'jumlah_anime'      => (int) ($barisRingkas['jumlah_anime'] ?? 0),
            'jumlah_film'       => (int) ($barisRingkas['jumlah_film'] ?? 0),
            'kategori_favorit'  => $daftarKategori,
        ];
    }

    /**
     * Mengambil daftar soundtrack terpopuler berdasarkan jumlah pemutaran untuk dashboard admin.
     */
    public function ambilTopSoundtrackDiputar(int $batas = 8): array
    {
        $daftar = $this->db->query(
            "SELECT
                vsd.track_id, vsd.slug, vsd.track_title, vsd.media_type, vsd.media_title,
                vsd.usage_type, vsd.duration_ms, vsd.cover_image_url, vsd.poster_url,
                vsd.playback_provider, vsd.is_full_version, vsd.artists_credits,
                COUNT(apl.play_id)::int AS jumlah_putar
             FROM public.audio_play_logs apl
             INNER JOIN public.v_soundtracks_detail vsd ON vsd.track_id = apl.track_id
             GROUP BY
                vsd.track_id, vsd.slug, vsd.track_title, vsd.media_type, vsd.media_title,
                vsd.usage_type, vsd.duration_ms, vsd.cover_image_url, vsd.poster_url,
                vsd.playback_provider, vsd.is_full_version, vsd.artists_credits
             ORDER BY jumlah_putar DESC, vsd.track_id ASC
             LIMIT ?",
            [max(1, $batas)]
        )->getResultArray();

        foreach ($daftar as &$item) {
            $item['track_id']        = (int) $item['track_id'];
            $item['duration_ms']     = $item['duration_ms'] !== null ? (int) $item['duration_ms'] : null;
            $item['jumlah_putar']    = (int) $item['jumlah_putar'];
            $item['is_full_version'] = in_array(strtolower(trim((string) ($item['is_full_version'] ?? ''))), ['t', 'true', '1'], true);
        }
        unset($item);

        return $daftar;
    }

    /**
     * Mengambil log pemutaran lintas pengguna untuk halaman audit admin.
     */
    public function ambilLogPutarAdmin(array $filter, int $halaman, int $batas): array
    {
        $halaman = max(1, $halaman);
        $batas   = min(100, max(1, $batas));
        $offset  = ($halaman - 1) * $batas;

        $pembuatQuery = $this->db->table('audio_play_logs apl')
            ->join('users u', 'u.user_id = apl.user_id', 'left')
            ->join('v_soundtracks_detail vsd', 'vsd.track_id = apl.track_id', 'left');

        if (! empty($filter['q'])) {
            $kata = trim((string) $filter['q']);
            $pembuatQuery->groupStart()
                ->like('u.username', $kata, 'both', null, true)
                ->orLike('u.full_name', $kata, 'both', null, true)
                ->orLike('vsd.track_title', $kata, 'both', null, true)
                ->orLike('vsd.media_title', $kata, 'both', null, true)
                ->groupEnd();
        }

        if (! empty($filter['media_type'])) {
            $pembuatQuery->where('vsd.media_type', strtoupper(trim((string) $filter['media_type'])));
        }

        $totalData = (int) $pembuatQuery->countAllResults(false);

        $daftarBaris = $pembuatQuery
            ->select(
                'apl.play_id, apl.user_id, apl.track_id, apl.played_at, '
                . 'u.username, u.full_name, u.role, '
                . 'vsd.slug, vsd.track_title, vsd.media_type, vsd.media_title, vsd.usage_type, vsd.cover_image_url, vsd.playback_provider'
            )
            ->orderBy('apl.played_at', 'DESC')
            ->orderBy('apl.play_id', 'DESC')
            ->limit($batas, $offset)
            ->get()
            ->getResultArray();

        foreach ($daftarBaris as &$baris) {
            $baris['play_id']  = (int) $baris['play_id'];
            $baris['user_id']  = (int) $baris['user_id'];
            $baris['track_id'] = (int) $baris['track_id'];
        }
        unset($baris);

        return [
            'data'       => $daftarBaris,
            'pagination' => [
                'page'        => $halaman,
                'limit'       => $batas,
                'total'       => $totalData,
                'total_pages' => max(1, (int) ceil($totalData / $batas)),
            ],
        ];
    }
}

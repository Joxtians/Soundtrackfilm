<?php

namespace App\Models;

use CodeIgniter\Model;

class SoundtrackModel extends Model
{
    protected $table            = 'soundtracks';
    protected $primaryKey       = 'track_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'work_id',
        'media_type',
        'partner_source',
        'partner_media_id',
        'media_title',
        'release_year',
        'country',
        'poster_url',
        'slug',
        'track_title',
        'usage_type',
        'sequence_number',
        'album_name',
        'duration_ms',
        'release_date',
        'audio_url',
        'audio_mime_type',
        'preview_url',
        'cover_image_url',
        'description',
        'episode_context',
        'scene_timestamp',
        'scene_context',
        'is_audio_gated',
        'source_name',
        'source_url',
    ];
    protected $useTimestamps = false;

    /**
     * Mengambil daftar soundtrack publik dari view v_soundtracks_detail (tanpa audio_url).
     */
    public function ambilDaftarSoundtrack(array $filter, int $halaman, int $batas): array
    {
        $halaman = max(1, $halaman);
        $batas   = min(100, max(1, $batas));
        $offset  = ($halaman - 1) * $batas;

        $pembuatQuery = $this->db->table('v_soundtracks_detail vsd');
        $this->terapkanFilterSoundtrack($pembuatQuery, $filter);

        $totalData = (int) $pembuatQuery->countAllResults(false);

        $daftarBaris = $pembuatQuery
            ->orderBy('vsd.track_id', 'ASC')
            ->limit($batas, $offset)
            ->get()
            ->getResultArray();

        $daftarLagu = [];
        foreach ($daftarBaris as $baris) {
            $daftarLagu[] = $this->rapikanBarisPublik($baris);
        }

        return [
            'data'       => $daftarLagu,
            'pagination' => [
                'page'        => $halaman,
                'limit'       => $batas,
                'total'       => $totalData,
                'total_pages' => (int) ceil($totalData / $batas),
            ],
        ];
    }

    /**
     * Mengambil detail soundtrack publik berdasarkan track_id atau slug dari v_soundtracks_detail.
     */
    public function ambilDetailPublik(string $slugAtauId): ?array
    {
        $pembuatQuery = $this->db->table('v_soundtracks_detail vsd');

        if (ctype_digit($slugAtauId)) {
            $pembuatQuery->where('vsd.track_id', (int) $slugAtauId);
        } else {
            $pembuatQuery->where('vsd.slug', trim($slugAtauId));
        }

        $baris = $pembuatQuery->get()->getRowArray();
        if (! $baris) {
            return null;
        }

        return $this->rapikanBarisPublik($baris);
    }

    /**
     * Mengambil URL dan tipe MIME audio langsung dari tabel soundtracks khusus endpoint terproteksi.
     */
    public function ambilDataAudioTerproteksi(string $slugAtauId): ?array
    {
        $pembuatQuery = $this->db->table('soundtracks s')
            ->select('s.track_id, s.slug, s.track_title, s.duration_ms, s.audio_url, s.audio_mime_type, s.is_audio_gated');

        if (ctype_digit($slugAtauId)) {
            $pembuatQuery->where('s.track_id', (int) $slugAtauId);
        } else {
            $pembuatQuery->where('s.slug', trim($slugAtauId));
        }

        $baris = $pembuatQuery->get()->getRowArray();
        if (! $baris) {
            return null;
        }

        $baris['track_id']       = (int) $baris['track_id'];
        $baris['duration_ms']    = $baris['duration_ms'] !== null ? (int) $baris['duration_ms'] : null;
        $baris['is_audio_gated'] = $this->konversiBooleanPostgres($baris['is_audio_gated']);

        return $baris;
    }

    /**
     * Mengambil daftar soundtrack untuk satu karya dari view publik aman.
     */
    public function ambilSoundtrackBerdasarkanKarya(int $workId): array
    {
        $daftarBaris = $this->db->table('v_soundtracks_detail vsd')
            ->where('vsd.work_id', $workId)
            ->orderBy('vsd.sequence_number', 'ASC')
            ->orderBy('vsd.track_id', 'ASC')
            ->get()
            ->getResultArray();

        $hasil = [];
        foreach ($daftarBaris as $baris) {
            $hasil[] = $this->rapikanBarisPublik($baris);
        }

        return $hasil;
    }

    /**
     * Mengambil daftar soundtrack berdasarkan pasangan sumber mitra, tipe media, dan ID partner.
     */
    public function ambilSoundtrackBerdasarkanPartner(string $sumberPartner, string $tipeMedia, string $idPartner): array
    {
        $daftarBaris = $this->db->table('v_soundtracks_detail vsd')
            ->where('vsd.partner_source', strtoupper(trim($sumberPartner)))
            ->where('vsd.media_type', strtoupper(trim($tipeMedia)))
            ->where('vsd.partner_media_id', trim($idPartner))
            ->orderBy('vsd.sequence_number', 'ASC')
            ->orderBy('vsd.track_id', 'ASC')
            ->get()
            ->getResultArray();

        $hasil = [];
        foreach ($daftarBaris as $baris) {
            $hasil[] = $this->rapikanBarisPublik($baris);
        }

        return $hasil;
    }

    /**
     * Menghitung jumlah soundtrack yang tersedia per ID partner dalam satu query batch.
     */
    public function hitungJumlahSoundtrackPerPartner(string $sumberPartner, string $tipeMedia, array $daftarIdPartner): array
    {
        $idBersih = array_values(array_unique(array_filter(array_map(
            static fn ($nilai) => trim((string) $nilai),
            $daftarIdPartner
        ), static fn ($nilai) => $nilai !== '')));

        if (empty($idBersih)) {
            return [];
        }

        $daftarBaris = $this->db->table('soundtracks')
            ->select('partner_media_id, COUNT(*) AS total_tracks')
            ->where('partner_source', strtoupper(trim($sumberPartner)))
            ->where('media_type', strtoupper(trim($tipeMedia)))
            ->whereIn('partner_media_id', $idBersih)
            ->groupBy('partner_media_id')
            ->get()
            ->getResultArray();

        $petaJumlah = [];
        foreach ($daftarBaris as $baris) {
            $petaJumlah[(string) $baris['partner_media_id']] = (int) $baris['total_tracks'];
        }

        return $petaJumlah;
    }

    /**
     * Mengambil ringkasan metadata karya dan mitra dari tabel soundtracks berdasarkan work_id.
     */
    public function ambilInfoKaryaDariWorkId(int $workId): ?array
    {
        $baris = $this->db->table('soundtracks s')
            ->select('s.work_id, s.media_type, s.partner_source, s.partner_media_id, s.media_title, s.release_year, s.country, s.poster_url, (SELECT COUNT(*) FROM soundtracks s2 WHERE s2.work_id = s.work_id) AS total_tracks')
            ->where('s.work_id', $workId)
            ->orderBy('s.track_id', 'ASC')
            ->limit(1)
            ->get()
            ->getRowArray();

        if (! $baris) {
            return null;
        }

        return [
            'work_id'          => (int) $baris['work_id'],
            'media_type'       => $baris['media_type'],
            'partner_source'   => $baris['partner_source'],
            'partner_media_id' => $baris['partner_media_id'],
            'title'            => $baris['media_title'],
            'media_title'      => $baris['media_title'],
            'release_year'     => $baris['release_year'] !== null ? (int) $baris['release_year'] : null,
            'country'          => $baris['country'],
            'poster_url'       => $baris['poster_url'],
            'total_tracks'     => (int) ($baris['total_tracks'] ?? 0),
        ];
    }

    /**
     * Mengambil daftar soundtrack yang melibatkan seorang artis dari view publik aman.
     */
    public function ambilSoundtrackBerdasarkanArtis(int $artistId): array
    {
        $daftarBaris = $this->db->table('v_soundtracks_detail vsd')
            ->where('EXISTS (SELECT 1 FROM track_credits tc WHERE tc.track_id = vsd.track_id AND tc.artist_id = ' . (int) $artistId . ')', null, false)
            ->orderBy('vsd.release_year', 'DESC')
            ->orderBy('vsd.track_id', 'ASC')
            ->get()
            ->getResultArray();

        $hasil = [];
        foreach ($daftarBaris as $baris) {
            $hasil[] = $this->rapikanBarisPublik($baris);
        }

        return $hasil;
    }

    /**
     * Menerapkan parameter filter pada view v_soundtracks_detail.
     */
    private function terapkanFilterSoundtrack($pembuatQuery, array $filter): void
    {
        if (! empty($filter['q'])) {
            $kataKunci = trim((string) $filter['q']);
            $pembuatQuery->groupStart()
                ->like('vsd.track_title', $kataKunci, 'both', null, true)
                ->orLike('vsd.media_title', $kataKunci, 'both', null, true)
                ->orLike('vsd.album_name', $kataKunci, 'both', null, true)
                ->orLike('vsd.artists_credits', $kataKunci, 'both', null, true)
                ->groupEnd();
        }

        if (! empty($filter['media_type'])) {
            $pembuatQuery->where('vsd.media_type', strtoupper(trim((string) $filter['media_type'])));
        }

        if (! empty($filter['usage_type'])) {
            $pembuatQuery->where('vsd.usage_type', strtoupper(trim((string) $filter['usage_type'])));
        }

        if (! empty($filter['partner_source'])) {
            $pembuatQuery->where('vsd.partner_source', strtoupper(trim((string) $filter['partner_source'])));
        }

        if (! empty($filter['partner_media_id'])) {
            $pembuatQuery->where('vsd.partner_media_id', trim((string) $filter['partner_media_id']));
        }

        if (isset($filter['has_audio']) && $filter['has_audio'] !== '' && $filter['has_audio'] !== null) {
            $punyaAudio = filter_var($filter['has_audio'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($punyaAudio === true) {
                $pembuatQuery->where('vsd.has_full_audio', true);
            } elseif ($punyaAudio === false) {
                $pembuatQuery->where('vsd.has_full_audio', false);
            }
        }
    }

    /**
     * Menormalisasi tipe PostgreSQL dan memastikan URL audio tidak pernah bocor di respons publik.
     */
    private function rapikanBarisPublik(array $baris): array
    {
        // Pastikan kolom sensitif tidak pernah ada di payload publik
        unset($baris['audio_url'], $baris['preview_url']);

        $baris['work_id']         = (int) $baris['work_id'];
        $baris['track_id']        = (int) $baris['track_id'];
        $baris['release_year']    = $baris['release_year'] !== null ? (int) $baris['release_year'] : null;
        $baris['sequence_number'] = $baris['sequence_number'] !== null ? (int) $baris['sequence_number'] : null;
        $baris['duration_ms']     = $baris['duration_ms'] !== null ? (int) $baris['duration_ms'] : null;
        $baris['is_audio_gated']  = $this->konversiBooleanPostgres($baris['is_audio_gated'] ?? true);
        $baris['has_full_audio']  = $this->konversiBooleanPostgres($baris['has_full_audio'] ?? false);

        // Decode kolom jsonb artists_json dari PostgreSQL menjadi array PHP
        if (is_string($baris['artists_json'] ?? null)) {
            $hasilDecode = json_decode($baris['artists_json'], true);
            $baris['artists_json'] = is_array($hasilDecode) ? $hasilDecode : [];
        } elseif (! is_array($baris['artists_json'] ?? null)) {
            $baris['artists_json'] = [];
        }

        return $baris;
    }

    /**
     * Mengubah representasi boolean PostgreSQL ('t'/'f', '1'/'0', bool) menjadi boolean PHP murni.
     */
    private function konversiBooleanPostgres(mixed $nilai): bool
    {
        if (is_bool($nilai)) {
            return $nilai;
        }

        $teks = strtolower(trim((string) $nilai));

        return in_array($teks, ['t', 'true', '1', 'yes', 'y', 'on'], true);
    }
}

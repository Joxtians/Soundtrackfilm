<?php

namespace App\Models;

use CodeIgniter\Model;

class MediaWorkModel extends Model
{
    protected $table            = 'media_works';
    protected $primaryKey       = 'work_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'media_type',
        'partner_source',
        'partner_media_id',
        'title',
        'original_title',
        'release_year',
        'release_date',
        'country',
        'format_or_genre',
        'studio_or_prod',
        'external_id_anilist',
        'external_id_mal',
        'external_id_tmdb',
        'external_id_wikidata',
        'external_id_imdb',
        'poster_url',
        'source_url',
    ];
    protected $useTimestamps = false;

    /**
     * Mengambil daftar karya film/anime beserta pagination dan jumlah soundtrack terkait.
     */
    public function ambilDaftarKarya(array $filter, int $halaman, int $batas): array
    {
        $halaman = max(1, $halaman);
        $batas   = min(100, max(1, $batas));
        $offset  = ($halaman - 1) * $batas;

        // Bangun query dasar agar perhitungan total dan pengambilan baris konsisten
        $pembuatQuery = $this->db->table('media_works mw');
        $this->terapkanFilterKarya($pembuatQuery, $filter);

        $totalData = (int) $pembuatQuery->countAllResults(false);

        $daftarBaris = $pembuatQuery
            ->select('mw.*, (SELECT COUNT(*) FROM soundtracks s WHERE s.work_id = mw.work_id) AS total_tracks')
            ->orderBy('mw.work_id', 'ASC')
            ->limit($batas, $offset)
            ->get()
            ->getResultArray();

        $daftarKarya = [];
        foreach ($daftarBaris as $baris) {
            $daftarKarya[] = $this->rapikanBarisKarya($baris);
        }

        return [
            'data'       => $daftarKarya,
            'pagination' => [
                'page'        => $halaman,
                'limit'       => $batas,
                'total'       => $totalData,
                'total_pages' => (int) ceil($totalData / $batas),
            ],
        ];
    }

    /**
     * Mengambil detail lengkap satu karya berdasarkan work_id.
     */
    public function ambilDetailKarya(int $workId): ?array
    {
        $baris = $this->db->table('media_works mw')
            ->select('mw.*, (SELECT COUNT(*) FROM soundtracks s WHERE s.work_id = mw.work_id) AS total_tracks')
            ->where('mw.work_id', $workId)
            ->get()
            ->getRowArray();

        if (! $baris) {
            return null;
        }

        return $this->rapikanBarisKarya($baris);
    }

    /**
     * Mencari karya berdasarkan sumber partner, tipe media, dan partner_media_id.
     */
    public function cariBerdasarkanPartner(string $sumberPartner, string $tipeMedia, string $idPartner): ?array
    {
        $baris = $this->db->table('media_works mw')
            ->select('mw.*, (SELECT COUNT(*) FROM soundtracks s WHERE s.work_id = mw.work_id) AS total_tracks')
            ->where('mw.partner_source', strtoupper(trim($sumberPartner)))
            ->where('mw.media_type', strtoupper(trim($tipeMedia)))
            ->where('mw.partner_media_id', trim($idPartner))
            ->get()
            ->getRowArray();

        if (! $baris) {
            return null;
        }

        return $this->rapikanBarisKarya($baris);
    }

    /**
     * Menerapkan filter pencarian dan kategori pada query builder media_works.
     */
    private function terapkanFilterKarya($pembuatQuery, array $filter): void
    {
        if (! empty($filter['q'])) {
            $kataKunci = trim((string) $filter['q']);
            $pembuatQuery->groupStart()
                ->like('mw.title', $kataKunci, 'both', null, true)
                ->orLike('mw.original_title', $kataKunci, 'both', null, true)
                ->orLike('mw.studio_or_prod', $kataKunci, 'both', null, true)
                ->groupEnd();
        }

        if (! empty($filter['media_type'])) {
            $pembuatQuery->where('mw.media_type', strtoupper(trim((string) $filter['media_type'])));
        }

        if (! empty($filter['partner_source'])) {
            $pembuatQuery->where('mw.partner_source', strtoupper(trim((string) $filter['partner_source'])));
        }

        if (! empty($filter['release_year'])) {
            $pembuatQuery->where('mw.release_year', (int) $filter['release_year']);
        }
    }

    /**
     * Menormalisasi tipe angka pada baris media_works.
     */
    private function rapikanBarisKarya(array $baris): array
    {
        $baris['work_id']      = (int) $baris['work_id'];
        $baris['release_year'] = $baris['release_year'] !== null ? (int) $baris['release_year'] : null;

        if ($baris['external_id_anilist'] !== null) {
            $baris['external_id_anilist'] = (int) $baris['external_id_anilist'];
        }
        if ($baris['external_id_mal'] !== null) {
            $baris['external_id_mal'] = (int) $baris['external_id_mal'];
        }
        if ($baris['external_id_tmdb'] !== null) {
            $baris['external_id_tmdb'] = (int) $baris['external_id_tmdb'];
        }
        if (isset($baris['total_tracks'])) {
            $baris['total_tracks'] = (int) $baris['total_tracks'];
        }

        return $baris;
    }
}

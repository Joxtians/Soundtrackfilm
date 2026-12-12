<?php

namespace App\Models;

use CodeIgniter\Model;

class ArtistModel extends Model
{
    protected $table            = 'artists';
    protected $primaryKey       = 'artist_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'name',
        'country',
        'photo_url',
        'short_description',
    ];
    protected $useTimestamps = false;

    /**
     * Mengambil daftar artis dengan pagination, pencarian nama/deskripsi, dan filter foto.
     */
    public function ambilDaftarArtis(array $filter, int $halaman, int $batas): array
    {
        $halaman = max(1, $halaman);
        $batas   = min(100, max(1, $batas));
        $offset  = ($halaman - 1) * $batas;

        $pembuatQuery = $this->db->table('artists a');

        if (! empty($filter['q'])) {
            $kataKunci = trim((string) $filter['q']);
            $pembuatQuery->groupStart()
                ->like('a.name', $kataKunci, 'both', null, true)
                ->orLike('a.short_description', $kataKunci, 'both', null, true)
                ->orLike('a.country', $kataKunci, 'both', null, true)
                ->groupEnd();
        }

        if (isset($filter['has_photo']) && $filter['has_photo'] !== '' && $filter['has_photo'] !== null) {
            $punyaFoto = filter_var($filter['has_photo'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($punyaFoto === true) {
                $pembuatQuery->where('a.photo_url IS NOT NULL')->where("a.photo_url <> ''");
            } elseif ($punyaFoto === false) {
                $pembuatQuery->groupStart()
                    ->where('a.photo_url IS NULL')
                    ->orWhere("a.photo_url = ''")
                    ->groupEnd();
            }
        }

        $totalData = (int) $pembuatQuery->countAllResults(false);

        $daftarBaris = $pembuatQuery
            ->select('a.artist_id, a.name, a.country, a.photo_url, a.short_description, a.created_at, a.updated_at, (SELECT COUNT(DISTINCT tc.track_id) FROM track_credits tc WHERE tc.artist_id = a.artist_id) AS total_tracks')
            ->orderBy('a.artist_id', 'ASC')
            ->limit($batas, $offset)
            ->get()
            ->getResultArray();

        $daftarArtis = [];
        foreach ($daftarBaris as $baris) {
            $daftarArtis[] = $this->rapikanBarisArtis($baris);
        }

        return [
            'data'       => $daftarArtis,
            'pagination' => [
                'page'        => $halaman,
                'limit'       => $batas,
                'total'       => $totalData,
                'total_pages' => (int) ceil($totalData / $batas),
            ],
        ];
    }

    /**
     * Mengambil profil lengkap satu artis berdasarkan artist_id.
     */
    public function ambilDetailArtis(int $artistId): ?array
    {
        $baris = $this->db->table('artists a')
            ->select('a.artist_id, a.name, a.country, a.photo_url, a.short_description, a.created_at, a.updated_at, (SELECT COUNT(DISTINCT tc.track_id) FROM track_credits tc WHERE tc.artist_id = a.artist_id) AS total_tracks')
            ->where('a.artist_id', $artistId)
            ->get()
            ->getRowArray();

        if (! $baris) {
            return null;
        }

        return $this->rapikanBarisArtis($baris);
    }

    /**
     * Menormalisasi tipe data pada baris artis.
     */
    private function rapikanBarisArtis(array $baris): array
    {
        $baris['artist_id'] = (int) $baris['artist_id'];
        if (isset($baris['total_tracks'])) {
            $baris['total_tracks'] = (int) $baris['total_tracks'];
        }

        return $baris;
    }
}

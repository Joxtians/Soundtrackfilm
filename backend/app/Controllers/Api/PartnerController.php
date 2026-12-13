<?php

namespace App\Controllers\Api;

use App\Libraries\LayananApiAnicine;
use App\Libraries\LayananApiNontonYuk;
use App\Models\SoundtrackModel;
use CodeIgniter\RESTful\ResourceController;

class PartnerController extends ResourceController
{
    protected $format = 'json';

    /**
     * Endpoint lookup soundtrack terintegrasi untuk sistem partner (ANITRACK / BIOSKOP).
     * Mengambil metadata karya dari API mitra (AniCine / NontonYuk) dan soundtrack dari BelakangLayar.
     * GET /api/partners/{partnerSource}/{mediaType}/{partnerMediaId}/soundtracks
     */
    public function soundtracks($sumberPartner = null, $tipeMedia = null, $idPartner = null)
    {
        $sumberBersih = strtoupper(trim((string) $sumberPartner));
        $mediaBersih  = strtoupper(trim((string) $tipeMedia));
        $idBersih     = trim((string) $idPartner);

        if (! in_array($sumberBersih, ['ANITRACK', 'BIOSKOP'], true)) {
            return $this->fail('partner_source tidak valid. Gunakan ANITRACK atau BIOSKOP.', 400);
        }

        if (! in_array($mediaBersih, ['ANIME', 'FILM'], true)) {
            return $this->fail('media_type tidak valid. Gunakan ANIME atau FILM.', 400);
        }

        if ($idBersih === '') {
            return $this->fail('partner_media_id wajib diisi.', 400);
        }

        // Ambil daftar soundtrack yang cocok dengan ID mitra dari tabel soundtracks
        $modelSoundtrack  = new SoundtrackModel();
        $daftarSoundtrack = $modelSoundtrack->ambilSoundtrackBerdasarkanPartner($sumberBersih, $mediaBersih, $idBersih);

        // Ambil metadata karya terbaru langsung dari API mitra
        $karya = null;
        if ($sumberBersih === 'ANITRACK' && $mediaBersih === 'ANIME' && ctype_digit($idBersih)) {
            $hasilAnime = (new LayananApiAnicine())->ambilDetailAnime((int) $idBersih);
            if ($hasilAnime['berhasil']) {
                $karya = $hasilAnime['data'];
            }
        } elseif ($sumberBersih === 'BIOSKOP' && $mediaBersih === 'FILM' && ctype_digit($idBersih)) {
            $hasilFilm = (new LayananApiNontonYuk())->ambilDetailFilm((int) $idBersih);
            if ($hasilFilm['berhasil']) {
                $karya = $hasilFilm['data'];
            }
        }

        // Jika API mitra sedang tidak merespons tetapi soundtrack tersedia, pakai metadata ringkas dari soundtrack
        if ($karya === null && ! empty($daftarSoundtrack)) {
            $contoh = $daftarSoundtrack[0];
            $karya  = [
                'work_id'          => $contoh['work_id'],
                'media_type'       => $contoh['media_type'],
                'label_media'      => $mediaBersih === 'FILM' ? 'Film' : 'Anime',
                'partner_source'   => $contoh['partner_source'],
                'partner_media_id' => $contoh['partner_media_id'],
                'title'            => $contoh['media_title'],
                'release_year'     => $contoh['release_year'],
                'country'          => $contoh['country'],
                'poster_url'       => $contoh['poster_url'],
                'detail_path'      => ($mediaBersih === 'FILM' ? '/karya/film/' : '/karya/anime/') . $idBersih,
            ];
        }

        if ($karya === null) {
            return $this->failNotFound("Karya untuk partner $sumberBersih ($mediaBersih) dengan ID ($idBersih) tidak ditemukan.");
        }

        $karya['total_tracks'] = count($daftarSoundtrack);

        return $this->respond([
            'status'      => 200,
            'message'     => 'Daftar soundtrack karya partner',
            'work'        => $karya,
            'total'       => count($daftarSoundtrack),
            'soundtracks' => $daftarSoundtrack,
        ]);
    }
}

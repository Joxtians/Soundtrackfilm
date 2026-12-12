<?php

namespace App\Controllers\Api;

use App\Models\MediaWorkModel;
use App\Models\SoundtrackModel;
use CodeIgniter\RESTful\ResourceController;

class PartnerController extends ResourceController
{
    protected $format = 'json';

    /**
     * Endpoint lookup soundtrack terintegrasi untuk sistem partner (ANITRACK / BIOSKOP).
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

        $modelKarya = new MediaWorkModel();
        $karya      = $modelKarya->cariBerdasarkanPartner($sumberBersih, $mediaBersih, $idBersih);

        if ($karya === null) {
            return $this->failNotFound("Karya untuk partner $sumberBersih ($mediaBersih) dengan ID ($idBersih) tidak ditemukan.");
        }

        $modelSoundtrack  = new SoundtrackModel();
        $daftarSoundtrack = $modelSoundtrack->ambilSoundtrackBerdasarkanKarya((int) $karya['work_id']);

        return $this->respond([
            'status'      => 200,
            'message'     => 'Daftar soundtrack karya partner',
            'work'        => $karya,
            'total'       => count($daftarSoundtrack),
            'soundtracks' => $daftarSoundtrack,
        ]);
    }
}

<?php

namespace App\Controllers\Api;

use App\Models\MediaWorkModel;
use App\Models\SoundtrackModel;
use CodeIgniter\RESTful\ResourceController;

class WorkController extends ResourceController
{
    protected $format = 'json';

    /**
     * Mengambil katalog film & anime dari media_works dengan pagination dan filter.
     * GET /api/works
     */
    public function index()
    {
        $halaman = max(1, (int) ($this->request->getGet('page') ?? 1));
        $batas   = min(100, max(1, (int) ($this->request->getGet('limit') ?? 20)));

        $filter = [
            'q'              => $this->request->getGet('q'),
            'media_type'     => $this->request->getGet('media_type'),
            'partner_source' => $this->request->getGet('partner_source'),
            'release_year'   => $this->request->getGet('release_year'),
        ];

        $modelKarya = new MediaWorkModel();
        $hasil      = $modelKarya->ambilDaftarKarya($filter, $halaman, $batas);

        return $this->respond([
            'status'     => 200,
            'message'    => 'Daftar katalog film & anime',
            'pagination' => $hasil['pagination'],
            'data'       => $hasil['data'],
        ]);
    }

    /**
     * Mengambil detail lengkap karya film/anime beserta daftar soundtrack-nya (tanpa audio_url).
     * GET /api/works/{id}
     */
    public function show($id = null)
    {
        if (! ctype_digit((string) $id)) {
            return $this->fail('ID karya harus berupa angka.', 400);
        }

        $workId     = (int) $id;
        $modelKarya = new MediaWorkModel();
        $karya      = $modelKarya->ambilDetailKarya($workId);

        if ($karya === null) {
            return $this->failNotFound("Karya dengan id ($workId) tidak ditemukan.");
        }

        $modelSoundtrack      = new SoundtrackModel();
        $karya['soundtracks'] = $modelSoundtrack->ambilSoundtrackBerdasarkanKarya($workId);

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail karya film & anime',
            'data'    => $karya,
        ]);
    }
}

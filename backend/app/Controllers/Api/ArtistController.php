<?php

namespace App\Controllers\Api;

use App\Models\ArtistModel;
use App\Models\SoundtrackModel;
use CodeIgniter\RESTful\ResourceController;

class ArtistController extends ResourceController
{
    protected $format = 'json';

    /**
     * Mengambil daftar artis dan komposer beserta jumlah soundtrack terkait.
     * GET /api/artists
     */
    public function index()
    {
        $halaman = max(1, (int) ($this->request->getGet('page') ?? 1));
        $batas   = min(100, max(1, (int) ($this->request->getGet('limit') ?? 20)));

        $filter = [
            'q'         => $this->request->getGet('q'),
            'has_photo' => $this->request->getGet('has_photo'),
        ];

        $modelArtis = new ArtistModel();
        $hasil      = $modelArtis->ambilDaftarArtis($filter, $halaman, $batas);

        return $this->respond([
            'status'     => 200,
            'message'    => 'Daftar artis & komposer',
            'pagination' => $hasil['pagination'],
            'data'       => $hasil['data'],
        ]);
    }

    /**
     * Mengambil profil lengkap artis beserta daftar soundtrack terkait (tanpa audio_url).
     * GET /api/artists/{id}
     */
    public function show($id = null)
    {
        if (! ctype_digit((string) $id)) {
            return $this->fail('ID artis harus berupa angka.', 400);
        }

        $artistId   = (int) $id;
        $modelArtis = new ArtistModel();
        $artis      = $modelArtis->ambilDetailArtis($artistId);

        if ($artis === null) {
            return $this->failNotFound("Artis dengan id ($artistId) tidak ditemukan.");
        }

        $modelSoundtrack    = new SoundtrackModel();
        $artis['soundtracks'] = $modelSoundtrack->ambilSoundtrackBerdasarkanArtis($artistId);

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail profil artis',
            'data'    => $artis,
        ]);
    }
}

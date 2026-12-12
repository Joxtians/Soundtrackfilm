<?php

namespace App\Controllers;

use App\Libraries\KlienApiSoundtrack;
use CodeIgniter\HTTP\ResponseInterface;

class Audio extends BaseController
{
    /**
     * Endpoint proxy di Frontend CI4 untuk memutar audio terproteksi.
     * Menolak guest dengan 401 dan meneruskan URL audio bila user sudah login.
     */
    public function putar(string $slugAtauId): ResponseInterface
    {
        if (! $this->session->get('access_token')) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => 401,
                    'message' => 'Silakan login terlebih dahulu untuk memutar audio soundtrack.',
                ]);
        }

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilDenganToken('/soundtracks/' . rawurlencode($slugAtauId) . '/audio');

        return $this->response
            ->setStatusCode($respons['status_http'])
            ->setJSON($respons['isi']);
    }
}

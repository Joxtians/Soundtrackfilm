<?php

namespace App\Controllers;

use App\Libraries\KlienApiSoundtrack;
use CodeIgniter\Exceptions\PageNotFoundException;

class Soundtrack extends BaseController
{
    public function detail(string $slugAtauId): string
    {
        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilGet('/soundtracks/' . rawurlencode($slugAtauId));

        if ($respons['status_http'] === 404 || empty($respons['isi']['data'])) {
            throw PageNotFoundException::forPageNotFound('Soundtrack tidak ditemukan.');
        }

        $detailLagu = $respons['isi']['data'];

        return view('soundtrack/detail', [
            'judulHalaman' => $detailLagu['track_title'] . ' — ' . $detailLagu['media_title'],
            'lagu'         => $detailLagu,
        ]);
    }
}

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

        $detailLagu  = $respons['isi']['data'];
        $laguTerkait = [];

        // Muat soundtrack lain dari karya film/anime yang sama agar dapat diputar berurutan
        if (! empty($detailLagu['work_id'])) {
            $responsKarya = $klienApi->ambilGet('/works/' . (int) $detailLagu['work_id']);
            $semuaTrek    = $responsKarya['isi']['data']['soundtracks'] ?? [];

            foreach ($semuaTrek as $trek) {
                if ((int) ($trek['track_id'] ?? 0) !== (int) $detailLagu['track_id']) {
                    $laguTerkait[] = $trek;
                }
            }
        }

        return view('soundtrack/detail', [
            'judulHalaman' => $detailLagu['track_title'] . ' — ' . $detailLagu['media_title'],
            'lagu'         => $detailLagu,
            'laguTerkait'  => $laguTerkait,
        ]);
    }
}

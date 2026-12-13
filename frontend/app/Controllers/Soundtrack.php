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

        // Muat soundtrack lain dari karya yang sama agar dapat diputar berurutan tanpa media_works
        if (! empty($detailLagu['partner_source']) && ! empty($detailLagu['partner_media_id'])) {
            $responsKarya = $klienApi->ambilGet('/soundtracks', [
                'partner_source'   => $detailLagu['partner_source'],
                'partner_media_id' => $detailLagu['partner_media_id'],
                'media_type'       => $detailLagu['media_type'] ?? '',
                'limit'            => 30,
            ]);
            $semuaTrek = $responsKarya['isi']['data'] ?? [];

            foreach ($semuaTrek as $trek) {
                if ((int) ($trek['track_id'] ?? 0) !== (int) $detailLagu['track_id']) {
                    $laguTerkait[] = $trek;
                }
            }
        } elseif (! empty($detailLagu['work_id'])) {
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

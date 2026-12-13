<?php

namespace App\Controllers;

use App\Libraries\KlienApiSoundtrack;

class Beranda extends BaseController
{
    public function index(): string
    {
        $klienApi = new KlienApiSoundtrack();

        $halaman       = max(1, (int) ($this->request->getGet('page') ?? 1));
        $kataKunci     = trim((string) ($this->request->getGet('q') ?? ''));
        $tipeMedia     = trim((string) ($this->request->getGet('media_type') ?? ''));
        $kategoriLagu  = trim((string) ($this->request->getGet('usage_type') ?? ''));
        $sumberPartner = trim((string) ($this->request->getGet('partner_source') ?? ''));
        $punyaAudio    = trim((string) ($this->request->getGet('has_audio') ?? ''));

        $filterAktif = [
            'page'           => $halaman,
            'limit'          => 18,
            'q'              => $kataKunci,
            'media_type'     => $tipeMedia,
            'usage_type'     => $kategoriLagu,
            'partner_source' => $sumberPartner,
            'has_audio'      => $punyaAudio,
        ];

        $responsKatalog = $klienApi->ambilGet('/soundtracks', $filterAktif);
        $isiKatalog     = $responsKatalog['isi'] ?? [];

        $sedangMemfilter = ($kataKunci !== '' || $tipeMedia !== '' || $kategoriLagu !== '' || $sumberPartner !== '' || $punyaAudio !== '' || $halaman > 1);
        $sorotanLagu     = [];
        $artisPopuler    = [];
        $karyaPilihan    = [];

        // Muat sorotan cepat, rak artis, dan rak film/anime pada halaman beranda awal
        if (! $sedangMemfilter) {
            $responsSorotan = $klienApi->ambilGet('/soundtracks', [
                'has_audio' => 'true',
                'limit'     => 6,
                'page'      => 1,
            ]);
            $sorotanLagu = $responsSorotan['isi']['data'] ?? [];

            $responsArtis = $klienApi->ambilGet('/artists', [
                'has_photo' => 'true',
                'limit'     => 6,
                'page'      => 1,
            ]);
            $artisPopuler = $responsArtis['isi']['data'] ?? [];

            $responsKarya = $klienApi->ambilGet('/works', [
                'media_type' => 'ANIME',
                'limit'      => 6,
                'page'       => 1,
            ], 12);
            $karyaPilihan = $responsKarya['isi']['data'] ?? [];
        }

        return view('beranda/index', [
            'judulHalaman'    => 'Katalog Soundtrack Film & Anime',
            'daftarLagu'      => $isiKatalog['data'] ?? [],
            'pagination'      => $isiKatalog['pagination'] ?? ['page' => 1, 'limit' => 18, 'total' => 0, 'total_pages' => 1],
            'sorotanLagu'     => $sorotanLagu,
            'artisPopuler'    => $artisPopuler,
            'karyaPilihan'    => $karyaPilihan,
            'sedangMemfilter' => $sedangMemfilter,
            'filterAktif'     => $filterAktif,
            'kesalahanApi'    => $responsKatalog['status_http'] >= 500 ? ($isiKatalog['message'] ?? 'Layanan API sedang tidak tersedia.') : null,
        ]);
    }
}

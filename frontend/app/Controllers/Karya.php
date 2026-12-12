<?php

namespace App\Controllers;

use App\Libraries\KlienApiSoundtrack;
use CodeIgniter\Exceptions\PageNotFoundException;

class Karya extends BaseController
{
    public function index(): string
    {
        $klienApi      = new KlienApiSoundtrack();
        $halaman       = max(1, (int) ($this->request->getGet('page') ?? 1));
        $kataKunci     = trim((string) ($this->request->getGet('q') ?? ''));
        $tipeMedia     = trim((string) ($this->request->getGet('media_type') ?? ''));
        $sumberPartner = trim((string) ($this->request->getGet('partner_source') ?? ''));
        $tahunRilis    = trim((string) ($this->request->getGet('release_year') ?? ''));

        $filterAktif = [
            'page'           => $halaman,
            'limit'          => 24,
            'q'              => $kataKunci,
            'media_type'     => $tipeMedia,
            'partner_source' => $sumberPartner,
            'release_year'   => $tahunRilis,
        ];

        $respons = $klienApi->ambilGet('/works', $filterAktif);
        $isi     = $respons['isi'] ?? [];

        return view('karya/index', [
            'judulHalaman' => 'Katalog Film & Anime',
            'daftarKarya'  => $isi['data'] ?? [],
            'pagination'   => $isi['pagination'] ?? ['page' => 1, 'limit' => 24, 'total' => 0, 'total_pages' => 1],
            'filterAktif'  => $filterAktif,
            'kesalahanApi' => $respons['status_http'] >= 500 ? ($isi['message'] ?? 'Layanan API sedang tidak tersedia.') : null,
        ]);
    }

    public function detail(int $id): string
    {
        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilGet('/works/' . $id);

        if ($respons['status_http'] === 404 || empty($respons['isi']['data'])) {
            throw PageNotFoundException::forPageNotFound('Karya film atau anime tidak ditemukan.');
        }

        $karya = $respons['isi']['data'];

        return view('karya/detail', [
            'judulHalaman' => $karya['title'] . ' — Daftar Soundtrack',
            'karya'        => $karya,
        ]);
    }
}

<?php

namespace App\Controllers;

use App\Libraries\KlienApiSoundtrack;
use CodeIgniter\Exceptions\PageNotFoundException;

class Artis extends BaseController
{
    public function index(): string
    {
        $klienApi  = new KlienApiSoundtrack();
        $halaman   = max(1, (int) ($this->request->getGet('page') ?? 1));
        $kataKunci = trim((string) ($this->request->getGet('q') ?? ''));
        $punyaFoto = trim((string) ($this->request->getGet('has_photo') ?? ''));

        $filterAktif = [
            'page'      => $halaman,
            'limit'     => 24,
            'q'         => $kataKunci,
            'has_photo' => $punyaFoto,
        ];

        $respons = $klienApi->ambilGet('/artists', $filterAktif);
        $isi     = $respons['isi'] ?? [];

        return view('artis/index', [
            'judulHalaman' => 'Direktori Artis & Komposer',
            'daftarArtis'  => $isi['data'] ?? [],
            'pagination'   => $isi['pagination'] ?? ['page' => 1, 'limit' => 24, 'total' => 0, 'total_pages' => 1],
            'filterAktif'  => $filterAktif,
            'kesalahanApi' => $respons['status_http'] >= 500 ? ($isi['message'] ?? 'Layanan API sedang tidak tersedia.') : null,
        ]);
    }

    public function detail(int $id): string
    {
        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilGet('/artists/' . $id);

        if ($respons['status_http'] === 404 || empty($respons['isi']['data'])) {
            throw PageNotFoundException::forPageNotFound('Profil artis tidak ditemukan.');
        }

        $artis = $respons['isi']['data'];

        return view('artis/detail', [
            'judulHalaman' => $artis['name'] . ' — Profil Artis',
            'artis'        => $artis,
        ]);
    }
}

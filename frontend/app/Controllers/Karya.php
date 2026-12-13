<?php

namespace App\Controllers;

use App\Libraries\KlienApiSoundtrack;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class Karya extends BaseController
{
    public function index(): string
    {
        $halaman       = max(1, (int) ($this->request->getGet('page') ?? 1));
        $kataKunci     = trim((string) ($this->request->getGet('q') ?? ''));
        $tipeMedia     = strtoupper(trim((string) ($this->request->getGet('media_type') ?? '')));
        $sumberPartner = strtoupper(trim((string) ($this->request->getGet('partner_source') ?? '')));
        $tahunRilis    = trim((string) ($this->request->getGet('release_year') ?? ''));

        // Sesuaikan partner_source jika user memilih media_type atau sebaliknya
        if ($tipeMedia === '' && $sumberPartner === 'ANITRACK') {
            $tipeMedia = 'ANIME';
        } elseif ($tipeMedia === '' && $sumberPartner === 'BIOSKOP') {
            $tipeMedia = 'FILM';
        }

        $filterAktif = [
            'page'           => $halaman,
            'limit'          => 18,
            'q'              => $kataKunci,
            'media_type'     => $tipeMedia,
            'partner_source' => $sumberPartner,
            'release_year'   => $tahunRilis,
        ];

        return view('karya/index', [
            'judulHalaman' => 'Katalog Anime & Film Mitra',
            'filterAktif'  => $filterAktif,
        ]);
    }

    /**
     * Endpoint JSON internal untuk memuat katalog/pencarian Anime (AniCine) atau Film (NontonYuk) secara paralel.
     */
    public function cariMitraAjax(): ResponseInterface
    {
        $klienApi   = new KlienApiSoundtrack();
        $sumber     = strtolower(trim((string) ($this->request->getGet('sumber') ?? 'anicine')));
        $kataKunci  = trim((string) ($this->request->getGet('q') ?? ''));
        $halaman    = max(1, (int) ($this->request->getGet('page') ?? 1));
        $batas      = min(48, max(1, (int) ($this->request->getGet('limit') ?? 12)));
        $tahunRilis = trim((string) ($this->request->getGet('release_year') ?? ''));

        if ($sumber === 'nontonyuk') {
            $respons = $klienApi->ambilGet('/works', [
                'media_type'   => 'FILM',
                'q'            => $kataKunci,
                'release_year' => $tahunRilis,
                'page'         => $halaman,
                'limit'        => $batas,
            ], 35);
        } else {
            $respons = $klienApi->ambilGet('/works', [
                'media_type'   => 'ANIME',
                'q'            => $kataKunci,
                'release_year' => $tahunRilis,
                'page'         => $halaman,
                'limit'        => $batas,
            ], 15);
        }

        return $this->response
            ->setStatusCode($respons['status_http'] > 0 ? $respons['status_http'] : 503)
            ->setJSON($respons['isi']);
    }

    /**
     * Endpoint JSON internal untuk rekomendasi film NontonYuk.
     */
    public function rekomendasiBioskopAjax(): ResponseInterface
    {
        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilGet('/works/bioskop/rekomendasi', ['limit' => 4], 35);

        return $this->response
            ->setStatusCode($respons['status_http'] > 0 ? $respons['status_http'] : 503)
            ->setJSON($respons['isi']);
    }

    /**
     * Endpoint JSON internal untuk daftar studio & bioskop NontonYuk.
     */
    public function studioBioskopAjax(): ResponseInterface
    {
        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilGet('/works/bioskop/studio', [], 35);

        return $this->response
            ->setStatusCode($respons['status_http'] > 0 ? $respons['status_http'] : 503)
            ->setJSON($respons['isi']);
    }

    /**
     * Halaman detail anime langsung dari API AniCine (/works/anime/{id}).
     */
    public function detailAnime(int $id): string
    {
        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilGet('/works/anime/' . $id, [], 15);

        if ($respons['status_http'] === 404) {
            throw PageNotFoundException::forPageNotFound('Anime tidak ditemukan pada API mitra AniCine.');
        }

        $karya = $respons['isi']['data'] ?? null;
        if ($respons['status_http'] >= 500 || ! is_array($karya)) {
            return view('karya/detail', [
                'judulHalaman' => 'Gagal Memuat Detail Anime',
                'karya'        => null,
                'kesalahanApi' => $respons['isi']['message'] ?? 'Server API anime AniCine sedang bermasalah.',
                'jenisHalaman' => 'ANIME',
            ]);
        }

        return view('karya/detail', [
            'judulHalaman' => $karya['title'] . ' (Anime) — BelakangLayar',
            'karya'        => $karya,
            'kesalahanApi' => null,
            'jenisHalaman' => 'ANIME',
        ]);
    }

    /**
     * Halaman detail film bioskop langsung dari API NontonYuk (/works/film/{id}).
     */
    public function detailFilm(int $id): string
    {
        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilGet('/works/film/' . $id, [], 35);

        if ($respons['status_http'] === 404) {
            throw PageNotFoundException::forPageNotFound('Film tidak ditemukan pada API mitra NontonYuk.');
        }

        $karya = $respons['isi']['data'] ?? null;
        if ($respons['status_http'] >= 500 || ! is_array($karya)) {
            return view('karya/detail', [
                'judulHalaman' => 'Server Bioskop Sedang Bangun / Timeout',
                'karya'        => null,
                'kesalahanApi' => $respons['isi']['message'] ?? 'Server API bioskop NontonYuk sedang menyala atau timeout. Silakan coba lagi.',
                'jenisHalaman' => 'FILM',
            ]);
        }

        return view('karya/detail', [
            'judulHalaman' => $karya['title'] . ' (Film) — BelakangLayar',
            'karya'        => $karya,
            'kesalahanApi' => null,
            'jenisHalaman' => 'FILM',
        ]);
    }

    /**
     * Kompatibilitas rute lama /karya/{work_id}.
     */
    public function detail(int $id): string
    {
        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilGet('/works/' . $id, [], 35);

        if ($respons['status_http'] === 404) {
            throw PageNotFoundException::forPageNotFound('Karya film atau anime tidak ditemukan.');
        }

        $karya = $respons['isi']['data'] ?? null;
        if ($respons['status_http'] >= 500 || ! is_array($karya)) {
            return view('karya/detail', [
                'judulHalaman' => 'Gagal Memuat Detail Karya',
                'karya'        => null,
                'kesalahanApi' => $respons['isi']['message'] ?? 'Server API mitra sedang tidak merespons. Silakan coba lagi.',
                'jenisHalaman' => 'KARYA',
            ]);
        }

        return view('karya/detail', [
            'judulHalaman' => $karya['title'] . ' — BelakangLayar',
            'karya'        => $karya,
            'kesalahanApi' => null,
            'jenisHalaman' => strtoupper((string) ($karya['media_type'] ?? 'KARYA')),
        ]);
    }
}

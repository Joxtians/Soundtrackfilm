<?php

namespace App\Controllers;

use App\Libraries\KlienApiSoundtrack;

class Mitra extends BaseController
{
    public function index(): string
    {
        $sumberPartner = strtoupper(trim((string) ($this->request->getGet('partner_source') ?? '')));
        $tipeMedia     = strtoupper(trim((string) ($this->request->getGet('media_type') ?? '')));
        $idPartner     = trim((string) ($this->request->getGet('partner_media_id') ?? ''));

        return $this->tampilkanHalamanMitra($sumberPartner, $tipeMedia, $idPartner);
    }

    /**
     * Menangani rute langsung /mitra/{partnerSource}/{mediaType}/{partnerMediaId}.
     */
    public function lookup(string $sumberPartner, string $tipeMedia, string $idPartner): string
    {
        return $this->tampilkanHalamanMitra(
            strtoupper(trim($sumberPartner)),
            strtoupper(trim($tipeMedia)),
            trim($idPartner)
        );
    }

    /**
     * Merender halaman integrasi mitra beserta hasil lookup bila parameter diisi.
     */
    private function tampilkanHalamanMitra(string $sumberPartner, string $tipeMedia, string $idPartner): string
    {
        $klienApi     = new KlienApiSoundtrack();
        $hasilLookup  = null;
        $pesanLookup  = null;
        $sedangLookup = ($sumberPartner !== '' || $tipeMedia !== '' || $idPartner !== '');

        if ($sedangLookup) {
            if ($sumberPartner === '' || $tipeMedia === '' || $idPartner === '') {
                $pesanLookup = 'Lengkapi partner_source, media_type, dan partner_media_id untuk melakukan lookup.';
            } else {
                $pathLookup = '/partners/' . rawurlencode($sumberPartner)
                    . '/' . rawurlencode($tipeMedia)
                    . '/' . rawurlencode($idPartner)
                    . '/soundtracks';

                $responsLookup = $klienApi->ambilGet($pathLookup);
                if ($responsLookup['status_http'] === 200 && ! empty($responsLookup['isi']['work'])) {
                    $hasilLookup = $responsLookup['isi'];
                } else {
                    $pesanLookup = $responsLookup['isi']['messages']['error']
                        ?? $responsLookup['isi']['message']
                        ?? 'Data karya mitra tidak ditemukan.';
                }
            }
        }

        // Ambil contoh karya terintegrasi dari masing-masing mitra (ANITRACK & BIOSKOP)
        $responsAnitrack = $klienApi->ambilGet('/works', ['partner_source' => 'ANITRACK', 'limit' => 8, 'page' => 1]);
        $responsBioskop  = $klienApi->ambilGet('/works', ['partner_source' => 'BIOSKOP', 'limit' => 8, 'page' => 1]);

        return view('mitra/index', [
            'judulHalaman'  => 'Integrasi Mitra Anime & Bioskop',
            'sumberPartner' => $sumberPartner !== '' ? $sumberPartner : 'ANITRACK',
            'tipeMedia'     => $tipeMedia !== '' ? $tipeMedia : 'ANIME',
            'idPartner'     => $idPartner,
            'sedangLookup'  => $sedangLookup,
            'hasilLookup'   => $hasilLookup,
            'pesanLookup'   => $pesanLookup,
            'karyaAnitrack' => $responsAnitrack['isi']['data'] ?? [],
            'totalAnitrack' => (int) ($responsAnitrack['isi']['pagination']['total'] ?? 0),
            'karyaBioskop'  => $responsBioskop['isi']['data'] ?? [],
            'totalBioskop'  => (int) ($responsBioskop['isi']['pagination']['total'] ?? 0),
        ]);
    }
}

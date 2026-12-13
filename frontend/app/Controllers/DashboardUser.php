<?php

namespace App\Controllers;

use App\Libraries\KlienApiSoundtrack;

class DashboardUser extends BaseController
{
    public function index()
    {
        $this->setHeaderAntiCache();

        if (! $this->session->get('access_token')) {
            return redirect()->to('/masuk?kembali=/dashboard');
        }

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilDenganToken('/auth/me');

        if ($respons['status_http'] === 401) {
            return redirect()->to('/masuk?kembali=/dashboard')
                ->with('kesalahan', 'Sesi Anda telah berakhir. Silakan masuk kembali.');
        }

        $isi = $respons['isi'] ?? [];
        if (! empty($isi['user'])) {
            $this->session->set('pengguna', $isi['user']);
        }

        $riwayatPutar = $isi['riwayat_putar_terbaru'] ?? [];

        // Susun daftar lagu unik terakhir (maks 4) untuk kartu Putar Cepat Lagi
        $putarCepat      = [];
        $idSudahMasuk    = [];
        foreach ($riwayatPutar as $item) {
            $tid = (int) ($item['track_id'] ?? 0);
            if ($tid > 0 && ! isset($idSudahMasuk[$tid])) {
                $idSudahMasuk[$tid] = true;
                $putarCepat[]       = $item;
                if (count($putarCepat) >= 4) {
                    break;
                }
            }
        }

        // Ambil rekomendasi soundtrack ber-audio penuh yang belum pernah diputar pengguna
        $responsRekom = $klienApi->ambilGet('/soundtracks', [
            'has_audio' => 'true',
            'limit'     => 10,
            'page'      => 1,
        ]);
        $rekomendasi = [];
        foreach ($responsRekom['isi']['data'] ?? [] as $kandidat) {
            $tid = (int) ($kandidat['track_id'] ?? 0);
            if ($tid > 0 && ! isset($idSudahMasuk[$tid])) {
                $rekomendasi[] = $kandidat;
                if (count($rekomendasi) >= 4) {
                    break;
                }
            }
        }

        return view('autentikasi/profil', [
            'judulHalaman'     => 'Dashboard Akun & Riwayat Putar',
            'pengguna'         => $isi['user'] ?? ($this->session->get('pengguna') ?? []),
            'totalDiputar'     => (int) ($isi['total_diputar'] ?? 0),
            'totalLaguUnik'    => (int) ($isi['total_lagu_unik'] ?? 0),
            'sesiAktif'        => (int) ($isi['sesi_aktif'] ?? 1),
            'statistikMedia'   => $isi['statistik_media'] ?? ['anime' => 0, 'film' => 0],
            'kategoriFavorit'  => $isi['kategori_favorit'] ?? [],
            'riwayatPutar'     => $riwayatPutar,
            'putarCepat'       => $putarCepat,
            'rekomendasi'      => $rekomendasi,
        ]);
    }

    public function perbaruiProfil()
    {
        if (! $this->session->get('access_token')) {
            return redirect()->to('/masuk?kembali=/dashboard');
        }

        $namaLengkap = trim((string) $this->request->getPost('full_name'));
        if (strlen($namaLengkap) < 2 || strlen($namaLengkap) > 120) {
            return redirect()->to('/dashboard')
                ->with('kesalahan', 'Nama tampilan wajib diisi antara 2 hingga 120 karakter.');
        }

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->kirimDenganToken('PUT', '/auth/profil', [
            'full_name' => $namaLengkap,
        ]);

        if ($respons['status_http'] !== 200) {
            $pesan = $respons['isi']['message'] ?? 'Gagal memperbarui nama tampilan.';
            return redirect()->to('/dashboard')->with('kesalahan', (string) $pesan);
        }

        if (! empty($respons['isi']['user'])) {
            $this->session->set('pengguna', $respons['isi']['user']);
        }

        return redirect()->to('/dashboard')->with('sukses', 'Nama profil berhasil diperbarui.');
    }

    public function gantiSandi()
    {
        if (! $this->session->get('access_token')) {
            return redirect()->to('/masuk?kembali=/dashboard');
        }

        $sandiSaatIni    = (string) $this->request->getPost('current_password');
        $sandiBaru       = (string) $this->request->getPost('new_password');
        $konfirmasiSandi = (string) $this->request->getPost('new_password_confirm');

        if ($sandiBaru !== $konfirmasiSandi) {
            return redirect()->to('/dashboard')
                ->with('kesalahan', 'Konfirmasi kata sandi baru tidak cocok.');
        }

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->kirimDenganToken('PUT', '/auth/sandi', [
            'current_password'     => $sandiSaatIni,
            'new_password'         => $sandiBaru,
            'new_password_confirm' => $konfirmasiSandi,
        ]);

        if ($respons['status_http'] !== 200) {
            $pesanError = $respons['isi']['messages'] ?? $respons['isi']['message'] ?? 'Gagal mengganti kata sandi.';
            if (is_array($pesanError)) {
                $pesanError = implode(' ', array_values($pesanError));
            }
            return redirect()->to('/dashboard')->with('kesalahan', (string) $pesanError);
        }

        return redirect()->to('/dashboard')->with('sukses', 'Kata sandi akun berhasil diperbarui. Sesi perangkat lain telah dicabut.');
    }
}

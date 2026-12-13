<?php

namespace App\Controllers;

use App\Libraries\KlienApiSoundtrack;

class Autentikasi extends BaseController
{
    public function formMasuk()
    {
        if ($this->session->get('access_token')) {
            return redirect()->to($this->ruteDashboardSesuaiPeran());
        }

        $tujuanKembali = $this->bersihkanTujuanKembali((string) ($this->request->getGet('kembali') ?? ''));

        return view('autentikasi/masuk', [
            'judulHalaman'  => 'Masuk ke Akun',
            'tujuanKembali' => $tujuanKembali,
        ]);
    }

    public function prosesMasuk()
    {
        $identitas     = trim((string) $this->request->getPost('identifier'));
        $kataSandi     = (string) $this->request->getPost('password');
        $tujuanKembali = $this->bersihkanTujuanKembali((string) $this->request->getPost('kembali'));

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->kirimPost('/auth/login', [
            'identifier' => $identitas,
            'password'   => $kataSandi,
        ]);

        if ($respons['status_http'] !== 200 || empty($respons['isi']['access_token'])) {
            $pesanError = $respons['isi']['messages']['error']
                ?? $respons['isi']['message']
                ?? 'Gagal masuk. Periksa kembali email/username dan kata sandi Anda.';

            return redirect()->back()
                ->withInput()
                ->with('kesalahan', is_array($pesanError) ? implode(' ', $pesanError) : $pesanError);
        }

        $penggunaLogin = $respons['isi']['user'] ?? [];
        $this->session->set([
            'pengguna'      => $penggunaLogin,
            'access_token'  => $respons['isi']['access_token'],
            'refresh_token' => $respons['isi']['refresh_token'] ?? '',
        ]);

        $tujuanAkhir = $tujuanKembali !== '' ? $tujuanKembali : $this->ruteDashboardSesuaiPeran($penggunaLogin);

        return redirect()->to($tujuanAkhir)
            ->with('sukses', 'Berhasil masuk. Pemutar audio penuh kini aktif untuk akun Anda.');
    }

    public function formDaftar()
    {
        if ($this->session->get('access_token')) {
            return redirect()->to($this->ruteDashboardSesuaiPeran());
        }

        $tujuanKembali = $this->bersihkanTujuanKembali((string) ($this->request->getGet('kembali') ?? ''));

        return view('autentikasi/daftar', [
            'judulHalaman'  => 'Daftar Akun Baru',
            'tujuanKembali' => $tujuanKembali,
        ]);
    }

    public function prosesDaftar()
    {
        $username        = trim((string) $this->request->getPost('username'));
        $email           = trim((string) $this->request->getPost('email'));
        $kataSandi       = (string) $this->request->getPost('password');
        $konfirmasiSandi = (string) $this->request->getPost('password_confirm');
        $tujuanKembali   = $this->bersihkanTujuanKembali((string) $this->request->getPost('kembali'));

        if ($kataSandi !== $konfirmasiSandi) {
            return redirect()->back()
                ->withInput()
                ->with('kesalahan', 'Konfirmasi kata sandi tidak cocok dengan kata sandi.');
        }

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->kirimPost('/auth/register', [
            'username'  => $username,
            'email'     => $email,
            'full_name' => $username,
            'password'  => $kataSandi,
        ]);

        if ($respons['status_http'] !== 201 || empty($respons['isi']['access_token'])) {
            $pesanError = $respons['isi']['messages']['error']
                ?? $respons['isi']['messages']
                ?? $respons['isi']['message']
                ?? 'Pendaftaran gagal.';
            if (is_array($pesanError)) {
                $pesanError = implode(' ', array_values($pesanError));
            }

            return redirect()->back()
                ->withInput()
                ->with('kesalahan', (string) $pesanError);
        }

        $this->session->set([
            'pengguna'      => $respons['isi']['user'] ?? [],
            'access_token'  => $respons['isi']['access_token'],
            'refresh_token' => $respons['isi']['refresh_token'] ?? '',
        ]);

        return redirect()->to($tujuanKembali !== '' ? $tujuanKembali : '/dashboard')
            ->with('sukses', 'Akun berhasil dibuat. Anda sekarang dapat memutar audio soundtrack durasi penuh.');
    }

    public function formLupaSandi()
    {
        if ($this->session->get('access_token')) {
            return redirect()->to($this->ruteDashboardSesuaiPeran());
        }

        return view('autentikasi/lupa_sandi', [
            'judulHalaman' => 'Atur Ulang Kata Sandi',
        ]);
    }

    public function prosesLupaSandi()
    {
        $username        = trim((string) $this->request->getPost('username'));
        $email           = trim((string) $this->request->getPost('email'));
        $sandiBaru       = (string) $this->request->getPost('new_password');
        $konfirmasiSandi = (string) $this->request->getPost('new_password_confirm');

        if ($sandiBaru !== $konfirmasiSandi) {
            return redirect()->back()
                ->withInput()
                ->with('kesalahan', 'Konfirmasi kata sandi baru tidak cocok.');
        }

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->kirimPost('/auth/lupa-sandi', [
            'username'             => $username,
            'email'                => $email,
            'new_password'         => $sandiBaru,
            'new_password_confirm' => $konfirmasiSandi,
        ]);

        if ($respons['status_http'] !== 200) {
            $pesanError = $respons['isi']['messages'] ?? $respons['isi']['message'] ?? 'Gagal mengatur ulang kata sandi.';
            if (is_array($pesanError)) {
                $pesanError = implode(' ', array_values($pesanError));
            }

            return redirect()->back()
                ->withInput()
                ->with('kesalahan', (string) $pesanError);
        }

        return redirect()->to('/masuk')
            ->with('sukses', 'Kata sandi berhasil diatur ulang. Silakan masuk dengan kata sandi baru Anda.');
    }

    public function keluar()
    {
        $tokenAkses   = (string) ($this->session->get('access_token') ?? '');
        $tokenRefresh = (string) ($this->session->get('refresh_token') ?? '');

        if ($tokenAkses !== '' || $tokenRefresh !== '') {
            $klienApi = new KlienApiSoundtrack();
            $klienApi->kirimPost('/auth/logout', ['refresh_token' => $tokenRefresh], $tokenAkses);
        }

        $this->session->remove(['pengguna', 'access_token', 'refresh_token']);

        return redirect()->to('/')->with('sukses', 'Anda telah keluar dari akun.');
    }

    public function profil()
    {
        if (! $this->session->get('access_token')) {
            return redirect()->to('/masuk?kembali=/profil');
        }

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilDenganToken('/auth/me');

        if ($respons['status_http'] === 401) {
            return redirect()->to('/masuk?kembali=/profil')
                ->with('kesalahan', 'Sesi Anda telah berakhir. Silakan masuk kembali.');
        }

        $isi = $respons['isi'] ?? [];
        if (! empty($isi['user'])) {
            $this->session->set('pengguna', $isi['user']);
        }

        return view('autentikasi/profil', [
            'judulHalaman'  => 'Profil Pengguna & Riwayat Putar',
            'pengguna'      => $isi['user'] ?? ($this->session->get('pengguna') ?? []),
            'totalDiputar'  => (int) ($isi['total_diputar'] ?? 0),
            'riwayatPutar'  => $isi['riwayat_putar_terbaru'] ?? [],
        ]);
    }

    /**
     * Memastikan URL redirect setelah login hanya berupa path internal yang aman.
     */
    private function bersihkanTujuanKembali(string $tujuan): string
    {
        $tujuan = trim($tujuan);
        if ($tujuan === '' || str_starts_with($tujuan, 'http://') || str_starts_with($tujuan, 'https://') || str_starts_with($tujuan, '//')) {
            return '';
        }

        return str_starts_with($tujuan, '/') ? $tujuan : '/' . $tujuan;
    }

    /**
     * Menentukan tujuan dashboard default berdasarkan peran pengguna (ADMIN atau USER).
     */
    private function ruteDashboardSesuaiPeran(?array $pengguna = null): string
    {
        $dataUser = $pengguna ?? ($this->session->get('pengguna') ?? []);
        $peran    = strtoupper(trim((string) ($dataUser['role'] ?? 'USER')));

        return $peran === 'ADMIN' ? '/admin' : '/dashboard';
    }
}

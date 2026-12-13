<?php

namespace App\Controllers;

use App\Libraries\KlienApiSoundtrack;

class Autentikasi extends BaseController
{
    public function formMasuk()
    {
        $this->setHeaderAntiCache();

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
        $inginJson     = $this->permintaanInginJson();

        // Tolak pengajuan kosong tanpa memuat ulang halaman pada permintaan AJAX
        if ($identitas === '' || $kataSandi === '') {
            $pesanKosong = 'Email atau username dan password wajib diisi.';
            if ($inginJson) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status'  => 422,
                    'message' => $pesanKosong,
                ]);
            }

            return redirect()->back()
                ->withInput()
                ->with('kesalahan', $pesanKosong);
        }

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->kirimPost('/auth/login', [
            'identifier' => $identitas,
            'password'   => $kataSandi,
        ]);

        if ($respons['status_http'] !== 200 || empty($respons['isi']['access_token'])) {
            if (in_array($respons['status_http'], [400, 401, 422], true)) {
                $pesanError = 'Email atau password salah.';
                $kodeStatus = 401;
            } elseif ($respons['status_http'] === 403) {
                $pesanError = (string) ($respons['isi']['message'] ?? 'Akun Anda sedang dinonaktifkan. Hubungi administrator.');
                $kodeStatus = 403;
            } else {
                $pesanError = (string) ($respons['isi']['message'] ?? 'Tidak dapat menghubungi server autentikasi. Coba lagi.');
                $kodeStatus = $respons['status_http'] >= 400 ? $respons['status_http'] : 500;
            }

            if ($inginJson) {
                return $this->response->setStatusCode($kodeStatus)->setJSON([
                    'status'  => $kodeStatus,
                    'message' => $pesanError,
                ]);
            }

            return redirect()->back()
                ->withInput()
                ->with('kesalahan', $pesanError);
        }

        $penggunaLogin = $respons['isi']['user'] ?? [];
        $this->session->set([
            'pengguna'      => $penggunaLogin,
            'access_token'  => $respons['isi']['access_token'],
            'refresh_token' => $respons['isi']['refresh_token'] ?? '',
        ]);

        $tujuanAkhir = $tujuanKembali !== '' ? $tujuanKembali : $this->ruteDashboardSesuaiPeran($penggunaLogin);

        if ($inginJson) {
            return $this->response->setStatusCode(200)->setJSON([
                'status'       => 200,
                'message'      => 'Login berhasil.',
                'redirect_url' => base_url(ltrim($tujuanAkhir, '/')),
            ]);
        }

        return redirect()->to($tujuanAkhir)
            ->with('sukses', 'Berhasil masuk. Pemutar audio penuh kini aktif untuk akun Anda.');
    }

    public function formDaftar()
    {
        $this->setHeaderAntiCache();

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
        $email           = strtolower(trim((string) $this->request->getPost('email')));
        $kataSandi       = (string) $this->request->getPost('password');
        $konfirmasiSandi = (string) $this->request->getPost('password_confirm');
        $tujuanKembali   = $this->bersihkanTujuanKembali((string) $this->request->getPost('kembali'));
        $inginJson       = $this->permintaanInginJson();

        $pesanValidasi = $this->validasiInputDaftar($username, $email, $kataSandi, $konfirmasiSandi);
        if ($pesanValidasi !== null) {
            if ($inginJson) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status'  => 422,
                    'message' => $pesanValidasi,
                ]);
            }

            return redirect()->back()
                ->withInput()
                ->with('kesalahan', $pesanValidasi);
        }

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->kirimPost('/auth/register', [
            'username'  => $username,
            'email'     => $email,
            'full_name' => $username,
            'password'  => $kataSandi,
        ]);

        if ($respons['status_http'] !== 201) {
            $pesanError = $respons['isi']['messages'] ?? $respons['isi']['message'] ?? 'Pendaftaran gagal.';
            if (is_array($pesanError)) {
                $pesanError = implode(' ', array_values($pesanError));
            }
            $kodeStatus = $respons['status_http'] >= 400 ? $respons['status_http'] : 400;

            if ($inginJson) {
                return $this->response->setStatusCode($kodeStatus)->setJSON([
                    'status'  => $kodeStatus,
                    'message' => (string) $pesanError,
                ]);
            }

            return redirect()->back()
                ->withInput()
                ->with('kesalahan', (string) $pesanError);
        }

        // Cabut token sementara dari endpoint register agar pengguna tidak otomatis login
        $tokenAksesBaru   = (string) ($respons['isi']['access_token'] ?? '');
        $tokenRefreshBaru = (string) ($respons['isi']['refresh_token'] ?? '');
        if ($tokenAksesBaru !== '' || $tokenRefreshBaru !== '') {
            $klienApi->kirimPost('/auth/logout', ['refresh_token' => $tokenRefreshBaru], $tokenAksesBaru);
        }

        $urlMasuk = base_url('masuk' . ($tujuanKembali !== '' ? '?kembali=' . urlencode($tujuanKembali) : ''));

        if ($inginJson) {
            return $this->response->setStatusCode(201)->setJSON([
                'status'       => 201,
                'message'      => 'Pendaftaran berhasil! Silakan login.',
                'redirect_url' => $urlMasuk,
            ]);
        }

        return redirect()->to($urlMasuk)
            ->with('sukses', 'Pendaftaran berhasil! Silakan login.');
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

        // Hapus data sesi dan hancurkan sesi agar tombol Back tidak bisa membuka akun
        $this->session->remove(['pengguna', 'access_token', 'refresh_token']);
        $this->session->destroy();
        $this->setHeaderAntiCache();

        return redirect()->to('/masuk');
    }

    public function profil()
    {
        $this->setHeaderAntiCache();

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
     * Memeriksa apakah permintaan mengharapkan respons JSON (AJAX fetch).
     */
    private function permintaanInginJson(): bool
    {
        if ($this->request->isAJAX()) {
            return true;
        }

        $headerTerima = strtolower((string) $this->request->getHeaderLine('Accept'));
        return str_contains($headerTerima, 'application/json');
    }

    /**
     * Memvalidasi isian formulir pendaftaran dengan pesan kesalahan spesifik.
     */
    private function validasiInputDaftar(
        string $username,
        string $email,
        string $kataSandi,
        string $konfirmasiSandi
    ): ?string {
        if ($username === '') {
            return 'Username wajib diisi.';
        }
        if (strlen($username) < 3 || strlen($username) > 50) {
            return 'Username harus terdiri dari 3 sampai 50 karakter.';
        }
        if ($email === '') {
            return 'Alamat email wajib diisi.';
        }
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Format alamat email tidak valid.';
        }
        if ($kataSandi === '') {
            return 'Kata sandi wajib diisi.';
        }
        if (strlen($kataSandi) < 8) {
            return 'Kata sandi minimal 8 karakter.';
        }
        if ($kataSandi !== $konfirmasiSandi) {
            return 'Konfirmasi kata sandi tidak cocok dengan kata sandi.';
        }

        return null;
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

        $pathBersih = str_starts_with($tujuan, '/') ? $tujuan : '/' . $tujuan;
        $pathDasar  = (string) parse_url($pathBersih, PHP_URL_PATH);

        // Hindari kembali ke halaman autentikasi setelah login berhasil
        foreach (['/masuk', '/daftar', '/keluar', '/lupa-sandi'] as $ruteAuth) {
            if ($pathDasar === $ruteAuth || str_starts_with($pathDasar, $ruteAuth . '/')) {
                return '';
            }
        }

        return $pathBersih;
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

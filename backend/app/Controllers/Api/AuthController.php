<?php

namespace App\Controllers\Api;

use App\Libraries\LayananTokenAuth;
use App\Models\AudioPlayLogModel;
use App\Models\UserModel;
use App\Models\UserSessionModel;
use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\RESTful\ResourceController;

class AuthController extends ResourceController
{
    protected $format = 'json';

    /**
     * Mendaftarkan pengguna baru ke tabel users dan langsung membuat sesi login.
     * POST /api/auth/register
     */
    public function register()
    {
        $input = $this->ambilInputPermintaan();
        if ($input === null) {
            return $this->fail('Body permintaan harus berupa JSON yang valid.', 400);
        }

        $username    = trim((string) ($input['username'] ?? ''));
        $email       = strtolower(trim((string) ($input['email'] ?? '')));
        $kataSandi   = (string) ($input['password'] ?? '');
        $namaLengkap = trim((string) ($input['full_name'] ?? ''));

        $kesalahanValidasi = $this->validasiPendaftaran($username, $email, $kataSandi, $namaLengkap);
        if (! empty($kesalahanValidasi)) {
            return $this->failValidationErrors($kesalahanValidasi);
        }

        $modelPengguna = new UserModel();

        // Pastikan username dan email belum terdaftar
        if ($modelPengguna->cariBerdasarkanEmailAtauUsername($username) !== null) {
            return $this->fail(['username' => 'Username sudah digunakan oleh pengguna lain.'], 409);
        }

        if ($modelPengguna->cariBerdasarkanEmailAtauUsername($email) !== null) {
            return $this->fail(['email' => 'Email sudah terdaftar. Silakan gunakan email lain atau masuk.'], 409);
        }

        $hashKataSandi = password_hash($kataSandi, PASSWORD_BCRYPT);
        $waktuSekarang = gmdate('Y-m-d H:i:sP');

        $modelPengguna->insert([
            'username'      => $username,
            'email'         => $email,
            'password_hash' => $hashKataSandi,
            'full_name'     => $namaLengkap !== '' ? $namaLengkap : $username,
            'role'          => 'USER',
            'is_active'     => true,
            'last_login_at' => $waktuSekarang,
        ]);

        $userId       = (int) $modelPengguna->getInsertID();
        $penggunaBaru = $modelPengguna->ambilBerdasarkanId($userId);

        if ($penggunaBaru === null) {
            return $this->failServerError('Gagal memuat data pengguna setelah pendaftaran.');
        }

        $paketToken = $this->buatSesiDanToken($penggunaBaru);

        return $this->respondCreated([
            'status'        => 201,
            'message'       => 'Pendaftaran akun berhasil.',
            'user'          => $modelPengguna->siapkanProfilPublik($penggunaBaru),
            'token_type'    => 'Bearer',
            'access_token'  => $paketToken['access_token'],
            'expires_in'    => $paketToken['expires_in'],
            'refresh_token' => $paketToken['refresh_token'],
        ]);
    }

    /**
     * Memverifikasi kredensial pengguna dan membuat sesi di user_sessions.
     * POST /api/auth/login
     */
    public function login()
    {
        $input = $this->ambilInputPermintaan();
        if ($input === null) {
            return $this->fail('Body permintaan harus berupa JSON yang valid.', 400);
        }

        $identitas = trim((string) ($input['identifier'] ?? $input['email'] ?? $input['username'] ?? ''));
        $kataSandi = (string) ($input['password'] ?? '');

        if ($identitas === '' || $kataSandi === '') {
            return $this->failValidationErrors([
                'identifier' => 'Email atau username wajib diisi.',
                'password'   => 'Kata sandi wajib diisi.',
            ]);
        }

        $modelPengguna = new UserModel();
        $pengguna      = $modelPengguna->cariBerdasarkanEmailAtauUsername($identitas);

        if ($pengguna === null || ! password_verify($kataSandi, (string) $pengguna['password_hash'])) {
            return $this->failUnauthorized('Email/username atau kata sandi salah.');
        }

        if (! $pengguna['is_active']) {
            return $this->failForbidden('Akun Anda sedang dinonaktifkan. Hubungi administrator.');
        }

        $modelPengguna->perbaruiWaktuLoginTerakhir((int) $pengguna['user_id']);
        $penggunaTerbaru = $modelPengguna->ambilBerdasarkanId((int) $pengguna['user_id']) ?? $pengguna;
        $paketToken      = $this->buatSesiDanToken($penggunaTerbaru);

        return $this->respond([
            'status'        => 200,
            'message'       => 'Login berhasil.',
            'user'          => $modelPengguna->siapkanProfilPublik($penggunaTerbaru),
            'token_type'    => 'Bearer',
            'access_token'  => $paketToken['access_token'],
            'expires_in'    => $paketToken['expires_in'],
            'refresh_token' => $paketToken['refresh_token'],
        ]);
    }

    /**
     * Memperbarui access token menggunakan refresh token yang valid (rotasi token).
     * POST /api/auth/refresh
     */
    public function refresh()
    {
        $input = $this->ambilInputPermintaan();
        if ($input === null || empty($input['refresh_token'])) {
            return $this->fail('refresh_token wajib dikirimkan.', 400);
        }

        $tokenRefreshMentah = trim((string) $input['refresh_token']);
        $hashRefresh        = hash('sha256', $tokenRefreshMentah);

        $modelSesi  = new UserSessionModel();
        $sesiLama   = $modelSesi->cariSesiAktifBerdasarkanHash($hashRefresh);

        if ($sesiLama === null) {
            return $this->failUnauthorized('Refresh token tidak valid, sudah dicabut, atau kedaluwarsa.');
        }

        $modelPengguna = new UserModel();
        $pengguna      = $modelPengguna->ambilBerdasarkanId((int) $sesiLama['user_id']);

        if ($pengguna === null || ! $pengguna['is_active']) {
            return $this->failUnauthorized('Akun pengguna tidak ditemukan atau tidak aktif.');
        }

        // Cabut sesi lama lalu terbitkan pasangan token baru
        $modelSesi->cabutSesi($hashRefresh);
        $paketToken = $this->buatSesiDanToken($pengguna);

        return $this->respond([
            'status'        => 200,
            'message'       => 'Token berhasil diperbarui.',
            'user'          => $modelPengguna->siapkanProfilPublik($pengguna),
            'token_type'    => 'Bearer',
            'access_token'  => $paketToken['access_token'],
            'expires_in'    => $paketToken['expires_in'],
            'refresh_token' => $paketToken['refresh_token'],
        ]);
    }

    /**
     * Mencabut sesi pengguna di tabel user_sessions (logout).
     * POST /api/auth/logout
     */
    public function logout()
    {
        $input     = $this->ambilInputPermintaan() ?? [];
        $modelSesi = new UserSessionModel();
        $dicabut   = false;

        if (! empty($input['refresh_token'])) {
            $hashRefresh = hash('sha256', trim((string) $input['refresh_token']));
            $modelSesi->cabutSesi($hashRefresh);
            $dicabut = true;
        }

        // Cabut juga berdasarkan session_id dari Bearer access token apabila dikirimkan
        $headerOtorisasi = $this->request->getHeaderLine('Authorization');
        if (preg_match('/^\s*Bearer\s+(.+)$/i', $headerOtorisasi, $cocok)) {
            $layananAuth = new LayananTokenAuth();
            $payload     = $layananAuth->verifikasiTokenAkses(trim($cocok[1]));
            if ($payload !== null && ! empty($payload['sid']) && ! empty($payload['sub'])) {
                $modelSesi->cabutSesiBerdasarkanId((string) $payload['sid'], (int) $payload['sub']);
                $dicabut = true;
            }
        }

        if (! $dicabut) {
            return $this->fail('Kirimkan refresh_token atau header Authorization Bearer untuk keluar.', 400);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Logout berhasil. Sesi telah dicabut.',
        ]);
    }

    /**
     * Mengembalikan profil pengguna yang sedang login beserta ringkasan statistik dengar dan riwayat pemutaran.
     * GET /api/auth/me
     */
    public function me()
    {
        $penggunaAktif = LayananTokenAuth::ambilPenggunaAktif();
        if ($penggunaAktif === null) {
            return $this->failUnauthorized('Pengguna tidak terautentikasi.');
        }

        $modelPengguna = new UserModel();
        $modelLogPutar = new AudioPlayLogModel();
        $modelSesi     = new UserSessionModel();
        $userId        = (int) $penggunaAktif['user_id'];
        $statistik     = $modelLogPutar->ambilStatistikPutarPengguna($userId);

        return $this->respond([
            'status'                => 200,
            'message'               => 'Profil pengguna aktif.',
            'user'                  => $modelPengguna->siapkanProfilPublik($penggunaAktif),
            'total_diputar'         => $statistik['total_diputar'],
            'total_lagu_unik'       => $statistik['total_lagu_unik'],
            'sesi_aktif'            => $modelSesi->hitungSesiAktifPengguna($userId),
            'statistik_media'       => [
                'anime' => $statistik['jumlah_anime'],
                'film'  => $statistik['jumlah_film'],
            ],
            'kategori_favorit'      => $statistik['kategori_favorit'],
            'riwayat_putar_terbaru' => $modelLogPutar->ambilRiwayatPutarPengguna($userId, 25),
        ]);
    }

    /**
     * Memperbarui nama tampilan (full_name) pengguna yang sedang login.
     * PUT /api/auth/profil
     */
    public function perbaruiProfil()
    {
        $penggunaAktif = LayananTokenAuth::ambilPenggunaAktif();
        if ($penggunaAktif === null) {
            return $this->failUnauthorized('Pengguna tidak terautentikasi.');
        }

        $input = $this->ambilInputPermintaan();
        if ($input === null) {
            return $this->fail('Body permintaan harus berupa JSON yang valid.', 400);
        }

        $namaLengkap = trim((string) ($input['full_name'] ?? ''));
        if (strlen($namaLengkap) < 2 || strlen($namaLengkap) > 120) {
            return $this->failValidationErrors([
                'full_name' => 'Nama tampilan wajib diisi antara 2 hingga 120 karakter.',
            ]);
        }

        $modelPengguna = new UserModel();
        $userId        = (int) $penggunaAktif['user_id'];
        $modelPengguna->perbaruiNamaLengkap($userId, $namaLengkap);
        $penggunaTerbaru = $modelPengguna->ambilBerdasarkanId($userId) ?? $penggunaAktif;

        return $this->respond([
            'status'  => 200,
            'message' => 'Nama profil berhasil diperbarui.',
            'user'    => $modelPengguna->siapkanProfilPublik($penggunaTerbaru),
        ]);
    }

    /**
     * Mengganti kata sandi akun aktif dan mencabut sesi login perangkat lain.
     * PUT /api/auth/sandi
     */
    public function gantiSandi()
    {
        $penggunaAktif = LayananTokenAuth::ambilPenggunaAktif();
        if ($penggunaAktif === null) {
            return $this->failUnauthorized('Pengguna tidak terautentikasi.');
        }

        $input = $this->ambilInputPermintaan();
        if ($input === null) {
            return $this->fail('Body permintaan harus berupa JSON yang valid.', 400);
        }

        $sandiSaatIni     = (string) ($input['current_password'] ?? '');
        $sandiBaru        = (string) ($input['new_password'] ?? '');
        $konfirmasiSandi  = (string) ($input['new_password_confirm'] ?? $sandiBaru);

        $kesalahan = [];
        if ($sandiSaatIni === '') {
            $kesalahan['current_password'] = 'Kata sandi saat ini wajib diisi.';
        }
        if (strlen($sandiBaru) < 8) {
            $kesalahan['new_password'] = 'Kata sandi baru minimal 8 karakter.';
        }
        if ($sandiBaru !== $konfirmasiSandi) {
            $kesalahan['new_password_confirm'] = 'Konfirmasi kata sandi baru tidak cocok.';
        }
        if (! empty($kesalahan)) {
            return $this->failValidationErrors($kesalahan);
        }

        if (! password_verify($sandiSaatIni, (string) $penggunaAktif['password_hash'])) {
            return $this->fail('Kata sandi saat ini tidak sesuai.', 400);
        }

        if (password_verify($sandiBaru, (string) $penggunaAktif['password_hash'])) {
            return $this->fail('Kata sandi baru harus berbeda dari kata sandi sebelumnya.', 400);
        }

        $modelPengguna = new UserModel();
        $userId        = (int) $penggunaAktif['user_id'];
        $modelPengguna->perbaruiKataSandi($userId, password_hash($sandiBaru, PASSWORD_BCRYPT));

        // Cabut sesi di perangkat lain agar keamanan akun tetap terjaga
        $sessionIdSaatIni = (string) (LayananTokenAuth::ambilSessionIdAktif() ?? '');
        $modelSesi        = new UserSessionModel();
        $modelSesi->cabutSesiLainPengguna($userId, $sessionIdSaatIni);

        return $this->respond([
            'status'  => 200,
            'message' => 'Kata sandi berhasil diperbarui. Sesi perangkat lain telah dicabut.',
        ]);
    }

    /**
     * Mengatur ulang kata sandi akun USER yang lupa sandi dengan verifikasi kombinasi username dan email.
     * POST /api/auth/lupa-sandi
     */
    public function lupaSandi()
    {
        $input = $this->ambilInputPermintaan();
        if ($input === null) {
            return $this->fail('Body permintaan harus berupa JSON yang valid.', 400);
        }

        $username        = trim((string) ($input['username'] ?? ''));
        $email           = strtolower(trim((string) ($input['email'] ?? '')));
        $sandiBaru       = (string) ($input['new_password'] ?? '');
        $konfirmasiSandi = (string) ($input['new_password_confirm'] ?? $sandiBaru);

        $kesalahan = [];
        if ($username === '') {
            $kesalahan['username'] = 'Username wajib diisi.';
        }
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $kesalahan['email'] = 'Format alamat email tidak valid.';
        }
        if (strlen($sandiBaru) < 8) {
            $kesalahan['new_password'] = 'Kata sandi baru minimal 8 karakter.';
        }
        if ($sandiBaru !== $konfirmasiSandi) {
            $kesalahan['new_password_confirm'] = 'Konfirmasi kata sandi baru tidak cocok.';
        }
        if (! empty($kesalahan)) {
            return $this->failValidationErrors($kesalahan);
        }

        $modelPengguna = new UserModel();
        $pengguna      = $modelPengguna->cariBerdasarkanUsernameDanEmail($username, $email);

        if ($pengguna === null) {
            return $this->failNotFound('Kombinasi username dan alamat email tidak ditemukan.');
        }

        if (strtoupper((string) ($pengguna['role'] ?? 'USER')) === 'ADMIN') {
            return $this->failForbidden('Reset kata sandi publik tidak diizinkan untuk akun administrator.');
        }

        if (! $pengguna['is_active']) {
            return $this->failForbidden('Akun sedang dinonaktifkan.');
        }

        $userId = (int) $pengguna['user_id'];
        $modelPengguna->perbaruiKataSandi($userId, password_hash($sandiBaru, PASSWORD_BCRYPT));

        // Cabut seluruh sesi lama agar wajib masuk kembali dengan kata sandi baru
        $modelSesi = new UserSessionModel();
        $modelSesi->cabutSemuaSesiPengguna($userId);

        return $this->respond([
            'status'  => 200,
            'message' => 'Kata sandi berhasil diatur ulang. Silakan masuk dengan kata sandi baru Anda.',
        ]);
    }

    /**
     * Membuat sesi di database dan menerbitkan Access Token + Refresh Token.
     */
    private function buatSesiDanToken(array $pengguna): array
    {
        $layananAuth = new LayananTokenAuth();
        $modelSesi   = new UserSessionModel();

        $sessionId    = $layananAuth->buatUuidV4();
        $tokenRefresh = $layananAuth->buatTokenRefresh();
        $tokenAkses   = $layananAuth->buatTokenAkses($pengguna, $sessionId);

        $userAgent = $this->request->getUserAgent()->getAgentString();
        $alamatIp  = $this->request->getIPAddress();

        $modelSesi->buatSesiBaru(
            $sessionId,
            (int) $pengguna['user_id'],
            $tokenRefresh['token_hash'],
            $userAgent !== '' ? $userAgent : null,
            $alamatIp !== '' ? $alamatIp : null,
            $tokenRefresh['expires_at']
        );

        return [
            'access_token'  => $tokenAkses['access_token'],
            'expires_in'    => $tokenAkses['expires_in'],
            'refresh_token' => $tokenRefresh['raw_token'],
        ];
    }

    /**
     * Memvalidasi field pendaftaran pengguna baru.
     */
    private function validasiPendaftaran(string $username, string $email, string $kataSandi, string $namaLengkap): array
    {
        $kesalahan = [];

        if (strlen($username) < 3 || strlen($username) > 50 || ! preg_match('/^[a-zA-Z0-9_.-]+$/', $username)) {
            $kesalahan['username'] = 'Username harus 3–50 karakter dan hanya boleh huruf, angka, titik, garis bawah, atau tanda hubung.';
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $kesalahan['email'] = 'Format alamat email tidak valid.';
        }

        if (strlen($kataSandi) < 8) {
            $kesalahan['password'] = 'Kata sandi minimal 8 karakter.';
        }

        if (strlen($namaLengkap) > 120) {
            $kesalahan['full_name'] = 'Nama lengkap maksimal 120 karakter.';
        }

        return $kesalahan;
    }

    /**
     * Membaca input request baik dari JSON body maupun form POST.
     */
    private function ambilInputPermintaan(): ?array
    {
        try {
            $dataJson = $this->request->getJSON(true);
            if (is_array($dataJson)) {
                return $dataJson;
            }
        } catch (HTTPException $e) {
            return null;
        }

        $dataPost = $this->request->getPost();
        if (! empty($dataPost)) {
            return $dataPost;
        }

        return null;
    }
}

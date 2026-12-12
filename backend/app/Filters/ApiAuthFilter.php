<?php

namespace App\Filters;

use App\Libraries\LayananTokenAuth;
use App\Models\UserModel;
use App\Models\UserSessionModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        LayananTokenAuth::bersihkanPenggunaAktif();

        $headerOtorisasi = $request->getHeaderLine('Authorization');
        if (! preg_match('/^\s*Bearer\s+(.+)$/i', $headerOtorisasi, $cocok)) {
            return $this->responsTidakTerotorisasi('Wajib login untuk mengakses fitur ini.');
        }

        $tokenAkses  = trim($cocok[1]);
        $layananAuth = new LayananTokenAuth();

        try {
            $payload = $layananAuth->verifikasiTokenAkses($tokenAkses);
        } catch (\Throwable $kesalahan) {
            return $this->responsTidakTerotorisasi('Konfigurasi autentikasi server tidak valid.');
        }

        if ($payload === null) {
            return $this->responsTidakTerotorisasi('Token tidak valid atau sudah kedaluwarsa. Silakan login kembali.');
        }

        $userId    = (int) $payload['sub'];
        $sessionId = (string) $payload['sid'];

        // Pastikan sesi belum dicabut (logout) dan masih berlaku di user_sessions
        $modelSesi = new UserSessionModel();
        if (! $modelSesi->cekSesiAktif($sessionId, $userId)) {
            return $this->responsTidakTerotorisasi('Sesi login sudah berakhir atau dicabut. Silakan login kembali.');
        }

        // Pastikan akun pengguna ada dan berstatus aktif
        $modelPengguna = new UserModel();
        $pengguna      = $modelPengguna->ambilBerdasarkanId($userId);

        if ($pengguna === null || ! $pengguna['is_active']) {
            return $this->responsTidakTerotorisasi('Akun pengguna tidak ditemukan atau tidak aktif.');
        }

        LayananTokenAuth::setPenggunaAktif($pengguna, $sessionId);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada aksi tambahan setelah response
    }

    private function responsTidakTerotorisasi(string $pesan): ResponseInterface
    {
        return Services::response()
            ->setStatusCode(401)
            ->setJSON([
                'status'  => 401,
                'message' => $pesan,
            ]);
    }
}

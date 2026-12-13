<?php

namespace App\Filters;

use App\Libraries\LayananTokenAuth;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class AdminApiFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $penggunaAktif = LayananTokenAuth::ambilPenggunaAktif();
        if ($penggunaAktif === null) {
            return Services::response()
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => 401,
                    'message' => 'Wajib login sebagai administrator untuk mengakses endpoint ini.',
                ]);
        }

        $peran = strtoupper(trim((string) ($penggunaAktif['role'] ?? 'USER')));
        if ($peran !== 'ADMIN') {
            return Services::response()
                ->setStatusCode(403)
                ->setJSON([
                    'status'  => 403,
                    'message' => 'Akses ditolak. Endpoint ini khusus administrator BelakangLayar.',
                ]);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada aksi tambahan setelah response
    }
}

<?php

namespace App\Libraries;

use Config\Services;

/**
 * Klien HTTP untuk berkomunikasi dengan Backend REST API (db_soundtrack).
 */
class KlienApiSoundtrack
{
    private string $baseUrlApi;

    public function __construct()
    {
        $this->baseUrlApi = rtrim((string) env('API_BASE_URL', 'https://api-belakanglayar.vulnera.web.id/api'), '/');
    }

    /**
     * Mengirim permintaan GET publik ke Backend API.
     */
    public function ambilGet(string $path, array $query = [], int $timeoutDetik = 15): array
    {
        return $this->kirimPermintaan('GET', $path, [
            'timeout' => max(5, $timeoutDetik),
            'query'   => array_filter($query, static fn ($nilai) => $nilai !== null && $nilai !== ''),
        ]);
    }

    /**
     * Mengirim permintaan POST JSON ke Backend API.
     */
    public function kirimPost(string $path, array $body = [], ?string $tokenAkses = null): array
    {
        $opsi = ['json' => $body];
        if ($tokenAkses !== null && $tokenAkses !== '') {
            $opsi['headers'] = ['Authorization' => 'Bearer ' . $tokenAkses];
        }

        return $this->kirimPermintaan('POST', $path, $opsi);
    }

    /**
     * Mengirim permintaan GET terautentikasi dengan auto-refresh token jika token akses kedaluwarsa.
     */
    public function ambilDenganToken(string $path, array $query = []): array
    {
        $sesi       = service('session');
        $tokenAkses = (string) ($sesi->get('access_token') ?? '');

        if ($tokenAkses === '') {
            return [
                'status_http' => 401,
                'isi'         => ['status' => 401, 'message' => 'Wajib login untuk mengakses fitur ini.'],
            ];
        }

        $respons = $this->kirimPermintaan('GET', $path, [
            'query'   => array_filter($query, static fn ($nilai) => $nilai !== null && $nilai !== ''),
            'headers' => ['Authorization' => 'Bearer ' . $tokenAkses],
        ]);

        // Coba perbarui access_token bila kedaluwarsa (401) menggunakan refresh_token
        if ($respons['status_http'] === 401) {
            $tokenRefresh = (string) ($sesi->get('refresh_token') ?? '');
            if ($tokenRefresh !== '') {
                $hasilRefresh = $this->kirimPost('/auth/refresh', ['refresh_token' => $tokenRefresh]);
                if ($hasilRefresh['status_http'] === 200 && ! empty($hasilRefresh['isi']['access_token'])) {
                    $sesi->set([
                        'pengguna'      => $hasilRefresh['isi']['user'] ?? $sesi->get('pengguna'),
                        'access_token'  => $hasilRefresh['isi']['access_token'],
                        'refresh_token' => $hasilRefresh['isi']['refresh_token'] ?? $tokenRefresh,
                    ]);

                    $respons = $this->kirimPermintaan('GET', $path, [
                        'query'   => array_filter($query, static fn ($nilai) => $nilai !== null && $nilai !== ''),
                        'headers' => ['Authorization' => 'Bearer ' . $hasilRefresh['isi']['access_token']],
                    ]);
                } else {
                    $sesi->remove(['pengguna', 'access_token', 'refresh_token']);
                }
            }
        }

        return $respons;
    }

    /**
     * Mengirim permintaan terautentikasi dengan metode POST/PUT/PATCH/DELETE dan auto-refresh token.
     */
    public function kirimDenganToken(string $metode, string $path, array $body = [], array $query = []): array
    {
        $sesi       = service('session');
        $tokenAkses = (string) ($sesi->get('access_token') ?? '');

        if ($tokenAkses === '') {
            return [
                'status_http' => 401,
                'isi'         => ['status' => 401, 'message' => 'Wajib login untuk mengakses fitur ini.'],
            ];
        }

        $metodeBersih = strtoupper(trim($metode));
        $opsi         = [
            'query'   => array_filter($query, static fn ($nilai) => $nilai !== null && $nilai !== ''),
            'headers' => ['Authorization' => 'Bearer ' . $tokenAkses],
        ];
        if (! empty($body) || in_array($metodeBersih, ['POST', 'PUT', 'PATCH'], true)) {
            $opsi['json'] = $body;
        }

        $respons = $this->kirimPermintaan($metodeBersih, $path, $opsi);

        if ($respons['status_http'] === 401) {
            $tokenRefresh = (string) ($sesi->get('refresh_token') ?? '');
            if ($tokenRefresh !== '') {
                $hasilRefresh = $this->kirimPost('/auth/refresh', ['refresh_token' => $tokenRefresh]);
                if ($hasilRefresh['status_http'] === 200 && ! empty($hasilRefresh['isi']['access_token'])) {
                    $sesi->set([
                        'pengguna'      => $hasilRefresh['isi']['user'] ?? $sesi->get('pengguna'),
                        'access_token'  => $hasilRefresh['isi']['access_token'],
                        'refresh_token' => $hasilRefresh['isi']['refresh_token'] ?? $tokenRefresh,
                    ]);

                    $opsi['headers']['Authorization'] = 'Bearer ' . $hasilRefresh['isi']['access_token'];
                    $respons = $this->kirimPermintaan($metodeBersih, $path, $opsi);
                } else {
                    $sesi->remove(['pengguna', 'access_token', 'refresh_token']);
                }
            }
        }

        return $respons;
    }

    /**
     * Mengeksekusi permintaan HTTP ke Backend API dan mengurai response JSON secara aman.
     */
    private function kirimPermintaan(string $metode, string $path, array $opsi = []): array
    {
        $url = $this->baseUrlApi . '/' . ltrim($path, '/');

        $opsiStandar = [
            'timeout'     => 10,
            'http_errors' => false,
            'headers'     => array_merge(
                ['Accept' => 'application/json'],
                $opsi['headers'] ?? []
            ),
        ];

        unset($opsi['headers']);
        $opsiGabungan = array_merge($opsiStandar, $opsi);

        try {
            $klien   = Services::curlrequest([], null, null, false);
            $respons = $klien->request($metode, $url, $opsiGabungan);
            $status  = $respons->getStatusCode();
            $isiTeks = (string) $respons->getBody();
            $isiJson = json_decode($isiTeks, true);

            return [
                'status_http' => $status,
                'isi'         => is_array($isiJson) ? $isiJson : ['message' => $isiTeks],
            ];
        } catch (\Throwable $kesalahan) {
            return [
                'status_http' => 503,
                'isi'         => [
                    'status'  => 503,
                    'message' => 'Tidak dapat terhubung ke server API Backend.',
                ],
            ];
        }
    }
}

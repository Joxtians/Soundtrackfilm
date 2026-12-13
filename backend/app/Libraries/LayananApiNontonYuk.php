<?php

namespace App\Libraries;

use Config\Services;

/**
 * Klien HTTP untuk mengambil katalog film, detail, rekomendasi, jadwal tayang, dan studio
 * secara langsung dari API Mitra Bioskop (NontonYuk).
 */
class LayananApiNontonYuk
{
    private string $baseUrlApi;
    private string $baseUrlAset;
    private int $batasWaktuDetik = 30;

    public function __construct()
    {
        $this->baseUrlApi  = rtrim((string) env('NONTONYUK_API_BASE_URL', 'https://nontonyuk-laravel.onrender.com/api'), '/');
        $this->baseUrlAset = rtrim((string) env('NONTONYUK_ASSET_BASE_URL', 'https://nontonyuk-laravel.onrender.com'), '/');
    }

    /**
     * Mengambil daftar film dari GET /movies (parameter search, movie_id, limit, age_rating).
     */
    public function ambilDaftarFilm(?string $kataKunci = null, int $batas = 12, ?string $ratingUsia = null): array
    {
        $query = [
            'limit' => min(300, max(1, $batas)),
        ];

        $kataBersih = trim((string) ($kataKunci ?? ''));
        if ($kataBersih !== '') {
            $query['search'] = $kataBersih;
        }
        if ($ratingUsia !== null && trim($ratingUsia) !== '') {
            $query['age_rating'] = trim($ratingUsia);
        }

        $respons = $this->kirimGet('/movies', $query);
        if (! $respons['berhasil']) {
            return [
                'berhasil'    => false,
                'status_http' => $respons['status_http'],
                'pesan_error' => $respons['pesan_error'],
                'data'        => [],
                'total'       => 0,
            ];
        }

        $dataPayload = is_array($respons['isi']['data'] ?? null) ? $respons['isi']['data'] : [];
        $daftarMentah = is_array($dataPayload['movies'] ?? null) ? $dataPayload['movies'] : [];
        $daftarRapi   = [];

        foreach ($daftarMentah as $item) {
            if (is_array($item)) {
                $daftarRapi[] = $this->normalisasiFilm($item);
            }
        }

        return [
            'berhasil'    => true,
            'status_http' => 200,
            'pesan_error' => null,
            'data'        => $daftarRapi,
            'total'       => (int) ($dataPayload['total'] ?? count($daftarRapi)),
        ];
    }

    /**
     * Mengambil detail satu film melalui GET /movies?movie_id={id}.
     */
    public function ambilDetailFilm(int $movieId): array
    {
        $respons = $this->kirimGet('/movies', ['movie_id' => $movieId]);
        if (! $respons['berhasil']) {
            return [
                'berhasil'    => false,
                'status_http' => $respons['status_http'],
                'pesan_error' => $respons['pesan_error'],
                'data'        => null,
            ];
        }

        $daftarFilm = $respons['isi']['data']['movies'] ?? [];
        if (! is_array($daftarFilm) || empty($daftarFilm) || ! is_array($daftarFilm[0])) {
            return [
                'berhasil'    => false,
                'status_http' => 404,
                'pesan_error' => 'Film tidak ditemukan pada API mitra NontonYuk.',
                'data'        => null,
            ];
        }

        return [
            'berhasil'    => true,
            'status_http' => 200,
            'pesan_error' => null,
            'data'        => $this->normalisasiFilm($daftarFilm[0]),
        ];
    }

    /**
     * Mengambil film rekomendasi acak dari GET /movies/recommendations.
     */
    public function ambilRekomendasiFilm(int $batas = 4, ?string $ratingUsia = null): array
    {
        $query = ['limit' => min(12, max(1, $batas))];
        if ($ratingUsia !== null && trim($ratingUsia) !== '') {
            $query['age_rating'] = trim($ratingUsia);
        }

        $respons = $this->kirimGet('/movies/recommendations', $query);
        if (! $respons['berhasil']) {
            return [
                'berhasil'    => false,
                'status_http' => $respons['status_http'],
                'pesan_error' => $respons['pesan_error'],
                'data'        => [],
            ];
        }

        $daftarMentah = $respons['isi']['data']['movies'] ?? [];
        $daftarRapi   = [];

        if (is_array($daftarMentah)) {
            foreach ($daftarMentah as $item) {
                if (is_array($item)) {
                    $daftarRapi[] = $this->normalisasiFilm($item);
                }
            }
        }

        return [
            'berhasil'    => true,
            'status_http' => 200,
            'pesan_error' => null,
            'data'        => $daftarRapi,
        ];
    }

    /**
     * Mengambil daftar jadwal tayang satu film melalui GET /showtimes?movie_id={id}.
     */
    public function ambilJadwalFilm(int $movieId): array
    {
        $respons = $this->kirimGet('/showtimes', ['movie_id' => $movieId]);
        if (! $respons['berhasil']) {
            return [
                'berhasil'    => false,
                'status_http' => $respons['status_http'],
                'pesan_error' => $respons['pesan_error'],
                'data'        => [],
            ];
        }

        $dataPayload = $respons['isi']['data'] ?? [];
        $daftarJadwal = [];

        if (is_array($dataPayload)) {
            if (isset($dataPayload['showtimes']) && is_array($dataPayload['showtimes'])) {
                $daftarJadwal = $dataPayload['showtimes'];
            } elseif (array_is_list($dataPayload)) {
                $daftarJadwal = $dataPayload;
            }
        }

        return [
            'berhasil'    => true,
            'status_http' => 200,
            'pesan_error' => null,
            'data'        => $daftarJadwal,
        ];
    }

    /**
     * Mengambil daftar bioskop, studio, dan tipe studio dari GET /studios.
     */
    public function ambilDaftarStudio(): array
    {
        $respons = $this->kirimGet('/studios');
        if (! $respons['berhasil']) {
            return [
                'berhasil'    => false,
                'status_http' => $respons['status_http'],
                'pesan_error' => $respons['pesan_error'],
                'data'        => [
                    'studios'      => [],
                    'studio_types' => [],
                    'cinemas'      => [],
                    'kecamatan'    => [],
                ],
            ];
        }

        $dataPayload = is_array($respons['isi']['data'] ?? null) ? $respons['isi']['data'] : [];

        return [
            'berhasil'    => true,
            'status_http' => 200,
            'pesan_error' => null,
            'data'        => [
                'studios'      => is_array($dataPayload['studios'] ?? null) ? $dataPayload['studios'] : [],
                'studio_types' => is_array($dataPayload['studio_types'] ?? null) ? $dataPayload['studio_types'] : [],
                'cinemas'      => is_array($dataPayload['cinemas'] ?? null) ? $dataPayload['cinemas'] : [],
                'kecamatan'    => is_array($dataPayload['kecamatan'] ?? null) ? $dataPayload['kecamatan'] : [],
            ],
        ];
    }

    /**
     * Mengubah poster_path atau backdrop_path menjadi URL lengkap yang siap ditampilkan browser.
     */
    public function normalisasiUrlGambar(?string $pathGambar): ?string
    {
        $nilai = trim((string) ($pathGambar ?? ''));
        if ($nilai === '') {
            return null;
        }

        if (str_starts_with($nilai, 'https://') || str_starts_with($nilai, 'http://')) {
            return $nilai;
        }

        return $this->baseUrlAset . '/' . ltrim($nilai, '/');
    }

    /**
     * Menyamakan struktur item film NontonYuk agar konsisten dipakai BelakangLayar.
     */
    private function normalisasiFilm(array $item): array
    {
        $movieId      = (int) ($item['movie_id'] ?? 0);
        $tanggalRilis = (string) ($item['release_date'] ?? '');
        $tahunRilis   = preg_match('/^(\d{4})/', $tanggalRilis, $m) ? (int) $m[1] : null;
        $daftarGenre  = is_array($item['genre_names'] ?? null) ? $item['genre_names'] : [];
        $teksGenre    = implode(', ', $daftarGenre);
        $posterUrl    = $this->normalisasiUrlGambar($item['poster_path'] ?? null);
        $backdropUrl  = $this->normalisasiUrlGambar($item['backdrop_path'] ?? null);
        $bahasaAsli   = strtoupper(trim((string) ($item['original_language'] ?? '')));

        return [
            'id'                => $movieId,
            'work_id'           => $movieId,
            'movie_id'          => $movieId,
            'media_type'        => 'FILM',
            'label_media'       => 'Film',
            'partner_source'    => 'BIOSKOP',
            'partner_media_id'  => (string) $movieId,
            'title'             => (string) ($item['title'] ?? ''),
            'original_title'    => $item['original_title'] ?? null,
            'release_date'      => $tanggalRilis !== '' ? $tanggalRilis : null,
            'release_year'      => $tahunRilis,
            'original_language' => $item['original_language'] ?? null,
            'country'           => $bahasaAsli === 'ID' ? 'Indonesia' : ($bahasaAsli !== '' ? $bahasaAsli : 'Bioskop'),
            'duration_minutes'  => isset($item['duration_minutes']) ? (int) $item['duration_minutes'] : null,
            'age_rating'        => $item['age_rating'] ?? null,
            'vote_average'      => isset($item['vote_average']) ? (float) $item['vote_average'] : null,
            'vote_count'        => isset($item['vote_count']) ? (int) $item['vote_count'] : null,
            'genre_names'       => $daftarGenre,
            'format_or_genre'   => $teksGenre !== '' ? $teksGenre : 'Film Bioskop',
            'studio_or_prod'    => 'Bioskop Mitra NontonYuk',
            'poster_path'       => $item['poster_path'] ?? null,
            'backdrop_path'     => $item['backdrop_path'] ?? null,
            'poster_url'        => $posterUrl,
            'backdrop_url'      => $backdropUrl,
            'overview'          => $item['overview'] ?? null,
            'detail_path'       => '/karya/film/' . $movieId,
            'source_api'        => 'NONTONYUK',
        ];
    }

    /**
     * Mengirim permintaan HTTP GET ke API NontonYuk dengan timeout 30 detik (antisipasi cold start).
     */
    private function kirimGet(string $path, array $query = []): array
    {
        $url = $this->baseUrlApi . '/' . ltrim($path, '/');

        try {
            $klien   = Services::curlrequest([], null, null, false);
            $respons = $klien->request('GET', $url, [
                'query'           => $query,
                'connect_timeout' => 15,
                'timeout'         => $this->batasWaktuDetik,
                'http_errors'     => false,
                'headers'         => ['Accept' => 'application/json'],
            ]);

            $statusHttp = $respons->getStatusCode();
            $isiTeks    = (string) $respons->getBody();
            $isiJson    = json_decode($isiTeks, true);

            if ($statusHttp >= 200 && $statusHttp < 300 && is_array($isiJson) && ! empty($isiJson['status'])) {
                return [
                    'berhasil'    => true,
                    'status_http' => $statusHttp,
                    'pesan_error' => null,
                    'isi'         => $isiJson,
                ];
            }

            $pesanApi = is_array($isiJson)
                ? (string) ($isiJson['message'] ?? 'API bioskop NontonYuk mengembalikan status ' . $statusHttp . '.')
                : 'Server API bioskop NontonYuk sedang menyala atau tidak merespons.';

            return [
                'berhasil'    => false,
                'status_http' => $statusHttp > 0 ? $statusHttp : 503,
                'pesan_error' => $pesanApi,
                'isi'         => [],
            ];
        } catch (\Throwable $kesalahan) {
            return [
                'berhasil'    => false,
                'status_http' => 504,
                'pesan_error' => 'Koneksi ke server bioskop NontonYuk habis waktu (sedang menyalakan server). Silakan coba lagi.',
                'isi'         => [],
            ];
        }
    }
}

<?php

namespace App\Libraries;

use Config\Services;

/**
 * Klien HTTP untuk mengambil katalog dan detail anime secara langsung dari API Mitra AniCine.
 */
class LayananApiAnicine
{
    private string $baseUrl;
    private int $batasWaktuDetik = 12;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) env('ANICINE_API_BASE_URL', 'https://api-anicine.vulnera.web.id/api/v1'), '/');
    }

    /**
     * Mengambil daftar anime dari GET /api/v1/anime beserta paginasi dan filter resmi AniCine.
     */
    public function ambilDaftarAnime(array $filter = []): array
    {
        $halaman  = max(1, (int) ($filter['page'] ?? 1));
        $perPage  = min(100, max(1, (int) ($filter['per_page'] ?? ($filter['limit'] ?? 12))));
        $kataKunci = trim((string) ($filter['q'] ?? ''));

        $query = [
            'page'     => $halaman,
            'per_page' => $perPage,
        ];

        if ($kataKunci !== '') {
            $query['q'] = $kataKunci;
        }
        if (! empty($filter['type_id'])) {
            $query['type_id'] = (int) $filter['type_id'];
        }
        if (! empty($filter['genre_id'])) {
            $query['genre_id'] = (int) $filter['genre_id'];
        }
        if (! empty($filter['year'])) {
            $query['year'] = (int) $filter['year'];
        }
        if (! empty($filter['sort'])) {
            $query['sort'] = trim((string) $filter['sort']);
        }

        $respons = $this->kirimGet('/anime', $query);
        if (! $respons['berhasil']) {
            return [
                'berhasil'    => false,
                'status_http' => $respons['status_http'],
                'pesan_error' => $respons['pesan_error'],
                'data'        => [],
                'pagination'  => [
                    'page'        => $halaman,
                    'limit'       => $perPage,
                    'total'       => 0,
                    'total_pages' => 1,
                ],
            ];
        }

        $isi         = $respons['isi'];
        $daftarMentah = is_array($isi['data'] ?? null) ? $isi['data'] : [];
        $daftarRapi  = [];

        foreach ($daftarMentah as $item) {
            if (is_array($item)) {
                $daftarRapi[] = $this->normalisasiRingkasanAnime($item);
            }
        }

        $pager = is_array($isi['pager'] ?? null) ? $isi['pager'] : [];

        return [
            'berhasil'    => true,
            'status_http' => 200,
            'pesan_error' => null,
            'data'        => $daftarRapi,
            'pagination'  => [
                'page'        => (int) ($pager['current_page'] ?? $halaman),
                'limit'       => (int) ($pager['per_page'] ?? $perPage),
                'total'       => (int) ($pager['total_data'] ?? count($daftarRapi)),
                'total_pages' => max(1, (int) ($pager['total_pages'] ?? 1)),
            ],
        ];
    }

    /**
     * Mengambil detail lengkap satu anime dari GET /api/v1/anime/{id}.
     */
    public function ambilDetailAnime(int $animeId): array
    {
        $respons = $this->kirimGet('/anime/' . $animeId);
        if (! $respons['berhasil']) {
            return [
                'berhasil'    => false,
                'status_http' => $respons['status_http'],
                'pesan_error' => $respons['pesan_error'],
                'data'        => null,
            ];
        }

        $baris = $respons['isi']['data'] ?? null;
        if (! is_array($baris) || empty($baris['anime_id'])) {
            return [
                'berhasil'    => false,
                'status_http' => 404,
                'pesan_error' => 'Anime tidak ditemukan pada API mitra AniCine.',
                'data'        => null,
            ];
        }

        return [
            'berhasil'    => true,
            'status_http' => 200,
            'pesan_error' => null,
            'data'        => $this->normalisasiDetailAnime($baris),
        ];
    }

    /**
     * Mengambil metadata referensi dropdown (media_types, genres, age_ratings) dari GET /api/v1/anime/meta.
     */
    public function ambilMetadataAnime(): array
    {
        $respons = $this->kirimGet('/anime/meta');
        if (! $respons['berhasil']) {
            return [
                'berhasil'    => false,
                'status_http' => $respons['status_http'],
                'pesan_error' => $respons['pesan_error'],
                'data'        => [],
            ];
        }

        return [
            'berhasil'    => true,
            'status_http' => 200,
            'pesan_error' => null,
            'data'        => is_array($respons['isi']['data'] ?? null) ? $respons['isi']['data'] : [],
        ];
    }

    /**
     * Menyamakan format ringkasan anime dari AniCine agar konsisten dipakai API BelakangLayar.
     */
    private function normalisasiRingkasanAnime(array $item): array
    {
        $animeId    = (int) ($item['anime_id'] ?? 0);
        $tahunRilis = ! empty($item['premiered_year']) ? (int) $item['premiered_year'] : null;
        $judulUtama = (string) ($item['title'] ?? '');
        $judulAsli  = (string) ($item['title_japanese'] ?? ($item['title_english'] ?? $judulUtama));

        return [
            'id'               => $animeId,
            'work_id'          => $animeId,
            'anime_id'         => $animeId,
            'media_type'       => 'ANIME',
            'label_media'      => 'Anime',
            'partner_source'   => 'ANITRACK',
            'partner_media_id' => (string) $animeId,
            'title'            => $judulUtama,
            'title_english'    => $item['title_english'] ?? null,
            'title_japanese'   => $item['title_japanese'] ?? null,
            'original_title'   => $judulAsli,
            'release_year'     => $tahunRilis,
            'country'          => 'Jepang',
            'format_or_genre'  => $item['type_name'] ?? 'Anime',
            'type_name'        => $item['type_name'] ?? null,
            'episodes'         => isset($item['episodes']) ? (int) $item['episodes'] : null,
            'status'           => $item['status'] ?? null,
            'duration_min'     => isset($item['duration_min']) ? (int) $item['duration_min'] : null,
            'rating_code'      => $item['rating_code'] ?? null,
            'score'            => isset($item['score']) ? (float) $item['score'] : null,
            'poster_url'       => $item['image_url'] ?? null,
            'detail_path'      => '/karya/anime/' . $animeId,
            'source_api'       => 'ANICINE',
        ];
    }

    /**
     * Menyamakan format detail lengkap anime sesuai field resmi dokumentasi AniCine v2.1.
     */
    private function normalisasiDetailAnime(array $item): array
    {
        $detail = $this->normalisasiRingkasanAnime($item);

        $detail['studio_or_prod']          = $item['studios'] ?? null;
        $detail['studios']                 = $item['studios'] ?? null;
        $detail['genres']                  = $item['genres'] ?? null;
        $detail['format_or_genre']         = $item['genres'] ?? ($item['type_name'] ?? 'Anime');
        $detail['synopsis']                = $item['synopsis'] ?? null;
        $detail['background']              = $item['background'] ?? null;
        $detail['aired_from']              = $item['aired_from'] ?? null;
        $detail['aired_to']                = $item['aired_to'] ?? null;
        $detail['premiered_season']        = $item['premiered_season'] ?? null;
        $detail['rating_description']      = $item['rating_description'] ?? null;
        $detail['trailer_youtube_id']      = $item['trailer_youtube_id'] ?? null;
        $detail['streaming_links']         = is_array($item['streaming_links'] ?? null) ? $item['streaming_links'] : [];
        $detail['fallback_watch_searches'] = is_array($item['fallback_watch_searches'] ?? null) ? $item['fallback_watch_searches'] : [];
        $detail['characters']              = is_array($item['characters'] ?? null) ? $item['characters'] : [];
        $detail['recommendations']         = is_array($item['recommendations'] ?? null) ? $item['recommendations'] : [];

        return $detail;
    }

    /**
     * Mengeksekusi permintaan HTTP GET ke server API AniCine dengan penanganan error aman.
     */
    private function kirimGet(string $path, array $query = []): array
    {
        $url = $this->baseUrl . '/' . ltrim($path, '/');

        try {
            $klien   = Services::curlrequest([], null, null, false);
            $respons = $klien->request('GET', $url, [
                'query'       => $query,
                'timeout'     => $this->batasWaktuDetik,
                'http_errors' => false,
                'headers'     => ['Accept' => 'application/json'],
            ]);

            $statusHttp = $respons->getStatusCode();
            $isiTeks    = (string) $respons->getBody();
            $isiJson    = json_decode($isiTeks, true);

            if ($statusHttp >= 200 && $statusHttp < 300 && is_array($isiJson)) {
                return [
                    'berhasil'    => true,
                    'status_http' => $statusHttp,
                    'pesan_error' => null,
                    'isi'         => $isiJson,
                ];
            }

            $pesanApi = is_array($isiJson)
                ? (string) ($isiJson['message'] ?? 'API AniCine mengembalikan status ' . $statusHttp . '.')
                : 'Respons API AniCine tidak valid.';

            return [
                'berhasil'    => false,
                'status_http' => $statusHttp > 0 ? $statusHttp : 503,
                'pesan_error' => $pesanApi,
                'isi'         => [],
            ];
        } catch (\Throwable $kesalahan) {
            return [
                'berhasil'    => false,
                'status_http' => 503,
                'pesan_error' => 'Gagal menghubungi server API anime AniCine.',
                'isi'         => [],
            ];
        }
    }
}

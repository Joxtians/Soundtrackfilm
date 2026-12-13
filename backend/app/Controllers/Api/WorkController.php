<?php

namespace App\Controllers\Api;

use App\Libraries\LayananApiAnicine;
use App\Libraries\LayananApiNontonYuk;
use App\Models\SoundtrackModel;
use CodeIgniter\RESTful\ResourceController;

class WorkController extends ResourceController
{
    protected $format = 'json';

    /**
     * Mengambil katalog anime (AniCine) dan film bioskop (NontonYuk) langsung dari API mitra.
     * Mendukung pencarian gabungan sekaligus dan tetap mengembalikan hasil dari API yang aktif bila salah satu gagal.
     * GET /api/works
     */
    public function index()
    {
        $halaman       = max(1, (int) ($this->request->getGet('page') ?? 1));
        $batas         = min(100, max(1, (int) ($this->request->getGet('limit') ?? 18)));
        $kataKunci     = trim((string) ($this->request->getGet('q') ?? ''));
        $tipeMedia     = strtoupper(trim((string) ($this->request->getGet('media_type') ?? '')));
        $sumberPartner = strtoupper(trim((string) ($this->request->getGet('partner_source') ?? '')));
        $tahunRilis    = trim((string) ($this->request->getGet('release_year') ?? ''));

        $hanyaAnime = ($tipeMedia === 'ANIME' || $sumberPartner === 'ANITRACK');
        $hanyaFilm  = ($tipeMedia === 'FILM' || $sumberPartner === 'BIOSKOP');

        $klienAnicine   = new LayananApiAnicine();
        $klienNontonYuk = new LayananApiNontonYuk();
        $modelSoundtrack = new SoundtrackModel();

        // 1. Jika filter khusus Anime / ANITRACK
        if ($hanyaAnime && ! $hanyaFilm) {
            $hasilAnime = $klienAnicine->ambilDaftarAnime([
                'q'        => $kataKunci,
                'year'     => $tahunRilis,
                'page'     => $halaman,
                'per_page' => $batas,
            ]);

            $daftarAnime = $this->tempelJumlahSoundtrack($modelSoundtrack, 'ANITRACK', 'ANIME', $hasilAnime['data']);

            return $this->respond([
                'status'        => 200,
                'message'       => 'Daftar katalog anime dari API mitra AniCine',
                'pagination'    => $hasilAnime['pagination'],
                'status_sumber' => [
                    'anicine' => [
                        'berhasil'    => $hasilAnime['berhasil'],
                        'status_http' => $hasilAnime['status_http'],
                        'pesan_error' => $hasilAnime['pesan_error'],
                        'total'       => $hasilAnime['pagination']['total'],
                    ],
                ],
                'data'          => $daftarAnime,
            ], $hasilAnime['berhasil'] ? 200 : 503);
        }

        // 2. Jika filter khusus Film / BIOSKOP
        if ($hanyaFilm && ! $hanyaAnime) {
            $hasilFilm   = $klienNontonYuk->ambilDaftarFilm($kataKunci, 100);
            $daftarFilm  = $this->saringFilmMenurutTahun($hasilFilm['data'], $tahunRilis);
            $totalFilm   = count($daftarFilm);
            $totalHal    = max(1, (int) ceil($totalFilm / $batas));
            $potongFilm  = array_slice($daftarFilm, ($halaman - 1) * $batas, $batas);
            $daftarRapi  = $this->tempelJumlahSoundtrack($modelSoundtrack, 'BIOSKOP', 'FILM', $potongFilm);

            return $this->respond([
                'status'        => 200,
                'message'       => 'Daftar katalog film dari API mitra NontonYuk',
                'pagination'    => [
                    'page'        => $halaman,
                    'limit'       => $batas,
                    'total'       => $totalFilm,
                    'total_pages' => $totalHal,
                ],
                'status_sumber' => [
                    'nontonyuk' => [
                        'berhasil'    => $hasilFilm['berhasil'],
                        'status_http' => $hasilFilm['status_http'],
                        'pesan_error' => $hasilFilm['pesan_error'],
                        'total'       => $totalFilm,
                    ],
                ],
                'data'          => $daftarRapi,
            ], $hasilFilm['berhasil'] ? 200 : ($hasilFilm['status_http'] >= 500 ? $hasilFilm['status_http'] : 503));
        }

        // 3. Mode gabungan: cari Anime (AniCine) dan Film (NontonYuk) secara paralel independen
        $batasPerSumber = max(1, (int) ceil($batas / 2));
        $hasilAnime     = $klienAnicine->ambilDaftarAnime([
            'q'        => $kataKunci,
            'year'     => $tahunRilis,
            'page'     => $halaman,
            'per_page' => $batasPerSumber,
        ]);
        $hasilFilm      = $klienNontonYuk->ambilDaftarFilm($kataKunci, 36);

        $daftarAnime = $this->tempelJumlahSoundtrack($modelSoundtrack, 'ANITRACK', 'ANIME', $hasilAnime['data']);
        $filmTersaring = $this->saringFilmMenurutTahun($hasilFilm['data'], $tahunRilis);
        $filmHalaman   = array_slice($filmTersaring, ($halaman - 1) * $batasPerSumber, $batasPerSumber);
        $daftarFilm    = $this->tempelJumlahSoundtrack($modelSoundtrack, 'BIOSKOP', 'FILM', $filmHalaman);

        // Gabungkan selang-seling agar hasil Anime dan Film langsung terlihat seimbang
        $daftarGabungan = [];
        $maksPanjang    = max(count($daftarAnime), count($daftarFilm));
        for ($i = 0; $i < $maksPanjang; $i++) {
            if (isset($daftarAnime[$i])) {
                $daftarGabungan[] = $daftarAnime[$i];
            }
            if (isset($daftarFilm[$i])) {
                $daftarGabungan[] = $daftarFilm[$i];
            }
        }

        $totalGabungan = (int) $hasilAnime['pagination']['total'] + count($filmTersaring);
        $keduaGagal    = ! $hasilAnime['berhasil'] && ! $hasilFilm['berhasil'];

        return $this->respond([
            'status'        => $keduaGagal ? 503 : 200,
            'message'       => $keduaGagal ? 'Gagal mengambil data dari kedua API mitra.' : 'Daftar gabungan anime & film dari API mitra',
            'pagination'    => [
                'page'        => $halaman,
                'limit'       => $batas,
                'total'       => $totalGabungan,
                'total_pages' => max(1, (int) ceil($totalGabungan / $batas)),
            ],
            'status_sumber' => [
                'anicine' => [
                    'berhasil'    => $hasilAnime['berhasil'],
                    'status_http' => $hasilAnime['status_http'],
                    'pesan_error' => $hasilAnime['pesan_error'],
                    'total'       => (int) $hasilAnime['pagination']['total'],
                ],
                'nontonyuk' => [
                    'berhasil'    => $hasilFilm['berhasil'],
                    'status_http' => $hasilFilm['status_http'],
                    'pesan_error' => $hasilFilm['pesan_error'],
                    'total'       => count($filmTersaring),
                ],
            ],
            'data'          => $daftarGabungan,
        ], $keduaGagal ? 503 : 200);
    }

    /**
     * Mengambil detail lengkap anime dari API AniCine beserta daftar soundtrack terkait.
     * GET /api/works/anime/{id}
     */
    public function detailAnime($id = null)
    {
        if (! ctype_digit((string) $id)) {
            return $this->fail('ID anime harus berupa angka.', 400);
        }

        $animeId      = (int) $id;
        $klienAnicine = new LayananApiAnicine();
        $hasil        = $klienAnicine->ambilDetailAnime($animeId);

        if (! $hasil['berhasil']) {
            if ($hasil['status_http'] === 404) {
                return $this->failNotFound($hasil['pesan_error'] ?? "Anime dengan ID ($animeId) tidak ditemukan.");
            }
            return $this->respond([
                'status'  => $hasil['status_http'],
                'message' => $hasil['pesan_error'] ?? 'Gagal mengambil detail anime dari API AniCine.',
            ], $hasil['status_http']);
        }

        $anime            = $hasil['data'];
        $modelSoundtrack  = new SoundtrackModel();
        $daftarSoundtrack = $modelSoundtrack->ambilSoundtrackBerdasarkanPartner('ANITRACK', 'ANIME', (string) $animeId);

        $anime['soundtracks']  = $daftarSoundtrack;
        $anime['total_tracks'] = count($daftarSoundtrack);

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail anime dari API mitra AniCine',
            'data'    => $anime,
        ]);
    }

    /**
     * Mengambil detail film dari API NontonYuk beserta jadwal tayang, rekomendasi, studio, dan soundtrack terkait.
     * GET /api/works/film/{id}
     */
    public function detailFilm($id = null)
    {
        if (! ctype_digit((string) $id)) {
            return $this->fail('ID film harus berupa angka.', 400);
        }

        $movieId        = (int) $id;
        $klienNontonYuk = new LayananApiNontonYuk();
        $hasilFilm      = $klienNontonYuk->ambilDetailFilm($movieId);

        if (! $hasilFilm['berhasil']) {
            if ($hasilFilm['status_http'] === 404) {
                return $this->failNotFound($hasilFilm['pesan_error'] ?? "Film dengan ID ($movieId) tidak ditemukan.");
            }
            return $this->respond([
                'status'  => $hasilFilm['status_http'],
                'message' => $hasilFilm['pesan_error'] ?? 'Server API bioskop NontonYuk belum merespons.',
            ], $hasilFilm['status_http']);
        }

        $film = $hasilFilm['data'];

        // Setelah detail film berhasil, server Render sudah aktif sehingga jadwal, rekomendasi, & studio dapat dimuat
        $hasilJadwal      = $klienNontonYuk->ambilJadwalFilm($movieId);
        $hasilRekomendasi = $klienNontonYuk->ambilRekomendasiFilm(4);
        $hasilStudio      = $klienNontonYuk->ambilDaftarStudio();

        $modelSoundtrack  = new SoundtrackModel();
        $daftarSoundtrack = $modelSoundtrack->ambilSoundtrackBerdasarkanPartner('BIOSKOP', 'FILM', (string) $movieId);

        $film['showtimes']       = $hasilJadwal['berhasil'] ? $hasilJadwal['data'] : [];
        $film['recommendations'] = $hasilRekomendasi['berhasil'] ? $hasilRekomendasi['data'] : [];
        $film['studios']         = $hasilStudio['berhasil'] ? $hasilStudio['data'] : [];
        $film['soundtracks']     = $daftarSoundtrack;
        $film['total_tracks']    = count($daftarSoundtrack);

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail film dari API mitra NontonYuk',
            'data'    => $film,
        ]);
    }

    /**
     * Mengambil rekomendasi film acak langsung dari API NontonYuk (/movies/recommendations).
     * GET /api/works/bioskop/rekomendasi
     */
    public function rekomendasiFilm()
    {
        $batas          = min(12, max(1, (int) ($this->request->getGet('limit') ?? 4)));
        $ratingUsia     = $this->request->getGet('age_rating');
        $klienNontonYuk = new LayananApiNontonYuk();
        $hasil          = $klienNontonYuk->ambilRekomendasiFilm($batas, $ratingUsia);

        if (! $hasil['berhasil']) {
            return $this->respond([
                'status'  => $hasil['status_http'],
                'message' => $hasil['pesan_error'] ?? 'Gagal memuat rekomendasi film NontonYuk.',
                'data'    => [],
            ], $hasil['status_http']);
        }

        $modelSoundtrack = new SoundtrackModel();
        $daftarRapi      = $this->tempelJumlahSoundtrack($modelSoundtrack, 'BIOSKOP', 'FILM', $hasil['data']);

        return $this->respond([
            'status'  => 200,
            'message' => 'Daftar rekomendasi film bioskop',
            'data'    => $daftarRapi,
        ]);
    }

    /**
     * Mengambil daftar bioskop & studio langsung dari API NontonYuk (/studios).
     * GET /api/works/bioskop/studio
     */
    public function daftarStudio()
    {
        $klienNontonYuk = new LayananApiNontonYuk();
        $hasil          = $klienNontonYuk->ambilDaftarStudio();

        if (! $hasil['berhasil']) {
            return $this->respond([
                'status'  => $hasil['status_http'],
                'message' => $hasil['pesan_error'] ?? 'Gagal memuat daftar studio bioskop NontonYuk.',
                'data'    => [],
            ], $hasil['status_http']);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Daftar studio & bioskop mitra NontonYuk',
            'data'    => $hasil['data'],
        ]);
    }

    /**
     * Endpoint kompatibilitas GET /api/works/{id} (meneruskan work_id lama atau mencoba anime AniCine).
     */
    public function show($id = null)
    {
        if (! ctype_digit((string) $id)) {
            return $this->fail('ID karya harus berupa angka.', 400);
        }

        $workId          = (int) $id;
        $modelSoundtrack = new SoundtrackModel();
        $infoLama        = $modelSoundtrack->ambilInfoKaryaDariWorkId($workId);

        if ($infoLama !== null && ! empty($infoLama['partner_media_id'])) {
            if (strtoupper((string) $infoLama['partner_source']) === 'ANITRACK') {
                return $this->detailAnime($infoLama['partner_media_id']);
            }
            if (strtoupper((string) $infoLama['partner_source']) === 'BIOSKOP') {
                return $this->detailFilm($infoLama['partner_media_id']);
            }
        }

        // Jika karya non-mitra masih punya soundtrack terhubung work_id, tampilkan metadata minimal + soundtrack-nya
        if ($infoLama !== null) {
            $infoLama['label_media']  = strtoupper((string) $infoLama['media_type']) === 'FILM' ? 'Film' : 'Anime';
            $infoLama['soundtracks']  = $modelSoundtrack->ambilSoundtrackBerdasarkanKarya($workId);
            $infoLama['total_tracks'] = count($infoLama['soundtracks']);

            return $this->respond([
                'status'  => 200,
                'message' => 'Detail karya beserta soundtrack',
                'data'    => $infoLama,
            ]);
        }

        // Fallback terakhir: anggap ID sebagai anime_id AniCine
        return $this->detailAnime($workId);
    }

    /**
     * Menempelkan jumlah soundtrack lokal (total_tracks) ke setiap item dari API mitra.
     */
    private function tempelJumlahSoundtrack(SoundtrackModel $model, string $sumber, string $mediaType, array $daftarKarya): array
    {
        if (empty($daftarKarya)) {
            return [];
        }

        $daftarId   = array_column($daftarKarya, 'partner_media_id');
        $petaJumlah = $model->hitungJumlahSoundtrackPerPartner($sumber, $mediaType, $daftarId);

        foreach ($daftarKarya as &$item) {
            $idPartner             = (string) ($item['partner_media_id'] ?? '');
            $item['total_tracks']  = $petaJumlah[$idPartner] ?? 0;
        }
        unset($item);

        return $daftarKarya;
    }

    /**
     * Menyaring daftar film berdasarkan tahun rilis bila parameter release_year diberikan.
     */
    private function saringFilmMenurutTahun(array $daftarFilm, string $tahunRilis): array
    {
        if ($tahunRilis === '' || ! ctype_digit($tahunRilis)) {
            return $daftarFilm;
        }

        $tahunTarget = (int) $tahunRilis;
        $hasil       = [];

        foreach ($daftarFilm as $film) {
            if ((int) ($film['release_year'] ?? 0) === $tahunTarget) {
                $hasil[] = $film;
            }
        }

        return $hasil;
    }
}

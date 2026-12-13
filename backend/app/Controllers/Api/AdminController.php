<?php

namespace App\Controllers\Api;

use App\Libraries\LayananTokenAuth;
use App\Models\AudioPlayLogModel;
use App\Models\SoundtrackModel;
use App\Models\UserModel;
use App\Models\UserSessionModel;
use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\RESTful\ResourceController;
use Config\Database;

class AdminController extends ResourceController
{
    protected $format = 'json';

    /**
     * Mengambil ringkasan statistik sistem, distribusi kategori, top soundtrack, dan aktivitas terbaru.
     * GET /api/admin/ringkasan
     */
    public function ringkasan()
    {
        $koneksi = Database::connect();

        $ringkasanKatalog = $koneksi->query(
            "SELECT
                COUNT(*)::int AS total_soundtrack,
                SUM(CASE WHEN media_type = 'ANIME' THEN 1 ELSE 0 END)::int AS total_anime,
                SUM(CASE WHEN media_type = 'FILM' THEN 1 ELSE 0 END)::int AS total_film,
                SUM(CASE WHEN youtube_video_id IS NOT NULL AND youtube_video_id <> '' THEN 1 ELSE 0 END)::int AS total_youtube,
                SUM(CASE WHEN (youtube_video_id IS NULL OR youtube_video_id = '') AND audio_url IS NOT NULL AND audio_url <> '' THEN 1 ELSE 0 END)::int AS total_pratinjau,
                SUM(CASE WHEN (youtube_video_id IS NULL OR youtube_video_id = '') AND (audio_url IS NULL OR audio_url = '') THEN 1 ELSE 0 END)::int AS total_metadata_saja,
                COUNT(DISTINCT CASE WHEN partner_source = 'ANITRACK' THEN partner_media_id END)::int AS karya_anime_terhubung,
                COUNT(DISTINCT CASE WHEN partner_source = 'BIOSKOP' THEN partner_media_id END)::int AS karya_film_terhubung
             FROM public.soundtracks"
        )->getRowArray();

        $totalArtis       = (int) $koneksi->table('artists')->countAllResults();
        $totalPengguna    = (int) $koneksi->table('users')->countAllResults();
        $penggunaAktif    = (int) $koneksi->table('users')->where('is_active', true)->countAllResults();
        $totalPemutaran   = (int) $koneksi->table('audio_play_logs')->countAllResults();

        $distribusiKategori = $koneksi->query(
            'SELECT usage_type, COUNT(*)::int AS total FROM public.soundtracks GROUP BY usage_type ORDER BY total DESC'
        )->getResultArray();

        foreach ($distribusiKategori as &$kat) {
            $kat['total'] = (int) $kat['total'];
        }
        unset($kat);

        $modelLogPutar    = new AudioPlayLogModel();
        $topSoundtrack    = $modelLogPutar->ambilTopSoundtrackDiputar(8);
        $aktivitasTerbaru = $modelLogPutar->ambilLogPutarAdmin([], 1, 10)['data'];

        return $this->respond([
            'status'  => 200,
            'message' => 'Ringkasan dashboard administrator BelakangLayar.',
            'data'    => [
                'statistik' => [
                    'total_soundtrack'      => (int) ($ringkasanKatalog['total_soundtrack'] ?? 0),
                    'total_anime'           => (int) ($ringkasanKatalog['total_anime'] ?? 0),
                    'total_film'            => (int) ($ringkasanKatalog['total_film'] ?? 0),
                    'total_youtube'         => (int) ($ringkasanKatalog['total_youtube'] ?? 0),
                    'total_pratinjau'       => (int) ($ringkasanKatalog['total_pratinjau'] ?? 0),
                    'total_metadata_saja'   => (int) ($ringkasanKatalog['total_metadata_saja'] ?? 0),
                    'karya_anime_terhubung' => (int) ($ringkasanKatalog['karya_anime_terhubung'] ?? 0),
                    'karya_film_terhubung'  => (int) ($ringkasanKatalog['karya_film_terhubung'] ?? 0),
                    'total_artis'           => $totalArtis,
                    'total_pengguna'        => $totalPengguna,
                    'pengguna_aktif'        => $penggunaAktif,
                    'total_pemutaran'       => $totalPemutaran,
                ],
                'distribusi_kategori' => $distribusiKategori,
                'top_soundtrack'      => $topSoundtrack,
                'aktivitas_terbaru'   => $aktivitasTerbaru,
            ],
        ]);
    }

    /**
     * Mengambil daftar soundtrack untuk pengelolaan admin (termasuk kolom youtube_video_id dan status audio).
     * GET /api/admin/soundtracks
     */
    public function daftarSoundtrack()
    {
        $halaman   = max(1, (int) ($this->request->getGet('page') ?? 1));
        $batas     = min(100, max(1, (int) ($this->request->getGet('limit') ?? 20)));
        $offset    = ($halaman - 1) * $batas;
        $kataKunci = trim((string) ($this->request->getGet('q') ?? ''));
        $tipeMedia = strtoupper(trim((string) ($this->request->getGet('media_type') ?? '')));
        $partner   = strtoupper(trim((string) ($this->request->getGet('partner_source') ?? '')));
        $provider  = strtoupper(trim((string) ($this->request->getGet('playback_provider') ?? '')));

        $koneksi      = Database::connect();
        $pembuatQuery = $koneksi->table('soundtracks s')
            ->join('track_credits tc', 'tc.track_id = s.track_id', 'left')
            ->join('artists a', 'a.artist_id = tc.artist_id', 'left');

        if ($kataKunci !== '') {
            $pembuatQuery->groupStart()
                ->like('s.track_title', $kataKunci, 'both', null, true)
                ->orLike('s.media_title', $kataKunci, 'both', null, true)
                ->orLike('s.album_name', $kataKunci, 'both', null, true)
                ->orLike('a.name', $kataKunci, 'both', null, true)
                ->groupEnd();
        }
        if (in_array($tipeMedia, ['ANIME', 'FILM'], true)) {
            $pembuatQuery->where('s.media_type', $tipeMedia);
        }
        if (in_array($partner, ['ANITRACK', 'BIOSKOP'], true)) {
            $pembuatQuery->where('s.partner_source', $partner);
        }
        if ($provider === 'YOUTUBE') {
            $pembuatQuery->where("s.youtube_video_id IS NOT NULL AND s.youtube_video_id <> ''", null, false);
        } elseif ($provider === 'ITUNES_PREVIEW') {
            $pembuatQuery->where("(s.youtube_video_id IS NULL OR s.youtube_video_id = '') AND s.audio_url IS NOT NULL AND s.audio_url <> ''", null, false);
        } elseif ($provider === 'NONE') {
            $pembuatQuery->where("(s.youtube_video_id IS NULL OR s.youtube_video_id = '') AND (s.audio_url IS NULL OR s.audio_url = '')", null, false);
        }

        // Hitung total baris unik
        $pembuatHitung = clone $pembuatQuery;
        $barisTotal    = $pembuatHitung->select('COUNT(DISTINCT s.track_id) AS total')->get()->getRowArray();
        $totalData     = (int) ($barisTotal['total'] ?? 0);

        $daftar = $pembuatQuery
            ->select(
                's.track_id, s.slug, s.track_title, s.media_type, s.partner_source, s.partner_media_id, '
                . 's.media_title, s.release_year, s.usage_type, s.sequence_number, s.duration_ms, '
                . 's.cover_image_url, s.poster_url, s.youtube_video_id, s.audio_url, s.playback_provider, '
                . "s.is_full_version, s.is_audio_gated, COALESCE(string_agg(DISTINCT a.name, ', '), '') AS artis_nama"
            )
            ->groupBy('s.track_id')
            ->orderBy('s.track_id', 'DESC')
            ->limit($batas, $offset)
            ->get()
            ->getResultArray();

        foreach ($daftar as &$item) {
            $item['track_id']        = (int) $item['track_id'];
            $item['release_year']    = $item['release_year'] !== null ? (int) $item['release_year'] : null;
            $item['duration_ms']     = $item['duration_ms'] !== null ? (int) $item['duration_ms'] : null;
            $item['is_full_version'] = $this->konversiBool($item['is_full_version'] ?? false);
            $item['is_audio_gated']  = $this->konversiBool($item['is_audio_gated'] ?? true);
        }
        unset($item);

        return $this->respond([
            'status'     => 200,
            'message'    => 'Daftar soundtrack administrator.',
            'pagination' => [
                'page'        => $halaman,
                'limit'       => $batas,
                'total'       => $totalData,
                'total_pages' => max(1, (int) ceil($totalData / $batas)),
            ],
            'data'       => $daftar,
        ]);
    }

    /**
     * Mengambil detail lengkap satu soundtrack beserta artis pertamanya untuk form edit admin.
     * GET /api/admin/soundtracks/{id}
     */
    public function detailSoundtrack($id = null)
    {
        if (! ctype_digit((string) $id)) {
            return $this->fail('ID soundtrack harus berupa angka.', 400);
        }

        $koneksi = Database::connect();
        $baris   = $koneksi->table('soundtracks')->where('track_id', (int) $id)->get()->getRowArray();

        if (! $baris) {
            return $this->failNotFound('Soundtrack tidak ditemukan.');
        }

        $kreditPertama = $koneksi->table('track_credits tc')
            ->select('a.name, tc.credit_role')
            ->join('artists a', 'a.artist_id = tc.artist_id', 'inner')
            ->where('tc.track_id', (int) $id)
            ->orderBy('tc.credit_id', 'ASC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $baris['track_id']        = (int) $baris['track_id'];
        $baris['release_year']    = $baris['release_year'] !== null ? (int) $baris['release_year'] : null;
        $baris['sequence_number'] = $baris['sequence_number'] !== null ? (int) $baris['sequence_number'] : null;
        $baris['duration_ms']     = $baris['duration_ms'] !== null ? (int) $baris['duration_ms'] : null;
        $baris['is_audio_gated']  = $this->konversiBool($baris['is_audio_gated'] ?? true);
        $baris['is_full_version'] = $this->konversiBool($baris['is_full_version'] ?? false);
        $baris['artist_name']     = $kreditPertama['name'] ?? '';
        $baris['credit_role']     = $kreditPertama['credit_role'] ?? 'PERFORMER';

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail soundtrack untuk administrator.',
            'data'    => $baris,
        ]);
    }

    /**
     * Menambahkan soundtrack baru ke katalog mitra beserta kredit artis utamanya.
     * POST /api/admin/soundtracks
     */
    public function tambahSoundtrack()
    {
        $input = $this->ambilInputPermintaan();
        if ($input === null) {
            return $this->fail('Body permintaan harus berupa JSON yang valid.', 400);
        }

        $kesalahan = $this->validasiInputSoundtrack($input);
        if (! empty($kesalahan)) {
            return $this->failValidationErrors($kesalahan);
        }

        $dataLagu = $this->susunPayloadSoundtrack($input, true);

        $modelSoundtrack = new SoundtrackModel();
        $modelSoundtrack->insert($dataLagu);
        $trackIdBaru = (int) $modelSoundtrack->getInsertID();

        $namaArtis  = trim((string) ($input['artist_name'] ?? ''));
        $peranArtis = strtoupper(trim((string) ($input['credit_role'] ?? 'PERFORMER')));
        if ($namaArtis !== '') {
            $this->tautkanArtisUtama($trackIdBaru, $namaArtis, $peranArtis, $dataLagu['media_type']);
        }

        return $this->respondCreated([
            'status'  => 201,
            'message' => 'Soundtrack baru berhasil ditambahkan.',
            'data'    => ['track_id' => $trackIdBaru, 'slug' => $dataLagu['slug']],
        ]);
    }

    /**
     * Memperbarui data soundtrack serta sumber audio YouTube/fallback dari panel admin.
     * PUT /api/admin/soundtracks/{id}
     */
    public function perbaruiSoundtrack($id = null)
    {
        if (! ctype_digit((string) $id)) {
            return $this->fail('ID soundtrack harus berupa angka.', 400);
        }

        $trackId         = (int) $id;
        $modelSoundtrack = new SoundtrackModel();
        $dataLama        = $modelSoundtrack->find($trackId);

        if (! $dataLama) {
            return $this->failNotFound('Soundtrack tidak ditemukan.');
        }

        $input = $this->ambilInputPermintaan();
        if ($input === null) {
            return $this->fail('Body permintaan harus berupa JSON yang valid.', 400);
        }

        $kesalahan = $this->validasiInputSoundtrack($input);
        if (! empty($kesalahan)) {
            return $this->failValidationErrors($kesalahan);
        }

        $dataUpdate               = $this->susunPayloadSoundtrack($input, false);
        $dataUpdate['updated_at'] = gmdate('Y-m-d H:i:sP');

        $koneksi = Database::connect();
        $koneksi->table('soundtracks')->where('track_id', $trackId)->update($dataUpdate);

        $namaArtis  = trim((string) ($input['artist_name'] ?? ''));
        $peranArtis = strtoupper(trim((string) ($input['credit_role'] ?? 'PERFORMER')));
        if ($namaArtis !== '') {
            $koneksi->table('track_credits')->where('track_id', $trackId)->delete();
            $this->tautkanArtisUtama($trackId, $namaArtis, $peranArtis, $dataUpdate['media_type']);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Data soundtrack berhasil diperbarui.',
            'data'    => ['track_id' => $trackId],
        ]);
    }

    /**
     * Menghapus soundtrack beserta relasi kredit dan adegannya.
     * DELETE /api/admin/soundtracks/{id}
     */
    public function hapusSoundtrack($id = null)
    {
        if (! ctype_digit((string) $id)) {
            return $this->fail('ID soundtrack harus berupa angka.', 400);
        }

        $trackId = (int) $id;
        $koneksi = Database::connect();
        $ada     = $koneksi->table('soundtracks')->where('track_id', $trackId)->countAllResults();

        if ($ada === 0) {
            return $this->failNotFound('Soundtrack tidak ditemukan.');
        }

        $koneksi->transStart();
        $koneksi->table('track_credits')->where('track_id', $trackId)->delete();
        $koneksi->table('track_scene_appearances')->where('track_id', $trackId)->delete();
        $koneksi->table('soundtracks')->where('track_id', $trackId)->delete();
        $koneksi->transComplete();

        return $this->respond([
            'status'  => 200,
            'message' => 'Soundtrack berhasil dihapus dari katalog.',
        ]);
    }

    /**
     * Mengambil daftar seluruh akun pengguna beserta statistik pemutaran.
     * GET /api/admin/pengguna
     */
    public function daftarPengguna()
    {
        $halaman = max(1, (int) ($this->request->getGet('page') ?? 1));
        $batas   = min(100, max(1, (int) ($this->request->getGet('limit') ?? 20)));

        $filter = [
            'q'      => $this->request->getGet('q'),
            'role'   => $this->request->getGet('role'),
            'status' => $this->request->getGet('status'),
        ];

        $modelPengguna = new UserModel();
        $hasil         = $modelPengguna->ambilDaftarPenggunaAdmin($filter, $halaman, $batas);

        return $this->respond([
            'status'     => 200,
            'message'    => 'Daftar akun pengguna BelakangLayar.',
            'pagination' => $hasil['pagination'],
            'data'       => $hasil['data'],
        ]);
    }

    /**
     * Mengaktifkan atau menonaktifkan akun USER (akun ADMIN tunggal dilindungi agar tidak bisa dinonaktifkan).
     * PATCH /api/admin/pengguna/{id}
     */
    public function ubahStatusPengguna($id = null)
    {
        if (! ctype_digit((string) $id)) {
            return $this->fail('ID pengguna harus berupa angka.', 400);
        }

        $targetId       = (int) $id;
        $penggunaAktif  = LayananTokenAuth::ambilPenggunaAktif();
        $modelPengguna  = new UserModel();
        $targetPengguna = $modelPengguna->ambilBerdasarkanId($targetId);

        if ($targetPengguna === null) {
            return $this->failNotFound('Pengguna tidak ditemukan.');
        }

        if ($targetId === (int) ($penggunaAktif['user_id'] ?? 0) || strtoupper((string) $targetPengguna['role']) === 'ADMIN') {
            return $this->fail('Akun administrator tunggal tidak dapat dinonaktifkan.', 400);
        }

        $input = $this->ambilInputPermintaan();
        if ($input === null || ! array_key_exists('is_active', $input)) {
            return $this->fail('Parameter is_active wajib dikirimkan.', 400);
        }

        $statusBaru = filter_var($input['is_active'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if ($statusBaru === null) {
            return $this->fail('Nilai is_active harus berupa boolean (true/false).', 400);
        }

        $modelPengguna->ubahStatusAktif($targetId, $statusBaru);

        // Jika akun dinonaktifkan, cabut seluruh sesi aktif pengguna tersebut
        if (! $statusBaru) {
            $modelSesi = new UserSessionModel();
            $modelSesi->cabutSemuaSesiPengguna($targetId);
        }

        return $this->respond([
            'status'  => 200,
            'message' => $statusBaru ? 'Akun pengguna berhasil diaktifkan kembali.' : 'Akun pengguna berhasil dinonaktifkan.',
            'data'    => $modelPengguna->siapkanProfilPublik($modelPengguna->ambilBerdasarkanId($targetId) ?? $targetPengguna),
        ]);
    }

    /**
     * Mengambil log pemutaran audio seluruh pengguna.
     * GET /api/admin/log-putar
     */
    public function daftarLogPutar()
    {
        $halaman = max(1, (int) ($this->request->getGet('page') ?? 1));
        $batas   = min(100, max(1, (int) ($this->request->getGet('limit') ?? 25)));

        $filter = [
            'q'          => $this->request->getGet('q'),
            'media_type' => $this->request->getGet('media_type'),
        ];

        $modelLogPutar = new AudioPlayLogModel();
        $hasil         = $modelLogPutar->ambilLogPutarAdmin($filter, $halaman, $batas);

        return $this->respond([
            'status'     => 200,
            'message'    => 'Audit log pemutaran audio pengguna.',
            'pagination' => $hasil['pagination'],
            'data'       => $hasil['data'],
        ]);
    }

    private function validasiInputSoundtrack(array $input): array
    {
        $kesalahan = [];

        if (trim((string) ($input['track_title'] ?? '')) === '') {
            $kesalahan['track_title'] = 'Judul soundtrack wajib diisi.';
        }
        if (trim((string) ($input['media_title'] ?? '')) === '') {
            $kesalahan['media_title'] = 'Judul film atau anime wajib diisi.';
        }

        $tipeMedia = strtoupper(trim((string) ($input['media_type'] ?? '')));
        if (! in_array($tipeMedia, ['ANIME', 'FILM'], true)) {
            $kesalahan['media_type'] = 'Tipe media harus ANIME atau FILM.';
        }

        $sumberPartner = strtoupper(trim((string) ($input['partner_source'] ?? '')));
        if (! in_array($sumberPartner, ['ANITRACK', 'BIOSKOP'], true)) {
            $kesalahan['partner_source'] = 'Sumber mitra harus ANITRACK atau BIOSKOP.';
        }

        if (trim((string) ($input['partner_media_id'] ?? '')) === '') {
            $kesalahan['partner_media_id'] = 'ID media mitra (MAL ID atau TMDB/Movie ID) wajib diisi.';
        }

        $ytId = trim((string) ($input['youtube_video_id'] ?? ''));
        if ($ytId !== '' && strlen($ytId) !== 11) {
            $kesalahan['youtube_video_id'] = 'ID video YouTube harus terdiri dari 11 karakter (contoh: igtwOdqboT0).';
        }

        return $kesalahan;
    }

    private function susunPayloadSoundtrack(array $input, bool $buatSlugBaru): array
    {
        $judulLagu     = trim((string) $input['track_title']);
        $judulMedia    = trim((string) $input['media_title']);
        $tipeMedia     = strtoupper(trim((string) $input['media_type']));
        $sumberPartner = strtoupper(trim((string) $input['partner_source']));
        $idPartner     = trim((string) $input['partner_media_id']);
        $ytId          = trim((string) ($input['youtube_video_id'] ?? ''));
        $urlAudio      = trim((string) ($input['audio_url'] ?? ''));

        $usageValid = ['OPENING', 'ENDING', 'BGM', 'INSERT_SONG', 'THEME_SONG', 'SCORE_COMPOSER', 'OST_ALBUM', 'OST_TRACK'];
        $usageType  = strtoupper(trim((string) ($input['usage_type'] ?? 'OST_TRACK')));
        if (! in_array($usageType, $usageValid, true)) {
            $usageType = 'OST_TRACK';
        }

        // Tentukan playback_provider dan is_full_version otomatis berdasarkan sumber audio
        if ($ytId !== '') {
            $provider      = 'YOUTUBE';
            $isFullVersion = true;
        } elseif ($urlAudio !== '') {
            $adalahItunes  = str_contains($urlAudio, 'itunes.apple.com') || str_contains($urlAudio, 'AudioPreview');
            $provider      = $adalahItunes ? 'ITUNES_PREVIEW' : 'SELF_HOSTED';
            $isFullVersion = ! $adalahItunes;
        } else {
            $provider      = 'NONE';
            $isFullVersion = false;
        }

        $tahunRilis = trim((string) ($input['release_year'] ?? ''));
        $urutan     = trim((string) ($input['sequence_number'] ?? ''));
        $durasiMs   = trim((string) ($input['duration_ms'] ?? ''));

        $payload = [
            'media_type'        => $tipeMedia,
            'partner_source'    => $sumberPartner,
            'partner_media_id'  => $idPartner,
            'media_title'       => $judulMedia,
            'release_year'      => ctype_digit($tahunRilis) ? (int) $tahunRilis : null,
            'country'           => trim((string) ($input['country'] ?? '')) ?: ($tipeMedia === 'ANIME' ? 'Japan' : 'Indonesia'),
            'poster_url'        => trim((string) ($input['poster_url'] ?? '')) ?: null,
            'track_title'       => $judulLagu,
            'usage_type'        => $usageType,
            'sequence_number'   => ctype_digit($urutan) ? (int) $urutan : null,
            'album_name'        => trim((string) ($input['album_name'] ?? '')) ?: null,
            'duration_ms'       => ctype_digit($durasiMs) ? (int) $durasiMs : null,
            'audio_url'         => $urlAudio !== '' ? $urlAudio : null,
            'audio_mime_type'   => $urlAudio !== '' ? 'audio/mp4' : null,
            'preview_url'       => $urlAudio !== '' ? $urlAudio : null,
            'cover_image_url'   => trim((string) ($input['cover_image_url'] ?? '')) ?: null,
            'description'       => trim((string) ($input['description'] ?? '')) ?: null,
            'episode_context'   => trim((string) ($input['episode_context'] ?? '')) ?: null,
            'scene_timestamp'   => trim((string) ($input['scene_timestamp'] ?? '')) ?: null,
            'scene_context'     => trim((string) ($input['scene_context'] ?? '')) ?: null,
            'is_audio_gated'    => isset($input['is_audio_gated']) ? filter_var($input['is_audio_gated'], FILTER_VALIDATE_BOOLEAN) : true,
            'youtube_video_id'  => $ytId !== '' ? $ytId : null,
            'playback_provider' => $provider,
            'is_full_version'   => $isFullVersion,
            'source_name'       => 'ADMIN_BELAKANGLAYAR',
            'source_url'        => $ytId !== '' ? "https://www.youtube.com/watch?v=$ytId" : null,
        ];

        if ($buatSlugBaru) {
            $slugDasar = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($judulLagu)), '-');
            $slugDasar = ($slugDasar !== '' ? substr($slugDasar, 0, 100) : 'soundtrack')
                . '-' . strtolower($sumberPartner) . '-' . preg_replace('/[^a-zA-Z0-9_-]/', '', $idPartner);

            $koneksi   = Database::connect();
            $slugFinal = $slugDasar;
            $urut      = 2;
            while ($koneksi->table('soundtracks')->where('slug', $slugFinal)->countAllResults() > 0) {
                $slugFinal = $slugDasar . '-' . $urut;
                $urut++;
            }

            $payload['slug']       = $slugFinal;
            $payload['created_at'] = gmdate('Y-m-d H:i:sP');
            $payload['updated_at'] = gmdate('Y-m-d H:i:sP');
        }

        return $payload;
    }

    private function tautkanArtisUtama(int $trackId, string $namaArtis, string $peranArtis, string $tipeMedia): void
    {
        $peranValid = ['VOCALIST', 'COMPOSER', 'ARRANGER', 'LYRICIST', 'MUSIC_DIRECTOR', 'PERFORMER'];
        if (! in_array($peranArtis, $peranValid, true)) {
            $peranArtis = 'PERFORMER';
        }

        $koneksi = Database::connect();
        $baris   = $koneksi->table('artists')
            ->where('LOWER(name)', strtolower($namaArtis))
            ->get()
            ->getRowArray();

        if ($baris) {
            $artistId = (int) $baris['artist_id'];
        } else {
            $waktu = gmdate('Y-m-d H:i:sP');
            $koneksi->table('artists')->insert([
                'name'              => $namaArtis,
                'country'           => $tipeMedia === 'ANIME' ? 'Japan' : 'Indonesia',
                'short_description' => "$namaArtis adalah musisi atau komponis yang karyanya tercatat pada katalog BelakangLayar.",
                'created_at'        => $waktu,
                'updated_at'        => $waktu,
            ]);
            $artistId = (int) $koneksi->insertID();
        }

        $koneksi->table('track_credits')->insert([
            'track_id'    => $trackId,
            'artist_id'   => $artistId,
            'credit_role' => $peranArtis,
        ]);
    }

    private function konversiBool(mixed $nilai): bool
    {
        if (is_bool($nilai)) {
            return $nilai;
        }

        return in_array(strtolower(trim((string) $nilai)), ['t', 'true', '1', 'yes', 'on'], true);
    }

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

        return ! empty($dataPost) ? $dataPost : null;
    }
}

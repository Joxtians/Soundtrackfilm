<?php

namespace App\Controllers\Api;

use App\Libraries\LayananTokenAuth;
use App\Models\AudioPlayLogModel;
use App\Models\SoundtrackModel;
use App\Models\TrackSceneAppearanceModel;
use CodeIgniter\RESTful\ResourceController;

class SoundtrackController extends ResourceController
{
    protected $format = 'json';

    /**
     * Mengambil katalog soundtrack publik dari v_soundtracks_detail (tanpa audio_url).
     * GET /api/soundtracks
     */
    public function index()
    {
        $halaman = max(1, (int) ($this->request->getGet('page') ?? 1));
        $batas   = min(100, max(1, (int) ($this->request->getGet('limit') ?? 20)));

        $filter = [
            'q'                => $this->request->getGet('q'),
            'media_type'       => $this->request->getGet('media_type'),
            'usage_type'       => $this->request->getGet('usage_type'),
            'partner_source'   => $this->request->getGet('partner_source'),
            'partner_media_id' => $this->request->getGet('partner_media_id'),
            'has_audio'        => $this->request->getGet('has_audio'),
        ];

        $modelSoundtrack = new SoundtrackModel();
        $hasil           = $modelSoundtrack->ambilDaftarSoundtrack($filter, $halaman, $batas);

        return $this->respond([
            'status'     => 200,
            'message'    => 'Daftar katalog soundtrack',
            'pagination' => $hasil['pagination'],
            'data'       => $hasil['data'],
        ]);
    }

    /**
     * Mengambil detail lengkap satu soundtrack (metadata karya, profil artis, dan adegan) untuk guest.
     * GET /api/soundtracks/{slugOrId}
     */
    public function show($slugAtauId = null)
    {
        $kataKunciId = trim((string) $slugAtauId);
        if ($kataKunciId === '') {
            return $this->fail('Parameter slug atau track_id wajib diisi.', 400);
        }

        $modelSoundtrack = new SoundtrackModel();
        $detailLagu      = $modelSoundtrack->ambilDetailPublik($kataKunciId);

        if ($detailLagu === null) {
            return $this->failNotFound("Soundtrack dengan identitas ($kataKunciId) tidak ditemukan.");
        }

        // Susun ringkasan metadata karya langsung dari v_soundtracks_detail + jumlah trek tanpa media_works
        $modelAdegan  = new TrackSceneAppearanceModel();
        $daftarAdegan = $modelAdegan->ambilAdeganBerdasarkanTrack((int) $detailLagu['track_id']);
        $totalTrekKarya = ! empty($detailLagu['partner_source']) && ! empty($detailLagu['partner_media_id'])
            ? count($modelSoundtrack->ambilSoundtrackBerdasarkanPartner(
                (string) $detailLagu['partner_source'],
                (string) $detailLagu['media_type'],
                (string) $detailLagu['partner_media_id']
            ))
            : 1;

        $detailLagu['media_work'] = [
            'work_id'          => $detailLagu['work_id'],
            'media_type'       => $detailLagu['media_type'],
            'partner_source'   => $detailLagu['partner_source'],
            'partner_media_id' => $detailLagu['partner_media_id'],
            'title'            => $detailLagu['media_title'],
            'original_title'   => $detailLagu['media_title'],
            'release_year'     => $detailLagu['release_year'],
            'country'          => $detailLagu['country'],
            'poster_url'       => $detailLagu['poster_url'],
            'studio_or_prod'   => null,
            'format_or_genre'  => $detailLagu['media_type'] === 'FILM' ? 'Film' : 'Anime',
            'total_tracks'     => $totalTrekKarya,
        ];
        $detailLagu['scene_appearances'] = $daftarAdegan;

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail lengkap soundtrack',
            'data'    => $detailLagu,
        ]);
    }

    /**
     * Endpoint terproteksi untuk mengambil URL/stream audio dan mencatat log pemutaran.
     * GET /api/soundtracks/{slugOrId}/audio
     */
    public function audio($slugAtauId = null)
    {
        $penggunaAktif = LayananTokenAuth::ambilPenggunaAktif();
        if ($penggunaAktif === null) {
            return $this->failUnauthorized('Wajib login untuk memutar audio soundtrack.');
        }

        $kataKunciId = trim((string) $slugAtauId);
        if ($kataKunciId === '') {
            return $this->fail('Parameter slug atau track_id wajib diisi.', 400);
        }

        $modelSoundtrack = new SoundtrackModel();
        $dataAudio       = $modelSoundtrack->ambilDataAudioTerproteksi($kataKunciId);

        if ($dataAudio === null) {
            return $this->failNotFound("Soundtrack dengan identitas ($kataKunciId) tidak ditemukan.");
        }

        $idYoutube = trim((string) ($dataAudio['youtube_video_id'] ?? ''));
        $urlAudio  = trim((string) ($dataAudio['audio_url'] ?? ''));

        if ($idYoutube === '' && $urlAudio === '') {
            return $this->failNotFound('Audio untuk soundtrack ini belum tersedia.');
        }

        // Catat aktivitas pemutaran ke tabel audio_play_logs
        $modelLogPutar = new AudioPlayLogModel();
        $catatanPutar  = $modelLogPutar->catatPemutaran(
            (int) $penggunaAktif['user_id'],
            (int) $dataAudio['track_id']
        );

        // Prioritaskan pemutar resmi YouTube (durasi penuh legal) jika ID YouTube terverifikasi tersedia
        if ($idYoutube !== '') {
            return $this->respond([
                'status'  => 200,
                'message' => 'Akses pemutar soundtrack durasi penuh diberikan.',
                'data'    => [
                    'track_id'          => (int) $dataAudio['track_id'],
                    'slug'              => $dataAudio['slug'],
                    'track_title'       => $dataAudio['track_title'],
                    'duration_ms'       => $dataAudio['duration_ms'],
                    'playback_provider' => 'YOUTUBE',
                    'youtube_video_id'  => $idYoutube,
                    'is_full_version'   => true,
                    'audio_url'         => $urlAudio !== '' ? $urlAudio : null,
                    'audio_mime_type'   => $dataAudio['audio_mime_type'] ?? 'audio/mp4',
                    'is_preview_audio'  => false,
                    'audio_source_type' => 'YOUTUBE_FULL',
                    'play_id'           => $catatanPutar['play_id'],
                    'played_at'         => $catatanPutar['played_at'],
                ],
            ]);
        }

        // Fallback ke audio_url langsung bila ID YouTube belum tersedia
        $adalahPratinjauItunes = str_contains($urlAudio, 'audio-ssl.itunes.apple.com')
            || str_contains($urlAudio, 'AudioPreview');

        return $this->respond([
            'status'  => 200,
            'message' => 'Akses audio soundtrack diberikan.',
            'data'    => [
                'track_id'          => (int) $dataAudio['track_id'],
                'slug'              => $dataAudio['slug'],
                'track_title'       => $dataAudio['track_title'],
                'duration_ms'       => $dataAudio['duration_ms'],
                'playback_provider' => $adalahPratinjauItunes ? 'ITUNES_PREVIEW' : 'SELF_HOSTED',
                'youtube_video_id'  => null,
                'is_full_version'   => ! $adalahPratinjauItunes,
                'audio_url'         => $urlAudio,
                'audio_mime_type'   => $dataAudio['audio_mime_type'] ?? 'audio/mp4',
                'is_preview_audio'  => $adalahPratinjauItunes,
                'audio_source_type' => $adalahPratinjauItunes ? 'ITUNES_PREVIEW_30S' : 'FULL_AUDIO',
                'play_id'           => $catatanPutar['play_id'],
                'played_at'         => $catatanPutar['played_at'],
            ],
        ]);
    }
}

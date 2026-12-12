<?php

namespace App\Controllers\Api;

use App\Libraries\LayananTokenAuth;
use App\Models\AudioPlayLogModel;
use App\Models\MediaWorkModel;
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

        // Muat metadata lengkap karya dan daftar kemunculan adegan
        $modelKarya  = new MediaWorkModel();
        $modelAdegan = new TrackSceneAppearanceModel();

        $detailKarya    = $modelKarya->ambilDetailKarya((int) $detailLagu['work_id']);
        $daftarAdegan   = $modelAdegan->ambilAdeganBerdasarkanTrack((int) $detailLagu['track_id']);

        $detailLagu['media_work']        = $detailKarya;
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

        $urlAudio = trim((string) ($dataAudio['audio_url'] ?? ''));
        if ($urlAudio === '') {
            return $this->failNotFound('Audio untuk soundtrack ini belum tersedia.');
        }

        // Tandai apakah sumber audio berasal dari pratinjau Apple iTunes (durasi fisik 30 detik)
        $adalahPratinjauItunes = str_contains($urlAudio, 'audio-ssl.itunes.apple.com')
            || str_contains($urlAudio, 'AudioPreview');

        // Catat aktivitas pemutaran ke tabel audio_play_logs
        $modelLogPutar = new AudioPlayLogModel();
        $catatanPutar  = $modelLogPutar->catatPemutaran(
            (int) $penggunaAktif['user_id'],
            (int) $dataAudio['track_id']
        );

        return $this->respond([
            'status'  => 200,
            'message' => 'Akses audio soundtrack diberikan.',
            'data'    => [
                'track_id'          => (int) $dataAudio['track_id'],
                'slug'              => $dataAudio['slug'],
                'track_title'       => $dataAudio['track_title'],
                'duration_ms'       => $dataAudio['duration_ms'],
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

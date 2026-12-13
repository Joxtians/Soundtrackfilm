<?php

namespace App\Commands;

use App\Libraries\LayananApiAnicine;
use App\Libraries\LayananApiNontonYuk;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;

class SinkronMitraYoutube extends BaseCommand
{
    protected $group       = 'Soundtrack';
    protected $name        = 'soundtrack:sync-mitra';
    protected $description = 'Menyelaraskan daftar ID mitra aktif (AniCine & NontonYuk), membersihkan soundtrack non-mitra, dan mencari youtube_video_id via YOUTUBE_API_KEY (.env).';

    public function run(array $params)
    {
        $koneksi = Database::connect();
        $koneksi->initialize();

        CLI::write('=== SINKRONISASI KATALOG MITRA & YOUTUBE ===', 'yellow');

        // 1. Ambil seluruh ID anime aktif dari AniCine
        $klienAnicine  = new LayananApiAnicine();
        $idAnimeAktif  = [];
        $halaman       = 1;

        while (true) {
            $hasil = $klienAnicine->ambilDaftarAnime(['page' => $halaman, 'per_page' => 100]);
            if (! $hasil['berhasil'] || empty($hasil['data'])) {
                break;
            }
            foreach ($hasil['data'] as $item) {
                if (! empty($item['partner_media_id'])) {
                    $idAnimeAktif[] = (string) $item['partner_media_id'];
                }
            }
            $totalHal = (int) ($hasil['pagination']['total_pages'] ?? 1);
            if ($halaman >= $totalHal || $halaman >= 50) {
                break;
            }
            $halaman++;
        }

        // 2. Ambil seluruh ID film aktif dari NontonYuk
        $klienNontonYuk = new LayananApiNontonYuk();
        $hasilFilm      = $klienNontonYuk->ambilDaftarFilm(null, 300);
        $idFilmAktif    = [];
        if ($hasilFilm['berhasil']) {
            foreach ($hasilFilm['data'] as $film) {
                if (! empty($film['partner_media_id'])) {
                    $idFilmAktif[] = (string) $film['partner_media_id'];
                }
            }
        }

        CLI::write('Anime AniCine aktif: ' . count($idAnimeAktif) . ' | Film NontonYuk aktif: ' . count($idFilmAktif), 'cyan');

        if (count($idAnimeAktif) < 50 || count($idFilmAktif) < 10) {
            CLI::error('Data mitra tidak lengkap atau API mitra sedang gagal. Pembersihan dibatalkan demi keamanan data.');
            return;
        }

        // 3. Hapus soundtrack di luar daftar mitra aktif (users, user_sessions, audio_play_logs tetap utuh)
        $setAnime   = array_flip($idAnimeAktif);
        $setFilm    = array_flip($idFilmAktif);
        $semuaBaris = $koneksi->table('soundtracks')->select('track_id, partner_source, partner_media_id')->get()->getResultArray();
        $idDihapus  = [];

        foreach ($semuaBaris as $baris) {
            $sumber = strtoupper(trim((string) ($baris['partner_source'] ?? '')));
            $idM    = trim((string) ($baris['partner_media_id'] ?? ''));

            $sahAnime = ($sumber === 'ANITRACK' && $idM !== '' && isset($setAnime[$idM]));
            $sahFilm  = ($sumber === 'BIOSKOP' && $idM !== '' && isset($setFilm[$idM]));
            if (! $sahAnime && ! $sahFilm) {
                $idDihapus[] = (int) $baris['track_id'];
            }
        }

        if (! empty($idDihapus)) {
            $koneksi->transStart();
            foreach (array_chunk($idDihapus, 400) as $potongan) {
                $koneksi->table('track_credits')->whereIn('track_id', $potongan)->delete();
                $koneksi->table('track_scene_appearances')->whereIn('track_id', $potongan)->delete();
                $koneksi->table('soundtracks')->whereIn('track_id', $potongan)->delete();
            }
            $koneksi->query('DELETE FROM public.artists a WHERE NOT EXISTS (SELECT 1 FROM public.track_credits tc WHERE tc.artist_id = a.artist_id)');
            $koneksi->transComplete();
            CLI::write('[OK] Dihapus ' . count($idDihapus) . ' soundtrack non-mitra beserta artis yatim.', 'green');
        } else {
            CLI::write('[OK] Seluruh soundtrack sudah 100% sesuai dengan API mitra.', 'green');
        }

        // 4. Jika YOUTUBE_API_KEY tersedia di .env, lengkapi track yang belum memiliki youtube_video_id
        $apiKeyYoutube = trim((string) env('YOUTUBE_API_KEY', ''));
        if ($apiKeyYoutube === '') {
            CLI::write('YOUTUBE_API_KEY belum diisi di .env; lewati pencarian otomatis YouTube Data API v3.', 'yellow');
            return;
        }

        $batasCari = min(50, max(1, (int) ($params[0] ?? 20)));
        $kandidat  = $koneksi->query(
            "SELECT s.track_id, s.track_title, s.media_title,
                    COALESCE(string_agg(DISTINCT a.name, ' '), '') AS artis
             FROM public.soundtracks s
             LEFT JOIN public.track_credits tc ON tc.track_id = s.track_id
             LEFT JOIN public.artists a ON a.artist_id = tc.artist_id
             WHERE s.youtube_video_id IS NULL OR s.youtube_video_id = ''
             GROUP BY s.track_id
             ORDER BY s.track_id ASC
             LIMIT ?",
            [$batasCari]
        )->getResultArray();

        $jumlahCocok = 0;
        foreach ($kandidat as $lagu) {
            $kueri = trim($lagu['artis'] . ' ' . $lagu['track_title'] . ' ' . $lagu['media_title'] . ' official audio');
            $url   = 'https://www.googleapis.com/youtube/v3/search?' . http_build_query([
                'part'              => 'snippet',
                'type'              => 'video',
                'videoEmbeddable'   => 'true',
                'maxResults'        => 3,
                'q'                 => $kueri,
                'key'               => $apiKeyYoutube,
            ]);

            $konteks = stream_context_create(['http' => ['timeout' => 10]]);
            $isiJson = @file_get_contents($url, false, $konteks);
            $dataYt  = $isiJson !== false ? json_decode($isiJson, true) : null;
            $itemYt  = $dataYt['items'][0]['id']['videoId'] ?? null;

            if (is_string($itemYt) && strlen($itemYt) === 11) {
                $koneksi->table('soundtracks')->where('track_id', (int) $lagu['track_id'])->update([
                    'youtube_video_id'  => $itemYt,
                    'playback_provider' => 'YOUTUBE',
                    'is_full_version'   => true,
                ]);
                $jumlahCocok++;
            }
        }

        CLI::write("[OK] Berhasil mengisi $jumlahCocok youtube_video_id baru melalui YouTube Data API v3.", 'green');
    }
}

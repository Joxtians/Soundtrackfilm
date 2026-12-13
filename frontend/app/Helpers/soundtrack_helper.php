<?php

if (! function_exists('formatDurasiMs')) {
    /**
     * Mengubah durasi milidetik menjadi format menit:detik (contoh: 01:34).
     */
    function formatDurasiMs(?int $durasiMs): string
    {
        if ($durasiMs === null || $durasiMs <= 0) {
            return '--:--';
        }

        $totalDetik = (int) floor($durasiMs / 1000);
        $menit      = (int) floor($totalDetik / 60);
        $detik      = $totalDetik % 60;

        return sprintf('%02d:%02d', $menit, $detik);
    }
}

if (! function_exists('labelKategoriLagu')) {
    /**
     * Mengembalikan label Bahasa Indonesia yang ringkas untuk usage_type soundtrack.
     */
    function labelKategoriLagu(?string $usageType): string
    {
        $petaLabel = [
            'OPENING'        => 'Lagu Pembuka (OP)',
            'ENDING'         => 'Lagu Penutup (ED)',
            'BGM'            => 'Musik Latar (BGM)',
            'INSERT_SONG'    => 'Lagu Sisipan',
            'THEME_SONG'     => 'Lagu Tema Utama',
            'SCORE_COMPOSER' => 'Komposer Skor',
            'OST_ALBUM'      => 'Album OST',
            'OST_TRACK'      => 'Trek OST',
        ];

        $kunci = strtoupper(trim((string) $usageType));

        return $petaLabel[$kunci] ?? ($kunci !== '' ? $kunci : 'Soundtrack');
    }
}

if (! function_exists('labelPeranArtis')) {
    /**
     * Mengembalikan terjemahan peran kredit artis pada lagu.
     */
    function labelPeranArtis(?string $peran): string
    {
        $petaPeran = [
            'VOCALIST'       => 'Vokalis',
            'COMPOSER'       => 'Komposer',
            'ARRANGER'       => 'Aransemen',
            'LYRICIST'       => 'Penulis Lirik',
            'MUSIC_DIRECTOR' => 'Pengarah Musik',
            'PERFORMER'      => 'Penampil',
        ];

        $kunci = strtoupper(trim((string) $peran));

        return $petaPeran[$kunci] ?? ($kunci !== '' ? $kunci : 'Artis');
    }
}

if (! function_exists('formatDetikAdegan')) {
    /**
     * Mengubah jumlah detik menjadi format mm:ss atau hh:mm:ss untuk timestamp adegan.
     */
    function formatDetikAdegan(?int $detik): string
    {
        if ($detik === null || $detik < 0) {
            return '';
        }

        $jam       = (int) floor($detik / 3600);
        $menit     = (int) floor(($detik % 3600) / 60);
        $sisaDetik = $detik % 60;

        if ($jam > 0) {
            return sprintf('%02d:%02d:%02d', $jam, $menit, $sisaDetik);
        }

        return sprintf('%02d:%02d', $menit, $sisaDetik);
    }
}

if (! function_exists('ambilInisialNama')) {
    /**
     * Menghasilkan maksimal 2 huruf inisial nama untuk avatar fallback.
     */
    function ambilInisialNama(?string $nama): string
    {
        $namaBersih = trim((string) $nama);
        if ($namaBersih === '') {
            return 'AR';
        }

        $kata = preg_split('/\s+/', $namaBersih) ?: [];
        $inisial = '';

        foreach (array_slice($kata, 0, 2) as $bagian) {
            $inisial .= mb_strtoupper(mb_substr($bagian, 0, 1));
        }

        return $inisial !== '' ? $inisial : 'AR';
    }
}

if (! function_exists('tautanDetailKarya')) {
    /**
     * Menghasilkan URL detail karya ke rute API mitra (/karya/anime/{id} atau /karya/film/{id}).
     */
    function tautanDetailKarya(array $karya): string
    {
        if (! empty($karya['detail_path'])) {
            return base_url(ltrim((string) $karya['detail_path'], '/'));
        }

        $sumber = strtoupper(trim((string) ($karya['partner_source'] ?? '')));
        $media  = strtoupper(trim((string) ($karya['media_type'] ?? '')));
        $idMitra = trim((string) ($karya['partner_media_id'] ?? ''));

        if ($idMitra !== '' && ctype_digit($idMitra)) {
            if ($sumber === 'ANITRACK' || $media === 'ANIME') {
                return base_url('karya/anime/' . $idMitra);
            }
            if ($sumber === 'BIOSKOP' || $media === 'FILM') {
                return base_url('karya/film/' . $idMitra);
            }
        }

        $workId = (int) ($karya['work_id'] ?? ($karya['id'] ?? 0));

        return base_url('karya/' . $workId);
    }
}

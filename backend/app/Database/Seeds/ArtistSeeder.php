<?php

namespace App\Database\Seeds;

class ArtistSeeder extends BaseSoundtrackSeeder
{
    public function run()
    {
        $daftarKolom = [
            'artist_id',
            'name',
            'country',
            'photo_url',
            'short_description',
            'created_at',
            'updated_at',
        ];

        $this->imporDariGzipJson(
            'artists.json.gz',
            'artists',
            $daftarKolom,
            'artist_id',
            [],
            200,
            ['short_description', 'updated_at']
        );
        $this->sinkronkanSequence('artists', 'artist_id', 'artists_artist_id_seq');
    }
}

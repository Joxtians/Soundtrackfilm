<?php

namespace App\Database\Seeds;

class TrackCreditSeeder extends BaseSoundtrackSeeder
{
    public function run()
    {
        $daftarKolom = [
            'credit_id',
            'track_id',
            'artist_id',
            'credit_role',
        ];

        $this->imporDariGzipJson('track_credits.json.gz', 'track_credits', $daftarKolom, 'credit_id');
        $this->sinkronkanSequence('track_credits', 'credit_id', 'track_credits_credit_id_seq');
    }
}

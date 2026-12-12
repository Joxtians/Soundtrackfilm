<?php

namespace App\Database\Seeds;

class MediaWorkSeeder extends BaseSoundtrackSeeder
{
    public function run()
    {
        $daftarKolom = [
            'work_id',
            'media_type',
            'partner_source',
            'partner_media_id',
            'title',
            'original_title',
            'release_year',
            'release_date',
            'country',
            'format_or_genre',
            'studio_or_prod',
            'external_id_anilist',
            'external_id_mal',
            'external_id_tmdb',
            'external_id_wikidata',
            'external_id_imdb',
            'poster_url',
            'source_url',
            'created_at',
            'updated_at',
        ];

        $this->imporDariGzipJson('media_works.json.gz', 'media_works', $daftarKolom, 'work_id');
        $this->sinkronkanSequence('media_works', 'work_id', 'media_works_work_id_seq');
    }
}

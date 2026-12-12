<?php

namespace App\Database\Seeds;

class TrackSceneAppearanceSeeder extends BaseSoundtrackSeeder
{
    public function run()
    {
        $daftarKolom = [
            'appearance_id',
            'track_id',
            'episode_number',
            'timestamp_start_sec',
            'timestamp_end_sec',
            'scene_description',
            'created_at',
        ];

        $this->imporDariGzipJson('track_scene_appearances.json.gz', 'track_scene_appearances', $daftarKolom, 'appearance_id');
        $this->sinkronkanSequence('track_scene_appearances', 'appearance_id', 'track_scene_appearances_appearance_id_seq');
    }
}

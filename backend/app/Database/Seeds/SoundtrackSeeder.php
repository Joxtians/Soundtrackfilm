<?php

namespace App\Database\Seeds;

class SoundtrackSeeder extends BaseSoundtrackSeeder
{
    public function run()
    {
        $daftarKolom = [
            'track_id',
            'work_id',
            'slug',
            'track_title',
            'usage_type',
            'sequence_number',
            'album_name',
            'duration_ms',
            'release_date',
            'audio_url',
            'audio_mime_type',
            'preview_url',
            'cover_image_url',
            'description',
            'episode_context',
            'scene_timestamp',
            'scene_context',
            'is_audio_gated',
            'source_name',
            'source_url',
            'created_at',
            'updated_at',
        ];

        $this->imporDariGzipJson('soundtracks.json.gz', 'soundtracks', $daftarKolom, 'track_id', ['is_audio_gated']);
        $this->sinkronkanSequence('soundtracks', 'track_id', 'soundtracks_track_id_seq');
    }
}

<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BuatTabelKatalogUtama extends Migration
{
    public function up()
    {
        // Pastikan ekstensi pgcrypto aktif untuk fungsi gen_random_uuid()
        $this->db->query('CREATE EXTENSION IF NOT EXISTS pgcrypto WITH SCHEMA public');

        // 1. Tabel media_works (katalog film & anime beserta referensi partner)
        $this->db->query("
            CREATE TABLE IF NOT EXISTS public.media_works (
                work_id SERIAL PRIMARY KEY,
                media_type VARCHAR(20) NOT NULL CHECK (media_type IN ('ANIME', 'FILM')),
                partner_source VARCHAR(50),
                partner_media_id VARCHAR(100),
                title VARCHAR(500) NOT NULL,
                original_title VARCHAR(500),
                release_year INTEGER,
                release_date VARCHAR(30),
                country VARCHAR(50) NOT NULL,
                format_or_genre VARCHAR(255),
                studio_or_prod VARCHAR(255),
                external_id_anilist INTEGER,
                external_id_mal INTEGER,
                external_id_tmdb BIGINT,
                external_id_wikidata VARCHAR(50),
                external_id_imdb VARCHAR(50),
                poster_url TEXT,
                source_url TEXT,
                created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->db->query('CREATE INDEX IF NOT EXISTS idx_media_works_partner_lookup ON public.media_works USING btree (media_type, partner_media_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_media_works_title ON public.media_works USING btree (title)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_media_works_type_year ON public.media_works USING btree (media_type, release_year)');
        $this->db->query('CREATE UNIQUE INDEX IF NOT EXISTS uq_media_works_partner ON public.media_works USING btree (partner_source, media_type, partner_media_id) WHERE (partner_source IS NOT NULL AND partner_media_id IS NOT NULL)');

        // 2. Tabel artists (profil musisi, vokalis, dan komposer)
        $this->db->query('
            CREATE TABLE IF NOT EXISTS public.artists (
                artist_id SERIAL PRIMARY KEY,
                name VARCHAR(300) NOT NULL UNIQUE,
                country VARCHAR(100),
                photo_url TEXT,
                short_description VARCHAR(500),
                created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
        ');

        $this->db->query('CREATE INDEX IF NOT EXISTS idx_artists_name ON public.artists USING btree (name)');

        // 3. Tabel soundtracks (trek lagu, BGM, dan URL audio terproteksi)
        $this->db->query("
            CREATE TABLE IF NOT EXISTS public.soundtracks (
                track_id SERIAL PRIMARY KEY,
                work_id INTEGER NOT NULL REFERENCES public.media_works(work_id) ON DELETE CASCADE,
                slug VARCHAR(255) NOT NULL UNIQUE,
                track_title VARCHAR(500) NOT NULL,
                usage_type VARCHAR(30) NOT NULL CHECK (usage_type IN ('OPENING', 'ENDING', 'BGM', 'INSERT_SONG', 'THEME_SONG', 'SCORE_COMPOSER', 'OST_ALBUM', 'OST_TRACK')),
                sequence_number INTEGER,
                album_name VARCHAR(500),
                duration_ms INTEGER,
                release_date VARCHAR(30),
                audio_url TEXT,
                audio_mime_type VARCHAR(50),
                preview_url TEXT,
                cover_image_url TEXT,
                description TEXT,
                episode_context VARCHAR(100),
                scene_timestamp VARCHAR(50),
                scene_context TEXT,
                is_audio_gated BOOLEAN NOT NULL DEFAULT true,
                source_name VARCHAR(100) NOT NULL,
                source_url TEXT,
                created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->db->query('CREATE INDEX IF NOT EXISTS idx_soundtracks_usage_type ON public.soundtracks USING btree (usage_type)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_soundtracks_work_id ON public.soundtracks USING btree (work_id)');

        // 4. Tabel track_credits (relasi M:N antara soundtracks dan artists)
        $this->db->query("
            CREATE TABLE IF NOT EXISTS public.track_credits (
                credit_id SERIAL PRIMARY KEY,
                track_id INTEGER NOT NULL REFERENCES public.soundtracks(track_id) ON DELETE CASCADE,
                artist_id INTEGER NOT NULL REFERENCES public.artists(artist_id) ON DELETE CASCADE,
                credit_role VARCHAR(40) NOT NULL CHECK (credit_role IN ('VOCALIST', 'COMPOSER', 'ARRANGER', 'LYRICIST', 'MUSIC_DIRECTOR', 'PERFORMER')),
                UNIQUE (track_id, artist_id, credit_role)
            )
        ");

        $this->db->query('CREATE INDEX IF NOT EXISTS idx_track_credits_artist ON public.track_credits USING btree (artist_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_track_credits_track ON public.track_credits USING btree (track_id)');

        // 5. Tabel track_scene_appearances (konteks episode & adegan kemunculan soundtrack)
        $this->db->query('
            CREATE TABLE IF NOT EXISTS public.track_scene_appearances (
                appearance_id SERIAL PRIMARY KEY,
                track_id INTEGER NOT NULL REFERENCES public.soundtracks(track_id) ON DELETE CASCADE,
                episode_number INTEGER CHECK (episode_number IS NULL OR episode_number > 0),
                timestamp_start_sec INTEGER CHECK (timestamp_start_sec IS NULL OR timestamp_start_sec >= 0),
                timestamp_end_sec INTEGER,
                scene_description TEXT NOT NULL,
                created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
                CHECK (timestamp_end_sec IS NULL OR (timestamp_start_sec IS NOT NULL AND timestamp_end_sec >= timestamp_start_sec))
            )
        ');

        $this->db->query('CREATE INDEX IF NOT EXISTS idx_scene_appearances_track ON public.track_scene_appearances USING btree (track_id, episode_number, timestamp_start_sec)');

        // 6. Tabel scrape_logs (riwayat pengambilan data scraping)
        $this->db->query('
            CREATE TABLE IF NOT EXISTS public.scrape_logs (
                log_id SERIAL PRIMARY KEY,
                source_name VARCHAR(100) NOT NULL,
                target_category VARCHAR(50) NOT NULL,
                records_fetched INTEGER DEFAULT 0,
                status VARCHAR(30) NOT NULL,
                notes TEXT,
                scraped_at TIMESTAMPTZ DEFAULT CURRENT_TIMESTAMP
            )
        ');
    }

    public function down()
    {
        $this->db->query('DROP TABLE IF EXISTS public.scrape_logs CASCADE');
        $this->db->query('DROP TABLE IF EXISTS public.track_scene_appearances CASCADE');
        $this->db->query('DROP TABLE IF EXISTS public.track_credits CASCADE');
        $this->db->query('DROP TABLE IF EXISTS public.soundtracks CASCADE');
        $this->db->query('DROP TABLE IF EXISTS public.artists CASCADE');
        $this->db->query('DROP TABLE IF EXISTS public.media_works CASCADE');
    }
}

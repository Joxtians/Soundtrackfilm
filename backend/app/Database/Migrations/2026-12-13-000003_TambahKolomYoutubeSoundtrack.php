<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TambahKolomYoutubeSoundtrack extends Migration
{
    public function up()
    {
        // 1. Tambahkan kolom pemutar durasi penuh (YouTube IFrame API) pada tabel soundtracks
        $this->db->query("
            ALTER TABLE public.soundtracks
                ADD COLUMN IF NOT EXISTS youtube_video_id VARCHAR(20),
                ADD COLUMN IF NOT EXISTS playback_provider VARCHAR(30) NOT NULL DEFAULT 'ITUNES_PREVIEW',
                ADD COLUMN IF NOT EXISTS is_full_version BOOLEAN NOT NULL DEFAULT false
        ");

        $this->db->query('CREATE INDEX IF NOT EXISTS idx_soundtracks_youtube_id ON public.soundtracks USING btree (youtube_video_id) WHERE youtube_video_id IS NOT NULL');

        // 2. Perbarui view publik v_soundtracks_detail tanpa membocorkan youtube_video_id, audio_url, atau preview_url
        $this->db->query('DROP VIEW IF EXISTS public.v_soundtracks_detail');
        $this->db->query("
            CREATE OR REPLACE VIEW public.v_soundtracks_detail AS
            SELECT
                s.work_id,
                s.media_type,
                s.partner_source,
                s.partner_media_id,
                s.media_title,
                s.release_year,
                s.country,
                s.poster_url,
                s.track_id,
                s.slug,
                s.track_title,
                s.usage_type,
                s.sequence_number,
                s.album_name,
                s.duration_ms,
                s.cover_image_url,
                s.description,
                s.episode_context,
                s.scene_timestamp,
                s.scene_context,
                s.is_audio_gated,
                s.playback_provider,
                s.is_full_version,
                ((s.youtube_video_id IS NOT NULL AND s.youtube_video_id <> '') OR (s.audio_url IS NOT NULL AND s.audio_url <> ''::text)) AS has_full_audio,
                s.source_name,
                COALESCE(
                    string_agg(DISTINCT ((((a.name)::text || ' ('::text) || (tc.credit_role)::text) || ')'::text), ', '::text),
                    ''::text
                ) AS artists_credits,
                COALESCE(
                    jsonb_agg(
                        DISTINCT jsonb_build_object(
                            'artist_id', a.artist_id,
                            'name', a.name,
                            'role', tc.credit_role,
                            'photo_url', a.photo_url,
                            'short_description', a.short_description
                        )
                    ) FILTER (WHERE (a.artist_id IS NOT NULL)),
                    '[]'::jsonb
                ) AS artists_json
            FROM public.soundtracks s
            LEFT JOIN public.track_credits tc ON (tc.track_id = s.track_id)
            LEFT JOIN public.artists a ON (a.artist_id = tc.artist_id)
            GROUP BY
                s.work_id,
                s.media_type,
                s.partner_source,
                s.partner_media_id,
                s.media_title,
                s.release_year,
                s.country,
                s.poster_url,
                s.track_id,
                s.slug,
                s.track_title,
                s.usage_type,
                s.sequence_number,
                s.album_name,
                s.duration_ms,
                s.cover_image_url,
                s.description,
                s.episode_context,
                s.scene_timestamp,
                s.scene_context,
                s.is_audio_gated,
                s.playback_provider,
                s.is_full_version,
                s.youtube_video_id,
                s.audio_url,
                s.source_name
        ");
    }

    public function down()
    {
        $this->db->query('DROP VIEW IF EXISTS public.v_soundtracks_detail');
        $this->db->query("
            CREATE OR REPLACE VIEW public.v_soundtracks_detail AS
            SELECT
                s.work_id,
                s.media_type,
                s.partner_source,
                s.partner_media_id,
                s.media_title,
                s.release_year,
                s.country,
                s.poster_url,
                s.track_id,
                s.slug,
                s.track_title,
                s.usage_type,
                s.sequence_number,
                s.album_name,
                s.duration_ms,
                s.cover_image_url,
                s.description,
                s.episode_context,
                s.scene_timestamp,
                s.scene_context,
                s.is_audio_gated,
                ((s.audio_url IS NOT NULL) AND (s.audio_url <> ''::text)) AS has_full_audio,
                s.source_name,
                COALESCE(
                    string_agg(DISTINCT ((((a.name)::text || ' ('::text) || (tc.credit_role)::text) || ')'::text), ', '::text),
                    ''::text
                ) AS artists_credits,
                COALESCE(
                    jsonb_agg(
                        DISTINCT jsonb_build_object(
                            'artist_id', a.artist_id,
                            'name', a.name,
                            'role', tc.credit_role,
                            'photo_url', a.photo_url,
                            'short_description', a.short_description
                        )
                    ) FILTER (WHERE (a.artist_id IS NOT NULL)),
                    '[]'::jsonb
                ) AS artists_json
            FROM public.soundtracks s
            LEFT JOIN public.track_credits tc ON (tc.track_id = s.track_id)
            LEFT JOIN public.artists a ON (a.artist_id = tc.artist_id)
            GROUP BY
                s.work_id,
                s.media_type,
                s.partner_source,
                s.partner_media_id,
                s.media_title,
                s.release_year,
                s.country,
                s.poster_url,
                s.track_id,
                s.slug,
                s.track_title,
                s.usage_type,
                s.sequence_number,
                s.album_name,
                s.duration_ms,
                s.cover_image_url,
                s.description,
                s.episode_context,
                s.scene_timestamp,
                s.scene_context,
                s.is_audio_gated,
                s.audio_url,
                s.source_name
        ");

        $this->db->query('DROP INDEX IF EXISTS public.idx_soundtracks_youtube_id');
        $this->db->query('ALTER TABLE public.soundtracks DROP COLUMN IF EXISTS youtube_video_id, DROP COLUMN IF EXISTS playback_provider, DROP COLUMN IF EXISTS is_full_version');
    }
}

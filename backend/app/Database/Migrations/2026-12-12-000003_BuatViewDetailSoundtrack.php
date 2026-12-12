<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BuatViewDetailSoundtrack extends Migration
{
    public function up()
    {
        // View publik aman yang menggabungkan soundtracks, media_works, track_credits, dan artists tanpa kolom audio_url/preview_url
        $this->db->query("
            CREATE OR REPLACE VIEW public.v_soundtracks_detail AS
            SELECT
                mw.work_id,
                mw.media_type,
                mw.partner_source,
                mw.partner_media_id,
                mw.title AS media_title,
                mw.release_year,
                mw.country,
                mw.poster_url,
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
            JOIN public.media_works mw ON (mw.work_id = s.work_id)
            LEFT JOIN public.track_credits tc ON (tc.track_id = s.track_id)
            LEFT JOIN public.artists a ON (a.artist_id = tc.artist_id)
            GROUP BY
                mw.work_id,
                mw.media_type,
                mw.partner_source,
                mw.partner_media_id,
                mw.title,
                mw.release_year,
                mw.country,
                mw.poster_url,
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
    }

    public function down()
    {
        $this->db->query('DROP VIEW IF EXISTS public.v_soundtracks_detail');
    }
}

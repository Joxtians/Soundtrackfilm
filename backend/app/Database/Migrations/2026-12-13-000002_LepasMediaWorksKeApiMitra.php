<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class LepasMediaWorksKeApiMitra extends Migration
{
    public function up()
    {
        // 1. Tambahkan kolom metadata karya & mitra langsung ke tabel soundtracks agar berdiri sendiri
        $this->db->query("
            ALTER TABLE public.soundtracks
                ADD COLUMN IF NOT EXISTS media_type VARCHAR(20) NOT NULL DEFAULT 'ANIME',
                ADD COLUMN IF NOT EXISTS partner_source VARCHAR(50),
                ADD COLUMN IF NOT EXISTS partner_media_id VARCHAR(100),
                ADD COLUMN IF NOT EXISTS media_title VARCHAR(500) NOT NULL DEFAULT '',
                ADD COLUMN IF NOT EXISTS release_year INTEGER,
                ADD COLUMN IF NOT EXISTS country VARCHAR(50),
                ADD COLUMN IF NOT EXISTS poster_url TEXT
        ");

        // 2. Salin data relasi karya dari media_works (jika tabel lama ada) lalu lepas foreign key
        $this->db->query("
            DO \$\$
            DECLARE
                nama_kunci text;
            BEGIN
                IF to_regclass('public.media_works') IS NOT NULL THEN
                    UPDATE public.soundtracks AS s
                    SET
                        media_type       = COALESCE(mw.media_type, 'ANIME'),
                        partner_source   = mw.partner_source,
                        partner_media_id = mw.partner_media_id,
                        media_title      = COALESCE(mw.title, ''),
                        release_year     = mw.release_year,
                        country          = mw.country,
                        poster_url       = mw.poster_url
                    FROM public.media_works AS mw
                    WHERE mw.work_id = s.work_id;

                    FOR nama_kunci IN
                        SELECT conname
                        FROM pg_constraint
                        WHERE conrelid = 'public.soundtracks'::regclass
                          AND contype = 'f'
                          AND confrelid = 'public.media_works'::regclass
                    LOOP
                        EXECUTE format('ALTER TABLE public.soundtracks DROP CONSTRAINT IF EXISTS %I', nama_kunci);
                    END LOOP;
                END IF;
            END
            \$\$;
        ");

        $this->db->query('ALTER TABLE public.soundtracks ALTER COLUMN work_id DROP NOT NULL');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_soundtracks_partner_lookup ON public.soundtracks USING btree (partner_source, media_type, partner_media_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_soundtracks_media_type ON public.soundtracks USING btree (media_type)');

        // 3. Buat ulang view publik v_soundtracks_detail tanpa JOIN ke media_works dan tanpa audio_url/preview_url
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

        // 4. Hapus tabel katalog anime/film lokal (data user & soundtrack tetap utuh)
        $this->db->query('DROP TABLE IF EXISTS public.media_works CASCADE');
        $this->db->query('DROP TABLE IF EXISTS public.scrape_logs CASCADE');
    }

    public function down()
    {
        // Tidak mengembalikan tabel media_works atau scrape_logs agar data soundtrack dan pengguna tetap aman
    }
}

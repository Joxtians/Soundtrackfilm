<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BuatTabelAutentikasiDanLogAudio extends Migration
{
    public function up()
    {
        // 1. Tabel users (akun pengguna untuk akses Gated Audio Player)
        $this->db->query("
            CREATE TABLE IF NOT EXISTS public.users (
                user_id BIGSERIAL PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                email VARCHAR(255) NOT NULL UNIQUE,
                password_hash TEXT NOT NULL,
                full_name VARCHAR(120),
                role VARCHAR(20) NOT NULL DEFAULT 'USER' CHECK (role IN ('USER', 'EDITOR', 'ADMIN')),
                is_active BOOLEAN NOT NULL DEFAULT true,
                last_login_at TIMESTAMPTZ,
                created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
        ");

        // 2. Tabel user_sessions (sesi refresh token dan pencabutan sesi)
        $this->db->query('
            CREATE TABLE IF NOT EXISTS public.user_sessions (
                session_id UUID NOT NULL DEFAULT gen_random_uuid() PRIMARY KEY,
                user_id BIGINT NOT NULL REFERENCES public.users(user_id) ON DELETE CASCADE,
                refresh_token_hash TEXT NOT NULL UNIQUE,
                user_agent TEXT,
                ip_address INET,
                expires_at TIMESTAMPTZ NOT NULL,
                revoked_at TIMESTAMPTZ,
                created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
        ');

        $this->db->query('CREATE INDEX IF NOT EXISTS idx_user_sessions_user ON public.user_sessions USING btree (user_id, expires_at)');

        // 3. Tabel audio_play_logs (catatan aktivitas pemutaran audio terproteksi)
        $this->db->query('
            CREATE TABLE IF NOT EXISTS public.audio_play_logs (
                play_id BIGSERIAL PRIMARY KEY,
                user_id BIGINT NOT NULL REFERENCES public.users(user_id) ON DELETE CASCADE,
                track_id INTEGER NOT NULL REFERENCES public.soundtracks(track_id) ON DELETE CASCADE,
                played_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
        ');

        $this->db->query('CREATE INDEX IF NOT EXISTS idx_audio_play_logs_track ON public.audio_play_logs USING btree (track_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_audio_play_logs_user_time ON public.audio_play_logs USING btree (user_id, played_at DESC)');
    }

    public function down()
    {
        $this->db->query('DROP TABLE IF EXISTS public.audio_play_logs CASCADE');
        $this->db->query('DROP TABLE IF EXISTS public.user_sessions CASCADE');
        $this->db->query('DROP TABLE IF EXISTS public.users CASCADE');
    }
}

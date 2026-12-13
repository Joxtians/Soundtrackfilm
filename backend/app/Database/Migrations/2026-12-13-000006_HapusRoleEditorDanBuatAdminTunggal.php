<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Menghapus role EDITOR sehingga hanya tersisa USER dan ADMIN,
 * mengunci agar hanya ada tepat satu akun ADMIN, serta membuat akun admin awal.
 */
class HapusRoleEditorDanBuatAdminTunggal extends Migration
{
    public function up()
    {
        // 1. Pastikan tidak ada akun tersisa yang memakai role EDITOR
        $this->db->query("UPDATE public.users SET role = 'USER', updated_at = CURRENT_TIMESTAMP WHERE role = 'EDITOR'");

        // 2. Hapus constraint CHECK lama pada kolom role dan terapkan CHECK (role IN ('USER', 'ADMIN'))
        $this->db->query("
            DO \$\$
            DECLARE
                nama_batasan text;
            BEGIN
                FOR nama_batasan IN
                    SELECT c.conname
                    FROM pg_constraint c
                    WHERE c.conrelid = 'public.users'::regclass
                      AND c.contype = 'c'
                      AND pg_get_constraintdef(c.oid) ILIKE '%role%'
                LOOP
                    EXECUTE format('ALTER TABLE public.users DROP CONSTRAINT IF EXISTS %I', nama_batasan);
                END LOOP;
            END
            \$\$;
        ");

        $this->db->query("ALTER TABLE public.users ADD CONSTRAINT users_role_check CHECK (role IN ('USER', 'ADMIN'))");

        // 3. Kunci agar maksimal hanya ada 1 akun ADMIN tunggal di tabel users
        $this->db->query("CREATE UNIQUE INDEX IF NOT EXISTS uq_users_admin_tunggal ON public.users (role) WHERE role = 'ADMIN'");

        // 4. Buat akun ADMIN tunggal awal apabila belum ada di database
        $jumlahAdmin = (int) $this->db->table('users')->where('role', 'ADMIN')->countAllResults();
        if ($jumlahAdmin === 0) {
            $sandiBawaan = trim((string) env('ADMIN_DEFAULT_PASSWORD', 'AdminBelakangLayar2026!'));
            if ($sandiBawaan === '') {
                $sandiBawaan = 'AdminBelakangLayar2026!';
            }

            $waktuSekarang = gmdate('Y-m-d H:i:sP');
            $this->db->table('users')->insert([
                'username'      => 'admin',
                'email'         => 'admin@belakanglayar.vulnera.web.id',
                'password_hash' => password_hash($sandiBawaan, PASSWORD_BCRYPT),
                'full_name'     => 'Administrator BelakangLayar',
                'role'          => 'ADMIN',
                'is_active'     => true,
                'created_at'    => $waktuSekarang,
                'updated_at'    => $waktuSekarang,
            ]);
        }
    }

    public function down()
    {
        // Tidak menghapus akun admin atau mengubah constraint ke kondisi sebelumnya demi keamanan
    }
}

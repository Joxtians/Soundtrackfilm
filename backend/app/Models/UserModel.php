<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'user_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'username',
        'email',
        'password_hash',
        'full_name',
        'role',
        'is_active',
        'last_login_at',
    ];
    protected $useTimestamps = false;

    /**
     * Mencari pengguna berdasarkan email atau username (tidak peka huruf besar/kecil).
     */
    public function cariBerdasarkanEmailAtauUsername(string $identitas): ?array
    {
        $identitasBersih = strtolower(trim($identitas));

        $baris = $this->db->table('users')
            ->groupStart()
            ->where('LOWER(email)', $identitasBersih)
            ->orWhere('LOWER(username)', $identitasBersih)
            ->groupEnd()
            ->get()
            ->getRowArray();

        if (! $baris) {
            return null;
        }

        return $this->rapikanBarisPengguna($baris);
    }

    /**
     * Mencari pengguna berdasarkan kecocokan username dan email secara bersamaan (tidak peka huruf besar/kecil).
     */
    public function cariBerdasarkanUsernameDanEmail(string $username, string $email): ?array
    {
        $usernameBersih = strtolower(trim($username));
        $emailBersih    = strtolower(trim($email));

        $baris = $this->db->table('users')
            ->where('LOWER(username)', $usernameBersih)
            ->where('LOWER(email)', $emailBersih)
            ->get()
            ->getRowArray();

        if (! $baris) {
            return null;
        }

        return $this->rapikanBarisPengguna($baris);
    }

    /**
     * Mengambil data pengguna berdasarkan user_id.
     */
    public function ambilBerdasarkanId(int $userId): ?array
    {
        $baris = $this->db->table('users')
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        if (! $baris) {
            return null;
        }

        return $this->rapikanBarisPengguna($baris);
    }

    /**
     * Memperbarui kolom last_login_at dan updated_at saat pengguna berhasil masuk.
     */
    public function perbaruiWaktuLoginTerakhir(int $userId): void
    {
        $waktuSekarang = gmdate('Y-m-d H:i:sP');

        $this->db->table('users')
            ->where('user_id', $userId)
            ->update([
                'last_login_at' => $waktuSekarang,
                'updated_at'    => $waktuSekarang,
            ]);
    }

    /**
     * Memperbarui nama tampilan (full_name) milik pengguna aktif.
     */
    public function perbaruiNamaLengkap(int $userId, string $namaLengkap): bool
    {
        return $this->db->table('users')
            ->where('user_id', $userId)
            ->update([
                'full_name'  => trim($namaLengkap),
                'updated_at' => gmdate('Y-m-d H:i:sP'),
            ]);
    }

    /**
     * Memperbarui hash kata sandi milik pengguna aktif.
     */
    public function perbaruiKataSandi(int $userId, string $hashSandiBaru): bool
    {
        return $this->db->table('users')
            ->where('user_id', $userId)
            ->update([
                'password_hash' => $hashSandiBaru,
                'updated_at'    => gmdate('Y-m-d H:i:sP'),
            ]);
    }

    /**
     * Mengubah status aktif/nonaktif akun pengguna.
     */
    public function ubahStatusAktif(int $userId, bool $aktif): bool
    {
        return $this->db->table('users')
            ->where('user_id', $userId)
            ->update([
                'is_active'  => $aktif,
                'updated_at' => gmdate('Y-m-d H:i:sP'),
            ]);
    }

    /**
     * Mengambil daftar akun pengguna untuk panel admin beserta total pemutaran dan sesi aktifnya.
     */
    public function ambilDaftarPenggunaAdmin(array $filter, int $halaman, int $batas): array
    {
        $halaman = max(1, $halaman);
        $batas   = min(100, max(1, $batas));
        $offset  = ($halaman - 1) * $batas;

        $pembuatQuery = $this->db->table('users u');
        $this->terapkanFilterPengguna($pembuatQuery, $filter);

        $totalData = (int) $pembuatQuery->countAllResults(false);

        $daftarBaris = $pembuatQuery
            ->select(
                'u.user_id, u.username, u.email, u.full_name, u.role, u.is_active, u.last_login_at, u.created_at, '
                . '(SELECT COUNT(*) FROM public.audio_play_logs apl WHERE apl.user_id = u.user_id) AS total_diputar, '
                . '(SELECT COUNT(*) FROM public.user_sessions us WHERE us.user_id = u.user_id AND us.revoked_at IS NULL AND us.expires_at > CURRENT_TIMESTAMP) AS sesi_aktif'
            )
            ->orderBy("CASE WHEN u.role = 'ADMIN' THEN 0 ELSE 1 END", 'ASC', false)
            ->orderBy('u.created_at', 'DESC')
            ->limit($batas, $offset)
            ->get()
            ->getResultArray();

        $daftarPengguna = [];
        foreach ($daftarBaris as $baris) {
            $barisRapi                  = $this->rapikanBarisPengguna($baris);
            $barisRapi['total_diputar'] = (int) ($baris['total_diputar'] ?? 0);
            $barisRapi['sesi_aktif']    = (int) ($baris['sesi_aktif'] ?? 0);
            $daftarPengguna[]          = $barisRapi;
        }

        return [
            'data'       => $daftarPengguna,
            'pagination' => [
                'page'        => $halaman,
                'limit'       => $batas,
                'total'       => $totalData,
                'total_pages' => max(1, (int) ceil($totalData / $batas)),
            ],
        ];
    }

    /**
     * Menerapkan filter pencarian, role, dan status aktif pada query daftar pengguna admin.
     */
    private function terapkanFilterPengguna($pembuatQuery, array $filter): void
    {
        if (! empty($filter['q'])) {
            $kata = trim((string) $filter['q']);
            $pembuatQuery->groupStart()
                ->like('u.username', $kata, 'both', null, true)
                ->orLike('u.email', $kata, 'both', null, true)
                ->orLike('u.full_name', $kata, 'both', null, true)
                ->groupEnd();
        }

        $role = strtoupper(trim((string) ($filter['role'] ?? '')));
        if (in_array($role, ['USER', 'ADMIN'], true)) {
            $pembuatQuery->where('u.role', $role);
        }

        $status = strtolower(trim((string) ($filter['status'] ?? '')));
        if ($status === 'aktif') {
            $pembuatQuery->where('u.is_active', true);
        } elseif ($status === 'nonaktif') {
            $pembuatQuery->where('u.is_active', false);
        }
    }

    /**
     * Menghapus password_hash dan menormalisasi tipe data sebelum dikembalikan ke API.
     */
    public function siapkanProfilPublik(array $pengguna): array
    {
        unset($pengguna['password_hash']);

        return $this->rapikanBarisPengguna($pengguna);
    }

    /**
     * Menormalisasi boolean PostgreSQL dan ID integer pada data pengguna.
     */
    private function rapikanBarisPengguna(array $baris): array
    {
        $baris['user_id'] = (int) $baris['user_id'];

        if (is_bool($baris['is_active'])) {
            return $baris;
        }

        $teksAktif          = strtolower(trim((string) ($baris['is_active'] ?? 't')));
        $baris['is_active'] = in_array($teksAktif, ['t', 'true', '1'], true);

        return $baris;
    }
}

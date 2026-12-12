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

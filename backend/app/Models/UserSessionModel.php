<?php

namespace App\Models;

use CodeIgniter\Model;

class UserSessionModel extends Model
{
    protected $table            = 'user_sessions';
    protected $primaryKey       = 'session_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'session_id',
        'user_id',
        'refresh_token_hash',
        'user_agent',
        'ip_address',
        'expires_at',
        'revoked_at',
    ];
    protected $useTimestamps = false;

    /**
     * Menyimpan sesi refresh token baru ke tabel user_sessions dengan UUID yang dibuat dari PHP.
     */
    public function buatSesiBaru(
        string $sessionId,
        int $userId,
        string $hashTokenRefresh,
        ?string $userAgent,
        ?string $alamatIp,
        string $kedaluwarsaPada
    ): array {
        // Pastikan nilai ip_address valid untuk tipe PostgreSQL inet atau null
        $ipValid = ($alamatIp !== null && filter_var($alamatIp, FILTER_VALIDATE_IP)) ? $alamatIp : null;

        $dataSesi = [
            'session_id'         => $sessionId,
            'user_id'            => $userId,
            'refresh_token_hash' => $hashTokenRefresh,
            'user_agent'         => $userAgent !== null ? substr($userAgent, 0, 500) : null,
            'ip_address'         => $ipValid,
            'expires_at'         => $kedaluwarsaPada,
        ];

        $this->insert($dataSesi, false);

        return $dataSesi;
    }

    /**
     * Mencari sesi aktif (belum dicabut dan belum kedaluwarsa) berdasarkan hash refresh token.
     */
    public function cariSesiAktifBerdasarkanHash(string $hashTokenRefresh): ?array
    {
        $baris = $this->db->table('user_sessions')
            ->where('refresh_token_hash', $hashTokenRefresh)
            ->where('revoked_at IS NULL', null, false)
            ->where('expires_at > CURRENT_TIMESTAMP', null, false)
            ->get()
            ->getRowArray();

        return $baris ?: null;
    }

    /**
     * Memastikan session_id masih aktif untuk token akses yang sedang digunakan.
     */
    public function cekSesiAktif(string $sessionId, int $userId): bool
    {
        $jumlah = $this->db->table('user_sessions')
            ->where('session_id', $sessionId)
            ->where('user_id', $userId)
            ->where('revoked_at IS NULL', null, false)
            ->where('expires_at > CURRENT_TIMESTAMP', null, false)
            ->countAllResults();

        return $jumlah > 0;
    }

    /**
     * Mencabut sesi berdasarkan hash refresh token (mengisi revoked_at).
     */
    public function cabutSesi(string $hashTokenRefresh): bool
    {
        return $this->db->table('user_sessions')
            ->where('refresh_token_hash', $hashTokenRefresh)
            ->where('revoked_at IS NULL', null, false)
            ->update(['revoked_at' => gmdate('Y-m-d H:i:sP')]);
    }

    /**
     * Mencabut sesi berdasarkan session_id dan user_id.
     */
    public function cabutSesiBerdasarkanId(string $sessionId, int $userId): bool
    {
        return $this->db->table('user_sessions')
            ->where('session_id', $sessionId)
            ->where('user_id', $userId)
            ->where('revoked_at IS NULL', null, false)
            ->update(['revoked_at' => gmdate('Y-m-d H:i:sP')]);
    }

    /**
     * Menghitung jumlah sesi login aktif milik seorang pengguna.
     */
    public function hitungSesiAktifPengguna(int $userId): int
    {
        return (int) $this->db->table('user_sessions')
            ->where('user_id', $userId)
            ->where('revoked_at IS NULL', null, false)
            ->where('expires_at > CURRENT_TIMESTAMP', null, false)
            ->countAllResults();
    }

    /**
     * Mencabut seluruh sesi perangkat lain milik pengguna ketika kata sandi diubah.
     */
    public function cabutSesiLainPengguna(int $userId, string $sessionIdSaatIni): void
    {
        $pembuatQuery = $this->db->table('user_sessions')
            ->where('user_id', $userId)
            ->where('revoked_at IS NULL', null, false);

        if ($sessionIdSaatIni !== '') {
            $pembuatQuery->where('session_id !=', $sessionIdSaatIni);
        }

        $pembuatQuery->update(['revoked_at' => gmdate('Y-m-d H:i:sP')]);
    }

    /**
     * Mencabut seluruh sesi aktif milik pengguna (misalnya ketika akun dinonaktifkan admin).
     */
    public function cabutSemuaSesiPengguna(int $userId): void
    {
        $this->db->table('user_sessions')
            ->where('user_id', $userId)
            ->where('revoked_at IS NULL', null, false)
            ->update(['revoked_at' => gmdate('Y-m-d H:i:sP')]);
    }
}

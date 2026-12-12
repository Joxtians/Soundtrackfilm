<?php

namespace App\Libraries;

use RuntimeException;

/**
 * Layanan pembuatan & verifikasi token JWT HS256 serta refresh token untuk autentikasi API.
 */
class LayananTokenAuth
{
    private static ?array $penggunaAktif = null;
    private static ?string $sessionIdAktif = null;

    /**
     * Menyimpan konteks pengguna yang sudah terverifikasi selama siklus request berjalan.
     */
    public static function setPenggunaAktif(array $pengguna, string $sessionId): void
    {
        self::$penggunaAktif  = $pengguna;
        self::$sessionIdAktif = $sessionId;
    }

    /**
     * Mengambil data pengguna yang sedang terautentikasi.
     */
    public static function ambilPenggunaAktif(): ?array
    {
        return self::$penggunaAktif;
    }

    /**
     * Mengambil session_id aktif dari token yang sedang digunakan.
     */
    public static function ambilSessionIdAktif(): ?string
    {
        return self::$sessionIdAktif;
    }

    /**
     * Membersihkan konteks pengguna aktif.
     */
    public static function bersihkanPenggunaAktif(): void
    {
        self::$penggunaAktif  = null;
        self::$sessionIdAktif = null;
    }

    /**
     * Membuat Access Token JWT (HS256) berisi identitas pengguna dan ID sesi.
     */
    public function buatTokenAkses(array $pengguna, string $sessionId): array
    {
        $rahasia = $this->ambilKunciRahasia();
        $masaAktif = max(60, (int) env('AUTH_ACCESS_TTL', 3600));
        $waktuSekarang = time();

        $header = [
            'alg' => 'HS256',
            'typ' => 'JWT',
        ];

        $payload = [
            'sub'  => (int) $pengguna['user_id'],
            'sid'  => $sessionId,
            'usr'  => (string) $pengguna['username'],
            'role' => (string) ($pengguna['role'] ?? 'USER'),
            'iat'  => $waktuSekarang,
            'exp'  => $waktuSekarang + $masaAktif,
        ];

        $bagianHeader  = $this->encodeBase64Url(json_encode($header, JSON_THROW_ON_ERROR));
        $bagianPayload = $this->encodeBase64Url(json_encode($payload, JSON_THROW_ON_ERROR));
        $tandaTangan   = hash_hmac('sha256', $bagianHeader . '.' . $bagianPayload, $rahasia, true);
        $bagianSig     = $this->encodeBase64Url($tandaTangan);

        return [
            'access_token' => $bagianHeader . '.' . $bagianPayload . '.' . $bagianSig,
            'expires_in'   => $masaAktif,
        ];
    }

    /**
     * Memverifikasi tanda tangan dan masa berlaku Access Token JWT.
     */
    public function verifikasiTokenAkses(string $token): ?array
    {
        $bagian = explode('.', trim($token));
        if (count($bagian) !== 3) {
            return null;
        }

        [$bagianHeader, $bagianPayload, $bagianSig] = $bagian;
        $rahasia = $this->ambilKunciRahasia();

        $tandaTanganHarapan = $this->encodeBase64Url(
            hash_hmac('sha256', $bagianHeader . '.' . $bagianPayload, $rahasia, true)
        );

        if (! hash_equals($tandaTanganHarapan, $bagianSig)) {
            return null;
        }

        $headerMentah  = $this->decodeBase64Url($bagianHeader);
        $payloadMentah = $this->decodeBase64Url($bagianPayload);
        if ($headerMentah === null || $payloadMentah === null) {
            return null;
        }

        $header  = json_decode($headerMentah, true);
        $payload = json_decode($payloadMentah, true);

        if (! is_array($header) || ! is_array($payload) || ($header['alg'] ?? '') !== 'HS256') {
            return null;
        }

        if (! isset($payload['exp']) || (int) $payload['exp'] < time()) {
            return null;
        }

        if (empty($payload['sub']) || empty($payload['sid'])) {
            return null;
        }

        return $payload;
    }

    /**
     * Membuat Refresh Token acak beserta hash SHA-256 untuk disimpan di tabel user_sessions.
     */
    public function buatTokenRefresh(): array
    {
        $masaAktifRefresh = max(300, (int) env('AUTH_REFRESH_TTL', 604800));
        $tokenMentah      = bin2hex(random_bytes(48));

        return [
            'raw_token'  => $tokenMentah,
            'token_hash' => hash('sha256', $tokenMentah),
            'expires_at' => gmdate('Y-m-d H:i:sP', time() + $masaAktifRefresh),
        ];
    }

    /**
     * Menghasilkan UUID v4 yang valid untuk primary key user_sessions.session_id.
     */
    public function buatUuidV4(): string
    {
        $data    = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    /**
     * Mengambil kunci rahasia JWT dari environment variable (.env).
     */
    private function ambilKunciRahasia(): string
    {
        $rahasia = (string) env('AUTH_TOKEN_SECRET', '');
        if (strlen($rahasia) < 16) {
            throw new RuntimeException('AUTH_TOKEN_SECRET belum dikonfigurasi dengan benar pada file .env.');
        }

        return $rahasia;
    }

    private function encodeBase64Url(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function decodeBase64Url(string $teks): ?string
    {
        $sisa = strlen($teks) % 4;
        if ($sisa > 0) {
            $teks .= str_repeat('=', 4 - $sisa);
        }

        $hasil = base64_decode(strtr($teks, '-_', '+/'), true);

        return $hasil === false ? null : $hasil;
    }
}

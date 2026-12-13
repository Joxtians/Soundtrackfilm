<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Konfigurasi Cross-Origin Resource Sharing (CORS)
 */
class Cors extends BaseConfig
{
    /**
     * @var array{
     *      allowedOrigins: list<string>,
     *      allowedOriginsPatterns: list<string>,
     *      supportsCredentials: bool,
     *      allowedHeaders: list<string>,
     *      exposedHeaders: list<string>,
     *      allowedMethods: list<string>,
     *      maxAge: int,
     *  }
     */
    public array $default = [
        'allowedOrigins'         => ['https://belakanglayar.vulnera.web.id', 'https://api-belakanglayar.vulnera.web.id'],
        'allowedOriginsPatterns' => [],
        'supportsCredentials'    => false,
        'allowedHeaders'         => ['Content-Type', 'Authorization', 'Accept', 'X-Requested-With'],
        'exposedHeaders'         => [],
        'allowedMethods'         => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
        'maxAge'                 => 7200,
    ];

    public function __construct()
    {
        parent::__construct();

        // Membaca daftar origin yang diizinkan dari environment variable (.env)
        $daftarOriginMentah = (string) env('CORS_ALLOWED_ORIGINS', '');
        if ($daftarOriginMentah !== '') {
            $daftarOrigin = array_values(array_filter(array_map('trim', explode(',', $daftarOriginMentah))));
            if (! empty($daftarOrigin)) {
                $this->default['allowedOrigins'] = $daftarOrigin;
            }
        }
    }
}

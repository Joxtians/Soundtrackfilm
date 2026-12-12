<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index(): ResponseInterface
    {
        return $this->response->setJSON([
            'name'      => 'BelakangLayar — Soundtrack Catalog REST API',
            'database'  => 'db_soundtrack',
            'status'    => 'ok',
            'endpoints' => [
                'katalog_soundtrack' => 'GET /api/soundtracks',
                'detail_soundtrack'  => 'GET /api/soundtracks/{slugOrId}',
                'audio_terproteksi'  => 'GET /api/soundtracks/{slugOrId}/audio (Bearer Token)',
                'lookup_partner'     => 'GET /api/partners/{partnerSource}/{mediaType}/{partnerMediaId}/soundtracks',
                'daftar_artis'       => 'GET /api/artists',
                'detail_artis'       => 'GET /api/artists/{id}',
                'daftar_karya'       => 'GET /api/works',
                'detail_karya'       => 'GET /api/works/{id}',
                'autentikasi'        => [
                    'POST /api/auth/register',
                    'POST /api/auth/login',
                    'POST /api/auth/refresh',
                    'POST /api/auth/logout',
                    'GET /api/auth/me (Bearer Token)',
                ],
            ],
        ]);
    }
}

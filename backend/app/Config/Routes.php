<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
    // Mendukung preflight CORS untuk seluruh endpoint API
    $routes->options('(:any)', static function () {
        return service('response')->setStatusCode(204);
    });

    // Autentikasi pengguna & manajemen sesi
    $routes->post('auth/register', 'AuthController::register');
    $routes->post('auth/login', 'AuthController::login');
    $routes->post('auth/lupa-sandi', 'AuthController::lupaSandi');
    $routes->post('auth/refresh', 'AuthController::refresh');
    $routes->post('auth/logout', 'AuthController::logout');
    $routes->get('auth/me', 'AuthController::me', ['filter' => 'auth_api']);
    $routes->put('auth/profil', 'AuthController::perbaruiProfil', ['filter' => 'auth_api']);
    $routes->put('auth/sandi', 'AuthController::gantiSandi', ['filter' => 'auth_api']);

    // Panel Administrator (wajib login & role ADMIN tunggal)
    $routes->group('admin', ['filter' => ['auth_api', 'admin_api']], static function ($routes) {
        $routes->get('ringkasan', 'AdminController::ringkasan');
        $routes->get('soundtracks', 'AdminController::daftarSoundtrack');
        $routes->get('soundtracks/(:num)', 'AdminController::detailSoundtrack/$1');
        $routes->post('soundtracks', 'AdminController::tambahSoundtrack');
        $routes->put('soundtracks/(:num)', 'AdminController::perbaruiSoundtrack/$1');
        $routes->delete('soundtracks/(:num)', 'AdminController::hapusSoundtrack/$1');
        $routes->get('pengguna', 'AdminController::daftarPengguna');
        $routes->patch('pengguna/(:num)', 'AdminController::ubahStatusPengguna/$1');
        $routes->get('log-putar', 'AdminController::daftarLogPutar');
    });

    // Endpoint terproteksi audio wajib didaftarkan sebelum route detail (:segment)
    $routes->get('soundtracks', 'SoundtrackController::index');
    $routes->get('soundtracks/(:segment)/audio', 'SoundtrackController::audio/$1', ['filter' => 'auth_api']);
    $routes->get('soundtracks/(:segment)', 'SoundtrackController::show/$1');

    // Integrasi lookup partner (ANITRACK / BIOSKOP)
    $routes->get('partners/(:segment)/(:segment)/(:segment)/soundtracks', 'PartnerController::soundtracks/$1/$2/$3');

    // Katalog artis & karya (film/anime dari API mitra)
    $routes->get('artists', 'ArtistController::index');
    $routes->get('artists/(:num)', 'ArtistController::show/$1');
    $routes->get('works', 'WorkController::index');
    $routes->get('works/anime/(:num)', 'WorkController::detailAnime/$1');
    $routes->get('works/film/(:num)', 'WorkController::detailFilm/$1');
    $routes->get('works/bioskop/rekomendasi', 'WorkController::rekomendasiFilm');
    $routes->get('works/bioskop/studio', 'WorkController::daftarStudio');
    $routes->get('works/(:num)', 'WorkController::show/$1');
});

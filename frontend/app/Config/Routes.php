<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Beranda::index');
$routes->get('katalog', 'Beranda::index');
$routes->get('soundtrack', 'Beranda::index');
$routes->get('soundtracks', 'Beranda::index');

// Detail soundtrack
$routes->get('soundtrack/(:segment)', 'Soundtrack::detail/$1');
$routes->get('soundtracks/(:segment)', 'Soundtrack::detail/$1');

// Direktori & detail artis/komposer
$routes->get('artis', 'Artis::index');
$routes->get('artists', 'Artis::index');
$routes->get('artis/(:num)', 'Artis::detail/$1');
$routes->get('artists/(:num)', 'Artis::detail/$1');

// Katalog & detail film/anime langsung dari API mitra (AniCine & NontonYuk)
$routes->get('karya', 'Karya::index');
$routes->get('works', 'Karya::index');
$routes->get('karya/anime/(:num)', 'Karya::detailAnime/$1');
$routes->get('karya/film/(:num)', 'Karya::detailFilm/$1');
$routes->get('karya/(:num)', 'Karya::detail/$1');
$routes->get('works/(:num)', 'Karya::detail/$1');

// Proxy JSON internal Frontend untuk pencarian paralel + loading "Menyalakan server..."
$routes->get('api-proxy/cari-mitra', 'Karya::cariMitraAjax');
$routes->get('api-proxy/bioskop-rekomendasi', 'Karya::rekomendasiBioskopAjax');
$routes->get('api-proxy/bioskop-studio', 'Karya::studioBioskopAjax');

// Integrasi mitra eksternal (ANITRACK & BIOSKOP)
$routes->get('mitra', 'Mitra::index');
$routes->get('mitra/(:segment)/(:segment)/(:segment)', 'Mitra::lookup/$1/$2/$3');

// Autentikasi & halaman profil
$routes->get('masuk', 'Autentikasi::formMasuk');
$routes->get('login', 'Autentikasi::formMasuk');
$routes->post('masuk', 'Autentikasi::prosesMasuk');
$routes->post('login', 'Autentikasi::prosesMasuk');

$routes->get('daftar', 'Autentikasi::formDaftar');
$routes->get('register', 'Autentikasi::formDaftar');
$routes->post('daftar', 'Autentikasi::prosesDaftar');
$routes->post('register', 'Autentikasi::prosesDaftar');

$routes->post('keluar', 'Autentikasi::keluar');
$routes->post('logout', 'Autentikasi::keluar');

$routes->get('profil', 'Autentikasi::profil');
$routes->get('profile', 'Autentikasi::profil');

// Endpoint internal pemutaran audio terproteksi (Gated Audio Player)
$routes->get('putar-audio/(:segment)', 'Audio::putar/$1');

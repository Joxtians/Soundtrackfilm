<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Beranda::index');

// Katalog & detail soundtrack, artis, serta film/anime
$routes->get('soundtrack/(:segment)', 'Soundtrack::detail/$1');
$routes->get('artis', 'Artis::index');
$routes->get('artis/(:num)', 'Artis::detail/$1');
$routes->get('karya', 'Karya::index');
$routes->get('karya/(:num)', 'Karya::detail/$1');
$routes->get('mitra', 'Mitra::index');

// Autentikasi & halaman profil
$routes->get('masuk', 'Autentikasi::formMasuk');
$routes->post('masuk', 'Autentikasi::prosesMasuk');
$routes->get('daftar', 'Autentikasi::formDaftar');
$routes->post('daftar', 'Autentikasi::prosesDaftar');
$routes->post('keluar', 'Autentikasi::keluar');
$routes->get('profil', 'Autentikasi::profil');

// Endpoint internal pemutaran audio terproteksi (Gated Audio Player)
$routes->get('putar-audio/(:segment)', 'Audio::putar/$1');

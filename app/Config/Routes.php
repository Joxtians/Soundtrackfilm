<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
    // Tabel Dimensi
    $routes->resource('jeniskelamin',     ['controller' => 'JenisKelamin',     'except' => 'new,edit']);
    $routes->resource('kelompokusia',     ['controller' => 'KelompokUsia',     'except' => 'new,edit']);
    $routes->resource('wilayahprovinsi',  ['controller' => 'WilayahProvinsi',  'except' => 'new,edit']);
    $routes->resource('wilayahkabupaten', ['controller' => 'WilayahKabupaten', 'except' => 'new,edit']);
    $routes->resource('wilayahkecamatan', ['controller' => 'WilayahKecamatan', 'except' => 'new,edit']);
    $routes->resource('wilayahkelurahan', ['controller' => 'WilayahKelurahan', 'except' => 'new,edit']);

    // Tabel Fakta
    $routes->resource('faktapenduduk',    ['controller' => 'FaktaPenduduk',    'except' => 'new,edit']);
});
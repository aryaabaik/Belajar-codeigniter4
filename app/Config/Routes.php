<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('search', 'SearchController::index', ['filter' => 'login']);

// Dashboard Admin
$routes->group('admin', ['filter' => 'role:admin'], function($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('users', 'Admin::index');
    $routes->get('detail/(:num)', 'Admin::detail/$1');
});

// Dashboard Petugas
$routes->group('petugas', ['filter' => 'role:petugas'], function($routes) {
    $routes->get('/', 'Petugas\Dashboard::index');
});

// Dashboard Anggota (sebelumnya /user)
$routes->group('anggota', ['filter' => 'role:anggota'], function($routes) {
    $routes->get('/', 'Anggota\Dashboard::index');
    
    // Katalog
    $routes->get('katalog', 'Anggota\Katalog::index');
    $routes->get('katalog/detail/(:num)', 'Anggota\Katalog::detail/$1');
    $routes->post('katalog/pinjam/(:num)', 'Anggota\Katalog::pinjam/$1');

    // Riwayat
    $routes->get('riwayat', 'Anggota\Riwayat::index');
    $routes->post('riwayat/kembalikan/(:num)', 'Anggota\Riwayat::ajukan_kembali/$1');

    // Denda
    $routes->get('denda', 'Anggota\DendaController::index');
    $routes->post('denda/bayar_online/(:num)', 'Anggota\DendaController::bayarOnline/$1');

    // Profil
    $routes->get('profil', 'Anggota\Profil::index');
    $routes->post('profil/update', 'Anggota\Profil::update');
});

// Profile page untuk semua yang login
$routes->group('user', ['filter' => 'role:admin,petugas,anggota'], function($routes) {
    $routes->get('/', 'User::index');
    $routes->post('update', 'User::update');
});

$routes->group('admin/buku', ['filter' => 'role:admin,petugas'], function($routes) {
    $routes->get('/', 'Admin\BukuController::index');
    $routes->get('create', 'Admin\BukuController::create');
    $routes->post('store', 'Admin\BukuController::store');
    $routes->get('edit/(:num)', 'Admin\BukuController::edit/$1');
    $routes->post('update/(:num)', 'Admin\BukuController::update/$1');
    $routes->post('delete/(:num)', 'Admin\BukuController::delete/$1');
});

$routes->group('admin/kategori', ['filter' => 'role:admin,petugas'], function($routes) {
    $routes->get('/', 'Admin\KategoriController::index');
    $routes->get('create', 'Admin\KategoriController::create');
    $routes->post('store', 'Admin\KategoriController::store');
    $routes->get('edit/(:num)', 'Admin\KategoriController::edit/$1');
    $routes->post('update/(:num)', 'Admin\KategoriController::update/$1');
    $routes->post('delete/(:num)', 'Admin\KategoriController::delete/$1');
});

$routes->group('admin/anggota', ['filter' => 'role:admin,petugas'], function($routes) {
    $routes->get('/', 'Admin\AnggotaController::index');
    $routes->get('create', 'Admin\AnggotaController::create');
    $routes->post('store', 'Admin\AnggotaController::store');
    $routes->get('edit/(:num)', 'Admin\AnggotaController::edit/$1');
    $routes->post('update/(:num)', 'Admin\AnggotaController::update/$1');
    $routes->post('delete/(:num)', 'Admin\AnggotaController::delete/$1');
    $routes->get('rekap/(:num)', 'Admin\AnggotaController::rekap/$1');
});

$routes->group('admin/peminjaman', ['filter' => 'role:admin,petugas'], function($routes) {
    $routes->get('/', 'Admin\PeminjamanController::index');
    $routes->get('create', 'Admin\PeminjamanController::create');
    $routes->post('store', 'Admin\PeminjamanController::store');
    $routes->get('detail/(:num)', 'Admin\PeminjamanController::detail/$1');
    $routes->get('pengajuan', 'Admin\PeminjamanController::pengajuan');
    $routes->post('setujui/(:num)', 'Admin\PeminjamanController::setujui/$1');
    $routes->post('tolak/(:num)', 'Admin\PeminjamanController::tolak/$1');
    $routes->get('kembali/(:num)', 'Admin\PeminjamanController::kembali/$1');
    $routes->post('proses_kembali/(:num)', 'Admin\PeminjamanController::proses_kembali/$1');
});

$routes->group('admin/users', ['filter' => 'role:admin'], function($routes) {
    $routes->get('/', 'Admin\UserController::index');
    $routes->get('create', 'Admin\UserController::create');
    $routes->post('store', 'Admin\UserController::store');
    $routes->get('edit/(:num)', 'Admin\UserController::edit/$1');
    $routes->post('update/(:num)', 'Admin\UserController::update/$1');
    $routes->post('reset_password/(:num)', 'Admin\UserController::reset_password/$1');
    $routes->post('delete/(:num)', 'Admin\UserController::delete/$1');
});

$routes->group('admin/denda', ['filter' => 'role:admin,petugas'], function($routes) {
    $routes->get('/', 'Admin\DendaController::index');
    $routes->post('bayar/(:num)', 'Admin\DendaController::bayar/$1');
});

$routes->group('admin/laporan', ['filter' => 'role:admin,petugas'], function($routes) {
    $routes->get('/', 'Admin\LaporanController::index');
});

$routes->group('admin/sistem', ['filter' => 'role:admin'], function($routes) {
    $routes->get('backup', 'Admin\SystemController::backup');
    $routes->post('do_backup', 'Admin\SystemController::doBackup');
});


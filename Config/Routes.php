<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =====================================================================
// RUTE PUBLIK (Bisa diakses tanpa login)
// =====================================================================
$routes->get('/', 'AuthController::login');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::processLogin');
$routes->get('logout', 'AuthController::logout');

// --- Rute Baru untuk Lupa Password ---
$routes->get('lupapassword', 'AuthController::lupaPassword');
$routes->post('resetpassword', 'AuthController::prosesResetPassword');


// =====================================================================
// RUTE YANG DILINDUNGI (Harus login)
// =====================================================================
$routes->group('', ['filter' => 'auth'], function ($routes) {

    // --- Dashboard ---
    $routes->get('dashboard', 'DashboardController::index');

    // --- PROFIL PENGGUNA ---
    $routes->get('profil', 'ProfileController::index');
    $routes->post('profil/update', 'ProfileController::update');

    // --- Manajemen Data Panen ---
    $routes->get('panen', 'PanenController::index');
    $routes->get('panen/create', 'PanenController::create');
    $routes->post('panen/store', 'PanenController::store');
    $routes->get('panen/edit/(:num)', 'PanenController::edit/$1');
    $routes->post('panen/update/(:num)', 'PanenController::update/$1');
    $routes->get('panen/delete/(:num)', 'PanenController::delete/$1');

    // --- Manajemen Penjualan ---
    $routes->get('penjualan', 'PenjualanController::index');
    $routes->get('penjualan/create', 'PenjualanController::create');
    $routes->post('penjualan/store', 'PenjualanController::store');
    $routes->get('penjualan/edit/(:num)', 'PenjualanController::edit/$1');
    $routes->post('penjualan/update/(:num)', 'PenjualanController::update/$1');
    $routes->get('penjualan/delete/(:num)', 'PenjualanController::delete/$1');

    // --- Laporan ---
    $routes->get('laporan', 'LaporanController::index');
    $routes->post('laporan/preview', 'LaporanController::preview');
    $routes->post('laporan/pdf', 'LaporanController::exportPdf');
    $routes->post('laporan/excel', 'LaporanController::exportExcel');

    // --- Grafik Perkembangan Tanaman ---
    $routes->get('tanaman', 'TanamanController::index');
    $routes->get('tanaman/create', 'TanamanController::create');
    $routes->post('tanaman/store', 'TanamanController::store');
    $routes->get('tanaman/show/(:num)', 'TanamanController::show/$1');
    $routes->get('tanaman/add_progress/(:num)', 'TanamanController::addProgress/$1');
    $routes->post('tanaman/store_progress', 'TanamanController::storeProgress');
    $routes->get('tanaman/edit/(:num)', 'TanamanController::edit/$1');
    $routes->get('tanaman/hapus/(:num)', 'TanamanController::hapus/$1');

    // --- Manajemen Pengguna (Khusus Admin) ---
    $routes->group('admin', ['filter' => 'admin'], function ($routes) {
        $routes->get('users', 'Admin\UsersController::index');
        $routes->get('users/create', 'Admin\UsersController::create');
        $routes->post('users/store', 'Admin\UsersController::store');
        $routes->get('users/edit/(:num)', 'Admin\UsersController::edit/$1');
        $routes->post('users/update/(:num)', 'Admin\UsersController::update/$1');
        $routes->get('users/delete/(:num)', 'Admin\UsersController::delete/$1');
    });
});


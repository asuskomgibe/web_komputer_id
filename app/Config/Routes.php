<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(false);

$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('setup', 'Auth::setup');
$routes->post('setup', 'Auth::createFirstAdmin');
$routes->post('logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('dashboard', 'Dashboard::index');

    // Shared read-only product catalogue and detail page for Admin and Cashier.
    $routes->get('produk', 'Products::browse');
    $routes->get('produk/(:segment)', 'Products::show/$1');

    // Point of Sale (POS)
    $routes->get('kasir', 'Pos::index');
    $routes->post('kasir/keranjang/tambah/(:segment)', 'Pos::add/$1');
    $routes->post('kasir/keranjang/ubah/(:segment)', 'Pos::update/$1');
    $routes->post('kasir/keranjang/hapus/(:segment)', 'Pos::remove/$1');
    $routes->post('kasir/keranjang/kosongkan', 'Pos::clear');
    $routes->post('kasir/bayar', 'Pos::checkout');

    // Transaction history: Admin sees all, cashier sees own transactions.
    $routes->get('transaksi', 'Transactions::index');
    $routes->get('transaksi/(:segment)', 'Transactions::show/$1');
    $routes->get('transaksi/(:segment)/nota', 'Transactions::receipt/$1');

    // Password/security page can be accessed by both roles.
    $routes->get('keamanan', 'Settings::security');
    $routes->post('keamanan/password', 'Settings::changePassword');
});

$routes->group('admin', ['filter' => 'role:admin'], static function (RouteCollection $routes): void {
    // Products and categories
    $routes->get('produk', 'Products::index');
    $routes->get('produk/tambah', 'Products::create');
    $routes->post('produk/simpan', 'Products::store');
    $routes->get('produk/(:segment)/edit', 'Products::edit/$1');
    $routes->post('produk/(:segment)/perbarui', 'Products::update/$1');
    $routes->post('produk/(:segment)/hapus', 'Products::delete/$1');
    $routes->post('produk/(:segment)/status', 'Products::toggleStatus/$1');

    $routes->get('kategori', 'Categories::index');
    $routes->post('kategori/simpan', 'Categories::store');
    $routes->post('kategori/(:num)/perbarui', 'Categories::update/$1');
    $routes->post('kategori/(:num)/status', 'Categories::toggleStatus/$1');

    // User management
    $routes->get('pengguna', 'Users::index');
    $routes->get('pengguna/tambah', 'Users::create');
    $routes->post('pengguna/simpan', 'Users::store');
    $routes->get('pengguna/(:segment)/edit', 'Users::edit/$1');
    $routes->post('pengguna/(:segment)/perbarui', 'Users::update/$1');
    $routes->post('pengguna/(:segment)/status', 'Users::toggleStatus/$1');

    // Transaction cancellation and reports
    $routes->post('transaksi/(:segment)/batal', 'Transactions::cancel/$1');
    $routes->get('laporan', 'Reports::index');
    $routes->get('laporan/cetak', 'Reports::print');

    // Store profile/settings
    $routes->get('pengaturan-toko', 'Settings::store');
    $routes->post('pengaturan-toko', 'Settings::saveStore');
});


<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==================================================
// MODUL 7 - AUTHENTICATION
// REGISTER DAN LOGIN BISA DIAKSES TANPA LOGIN
// ==================================================

$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');


// ==================================================
// MODUL 8 - FILTER AUTH
// SEMUA HALAMAN DI DALAM GRUP INI WAJIB LOGIN
// ==================================================

$routes->group('', ['filter' => 'auth'], static function ($routes) {

    // Dashboard
    $routes->get('/', 'Home::index');


    // ==================================================
    // MODUL 5 - CRUD DATA BUKU
    // ==================================================

    $routes->get('menu/buku', 'Buku::index');
    $routes->get('menu/buku/tambah', 'Buku::tambah');
    $routes->post('menu/buku/simpan', 'Buku::simpan');
    $routes->get('menu/buku/edit/(:segment)', 'Buku::edit/$1');
    $routes->post('menu/buku/update/(:segment)', 'Buku::update/$1');


    // ==================================================
    // CRUD DATA PEMINJAM
    // ==================================================

    $routes->get('menu/peminjam', 'Peminjam::index');
    $routes->get('menu/peminjam/tambah', 'Peminjam::tambah');
    $routes->post('menu/peminjam/simpan', 'Peminjam::simpan');
    $routes->get('menu/peminjam/edit/(:segment)', 'Peminjam::edit/$1');
    $routes->post('menu/peminjam/update/(:segment)', 'Peminjam::update/$1');


    // ==================================================
    // MODUL PEMINJAMAN BUKU
    // ==================================================

    $routes->get('menu/peminjaman', 'Peminjaman::index');
    $routes->get('menu/peminjaman/tambah', 'Peminjaman::tambah');
    $routes->post('menu/peminjaman/simpan', 'Peminjaman::simpan');


    // ==================================================
    // MODUL PENGEMBALIAN BUKU
    // ==================================================

    $routes->get('menu/pengembalian', 'Pengembalian::index');
    $routes->post('menu/pengembalian/proses', 'Pengembalian::proses');


    // ==================================================
    // MODUL RIWAYAT PEMINJAMAN
    // ==================================================

    $routes->get('menu/riwayat', 'Riwayat::index');


    // ==================================================
    // MODUL CETAK BUKTI PEMINJAMAN
    // ==================================================

    $routes->get('menu/bukti', 'Bukti::index');
    $routes->get('menu/bukti/cetak/(:segment)', 'Bukti::cetak/$1');


    // ==================================================
    // MODUL 8 - KHUSUS ADMIN
    // HANYA ADMIN YANG BOLEH MENGHAPUS DATA
    // ==================================================

    $routes->group('menu/buku', ['filter' => 'admin'], static function ($routes) {
        $routes->post('hapus/(:segment)', 'Buku::hapus/$1');
    });

    $routes->group('menu/peminjam', ['filter' => 'admin'], static function ($routes) {
        $routes->post('hapus/(:segment)', 'Peminjam::hapus/$1');
    });


    // ==================================================
    // LOGOUT - PENGGUNA HARUS SUDAH LOGIN
    // ==================================================

    $routes->post('logout', 'Auth::logout');

});

<?php

use CodeIgniter\Router\RouteCollection;
use Config\Services;

/**
 * @var RouteCollection $routes
 */

$routes = Services::routes();

service('auth')->routes($routes);

// Ganti password wajib
$routes->get('change-password', 'ChangePassword::index', [
    'filter' => 'session',
]);

$routes->post('change-password', 'ChangePassword::update', [
    'filter' => 'session',
]);

/** @var RouteCollection $routes */
// Public website
$routes->get('/', 'Home::index');

// Dashboard admin tetap memakai filter akses yang sama.
$routes->get('admin', 'Dashboard::index', [
    'filter' => ['permission:dashboard.access', 'activeuser'],
]);
// Notification Center
$routes->group('notifications', [
    'filter' => ['permission:dashboard.access', 'activeuser'],
], static function ($routes) {
    $routes->get('latest', 'Notifications::latest');
    $routes->get('unread-count', 'Notifications::unreadCount');
    $routes->post('(:num)/read', 'Notifications::markRead/$1');
    $routes->post('read-all', 'Notifications::markAllRead');
});

$routes->get('activity-log', 'ActivityLog::index', [
    'filter' => ['permission:users.manage', 'activeuser'],
]);


// ======================================
// PELACAKAN SERVIS CUSTOMER (PUBLIK)
// ======================================
$routes->get('lacak-servis/(:segment)', 'TrackingServis::index/$1');

$routes->post(
    'lacak-servis/(:segment)/verifikasi',
    'TrackingServis::verifikasi/$1'
);
$routes->get(
    'lacak-servis/(:segment)/status',
    'TrackingServis::status/$1'
);

// Manajemen Produk
$routes->get('produk', 'Produk::index', [
    'filter' => ['permission:produk.view', 'activeuser'],
]);
$routes->get('produk/create', 'Produk::create', [
    'filter' => ['permission:produk.manage', 'activeuser'],
]);
$routes->post('produk/store', 'Produk::store', [
    'filter' => ['permission:produk.manage', 'activeuser'],
]);
$routes->get('produk/edit/(:num)', 'Produk::edit/$1', [
    'filter' => ['permission:produk.manage', 'activeuser'],
]);
$routes->post('produk/update/(:num)', 'Produk::update/$1', [
    'filter' => ['permission:produk.manage', 'activeuser'],
]);
$routes->get('produk/detail/(:num)', 'Produk::detail/$1', [
    'filter' => ['permission:produk.view', 'activeuser'],
]);
$routes->post('produk/nonaktifkan/(:num)', 'Produk::nonaktifkan/$1', [
    'filter' => ['permission:produk.manage', 'activeuser'],
]);
$routes->post('produk/aktifkan/(:num)', 'Produk::aktifkan/$1', [
    'filter' => ['permission:produk.manage', 'activeuser'],
]);

//Manejemen Kategori
$routes->get('kategori', 'Kategori::index', [
    'filter' => ['permission:produk.manage', 'activeuser']
]);
$routes->get('kategori/create', 'Kategori::create', [
    'filter' => ['permission:produk.manage', 'activeuser']
]);
$routes->post('kategori/store', 'Kategori::store', [
    'filter' => ['permission:produk.manage', 'activeuser']
]);
$routes->get('kategori/edit/(:num)', 'Kategori::edit/$1', [
    'filter' => ['permission:produk.manage', 'activeuser']
]);
$routes->post('kategori/update/(:num)', 'Kategori::update/$1', [
    'filter' => ['permission:produk.manage', 'activeuser']
]);
$routes->post('kategori/delete/(:num)', 'Kategori::delete/$1', [
    'filter' => ['permission:produk.manage', 'activeuser']
]);
$routes->post('kategori/ajax-store', 'Kategori::ajaxStore', [
    'filter' => ['permission:produk.manage', 'activeuser']
]);

// Manajemen Merek
$routes->get('merek', 'Merek::index', [
    'filter' => ['permission:produk.manage', 'activeuser']
]);
$routes->get('merek/create', 'Merek::create', [
    'filter' => ['permission:produk.manage', 'activeuser']
]);
$routes->post('merek/store', 'Merek::store', [
    'filter' => ['permission:produk.manage', 'activeuser']
]);
$routes->get('merek/edit/(:num)', 'Merek::edit/$1', [
    'filter' => ['permission:produk.manage', 'activeuser']
]);
$routes->post('merek/update/(:num)', 'Merek::update/$1', [
    'filter' => ['permission:produk.manage', 'activeuser']
]);
$routes->post('merek/nonaktifkan/(:num)', 'Merek::nonaktifkan/$1', [
    'filter' => ['permission:produk.manage', 'activeuser']
]);
$routes->post('merek/aktifkan/(:num)', 'Merek::aktifkan/$1', [
    'filter' => ['permission:produk.manage', 'activeuser']
]);
// AJAX Tambah Merek
$routes->post('merek/ajax-store', 'Merek::ajaxStore', [
    'filter' => ['permission:produk.manage,servis.manage', 'activeuser']
]);

$routes->group('users', [
    'filter' => ['permission:users.manage', 'activeuser']
], static function ($routes) {
    $routes->get('/', 'Users::index');
    $routes->get('create', 'Users::create');
    $routes->post('store', 'Users::store');

    $routes->get('edit/(:num)', 'Users::edit/$1');
    $routes->post('update/(:num)', 'Users::update/$1');

    $routes->post('activate/(:num)', 'Users::activate/$1');
    $routes->post('deactivate/(:num)', 'Users::deactivate/$1');
    $routes->post('reset-password/(:num)', 'Users::resetPassword/$1');
});


// Manajemen Servis - Hak Akses Melihat
$routes->group('servis', ['filter' => ['permission:servis.view', 'activeuser']], static function ($routes) {
    $routes->get('/', 'Servis::index');
    $routes->get('detail/(:num)', 'Servis::detail/$1');
    $routes->get('foto/(:num)', 'Servis::foto/$1');
});

// Manajemen Servis - Hak Akses Mengelola
$routes->group('servis', ['filter' => ['permission:servis.manage', 'activeuser']], static function ($routes) {
    $routes->get('create', 'Servis::create');
    $routes->post('store', 'Servis::store');
    $routes->post('ajax-store-pelanggan', 'Servis::ajaxStorePelanggan');
    $routes->post('ajax-store-perangkat', 'Servis::ajaxStorePerangkat');
    $routes->post('pemeriksaan/(:num)', 'Servis::pemeriksaan/$1');
    $routes->post('pemeriksaan/hapus/(:num)', 'Servis::hapusPemeriksaan/$1');
    $routes->post('pengerjaan/edit/(:num)/(:num)', 'Servis::editPengerjaan/$1/$2');
    $routes->post('pengerjaan/hapus/(:num)/(:num)', 'Servis::hapusPengerjaan/$1/$2');
    $routes->post('sparepart/edit/(:num)/(:num)', 'Servis::editSparepart/$1/$2');
    $routes->post('sparepart/hapus/(:num)/(:num)', 'Servis::hapusSparepart/$1/$2');
    $routes->post('pembayaran/edit/(:num)/(:num)', 'Servis::editPembayaran/$1/$2');
    $routes->post('pembayaran/hapus/(:num)/(:num)', 'Servis::hapusPembayaran/$1/$2');
    $routes->post('persetujuan/(:num)', 'Servis::persetujuan/$1');
    $routes->post('sparepart/(:num)', 'Servis::sparepart/$1');
    $routes->post('pengerjaan/(:num)', 'Servis::tambahPengerjaan/$1');
    $routes->post('batal/(:num)', 'Servis::batal/$1');
    $routes->post('selesaikan/(:num)', 'Servis::selesaikan/$1');    
    $routes->post('pembayaran/(:num)', 'Servis::pembayaran/$1');
    $routes->post('serah-terima/(:num)', 'Servis::serahTerima/$1');
    $routes->get('cetak-nota/(:num)', 'Servis::cetakNota/$1');
    $routes->get('cetak-tanda-terima/(:num)', 'Servis::cetakTandaTerima/$1');
    $routes->get('cetak-bast/(:num)', 'Servis::cetakBast/$1');
    $routes->get('cetak-qr-perangkat/(:num)', 'Servis::cetakQrPerangkat/$1');
    $routes->get('cari-perangkat/(:segment)', 'Servis::cariPerangkat/$1');
});

// ======================================
// MANAJEMEN PERANGKAT
// ======================================

$routes->group('perangkat', ['filter' => ['permission:servis.view', 'activeuser']], static function ($routes) {
    $routes->get('/', 'Perangkat::index');
    $routes->get('cetak-qr-unit', 'Perangkat::cetakQrUnit');
    $routes->post('cetak-qr-unit/preview', 'Perangkat::previewCetakQrUnit');
    $routes->get('detail/(:num)', 'Perangkat::detail/$1');
    $routes->get('foto/(:num)', 'Perangkat::foto/$1');
    $routes->get('foto-servis/(:num)', 'Perangkat::fotoServis/$1');

});

$routes->post('perangkat/cetak-qr-unit/generate', 'Perangkat::generateQrUnit', [
    'filter' => ['permission:servis.manage', 'activeuser'],
]);

// Manajemen Perangkat - Hak Akses Mengelola
$routes->group('perangkat', ['filter' => ['permission:servis.manage', 'activeuser']], static function ($routes) {
    $routes->get('edit/(:num)', 'Perangkat::edit/$1');
    $routes->post('update/(:num)', 'Perangkat::update/$1');
});


<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'FrontController::index');
$routes->get('/paket-filter', 'FrontController::paketFilter');
$routes->get('/galeri', 'FrontController::galeri');
$routes->get('/front/galeri', 'FrontController::galeri');
$routes->get('/kontak', 'FrontController::kontak');
$routes->get('/front/kontak', 'FrontController::kontak');
$routes->get('/visi-misi', 'FrontController::visiMisi');
$routes->get('/front/visi-misi', 'FrontController::visiMisi');

// =============== ROUTES ADMIN ===============
$routes->get('/login', 'Login::index');
$routes->post('/login/proses', 'Login::prosesLogin');
$routes->get('/logout', 'Login::logout');
$routes->get('/admin/logout', 'Login::logout');
$routes->get('/admin/dashboard', 'Dashboard::index');

// Admin - Pengguna (Admin Management)
$routes->get('/admin/pengguna', 'Pengguna::index');
$routes->get('/admin/pengguna/getData', 'Pengguna::getData');
$routes->post('/admin/pengguna/form', 'Pengguna::form');
$routes->post('/admin/pengguna/active', 'Pengguna::active');
$routes->post('/admin/pengguna/deactive', 'Pengguna::deactive');
$routes->post('/admin/pengguna/delete', 'Pengguna::delete');
$routes->post('admin/pengguna/insert_data', 'Pengguna::insert_data');
$routes->post('admin/pengguna/update_data', 'Pengguna::update_data');
$routes->post('admin/pengguna/get_edit', 'Pengguna::get_edit');

// Admin - Pendaftaran
$routes->group('admin/pendaftaran', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('baru', 'PendaftaranAdmin::baru');
    $routes->get('getData', 'PendaftaranAdmin::getData');
    $routes->post('getDetail', 'PendaftaranAdmin::getDetail');
    $routes->get('disetujui', 'PendaftaranAdmin::disetujui');
    $routes->get('getDataDisetujui', 'PendaftaranAdmin::getDataDisetujui');
    $routes->get('ditolak', 'PendaftaranAdmin::ditolak');
    $routes->get('getDataDitolak', 'PendaftaranAdmin::getDataDitolak');
    $routes->get('detail/(:num)', 'PendaftaranAdmin::detail/$1');
    $routes->get('setujui/(:num)', 'PendaftaranAdmin::setujui/$1');
    $routes->post('tolak/(:num)', 'PendaftaranAdmin::tolak/$1');
    $routes->delete('hapus/(:num)', 'PendaftaranAdmin::hapus/$1');
});

// Admin - Paket
$routes->group('admin/paket', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('/', 'PaketAdmin::index');
    $routes->post('getData', 'PaketAdmin::getData');
    $routes->post('form', 'PaketAdmin::form');
    $routes->post('insert_data', 'PaketAdmin::insert_data');
    $routes->post('update_data', 'PaketAdmin::update_data');
    $routes->post('get_edit', 'PaketAdmin::get_edit');
    $routes->post('aktifkan', 'PaketAdmin::aktifkan');
    $routes->post('nonaktifkan', 'PaketAdmin::nonaktifkan');
    $routes->post('delete', 'PaketAdmin::delete');
});

// Admin - Transaksi
$routes->group('admin/transaksi', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('pending', 'TransaksiAdmin::pending');
    $routes->get('lunas', 'TransaksiAdmin::lunas');
    $routes->get('semua', 'TransaksiAdmin::semua');
    $routes->get('detail/(:num)', 'TransaksiAdmin::detail/$1');
    $routes->post('verifikasi/(:num)', 'TransaksiAdmin::verifikasi/$1');
    $routes->post('tolak/(:num)', 'TransaksiAdmin::tolak/$1');
});

// Admin - Laporan
$routes->group('admin/laporan', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('pendaftaran', 'LaporanAdmin::pendaftaran');
    $routes->get('peserta', 'LaporanAdmin::peserta');
    $routes->get('pembayaran', 'LaporanAdmin::pembayaran');
    $routes->get('pembayaran/export', 'LaporanAdmin::exportPembayaran');
    $routes->get('absensi', 'LaporanAdmin::LaporanAbsensi');
});

// Admin - Peserta
$routes->group('admin/peserta', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('/', 'PesertaAdmin::index');
    $routes->get('detail/(:num)', 'PesertaAdmin::detail/$1');
    $routes->post('nonaktifkan/(:num)', 'PesertaAdmin::nonaktifkan/$1');
    $routes->post('aktifkan/(:num)', 'PesertaAdmin::aktifkan/$1');
});

// Admin - Instruktur
$routes->group('admin/instruktur', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('/', 'InstrukturAdmin::index');
    $routes->get('getData', 'InstrukturAdmin::getData');
    $routes->post('form', 'InstrukturAdmin::form');
    $routes->post('insert_data', 'InstrukturAdmin::insert_data');
    $routes->post('update_data', 'InstrukturAdmin::update_data');
    $routes->post('get_edit', 'InstrukturAdmin::get_edit');
    $routes->post('aktifkan', 'InstrukturAdmin::aktifkan');
    $routes->post('nonaktifkan', 'InstrukturAdmin::nonaktifkan');
    $routes->post('delete', 'InstrukturAdmin::delete');
});

// Admin - Profil
$routes->get('/admin/profil', 'Profil::index');
$routes->post('/admin/profil/update', 'Profil::update');
$routes->post('/admin/profil/updatePassword', 'Profil::updatePassword');

// Admin - Informasi
$routes->get('/admin/informasi', 'Informasi::index');

// Admin - Galeri
$routes->group('admin/galeri', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('/', 'GaleriAdmin::index');
    $routes->post('getData', 'GaleriAdmin::getData');
    $routes->post('form', 'GaleriAdmin::form');
    $routes->post('insert_data', 'GaleriAdmin::insert_data');
    $routes->post('update_data', 'GaleriAdmin::update_data');
    $routes->post('get_edit', 'GaleriAdmin::get_edit');
    $routes->post('delete_foto', 'GaleriAdmin::delete_foto');
    $routes->post('view_photos', 'GaleriAdmin::view_photos');
    $routes->post('delete', 'GaleriAdmin::delete');
});

// Admin - Jadwal
$routes->group('admin/jadwal', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('/', 'JadwalAdmin::index');
    $routes->post('getData', 'JadwalAdmin::getData');
    $routes->post('form', 'JadwalAdmin::form');
    $routes->post('insert_data', 'JadwalAdmin::insert_data');
    $routes->post('update_data', 'JadwalAdmin::update_data');
    $routes->post('get_edit', 'JadwalAdmin::get_edit');
    $routes->post('aktifkan', 'JadwalAdmin::aktifkan');
    $routes->post('nonaktifkan', 'JadwalAdmin::nonaktifkan');
    $routes->post('delete', 'JadwalAdmin::delete');
});

// Admin - Penilaian Bulanan
$routes->group('admin/penilaian', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('/', 'PenilaianAdmin::index');
    $routes->get('final', 'PenilaianAdmin::finalList');
    $routes->get('detail/(:num)', 'PenilaianAdmin::detail/$1');
    $routes->post('finalisasi/(:num)', 'PenilaianAdmin::finalisasi/$1');
});

// =============== ROUTES PENDAFTARAN PUBLIC ===============
$routes->get('/pendaftaran', 'Pendaftaran::index');
$routes->post('/pendaftaran/submit', 'Pendaftaran::submit');
$routes->get('/pendaftaran/sukses', 'Pendaftaran::sukses');

// =============== ROUTES PESERTA ===============
// Login Peserta
$routes->get('/peserta/login', 'Peserta\LoginPeserta::index');
$routes->post('/peserta/login/proses', 'Peserta\LoginPeserta::prosesLogin');
$routes->get('/peserta/logout', 'Peserta\LoginPeserta::logout');

// Peserta - Dashboard (dengan filter untuk cek masa paket)
$routes->get('/peserta', 'Peserta\DashboardPeserta::index', ['filter' => 'peserta']);
$routes->get('/peserta/dashboard', 'Peserta\DashboardPeserta::index', ['filter' => 'peserta']);

// Peserta - Paket (dengan filter)
$routes->group('peserta/paket', ['namespace' => 'App\Controllers\Peserta', 'filter' => 'peserta'], function ($routes) {
    $routes->get('/', 'PaketPeserta::index');
    $routes->get('getData', 'PaketPeserta::getData');
    $routes->post('getFormPilih', 'PaketPeserta::getFormPilih');
    $routes->post('prosesPilih', 'PaketPeserta::prosesPilih');
});

// Peserta - Transaksi (dengan filter)
$routes->group('peserta/transaksi', ['namespace' => 'App\Controllers\Peserta', 'filter' => 'peserta'], function ($routes) {
    $routes->get('/', 'TransaksiPeserta::index');
    $routes->get('bayar/(:num)', 'TransaksiPeserta::bayar/$1');
    $routes->post('uploadBukti/(:num)', 'TransaksiPeserta::uploadBukti/$1');
    $routes->get('detail/(:num)', 'TransaksiPeserta::detail/$1');
});

// Peserta - Rekap Absensi Harian (read-only)
$routes->group('peserta/absensi', ['namespace' => 'App\Controllers\Peserta', 'filter' => 'peserta'], function ($routes) {
    $routes->get('/', 'AbsensiPeserta::index');
});

// Peserta - Penilaian Bulanan Final (read-only)
$routes->group('peserta/penilaian', ['namespace' => 'App\Controllers\Peserta', 'filter' => 'peserta'], function ($routes) {
    $routes->get('/', 'PenilaianPeserta::index');
    $routes->get('detail/(:num)', 'PenilaianPeserta::detail/$1');
});

// Peserta - Profil (dengan filter)
$routes->group('peserta/profil', ['namespace' => 'App\Controllers\Peserta', 'filter' => 'peserta'], function ($routes) {
    $routes->get('/', 'ProfilPeserta::index');
    $routes->post('update', 'ProfilPeserta::update');
    $routes->post('updatePassword', 'ProfilPeserta::updatePassword');
    $routes->post('updateFoto', 'ProfilPeserta::updateFoto');
});

// =============== ROUTES INSTRUKTUR ===============
// Instruktur - Dashboard
$routes->get('/instruktur/dashboard', 'Instruktur\Dashboard::index', ['filter' => 'instruktur']);

// Instruktur - Adopsi Peserta
$routes->group('instruktur/adopsi-peserta', ['namespace' => 'App\Controllers\Instruktur', 'filter' => 'instruktur'], function ($routes) {
    $routes->get('/', 'AdopsiPeserta::index');
    $routes->get('getData', 'AdopsiPeserta::getData');
    $routes->post('formAdopsi', 'AdopsiPeserta::formAdopsi');
    $routes->post('prosesAdopsi', 'AdopsiPeserta::prosesAdopsi');
    $routes->get('peserta-saya', 'AdopsiPeserta::pesertaSaya');
    $routes->get('getDataPesertaSaya', 'AdopsiPeserta::getDataPesertaSaya');
});

// Instruktur - Absensi
$routes->group('instruktur/absensi', ['namespace' => 'App\Controllers\Instruktur', 'filter' => 'instruktur'], function ($routes) {
    $routes->get('/', 'Absensi::index');
    $routes->get('input/(:num)', 'Absensi::input/$1');
    $routes->post('simpan', 'Absensi::simpan');
    $routes->get('rekap/(:num)', 'Absensi::rekap/$1');
    $routes->get('riwayat/(:num)', 'Absensi::riwayat/$1');
    $routes->post('uploadLampiran', 'Absensi::uploadLampiran');
});

// Instruktur - Penilaian
$routes->group('instruktur/penilaian', ['namespace' => 'App\Controllers\Instruktur', 'filter' => 'instruktur'], function ($routes) {
    $routes->get('/', 'Penilaian::index');
    $routes->get('pilih-periode/(:num)', 'Penilaian::pilihPeriode/$1');
    $routes->get('input/(:num)', 'Penilaian::input/$1');
    $routes->post('simpan', 'Penilaian::simpan');
    $routes->post('hitung-nilai', 'Penilaian::hitungNilai');
    $routes->get('detail/(:num)', 'Penilaian::detail/$1');
    $routes->post('finalisasi/(:num)', 'Penilaian::finalisasi/$1');
    $routes->get('statistik/(:num)', 'Penilaian::statistik/$1');
    $routes->post('uploadModul', 'Penilaian::uploadModul');
});

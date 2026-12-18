<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ─── AUTH ─────────────────────────────────────────────────────────────────────
$routes->get('/',          'Auth::index');
$routes->get('/login',     'Auth::index');
$routes->post('/login',    'Auth::login');
$routes->post('/logout',   'Auth::logout');

// ─── DASHBOARD ────────────────────────────────────────────────────────────────
$routes->get('/dashboard/super-admin',  'Dashboard::superAdmin',  ['filter' => 'role:super_admin']);
$routes->get('/dashboard/admin',        'Dashboard::admin',       ['filter' => 'role:admin']);
$routes->get('/dashboard/kepala',       'Dashboard::kepala',      ['filter' => 'role:kepala']);

// ─── PEGAWAI ──────────────────────────────────────────────────────────────────
$routes->get('/pegawai/profil',                   'Pegawai::profil',      ['filter' => 'auth']);
$routes->get('/pegawai/profil/(:segment)',        'Pegawai::profil/$1',   ['filter' => 'auth']);
$routes->get('/pegawai/tambah',                   'Pegawai::tambah',      ['filter' => 'role:super_admin']);
$routes->post('/pegawai/tambah',                  'Pegawai::simpan',      ['filter' => 'role:super_admin']);
$routes->get('/pegawai/edit/(:segment)',           'Pegawai::edit/$1',     ['filter' => 'role:super_admin,admin']);
$routes->post('/pegawai/edit/(:segment)',          'Pegawai::update/$1',   ['filter' => 'role:super_admin,admin']);
$routes->post('/pegawai/hapus/(:segment)',         'Pegawai::hapus/$1',    ['filter' => 'role:super_admin,admin']);
$routes->post('/pegawai/upload-sk/(:segment)',     'Pegawai::uploadSk/$1', ['filter' => 'role:super_admin,admin,kepala,pegawai']);

// ─── USER ─────────────────────────────────────────────────────────────────────
$routes->get('/user/tambah',                    'User::tambah',             ['filter' => 'role:super_admin']);
$routes->post('/user/tambah',                   'User::simpan',             ['filter' => 'role:super_admin']);
$routes->post('/user/hash-all',                 'User::hashAll',            ['filter' => 'role:super_admin']);
$routes->post('/user/reset-all-nip',            'User::resetAllToNip',      ['filter' => 'role:super_admin']);
$routes->get('/user/edit-password/(:segment)',  'User::editPassword/$1',    ['filter' => 'auth']);
$routes->post('/user/edit-password/(:segment)', 'User::updatePassword/$1',  ['filter' => 'auth']);

// ─── DIKLAT ───────────────────────────────────────────────────────────────────
$routes->get('/diklat/(:segment)',                        'Diklat::index/$1',            ['filter' => 'auth']);
$routes->get('/diklat/tambah/(:segment)',                  'Diklat::tambah/$1',           ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->post('/diklat/simpan/(:segment)',                 'Diklat::simpan/$1',           ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->get('/diklat/edit/(:segment)/(:num)',             'Diklat::edit/$1/$2',          ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->post('/diklat/update/(:segment)/(:num)',          'Diklat::update/$1/$2',        ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->post('/diklat/upload-sertifikat/(:segment)/(:num)', 'Diklat::uploadSertifikat/$1/$2', ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->post('/diklat/hapus/(:segment)/(:num)',           'Diklat::hapus/$1/$2',         ['filter' => 'role:super_admin,admin,kepala,pegawai']);

// ─── PENGHARGAAN ──────────────────────────────────────────────────────────────
$routes->get('/penghargaan/(:segment)',               'Penghargaan::index/$1',     ['filter' => 'auth']);
$routes->get('/penghargaan/tambah/(:segment)',         'Penghargaan::tambah/$1',    ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->post('/penghargaan/simpan/(:segment)',        'Penghargaan::simpan/$1',    ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->get('/penghargaan/edit/(:segment)/(:num)',    'Penghargaan::edit/$1/$2',   ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->post('/penghargaan/update/(:segment)/(:num)', 'Penghargaan::update/$1/$2', ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->post('/penghargaan/hapus/(:segment)/(:num)',  'Penghargaan::hapus/$1/$2',  ['filter' => 'role:super_admin,admin,kepala,pegawai']);

// ─── ABK ──────────────────────────────────────────────────────────────────────
$routes->get('/abk/(:segment)',             'Abk::index/$1',     ['filter' => 'auth']);
$routes->post('/abk/simpan/(:segment)',     'Abk::simpan/$1',    ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->post('/abk/simpan-ptp/(:segment)',   'Abk::simpanPtp/$1',   ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->post('/abk/simpan-tabel/(:segment)', 'Abk::simpanTabel/$1', ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->post('/abk/update/(:segment)',     'Abk::update/$1',    ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->post('/abk/hapus/(:segment)/(:num)', 'Abk::hapus/$1/$2', ['filter' => 'role:super_admin,admin,kepala,pegawai']);

// ─── TNA ──────────────────────────────────────────────────────────────────────
$routes->get('/tna/rekap',                           'Tna::rekap',             ['filter' => 'role:super_admin,admin,kepala']);
$routes->post('/tna/simpan-matriks/(:segment)',       'Tna::simpanMatriks/$1',  ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->get('/tna/(:segment)',                      'Tna::index/$1',          ['filter' => 'auth']);
$routes->post('/tna/simpan/(:segment)',               'Tna::simpan/$1',         ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->post('/tna/update/(:segment)',               'Tna::update/$1',         ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->post('/tna/hapus/(:segment)/(:num)',         'Tna::hapus/$1/$2',       ['filter' => 'role:super_admin,admin,kepala,pegawai']);
$routes->post('/tna/persetujuan/(:segment)/(:num)',   'Tna::persetujuan/$1/$2', ['filter' => 'role:super_admin,admin']);

// ─── SURAT PERNYATAAN TERLAMBAT HADIR & LUPA MENGISI DAFTAR HADIR — KHUSUS SUPER ADMIN ──
$routes->get('/surat-kehadiran',                     'SuratKehadiran::index',       ['filter' => 'role:super_admin']);
$routes->get('/surat-kehadiran/(:segment)',          'SuratKehadiran::index/$1',    ['filter' => 'role:super_admin']);
$routes->post('/surat-kehadiran/download/(:segment)','SuratKehadiran::download/$1', ['filter' => 'role:super_admin']);

// ─── SURAT CUTI ASN (PAKET 3 HALAMAN WORD) — KHUSUS SUPER ADMIN ──────────────────────
$routes->get('/surat-cuti',                          'SuratCuti::index',            ['filter' => 'role:super_admin']);
$routes->get('/surat-cuti/(:segment)',               'SuratCuti::index/$1',         ['filter' => 'role:super_admin']);
$routes->post('/surat-cuti/download/(:segment)',     'SuratCuti::download/$1',      ['filter' => 'role:super_admin']);

// ─── MANAJEMEN KEGIATAN, JADWAL & REKAP PENUGASAN SDM BGTK 2026 ──────────────
$routes->get('/kegiatan',                         'Penugasan::index',             ['filter' => 'role:super_admin,admin']);
$routes->get('/kegiatan/rincian/(:num)',          'Penugasan::rincianKegiatan/$1',['filter' => 'role:super_admin,admin']);
$routes->post('/kegiatan/simpan',                 'Penugasan::simpan',            ['filter' => 'role:super_admin,admin']);
$routes->post('/kegiatan/update',                 'Penugasan::update',            ['filter' => 'role:super_admin,admin']);
$routes->post('/kegiatan/hapus/(:num)',           'Penugasan::hapus/$1',          ['filter' => 'role:super_admin,admin']);

$routes->post('/kegiatan/penugasan/simpan',       'Penugasan::simpanPenugasan',   ['filter' => 'role:super_admin,admin']);
$routes->post('/kegiatan/penugasan/update',       'Penugasan::updatePenugasan',   ['filter' => 'role:super_admin,admin']);
$routes->post('/kegiatan/penugasan/hapus/(:num)', 'Penugasan::hapusPenugasan/$1', ['filter' => 'role:super_admin,admin']);
$routes->post('/kegiatan/penugasan/bulk',         'Penugasan::plotBulk',          ['filter' => 'role:super_admin,admin']);

$routes->get('/jadwal-penugasan',                    'Penugasan::jadwal',            ['filter' => 'role:super_admin,admin']);
$routes->get('/jadwal-penugasan/cuti/list',          'Penugasan::listCuti',          ['filter' => 'role:super_admin,admin,kepala']);
$routes->post('/jadwal-penugasan/cuti/simpan',       'Penugasan::simpanCuti',        ['filter' => 'role:super_admin,admin']);
$routes->post('/jadwal-penugasan/cuti/hapus/(:num)', 'Penugasan::hapusCuti/$1',      ['filter' => 'role:super_admin,admin']);
$routes->get('/rekap-penugasan',                     'Penugasan::rekap',             ['filter' => 'role:super_admin,admin']);
$routes->get('/rekap-penugasan/detail/(:any)',       'Penugasan::detailPegawai/$1',  ['filter' => 'auth']);
$routes->get('/rekap-cuti',                          'Penugasan::rekapCuti',         ['filter' => 'role:super_admin,admin']);
$routes->post('/rekap-cuti/simpan-saldo',            'Penugasan::simpanSaldoCuti',   ['filter' => 'role:super_admin,admin']);
$routes->post('/rekap-cuti/simpan-libur',            'Penugasan::simpanHariLibur',   ['filter' => 'role:super_admin,admin']);
$routes->post('/rekap-cuti/hapus-libur/(:num)',      'Penugasan::hapusHariLibur/$1', ['filter' => 'role:super_admin,admin']);
$routes->post('/rekap-cuti/tarik-libur-api',         'Penugasan::tarikLiburApi',     ['filter' => 'role:super_admin,admin']);

// ─── PENYUSUN DRAFT SURAT TUGAS (SPT) & SURAT KEPUTUSAN (SK) — KHUSUS SUPER ADMIN ──
$routes->get('/draft-surat',                            'DraftSurat::index',              ['filter' => 'role:super_admin']);
$routes->get('/draft-surat/buat',                       'DraftSurat::buat',               ['filter' => 'role:super_admin']);
$routes->get('/draft-surat/buat-sk',                    'DraftSurat::buatSk',             ['filter' => 'role:super_admin']);
$routes->get('/draft-surat/edit/(:num)',                'DraftSurat::edit/$1',            ['filter' => 'role:super_admin']);
$routes->get('/draft-surat/tarik-kegiatan/(:num)',      'DraftSurat::tarikKegiatan/$1',   ['filter' => 'role:super_admin']);
$routes->get('/draft-surat/tarik-kegiatan-sk/(:num)',   'DraftSurat::tarikKegiatanSk/$1', ['filter' => 'role:super_admin']);
$routes->post('/draft-surat/simpan',                    'DraftSurat::simpan',             ['filter' => 'role:super_admin']);
$routes->post('/draft-surat/download-preview',          'DraftSurat::downloadPreview',    ['filter' => 'role:super_admin']);
$routes->get('/draft-surat/download/(:num)',            'DraftSurat::download/$1',        ['filter' => 'role:super_admin']);
$routes->post('/draft-surat/duplikat/(:num)',           'DraftSurat::duplikat/$1',        ['filter' => 'role:super_admin']);
$routes->post('/draft-surat/hapus/(:num)',              'DraftSurat::hapus/$1',           ['filter' => 'role:super_admin']);

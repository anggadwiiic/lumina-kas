<?php
defined('BASEPATH') or exit('No direct script access allowed');

$route['default_controller'] = 'Auth';
$route['404_override'] = 'Errors/not_found';
$route['translate_uri_dashes'] = FALSE;

$route['(?i:login)'] = 'Auth';
$route['(?i:logout)'] = 'Auth/logout';
$route['(?i:home|dashboard)'] = 'Dashboard';

$route['(?i:transaksi)/(tambah|simpan|batalkan|perlengkapan_info)'] = 'Transaksi/$1';
$route['(?i:transaksi)'] = 'Transaksi';
$route['(?i:jurnal)'] = 'Jurnal';

$route['(?i:operasional)/(simpan_perlengkapan|perlengkapan_form|simpan_kas_bank|kas_bank_form|simpan_aset_tetap)'] = 'Operasional/$1';
$route['(?i:operasional)/(perlengkapan_form|kas_bank_form|hapus_kas_bank|aset_tetap_form)/(:num)'] = 'Operasional/$1/$2';
$route['(?i:kasbank)'] = 'Operasional/kas_bank';
$route['(?i:piutangutang)'] = 'Operasional/piutang_utang';
$route['(?i:perlengkapan)'] = 'Operasional/perlengkapan';
$route['(?i:asettetap)'] = 'Operasional/aset_tetap';
$route['(?i:penyusutan)'] = 'Operasional/penyusutan';
$route['KategoriAset'] = 'Operasional/kategori_aset';

$route['(?i:master)/(kode_akun_form|kode_bantu_form|simpan_akun|simpan_bantu)'] = 'Master/$1';
$route['(?i:master)/(kode_akun_form|kode_bantu_form)/(:num)'] = 'Master/$1/$2';
$route['(?i:kodeakun)'] = 'Master/kode_akun';
$route['(?i:kodebantu)'] = 'Master/kode_bantu';
$route['(?i:saldoawal)'] = 'Master/saldo_awal';

$route['(?i:laporan)/(simpan_anggaran|hapus_anggaran|anggaran_form)'] = 'Laporan/$1';
$route['(?i:laporan)/(anggaran_form)/(:num)'] = 'Laporan/$1/$2';
$route['(?i:bukubesar)'] = 'Laporan/buku_besar';
$route['(?i:bukubesarpembantu)'] = 'Laporan/buku_besar_pembantu';
$route['(?i:neracasaldo)'] = 'Laporan/neraca_saldo';
$route['(?i:neracalajur)'] = 'Laporan/neraca_lajur';
$route['(?i:labarugi)'] = 'Laporan/laba_rugi';
$route['(?i:neraca)'] = 'Laporan/neraca';
$route['(?i:analisisproyek)'] = 'Laporan/analisis_proyek';
$route['(?i:anggaran)'] = 'Laporan/anggaran';

$route['(?i:kontrolaudit)'] = 'Sistem/kontrol_audit';
$route['(?i:pengaturan)'] = 'Sistem/pengaturan';
$route['(?i:users)/(form|simpan)'] = 'Users/$1';
$route['(?i:users)/(form)/(:num)'] = 'Users/$1/$2';
$route['(?i:users)'] = 'Users';

<?php

/**
 * Sidebar navigasi dan topbar aplikasi LUMINA.
 * Menu dikelompokkan mengikuti alur sheet Excel LUMINA dan disaring otomatis berdasarkan RBAC user aktif.
 */
$lumina_menu_groups = array(
  array(
    'label' => 'Utama',
    'items' => array(
      array('modul' => 'home', 'nama' => 'Home', 'link' => 'Dashboard', 'icon' => 'ni-tv-2'),
    ),
  ),
  array(
    'label' => 'Master',
    'items' => array(
      array('modul' => 'kode_akun', 'nama' => 'Kode Akun', 'link' => 'KodeAkun', 'icon' => 'ni-bullet-list-67'),
      array('modul' => 'kode_bantu', 'nama' => 'Kode Bantu', 'link' => 'KodeBantu', 'icon' => 'ni-badge'),
    ),
  ),
  array(
    'label' => 'Operasional',
    'items' => array(
      array('modul' => 'input_transaksi', 'nama' => 'Riwayat Transaksi', 'link' => 'Transaksi', 'icon' => 'ni-bullet-list-67'),
      array(
        'modul' => 'input_transaksi',
        'nama' => 'Input Transaksi',
        'link' => 'Transaksi/tambah',
        'icon' => 'ni-fat-add',
        'children' => array(
          array('nama' => 'Pendapatan & Piutang', 'link' => 'Transaksi/tambah?kategori=pendapatan', 'aksi' => 'tambah', 'key' => 'pendapatan'),
          array('nama' => 'Biaya & Utang', 'link' => 'Transaksi/tambah?kategori=biaya', 'aksi' => 'tambah', 'key' => 'biaya'),
          array('nama' => 'Perlengkapan & Aset Tetap', 'link' => 'Transaksi/tambah?kategori=aset', 'aksi' => 'tambah', 'key' => 'aset'),
          array('nama' => 'Penyesuaian & Transfer Kas', 'link' => 'Transaksi/tambah?kategori=penyesuaian', 'aksi' => 'tambah', 'key' => 'penyesuaian'),
          array('nama' => 'Modal, Prive & Koreksi', 'link' => 'Transaksi/tambah?kategori=modal', 'aksi' => 'tambah', 'key' => 'modal'),
        ),
      ),
      array('modul' => 'jurnal_umum', 'nama' => 'Jurnal Umum', 'link' => 'Jurnal', 'icon' => 'ni-collection'),
      array('modul' => 'kas_bank', 'nama' => 'Kas & Bank', 'link' => 'KasBank', 'icon' => 'ni-money-coins'),
      array('modul' => 'piutang_utang', 'nama' => 'Piutang & Utang', 'link' => 'PiutangUtang', 'icon' => 'ni-credit-card'),
      array('modul' => 'perlengkapan', 'nama' => 'Perlengkapan', 'link' => 'Perlengkapan', 'icon' => 'ni-box-2'),
      array('modul' => 'kategori_aset', 'nama' => 'Kategori Aset', 'link' => 'KategoriAset', 'icon' => 'ni-tag'),
      array('modul' => 'daftar_aset_tetap', 'nama' => 'Daftar Aset Tetap', 'link' => 'AsetTetap', 'icon' => 'ni-building'),
      array('modul' => 'penyusutan', 'nama' => 'Penyusutan', 'link' => 'Penyusutan', 'icon' => 'ni-chart-bar-32'),
    ),
  ),

  array(
    'label' => 'Laporan',
    'items' => array(
      array('modul' => 'buku_besar', 'nama' => 'Buku Besar', 'link' => 'BukuBesar', 'icon' => 'ni-book-bookmark'),
      array('modul' => 'buku_besar_pembantu', 'nama' => 'Buku Besar Pembantu', 'link' => 'BukuBesarPembantu', 'icon' => 'ni-single-copy-04'),
      array('modul' => 'neraca_saldo', 'nama' => 'Neraca Saldo', 'link' => 'NeracaSaldo', 'icon' => 'ni-align-left-2'),
      array('modul' => 'neraca_lajur', 'nama' => 'Neraca Lajur', 'link' => 'NeracaLajur', 'icon' => 'ni-ungroup'),
      array('modul' => 'laba_rugi', 'nama' => 'Laba Rugi', 'link' => 'LabaRugi', 'icon' => 'ni-chart-pie-35'),
      array('modul' => 'neraca', 'nama' => 'Neraca', 'link' => 'Neraca', 'icon' => 'ni-paper-diploma'),
      array('modul' => 'analisis_proyek', 'nama' => 'Analisis Proyek', 'link' => 'AnalisisProyek', 'icon' => 'ni-briefcase-24'),
      array('modul' => 'anggaran', 'nama' => 'Anggaran', 'link' => 'Anggaran', 'icon' => 'ni-calendar-grid-58'),
    ),
  ),
  array(
    'label' => 'Sistem',
    'items' => array(
      array('modul' => 'kontrol_audit', 'nama' => 'Kontrol & Audit', 'link' => 'KontrolAudit', 'icon' => 'ni-check-bold'),
      array('modul' => 'pengaturan', 'nama' => 'Pengaturan', 'link' => 'Pengaturan', 'icon' => 'ni-settings-gear-65'),
      array('modul' => 'manajemen_user', 'nama' => 'Manajemen User', 'link' => 'Users', 'icon' => 'ni-circle-08'),
    ),
  ),
);
$seg1 = strtolower((string) $this->uri->segment(1));
$seg2 = strtolower((string) $this->uri->segment(2));
$active_link = $seg1;
if ($seg1 === '' || $seg1 === 'home') {
  $active_link = 'dashboard';
} elseif ($seg1 === 'operasional' && strpos($seg2, 'perlengkapan') === 0) {
  $active_link = 'perlengkapan';
} elseif ($seg1 === 'laporan' && strpos($seg2, 'anggaran') === 0) {
  $active_link = 'anggaran';
} elseif ($seg1 === 'master' && strpos($seg2, 'kode_akun') === 0) {
  $active_link = 'kodeakun';
} elseif ($seg1 === 'master' && strpos($seg2, 'kode_bantu') === 0) {
  $active_link = 'kodebantu';
} elseif ($seg1 === 'transaksi' && $seg2 !== '' && $seg2 !== 'index') {
  $active_link = 'transaksi/' . $seg2;
}
$trx_kat = trim((string) $this->input->get('kategori'));
$is_trx_route = ($seg1 === 'transaksi');
?>
<aside class="lumina-sidebar" id="sidenav-main" aria-label="Menu Samping">
  <div class="lumina-sidebar-header">
    <a class="lumina-brand" href="<?= site_url('Dashboard') ?>" title="<?= html_escape(SITE_URL) ?>">
      <span class="lumina-brand-mark" aria-hidden="true">L</span>
      <span class="lumina-brand-text"><?= SHORT_SITE_URL ?></span>
    </a>
    <button type="button" class="btn btn-link p-0 d-none d-xl-inline-flex" id="lumina-sidebar-desktop-toggle" aria-label="Perkecil atau perluas menu samping" aria-expanded="true" title="Perkecil / Perluas Menu">
      <i class="fas fa-chevron-left" aria-hidden="true"></i>
    </button>
    <button type="button" class="btn btn-link p-2 d-xl-none" id="lumina-sidebar-close" aria-label="Tutup menu samping">
      <i class="fas fa-times text-dark"></i>
    </button>
  </div>

  <div class="lumina-sidebar-scroll">
    <?php foreach ($lumina_menu_groups as $group): ?>
      <?php
      $visible_items = array();
      foreach ($group['items'] as $item) {
        if (rbac_can($item['modul'], 'lihat')) {
          $visible_items[] = $item;
        }
      }
      if (empty($visible_items)) {
        continue;
      }
      ?>
      <div class="lumina-sidebar-group">
        <div class="lumina-sidebar-heading"><?= html_escape($group['label']) ?></div>
        <ul class="lumina-sidebar-list">
          <?php foreach ($visible_items as $item): ?>
            <?php if (! empty($item['children'])): ?>
              <?php
                $visible_children = array();
                foreach ($item['children'] as $child) {
                  $req_aksi = isset($child['aksi']) ? $child['aksi'] : 'lihat';
                  if (rbac_can($item['modul'], $req_aksi)) {
                    $visible_children[] = $child;
                  }
                }
                if (empty($visible_children)) {
                  continue;
                }
                $acc_open = ($is_trx_route && $seg2 === 'tambah');
                $acc_id = 'lumina-submenu-' . preg_replace('/[^a-z0-9_-]/i', '', $item['modul']);
              ?>
              <li class="lumina-sidebar-item">
                <button type="button"
                  class="lumina-sidebar-link lumina-sidebar-acc-btn <?= $acc_open ? 'is-parent-active' : '' ?>"
                  data-toggle="collapse"
                  data-target="#<?= html_escape($acc_id) ?>"
                  data-lumina-tip="<?= html_escape($item['nama']) ?>"
                  aria-expanded="<?= $acc_open ? 'true' : 'false' ?>"
                  aria-controls="<?= html_escape($acc_id) ?>">
                  <i class="ni <?= $item['icon'] ?>" aria-hidden="true"></i>
                  <span class="lumina-sidebar-text"><?= html_escape($item['nama']) ?></span>
                  <i class="fas fa-chevron-right lumina-sidebar-acc-chevron" aria-hidden="true"></i>
                </button>
                <div id="<?= html_escape($acc_id) ?>" class="collapse lumina-sidebar-submenu <?= $acc_open ? 'show' : '' ?>">
                  <ul class="lumina-sidebar-sublist">
                    <?php foreach ($visible_children as $child): ?>
                      <?php
                        $c_key = isset($child['key']) ? $child['key'] : '';
                        $c_active = false;
                        if ($is_trx_route) {
                          if ($c_key === 'riwayat' && ($seg2 === '' || $seg2 === 'index')) {
                            $c_active = true;
                          } elseif ($seg2 === 'tambah' && $trx_kat === $c_key) {
                            $c_active = true;
                          }
                        }
                      ?>
                      <li class="lumina-sidebar-subitem">
                        <a class="lumina-sidebar-sublink <?= $c_active ? 'active' : '' ?>"
                          href="<?= site_url($child['link']) ?>"
                          aria-current="<?= $c_active ? 'page' : 'false' ?>">
                          <span><?= html_escape($child['nama']) ?></span>
                        </a>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              </li>
            <?php else: ?>
              <?php $is_active = ($active_link === strtolower($item['link'])); ?>
              <li class="lumina-sidebar-item">
                <a class="lumina-sidebar-link <?= $is_active ? 'active' : '' ?>"
                  href="<?= site_url($item['link']) ?>"
                  data-lumina-tip="<?= html_escape($item['nama']) ?>"
                  aria-current="<?= $is_active ? 'page' : 'false' ?>">
                  <i class="ni <?= $item['icon'] ?>" aria-hidden="true"></i>
                  <span class="lumina-sidebar-text"><?= html_escape($item['nama']) ?></span>
                </a>
              </li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>
</aside>

<div class="main-content" id="panel">
  <nav class="navbar navbar-top navbar-expand navbar-light bg-white border-bottom" aria-label="Menu Atas">
    <div class="container-fluid">
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <button type="button" class="btn btn-link p-2 mr-2 d-xl-none" id="lumina-sidebar-toggle" aria-label="Buka atau tutup menu samping" title="Buka / Tutup Menu">
          <i class="fas fa-bars" style="color: #1e293b; font-size: 1.1rem;"></i>
        </button>
        <span class="d-none d-md-inline" style="font-size: 0.875rem; font-weight: 600; color: #475569;"><?= html_escape(SITE_URL) ?></span>
        <ul class="navbar-nav align-items-center ml-auto">
          <li class="nav-item dropdown">
            <a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <div class="media align-items-center">
                <span class="avatar avatar-sm rounded-circle text-white font-weight-bold" style="background-color: #324cdd;">
                  <?= strtoupper(substr((string) $this->session->userdata('nama_lengkap'), 0, 1)) ?>
                </span>
                <div class="media-body ml-2 d-none d-lg-block">
                  <span class="mb-0 text-sm font-weight-bold" style="color: #0f172a;"><?= html_escape($this->session->userdata('nama_lengkap')) ?></span>
                  <small class="d-block" style="line-height: 1.2; color: #475569;"><?= html_escape($this->session->userdata('nama_role')) ?></small>
                </div>
              </div>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
              <div class="dropdown-header noti-title">
                <h6 class="text-overflow m-0">Akun Aktif</h6>
              </div>
              <?php if (rbac_can('pengaturan', 'lihat')): ?>
                <a href="<?= site_url('Pengaturan') ?>" class="dropdown-item">
                  <i class="ni ni-settings-gear-65"></i>
                  <span>Pengaturan</span>
                </a>
              <?php endif; ?>
              <div class="dropdown-divider"></div>
              <a href="<?= site_url('Auth/logout') ?>" class="dropdown-item text-danger">
                <i class="ni ni-user-run"></i>
                <span>Keluar</span>
              </a>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </nav>
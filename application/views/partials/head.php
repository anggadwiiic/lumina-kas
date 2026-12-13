<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="LUMINA - Sistem Informasi Akuntansi dan Arus Kas UMKM">
  <meta name="author" content="LUMINA">
  <title><?= html_escape(SHORT_SITE_URL . ' | ' . $title) ?></title>
  <link rel="icon" href="<?= site_url('assets/assets/img/brand/favicon.ico') ?>" type="image/png">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700">
  <link rel="stylesheet" href="<?= site_url('assets/assets/vendor/nucleo/css/nucleo.css') ?>" type="text/css">
  <link rel="stylesheet" href="<?= site_url('assets/assets/vendor/jquery.scrollbar/jquery.scrollbar.css') ?>" type="text/css">
  <link rel="stylesheet" href="<?= site_url('assets/assets/vendor/@fortawesome/fontawesome-free/css/all.min.css') ?>" type="text/css">
  <link rel="stylesheet" href="<?= site_url('assets/assets/vendor/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>">
  <link rel="stylesheet" href="<?= site_url('assets/assets/vendor/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>">
  <link rel="stylesheet" href="<?= site_url('assets/assets/vendor/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>">
  <link rel="stylesheet" href="<?= site_url('assets/assets/vendor/datatables.net-select-bs4/css/select.bootstrap4.min.css') ?>">
  <link rel="stylesheet" href="<?= site_url('assets/assets/vendor/animate.css/animate.min.css') ?>">
  <link rel="stylesheet" href="<?= site_url('assets/assets/vendor/chart.js/dist/Chart.min.css') ?>">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedcolumns/3.3.3/css/fixedColumns.bootstrap4.min.css">
  <link rel="stylesheet" href="<?= site_url('assets/assets/css/argon.css?v=1.1.0') ?>" type="text/css">
  <style>
    html,
    body {
      overflow-x: clip;
    }

    body {
      color: #1e293b;
      background-color: #f4f6fa;
    }

    .text-muted {
      color: #475569 !important;
    }

    .card {
      border: 1px solid #e2e8f0 !important;
      border-radius: 10px;
      box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05), 0 4px 12px rgba(15, 23, 42, 0.03) !important;
    }

    /* Sidebar navigasi LUMINA: memakai kelas terisolasi dan shadow lembut untuk memisahkan navigasi dari konten */
    #sidenav-main.lumina-sidebar {
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      width: 256px;
      z-index: 1050;
      display: flex !important;
      flex-direction: column !important;
      flex-wrap: nowrap !important;
      overflow: hidden;
      background-color: #ffffff;
      border-right: 1px solid #e2e8f0;
      box-shadow: 2px 0 14px rgba(15, 23, 42, 0.07);
      transition: width 0.22s cubic-bezier(0.4, 0, 0.2, 1), transform 0.22s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .lumina-sidebar-header {
      width: 100%;
      height: 64px;
      min-height: 64px;
      padding: 0 12px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid #e2e8f0;
      flex-shrink: 0;
    }

    /* Brand mark 32px pada padding 12+6=18px selalu tepat di tengah saat lebar sidebar menyusut ke 68px */
    .lumina-brand {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      padding: 6px;
      border-radius: 8px;
      text-decoration: none !important;
      overflow: hidden;
      white-space: nowrap;
      flex: 1 1 auto;
      min-width: 0;
      max-width: 200px;
      opacity: 1;
      transition: opacity 0.15s ease 0.08s, max-width 0.22s cubic-bezier(0.4, 0, 0.2, 1), padding 0.22s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .lumina-brand-mark {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      background-color: #324cdd;
      color: #ffffff;
      font-weight: 700;
      font-size: 1rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .lumina-brand-text {
      color: #0f172a;
      font-size: 1.08rem;
      font-weight: 700;
      letter-spacing: 0.04em;
      white-space: nowrap;
      opacity: 1;
      transition: opacity 0.22s ease;
    }

    .lumina-sidebar-scroll {
      width: 100%;
      flex: 1 1 auto;
      overflow-y: auto;
      overflow-x: hidden;
      padding: 12px 12px 36px;
    }

    .lumina-sidebar-scroll::-webkit-scrollbar {
      width: 4px;
    }

    .lumina-sidebar-scroll::-webkit-scrollbar-track {
      background: transparent;
    }

    .lumina-sidebar-scroll::-webkit-scrollbar-thumb {
      background-color: #cbd5e1;
      border-radius: 999px;
    }

    .lumina-sidebar-group+.lumina-sidebar-group {
      margin-top: 14px;
      padding-top: 12px;
      border-top: 1px solid #f1f5f9;
      transition: border-color 0.3s ease;
    }

    /* Memakai max-height + opacity agar item menu di bawahnya tidak melompat saat ditutup */
    .lumina-sidebar-heading {
      display: block;
      text-align: left;
      color: #64748b;
      font-size: 0.72rem;
      font-weight: 700;
      line-height: 1.3;
      letter-spacing: 0.05em;
      text-transform: uppercase;
      padding: 4px 12px 6px;
      margin: 0;
      max-height: 28px;
      opacity: 1;
      white-space: nowrap;
      overflow: hidden;
      transition: max-height 0.22s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.15s ease, padding 0.22s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .lumina-sidebar-list {
      list-style: none;
      margin: 0;
      padding: 0;
      width: 100%;
    }

    .lumina-sidebar-item {
      width: 100%;
      margin-bottom: 4px;
    }

    /* Ikon 20px pada padding-left 12+12=24px tepat berada di sumbu tengah 34px pada lebar 68px tanpa bergeser */
    .lumina-sidebar-link {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      gap: 12px;
      width: 100%;
      height: 42px;
      color: #334155;
      font-size: 0.875rem;
      font-weight: 500;
      line-height: 1.35;
      border-radius: 8px;
      padding: 0 12px;
      overflow: hidden;
      text-decoration: none !important;
      transition: background-color 0.16s ease, color 0.16s ease;
    }

    .lumina-sidebar-link:hover,
    .lumina-sidebar-link:focus-visible {
      background-color: #e2e8f0;
      color: #0f172a;
    }

    .lumina-sidebar-link i {
      width: 20px;
      min-width: 20px;
      text-align: center;
      font-size: 0.95rem;
      color: #475569;
      flex-shrink: 0;
      transition: color 0.16s ease;
    }

    .lumina-sidebar-link:hover i,
    .lumina-sidebar-link:focus-visible i {
      color: #0f172a;
    }

    .lumina-sidebar-link.active {
      background-color: #324cdd;
      color: #ffffff !important;
      font-weight: 600;
      box-shadow: 0 2px 6px rgba(50, 76, 221, 0.22);
    }

    .lumina-sidebar-link.active:hover,
    .lumina-sidebar-link.active:focus-visible {
      background-color: #283db8;
      color: #ffffff !important;
    }

    .lumina-sidebar-link.active i,
    .lumina-sidebar-link.active:hover i {
      color: #ffffff !important;
    }

    .lumina-sidebar-acc-btn {
      border: 0;
      background: transparent;
      cursor: pointer;
      text-align: left;
    }

    .lumina-sidebar-acc-btn:focus {
      outline: none;
      box-shadow: none;
    }

    .lumina-sidebar-acc-btn:focus-visible {
      outline: 2px solid #324cdd;
      outline-offset: 2px;
    }

    .lumina-sidebar-acc-btn.is-parent-active {
      background-color: #324cdd;
      color: #ffffff !important;
      font-weight: 600;
      box-shadow: 0 2px 6px rgba(50, 76, 221, 0.22);
    }

    .lumina-sidebar-acc-btn.is-parent-active:hover,
    .lumina-sidebar-acc-btn.is-parent-active:focus-visible {
      background-color: #283db8;
      color: #ffffff !important;
    }

    .lumina-sidebar-acc-btn.is-parent-active i,
    .lumina-sidebar-acc-btn.is-parent-active:hover i,
    .lumina-sidebar-acc-btn.is-parent-active .lumina-sidebar-acc-chevron {
      color: #ffffff !important;
    }

    .lumina-sidebar-acc-chevron {
      margin-left: auto;
      width: auto !important;
      min-width: 0 !important;
      font-size: 0.72rem !important;
      color: #64748b !important;
      transition: transform 0.2s ease, opacity 0.15s ease;
    }

    .lumina-sidebar-acc-btn[aria-expanded="true"] .lumina-sidebar-acc-chevron {
      transform: rotate(90deg);
    }

    .lumina-sidebar-sublist {
      list-style: none;
      margin: 4px 0 6px 21px;
      padding: 0 0 0 10px;
      border-left: 1px solid #e2e8f0;
    }

    .lumina-sidebar-subitem + .lumina-sidebar-subitem {
      margin-top: 2px;
    }

    .lumina-sidebar-sublink {
      display: flex;
      align-items: center;
      min-height: 36px;
      padding: 6px 10px;
      border-radius: 7px;
      font-size: 0.815rem;
      font-weight: 500;
      line-height: 1.3;
      color: #475569;
      text-decoration: none !important;
      transition: background-color 0.15s ease, color 0.15s ease;
    }

    .lumina-sidebar-sublink:hover,
    .lumina-sidebar-sublink:focus-visible {
      background-color: #e2e8f0;
      color: #0f172a;
    }

    .lumina-sidebar-sublink.active {
      background-color: #eef2ff;
      color: #324cdd !important;
      font-weight: 700;
      box-shadow: inset 2px 0 0 #324cdd;
    }

    @media (max-width: 767.98px) {
      .lumina-sidebar-sublink {
        min-height: 44px;
      }
    }

    .lumina-sidebar-text {
      display: inline-block;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      opacity: 1;
      transition: opacity 0.15s ease 0.08s;
    }

    /* Nonaktifkan transisi saat inisialisasi awal halaman agar sidebar collapsed tidak berkedip */
    body.lumina-preload #sidenav-main.lumina-sidebar,
    body.lumina-preload #sidenav-main+#panel,
    body.lumina-preload .navbar-top,
    body.lumina-preload .lumina-brand,
    body.lumina-preload .lumina-brand-text,
    body.lumina-preload .lumina-sidebar-text,
    body.lumina-preload .lumina-sidebar-heading {
      transition: none !important;
    }

    /* Header tetap menempel di atas (desktop & mobile) dengan shadow pemisah agar tombol menu selalu mudah dijangkau */
    .navbar-top {
      position: fixed !important;
      top: 0 !important;
      right: 0 !important;
      left: 0;
      z-index: 1030 !important;
      background-color: #ffffff !important;
      height: 64px;
      min-height: 64px;
      padding: 0 1rem !important;
      display: flex !important;
      align-items: center !important;
      border-bottom: 1px solid #e2e8f0 !important;
      box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06);
      transition: left 0.22s cubic-bezier(0.4, 0, 0.2, 1);
    }

    #panel {
      padding-top: 64px !important;
    }

    #lumina-sidebar-desktop-toggle {
      width: 32px;
      height: 32px;
      align-items: center;
      justify-content: center;
      border-radius: 8px;
      border: 1px solid #e2e8f0;
      background-color: #f8fafc;
      color: #475569;
      font-size: 0.78rem;
      flex-shrink: 0;
      text-decoration: none;
      transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, transform 0.25s ease;
    }

    #lumina-sidebar-desktop-toggle:hover,
    #lumina-sidebar-desktop-toggle:focus-visible {
      background-color: #f1f5f9;
      border-color: #cbd5e1;
      color: #0f172a;
    }

    #lumina-sidebar-toggle {
      width: 40px;
      height: 40px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 8px;
      color: #1e293b;
      text-decoration: none;
      transition: background-color 0.15s ease, color 0.15s ease;
    }

    #lumina-sidebar-toggle:hover,
    #lumina-sidebar-toggle:focus-visible {
      background-color: #e2e8f0;
      color: #0f172a;
    }

    @media (min-width: 1200px) {
      #sidenav-main+#panel {
        margin-left: 256px !important;
        transition: margin-left 0.22s cubic-bezier(0.4, 0, 0.2, 1);
      }

      .navbar-top {
        left: 256px;
      }

      body.lumina-sidebar-collapsed #sidenav-main.lumina-sidebar {
        width: 68px;
      }

      body.lumina-sidebar-collapsed .navbar-top {
        left: 68px;
      }

      body.lumina-sidebar-collapsed #sidenav-main+#panel {
        margin-left: 68px !important;
      }

      body.lumina-sidebar-collapsed .lumina-sidebar-header {
        justify-content: center;
        padding: 0;
      }

      body.lumina-sidebar-collapsed .lumina-brand {
        flex: 0 0 0;
        max-width: 0;
        padding: 0;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.1s ease 0s, max-width 0.22s cubic-bezier(0.4, 0, 0.2, 1), padding 0.22s cubic-bezier(0.4, 0, 0.2, 1);
      }

      body.lumina-sidebar-collapsed #lumina-sidebar-desktop-toggle i {
        transform: rotate(180deg);
      }

      body.lumina-sidebar-collapsed .lumina-sidebar-group+.lumina-sidebar-group {
        border-top-color: #e2e8f0;
      }

      body.lumina-sidebar-collapsed .lumina-sidebar-heading {
        max-height: 0;
        opacity: 0;
        padding-top: 0;
        padding-bottom: 0;
      }

      body.lumina-sidebar-collapsed .lumina-sidebar-text {
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.1s ease 0s;
      }

      body.lumina-sidebar-collapsed .lumina-sidebar-acc-chevron {
        opacity: 0;
        width: 0 !important;
        overflow: hidden;
      }

      body.lumina-sidebar-collapsed .lumina-sidebar-submenu {
        display: none !important;
      }

      body.lumina-sidebar-collapsed .lumina-sidebar-acc-btn.is-parent-active {
        background-color: #324cdd;
        color: #ffffff !important;
      }

      body.lumina-sidebar-collapsed .lumina-sidebar-acc-btn.is-parent-active i {
        color: #ffffff !important;
      }

      /* Sembunyikan bilah scrollbar visual saat mode ringkas agar pill 44x42px tidak terjepit */
      body.lumina-sidebar-collapsed .lumina-sidebar-scroll {
        scrollbar-width: none;
      }

      body.lumina-sidebar-collapsed .lumina-sidebar-scroll::-webkit-scrollbar {
        width: 0;
        display: none;
      }
    }

    @media (max-width: 1199.98px) {
      #sidenav-main.lumina-sidebar {
        transform: translateX(-100%);
      }

      #sidenav-main+#panel {
        margin-left: 0 !important;
      }

      .navbar-top {
        left: 0 !important;
        right: 0 !important;
        width: 100% !important;
      }

      body.lumina-sidebar-mobile-open #sidenav-main.lumina-sidebar {
        transform: translateX(0);
      }
    }

    @media (prefers-reduced-motion: reduce) {

      #sidenav-main.lumina-sidebar,
      #sidenav-main+#panel,
      .lumina-brand-text,
      .lumina-sidebar-text,
      .lumina-sidebar-link {
        transition: none !important;
      }
    }

    .lumina-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.45);
      z-index: 1040;
    }

    /* Kartu ringkasan Home yang dapat diklik langsung menuju bagian Neraca / Laba Rugi terkait */
    .lumina-kpi-card {
      display: block;
      text-decoration: none !important;
      border-radius: 10px;
      transition: transform 0.16s ease;
    }

    .lumina-kpi-card .card {
      box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05), 0 1px 2px rgba(15, 23, 42, 0.04) !important;
      transition: border-color 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
    }

    .lumina-kpi-card:hover,
    .lumina-kpi-card:focus-visible {
      transform: translateY(-2px);
    }

    .lumina-kpi-card:hover .card,
    .lumina-kpi-card:focus-visible .card {
      border-color: #cbd5e1 !important;
      background-color: #fafcff;
      box-shadow: 0 10px 22px rgba(15, 23, 42, 0.09), 0 2px 6px rgba(15, 23, 42, 0.05) !important;
    }

    .lumina-kpi-value {
      font-variant-numeric: tabular-nums;
      font-size: 1.45rem;
      line-height: 1.25;
      letter-spacing: -0.01em;
    }

    .lumina-kpi-arrow {
      color: #94a3b8;
      font-size: 0.75rem;
      transition: transform 0.16s ease, color 0.16s ease;
    }

    .lumina-kpi-card:hover .lumina-kpi-arrow,
    .lumina-kpi-card:focus-visible .lumina-kpi-arrow {
      color: #324cdd;
      transform: translateX(2px);
    }

    /* Penanda posisi anchor pada tabel Neraca dan Laba Rugi agar tidak tertutup topbar 64px */
    .lumina-anchor-row {
      scroll-margin-top: 84px;
    }

    .lumina-anchor-row:target td {
      background-color: #fef3c7 !important;
      transition: background-color 0.4s ease;
    }

    /* Marker visual untuk baris subtotal dan total akhir pada tabel laporan agar mudah dipindai */
    .table tr.lumina-row-subtotal td {
      background-color: #f1f5f9 !important;
      border-top: 1px solid #cbd5e1 !important;
      border-bottom: 1px solid #cbd5e1 !important;
      font-weight: 700;
      color: #0f172a;
    }

    .table tr.lumina-row-grandtotal td {
      background-color: #eef2ff !important;
      border-top: 2px solid #324cdd !important;
      border-bottom: 2px solid #324cdd !important;
      font-weight: 700;
      color: #0f172a;
    }

    .lumina-card-indigo {
      background-color: #324cdd !important;
      border-color: #283db8 !important;
    }

    .lumina-card-emerald {
      background-color: #13795b !important;
      border-color: #0f6249 !important;
    }

    .lumina-card-ocean {
      background-color: #0b69a3 !important;
      border-color: #085483 !important;
    }

    .lumina-card-terracotta {
      background-color: #b44318 !important;
      border-color: #963713 !important;
    }

    .card-stat-label {
      color: rgba(255, 255, 255, 0.92);
      letter-spacing: 0.05em;
      font-weight: 700;
    }

    .card-stat-sub {
      color: rgba(255, 255, 255, 0.9);
    }

    .card-stat-link {
      color: #ffffff;
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    .card-stat-link:hover {
      color: #e2e8f0;
    }

    .btn-primary {
      background-color: #324cdd;
      border-color: #324cdd;
      color: #ffffff;
    }

    .btn-primary:hover,
    .btn-primary:focus {
      background-color: #263cb8;
      border-color: #263cb8;
      color: #ffffff;
    }

    .form-control {
      color: #1e293b;
      border-color: #cbd5e1;
    }

    .card-body form .form-control:not(textarea) {
      height: 36px;
      border-radius: 8px;
      font-size: 0.85rem;
      color: #1e293b;
      border-color: #cbd5e1;
      box-shadow: none;
    }

    .card-body form .form-control:focus {
      border-color: #324cdd;
      box-shadow: 0 0 0 3px rgba(50, 76, 221, 0.12);
      outline: none;
    }

    .card-body form .input-group > .input-group-append > .btn {
      height: 36px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-top-right-radius: 8px;
      border-bottom-right-radius: 8px;
    }

    .form-control-label {
      color: #334155;
      font-weight: 600;
    }

    .lumina-form-subtitle {
      font-size: 0.925rem;
      font-weight: 400;
      color: #475569;
      margin: 0;
    }

    .lumina-form-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: flex-end;
      gap: 0.65rem;
      border-top: 1px solid #e2e8f0;
      padding-top: 1rem;
      margin-top: 0.5rem;
    }

    /* Dropdown single-box modern (LuminaSelect) tanpa kotak search ganda */
    .lumina-select-wrap {
      position: relative;
      width: 100%;
    }

    .lumina-select-native {
      position: absolute !important;
      opacity: 0 !important;
      pointer-events: none !important;
      width: 100% !important;
      height: 100% !important;
      top: 0;
      left: 0;
      z-index: -1;
    }

    .lumina-select-control {
      position: relative;
      display: flex;
      align-items: center;
      width: 100%;
    }

    .lumina-select-input {
      padding-right: 2.1rem !important;
      background-color: #ffffff !important;
      color: #0f172a !important;
      cursor: pointer;
      caret-color: transparent;
      user-select: none;
      text-overflow: ellipsis;
    }

    .lumina-select-wrap.is-searchable .lumina-select-input {
      cursor: text;
      caret-color: auto;
      user-select: auto;
    }

    .lumina-select-wrap.is-open .lumina-select-input {
      border-color: #324cdd !important;
      box-shadow: 0 0 0 2px rgba(50, 76, 221, 0.16);
    }

    .lumina-select-caret {
      position: absolute;
      right: 0;
      top: 0;
      width: 2.2rem;
      height: 100%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #64748b;
      font-size: 0.75rem;
      cursor: pointer;
      pointer-events: auto;
      transition: transform 0.15s ease, color 0.15s ease;
    }

    .lumina-select-wrap.is-open .lumina-select-caret i {
      transform: rotate(180deg);
      color: #324cdd;
    }

    /* Dialog konfirmasi terpadu (LuminaConfirm) mengikuti anatomi visual cue, judul, deskripsi, dan 2 tombol aksi */
    .lumina-confirm-backdrop {
      position: fixed;
      inset: 0;
      z-index: 3000;
      background-color: rgba(15, 23, 42, 0.52);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }

    .lumina-confirm-backdrop.is-open {
      display: flex;
    }

    .lumina-confirm-dialog {
      width: 100%;
      max-width: 420px;
      background-color: #ffffff;
      border-radius: 16px;
      padding: 28px 24px 24px;
      box-shadow: 0 22px 50px rgba(15, 23, 42, 0.22);
      text-align: center;
    }

    .lumina-confirm-ring {
      width: 72px;
      height: 72px;
      border-radius: 999px;
      margin: 0 auto 14px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .lumina-confirm-badge {
      width: 44px;
      height: 44px;
      border-radius: 999px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
    }

    .lumina-confirm-dialog.is-danger .lumina-confirm-ring {
      background-color: rgba(239, 68, 68, 0.08);
      border: 1px solid rgba(239, 68, 68, 0.15);
    }

    .lumina-confirm-dialog.is-danger .lumina-confirm-badge {
      background-color: rgba(239, 68, 68, 0.14);
      color: #dc2626;
    }

    .lumina-confirm-dialog.is-primary .lumina-confirm-ring {
      background-color: rgba(50, 76, 221, 0.08);
      border: 1px solid rgba(50, 76, 221, 0.15);
    }

    .lumina-confirm-dialog.is-primary .lumina-confirm-badge {
      background-color: rgba(50, 76, 221, 0.14);
      color: #324cdd;
    }

    .lumina-confirm-dialog.is-warning .lumina-confirm-ring {
      background-color: rgba(217, 119, 6, 0.09);
      border: 1px solid rgba(217, 119, 6, 0.18);
    }

    .lumina-confirm-dialog.is-warning .lumina-confirm-badge {
      background-color: rgba(217, 119, 6, 0.16);
      color: #d97706;
    }

    .lumina-confirm-title {
      font-size: 1.08rem;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 0.45rem;
    }

    .lumina-confirm-message {
      font-size: 0.875rem;
      color: #475569;
      line-height: 1.5;
      margin-bottom: 1.35rem;
    }

    .lumina-confirm-actions {
      display: flex;
      gap: 0.75rem;
    }

    .lumina-confirm-actions .btn {
      flex: 1 1 0;
      min-height: 42px;
      border-radius: 8px;
      font-weight: 600;
    }

    .lumina-select-menu {
      position: fixed;
      z-index: 2050;
      background-color: #ffffff;
      border: 1px solid #324cdd;
      border-radius: 8px;
      box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
      max-height: 280px;
      overflow-y: auto;
      padding: 4px;
      display: none;
    }

    .lumina-select-menu.is-open {
      display: block;
    }

    .lumina-select-group {
      font-size: 0.7rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: #64748b;
      padding: 8px 10px 4px;
      user-select: none;
    }

    .lumina-select-option {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 8px 10px;
      border-radius: 6px;
      font-size: 0.875rem;
      color: #1e293b;
      cursor: pointer;
      transition: background-color 0.12s ease, color 0.12s ease;
    }

    .lumina-select-option:hover,
    .lumina-select-option.is-highlighted {
      background-color: #f1f5f9;
      color: #0f172a;
    }

    .lumina-select-option.is-selected {
      background-color: #eef2ff;
      color: #283db8;
      font-weight: 600;
    }

    .lumina-select-empty {
      padding: 10px 12px;
      font-size: 0.85rem;
      color: #64748b;
      text-align: center;
    }

    /* Toolbar pencarian & filter modern di atas setiap tabel */
    .lumina-table-toolbar {
      display: flex;
      flex-direction: column;
      align-items: stretch;
      gap: 8px;
      margin-bottom: 0.85rem;
    }

    .lumina-table-search-box {
      position: relative;
      width: 100%;
    }

    @media (min-width: 992px) {
      .lumina-table-toolbar {
        flex-direction: row;
        flex-wrap: nowrap;
        align-items: center;
        justify-content: flex-start;
      }

      .lumina-table-search-box {
        flex: 1 1 200px;
        min-width: 170px;
        max-width: 260px;
        width: auto;
      }
    }

    .lumina-table-search-box i.fa-search {
      position: absolute;
      left: 0.75rem;
      top: 50%;
      transform: translateY(-50%);
      color: #64748b;
      font-size: 0.8rem;
      pointer-events: none;
    }

    .lumina-table-search-input {
      padding-left: 2.1rem !important;
      padding-right: 2rem !important;
    }

    .lumina-table-toolbar .form-control-sm {
      height: 36px !important;
      min-height: 36px;
      line-height: 1.25;
      padding: 0 0.65rem;
      border-radius: 8px;
      border: 1px solid #cbd5e1;
      font-size: 0.82rem;
      box-sizing: border-box;
    }

    .lumina-table-clear {
      position: absolute;
      right: 0.5rem;
      top: 50%;
      transform: translateY(-50%);
      border: none;
      background: transparent;
      color: #64748b;
      font-size: 0.95rem;
      line-height: 1;
      padding: 4px 6px;
      cursor: pointer;
      display: none;
    }

    .lumina-table-clear.is-visible {
      display: inline-block;
    }

    .lumina-table-filters {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 8px;
      width: 100%;
    }

    .lumina-table-filter-wrap {
      flex: 1 1 140px;
      min-width: 130px;
    }

    @media (min-width: 992px) {
      .lumina-table-filters {
        flex: 0 1 auto;
        flex-wrap: nowrap;
        width: auto;
      }

      .lumina-table-filter-wrap {
        flex: 0 0 auto;
        min-width: 140px;
      }
    }

    .lumina-table-count {
      font-size: 0.78rem;
      color: #475569;
      background-color: #f1f5f9;
      padding: 4px 10px;
      border-radius: 999px;
      white-space: nowrap;
    }

    .lumina-table-display {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      font-size: 0.8rem;
      line-height: 1;
      color: #475569;
      font-weight: 600;
      margin: 0;
    }

    .lumina-table-pagination select.lumina-table-display-select,
    .lumina-table-display-select {
      width: auto !important;
      min-width: 76px;
      max-width: 85px;
      height: 34px !important;
      min-height: 34px !important;
      max-height: 34px !important;
      line-height: 1.2;
      border-radius: 8px;
      border: 1px solid #cbd5e1;
      background-color: #ffffff;
      color: #0f172a;
      font-size: 0.8rem;
      font-weight: 600;
      padding: 0 0.5rem;
      box-sizing: border-box;
      cursor: pointer;
    }

    .lumina-table-pagination .lumina-select-wrap {
      width: 80px;
      min-width: 76px;
      max-width: 85px;
    }

    .lumina-table-pagination .lumina-select-input {
      height: 34px !important;
      min-height: 34px !important;
      max-height: 34px !important;
      padding: 0 1.75rem 0 0.65rem !important;
      font-size: 0.8rem !important;
      font-weight: 600;
      border-radius: 8px;
      line-height: 32px;
    }

    .lumina-table-pagination .lumina-select-input:focus {
      outline: none;
      border-color: #324cdd;
      box-shadow: 0 0 0 3px rgba(50, 76, 221, 0.12);
    }

    .lumina-table-pagination .lumina-select-caret {
      right: 0.55rem;
      font-size: 0.72rem;
    }

    .lumina-table-pagination {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      margin-top: 0.85rem;
      padding-top: 0.75rem;
      border-top: 1px solid #e2e8f0;
      font-size: 0.8rem;
      color: #475569;
    }

    .lumina-table-footer-left {
      display: inline-flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.65rem;
    }

    @media (max-width: 767.98px) {
      .lumina-table-pagination {
        flex-direction: column;
        align-items: stretch;
        gap: 0.65rem;
      }

      .lumina-table-footer-left {
        width: 100%;
        justify-content: space-between;
        gap: 0.5rem;
      }

      .lumina-page-btns {
        width: 100%;
        justify-content: center;
        gap: 0.25rem;
      }

      .lumina-page-btn {
        min-width: 30px;
        height: 32px;
        padding: 0 0.45rem;
        font-size: 0.78rem;
      }
    }

    .lumina-page-btns {
      display: inline-flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.3rem;
    }

    .lumina-page-btn {
      min-width: 34px;
      height: 34px;
      padding: 0 0.6rem;
      border-radius: 8px;
      border: 1px solid #cbd5e1;
      background-color: #ffffff;
      color: #334155;
      font-size: 0.8rem;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: all 0.15s ease;
    }

    .lumina-page-btn:hover:not(:disabled) {
      border-color: #324cdd;
      color: #324cdd;
      background-color: #eef2ff;
    }

    .lumina-page-btn.is-active {
      background-color: #324cdd;
      border-color: #324cdd;
      color: #ffffff;
    }

    .lumina-page-btn:disabled {
      opacity: 0.45;
      cursor: not-allowed;
    }

    /* Badge status pill modern */
    .badge {
      border-radius: 999px;
      font-weight: 700;
      letter-spacing: 0.02em;
      padding: 0.38em 0.82em;
      font-size: 0.72rem;
      line-height: 1.2;
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
    }

    .badge-success {
      background-color: #10b981;
      color: #ffffff;
    }

    .badge-danger {
      background-color: #ef4444;
      color: #ffffff;
    }

    .badge-warning {
      background-color: #f59e0b;
      color: #ffffff;
    }

    .badge-primary {
      background-color: #eef2ff;
      color: #3730a3;
      border: 1px solid #c7d2fe;
    }

    .badge-secondary {
      background-color: #f1f5f9;
      color: #334155;
      border: 1px solid #e2e8f0;
    }

    /* Tombol ikon mata & menu popup aksi tabel */
    .lumina-action-eye-btn {
      width: 36px;
      height: 36px;
      border-radius: 8px;
      border: 1px solid transparent;
      background-color: transparent;
      color: #324cdd;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .lumina-action-eye-btn:hover,
    .lumina-action-eye-btn:focus {
      background-color: #eef2ff;
      border-color: #c7d2fe;
      color: #1e3a8a;
      outline: none;
    }

    .lumina-action-popover {
      position: fixed;
      z-index: 2060;
      min-width: 176px;
      background-color: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      box-shadow: 0 14px 32px rgba(15, 23, 42, 0.16);
      padding: 6px;
      display: none;
    }

    .lumina-action-popover.is-open {
      display: block;
    }

    .lumina-action-popover-item {
      width: 100%;
      border: 0;
      background: transparent;
      border-radius: 7px;
      padding: 8px 10px;
      font-size: 0.84rem;
      font-weight: 600;
      color: #1e293b;
      text-align: left;
      display: flex;
      align-items: center;
      gap: 0.55rem;
      cursor: pointer;
      text-decoration: none !important;
      transition: background-color 0.12s ease;
    }

    .lumina-action-popover-item:hover {
      background-color: #f8fafc;
    }

    .lumina-action-popover-item.is-danger {
      color: #dc2626;
    }

    .lumina-action-popover-item.is-danger:hover {
      background-color: #fef2f2;
    }

    .lumina-action-popover-item.is-success {
      color: #059669;
    }

    .lumina-action-popover-item.is-success:hover {
      background-color: #ecfdf5;
    }

    .lumina-form-step {
      background-color: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 1rem 1rem 0.25rem;
      margin-bottom: 1rem;
    }

    .lumina-step-title {
      font-size: 0.78rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: #324cdd;
      margin-bottom: 0.75rem;
    }

    a:focus-visible,
    button:focus-visible,
    input:focus-visible,
    select:focus-visible,
    textarea:focus-visible,
    [role="button"]:focus-visible {
      outline: 2px solid #324cdd;
      outline-offset: 2px;
    }

    @media (max-width: 767.98px) {
      .btn {
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 0.9rem;
        line-height: 1.25;
      }

      .btn-block {
        display: flex;
        width: 100%;
      }

      .nav-link,
      .form-control,
      .card-body form .form-control:not(textarea),
      .card-body form .input-group > .input-group-append > .btn,
      .lumina-select-input {
        min-height: 44px;
        height: auto;
      }

      .card-body {
        padding: 1rem;
      }

      .card-body form label input[type="checkbox"],
      .card-body form .custom-control-label {
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
      }

      .lumina-form-actions {
        flex-direction: column-reverse;
        align-items: stretch;
      }

      .lumina-form-actions .btn {
        width: 100%;
      }

      .lumina-table-search-box {
        max-width: 100%;
      }

      .card>.card-header.d-flex {
        flex-direction: column;
        align-items: stretch !important;
        gap: 0.75rem !important;
        padding: 1rem 1rem 0.9rem !important;
      }

      .card>.card-header.d-flex>div:last-child {
        width: 100%;
      }

      .card>.card-header .badge-primary {
        white-space: normal;
        text-align: left;
        line-height: 1.35;
      }
    }

    /* Batasi tinggi tabel agar scrollbar horizontal selalu terlihat dan header kolom tetap menempel saat scroll */
    .table-responsive {
      max-height: 68vh;
      overflow: auto;
      -webkit-overflow-scrolling: touch;
    }

    .table-responsive::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }

    .table-responsive::-webkit-scrollbar-track {
      background-color: #f1f5f9;
      border-radius: 999px;
    }

    .table-responsive::-webkit-scrollbar-thumb {
      background-color: #cbd5e1;
      border-radius: 999px;
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
      background-color: #94a3b8;
    }

    .table-responsive .table thead {
      position: sticky;
      top: 0;
      z-index: 2;
      background-color: #f8fafc !important;
    }

    .table-responsive .table thead th,
    .table-responsive .table thead th:first-child {
      background-color: #f8fafc !important;
      box-shadow: inset 0 -1px 0 #e2e8f0;
    }

    .lumina-alert-cta,
    .alert .lumina-alert-cta {
      background-color: #ffffff !important;
      color: #0f172a !important;
      border: 1px solid rgba(15, 23, 42, 0.22) !important;
      text-decoration: none !important;
    }

    .lumina-alert-cta:hover,
    .lumina-alert-cta:focus,
    .alert .lumina-alert-cta:hover,
    .alert .lumina-alert-cta:focus {
      background-color: #0f172a !important;
      color: #ffffff !important;
      border-color: #0f172a !important;
      text-decoration: none !important;
    }

    @media print {
      @page {
        margin: 12mm;
      }

      #sidenav-main,
      .navbar-top,
      .footer,
      .no-print {
        display: none !important;
      }

      #panel {
        margin-left: 0 !important;
        padding-top: 0 !important;
      }

      .table-responsive {
        max-height: none !important;
        overflow: visible !important;
      }

      .table-responsive .table thead {
        position: static !important;
      }

      body {
        background-color: #ffffff !important;
        color: #000000 !important;
      }

      .card {
        border: none !important;
      }

      .lumina-month-card .collapse:not(.show) {
        display: block !important;
      }
    }

    .lumina-month-accordion {
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
    }

    .lumina-month-card {
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      background-color: #ffffff;
      overflow: hidden;
    }

    .lumina-month-btn {
      width: 100%;
      min-height: 48px;
      padding: 0.75rem 1rem;
      background-color: #f8fafc;
      border: 0;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.5rem 1rem;
      text-align: left;
      cursor: pointer;
      color: #0f172a;
      transition: background-color 0.15s ease;
    }

    .lumina-month-btn:hover {
      background-color: #eef2ff;
    }

    .lumina-month-btn:focus {
      outline: none;
      box-shadow: none;
    }

    .lumina-month-btn:focus-visible {
      outline: 2px solid #324cdd;
      outline-offset: -2px;
    }

    .lumina-month-title {
      display: inline-flex;
      align-items: center;
      gap: 0.6rem;
      font-size: 0.95rem;
      font-weight: 700;
      color: #0f172a;
    }

    .lumina-month-chevron {
      color: #475569;
      font-size: 0.8rem;
      transition: transform 0.2s ease;
    }

    .lumina-month-btn[aria-expanded="true"] .lumina-month-chevron {
      transform: rotate(90deg);
      color: #324cdd;
    }

    .lumina-month-meta {
      display: inline-flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.45rem;
      font-size: 0.8rem;
      color: #475569;
    }

    .lumina-month-pill {
      padding: 0.2rem 0.6rem;
      border-radius: 999px;
      background-color: #ffffff;
      border: 1px solid #cbd5e1;
      color: #334155;
      font-weight: 600;
    }

    .lumina-month-body {
      padding: 0.9rem 1rem 1rem;
      border-top: 1px solid #e2e8f0;
    }

    @media (prefers-reduced-motion: reduce) {
      .lumina-month-btn,
      .lumina-month-chevron,
      .lumina-year-chip {
        transition: none;
      }
    }

    .lumina-year-chips {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.45rem;
      margin-bottom: 1rem;
    }

    .lumina-year-label {
      font-size: 0.8rem;
      font-weight: 600;
      color: #475569;
      margin-right: 0.2rem;
    }

    .lumina-year-chip {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 38px;
      padding: 0.35rem 0.9rem;
      border-radius: 999px;
      border: 1px solid #cbd5e1;
      background-color: #ffffff;
      color: #334155;
      font-size: 0.82rem;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.15s ease;
    }

    .lumina-year-chip:hover {
      border-color: #324cdd;
      color: #324cdd;
      background-color: #eef2ff;
      text-decoration: none;
    }

    .lumina-year-chip.is-active {
      background-color: #324cdd;
      border-color: #324cdd;
      color: #ffffff;
    }

    .lumina-year-chip:focus-visible {
      outline: 2px solid #324cdd;
      outline-offset: 2px;
    }
  </style>
</head>

<body class="lumina-preload">
  <script>
    // Terapkan status sidebar tersimpan sebelum render pertama agar tidak berkedip saat pindah halaman
    (function() {
      if (window.innerWidth >= 1200 && localStorage.getItem('lumina_sidebar_state') === 'collapsed') {
        document.body.classList.add('lumina-sidebar-collapsed');
      }
    })();
  </script>
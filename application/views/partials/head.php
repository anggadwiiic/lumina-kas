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
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedcolumns/3.3.3/css/fixedColumns.bootstrap4.min.css">
  <link rel="stylesheet" href="<?= site_url('assets/assets/vendor/select2/dist/css/select2.min.css') ?>">
  <link rel="stylesheet" href="<?= site_url('assets/assets/css/argon.css?v=1.1.0') ?>" type="text/css">
  <style>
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
      transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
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
      padding: 12px 12px 24px;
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

    .lumina-sidebar-group + .lumina-sidebar-group {
      margin-top: 8px;
      padding-top: 8px;
      border-top: 1px solid #f1f5f9;
      transition: border-color 0.3s ease;
    }

    /* Memakai max-height + opacity (bukan display:none) agar item menu di bawahnya tidak melompat saat ditutup */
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
      transition: max-height 0.3s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.2s ease, padding 0.3s cubic-bezier(0.4, 0, 0.2, 1);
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

    .lumina-sidebar-text {
      display: inline-block;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      opacity: 1;
      transition: opacity 0.22s ease;
    }

    /* Header tetap menempel di atas (desktop & mobile) dengan shadow pemisah agar tombol menu selalu mudah dijangkau */
    .navbar-top {
      position: sticky;
      top: 0;
      z-index: 1030;
      background-color: #ffffff !important;
      min-height: 64px;
      padding-top: 0.5rem !important;
      padding-bottom: 0.5rem !important;
      border-bottom: 1px solid #e2e8f0 !important;
      box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06);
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
      #sidenav-main + #panel {
        margin-left: 256px !important;
        transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      }

      body.lumina-sidebar-collapsed #sidenav-main.lumina-sidebar {
        width: 68px;
      }

      body.lumina-sidebar-collapsed #sidenav-main + #panel {
        margin-left: 68px !important;
      }

      body.lumina-sidebar-collapsed .lumina-brand-text {
        opacity: 0;
      }

      body.lumina-sidebar-collapsed .lumina-sidebar-group + .lumina-sidebar-group {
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

      #sidenav-main + #panel {
        margin-left: 0 !important;
      }

      body.lumina-sidebar-mobile-open #sidenav-main.lumina-sidebar {
        transform: translateX(0);
      }
    }

    @media (prefers-reduced-motion: reduce) {
      #sidenav-main.lumina-sidebar,
      #sidenav-main + #panel,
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

    .form-control {
      color: #1e293b;
      border-color: #cbd5e1;
    }

    .form-control-label {
      color: #334155;
      font-weight: 600;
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
      .btn,
      .nav-link,
      .form-control {
        min-height: 44px;
      }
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
      }

      body {
        background-color: #ffffff !important;
        color: #000000 !important;
      }

      .card {
        border: none !important;
      }
    }
  </style>
</head>

<body>

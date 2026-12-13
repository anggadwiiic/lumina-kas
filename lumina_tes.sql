-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 13 Des 2026
-- Versi server: 8.0.30
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lumina_tes`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `anggaran`
--

CREATE TABLE `anggaran` (
  `id` int UNSIGNED NOT NULL,
  `tahun` smallint UNSIGNED NOT NULL,
  `bulan` tinyint UNSIGNED NOT NULL COMMENT '1..12',
  `akun_id` int UNSIGNED NOT NULL,
  `proyek_id` int UNSIGNED NOT NULL COMMENT 'Wajib diisi; gunakan ID Umum / Tanpa Proyek untuk anggaran umum',
  `nilai_anggaran` decimal(18,2) NOT NULL DEFAULT '0.00',
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `anggaran`
--

INSERT INTO `anggaran` (`id`, `tahun`, `bulan`, `akun_id`, `proyek_id`, `nilai_anggaran`, `keterangan`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 2026, 12, 54, 1, 1500000.00, 'Target pendapatan dokumentasi event Desember 2026', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(2, 2026, 12, 54, 5, 1000000.00, 'Target pendapatan video campaign Desember 2026', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(3, 2026, 12, 59, 6, 300000.00, 'Anggaran administrasi dan umum Desember 2026', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(4, 2026, 12, 56, 6, 1200000.00, 'Anggaran gaji & upah Desember 2026', '2026-12-01 08:00:00', '2026-12-01 08:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `daftar_aset_tetap`
--

CREATE TABLE `daftar_aset_tetap` (
  `id` int UNSIGNED NOT NULL,
  `kode_aset` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_aset` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_aset_id` int UNSIGNED NOT NULL,
  `sumber` enum('Saldo Awal','Transaksi') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Transaksi',
  `transaksi_beli_id` bigint UNSIGNED DEFAULT NULL COMMENT 'FK ke input_transaksi saat Pembelian Aset Tetap',
  `transaksi_lepas_id` bigint UNSIGNED DEFAULT NULL COMMENT 'FK ke input_transaksi saat Pelepasan Aset Tetap (untuk pelacakan & pembatalan COR)',
  `tgl_perolehan` date NOT NULL,
  `mulai_disusutkan` date NOT NULL,
  `harga_perolehan` decimal(18,2) NOT NULL,
  `umur_tahun` int NOT NULL DEFAULT '4',
  `nilai_residu` decimal(18,2) NOT NULL DEFAULT '0.00',
  `akum_awal` decimal(18,2) NOT NULL DEFAULT '0.00',
  `susut_per_bulan` decimal(18,2) NOT NULL DEFAULT '0.00',
  `akun_aset_id` int UNSIGNED NOT NULL,
  `akun_akumulasi_id` int UNSIGNED NOT NULL,
  `akun_beban_id` int UNSIGNED NOT NULL,
  `status_manual` enum('Aktif','Tidak Digunakan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `tgl_berhenti_manual` date DEFAULT NULL,
  `status_aset` enum('Aktif','Tidak Digunakan','Dijual','Dihapus') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `tgl_berhenti` date DEFAULT NULL,
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `daftar_aset_tetap`
--

INSERT INTO `daftar_aset_tetap` (`id`, `kode_aset`, `nama_aset`, `kategori_aset_id`, `sumber`, `transaksi_beli_id`, `transaksi_lepas_id`, `tgl_perolehan`, `mulai_disusutkan`, `harga_perolehan`, `umur_tahun`, `nilai_residu`, `akum_awal`, `susut_per_bulan`, `akun_aset_id`, `akun_akumulasi_id`, `akun_beban_id`, `status_manual`, `tgl_berhenti_manual`, `status_aset`, `tgl_berhenti`, `keterangan`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 'ASET-001', 'Peralatan - Kamera Sony a6000', 2, 'Saldo Awal', NULL, NULL, '2026-09-01', '2026-09-01', 5500000.00, 4, 0.00, 0.00, 114583.00, 10, 11, 60, 'Aktif', NULL, 'Aktif', NULL, NULL, '2026-11-30 15:36:28', '2026-12-07 08:07:13'),
(2, 'ASET-002', 'Baterai NP-FW50', 2, 'Saldo Awal', NULL, NULL, '2026-09-01', '2026-09-01', 1798000.00, 4, 0.00, 0.00, 37458.00, 12, 13, 61, 'Aktif', NULL, 'Aktif', NULL, NULL, '2026-11-30 15:36:28', '2026-11-30 15:36:28'),
(3, 'ASET-003', 'Tripod Kamera', 2, 'Saldo Awal', NULL, NULL, '2026-09-01', '2026-09-01', 297000.00, 4, 0.00, 0.00, 6188.00, 14, 15, 62, 'Aktif', NULL, 'Aktif', NULL, NULL, '2026-11-30 15:36:28', '2026-11-30 15:36:28'),
(4, 'ASET-004', 'USB Video Capture', 2, 'Saldo Awal', NULL, NULL, '2026-09-01', '2026-09-01', 120000.00, 4, 0.00, 0.00, 2500.00, 16, 17, 63, 'Aktif', NULL, 'Aktif', NULL, NULL, '2026-11-30 15:36:28', '2026-11-30 15:36:28'),
(5, 'ASET-005', 'Proyektor', 3, 'Saldo Awal', NULL, NULL, '2026-09-01', '2026-09-01', 1380900.00, 4, 0.00, 0.00, 28769.00, 18, 19, 64, 'Aktif', NULL, 'Aktif', NULL, NULL, '2026-11-30 15:36:28', '2026-11-30 15:36:28'),
(6, 'ASET-006', 'Layar Proyektor', 3, 'Saldo Awal', NULL, NULL, '2026-09-01', '2026-09-01', 289000.00, 4, 0.00, 0.00, 6021.00, 20, 21, 65, 'Aktif', NULL, 'Aktif', NULL, NULL, '2026-11-30 15:36:28', '2026-11-30 15:36:28'),
(7, 'ASET-007', 'Printer HP DeskJet 2875', 3, 'Saldo Awal', NULL, NULL, '2026-09-01', '2026-09-01', 1275000.00, 4, 0.00, 0.00, 26563.00, 22, 23, 66, 'Aktif', NULL, 'Aktif', NULL, NULL, '2026-11-30 15:36:28', '2026-11-30 15:36:28'),
(8, 'ASET-008', 'Lighting & Backdrop', 2, 'Saldo Awal', NULL, NULL, '2026-09-01', '2026-09-01', 1183049.00, 4, 0.00, 0.00, 24647.00, 24, 25, 67, 'Aktif', NULL, 'Aktif', NULL, NULL, '2026-11-30 15:36:28', '2026-11-30 15:36:28'),
(9, 'ASET-009', 'Mic', 2, 'Saldo Awal', NULL, NULL, '2026-09-01', '2026-09-01', 1255886.00, 4, 0.00, 0.00, 26164.00, 26, 27, 68, 'Aktif', NULL, 'Aktif', NULL, NULL, '2026-11-30 15:36:28', '2026-11-30 15:36:28'),
(10, 'ASET-010', 'Headphone', 2, 'Saldo Awal', NULL, NULL, '2026-09-01', '2026-09-01', 446000.00, 4, 0.00, 0.00, 9292.00, 28, 29, 69, 'Aktif', NULL, 'Aktif', NULL, NULL, '2026-11-30 15:36:28', '2026-11-30 15:36:28'),
(11, 'ASET-011', 'Kabel USB', 3, 'Saldo Awal', NULL, NULL, '2026-09-01', '2026-09-01', 294400.00, 4, 0.00, 0.00, 6133.00, 30, 31, 70, 'Aktif', NULL, 'Aktif', NULL, NULL, '2026-11-30 15:36:28', '2026-11-30 15:36:28'),
(12, 'ASET-012', 'Kabel HDMI', 3, 'Saldo Awal', NULL, NULL, '2026-09-01', '2026-09-01', 79998.00, 4, 0.00, 0.00, 1667.00, 32, 33, 71, 'Aktif', NULL, 'Aktif', NULL, NULL, '2026-11-30 15:36:28', '2026-11-30 15:36:28'),
(13, 'ASET-013', 'Audio Cable', 2, 'Saldo Awal', NULL, NULL, '2026-09-01', '2026-09-01', 64900.00, 4, 0.00, 0.00, 1352.00, 34, 35, 72, 'Aktif', NULL, 'Aktif', NULL, NULL, '2026-11-30 15:36:28', '2026-11-30 15:36:28'),
(14, 'ASET-014', 'Chest Holder Phone', 2, 'Saldo Awal', NULL, NULL, '2026-09-01', '2026-09-01', 39600.00, 4, 0.00, 0.00, 825.00, 36, 37, 73, 'Aktif', NULL, 'Aktif', NULL, NULL, '2026-11-30 15:36:28', '2026-11-30 15:36:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `daftar_proyek`
--

CREATE TABLE `daftar_proyek` (
  `id` int UNSIGNED NOT NULL,
  `nama_proyek` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `proyek_umum_default` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = Umum / Tanpa Proyek',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `daftar_proyek`
--

INSERT INTO `daftar_proyek` (`id`, `nama_proyek`, `keterangan`, `proyek_umum_default`, `aktif`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 'Dokumentasi Event', NULL, 0, 1, '2026-11-30 15:19:44', '2026-11-30 15:19:44'),
(2, 'Podcast', NULL, 0, 1, '2026-11-30 15:19:44', '2026-11-30 15:19:44'),
(3, 'Social Media Management', NULL, 0, 1, '2026-11-30 15:19:44', '2026-11-30 15:19:44'),
(4, 'Sewa Peralatan', NULL, 0, 1, '2026-11-30 15:19:44', '2026-11-30 15:19:44'),
(5, 'Video Campaign', NULL, 0, 1, '2026-11-30 15:19:44', '2026-11-30 15:19:44'),
(6, 'Umum / Tanpa Proyek', NULL, 1, 1, '2026-11-30 15:19:44', '2026-11-30 15:19:44');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_jurnal_umum`
--

CREATE TABLE `detail_jurnal_umum` (
  `id` bigint UNSIGNED NOT NULL,
  `jurnal_umum_id` bigint UNSIGNED NOT NULL,
  `baris_ke` tinyint UNSIGNED NOT NULL DEFAULT '1',
  `akun_id` int UNSIGNED NOT NULL,
  `kode_bantu_id` int UNSIGNED DEFAULT NULL,
  `debet` decimal(18,2) NOT NULL DEFAULT '0.00',
  `kredit` decimal(18,2) NOT NULL DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `detail_jurnal_umum`
--

INSERT INTO `detail_jurnal_umum` (`id`, `jurnal_umum_id`, `baris_ke`, `akun_id`, `kode_bantu_id`, `debet`, `kredit`) VALUES
(1, 1, 1, 2, NULL, 300000.00, 0.00),
(2, 1, 2, 54, NULL, 0.00, 300000.00),
(3, 2, 1, 1, NULL, 400000.00, 0.00),
(4, 2, 2, 54, NULL, 0.00, 400000.00),
(5, 3, 1, 2, NULL, 800000.00, 0.00),
(6, 3, 2, 54, NULL, 0.00, 800000.00),
(7, 4, 1, 3, 2, 500000.00, 0.00),
(8, 4, 2, 54, NULL, 0.00, 500000.00),
(9, 5, 1, 57, NULL, 250000.00, 0.00),
(10, 5, 2, 44, 3, 0.00, 250000.00),
(11, 6, 1, 4, NULL, 103600.00, 0.00),
(12, 6, 2, 1, NULL, 0.00, 103600.00),
(13, 7, 1, 59, NULL, 150000.00, 0.00),
(14, 7, 2, 2, NULL, 0.00, 150000.00),
(15, 8, 1, 6, NULL, 500000.00, 0.00),
(16, 8, 2, 2, NULL, 0.00, 500000.00),
(17, 9, 1, 60, NULL, 114583.00, 0.00),
(18, 9, 2, 11, NULL, 0.00, 114583.00),
(19, 10, 1, 60, NULL, 114583.00, 0.00),
(20, 10, 2, 11, NULL, 0.00, 114583.00),
(21, 11, 1, 60, NULL, 114583.00, 0.00),
(22, 11, 2, 11, NULL, 0.00, 114583.00),
(23, 12, 1, 61, NULL, 37458.00, 0.00),
(24, 12, 2, 13, NULL, 0.00, 37458.00),
(25, 13, 1, 61, NULL, 37458.00, 0.00),
(26, 13, 2, 13, NULL, 0.00, 37458.00),
(27, 14, 1, 61, NULL, 37458.00, 0.00),
(28, 14, 2, 13, NULL, 0.00, 37458.00),
(29, 15, 1, 62, NULL, 6188.00, 0.00),
(30, 15, 2, 15, NULL, 0.00, 6188.00),
(31, 16, 1, 62, NULL, 6188.00, 0.00),
(32, 16, 2, 15, NULL, 0.00, 6188.00),
(33, 17, 1, 62, NULL, 6188.00, 0.00),
(34, 17, 2, 15, NULL, 0.00, 6188.00),
(35, 18, 1, 63, NULL, 2500.00, 0.00),
(36, 18, 2, 17, NULL, 0.00, 2500.00),
(37, 19, 1, 63, NULL, 2500.00, 0.00),
(38, 19, 2, 17, NULL, 0.00, 2500.00),
(39, 20, 1, 63, NULL, 2500.00, 0.00),
(40, 20, 2, 17, NULL, 0.00, 2500.00),
(41, 21, 1, 64, NULL, 28769.00, 0.00),
(42, 21, 2, 19, NULL, 0.00, 28769.00),
(43, 22, 1, 64, NULL, 28769.00, 0.00),
(44, 22, 2, 19, NULL, 0.00, 28769.00),
(45, 23, 1, 64, NULL, 28769.00, 0.00),
(46, 23, 2, 19, NULL, 0.00, 28769.00),
(47, 24, 1, 65, NULL, 6021.00, 0.00),
(48, 24, 2, 21, NULL, 0.00, 6021.00),
(49, 25, 1, 65, NULL, 6021.00, 0.00),
(50, 25, 2, 21, NULL, 0.00, 6021.00),
(51, 26, 1, 65, NULL, 6021.00, 0.00),
(52, 26, 2, 21, NULL, 0.00, 6021.00),
(53, 27, 1, 66, NULL, 26563.00, 0.00),
(54, 27, 2, 23, NULL, 0.00, 26563.00),
(55, 28, 1, 66, NULL, 26563.00, 0.00),
(56, 28, 2, 23, NULL, 0.00, 26563.00),
(57, 29, 1, 66, NULL, 26563.00, 0.00),
(58, 29, 2, 23, NULL, 0.00, 26563.00),
(59, 30, 1, 67, NULL, 24647.00, 0.00),
(60, 30, 2, 25, NULL, 0.00, 24647.00),
(61, 31, 1, 67, NULL, 24647.00, 0.00),
(62, 31, 2, 25, NULL, 0.00, 24647.00),
(63, 32, 1, 67, NULL, 24647.00, 0.00),
(64, 32, 2, 25, NULL, 0.00, 24647.00),
(65, 33, 1, 68, NULL, 26164.00, 0.00),
(66, 33, 2, 27, NULL, 0.00, 26164.00),
(67, 34, 1, 68, NULL, 26164.00, 0.00),
(68, 34, 2, 27, NULL, 0.00, 26164.00),
(69, 35, 1, 68, NULL, 26164.00, 0.00),
(70, 35, 2, 27, NULL, 0.00, 26164.00),
(71, 36, 1, 69, NULL, 9292.00, 0.00),
(72, 36, 2, 29, NULL, 0.00, 9292.00),
(73, 37, 1, 69, NULL, 9292.00, 0.00),
(74, 37, 2, 29, NULL, 0.00, 9292.00),
(75, 38, 1, 69, NULL, 9292.00, 0.00),
(76, 38, 2, 29, NULL, 0.00, 9292.00),
(77, 39, 1, 70, NULL, 6133.00, 0.00),
(78, 39, 2, 31, NULL, 0.00, 6133.00),
(79, 40, 1, 70, NULL, 6133.00, 0.00),
(80, 40, 2, 31, NULL, 0.00, 6133.00),
(81, 41, 1, 70, NULL, 6133.00, 0.00),
(82, 41, 2, 31, NULL, 0.00, 6133.00),
(83, 42, 1, 71, NULL, 1667.00, 0.00),
(84, 42, 2, 33, NULL, 0.00, 1667.00),
(85, 43, 1, 71, NULL, 1667.00, 0.00),
(86, 43, 2, 33, NULL, 0.00, 1667.00),
(87, 44, 1, 71, NULL, 1667.00, 0.00),
(88, 44, 2, 33, NULL, 0.00, 1667.00),
(89, 45, 1, 72, NULL, 1352.00, 0.00),
(90, 45, 2, 35, NULL, 0.00, 1352.00),
(91, 46, 1, 72, NULL, 1352.00, 0.00),
(92, 46, 2, 35, NULL, 0.00, 1352.00),
(93, 47, 1, 72, NULL, 1352.00, 0.00),
(94, 47, 2, 35, NULL, 0.00, 1352.00),
(95, 48, 1, 73, NULL, 825.00, 0.00),
(96, 48, 2, 37, NULL, 0.00, 825.00),
(97, 49, 1, 73, NULL, 825.00, 0.00),
(98, 49, 2, 37, NULL, 0.00, 825.00),
(99, 50, 1, 73, NULL, 825.00, 0.00),
(100, 50, 2, 37, NULL, 0.00, 825.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `hak_akses_role`
--

CREATE TABLE `hak_akses_role` (
  `id` int UNSIGNED NOT NULL,
  `role_id` int UNSIGNED NOT NULL,
  `kode_modul` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `boleh_lihat` tinyint(1) NOT NULL DEFAULT '0',
  `boleh_tambah` tinyint(1) NOT NULL DEFAULT '0',
  `boleh_ubah` tinyint(1) NOT NULL DEFAULT '0',
  `boleh_hapus` tinyint(1) NOT NULL DEFAULT '0',
  `boleh_print` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `hak_akses_role`
--

INSERT INTO `hak_akses_role` (`id`, `role_id`, `kode_modul`, `boleh_lihat`, `boleh_tambah`, `boleh_ubah`, `boleh_hapus`, `boleh_print`) VALUES
(1, 1, 'home', 1, 1, 1, 1, 1),
(2, 1, 'kode_akun', 1, 1, 1, 1, 1),
(3, 1, 'kode_bantu', 1, 1, 1, 1, 1),
(4, 1, 'saldo_awal', 1, 1, 1, 1, 1),
(5, 1, 'input_transaksi', 1, 1, 1, 1, 1),
(6, 1, 'jurnal_umum', 1, 1, 1, 1, 1),
(7, 1, 'buku_besar', 1, 1, 1, 1, 1),
(8, 1, 'buku_besar_pembantu', 1, 1, 1, 1, 1),
(9, 1, 'neraca_saldo', 1, 1, 1, 1, 1),
(10, 1, 'neraca_lajur', 1, 1, 1, 1, 1),
(11, 1, 'laba_rugi', 1, 1, 1, 1, 1),
(12, 1, 'neraca', 1, 1, 1, 1, 1),
(13, 1, 'kas_bank', 1, 1, 1, 1, 1),
(14, 1, 'perlengkapan', 1, 1, 1, 1, 1),
(15, 1, 'daftar_aset_tetap', 1, 1, 1, 1, 1),
(16, 1, 'penyusutan', 1, 1, 1, 1, 1),
(17, 1, 'piutang_utang', 1, 1, 1, 1, 1),
(18, 1, 'analisis_proyek', 1, 1, 1, 1, 1),
(19, 1, 'anggaran', 1, 1, 1, 1, 1),
(20, 1, 'kontrol_audit', 1, 1, 1, 1, 1),
(21, 1, 'pengaturan', 1, 1, 1, 1, 1),
(22, 1, 'manajemen_user', 1, 1, 1, 1, 1),
(32, 2, 'home', 1, 0, 0, 0, 0),
(33, 2, 'input_transaksi', 1, 1, 1, 0, 1),
(34, 2, 'kode_bantu', 1, 1, 1, 0, 1),
(35, 2, 'kas_bank', 1, 0, 0, 0, 1),
(36, 2, 'perlengkapan', 1, 1, 1, 0, 1),
(37, 2, 'daftar_aset_tetap', 1, 0, 0, 0, 1),
(38, 2, 'piutang_utang', 1, 0, 0, 0, 1),
(39, 2, 'jurnal_umum', 1, 0, 0, 0, 1),
(40, 2, 'analisis_proyek', 1, 0, 0, 0, 1),
(41, 1, 'kategori_aset', 1, 1, 1, 1, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `input_transaksi`
--

CREATE TABLE `input_transaksi` (
  `id` bigint UNSIGNED NOT NULL,
  `id_transaksi` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Auto: TRX-0001, TRX-0002, dst.',
  `tanggal` date NOT NULL,
  `jenis_transaksi_id` int UNSIGNED NOT NULL,
  `nominal` decimal(18,2) NOT NULL DEFAULT '0.00' COMMENT 'Nominal (Rp) yang diinput user',
  `nominal_dicatat` decimal(18,2) NOT NULL DEFAULT '0.00' COMMENT 'Nominal Dicatat (otomatis utk Pemakaian Perlengkapan)',
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kas_bank` enum('Kas','Bank','-') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '-',
  `rekening_bank_id` int UNSIGNED DEFAULT NULL,
  `rincian_akun_id` int UNSIGNED DEFAULT NULL COMMENT 'Kolom Rincian jika berupa akun (PEND/BEBAN/AKUN)',
  `akun_lawan_id` int UNSIGNED DEFAULT NULL COMMENT 'Kolom Akun Lawan / Tujuan',
  `perlengkapan_id` int UNSIGNED DEFAULT NULL COMMENT 'Kolom Rincian jika berupa item perlengkapan',
  `kategori_aset_id` int UNSIGNED DEFAULT NULL COMMENT 'Kolom Rincian jika berupa kategori pembelian aset',
  `aset_tetap_id` int UNSIGNED DEFAULT NULL COMMENT 'Kolom Rincian jika berupa pelepasan aset tetap',
  `kode_bantu_id` int UNSIGNED DEFAULT NULL COMMENT 'Kolom Pihak (pelanggan / pemasok)',
  `jumlah_unit` decimal(12,2) DEFAULT NULL COMMENT 'Kolom Jumlah (unit)',
  `harga_rata_rata` decimal(18,4) DEFAULT NULL COMMENT 'Harga rata-rata tertimbang saat Pemakaian Perlengkapan',
  `jatuh_tempo` date DEFAULT NULL,
  `ref_faktur_id` bigint UNSIGNED DEFAULT NULL COMMENT 'Kolom Ref jika pelunasan faktur FP/FU',
  `ref_transaksi_batal_id` bigint UNSIGNED DEFAULT NULL COMMENT 'Kolom Ref jika Koreksi - Pembatalan Transaksi',
  `proyek_id` int UNSIGNED DEFAULT NULL COMMENT 'Kolom Proyek / Kegiatan',
  `kode_jurnal` enum('REG','ADJ','COR') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'REG',
  `no_bukti` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'No. Bukti (opsional) mis. INV-069',
  `status` enum('OK','DIBATALKAN') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'OK',
  `dibuat_oleh` int UNSIGNED DEFAULT NULL,
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `input_transaksi`
--

INSERT INTO `input_transaksi` (`id`, `id_transaksi`, `tanggal`, `jenis_transaksi_id`, `nominal`, `nominal_dicatat`, `keterangan`, `kas_bank`, `rekening_bank_id`, `rincian_akun_id`, `akun_lawan_id`, `perlengkapan_id`, `kategori_aset_id`, `aset_tetap_id`, `kode_bantu_id`, `jumlah_unit`, `harga_rata_rata`, `jatuh_tempo`, `ref_faktur_id`, `ref_transaksi_batal_id`, `proyek_id`, `kode_jurnal`, `no_bukti`, `status`, `dibuat_oleh`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 'TRX-0001', '2026-09-11', 1, 300000.00, 300000.00, 'Penerimaan Jasa Foto Wisuda', 'Bank', 2, 54, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 'REG', 'INV-061', 'OK', 1, '2026-09-11 06:04:15', '2026-09-11 06:04:15'),
(2, 'TRX-0002', '2026-09-17', 1, 400000.00, 400000.00, 'Penerimaan Jasa Produksi Video Ajar Dosen', 'Kas', 1, 54, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 'REG', 'INV-062', 'OK', 1, '2026-09-17 06:07:26', '2026-09-17 06:07:26'),
(3, 'TRX-0003', '2026-10-05', 1, 800000.00, 800000.00, 'Penerimaan Jasa Paket Video Campaign', 'Bank', 2, 54, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 'REG', 'INV-063', 'OK', 1, '2026-10-05 06:09:46', '2026-10-05 06:09:46'),
(4, 'TRX-0004', '2026-10-15', 2, 500000.00, 500000.00, 'Jasa Dokumentasi Event & Podcast', '-', NULL, 54, NULL, NULL, NULL, NULL, 2, NULL, NULL, '2026-12-20', NULL, NULL, 2, 'REG', 'INV-064', 'OK', 2, '2026-10-15 06:25:25', '2026-10-15 06:25:25'),
(5, 'TRX-0005', '2026-11-10', 4, 250000.00, 250000.00, 'Sewa Studio & Lighting Tambahan', '-', NULL, 57, NULL, NULL, NULL, NULL, 3, NULL, NULL, '2026-12-18', NULL, NULL, 1, 'REG', 'BILL-001', 'OK', 2, '2026-11-10 07:15:00', '2026-11-10 07:15:00'),
(6, 'TRX-0006', '2026-11-20', 8, 103600.00, 103600.00, 'Pembelian Kertas Foto A6 (4 lembar)', 'Kas', 1, NULL, NULL, 1, NULL, NULL, NULL, 4.00, NULL, NULL, NULL, NULL, 6, 'REG', 'NOTA-011', 'OK', 2, '2026-11-20 08:20:00', '2026-11-20 08:20:00'),
(7, 'TRX-0007', '2026-12-05', 7, 150000.00, 150000.00, 'Biaya Internet & Administrasi Kantor Desember', 'Bank', 2, 59, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 'REG', 'OPR-012', 'OK', 1, '2026-12-05 03:30:00', '2026-12-05 03:30:00'),
(8, 'TRX-0008', '2026-12-08', 22, 500000.00, 500000.00, 'Transfer Dana Operasional ke Rekening Bank 2', 'Bank', 2, NULL, 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 'REG', 'TRF-001', 'OK', 1, '2026-12-08 04:00:00', '2026-12-08 04:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_transaksi`
--

CREATE TABLE `jenis_transaksi` (
  `id` int UNSIGNED NOT NULL,
  `nama_jenis` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_jurnal` enum('REG','ADJ','COR') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'REG',
  `pakai_kas_bank` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1=Ya, 0=Tidak',
  `grup_rincian` enum('NONE','PEND','BEBAN','ITEM','KAT','ASET','AKUN') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NONE',
  `grup_akun_lawan` enum('NONE','KB','AKUN') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NONE',
  `token_debet` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_kredit` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pihak` enum('-','PIUTANG','UTANG') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '-',
  `sisi_bantu` enum('-','D','K') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '-',
  `kelas_lr` enum('-','PEND','BEBAN') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '-',
  `grup_ref` enum('NONE','FP','FU','TRX') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NONE',
  `petunjuk_pengisian` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `urutan` int NOT NULL DEFAULT '0',
  `aktif` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jenis_transaksi`
--

INSERT INTO `jenis_transaksi` (`id`, `nama_jenis`, `jenis_jurnal`, `pakai_kas_bank`, `grup_rincian`, `grup_akun_lawan`, `token_debet`, `token_kredit`, `pihak`, `sisi_bantu`, `kelas_lr`, `grup_ref`, `petunjuk_pengisian`, `urutan`, `aktif`) VALUES
(1, 'Penerimaan Pendapatan', 'REG', 1, 'PEND', 'NONE', '@KB', '@R', '-', '-', 'PEND', 'NONE', 'Pilih Kas/Bank, lalu akun pendapatan di kolom Rincian.', 1, 1),
(2, 'Penjualan Kredit (Piutang)', 'REG', 0, 'PEND', 'NONE', '#1103', '@R', 'PIUTANG', 'D', 'PEND', 'NONE', 'Pilih akun pendapatan (Rincian), Pihak = pelanggan, isi Jatuh Tempo.', 2, 1),
(3, 'Penerimaan Piutang', 'REG', 1, 'NONE', 'NONE', '@KB', '#1103', 'PIUTANG', 'K', '-', 'FP', 'Pilih Kas/Bank, Pihak = pelanggan, Ref = faktur piutang yang dibayar.', 3, 1),
(4, 'Pembelian atau Beban Kredit (Utang)', 'REG', 0, 'BEBAN', 'NONE', '@R', '#2101', 'UTANG', 'K', 'BEBAN', 'NONE', 'Pilih akun beban (Rincian), Pihak = pemasok, isi Jatuh Tempo.', 4, 1),
(5, 'Pembayaran Utang', 'REG', 1, 'NONE', 'NONE', '#2101', '@KB', 'UTANG', 'D', '-', 'FU', 'Pilih Kas/Bank, Pihak = pemasok, Ref = faktur utang yang dibayar.', 5, 1),
(6, 'Pembayaran Gaji', 'REG', 1, 'NONE', 'NONE', '#5201', '@KB', '-', '-', 'BEBAN', 'NONE', 'Pilih Kas/Bank, isi nominal gaji.', 6, 1),
(7, 'Pembayaran Biaya Operasional', 'REG', 1, 'BEBAN', 'NONE', '@R', '@KB', '-', '-', 'BEBAN', 'NONE', 'Pilih Kas/Bank, lalu akun beban di kolom Rincian.', 7, 1),
(8, 'Pembelian Perlengkapan', 'REG', 1, 'ITEM', 'NONE', '@STOK', '@KB', '-', '-', '-', 'NONE', 'Pilih Kas/Bank, item perlengkapan (Rincian) dan Jumlah (unit). Nominal = total harga.', 8, 1),
(9, 'Pemakaian Perlengkapan', 'ADJ', 0, 'ITEM', 'NONE', '@BEBANITEM', '@STOK', '-', '-', 'BEBAN', 'NONE', 'Pilih item (Rincian) dan Jumlah (unit) yang dipakai. Nominal dihitung otomatis.', 9, 1),
(10, 'Pembelian Aset Tetap', 'REG', 1, 'KAT', 'NONE', '@ASETKAT', '@KB', '-', '-', '-', 'NONE', 'Pilih Kas/Bank, Kategori aset (Rincian). Keterangan = nama aset. Nominal harus di atas batas kapitalisasi.', 10, 1),
(11, 'Pelepasan Aset Tetap (Jual atau Hapus)', 'REG', 1, 'ASET', 'NONE', '@DISP', '@DISP', '-', '-', '-', 'NONE', 'Pilih aset (Rincian). Nominal = harga jual (isi 0 bila dihapus). Kas/Bank hanya jika ada harga jual.', 11, 1),
(12, 'Pembayaran Biaya Dibayar di Muka', 'REG', 1, 'NONE', 'NONE', '#1108', '@KB', '-', '-', '-', 'NONE', 'Pilih Kas/Bank. Beban akan diakui bertahap lewat Amortisasi.', 12, 1),
(13, 'Amortisasi Beban Dibayar di Muka', 'ADJ', 0, 'BEBAN', 'NONE', '@R', '#1108', '-', '-', 'BEBAN', 'NONE', 'Pilih akun beban yang diakui bulan ini (Rincian) dan nominalnya.', 13, 1),
(14, 'Penerimaan Pendapatan Diterima di Muka', 'REG', 1, 'NONE', 'NONE', '@KB', '#2105', '-', '-', '-', 'NONE', 'Pilih Kas/Bank. Pendapatan diakui bertahap lewat Pengakuan Pendapatan.', 14, 1),
(15, 'Pengakuan Pendapatan Diterima di Muka', 'ADJ', 0, 'PEND', 'NONE', '#2105', '@R', '-', '-', 'PEND', 'NONE', 'Pilih akun pendapatan yang diakui (Rincian) dan nominalnya.', 15, 1),
(16, 'Beban Yang Masih Harus Dibayar', 'ADJ', 0, 'BEBAN', 'NONE', '@R', '#2106', '-', '-', 'BEBAN', 'NONE', 'Pilih akun beban (Rincian). Dicatat saat beban sudah terjadi tetapi belum dibayar.', 16, 1),
(17, 'Pelunasan Beban Yang Masih Harus Dibayar', 'REG', 1, 'NONE', 'NONE', '#2106', '@KB', '-', '-', '-', 'NONE', 'Pilih Kas/Bank saat beban yang masih harus dibayar dilunasi.', 17, 1),
(18, 'Pendapatan Yang Masih Harus Diterima', 'ADJ', 0, 'PEND', 'NONE', '#1109', '@R', '-', '-', 'PEND', 'NONE', 'Pilih akun pendapatan (Rincian). Dicatat saat pendapatan sudah terjadi tetapi belum diterima.', 18, 1),
(19, 'Penerimaan Pendapatan Yang Masih Harus Diterima', 'REG', 1, 'NONE', 'NONE', '@KB', '#1109', '-', '-', '-', 'NONE', 'Pilih Kas/Bank saat pendapatan yang masih harus diterima sudah dibayar pelanggan.', 19, 1),
(20, 'Setoran Modal', 'REG', 1, 'NONE', 'NONE', '@KB', '#3101', '-', '-', '-', 'NONE', 'Pilih Kas/Bank tempat modal disetor.', 20, 1),
(21, 'Prive Pemilik', 'REG', 1, 'NONE', 'NONE', '#3102', '@KB', '-', '-', '-', 'NONE', 'Pilih Kas/Bank sumber pengambilan pribadi pemilik.', 21, 1),
(22, 'Transfer Kas dan Bank', 'REG', 1, 'NONE', 'KB', '@K', '@KB', '-', '-', '-', 'NONE', 'Metode/Rekening = SUMBER uang. Kolom Akun Lawan = TUJUAN. Bukan pendapatan/beban.', 22, 1),
(23, 'Jurnal Lainnya (Pilih Akun)', 'REG', 0, 'AKUN', 'AKUN', '@R', '@K', '-', '-', '-', 'NONE', 'Rincian = akun DEBET, Akun Lawan = akun KREDIT. Jenis Jurnal bisa diubah.', 23, 1),
(24, 'Koreksi - Pembatalan Transaksi', 'COR', 0, 'NONE', 'NONE', '@REV', '@REV', '-', '-', '-', 'TRX', 'Isi Ref dengan ID transaksi yang salah. Sistem membuat jurnal pembalik otomatis.', 24, 1),
(25, 'Koreksi - Pindah Akun (Reklasifikasi)', 'COR', 0, 'AKUN', 'AKUN', '@R', '@K', '-', '-', '-', 'NONE', 'Rincian = akun yang BENAR (debet), Akun Lawan = akun yang SALAH (kredit).', 25, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jurnal_umum`
--

CREATE TABLE `jurnal_umum` (
  `id` bigint UNSIGNED NOT NULL,
  `no_jurnal` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Contoh: TRX-0001 atau DEP-ASET-001-202609',
  `tanggal` date NOT NULL,
  `jenis_jurnal` enum('REG','ADJ','COR') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'REG',
  `sumber` enum('TRX','DEP','MANUAL_ADJ') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'TRX',
  `transaksi_id` bigint UNSIGNED DEFAULT NULL,
  `bukti_transaksi` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `referensi_sumber` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_oleh` int UNSIGNED DEFAULT NULL,
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jurnal_umum`
--

INSERT INTO `jurnal_umum` (`id`, `no_jurnal`, `tanggal`, `jenis_jurnal`, `sumber`, `transaksi_id`, `bukti_transaksi`, `keterangan`, `referensi_sumber`, `dibuat_oleh`, `dibuat_pada`) VALUES
(1, 'TRX-0001', '2026-09-11', 'REG', 'TRX', 1, 'INV-061', 'Penerimaan Jasa Foto Wisuda', 'Input Transaksi TRX-0001', 1, '2026-09-11 06:04:15'),
(2, 'TRX-0002', '2026-09-17', 'REG', 'TRX', 2, 'INV-062', 'Penerimaan Jasa Produksi Video Ajar Dosen', 'Input Transaksi TRX-0002', 1, '2026-09-17 06:07:26'),
(3, 'TRX-0003', '2026-10-05', 'REG', 'TRX', 3, 'INV-063', 'Penerimaan Jasa Paket Video Campaign', 'Input Transaksi TRX-0003', 1, '2026-10-05 06:09:46'),
(4, 'TRX-0004', '2026-10-15', 'REG', 'TRX', 4, 'INV-064', 'Jasa Dokumentasi Event & Podcast', 'Input Transaksi TRX-0004', 2, '2026-10-15 06:25:25'),
(5, 'TRX-0005', '2026-11-10', 'REG', 'TRX', 5, 'BILL-001', 'Sewa Studio & Lighting Tambahan', 'Input Transaksi TRX-0005', 2, '2026-11-10 07:15:00'),
(6, 'TRX-0006', '2026-11-20', 'REG', 'TRX', 6, 'NOTA-011', 'Pembelian Kertas Foto A6 (4 lembar)', 'Input Transaksi TRX-0006', 2, '2026-11-20 08:20:00'),
(7, 'TRX-0007', '2026-12-05', 'REG', 'TRX', 7, 'OPR-012', 'Biaya Internet & Administrasi Kantor Desember', 'Input Transaksi TRX-0007', 1, '2026-12-05 03:30:00'),
(8, 'TRX-0008', '2026-12-08', 'REG', 'TRX', 8, 'TRF-001', 'Transfer Dana Operasional ke Rekening Bank 2', 'Input Transaksi TRX-0008', 1, '2026-12-08 04:00:00'),
(9, 'DEP-ASET-001-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202609', 'Penyusutan Kamera Sony a6000 09/2026', 'Penyusutan ASET-001 09/2026', 1, '2026-11-30 15:36:48'),
(10, 'DEP-ASET-001-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202610', 'Penyusutan Kamera Sony a6000 10/2026', 'Penyusutan ASET-001 10/2026', 1, '2026-11-30 15:36:48'),
(11, 'DEP-ASET-001-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202611', 'Penyusutan Kamera Sony a6000 11/2026', 'Penyusutan ASET-001 11/2026', 1, '2026-11-30 15:36:48'),
(12, 'DEP-ASET-002-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202609', 'Penyusutan Baterai NP-FW50 09/2026', 'Penyusutan ASET-002 09/2026', 1, '2026-11-30 15:36:48'),
(13, 'DEP-ASET-002-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202610', 'Penyusutan Baterai NP-FW50 10/2026', 'Penyusutan ASET-002 10/2026', 1, '2026-11-30 15:36:48'),
(14, 'DEP-ASET-002-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202611', 'Penyusutan Baterai NP-FW50 11/2026', 'Penyusutan ASET-002 11/2026', 1, '2026-11-30 15:36:48'),
(15, 'DEP-ASET-003-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202609', 'Penyusutan Tripod Kamera 09/2026', 'Penyusutan ASET-003 09/2026', 1, '2026-11-30 15:36:48'),
(16, 'DEP-ASET-003-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202610', 'Penyusutan Tripod Kamera 10/2026', 'Penyusutan ASET-003 10/2026', 1, '2026-11-30 15:36:48'),
(17, 'DEP-ASET-003-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202611', 'Penyusutan Tripod Kamera 11/2026', 'Penyusutan ASET-003 11/2026', 1, '2026-11-30 15:36:48'),
(18, 'DEP-ASET-004-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202609', 'Penyusutan USB Video Capture 09/2026', 'Penyusutan ASET-004 09/2026', 1, '2026-11-30 15:36:48'),
(19, 'DEP-ASET-004-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202610', 'Penyusutan USB Video Capture 10/2026', 'Penyusutan ASET-004 10/2026', 1, '2026-11-30 15:36:48'),
(20, 'DEP-ASET-004-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202611', 'Penyusutan USB Video Capture 11/2026', 'Penyusutan ASET-004 11/2026', 1, '2026-11-30 15:36:48'),
(21, 'DEP-ASET-005-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202609', 'Penyusutan Proyektor 09/2026', 'Penyusutan ASET-005 09/2026', 1, '2026-11-30 15:36:48'),
(22, 'DEP-ASET-005-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202610', 'Penyusutan Proyektor 10/2026', 'Penyusutan ASET-005 10/2026', 1, '2026-11-30 15:36:48'),
(23, 'DEP-ASET-005-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202611', 'Penyusutan Proyektor 11/2026', 'Penyusutan ASET-005 11/2026', 1, '2026-11-30 15:36:48'),
(24, 'DEP-ASET-006-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202609', 'Penyusutan Layar Proyektor 09/2026', 'Penyusutan ASET-006 09/2026', 1, '2026-11-30 15:36:48'),
(25, 'DEP-ASET-006-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202610', 'Penyusutan Layar Proyektor 10/2026', 'Penyusutan ASET-006 10/2026', 1, '2026-11-30 15:36:48'),
(26, 'DEP-ASET-006-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202611', 'Penyusutan Layar Proyektor 11/2026', 'Penyusutan ASET-006 11/2026', 1, '2026-11-30 15:36:48'),
(27, 'DEP-ASET-007-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202609', 'Penyusutan Printer HP DeskJet 2875 09/2026', 'Penyusutan ASET-007 09/2026', 1, '2026-11-30 15:36:48'),
(28, 'DEP-ASET-007-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202610', 'Penyusutan Printer HP DeskJet 2875 10/2026', 'Penyusutan ASET-007 10/2026', 1, '2026-11-30 15:36:48'),
(29, 'DEP-ASET-007-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202611', 'Penyusutan Printer HP DeskJet 2875 11/2026', 'Penyusutan ASET-007 11/2026', 1, '2026-11-30 15:36:48'),
(30, 'DEP-ASET-008-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202609', 'Penyusutan Lighting & Backdrop 09/2026', 'Penyusutan ASET-008 09/2026', 1, '2026-11-30 15:36:48'),
(31, 'DEP-ASET-008-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202610', 'Penyusutan Lighting & Backdrop 10/2026', 'Penyusutan ASET-008 10/2026', 1, '2026-11-30 15:36:48'),
(32, 'DEP-ASET-008-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202611', 'Penyusutan Lighting & Backdrop 11/2026', 'Penyusutan ASET-008 11/2026', 1, '2026-11-30 15:36:48'),
(33, 'DEP-ASET-009-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202609', 'Penyusutan Mic 09/2026', 'Penyusutan ASET-009 09/2026', 1, '2026-11-30 15:36:48'),
(34, 'DEP-ASET-009-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202610', 'Penyusutan Mic 10/2026', 'Penyusutan ASET-009 10/2026', 1, '2026-11-30 15:36:48'),
(35, 'DEP-ASET-009-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202611', 'Penyusutan Mic 11/2026', 'Penyusutan ASET-009 11/2026', 1, '2026-11-30 15:36:48'),
(36, 'DEP-ASET-010-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202609', 'Penyusutan Headphone 09/2026', 'Penyusutan ASET-010 09/2026', 1, '2026-11-30 15:36:48'),
(37, 'DEP-ASET-010-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202610', 'Penyusutan Headphone 10/2026', 'Penyusutan ASET-010 10/2026', 1, '2026-11-30 15:36:48'),
(38, 'DEP-ASET-010-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202611', 'Penyusutan Headphone 11/2026', 'Penyusutan ASET-010 11/2026', 1, '2026-11-30 15:36:48'),
(39, 'DEP-ASET-011-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202609', 'Penyusutan Kabel USB 09/2026', 'Penyusutan ASET-011 09/2026', 1, '2026-11-30 15:36:48'),
(40, 'DEP-ASET-011-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202610', 'Penyusutan Kabel USB 10/2026', 'Penyusutan ASET-011 10/2026', 1, '2026-11-30 15:36:48'),
(41, 'DEP-ASET-011-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202611', 'Penyusutan Kabel USB 11/2026', 'Penyusutan ASET-011 11/2026', 1, '2026-11-30 15:36:48'),
(42, 'DEP-ASET-012-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202609', 'Penyusutan Kabel HDMI 09/2026', 'Penyusutan ASET-012 09/2026', 1, '2026-11-30 15:36:48'),
(43, 'DEP-ASET-012-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202610', 'Penyusutan Kabel HDMI 10/2026', 'Penyusutan ASET-012 10/2026', 1, '2026-11-30 15:36:48'),
(44, 'DEP-ASET-012-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202611', 'Penyusutan Kabel HDMI 11/2026', 'Penyusutan ASET-012 11/2026', 1, '2026-11-30 15:36:48'),
(45, 'DEP-ASET-013-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202609', 'Penyusutan Audio Cable 09/2026', 'Penyusutan ASET-013 09/2026', 1, '2026-11-30 15:36:48'),
(46, 'DEP-ASET-013-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202610', 'Penyusutan Audio Cable 10/2026', 'Penyusutan ASET-013 10/2026', 1, '2026-11-30 15:36:48'),
(47, 'DEP-ASET-013-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202611', 'Penyusutan Audio Cable 11/2026', 'Penyusutan ASET-013 11/2026', 1, '2026-11-30 15:36:48'),
(48, 'DEP-ASET-014-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202609', 'Penyusutan Chest Holder Phone 09/2026', 'Penyusutan ASET-014 09/2026', 1, '2026-11-30 15:36:48'),
(49, 'DEP-ASET-014-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202610', 'Penyusutan Chest Holder Phone 10/2026', 'Penyusutan ASET-014 10/2026', 1, '2026-11-30 15:36:48'),
(50, 'DEP-ASET-014-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202611', 'Penyusutan Chest Holder Phone 11/2026', 'Penyusutan ASET-014 11/2026', 1, '2026-11-30 15:36:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_aset`
--

CREATE TABLE `kategori_aset` (
  `id` int UNSIGNED NOT NULL,
  `nama_kategori` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `akun_aset_id` int UNSIGNED NOT NULL,
  `akun_akumulasi_id` int UNSIGNED NOT NULL,
  `akun_beban_susut_id` int UNSIGNED NOT NULL,
  `umur_tahun` int NOT NULL DEFAULT '4',
  `residu_persen` decimal(5,2) NOT NULL DEFAULT '0.00',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_aset`
--

INSERT INTO `kategori_aset` (`id`, `nama_kategori`, `akun_aset_id`, `akun_akumulasi_id`, `akun_beban_susut_id`, `umur_tahun`, `residu_persen`, `aktif`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 'Komputer dan Laptop', 38, 39, 77, 4, 0.00, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(2, 'Kamera, Video dan Audio', 40, 41, 78, 4, 0.00, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(3, 'Peralatan Kantor dan Lainnya', 42, 43, 79, 4, 0.00, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kode_akun`
--

CREATE TABLE `kode_akun` (
  `id` int UNSIGNED NOT NULL,
  `kode_akun` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_akun` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pos_saldo` enum('DEBET','KREDIT','-') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DEBET',
  `pos_laporan` enum('NERACA','LABA RUGI','LAPORAN PERUBAHAN EKUITAS','-') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NERACA',
  `grup` enum('LANCAR','TETAP','KEW','EKUITAS','PEND','HPP','BIAYA','-') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '-',
  `kelas` enum('KAS','BANK','PIUTANG','UTANG','PERLENGKAPAN','ASET','AKUM','PEND','BEBAN','LAIN') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'LAIN',
  `pilihan_pendapatan` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Ref: Pengaturan!P7:Q11 (LST_PEND)',
  `pilihan_beban` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Ref: Pengaturan!P14:Q21 (LST_BEBAN)',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kode_akun`
--

INSERT INTO `kode_akun` (`id`, `kode_akun`, `nama_akun`, `pos_saldo`, `pos_laporan`, `grup`, `kelas`, `pilihan_pendapatan`, `pilihan_beban`, `aktif`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, '1101', 'Kas', 'DEBET', 'NERACA', 'LANCAR', 'KAS', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(2, '1102', 'Bank', 'DEBET', 'NERACA', 'LANCAR', 'BANK', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(3, '1103', 'Piutang Usaha', 'DEBET', 'NERACA', 'LANCAR', 'PIUTANG', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(4, '1104', 'Perlengkapan - Kertas Foto A6', 'DEBET', 'NERACA', 'LANCAR', 'PERLENGKAPAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(5, '1105', 'Perlengkapan - Tinta Printer', 'DEBET', 'NERACA', 'LANCAR', 'PERLENGKAPAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(6, '1106', 'Bank - Rekening 2', 'DEBET', 'NERACA', 'LANCAR', 'BANK', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-30 15:45:11'),
(7, '1108', 'Beban Dibayar Dimuka', 'DEBET', 'NERACA', 'LANCAR', 'LAIN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(8, '1109', 'Pendapatan Yang Masih Harus Diterima', 'DEBET', 'NERACA', 'LANCAR', 'LAIN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(9, '1112', 'Perlengkapan - Lainnya', 'DEBET', 'NERACA', 'LANCAR', 'PERLENGKAPAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(10, '1201', 'Peralatan - Kamera Sony a6000', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(11, '1202', 'Akumulasi Penyusutan Peralatan - Kamera Sony a6000', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(12, '1203', 'Peralatan - Baterai NP-FW50', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(13, '1204', 'Akumulasi Penyusutan Peralatan - Baterai NP-FW50', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(14, '1205', 'Peralatan - Tripod Kamera', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(15, '1206', 'Akumulasi Peralatan - Tripod Kamera', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(16, '1207', 'Peralatan - USB Video Capture', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(17, '1208', 'Akumulasi Peralatan - USB Video Capture', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(18, '1209', 'Peralatan - Proyektor', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(19, '1210', 'Akumulasi Peralatan - Proyektor', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(20, '1211', 'Peralatan - Layar Proyektor', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(21, '1212', 'Akumulasi Penyusutan Peralatan - Layar Proyektor', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(22, '1213', 'Peralatan - Printer HP DeskJet 2875', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(23, '1214', 'Akumulasi Penyusutan Peralatan - Printer HP DeskJet 2875', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(24, '1215', 'Peralatan - Lighting & Backdrop', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(25, '1216', 'Akumulasi Penyusutan Peralatan - Lighting & Backdrop', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(26, '1217', 'Peralatan - Mic', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(27, '1218', 'Akumulasi Penyusutan Peralatan - Mic', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(28, '1219', 'Peralatan - Headphone', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(29, '1220', 'Akumulasi Penyusutan Peralatan - Headphone', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(30, '1221', 'Peralatan - Kabel USB', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(31, '1222', 'Akumulasi Penyusutan Peralatan - Kabel USB', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(32, '1223', 'Peralatan - Kabel HDMI', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(33, '1224', 'Akumulasi Penyusutan Peralatan - Kabel HDMI', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(34, '1225', 'Peralatan - Audio Cable', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(35, '1226', 'Akumulasi Penyusutan Peralatan - Audio Cable', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(36, '1227', 'Peralatan - Chest Holder Phone', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(37, '1228', 'Akumulasi Penyusutan Peralatan - Chest Holder Phone', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(38, '1229', 'Peralatan - Komputer dan Laptop', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(39, '1230', 'Akumulasi Penyusutan Peralatan - Komputer dan Laptop', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(40, '1231', 'Peralatan - Kamera, Video dan Audio', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(41, '1232', 'Akumulasi Penyusutan Peralatan - Kamera, Video dan Audio', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(42, '1233', 'Peralatan - Kantor dan Lainnya', 'DEBET', 'NERACA', 'TETAP', 'ASET', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(43, '1234', 'Akumulasi Penyusutan Peralatan - Kantor dan Lainnya', 'KREDIT', 'NERACA', 'TETAP', 'AKUM', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(44, '2101', 'Utang Usaha', 'KREDIT', 'NERACA', 'KEW', 'UTANG', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(45, '2102', 'Utang Gaji dan Upah', 'KREDIT', 'NERACA', 'KEW', 'LAIN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(46, '2103', 'Utang Pajak', 'KREDIT', 'NERACA', 'KEW', 'LAIN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(47, '2104', 'Utang Lain-lain', 'KREDIT', 'NERACA', 'KEW', 'LAIN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(48, '2105', 'Pendapatan Diterima Dimuka', 'KREDIT', 'NERACA', 'KEW', 'LAIN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(49, '2106', 'Beban Yang Masih Harus Dibayar', 'KREDIT', 'NERACA', 'KEW', 'LAIN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(50, '3101', 'Modal Pemilik', 'KREDIT', 'LAPORAN PERUBAHAN EKUITAS', 'EKUITAS', 'LAIN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(51, '3102', 'Prive Pemilik', 'DEBET', 'LAPORAN PERUBAHAN EKUITAS', 'EKUITAS', 'LAIN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(52, '3103', 'Saldo Laba', 'KREDIT', 'LAPORAN PERUBAHAN EKUITAS', 'EKUITAS', 'LAIN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(53, '3104', 'Ikhtisar Laba Rugi', '-', '-', '-', 'LAIN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(54, '4101', 'Pendapatan Jasa', 'KREDIT', 'LABA RUGI', 'PEND', 'PEND', 1, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(55, '4102', 'Pendapatan Sewa', 'KREDIT', 'LABA RUGI', 'PEND', 'PEND', 1, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(56, '5201', 'Beban Gaji & Upah', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 1, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(57, '5202', 'Beban Sewa', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 1, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(58, '5203', 'Beban Perlengkapan - Kertas Foto A6', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(59, '5204', 'Beban Administrasi dan Umum', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 1, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(60, '5205', 'Beban Penyusutan Peralatan - Kamera Sony a6000', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(61, '5206', 'Beban Penyusutan Peralatan - Baterai NP-FW50', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(62, '5207', 'Beban Penyusutan Peralatan - Tripod Kamera', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(63, '5208', 'Beban Penyusutan Peralatan - USB Video Capture', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(64, '5209', 'Beban Penyusutan Peralatan - Proyektor', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(65, '5210', 'Beban Penyusutan Peralatan - Layar Proyektor', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(66, '5211', 'Beban Penyusutan Peralatan - Printer HP DeskJet 2875', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(67, '5212', 'Beban Penyusutan Peralatan - Lighting & Backdrop', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(68, '5213', 'Beban Penyusutan Peralatan - Mic', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(69, '5214', 'Beban Penyusutan Peralatan - Headphone', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(70, '5215', 'Beban Penyusutan Peralatan - Kabel USB', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(71, '5216', 'Beban Penyusutan Peralatan - Kabel HDMI', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(72, '5217', 'Beban Penyusutan Peralatan - Audio Cable', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(73, '5218', 'Beban Penyusutan Peralatan - Chest Holder Phone', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(74, '5219', 'Beban Operasional Lainnya', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 1, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(75, '5220', 'Beban Perlengkapan - Tinta Printer', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(76, '5221', 'Beban Perlengkapan - Lainnya', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(77, '5222', 'Beban Penyusutan Peralatan - Komputer dan Laptop', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(78, '5223', 'Beban Penyusutan Peralatan - Kamera, Video dan Audio', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(79, '5224', 'Beban Penyusutan Peralatan - Kantor dan Lainnya', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(80, '6101', 'Pendapatan Bunga', 'KREDIT', 'LABA RUGI', 'PEND', 'PEND', 1, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(81, '6102', 'Laba Penjualan Aset Tetap', 'KREDIT', 'LABA RUGI', 'PEND', 'PEND', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(82, '6201', 'Beban Lain-lain', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 1, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(83, '6202', 'Beban Pajak Penghasilan', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 1, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(84, '6203', 'Rugi Penjualan Aset Tetap', 'DEBET', 'LABA RUGI', 'BIAYA', 'BEBAN', 0, 0, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kode_bantu`
--

CREATE TABLE `kode_bantu` (
  `id` int UNSIGNED NOT NULL,
  `kode_bantu` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('PIUTANG','UTANG','-') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'PIUTANG=Pelanggan, UTANG=Pemasok',
  `telepon` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kode_bantu`
--

INSERT INTO `kode_bantu` (`id`, `kode_bantu`, `nama`, `status`, `telepon`, `email`, `alamat`, `aktif`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 'CS-062', 'Putri', 'PIUTANG', '088228421833', 'putrisyakira@gmail.com', 'Surabaya', 1, '2026-11-30 13:12:16', '2026-11-30 13:12:16'),
(2, 'CS-063', 'Raka Pratama', 'PIUTANG', '081234567890', 'raka.pratama@gmail.com', 'Mojokerto', 1, '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(3, 'SP-001', 'Toko Sinar Digital', 'UTANG', '082198765432', 'sinardigital@gmail.com', 'Surabaya', 1, '2026-12-01 08:00:00', '2026-12-01 08:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` tinyint UNSIGNED NOT NULL DEFAULT '1',
  `nama_perusahaan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'LUCKA MANAGEMENT INFORMATION & ACCOUNTING',
  `subjudul_perusahaan` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Sistem Informasi Akuntansi · Jurnal · Buku Besar · Laporan Keuangan',
  `tgl_awal_pembukuan` date NOT NULL COMMENT 'Ref: Kode Akun!J8 (TGL_AWAL)',
  `batas_kapitalisasi` decimal(18,2) NOT NULL DEFAULT '500000.00' COMMENT 'Ref: Pengaturan!D7 (BATAS_KAP)',
  `hari_peringatan_jatuh_tempo` int NOT NULL DEFAULT '7' COMMENT 'Ref: Pengaturan!D8 (HARI_PERINGATAN)',
  `jadwal_awal_penyusutan` date NOT NULL COMMENT 'Ref: Pengaturan!D9 (JADWAL_AWAL)',
  `stok_minimum_default` decimal(12,2) NOT NULL DEFAULT '2.00' COMMENT 'Ref: Pengaturan!D10 (STOK_MIN)',
  `metode_penyusutan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Garis Lurus' COMMENT 'Ref: Pengaturan!D11',
  `umur_manfaat_default` int NOT NULL DEFAULT '4' COMMENT 'Ref: Pengaturan!D12 (UMUR_DEF)',
  `penyusutan_diposting_sampai` date DEFAULT NULL COMMENT 'Ref: Pengaturan!D13 (DEP_POST)',
  `diperbarui_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `nama_perusahaan`, `subjudul_perusahaan`, `tgl_awal_pembukuan`, `batas_kapitalisasi`, `hari_peringatan_jatuh_tempo`, `jadwal_awal_penyusutan`, `stok_minimum_default`, `metode_penyusutan`, `umur_manfaat_default`, `penyusutan_diposting_sampai`, `diperbarui_pada`) VALUES
(1, 'Lucka Management', 'Sistem Informasi Akuntansi', '2026-09-01', 500000.00, 7, '2026-09-01', 2.00, 'Garis Lurus', 4, '2026-11-30', '2026-12-13 11:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penyusutan`
--

CREATE TABLE `penyusutan` (
  `id` bigint UNSIGNED NOT NULL,
  `aset_tetap_id` int UNSIGNED NOT NULL,
  `tgl_akhir_bulan` date NOT NULL,
  `nilai_penyusutan` decimal(18,2) NOT NULL DEFAULT '0.00',
  `akumulasi_total` decimal(18,2) NOT NULL DEFAULT '0.00',
  `nilai_buku` decimal(18,2) NOT NULL DEFAULT '0.00',
  `status_posting` enum('Belum','Diposting') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Belum',
  `jurnal_umum_id` bigint UNSIGNED DEFAULT NULL,
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penyusutan`
--

INSERT INTO `penyusutan` (`id`, `aset_tetap_id`, `tgl_akhir_bulan`, `nilai_penyusutan`, `akumulasi_total`, `nilai_buku`, `status_posting`, `jurnal_umum_id`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 1, '2026-09-30', 114583.00, 114583.00, 5385417.00, 'Diposting', 9, '2026-11-30 15:36:48', '2026-12-07 08:07:13'),
(2, 1, '2026-10-31', 114583.00, 229166.00, 5270834.00, 'Diposting', 10, '2026-11-30 15:36:48', '2026-12-07 08:07:13'),
(3, 1, '2026-11-30', 114583.00, 343749.00, 5156251.00, 'Diposting', 11, '2026-11-30 15:36:48', '2026-12-07 08:07:13'),
(4, 2, '2026-09-30', 37458.00, 37458.00, 1760542.00, 'Diposting', 12, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(5, 2, '2026-10-31', 37458.00, 74916.00, 1723084.00, 'Diposting', 13, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(6, 2, '2026-11-30', 37458.00, 112374.00, 1685626.00, 'Diposting', 14, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(7, 3, '2026-09-30', 6188.00, 6188.00, 290812.00, 'Diposting', 15, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(8, 3, '2026-10-31', 6188.00, 12376.00, 284624.00, 'Diposting', 16, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(9, 3, '2026-11-30', 6188.00, 18564.00, 278436.00, 'Diposting', 17, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(10, 4, '2026-09-30', 2500.00, 2500.00, 117500.00, 'Diposting', 18, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(11, 4, '2026-10-31', 2500.00, 5000.00, 115000.00, 'Diposting', 19, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(12, 4, '2026-11-30', 2500.00, 7500.00, 112500.00, 'Diposting', 20, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(13, 5, '2026-09-30', 28769.00, 28769.00, 1352131.00, 'Diposting', 21, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(14, 5, '2026-10-31', 28769.00, 57538.00, 1323362.00, 'Diposting', 22, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(15, 5, '2026-11-30', 28769.00, 86307.00, 1294593.00, 'Diposting', 23, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(16, 6, '2026-09-30', 6021.00, 6021.00, 282979.00, 'Diposting', 24, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(17, 6, '2026-10-31', 6021.00, 12042.00, 276958.00, 'Diposting', 25, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(18, 6, '2026-11-30', 6021.00, 18063.00, 270937.00, 'Diposting', 26, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(19, 7, '2026-09-30', 26563.00, 26563.00, 1248437.00, 'Diposting', 27, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(20, 7, '2026-10-31', 26563.00, 53126.00, 1221874.00, 'Diposting', 28, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(21, 7, '2026-11-30', 26563.00, 79689.00, 1195311.00, 'Diposting', 29, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(22, 8, '2026-09-30', 24647.00, 24647.00, 1158402.00, 'Diposting', 30, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(23, 8, '2026-10-31', 24647.00, 49294.00, 1133755.00, 'Diposting', 31, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(24, 8, '2026-11-30', 24647.00, 73941.00, 1109108.00, 'Diposting', 32, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(25, 9, '2026-09-30', 26164.00, 26164.00, 1229722.00, 'Diposting', 33, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(26, 9, '2026-10-31', 26164.00, 52328.00, 1203558.00, 'Diposting', 34, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(27, 9, '2026-11-30', 26164.00, 78492.00, 1177394.00, 'Diposting', 35, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(28, 10, '2026-09-30', 9292.00, 9292.00, 436708.00, 'Diposting', 36, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(29, 10, '2026-10-31', 9292.00, 18584.00, 427416.00, 'Diposting', 37, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(30, 10, '2026-11-30', 9292.00, 27876.00, 418124.00, 'Diposting', 38, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(31, 11, '2026-09-30', 6133.00, 6133.00, 288267.00, 'Diposting', 39, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(32, 11, '2026-10-31', 6133.00, 12266.00, 282134.00, 'Diposting', 40, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(33, 11, '2026-11-30', 6133.00, 18399.00, 276001.00, 'Diposting', 41, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(34, 12, '2026-09-30', 1667.00, 1667.00, 78331.00, 'Diposting', 42, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(35, 12, '2026-10-31', 1667.00, 3334.00, 76664.00, 'Diposting', 43, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(36, 12, '2026-11-30', 1667.00, 5001.00, 74997.00, 'Diposting', 44, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(37, 13, '2026-09-30', 1352.00, 1352.00, 63548.00, 'Diposting', 45, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(38, 13, '2026-10-31', 1352.00, 2704.00, 62196.00, 'Diposting', 46, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(39, 13, '2026-11-30', 1352.00, 4056.00, 60844.00, 'Diposting', 47, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(40, 14, '2026-09-30', 825.00, 825.00, 38775.00, 'Diposting', 48, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(41, 14, '2026-10-31', 825.00, 1650.00, 37950.00, 'Diposting', 49, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(42, 14, '2026-11-30', 825.00, 2475.00, 37125.00, 'Diposting', 50, '2026-11-30 15:36:48', '2026-11-30 15:36:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `perlengkapan`
--

CREATE TABLE `perlengkapan` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_perlengkapan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `akun_stok_id` int UNSIGNED NOT NULL,
  `akun_beban_id` int UNSIGNED NOT NULL,
  `qty_awal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `nilai_awal` decimal(18,2) NOT NULL DEFAULT '0.00',
  `stok_minimum` decimal(12,2) DEFAULT NULL,
  `satuan` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'unit',
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `perlengkapan`
--

INSERT INTO `perlengkapan` (`id`, `kode`, `nama_perlengkapan`, `akun_stok_id`, `akun_beban_id`, `qty_awal`, `nilai_awal`, `stok_minimum`, `satuan`, `keterangan`, `aktif`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 'PLK-01', 'Kertas Foto A6', 4, 58, 6.00, 155400.00, 2.00, 'lembar', 'Harga awal Rp25.900/lembar', 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(2, 'PLK-02', 'Tinta Printer', 5, 75, 2.00, 75000.00, 1.00, 'botol', 'Harga awal Rp37.500/botol', 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `piutang_utang`
--

CREATE TABLE `piutang_utang` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_faktur` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Contoh: SA-CS-062 (saldo awal) atau TRX-0001 (kredit)',
  `jenis_faktur` enum('PIUTANG','UTANG') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_bantu_id` int UNSIGNED NOT NULL,
  `sumber` enum('Saldo Awal','Transaksi') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Transaksi',
  `saldo_awal_bantu_id` int UNSIGNED DEFAULT NULL COMMENT 'Sinkronisasi 1:1 jika berasal dari Saldo Awal Pihak',
  `transaksi_sumber_id` bigint UNSIGNED DEFAULT NULL COMMENT 'FK ke input_transaksi kredit',
  `tgl_faktur` date NOT NULL,
  `jatuh_tempo` date DEFAULT NULL,
  `nilai_faktur` decimal(18,2) NOT NULL,
  `nilai_dibayar` decimal(18,2) NOT NULL DEFAULT '0.00',
  `status_faktur` enum('BELUM LUNAS','SEBAGIAN','LUNAS','DIBATALKAN') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BELUM LUNAS',
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `piutang_utang`
--

INSERT INTO `piutang_utang` (`id`, `kode_faktur`, `jenis_faktur`, `kode_bantu_id`, `sumber`, `saldo_awal_bantu_id`, `transaksi_sumber_id`, `tgl_faktur`, `jatuh_tempo`, `nilai_faktur`, `nilai_dibayar`, `status_faktur`, `keterangan`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 'SA-CS-062', 'PIUTANG', 1, 'Saldo Awal', 1, NULL, '2026-09-01', '2026-09-30', 297500.00, 0.00, 'BELUM LUNAS', 'Saldo awal piutang usaha per 01/09/2026', '2026-09-01 01:00:00', '2026-09-01 01:00:00'),
(2, 'TRX-0004', 'PIUTANG', 2, 'Transaksi', NULL, 4, '2026-10-15', '2026-12-20', 500000.00, 0.00, 'BELUM LUNAS', 'Jasa Dokumentasi Event & Podcast', '2026-10-15 06:25:25', '2026-10-15 06:25:25'),
(3, 'TRX-0005', 'UTANG', 3, 'Transaksi', NULL, 5, '2026-11-10', '2026-12-18', 250000.00, 0.00, 'BELUM LUNAS', 'Sewa Studio & Lighting Tambahan', '2026-11-10 07:15:00', '2026-11-10 07:15:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekening_kas_bank`
--

CREATE TABLE `rekening_kas_bank` (
  `id` int UNSIGNED NOT NULL,
  `akun_id` int UNSIGNED NOT NULL,
  `jenis` enum('Kas','Bank') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Keterangan / No. Rekening',
  `rekening_default` tinyint(1) NOT NULL DEFAULT '0',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `rekening_kas_bank`
--

INSERT INTO `rekening_kas_bank` (`id`, `akun_id`, `jenis`, `keterangan`, `rekening_default`, `aktif`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 1, 'Kas', 'Kas tunai operasional', 1, 1, '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(2, 2, 'Bank', 'BCA 123456789', 1, 1, '2026-11-27 07:36:30', '2026-11-30 15:10:39'),
(3, 6, 'Bank', 'BCA 087654321', 0, 1, '2026-11-27 07:36:30', '2026-11-30 15:45:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` int UNSIGNED NOT NULL,
  `kode_role` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'ADMIN, KARYAWAN',
  `nama_role` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `kode_role`, `nama_role`, `keterangan`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 'ADMIN', 'Admin (Owner)', 'Akses penuh ke seluruh modul, laporan keuangan, pengaturan, dan manajemen user', '2026-11-27 07:36:30', '2026-11-27 07:36:30'),
(2, 'KARYAWAN', 'Karyawan', 'Akses operasional: input transaksi, perlengkapan, kas/bank, piutang/utang, dan proyek', '2026-11-27 07:36:30', '2026-11-27 07:36:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `saldo_awal_akun`
--

CREATE TABLE `saldo_awal_akun` (
  `id` int UNSIGNED NOT NULL,
  `akun_id` int UNSIGNED NOT NULL,
  `tgl_saldo_awal` date NOT NULL,
  `debet` decimal(18,2) NOT NULL DEFAULT '0.00',
  `kredit` decimal(18,2) NOT NULL DEFAULT '0.00',
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `saldo_awal_akun`
--

INSERT INTO `saldo_awal_akun` (`id`, `akun_id`, `tgl_saldo_awal`, `debet`, `kredit`, `keterangan`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 1, '2026-09-01', 809650.00, 0.00, NULL, '2026-11-30 13:09:28', '2026-12-13 11:00:00'),
(2, 3, '2026-09-01', 297500.00, 0.00, NULL, '2026-11-30 13:24:09', '2026-11-30 13:24:09'),
(3, 10, '2026-09-01', 5500000.00, 0.00, NULL, '2026-12-07 05:40:29', '2026-12-13 11:00:00'),
(4, 14, '2026-09-01', 297000.00, 0.00, NULL, '2026-11-30 13:46:04', '2026-11-30 13:46:04'),
(5, 16, '2026-09-01', 120000.00, 0.00, NULL, '2026-11-30 13:50:51', '2026-11-30 13:50:51'),
(6, 18, '2026-09-01', 1380900.00, 0.00, NULL, '2026-11-30 13:51:42', '2026-11-30 13:51:42'),
(7, 20, '2026-09-01', 289000.00, 0.00, NULL, '2026-11-30 13:52:11', '2026-11-30 13:52:11'),
(8, 22, '2026-09-01', 1275000.00, 0.00, NULL, '2026-11-30 13:52:50', '2026-11-30 13:52:50'),
(9, 2, '2026-09-01', 2319400.00, 0.00, NULL, '2026-11-30 13:53:20', '2026-11-30 13:53:20'),
(10, 24, '2026-09-01', 1183049.00, 0.00, NULL, '2026-11-30 13:53:38', '2026-11-30 13:53:38'),
(11, 4, '2026-09-01', 155400.00, 0.00, NULL, '2026-11-30 13:53:56', '2026-11-30 13:53:56'),
(12, 5, '2026-09-01', 75000.00, 0.00, NULL, '2026-11-30 13:54:23', '2026-11-30 13:54:23'),
(13, 26, '2026-09-01', 1255886.00, 0.00, NULL, '2026-11-30 13:54:33', '2026-11-30 13:54:33'),
(14, 28, '2026-09-01', 446000.00, 0.00, NULL, '2026-11-30 13:55:02', '2026-11-30 13:55:02'),
(15, 30, '2026-09-01', 294400.00, 0.00, NULL, '2026-11-30 13:55:31', '2026-11-30 13:55:31'),
(16, 32, '2026-09-01', 79998.00, 0.00, NULL, '2026-11-30 13:56:33', '2026-11-30 13:56:33'),
(17, 34, '2026-09-01', 64900.00, 0.00, NULL, '2026-11-30 13:57:41', '2026-11-30 13:57:41'),
(18, 36, '2026-09-01', 39600.00, 0.00, NULL, '2026-11-30 13:58:17', '2026-11-30 13:58:17'),
(19, 12, '2026-09-01', 1798000.00, 0.00, NULL, '2026-11-30 13:59:17', '2026-11-30 13:59:17'),
(20, 48, '2026-09-01', 0.00, 185000.00, NULL, '2026-11-30 13:59:19', '2026-11-30 14:00:24'),
(21, 80, '2026-09-01', 0.00, 9400.00, NULL, '2026-11-30 14:01:50', '2026-11-30 14:01:50'),
(22, 50, '2026-09-01', 0.00, 16234133.00, NULL, '2026-11-30 14:02:18', '2026-11-30 14:02:18'),
(23, 59, '2026-09-01', 84000.00, 0.00, NULL, '2026-11-30 14:02:51', '2026-11-30 14:02:51'),
(24, 51, '2026-09-01', 389000.00, 0.00, NULL, '2026-11-30 14:03:22', '2026-11-30 14:03:22'),
(25, 58, '2026-09-01', 51800.00, 0.00, NULL, '2026-11-30 14:04:32', '2026-11-30 14:04:32'),
(26, 52, '2026-09-01', 0.00, 451450.00, NULL, '2026-11-30 14:04:44', '2026-11-30 14:04:44'),
(27, 75, '2026-09-01', 37500.00, 0.00, NULL, '2026-11-30 14:04:51', '2026-11-30 14:04:51'),
(28, 56, '2026-09-01', 1087500.00, 0.00, NULL, '2026-11-30 14:05:38', '2026-11-30 14:05:38'),
(29, 54, '2026-09-01', 0.00, 2164000.00, NULL, '2026-11-30 14:06:35', '2026-11-30 14:06:35'),
(30, 55, '2026-09-01', 0.00, 436500.00, NULL, '2026-11-30 14:07:05', '2026-11-30 14:07:05'),
(31, 57, '2026-09-01', 150000.00, 0.00, NULL, '2026-11-30 14:07:40', '2026-11-30 14:07:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `saldo_awal_bantu`
--

CREATE TABLE `saldo_awal_bantu` (
  `id` int UNSIGNED NOT NULL,
  `kode_bantu_id` int UNSIGNED NOT NULL,
  `tgl_saldo_awal` date NOT NULL,
  `saldo_awal` decimal(18,2) NOT NULL DEFAULT '0.00',
  `jatuh_tempo` date DEFAULT NULL,
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `saldo_awal_bantu`
--

INSERT INTO `saldo_awal_bantu` (`id`, `kode_bantu_id`, `tgl_saldo_awal`, `saldo_awal`, `jatuh_tempo`, `keterangan`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 1, '2026-09-01', 297500.00, '2026-09-30', 'Saldo awal piutang usaha per 01/09/2026', '2026-09-01 01:00:00', '2026-09-01 01:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `role_id` int UNSIGNED NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `login_terakhir` datetime DEFAULT NULL,
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `password_hash`, `nama_lengkap`, `aktif`, `login_terakhir`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 1, 'owner', 'owner@lucka.agency', '$2y$10$t3nmpopYsiaa8sAuWu9IyOREHt2D2W.iJQnOOPrsGB5c7vhamVy0S', 'Owner Lucka Agency', 1, '2026-12-09 14:18:49', '2026-11-27 07:36:30', '2026-12-09 07:18:49'),
(2, 2, 'karyawan', 'karyawan@lucka.agency', '$2y$10$Dwf/QjgKWSRH5J4qKaB/PO.gdZtuU/oxmTZWg6GAbjNT1fu1fu9/y', 'Karyawan', 1, '2026-11-30 19:59:12', '2026-11-27 07:36:30', '2026-11-30 14:49:31'),
(3, 2, 'karyawan2', 'karyawan2@lucka.agency', '$2y$10$VCVKmrLxdpinDzX6OJ5vX.D98BGjAH8rZ.mD/XXZvkRVafeV7lCSW', 'Karyawan Lucka 2', 1, '2026-12-09 14:16:15', '2026-12-09 07:15:59', '2026-12-09 07:16:15');

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_jurnal_umum`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_jurnal_umum` (
`jurnal_umum_id` bigint unsigned
,`no_jurnal` varchar(50)
,`tanggal` date
,`bukti_transaksi` varchar(60)
,`keterangan` varchar(255)
,`jenis_jurnal` enum('REG','ADJ','COR')
,`sumber` enum('TRX','DEP','MANUAL_ADJ')
,`referensi_sumber` varchar(120)
,`baris_ke` tinyint unsigned
,`akun_id` int unsigned
,`kode_akun` varchar(20)
,`nama_akun` varchar(150)
,`kelas` enum('KAS','BANK','PIUTANG','UTANG','PERLENGKAPAN','ASET','AKUM','PEND','BEBAN','LAIN')
,`kode_bantu_id` int unsigned
,`kode_bantu` varchar(30)
,`nama_pihak` varchar(150)
,`debet` decimal(18,2)
,`kredit` decimal(18,2)
);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `anggaran`
--
ALTER TABLE `anggaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_anggaran_periode_akun_proyek` (`tahun`,`bulan`,`akun_id`,`proyek_id`),
  ADD KEY `fk_anggaran_akun` (`akun_id`),
  ADD KEY `fk_anggaran_proyek` (`proyek_id`);

--
-- Indeks untuk tabel `daftar_aset_tetap`
--
ALTER TABLE `daftar_aset_tetap`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_aset` (`kode_aset`),
  ADD KEY `fk_aset_kategori` (`kategori_aset_id`),
  ADD KEY `fk_aset_akun` (`akun_aset_id`),
  ADD KEY `fk_aset_akum` (`akun_akumulasi_id`),
  ADD KEY `fk_aset_beban` (`akun_beban_id`),
  ADD KEY `idx_aset_status` (`status_aset`),
  ADD KEY `fk_aset_trx_beli` (`transaksi_beli_id`),
  ADD KEY `fk_aset_trx_lepas` (`transaksi_lepas_id`);

--
-- Indeks untuk tabel `daftar_proyek`
--
ALTER TABLE `daftar_proyek`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_proyek` (`nama_proyek`);

--
-- Indeks untuk tabel `detail_jurnal_umum`
--
ALTER TABLE `detail_jurnal_umum`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_detail_jurnal_header` (`jurnal_umum_id`),
  ADD KEY `idx_detail_akun` (`akun_id`),
  ADD KEY `idx_detail_bantu` (`kode_bantu_id`);

--
-- Indeks untuk tabel `hak_akses_role`
--
ALTER TABLE `hak_akses_role`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_role_modul` (`role_id`,`kode_modul`);

--
-- Indeks untuk tabel `input_transaksi`
--
ALTER TABLE `input_transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_transaksi` (`id_transaksi`),
  ADD KEY `fk_trx_jenis` (`jenis_transaksi_id`),
  ADD KEY `fk_trx_rekening` (`rekening_bank_id`),
  ADD KEY `fk_trx_rincian_akun` (`rincian_akun_id`),
  ADD KEY `fk_trx_akun_lawan` (`akun_lawan_id`),
  ADD KEY `fk_trx_perlengkapan` (`perlengkapan_id`),
  ADD KEY `fk_trx_kategori_aset` (`kategori_aset_id`),
  ADD KEY `fk_trx_aset_tetap` (`aset_tetap_id`),
  ADD KEY `fk_trx_kode_bantu` (`kode_bantu_id`),
  ADD KEY `fk_trx_ref_faktur` (`ref_faktur_id`),
  ADD KEY `fk_trx_ref_batal` (`ref_transaksi_batal_id`),
  ADD KEY `fk_trx_user` (`dibuat_oleh`),
  ADD KEY `idx_trx_tanggal` (`tanggal`),
  ADD KEY `idx_trx_status` (`status`),
  ADD KEY `idx_trx_proyek` (`proyek_id`);

--
-- Indeks untuk tabel `jenis_transaksi`
--
ALTER TABLE `jenis_transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_jenis` (`nama_jenis`);

--
-- Indeks untuk tabel `jurnal_umum`
--
ALTER TABLE `jurnal_umum`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_jurnal` (`no_jurnal`),
  ADD KEY `fk_jurnal_trx` (`transaksi_id`),
  ADD KEY `fk_jurnal_user` (`dibuat_oleh`),
  ADD KEY `idx_jurnal_tanggal` (`tanggal`),
  ADD KEY `idx_jurnal_jenis` (`jenis_jurnal`),
  ADD KEY `idx_jurnal_sumber` (`sumber`);

--
-- Indeks untuk tabel `kategori_aset`
--
ALTER TABLE `kategori_aset`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`),
  ADD KEY `fk_kat_akun_aset` (`akun_aset_id`),
  ADD KEY `fk_kat_akun_akum` (`akun_akumulasi_id`),
  ADD KEY `fk_kat_akun_beban` (`akun_beban_susut_id`);

--
-- Indeks untuk tabel `kode_akun`
--
ALTER TABLE `kode_akun`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_akun` (`kode_akun`),
  ADD KEY `idx_kode_akun_grup` (`grup`),
  ADD KEY `idx_kode_akun_kelas` (`kelas`);

--
-- Indeks untuk tabel `kode_bantu`
--
ALTER TABLE `kode_bantu`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_bantu` (`kode_bantu`),
  ADD KEY `idx_kode_bantu_status` (`status`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `penyusutan`
--
ALTER TABLE `penyusutan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_penyusutan_aset_bulan` (`aset_tetap_id`,`tgl_akhir_bulan`),
  ADD KEY `fk_penyusutan_jurnal` (`jurnal_umum_id`),
  ADD KEY `idx_penyusutan_bulan_status` (`tgl_akhir_bulan`,`status_posting`);

--
-- Indeks untuk tabel `perlengkapan`
--
ALTER TABLE `perlengkapan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`),
  ADD UNIQUE KEY `nama_perlengkapan` (`nama_perlengkapan`),
  ADD KEY `fk_perlengkapan_akun_stok` (`akun_stok_id`),
  ADD KEY `fk_perlengkapan_akun_beban` (`akun_beban_id`);

--
-- Indeks untuk tabel `piutang_utang`
--
ALTER TABLE `piutang_utang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_faktur` (`kode_faktur`),
  ADD UNIQUE KEY `saldo_awal_bantu_id` (`saldo_awal_bantu_id`),
  ADD KEY `fk_faktur_kode_bantu` (`kode_bantu_id`),
  ADD KEY `idx_faktur_jenis_status` (`jenis_faktur`,`status_faktur`),
  ADD KEY `idx_faktur_jatuh_tempo` (`jatuh_tempo`),
  ADD KEY `fk_faktur_trx_sumber` (`transaksi_sumber_id`);

--
-- Indeks untuk tabel `rekening_kas_bank`
--
ALTER TABLE `rekening_kas_bank`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `akun_id` (`akun_id`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_role` (`kode_role`);

--
-- Indeks untuk tabel `saldo_awal_akun`
--
ALTER TABLE `saldo_awal_akun`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_saldo_awal_akun_tgl` (`akun_id`,`tgl_saldo_awal`);

--
-- Indeks untuk tabel `saldo_awal_bantu`
--
ALTER TABLE `saldo_awal_bantu`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_saldo_awal_bantu_tgl` (`kode_bantu_id`,`tgl_saldo_awal`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_users_role` (`role_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `anggaran`
--
ALTER TABLE `anggaran`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `daftar_aset_tetap`
--
ALTER TABLE `daftar_aset_tetap`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `daftar_proyek`
--
ALTER TABLE `daftar_proyek`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `detail_jurnal_umum`
--
ALTER TABLE `detail_jurnal_umum`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT untuk tabel `hak_akses_role`
--
ALTER TABLE `hak_akses_role`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT untuk tabel `input_transaksi`
--
ALTER TABLE `input_transaksi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `jenis_transaksi`
--
ALTER TABLE `jenis_transaksi`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `jurnal_umum`
--
ALTER TABLE `jurnal_umum`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `kategori_aset`
--
ALTER TABLE `kategori_aset`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `kode_akun`
--
ALTER TABLE `kode_akun`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT untuk tabel `kode_bantu`
--
ALTER TABLE `kode_bantu`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `penyusutan`
--
ALTER TABLE `penyusutan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT untuk tabel `perlengkapan`
--
ALTER TABLE `perlengkapan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `piutang_utang`
--
ALTER TABLE `piutang_utang`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `rekening_kas_bank`
--
ALTER TABLE `rekening_kas_bank`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `saldo_awal_akun`
--
ALTER TABLE `saldo_awal_akun`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT untuk tabel `saldo_awal_bantu`
--
ALTER TABLE `saldo_awal_bantu`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_jurnal_umum`
--
DROP TABLE IF EXISTS `v_jurnal_umum`;

CREATE VIEW `v_jurnal_umum`  AS SELECT `ju`.`id` AS `jurnal_umum_id`, `ju`.`no_jurnal` AS `no_jurnal`, `ju`.`tanggal` AS `tanggal`, `ju`.`bukti_transaksi` AS `bukti_transaksi`, `ju`.`keterangan` AS `keterangan`, `ju`.`jenis_jurnal` AS `jenis_jurnal`, `ju`.`sumber` AS `sumber`, `ju`.`referensi_sumber` AS `referensi_sumber`, `dju`.`baris_ke` AS `baris_ke`, `ka`.`id` AS `akun_id`, `ka`.`kode_akun` AS `kode_akun`, `ka`.`nama_akun` AS `nama_akun`, `ka`.`kelas` AS `kelas`, `kb`.`id` AS `kode_bantu_id`, `kb`.`kode_bantu` AS `kode_bantu`, `kb`.`nama` AS `nama_pihak`, `dju`.`debet` AS `debet`, `dju`.`kredit` AS `kredit` FROM (((`jurnal_umum` `ju` join `detail_jurnal_umum` `dju` on((`dju`.`jurnal_umum_id` = `ju`.`id`))) join `kode_akun` `ka` on((`ka`.`id` = `dju`.`akun_id`))) left join `kode_bantu` `kb` on((`kb`.`id` = `dju`.`kode_bantu_id`))) ORDER BY `ju`.`tanggal` ASC, `ju`.`id` ASC, `dju`.`baris_ke` ASC ;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `anggaran`
--
ALTER TABLE `anggaran`
  ADD CONSTRAINT `fk_anggaran_akun` FOREIGN KEY (`akun_id`) REFERENCES `kode_akun` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_anggaran_proyek` FOREIGN KEY (`proyek_id`) REFERENCES `daftar_proyek` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `daftar_aset_tetap`
--
ALTER TABLE `daftar_aset_tetap`
  ADD CONSTRAINT `fk_aset_akum` FOREIGN KEY (`akun_akumulasi_id`) REFERENCES `kode_akun` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_aset_akun` FOREIGN KEY (`akun_aset_id`) REFERENCES `kode_akun` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_aset_beban` FOREIGN KEY (`akun_beban_id`) REFERENCES `kode_akun` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_aset_kategori` FOREIGN KEY (`kategori_aset_id`) REFERENCES `kategori_aset` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_aset_trx_beli` FOREIGN KEY (`transaksi_beli_id`) REFERENCES `input_transaksi` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_aset_trx_lepas` FOREIGN KEY (`transaksi_lepas_id`) REFERENCES `input_transaksi` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_jurnal_umum`
--
ALTER TABLE `detail_jurnal_umum`
  ADD CONSTRAINT `fk_detail_jurnal_akun` FOREIGN KEY (`akun_id`) REFERENCES `kode_akun` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_jurnal_bantu` FOREIGN KEY (`kode_bantu_id`) REFERENCES `kode_bantu` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_jurnal_header` FOREIGN KEY (`jurnal_umum_id`) REFERENCES `jurnal_umum` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `hak_akses_role`
--
ALTER TABLE `hak_akses_role`
  ADD CONSTRAINT `fk_hak_akses_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `input_transaksi`
--
ALTER TABLE `input_transaksi`
  ADD CONSTRAINT `fk_trx_akun_lawan` FOREIGN KEY (`akun_lawan_id`) REFERENCES `kode_akun` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_trx_aset_tetap` FOREIGN KEY (`aset_tetap_id`) REFERENCES `daftar_aset_tetap` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_trx_jenis` FOREIGN KEY (`jenis_transaksi_id`) REFERENCES `jenis_transaksi` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_trx_kategori_aset` FOREIGN KEY (`kategori_aset_id`) REFERENCES `kategori_aset` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_trx_kode_bantu` FOREIGN KEY (`kode_bantu_id`) REFERENCES `kode_bantu` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_trx_perlengkapan` FOREIGN KEY (`perlengkapan_id`) REFERENCES `perlengkapan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_trx_proyek` FOREIGN KEY (`proyek_id`) REFERENCES `daftar_proyek` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_trx_ref_batal` FOREIGN KEY (`ref_transaksi_batal_id`) REFERENCES `input_transaksi` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_trx_ref_faktur` FOREIGN KEY (`ref_faktur_id`) REFERENCES `piutang_utang` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_trx_rekening` FOREIGN KEY (`rekening_bank_id`) REFERENCES `rekening_kas_bank` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_trx_rincian_akun` FOREIGN KEY (`rincian_akun_id`) REFERENCES `kode_akun` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_trx_user` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `jurnal_umum`
--
ALTER TABLE `jurnal_umum`
  ADD CONSTRAINT `fk_jurnal_trx` FOREIGN KEY (`transaksi_id`) REFERENCES `input_transaksi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_jurnal_user` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kategori_aset`
--
ALTER TABLE `kategori_aset`
  ADD CONSTRAINT `fk_kat_akun_akum` FOREIGN KEY (`akun_akumulasi_id`) REFERENCES `kode_akun` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kat_akun_aset` FOREIGN KEY (`akun_aset_id`) REFERENCES `kode_akun` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kat_akun_beban` FOREIGN KEY (`akun_beban_susut_id`) REFERENCES `kode_akun` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penyusutan`
--
ALTER TABLE `penyusutan`
  ADD CONSTRAINT `fk_penyusutan_aset` FOREIGN KEY (`aset_tetap_id`) REFERENCES `daftar_aset_tetap` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_penyusutan_jurnal` FOREIGN KEY (`jurnal_umum_id`) REFERENCES `jurnal_umum` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `perlengkapan`
--
ALTER TABLE `perlengkapan`
  ADD CONSTRAINT `fk_perlengkapan_akun_beban` FOREIGN KEY (`akun_beban_id`) REFERENCES `kode_akun` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_perlengkapan_akun_stok` FOREIGN KEY (`akun_stok_id`) REFERENCES `kode_akun` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `piutang_utang`
--
ALTER TABLE `piutang_utang`
  ADD CONSTRAINT `fk_faktur_kode_bantu` FOREIGN KEY (`kode_bantu_id`) REFERENCES `kode_bantu` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_faktur_saldo_awal` FOREIGN KEY (`saldo_awal_bantu_id`) REFERENCES `saldo_awal_bantu` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_faktur_trx_sumber` FOREIGN KEY (`transaksi_sumber_id`) REFERENCES `input_transaksi` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `rekening_kas_bank`
--
ALTER TABLE `rekening_kas_bank`
  ADD CONSTRAINT `fk_rekening_akun` FOREIGN KEY (`akun_id`) REFERENCES `kode_akun` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `saldo_awal_akun`
--
ALTER TABLE `saldo_awal_akun`
  ADD CONSTRAINT `fk_saldo_awal_akun` FOREIGN KEY (`akun_id`) REFERENCES `kode_akun` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `saldo_awal_bantu`
--
ALTER TABLE `saldo_awal_bantu`
  ADD CONSTRAINT `fk_saldo_awal_bantu` FOREIGN KEY (`kode_bantu_id`) REFERENCES `kode_bantu` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
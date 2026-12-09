-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 09 Des 2026 pada 07.54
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
(3, 2, 1, 1, NULL, 200000.00, 0.00),
(4, 2, 2, 80, NULL, 0.00, 200000.00),
(5, 3, 1, 1, NULL, 200000.00, 0.00),
(6, 3, 2, 54, NULL, 0.00, 200000.00),
(7, 4, 1, 2, NULL, 800000.00, 0.00),
(8, 4, 2, 54, NULL, 0.00, 800000.00),
(9, 5, 1, 3, 1, 300000.00, 0.00),
(10, 5, 2, 54, NULL, 0.00, 300000.00),
(11, 6, 1, 3, 1, 0.00, 300000.00),
(12, 6, 2, 54, NULL, 300000.00, 0.00),
(13, 7, 1, 60, NULL, 0.00, 0.00),
(14, 7, 2, 11, NULL, 0.00, 0.00),
(15, 8, 1, 60, NULL, 0.00, 0.00),
(16, 8, 2, 11, NULL, 0.00, 0.00),
(17, 9, 1, 60, NULL, 0.00, 0.00),
(18, 9, 2, 11, NULL, 0.00, 0.00),
(19, 10, 1, 61, NULL, 37458.00, 0.00),
(20, 10, 2, 13, NULL, 0.00, 37458.00),
(21, 11, 1, 61, NULL, 37458.00, 0.00),
(22, 11, 2, 13, NULL, 0.00, 37458.00),
(23, 12, 1, 61, NULL, 37458.00, 0.00),
(24, 12, 2, 13, NULL, 0.00, 37458.00),
(25, 13, 1, 62, NULL, 6188.00, 0.00),
(26, 13, 2, 15, NULL, 0.00, 6188.00),
(27, 14, 1, 62, NULL, 6188.00, 0.00),
(28, 14, 2, 15, NULL, 0.00, 6188.00),
(29, 15, 1, 62, NULL, 6188.00, 0.00),
(30, 15, 2, 15, NULL, 0.00, 6188.00),
(31, 16, 1, 63, NULL, 2500.00, 0.00),
(32, 16, 2, 17, NULL, 0.00, 2500.00),
(33, 17, 1, 63, NULL, 2500.00, 0.00),
(34, 17, 2, 17, NULL, 0.00, 2500.00),
(35, 18, 1, 63, NULL, 2500.00, 0.00),
(36, 18, 2, 17, NULL, 0.00, 2500.00),
(37, 19, 1, 64, NULL, 28769.00, 0.00),
(38, 19, 2, 19, NULL, 0.00, 28769.00),
(39, 20, 1, 64, NULL, 28769.00, 0.00),
(40, 20, 2, 19, NULL, 0.00, 28769.00),
(41, 21, 1, 64, NULL, 28769.00, 0.00),
(42, 21, 2, 19, NULL, 0.00, 28769.00),
(43, 22, 1, 65, NULL, 6021.00, 0.00),
(44, 22, 2, 21, NULL, 0.00, 6021.00),
(45, 23, 1, 65, NULL, 6021.00, 0.00),
(46, 23, 2, 21, NULL, 0.00, 6021.00),
(47, 24, 1, 65, NULL, 6021.00, 0.00),
(48, 24, 2, 21, NULL, 0.00, 6021.00),
(49, 25, 1, 66, NULL, 26563.00, 0.00),
(50, 25, 2, 23, NULL, 0.00, 26563.00),
(51, 26, 1, 66, NULL, 26563.00, 0.00),
(52, 26, 2, 23, NULL, 0.00, 26563.00),
(53, 27, 1, 66, NULL, 26563.00, 0.00),
(54, 27, 2, 23, NULL, 0.00, 26563.00),
(55, 28, 1, 67, NULL, 24647.00, 0.00),
(56, 28, 2, 25, NULL, 0.00, 24647.00),
(57, 29, 1, 67, NULL, 24647.00, 0.00),
(58, 29, 2, 25, NULL, 0.00, 24647.00),
(59, 30, 1, 67, NULL, 24647.00, 0.00),
(60, 30, 2, 25, NULL, 0.00, 24647.00),
(61, 31, 1, 68, NULL, 26164.00, 0.00),
(62, 31, 2, 27, NULL, 0.00, 26164.00),
(63, 32, 1, 68, NULL, 26164.00, 0.00),
(64, 32, 2, 27, NULL, 0.00, 26164.00),
(65, 33, 1, 68, NULL, 26164.00, 0.00),
(66, 33, 2, 27, NULL, 0.00, 26164.00),
(67, 34, 1, 69, NULL, 9292.00, 0.00),
(68, 34, 2, 29, NULL, 0.00, 9292.00),
(69, 35, 1, 69, NULL, 9292.00, 0.00),
(70, 35, 2, 29, NULL, 0.00, 9292.00),
(71, 36, 1, 69, NULL, 9292.00, 0.00),
(72, 36, 2, 29, NULL, 0.00, 9292.00),
(73, 37, 1, 70, NULL, 6133.00, 0.00),
(74, 37, 2, 31, NULL, 0.00, 6133.00),
(75, 38, 1, 70, NULL, 6133.00, 0.00),
(76, 38, 2, 31, NULL, 0.00, 6133.00),
(77, 39, 1, 70, NULL, 6133.00, 0.00),
(78, 39, 2, 31, NULL, 0.00, 6133.00),
(79, 40, 1, 71, NULL, 1667.00, 0.00),
(80, 40, 2, 33, NULL, 0.00, 1667.00),
(81, 41, 1, 71, NULL, 1667.00, 0.00),
(82, 41, 2, 33, NULL, 0.00, 1667.00),
(83, 42, 1, 71, NULL, 1667.00, 0.00),
(84, 42, 2, 33, NULL, 0.00, 1667.00),
(85, 43, 1, 72, NULL, 1352.00, 0.00),
(86, 43, 2, 35, NULL, 0.00, 1352.00),
(87, 44, 1, 72, NULL, 1352.00, 0.00),
(88, 44, 2, 35, NULL, 0.00, 1352.00),
(89, 45, 1, 72, NULL, 1352.00, 0.00),
(90, 45, 2, 35, NULL, 0.00, 1352.00),
(91, 46, 1, 73, NULL, 825.00, 0.00),
(92, 46, 2, 37, NULL, 0.00, 825.00),
(93, 47, 1, 73, NULL, 825.00, 0.00),
(94, 47, 2, 37, NULL, 0.00, 825.00),
(95, 48, 1, 73, NULL, 825.00, 0.00),
(96, 48, 2, 37, NULL, 0.00, 825.00),
(97, 49, 1, 60, NULL, 0.00, 0.00),
(98, 49, 2, 11, NULL, 0.00, 0.00),
(99, 50, 1, 61, NULL, 37458.00, 0.00),
(100, 50, 2, 13, NULL, 0.00, 37458.00),
(101, 51, 1, 62, NULL, 6188.00, 0.00),
(102, 51, 2, 15, NULL, 0.00, 6188.00),
(103, 52, 1, 63, NULL, 2500.00, 0.00),
(104, 52, 2, 17, NULL, 0.00, 2500.00),
(105, 53, 1, 64, NULL, 28769.00, 0.00),
(106, 53, 2, 19, NULL, 0.00, 28769.00),
(107, 54, 1, 65, NULL, 6021.00, 0.00),
(108, 54, 2, 21, NULL, 0.00, 6021.00),
(109, 55, 1, 66, NULL, 26563.00, 0.00),
(110, 55, 2, 23, NULL, 0.00, 26563.00),
(111, 56, 1, 67, NULL, 24647.00, 0.00),
(112, 56, 2, 25, NULL, 0.00, 24647.00),
(113, 57, 1, 68, NULL, 26164.00, 0.00),
(114, 57, 2, 27, NULL, 0.00, 26164.00),
(115, 58, 1, 69, NULL, 9292.00, 0.00),
(116, 58, 2, 29, NULL, 0.00, 9292.00),
(117, 59, 1, 70, NULL, 6133.00, 0.00),
(118, 59, 2, 31, NULL, 0.00, 6133.00),
(119, 60, 1, 71, NULL, 1667.00, 0.00),
(120, 60, 2, 33, NULL, 0.00, 1667.00),
(121, 61, 1, 72, NULL, 1352.00, 0.00),
(122, 61, 2, 35, NULL, 0.00, 1352.00),
(123, 62, 1, 73, NULL, 825.00, 0.00),
(124, 62, 2, 37, NULL, 0.00, 825.00),
(125, 63, 1, 60, NULL, 114583.00, 0.00),
(126, 63, 2, 11, NULL, 0.00, 114583.00),
(127, 64, 1, 60, NULL, 114583.00, 0.00),
(128, 64, 2, 11, NULL, 0.00, 114583.00),
(129, 65, 1, 60, NULL, 114583.00, 0.00),
(130, 65, 2, 11, NULL, 0.00, 114583.00),
(131, 66, 1, 60, NULL, 114583.00, 0.00),
(132, 66, 2, 11, NULL, 0.00, 114583.00),
(133, 67, 1, 60, NULL, 114583.00, 0.00),
(134, 67, 2, 11, NULL, 0.00, 114583.00),
(135, 68, 1, 60, NULL, 114583.00, 0.00),
(136, 68, 2, 11, NULL, 0.00, 114583.00),
(137, 69, 1, 60, NULL, 114583.00, 0.00),
(138, 69, 2, 11, NULL, 0.00, 114583.00),
(139, 70, 1, 60, NULL, 114583.00, 0.00),
(140, 70, 2, 11, NULL, 0.00, 114583.00),
(141, 71, 1, 60, NULL, 114583.00, 0.00),
(142, 71, 2, 11, NULL, 0.00, 114583.00),
(143, 72, 1, 60, NULL, 114583.00, 0.00),
(144, 72, 2, 11, NULL, 0.00, 114583.00),
(145, 73, 1, 60, NULL, 114583.00, 0.00),
(146, 73, 2, 11, NULL, 0.00, 114583.00),
(147, 74, 1, 60, NULL, 114583.00, 0.00),
(148, 74, 2, 11, NULL, 0.00, 114583.00),
(149, 75, 1, 61, NULL, 37458.00, 0.00),
(150, 75, 2, 13, NULL, 0.00, 37458.00),
(151, 76, 1, 61, NULL, 37458.00, 0.00),
(152, 76, 2, 13, NULL, 0.00, 37458.00),
(153, 77, 1, 61, NULL, 37458.00, 0.00),
(154, 77, 2, 13, NULL, 0.00, 37458.00),
(155, 78, 1, 61, NULL, 37458.00, 0.00),
(156, 78, 2, 13, NULL, 0.00, 37458.00),
(157, 79, 1, 61, NULL, 37458.00, 0.00),
(158, 79, 2, 13, NULL, 0.00, 37458.00),
(159, 80, 1, 61, NULL, 37458.00, 0.00),
(160, 80, 2, 13, NULL, 0.00, 37458.00),
(161, 81, 1, 61, NULL, 37458.00, 0.00),
(162, 81, 2, 13, NULL, 0.00, 37458.00),
(163, 82, 1, 61, NULL, 37458.00, 0.00),
(164, 82, 2, 13, NULL, 0.00, 37458.00),
(165, 83, 1, 61, NULL, 37458.00, 0.00),
(166, 83, 2, 13, NULL, 0.00, 37458.00),
(167, 84, 1, 61, NULL, 37458.00, 0.00),
(168, 84, 2, 13, NULL, 0.00, 37458.00),
(169, 85, 1, 61, NULL, 37458.00, 0.00),
(170, 85, 2, 13, NULL, 0.00, 37458.00),
(171, 86, 1, 61, NULL, 37458.00, 0.00),
(172, 86, 2, 13, NULL, 0.00, 37458.00),
(173, 87, 1, 62, NULL, 6188.00, 0.00),
(174, 87, 2, 15, NULL, 0.00, 6188.00),
(175, 88, 1, 62, NULL, 6188.00, 0.00),
(176, 88, 2, 15, NULL, 0.00, 6188.00),
(177, 89, 1, 62, NULL, 6188.00, 0.00),
(178, 89, 2, 15, NULL, 0.00, 6188.00),
(179, 90, 1, 62, NULL, 6188.00, 0.00),
(180, 90, 2, 15, NULL, 0.00, 6188.00),
(181, 91, 1, 62, NULL, 6188.00, 0.00),
(182, 91, 2, 15, NULL, 0.00, 6188.00),
(183, 92, 1, 62, NULL, 6188.00, 0.00),
(184, 92, 2, 15, NULL, 0.00, 6188.00),
(185, 93, 1, 62, NULL, 6188.00, 0.00),
(186, 93, 2, 15, NULL, 0.00, 6188.00),
(187, 94, 1, 62, NULL, 6188.00, 0.00),
(188, 94, 2, 15, NULL, 0.00, 6188.00),
(189, 95, 1, 62, NULL, 6188.00, 0.00),
(190, 95, 2, 15, NULL, 0.00, 6188.00),
(191, 96, 1, 62, NULL, 6188.00, 0.00),
(192, 96, 2, 15, NULL, 0.00, 6188.00),
(193, 97, 1, 62, NULL, 6188.00, 0.00),
(194, 97, 2, 15, NULL, 0.00, 6188.00),
(195, 98, 1, 62, NULL, 6188.00, 0.00),
(196, 98, 2, 15, NULL, 0.00, 6188.00),
(197, 99, 1, 63, NULL, 2500.00, 0.00),
(198, 99, 2, 17, NULL, 0.00, 2500.00),
(199, 100, 1, 63, NULL, 2500.00, 0.00),
(200, 100, 2, 17, NULL, 0.00, 2500.00),
(201, 101, 1, 63, NULL, 2500.00, 0.00),
(202, 101, 2, 17, NULL, 0.00, 2500.00),
(203, 102, 1, 63, NULL, 2500.00, 0.00),
(204, 102, 2, 17, NULL, 0.00, 2500.00),
(205, 103, 1, 63, NULL, 2500.00, 0.00),
(206, 103, 2, 17, NULL, 0.00, 2500.00),
(207, 104, 1, 63, NULL, 2500.00, 0.00),
(208, 104, 2, 17, NULL, 0.00, 2500.00),
(209, 105, 1, 63, NULL, 2500.00, 0.00),
(210, 105, 2, 17, NULL, 0.00, 2500.00),
(211, 106, 1, 63, NULL, 2500.00, 0.00),
(212, 106, 2, 17, NULL, 0.00, 2500.00),
(213, 107, 1, 63, NULL, 2500.00, 0.00),
(214, 107, 2, 17, NULL, 0.00, 2500.00),
(215, 108, 1, 63, NULL, 2500.00, 0.00),
(216, 108, 2, 17, NULL, 0.00, 2500.00),
(217, 109, 1, 63, NULL, 2500.00, 0.00),
(218, 109, 2, 17, NULL, 0.00, 2500.00),
(219, 110, 1, 63, NULL, 2500.00, 0.00),
(220, 110, 2, 17, NULL, 0.00, 2500.00),
(221, 111, 1, 64, NULL, 28769.00, 0.00),
(222, 111, 2, 19, NULL, 0.00, 28769.00),
(223, 112, 1, 64, NULL, 28769.00, 0.00),
(224, 112, 2, 19, NULL, 0.00, 28769.00),
(225, 113, 1, 64, NULL, 28769.00, 0.00),
(226, 113, 2, 19, NULL, 0.00, 28769.00),
(227, 114, 1, 64, NULL, 28769.00, 0.00),
(228, 114, 2, 19, NULL, 0.00, 28769.00),
(229, 115, 1, 64, NULL, 28769.00, 0.00),
(230, 115, 2, 19, NULL, 0.00, 28769.00),
(231, 116, 1, 64, NULL, 28769.00, 0.00),
(232, 116, 2, 19, NULL, 0.00, 28769.00),
(233, 117, 1, 64, NULL, 28769.00, 0.00),
(234, 117, 2, 19, NULL, 0.00, 28769.00),
(235, 118, 1, 64, NULL, 28769.00, 0.00),
(236, 118, 2, 19, NULL, 0.00, 28769.00),
(237, 119, 1, 64, NULL, 28769.00, 0.00),
(238, 119, 2, 19, NULL, 0.00, 28769.00),
(239, 120, 1, 64, NULL, 28769.00, 0.00),
(240, 120, 2, 19, NULL, 0.00, 28769.00),
(241, 121, 1, 64, NULL, 28769.00, 0.00),
(242, 121, 2, 19, NULL, 0.00, 28769.00),
(243, 122, 1, 64, NULL, 28769.00, 0.00),
(244, 122, 2, 19, NULL, 0.00, 28769.00),
(245, 123, 1, 65, NULL, 6021.00, 0.00),
(246, 123, 2, 21, NULL, 0.00, 6021.00),
(247, 124, 1, 65, NULL, 6021.00, 0.00),
(248, 124, 2, 21, NULL, 0.00, 6021.00),
(249, 125, 1, 65, NULL, 6021.00, 0.00),
(250, 125, 2, 21, NULL, 0.00, 6021.00),
(251, 126, 1, 65, NULL, 6021.00, 0.00),
(252, 126, 2, 21, NULL, 0.00, 6021.00),
(253, 127, 1, 65, NULL, 6021.00, 0.00),
(254, 127, 2, 21, NULL, 0.00, 6021.00),
(255, 128, 1, 65, NULL, 6021.00, 0.00),
(256, 128, 2, 21, NULL, 0.00, 6021.00),
(257, 129, 1, 65, NULL, 6021.00, 0.00),
(258, 129, 2, 21, NULL, 0.00, 6021.00),
(259, 130, 1, 65, NULL, 6021.00, 0.00),
(260, 130, 2, 21, NULL, 0.00, 6021.00),
(261, 131, 1, 65, NULL, 6021.00, 0.00),
(262, 131, 2, 21, NULL, 0.00, 6021.00),
(263, 132, 1, 65, NULL, 6021.00, 0.00),
(264, 132, 2, 21, NULL, 0.00, 6021.00),
(265, 133, 1, 65, NULL, 6021.00, 0.00),
(266, 133, 2, 21, NULL, 0.00, 6021.00),
(267, 134, 1, 65, NULL, 6021.00, 0.00),
(268, 134, 2, 21, NULL, 0.00, 6021.00),
(269, 135, 1, 66, NULL, 26563.00, 0.00),
(270, 135, 2, 23, NULL, 0.00, 26563.00),
(271, 136, 1, 66, NULL, 26563.00, 0.00),
(272, 136, 2, 23, NULL, 0.00, 26563.00),
(273, 137, 1, 66, NULL, 26563.00, 0.00),
(274, 137, 2, 23, NULL, 0.00, 26563.00),
(275, 138, 1, 66, NULL, 26563.00, 0.00),
(276, 138, 2, 23, NULL, 0.00, 26563.00),
(277, 139, 1, 66, NULL, 26563.00, 0.00),
(278, 139, 2, 23, NULL, 0.00, 26563.00),
(279, 140, 1, 66, NULL, 26563.00, 0.00),
(280, 140, 2, 23, NULL, 0.00, 26563.00),
(281, 141, 1, 66, NULL, 26563.00, 0.00),
(282, 141, 2, 23, NULL, 0.00, 26563.00),
(283, 142, 1, 66, NULL, 26563.00, 0.00),
(284, 142, 2, 23, NULL, 0.00, 26563.00),
(285, 143, 1, 66, NULL, 26563.00, 0.00),
(286, 143, 2, 23, NULL, 0.00, 26563.00),
(287, 144, 1, 66, NULL, 26563.00, 0.00),
(288, 144, 2, 23, NULL, 0.00, 26563.00),
(289, 145, 1, 66, NULL, 26563.00, 0.00),
(290, 145, 2, 23, NULL, 0.00, 26563.00),
(291, 146, 1, 66, NULL, 26563.00, 0.00),
(292, 146, 2, 23, NULL, 0.00, 26563.00),
(293, 147, 1, 67, NULL, 24647.00, 0.00),
(294, 147, 2, 25, NULL, 0.00, 24647.00),
(295, 148, 1, 67, NULL, 24647.00, 0.00),
(296, 148, 2, 25, NULL, 0.00, 24647.00),
(297, 149, 1, 67, NULL, 24647.00, 0.00),
(298, 149, 2, 25, NULL, 0.00, 24647.00),
(299, 150, 1, 67, NULL, 24647.00, 0.00),
(300, 150, 2, 25, NULL, 0.00, 24647.00),
(301, 151, 1, 67, NULL, 24647.00, 0.00),
(302, 151, 2, 25, NULL, 0.00, 24647.00),
(303, 152, 1, 67, NULL, 24647.00, 0.00),
(304, 152, 2, 25, NULL, 0.00, 24647.00),
(305, 153, 1, 67, NULL, 24647.00, 0.00),
(306, 153, 2, 25, NULL, 0.00, 24647.00),
(307, 154, 1, 67, NULL, 24647.00, 0.00),
(308, 154, 2, 25, NULL, 0.00, 24647.00),
(309, 155, 1, 67, NULL, 24647.00, 0.00),
(310, 155, 2, 25, NULL, 0.00, 24647.00),
(311, 156, 1, 67, NULL, 24647.00, 0.00),
(312, 156, 2, 25, NULL, 0.00, 24647.00),
(313, 157, 1, 67, NULL, 24647.00, 0.00),
(314, 157, 2, 25, NULL, 0.00, 24647.00),
(315, 158, 1, 67, NULL, 24647.00, 0.00),
(316, 158, 2, 25, NULL, 0.00, 24647.00),
(317, 159, 1, 68, NULL, 26164.00, 0.00),
(318, 159, 2, 27, NULL, 0.00, 26164.00),
(319, 160, 1, 68, NULL, 26164.00, 0.00),
(320, 160, 2, 27, NULL, 0.00, 26164.00),
(321, 161, 1, 68, NULL, 26164.00, 0.00),
(322, 161, 2, 27, NULL, 0.00, 26164.00),
(323, 162, 1, 68, NULL, 26164.00, 0.00),
(324, 162, 2, 27, NULL, 0.00, 26164.00),
(325, 163, 1, 68, NULL, 26164.00, 0.00),
(326, 163, 2, 27, NULL, 0.00, 26164.00),
(327, 164, 1, 68, NULL, 26164.00, 0.00),
(328, 164, 2, 27, NULL, 0.00, 26164.00),
(329, 165, 1, 68, NULL, 26164.00, 0.00),
(330, 165, 2, 27, NULL, 0.00, 26164.00),
(331, 166, 1, 68, NULL, 26164.00, 0.00),
(332, 166, 2, 27, NULL, 0.00, 26164.00),
(333, 167, 1, 68, NULL, 26164.00, 0.00),
(334, 167, 2, 27, NULL, 0.00, 26164.00),
(335, 168, 1, 68, NULL, 26164.00, 0.00),
(336, 168, 2, 27, NULL, 0.00, 26164.00),
(337, 169, 1, 68, NULL, 26164.00, 0.00),
(338, 169, 2, 27, NULL, 0.00, 26164.00),
(339, 170, 1, 68, NULL, 26164.00, 0.00),
(340, 170, 2, 27, NULL, 0.00, 26164.00),
(341, 171, 1, 69, NULL, 9292.00, 0.00),
(342, 171, 2, 29, NULL, 0.00, 9292.00),
(343, 172, 1, 69, NULL, 9292.00, 0.00),
(344, 172, 2, 29, NULL, 0.00, 9292.00),
(345, 173, 1, 69, NULL, 9292.00, 0.00),
(346, 173, 2, 29, NULL, 0.00, 9292.00),
(347, 174, 1, 69, NULL, 9292.00, 0.00),
(348, 174, 2, 29, NULL, 0.00, 9292.00),
(349, 175, 1, 69, NULL, 9292.00, 0.00),
(350, 175, 2, 29, NULL, 0.00, 9292.00),
(351, 176, 1, 69, NULL, 9292.00, 0.00),
(352, 176, 2, 29, NULL, 0.00, 9292.00),
(353, 177, 1, 69, NULL, 9292.00, 0.00),
(354, 177, 2, 29, NULL, 0.00, 9292.00),
(355, 178, 1, 69, NULL, 9292.00, 0.00),
(356, 178, 2, 29, NULL, 0.00, 9292.00),
(357, 179, 1, 69, NULL, 9292.00, 0.00),
(358, 179, 2, 29, NULL, 0.00, 9292.00),
(359, 180, 1, 69, NULL, 9292.00, 0.00),
(360, 180, 2, 29, NULL, 0.00, 9292.00),
(361, 181, 1, 69, NULL, 9292.00, 0.00),
(362, 181, 2, 29, NULL, 0.00, 9292.00),
(363, 182, 1, 69, NULL, 9292.00, 0.00),
(364, 182, 2, 29, NULL, 0.00, 9292.00),
(365, 183, 1, 70, NULL, 6133.00, 0.00),
(366, 183, 2, 31, NULL, 0.00, 6133.00),
(367, 184, 1, 70, NULL, 6133.00, 0.00),
(368, 184, 2, 31, NULL, 0.00, 6133.00),
(369, 185, 1, 70, NULL, 6133.00, 0.00),
(370, 185, 2, 31, NULL, 0.00, 6133.00),
(371, 186, 1, 70, NULL, 6133.00, 0.00),
(372, 186, 2, 31, NULL, 0.00, 6133.00),
(373, 187, 1, 70, NULL, 6133.00, 0.00),
(374, 187, 2, 31, NULL, 0.00, 6133.00),
(375, 188, 1, 70, NULL, 6133.00, 0.00),
(376, 188, 2, 31, NULL, 0.00, 6133.00),
(377, 189, 1, 70, NULL, 6133.00, 0.00),
(378, 189, 2, 31, NULL, 0.00, 6133.00),
(379, 190, 1, 70, NULL, 6133.00, 0.00),
(380, 190, 2, 31, NULL, 0.00, 6133.00),
(381, 191, 1, 70, NULL, 6133.00, 0.00),
(382, 191, 2, 31, NULL, 0.00, 6133.00),
(383, 192, 1, 70, NULL, 6133.00, 0.00),
(384, 192, 2, 31, NULL, 0.00, 6133.00),
(385, 193, 1, 70, NULL, 6133.00, 0.00),
(386, 193, 2, 31, NULL, 0.00, 6133.00),
(387, 194, 1, 70, NULL, 6133.00, 0.00),
(388, 194, 2, 31, NULL, 0.00, 6133.00),
(389, 195, 1, 71, NULL, 1667.00, 0.00),
(390, 195, 2, 33, NULL, 0.00, 1667.00),
(391, 196, 1, 71, NULL, 1667.00, 0.00),
(392, 196, 2, 33, NULL, 0.00, 1667.00),
(393, 197, 1, 71, NULL, 1667.00, 0.00),
(394, 197, 2, 33, NULL, 0.00, 1667.00),
(395, 198, 1, 71, NULL, 1667.00, 0.00),
(396, 198, 2, 33, NULL, 0.00, 1667.00),
(397, 199, 1, 71, NULL, 1667.00, 0.00),
(398, 199, 2, 33, NULL, 0.00, 1667.00),
(399, 200, 1, 71, NULL, 1667.00, 0.00),
(400, 200, 2, 33, NULL, 0.00, 1667.00),
(401, 201, 1, 71, NULL, 1667.00, 0.00),
(402, 201, 2, 33, NULL, 0.00, 1667.00),
(403, 202, 1, 71, NULL, 1667.00, 0.00),
(404, 202, 2, 33, NULL, 0.00, 1667.00),
(405, 203, 1, 71, NULL, 1667.00, 0.00),
(406, 203, 2, 33, NULL, 0.00, 1667.00),
(407, 204, 1, 71, NULL, 1667.00, 0.00),
(408, 204, 2, 33, NULL, 0.00, 1667.00),
(409, 205, 1, 71, NULL, 1667.00, 0.00),
(410, 205, 2, 33, NULL, 0.00, 1667.00),
(411, 206, 1, 71, NULL, 1667.00, 0.00),
(412, 206, 2, 33, NULL, 0.00, 1667.00),
(413, 207, 1, 72, NULL, 1352.00, 0.00),
(414, 207, 2, 35, NULL, 0.00, 1352.00),
(415, 208, 1, 72, NULL, 1352.00, 0.00),
(416, 208, 2, 35, NULL, 0.00, 1352.00),
(417, 209, 1, 72, NULL, 1352.00, 0.00),
(418, 209, 2, 35, NULL, 0.00, 1352.00),
(419, 210, 1, 72, NULL, 1352.00, 0.00),
(420, 210, 2, 35, NULL, 0.00, 1352.00),
(421, 211, 1, 72, NULL, 1352.00, 0.00),
(422, 211, 2, 35, NULL, 0.00, 1352.00),
(423, 212, 1, 72, NULL, 1352.00, 0.00),
(424, 212, 2, 35, NULL, 0.00, 1352.00),
(425, 213, 1, 72, NULL, 1352.00, 0.00),
(426, 213, 2, 35, NULL, 0.00, 1352.00),
(427, 214, 1, 72, NULL, 1352.00, 0.00),
(428, 214, 2, 35, NULL, 0.00, 1352.00),
(429, 215, 1, 72, NULL, 1352.00, 0.00),
(430, 215, 2, 35, NULL, 0.00, 1352.00),
(431, 216, 1, 72, NULL, 1352.00, 0.00),
(432, 216, 2, 35, NULL, 0.00, 1352.00),
(433, 217, 1, 72, NULL, 1352.00, 0.00),
(434, 217, 2, 35, NULL, 0.00, 1352.00),
(435, 218, 1, 72, NULL, 1352.00, 0.00),
(436, 218, 2, 35, NULL, 0.00, 1352.00),
(437, 219, 1, 73, NULL, 825.00, 0.00),
(438, 219, 2, 37, NULL, 0.00, 825.00),
(439, 220, 1, 73, NULL, 825.00, 0.00),
(440, 220, 2, 37, NULL, 0.00, 825.00),
(441, 221, 1, 73, NULL, 825.00, 0.00),
(442, 221, 2, 37, NULL, 0.00, 825.00),
(443, 222, 1, 73, NULL, 825.00, 0.00),
(444, 222, 2, 37, NULL, 0.00, 825.00),
(445, 223, 1, 73, NULL, 825.00, 0.00),
(446, 223, 2, 37, NULL, 0.00, 825.00),
(447, 224, 1, 73, NULL, 825.00, 0.00),
(448, 224, 2, 37, NULL, 0.00, 825.00),
(449, 225, 1, 73, NULL, 825.00, 0.00),
(450, 225, 2, 37, NULL, 0.00, 825.00),
(451, 226, 1, 73, NULL, 825.00, 0.00),
(452, 226, 2, 37, NULL, 0.00, 825.00),
(453, 227, 1, 73, NULL, 825.00, 0.00),
(454, 227, 2, 37, NULL, 0.00, 825.00),
(455, 228, 1, 73, NULL, 825.00, 0.00),
(456, 228, 2, 37, NULL, 0.00, 825.00),
(457, 229, 1, 73, NULL, 825.00, 0.00),
(458, 229, 2, 37, NULL, 0.00, 825.00),
(459, 230, 1, 73, NULL, 825.00, 0.00),
(460, 230, 2, 37, NULL, 0.00, 825.00);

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
(1, 'TRX-0001', '2026-07-11', 1, 300000.00, 300000.00, 'Penerimaan Jasa Foto Wisuda', 'Bank', 2, 54, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'REG', 'INV-061', 'OK', 1, '2026-11-30 13:04:15', '2026-11-30 13:04:15'),
(2, 'TRX-0002', '2026-07-13', 1, 200000.00, 200000.00, 'Penerimaan Jasa 1 Video Ajar Dosen', 'Kas', 1, 80, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'REG', 'INV-062', 'OK', 1, '2026-11-30 13:07:26', '2026-11-30 13:07:26'),
(3, 'TRX-0003', '2026-07-17', 1, 200000.00, 200000.00, 'Penerimaan Jasa 1 Video Ajar Dosen', 'Kas', 1, 54, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'REG', 'INV-063', 'OK', 1, '2026-11-30 13:08:29', '2026-11-30 13:08:29'),
(4, 'TRX-0004', '2026-07-20', 1, 800000.00, 800000.00, 'Penerimaan Jasa 4 Video Ajar Dosen', 'Bank', 2, 54, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'REG', 'INV-064', 'OK', 1, '2026-11-30 13:09:46', '2026-11-30 13:09:46'),
(5, 'TRX-0005', '2026-09-30', 2, 300000.00, 300000.00, 'Jasa Dokumentasi Wisuda', '-', NULL, 54, NULL, NULL, NULL, NULL, 1, NULL, NULL, '2026-11-30', NULL, NULL, NULL, 'REG', NULL, 'DIBATALKAN', 1, '2026-11-30 13:25:25', '2026-11-30 13:29:19'),
(6, 'TRX-0006', '2026-09-30', 24, 0.00, 0.00, 'Pembatalan TRX-0005', '-', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, NULL, 'COR', NULL, 'OK', 1, '2026-11-30 13:29:19', '2026-11-30 13:29:19');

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
(1, 'TRX-0001', '2026-07-11', 'REG', 'TRX', 1, 'INV-061', 'Penerimaan Jasa Foto Wisuda', 'Input Transaksi TRX-0001', 1, '2026-11-30 13:04:15'),
(2, 'TRX-0002', '2026-07-13', 'REG', 'TRX', 2, 'INV-062', 'Penerimaan Jasa 1 Video Ajar Dosen', 'Input Transaksi TRX-0002', 1, '2026-11-30 13:07:26'),
(3, 'TRX-0003', '2026-07-17', 'REG', 'TRX', 3, 'INV-063', 'Penerimaan Jasa 1 Video Ajar Dosen', 'Input Transaksi TRX-0003', 1, '2026-11-30 13:08:29'),
(4, 'TRX-0004', '2026-07-20', 'REG', 'TRX', 4, 'INV-064', 'Penerimaan Jasa 4 Video Ajar Dosen', 'Input Transaksi TRX-0004', 1, '2026-11-30 13:09:46'),
(5, 'TRX-0005', '2026-09-30', 'REG', 'TRX', 5, 'TRX-0005', 'Jasa Dokumentasi Wisuda', 'Input Transaksi TRX-0005', 1, '2026-11-30 13:25:25'),
(6, 'TRX-0006', '2026-09-30', 'COR', 'TRX', 6, 'TRX-0006', '[KOREKSI TRX-0005] Pembatalan TRX-0005', 'Input Transaksi TRX-0006', 1, '2026-11-30 13:29:19'),
(7, 'DEP-ASET-001-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202609', 'Penyusutan Kamera Sony a6000 09/2026', 'Penyusutan ASET-001 09/2026', 1, '2026-11-30 15:36:48'),
(8, 'DEP-ASET-001-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202610', 'Penyusutan Kamera Sony a6000 10/2026', 'Penyusutan ASET-001 10/2026', 1, '2026-11-30 15:36:48'),
(9, 'DEP-ASET-001-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202611', 'Penyusutan Kamera Sony a6000 11/2026', 'Penyusutan ASET-001 11/2026', 1, '2026-11-30 15:36:48'),
(10, 'DEP-ASET-002-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202609', 'Penyusutan Baterai NP-FW50 09/2026', 'Penyusutan ASET-002 09/2026', 1, '2026-11-30 15:36:48'),
(11, 'DEP-ASET-002-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202610', 'Penyusutan Baterai NP-FW50 10/2026', 'Penyusutan ASET-002 10/2026', 1, '2026-11-30 15:36:48'),
(12, 'DEP-ASET-002-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202611', 'Penyusutan Baterai NP-FW50 11/2026', 'Penyusutan ASET-002 11/2026', 1, '2026-11-30 15:36:48'),
(13, 'DEP-ASET-003-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202609', 'Penyusutan Tripod Kamera 09/2026', 'Penyusutan ASET-003 09/2026', 1, '2026-11-30 15:36:48'),
(14, 'DEP-ASET-003-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202610', 'Penyusutan Tripod Kamera 10/2026', 'Penyusutan ASET-003 10/2026', 1, '2026-11-30 15:36:48'),
(15, 'DEP-ASET-003-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202611', 'Penyusutan Tripod Kamera 11/2026', 'Penyusutan ASET-003 11/2026', 1, '2026-11-30 15:36:48'),
(16, 'DEP-ASET-004-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202609', 'Penyusutan USB Video Capture 09/2026', 'Penyusutan ASET-004 09/2026', 1, '2026-11-30 15:36:48'),
(17, 'DEP-ASET-004-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202610', 'Penyusutan USB Video Capture 10/2026', 'Penyusutan ASET-004 10/2026', 1, '2026-11-30 15:36:48'),
(18, 'DEP-ASET-004-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202611', 'Penyusutan USB Video Capture 11/2026', 'Penyusutan ASET-004 11/2026', 1, '2026-11-30 15:36:48'),
(19, 'DEP-ASET-005-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202609', 'Penyusutan Proyektor 09/2026', 'Penyusutan ASET-005 09/2026', 1, '2026-11-30 15:36:48'),
(20, 'DEP-ASET-005-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202610', 'Penyusutan Proyektor 10/2026', 'Penyusutan ASET-005 10/2026', 1, '2026-11-30 15:36:48'),
(21, 'DEP-ASET-005-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202611', 'Penyusutan Proyektor 11/2026', 'Penyusutan ASET-005 11/2026', 1, '2026-11-30 15:36:48'),
(22, 'DEP-ASET-006-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202609', 'Penyusutan Layar Proyektor 09/2026', 'Penyusutan ASET-006 09/2026', 1, '2026-11-30 15:36:48'),
(23, 'DEP-ASET-006-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202610', 'Penyusutan Layar Proyektor 10/2026', 'Penyusutan ASET-006 10/2026', 1, '2026-11-30 15:36:48'),
(24, 'DEP-ASET-006-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202611', 'Penyusutan Layar Proyektor 11/2026', 'Penyusutan ASET-006 11/2026', 1, '2026-11-30 15:36:48'),
(25, 'DEP-ASET-007-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202609', 'Penyusutan Printer HP DeskJet 2875 09/2026', 'Penyusutan ASET-007 09/2026', 1, '2026-11-30 15:36:48'),
(26, 'DEP-ASET-007-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202610', 'Penyusutan Printer HP DeskJet 2875 10/2026', 'Penyusutan ASET-007 10/2026', 1, '2026-11-30 15:36:48'),
(27, 'DEP-ASET-007-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202611', 'Penyusutan Printer HP DeskJet 2875 11/2026', 'Penyusutan ASET-007 11/2026', 1, '2026-11-30 15:36:48'),
(28, 'DEP-ASET-008-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202609', 'Penyusutan Lighting & Backdrop 09/2026', 'Penyusutan ASET-008 09/2026', 1, '2026-11-30 15:36:48'),
(29, 'DEP-ASET-008-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202610', 'Penyusutan Lighting & Backdrop 10/2026', 'Penyusutan ASET-008 10/2026', 1, '2026-11-30 15:36:48'),
(30, 'DEP-ASET-008-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202611', 'Penyusutan Lighting & Backdrop 11/2026', 'Penyusutan ASET-008 11/2026', 1, '2026-11-30 15:36:48'),
(31, 'DEP-ASET-009-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202609', 'Penyusutan Mic 09/2026', 'Penyusutan ASET-009 09/2026', 1, '2026-11-30 15:36:48'),
(32, 'DEP-ASET-009-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202610', 'Penyusutan Mic 10/2026', 'Penyusutan ASET-009 10/2026', 1, '2026-11-30 15:36:48'),
(33, 'DEP-ASET-009-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202611', 'Penyusutan Mic 11/2026', 'Penyusutan ASET-009 11/2026', 1, '2026-11-30 15:36:48'),
(34, 'DEP-ASET-010-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202609', 'Penyusutan Headphone 09/2026', 'Penyusutan ASET-010 09/2026', 1, '2026-11-30 15:36:48'),
(35, 'DEP-ASET-010-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202610', 'Penyusutan Headphone 10/2026', 'Penyusutan ASET-010 10/2026', 1, '2026-11-30 15:36:48'),
(36, 'DEP-ASET-010-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202611', 'Penyusutan Headphone 11/2026', 'Penyusutan ASET-010 11/2026', 1, '2026-11-30 15:36:48'),
(37, 'DEP-ASET-011-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202609', 'Penyusutan Kabel USB 09/2026', 'Penyusutan ASET-011 09/2026', 1, '2026-11-30 15:36:48'),
(38, 'DEP-ASET-011-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202610', 'Penyusutan Kabel USB 10/2026', 'Penyusutan ASET-011 10/2026', 1, '2026-11-30 15:36:48'),
(39, 'DEP-ASET-011-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202611', 'Penyusutan Kabel USB 11/2026', 'Penyusutan ASET-011 11/2026', 1, '2026-11-30 15:36:48'),
(40, 'DEP-ASET-012-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202609', 'Penyusutan Kabel HDMI 09/2026', 'Penyusutan ASET-012 09/2026', 1, '2026-11-30 15:36:48'),
(41, 'DEP-ASET-012-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202610', 'Penyusutan Kabel HDMI 10/2026', 'Penyusutan ASET-012 10/2026', 1, '2026-11-30 15:36:48'),
(42, 'DEP-ASET-012-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202611', 'Penyusutan Kabel HDMI 11/2026', 'Penyusutan ASET-012 11/2026', 1, '2026-11-30 15:36:48'),
(43, 'DEP-ASET-013-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202609', 'Penyusutan Audio Cable 09/2026', 'Penyusutan ASET-013 09/2026', 1, '2026-11-30 15:36:48'),
(44, 'DEP-ASET-013-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202610', 'Penyusutan Audio Cable 10/2026', 'Penyusutan ASET-013 10/2026', 1, '2026-11-30 15:36:48'),
(45, 'DEP-ASET-013-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202611', 'Penyusutan Audio Cable 11/2026', 'Penyusutan ASET-013 11/2026', 1, '2026-11-30 15:36:48'),
(46, 'DEP-ASET-014-202609', '2026-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202609', 'Penyusutan Chest Holder Phone 09/2026', 'Penyusutan ASET-014 09/2026', 1, '2026-11-30 15:36:48'),
(47, 'DEP-ASET-014-202610', '2026-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202610', 'Penyusutan Chest Holder Phone 10/2026', 'Penyusutan ASET-014 10/2026', 1, '2026-11-30 15:36:48'),
(48, 'DEP-ASET-014-202611', '2026-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202611', 'Penyusutan Chest Holder Phone 11/2026', 'Penyusutan ASET-014 11/2026', 1, '2026-11-30 15:36:48'),
(49, 'DEP-ASET-001-202612', '2026-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202612', 'Penyusutan Kamera Sony a6000 12/2026', 'Penyusutan ASET-001 12/2026', 1, '2026-12-02 09:58:11'),
(50, 'DEP-ASET-002-202612', '2026-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202612', 'Penyusutan Baterai NP-FW50 12/2026', 'Penyusutan ASET-002 12/2026', 1, '2026-12-02 09:58:11'),
(51, 'DEP-ASET-003-202612', '2026-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202612', 'Penyusutan Tripod Kamera 12/2026', 'Penyusutan ASET-003 12/2026', 1, '2026-12-02 09:58:11'),
(52, 'DEP-ASET-004-202612', '2026-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202612', 'Penyusutan USB Video Capture 12/2026', 'Penyusutan ASET-004 12/2026', 1, '2026-12-02 09:58:11'),
(53, 'DEP-ASET-005-202612', '2026-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202612', 'Penyusutan Proyektor 12/2026', 'Penyusutan ASET-005 12/2026', 1, '2026-12-02 09:58:11'),
(54, 'DEP-ASET-006-202612', '2026-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202612', 'Penyusutan Layar Proyektor 12/2026', 'Penyusutan ASET-006 12/2026', 1, '2026-12-02 09:58:11'),
(55, 'DEP-ASET-007-202612', '2026-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202612', 'Penyusutan Printer HP DeskJet 2875 12/2026', 'Penyusutan ASET-007 12/2026', 1, '2026-12-02 09:58:11'),
(56, 'DEP-ASET-008-202612', '2026-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202612', 'Penyusutan Lighting & Backdrop 12/2026', 'Penyusutan ASET-008 12/2026', 1, '2026-12-02 09:58:11'),
(57, 'DEP-ASET-009-202612', '2026-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202612', 'Penyusutan Mic 12/2026', 'Penyusutan ASET-009 12/2026', 1, '2026-12-02 09:58:11'),
(58, 'DEP-ASET-010-202612', '2026-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202612', 'Penyusutan Headphone 12/2026', 'Penyusutan ASET-010 12/2026', 1, '2026-12-02 09:58:11'),
(59, 'DEP-ASET-011-202612', '2026-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202612', 'Penyusutan Kabel USB 12/2026', 'Penyusutan ASET-011 12/2026', 1, '2026-12-02 09:58:12'),
(60, 'DEP-ASET-012-202612', '2026-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202612', 'Penyusutan Kabel HDMI 12/2026', 'Penyusutan ASET-012 12/2026', 1, '2026-12-02 09:58:12'),
(61, 'DEP-ASET-013-202612', '2026-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202612', 'Penyusutan Audio Cable 12/2026', 'Penyusutan ASET-013 12/2026', 1, '2026-12-02 09:58:12'),
(62, 'DEP-ASET-014-202612', '2026-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202612', 'Penyusutan Chest Holder Phone 12/2026', 'Penyusutan ASET-014 12/2026', 1, '2026-12-02 09:58:12'),
(63, 'DEP-ASET-001-202701', '2027-01-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202701', 'Penyusutan Peralatan - Kamera Sony a6000 01/2027', 'Penyusutan ASET-001 01/2027', 1, '2026-12-09 07:31:27'),
(64, 'DEP-ASET-001-202702', '2027-02-28', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202702', 'Penyusutan Peralatan - Kamera Sony a6000 02/2027', 'Penyusutan ASET-001 02/2027', 1, '2026-12-09 07:31:27'),
(65, 'DEP-ASET-001-202703', '2027-03-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202703', 'Penyusutan Peralatan - Kamera Sony a6000 03/2027', 'Penyusutan ASET-001 03/2027', 1, '2026-12-09 07:31:27'),
(66, 'DEP-ASET-001-202704', '2027-04-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202704', 'Penyusutan Peralatan - Kamera Sony a6000 04/2027', 'Penyusutan ASET-001 04/2027', 1, '2026-12-09 07:31:27'),
(67, 'DEP-ASET-001-202705', '2027-05-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202705', 'Penyusutan Peralatan - Kamera Sony a6000 05/2027', 'Penyusutan ASET-001 05/2027', 1, '2026-12-09 07:31:27'),
(68, 'DEP-ASET-001-202706', '2027-06-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202706', 'Penyusutan Peralatan - Kamera Sony a6000 06/2027', 'Penyusutan ASET-001 06/2027', 1, '2026-12-09 07:31:27'),
(69, 'DEP-ASET-001-202707', '2027-07-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202707', 'Penyusutan Peralatan - Kamera Sony a6000 07/2027', 'Penyusutan ASET-001 07/2027', 1, '2026-12-09 07:31:27'),
(70, 'DEP-ASET-001-202708', '2027-08-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202708', 'Penyusutan Peralatan - Kamera Sony a6000 08/2027', 'Penyusutan ASET-001 08/2027', 1, '2026-12-09 07:31:27'),
(71, 'DEP-ASET-001-202709', '2027-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202709', 'Penyusutan Peralatan - Kamera Sony a6000 09/2027', 'Penyusutan ASET-001 09/2027', 1, '2026-12-09 07:31:27'),
(72, 'DEP-ASET-001-202710', '2027-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202710', 'Penyusutan Peralatan - Kamera Sony a6000 10/2027', 'Penyusutan ASET-001 10/2027', 1, '2026-12-09 07:31:27'),
(73, 'DEP-ASET-001-202711', '2027-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202711', 'Penyusutan Peralatan - Kamera Sony a6000 11/2027', 'Penyusutan ASET-001 11/2027', 1, '2026-12-09 07:31:27'),
(74, 'DEP-ASET-001-202712', '2027-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-001-202712', 'Penyusutan Peralatan - Kamera Sony a6000 12/2027', 'Penyusutan ASET-001 12/2027', 1, '2026-12-09 07:31:27'),
(75, 'DEP-ASET-002-202701', '2027-01-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202701', 'Penyusutan Baterai NP-FW50 01/2027', 'Penyusutan ASET-002 01/2027', 1, '2026-12-09 07:31:27'),
(76, 'DEP-ASET-002-202702', '2027-02-28', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202702', 'Penyusutan Baterai NP-FW50 02/2027', 'Penyusutan ASET-002 02/2027', 1, '2026-12-09 07:31:27'),
(77, 'DEP-ASET-002-202703', '2027-03-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202703', 'Penyusutan Baterai NP-FW50 03/2027', 'Penyusutan ASET-002 03/2027', 1, '2026-12-09 07:31:27'),
(78, 'DEP-ASET-002-202704', '2027-04-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202704', 'Penyusutan Baterai NP-FW50 04/2027', 'Penyusutan ASET-002 04/2027', 1, '2026-12-09 07:31:27'),
(79, 'DEP-ASET-002-202705', '2027-05-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202705', 'Penyusutan Baterai NP-FW50 05/2027', 'Penyusutan ASET-002 05/2027', 1, '2026-12-09 07:31:27'),
(80, 'DEP-ASET-002-202706', '2027-06-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202706', 'Penyusutan Baterai NP-FW50 06/2027', 'Penyusutan ASET-002 06/2027', 1, '2026-12-09 07:31:27'),
(81, 'DEP-ASET-002-202707', '2027-07-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202707', 'Penyusutan Baterai NP-FW50 07/2027', 'Penyusutan ASET-002 07/2027', 1, '2026-12-09 07:31:27'),
(82, 'DEP-ASET-002-202708', '2027-08-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202708', 'Penyusutan Baterai NP-FW50 08/2027', 'Penyusutan ASET-002 08/2027', 1, '2026-12-09 07:31:27'),
(83, 'DEP-ASET-002-202709', '2027-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202709', 'Penyusutan Baterai NP-FW50 09/2027', 'Penyusutan ASET-002 09/2027', 1, '2026-12-09 07:31:27'),
(84, 'DEP-ASET-002-202710', '2027-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202710', 'Penyusutan Baterai NP-FW50 10/2027', 'Penyusutan ASET-002 10/2027', 1, '2026-12-09 07:31:27'),
(85, 'DEP-ASET-002-202711', '2027-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202711', 'Penyusutan Baterai NP-FW50 11/2027', 'Penyusutan ASET-002 11/2027', 1, '2026-12-09 07:31:27'),
(86, 'DEP-ASET-002-202712', '2027-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-002-202712', 'Penyusutan Baterai NP-FW50 12/2027', 'Penyusutan ASET-002 12/2027', 1, '2026-12-09 07:31:27'),
(87, 'DEP-ASET-003-202701', '2027-01-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202701', 'Penyusutan Tripod Kamera 01/2027', 'Penyusutan ASET-003 01/2027', 1, '2026-12-09 07:31:27'),
(88, 'DEP-ASET-003-202702', '2027-02-28', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202702', 'Penyusutan Tripod Kamera 02/2027', 'Penyusutan ASET-003 02/2027', 1, '2026-12-09 07:31:27'),
(89, 'DEP-ASET-003-202703', '2027-03-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202703', 'Penyusutan Tripod Kamera 03/2027', 'Penyusutan ASET-003 03/2027', 1, '2026-12-09 07:31:27'),
(90, 'DEP-ASET-003-202704', '2027-04-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202704', 'Penyusutan Tripod Kamera 04/2027', 'Penyusutan ASET-003 04/2027', 1, '2026-12-09 07:31:27'),
(91, 'DEP-ASET-003-202705', '2027-05-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202705', 'Penyusutan Tripod Kamera 05/2027', 'Penyusutan ASET-003 05/2027', 1, '2026-12-09 07:31:27'),
(92, 'DEP-ASET-003-202706', '2027-06-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202706', 'Penyusutan Tripod Kamera 06/2027', 'Penyusutan ASET-003 06/2027', 1, '2026-12-09 07:31:27'),
(93, 'DEP-ASET-003-202707', '2027-07-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202707', 'Penyusutan Tripod Kamera 07/2027', 'Penyusutan ASET-003 07/2027', 1, '2026-12-09 07:31:27'),
(94, 'DEP-ASET-003-202708', '2027-08-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202708', 'Penyusutan Tripod Kamera 08/2027', 'Penyusutan ASET-003 08/2027', 1, '2026-12-09 07:31:27'),
(95, 'DEP-ASET-003-202709', '2027-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202709', 'Penyusutan Tripod Kamera 09/2027', 'Penyusutan ASET-003 09/2027', 1, '2026-12-09 07:31:27'),
(96, 'DEP-ASET-003-202710', '2027-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202710', 'Penyusutan Tripod Kamera 10/2027', 'Penyusutan ASET-003 10/2027', 1, '2026-12-09 07:31:27'),
(97, 'DEP-ASET-003-202711', '2027-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202711', 'Penyusutan Tripod Kamera 11/2027', 'Penyusutan ASET-003 11/2027', 1, '2026-12-09 07:31:27'),
(98, 'DEP-ASET-003-202712', '2027-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-003-202712', 'Penyusutan Tripod Kamera 12/2027', 'Penyusutan ASET-003 12/2027', 1, '2026-12-09 07:31:27'),
(99, 'DEP-ASET-004-202701', '2027-01-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202701', 'Penyusutan USB Video Capture 01/2027', 'Penyusutan ASET-004 01/2027', 1, '2026-12-09 07:31:27'),
(100, 'DEP-ASET-004-202702', '2027-02-28', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202702', 'Penyusutan USB Video Capture 02/2027', 'Penyusutan ASET-004 02/2027', 1, '2026-12-09 07:31:27'),
(101, 'DEP-ASET-004-202703', '2027-03-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202703', 'Penyusutan USB Video Capture 03/2027', 'Penyusutan ASET-004 03/2027', 1, '2026-12-09 07:31:27'),
(102, 'DEP-ASET-004-202704', '2027-04-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202704', 'Penyusutan USB Video Capture 04/2027', 'Penyusutan ASET-004 04/2027', 1, '2026-12-09 07:31:27'),
(103, 'DEP-ASET-004-202705', '2027-05-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202705', 'Penyusutan USB Video Capture 05/2027', 'Penyusutan ASET-004 05/2027', 1, '2026-12-09 07:31:27'),
(104, 'DEP-ASET-004-202706', '2027-06-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202706', 'Penyusutan USB Video Capture 06/2027', 'Penyusutan ASET-004 06/2027', 1, '2026-12-09 07:31:27'),
(105, 'DEP-ASET-004-202707', '2027-07-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202707', 'Penyusutan USB Video Capture 07/2027', 'Penyusutan ASET-004 07/2027', 1, '2026-12-09 07:31:27'),
(106, 'DEP-ASET-004-202708', '2027-08-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202708', 'Penyusutan USB Video Capture 08/2027', 'Penyusutan ASET-004 08/2027', 1, '2026-12-09 07:31:27'),
(107, 'DEP-ASET-004-202709', '2027-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202709', 'Penyusutan USB Video Capture 09/2027', 'Penyusutan ASET-004 09/2027', 1, '2026-12-09 07:31:27'),
(108, 'DEP-ASET-004-202710', '2027-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202710', 'Penyusutan USB Video Capture 10/2027', 'Penyusutan ASET-004 10/2027', 1, '2026-12-09 07:31:27'),
(109, 'DEP-ASET-004-202711', '2027-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202711', 'Penyusutan USB Video Capture 11/2027', 'Penyusutan ASET-004 11/2027', 1, '2026-12-09 07:31:27'),
(110, 'DEP-ASET-004-202712', '2027-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-004-202712', 'Penyusutan USB Video Capture 12/2027', 'Penyusutan ASET-004 12/2027', 1, '2026-12-09 07:31:27'),
(111, 'DEP-ASET-005-202701', '2027-01-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202701', 'Penyusutan Proyektor 01/2027', 'Penyusutan ASET-005 01/2027', 1, '2026-12-09 07:31:27'),
(112, 'DEP-ASET-005-202702', '2027-02-28', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202702', 'Penyusutan Proyektor 02/2027', 'Penyusutan ASET-005 02/2027', 1, '2026-12-09 07:31:27'),
(113, 'DEP-ASET-005-202703', '2027-03-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202703', 'Penyusutan Proyektor 03/2027', 'Penyusutan ASET-005 03/2027', 1, '2026-12-09 07:31:27'),
(114, 'DEP-ASET-005-202704', '2027-04-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202704', 'Penyusutan Proyektor 04/2027', 'Penyusutan ASET-005 04/2027', 1, '2026-12-09 07:31:27'),
(115, 'DEP-ASET-005-202705', '2027-05-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202705', 'Penyusutan Proyektor 05/2027', 'Penyusutan ASET-005 05/2027', 1, '2026-12-09 07:31:27'),
(116, 'DEP-ASET-005-202706', '2027-06-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202706', 'Penyusutan Proyektor 06/2027', 'Penyusutan ASET-005 06/2027', 1, '2026-12-09 07:31:27'),
(117, 'DEP-ASET-005-202707', '2027-07-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202707', 'Penyusutan Proyektor 07/2027', 'Penyusutan ASET-005 07/2027', 1, '2026-12-09 07:31:27'),
(118, 'DEP-ASET-005-202708', '2027-08-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202708', 'Penyusutan Proyektor 08/2027', 'Penyusutan ASET-005 08/2027', 1, '2026-12-09 07:31:27'),
(119, 'DEP-ASET-005-202709', '2027-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202709', 'Penyusutan Proyektor 09/2027', 'Penyusutan ASET-005 09/2027', 1, '2026-12-09 07:31:27'),
(120, 'DEP-ASET-005-202710', '2027-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202710', 'Penyusutan Proyektor 10/2027', 'Penyusutan ASET-005 10/2027', 1, '2026-12-09 07:31:27'),
(121, 'DEP-ASET-005-202711', '2027-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202711', 'Penyusutan Proyektor 11/2027', 'Penyusutan ASET-005 11/2027', 1, '2026-12-09 07:31:27'),
(122, 'DEP-ASET-005-202712', '2027-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-005-202712', 'Penyusutan Proyektor 12/2027', 'Penyusutan ASET-005 12/2027', 1, '2026-12-09 07:31:27'),
(123, 'DEP-ASET-006-202701', '2027-01-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202701', 'Penyusutan Layar Proyektor 01/2027', 'Penyusutan ASET-006 01/2027', 1, '2026-12-09 07:31:27'),
(124, 'DEP-ASET-006-202702', '2027-02-28', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202702', 'Penyusutan Layar Proyektor 02/2027', 'Penyusutan ASET-006 02/2027', 1, '2026-12-09 07:31:27'),
(125, 'DEP-ASET-006-202703', '2027-03-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202703', 'Penyusutan Layar Proyektor 03/2027', 'Penyusutan ASET-006 03/2027', 1, '2026-12-09 07:31:27'),
(126, 'DEP-ASET-006-202704', '2027-04-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202704', 'Penyusutan Layar Proyektor 04/2027', 'Penyusutan ASET-006 04/2027', 1, '2026-12-09 07:31:27'),
(127, 'DEP-ASET-006-202705', '2027-05-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202705', 'Penyusutan Layar Proyektor 05/2027', 'Penyusutan ASET-006 05/2027', 1, '2026-12-09 07:31:27'),
(128, 'DEP-ASET-006-202706', '2027-06-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202706', 'Penyusutan Layar Proyektor 06/2027', 'Penyusutan ASET-006 06/2027', 1, '2026-12-09 07:31:27'),
(129, 'DEP-ASET-006-202707', '2027-07-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202707', 'Penyusutan Layar Proyektor 07/2027', 'Penyusutan ASET-006 07/2027', 1, '2026-12-09 07:31:27'),
(130, 'DEP-ASET-006-202708', '2027-08-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202708', 'Penyusutan Layar Proyektor 08/2027', 'Penyusutan ASET-006 08/2027', 1, '2026-12-09 07:31:27'),
(131, 'DEP-ASET-006-202709', '2027-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202709', 'Penyusutan Layar Proyektor 09/2027', 'Penyusutan ASET-006 09/2027', 1, '2026-12-09 07:31:27'),
(132, 'DEP-ASET-006-202710', '2027-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202710', 'Penyusutan Layar Proyektor 10/2027', 'Penyusutan ASET-006 10/2027', 1, '2026-12-09 07:31:27'),
(133, 'DEP-ASET-006-202711', '2027-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202711', 'Penyusutan Layar Proyektor 11/2027', 'Penyusutan ASET-006 11/2027', 1, '2026-12-09 07:31:27'),
(134, 'DEP-ASET-006-202712', '2027-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-006-202712', 'Penyusutan Layar Proyektor 12/2027', 'Penyusutan ASET-006 12/2027', 1, '2026-12-09 07:31:27'),
(135, 'DEP-ASET-007-202701', '2027-01-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202701', 'Penyusutan Printer HP DeskJet 2875 01/2027', 'Penyusutan ASET-007 01/2027', 1, '2026-12-09 07:31:27'),
(136, 'DEP-ASET-007-202702', '2027-02-28', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202702', 'Penyusutan Printer HP DeskJet 2875 02/2027', 'Penyusutan ASET-007 02/2027', 1, '2026-12-09 07:31:27'),
(137, 'DEP-ASET-007-202703', '2027-03-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202703', 'Penyusutan Printer HP DeskJet 2875 03/2027', 'Penyusutan ASET-007 03/2027', 1, '2026-12-09 07:31:27'),
(138, 'DEP-ASET-007-202704', '2027-04-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202704', 'Penyusutan Printer HP DeskJet 2875 04/2027', 'Penyusutan ASET-007 04/2027', 1, '2026-12-09 07:31:27'),
(139, 'DEP-ASET-007-202705', '2027-05-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202705', 'Penyusutan Printer HP DeskJet 2875 05/2027', 'Penyusutan ASET-007 05/2027', 1, '2026-12-09 07:31:27'),
(140, 'DEP-ASET-007-202706', '2027-06-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202706', 'Penyusutan Printer HP DeskJet 2875 06/2027', 'Penyusutan ASET-007 06/2027', 1, '2026-12-09 07:31:27'),
(141, 'DEP-ASET-007-202707', '2027-07-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202707', 'Penyusutan Printer HP DeskJet 2875 07/2027', 'Penyusutan ASET-007 07/2027', 1, '2026-12-09 07:31:27'),
(142, 'DEP-ASET-007-202708', '2027-08-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202708', 'Penyusutan Printer HP DeskJet 2875 08/2027', 'Penyusutan ASET-007 08/2027', 1, '2026-12-09 07:31:27'),
(143, 'DEP-ASET-007-202709', '2027-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202709', 'Penyusutan Printer HP DeskJet 2875 09/2027', 'Penyusutan ASET-007 09/2027', 1, '2026-12-09 07:31:27'),
(144, 'DEP-ASET-007-202710', '2027-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202710', 'Penyusutan Printer HP DeskJet 2875 10/2027', 'Penyusutan ASET-007 10/2027', 1, '2026-12-09 07:31:27'),
(145, 'DEP-ASET-007-202711', '2027-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202711', 'Penyusutan Printer HP DeskJet 2875 11/2027', 'Penyusutan ASET-007 11/2027', 1, '2026-12-09 07:31:27'),
(146, 'DEP-ASET-007-202712', '2027-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-007-202712', 'Penyusutan Printer HP DeskJet 2875 12/2027', 'Penyusutan ASET-007 12/2027', 1, '2026-12-09 07:31:27'),
(147, 'DEP-ASET-008-202701', '2027-01-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202701', 'Penyusutan Lighting & Backdrop 01/2027', 'Penyusutan ASET-008 01/2027', 1, '2026-12-09 07:31:27'),
(148, 'DEP-ASET-008-202702', '2027-02-28', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202702', 'Penyusutan Lighting & Backdrop 02/2027', 'Penyusutan ASET-008 02/2027', 1, '2026-12-09 07:31:27'),
(149, 'DEP-ASET-008-202703', '2027-03-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202703', 'Penyusutan Lighting & Backdrop 03/2027', 'Penyusutan ASET-008 03/2027', 1, '2026-12-09 07:31:27'),
(150, 'DEP-ASET-008-202704', '2027-04-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202704', 'Penyusutan Lighting & Backdrop 04/2027', 'Penyusutan ASET-008 04/2027', 1, '2026-12-09 07:31:27'),
(151, 'DEP-ASET-008-202705', '2027-05-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202705', 'Penyusutan Lighting & Backdrop 05/2027', 'Penyusutan ASET-008 05/2027', 1, '2026-12-09 07:31:27'),
(152, 'DEP-ASET-008-202706', '2027-06-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202706', 'Penyusutan Lighting & Backdrop 06/2027', 'Penyusutan ASET-008 06/2027', 1, '2026-12-09 07:31:27'),
(153, 'DEP-ASET-008-202707', '2027-07-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202707', 'Penyusutan Lighting & Backdrop 07/2027', 'Penyusutan ASET-008 07/2027', 1, '2026-12-09 07:31:27'),
(154, 'DEP-ASET-008-202708', '2027-08-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202708', 'Penyusutan Lighting & Backdrop 08/2027', 'Penyusutan ASET-008 08/2027', 1, '2026-12-09 07:31:27'),
(155, 'DEP-ASET-008-202709', '2027-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202709', 'Penyusutan Lighting & Backdrop 09/2027', 'Penyusutan ASET-008 09/2027', 1, '2026-12-09 07:31:27'),
(156, 'DEP-ASET-008-202710', '2027-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202710', 'Penyusutan Lighting & Backdrop 10/2027', 'Penyusutan ASET-008 10/2027', 1, '2026-12-09 07:31:27'),
(157, 'DEP-ASET-008-202711', '2027-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202711', 'Penyusutan Lighting & Backdrop 11/2027', 'Penyusutan ASET-008 11/2027', 1, '2026-12-09 07:31:27'),
(158, 'DEP-ASET-008-202712', '2027-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-008-202712', 'Penyusutan Lighting & Backdrop 12/2027', 'Penyusutan ASET-008 12/2027', 1, '2026-12-09 07:31:27'),
(159, 'DEP-ASET-009-202701', '2027-01-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202701', 'Penyusutan Mic 01/2027', 'Penyusutan ASET-009 01/2027', 1, '2026-12-09 07:31:27'),
(160, 'DEP-ASET-009-202702', '2027-02-28', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202702', 'Penyusutan Mic 02/2027', 'Penyusutan ASET-009 02/2027', 1, '2026-12-09 07:31:27'),
(161, 'DEP-ASET-009-202703', '2027-03-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202703', 'Penyusutan Mic 03/2027', 'Penyusutan ASET-009 03/2027', 1, '2026-12-09 07:31:27'),
(162, 'DEP-ASET-009-202704', '2027-04-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202704', 'Penyusutan Mic 04/2027', 'Penyusutan ASET-009 04/2027', 1, '2026-12-09 07:31:27'),
(163, 'DEP-ASET-009-202705', '2027-05-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202705', 'Penyusutan Mic 05/2027', 'Penyusutan ASET-009 05/2027', 1, '2026-12-09 07:31:27'),
(164, 'DEP-ASET-009-202706', '2027-06-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202706', 'Penyusutan Mic 06/2027', 'Penyusutan ASET-009 06/2027', 1, '2026-12-09 07:31:27'),
(165, 'DEP-ASET-009-202707', '2027-07-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202707', 'Penyusutan Mic 07/2027', 'Penyusutan ASET-009 07/2027', 1, '2026-12-09 07:31:27'),
(166, 'DEP-ASET-009-202708', '2027-08-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202708', 'Penyusutan Mic 08/2027', 'Penyusutan ASET-009 08/2027', 1, '2026-12-09 07:31:27'),
(167, 'DEP-ASET-009-202709', '2027-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202709', 'Penyusutan Mic 09/2027', 'Penyusutan ASET-009 09/2027', 1, '2026-12-09 07:31:27'),
(168, 'DEP-ASET-009-202710', '2027-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202710', 'Penyusutan Mic 10/2027', 'Penyusutan ASET-009 10/2027', 1, '2026-12-09 07:31:27'),
(169, 'DEP-ASET-009-202711', '2027-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202711', 'Penyusutan Mic 11/2027', 'Penyusutan ASET-009 11/2027', 1, '2026-12-09 07:31:27'),
(170, 'DEP-ASET-009-202712', '2027-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-009-202712', 'Penyusutan Mic 12/2027', 'Penyusutan ASET-009 12/2027', 1, '2026-12-09 07:31:27'),
(171, 'DEP-ASET-010-202701', '2027-01-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202701', 'Penyusutan Headphone 01/2027', 'Penyusutan ASET-010 01/2027', 1, '2026-12-09 07:31:27'),
(172, 'DEP-ASET-010-202702', '2027-02-28', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202702', 'Penyusutan Headphone 02/2027', 'Penyusutan ASET-010 02/2027', 1, '2026-12-09 07:31:27'),
(173, 'DEP-ASET-010-202703', '2027-03-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202703', 'Penyusutan Headphone 03/2027', 'Penyusutan ASET-010 03/2027', 1, '2026-12-09 07:31:27'),
(174, 'DEP-ASET-010-202704', '2027-04-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202704', 'Penyusutan Headphone 04/2027', 'Penyusutan ASET-010 04/2027', 1, '2026-12-09 07:31:27'),
(175, 'DEP-ASET-010-202705', '2027-05-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202705', 'Penyusutan Headphone 05/2027', 'Penyusutan ASET-010 05/2027', 1, '2026-12-09 07:31:27'),
(176, 'DEP-ASET-010-202706', '2027-06-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202706', 'Penyusutan Headphone 06/2027', 'Penyusutan ASET-010 06/2027', 1, '2026-12-09 07:31:27'),
(177, 'DEP-ASET-010-202707', '2027-07-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202707', 'Penyusutan Headphone 07/2027', 'Penyusutan ASET-010 07/2027', 1, '2026-12-09 07:31:27'),
(178, 'DEP-ASET-010-202708', '2027-08-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202708', 'Penyusutan Headphone 08/2027', 'Penyusutan ASET-010 08/2027', 1, '2026-12-09 07:31:27'),
(179, 'DEP-ASET-010-202709', '2027-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202709', 'Penyusutan Headphone 09/2027', 'Penyusutan ASET-010 09/2027', 1, '2026-12-09 07:31:27'),
(180, 'DEP-ASET-010-202710', '2027-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202710', 'Penyusutan Headphone 10/2027', 'Penyusutan ASET-010 10/2027', 1, '2026-12-09 07:31:27'),
(181, 'DEP-ASET-010-202711', '2027-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202711', 'Penyusutan Headphone 11/2027', 'Penyusutan ASET-010 11/2027', 1, '2026-12-09 07:31:27'),
(182, 'DEP-ASET-010-202712', '2027-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-010-202712', 'Penyusutan Headphone 12/2027', 'Penyusutan ASET-010 12/2027', 1, '2026-12-09 07:31:28'),
(183, 'DEP-ASET-011-202701', '2027-01-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202701', 'Penyusutan Kabel USB 01/2027', 'Penyusutan ASET-011 01/2027', 1, '2026-12-09 07:31:28'),
(184, 'DEP-ASET-011-202702', '2027-02-28', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202702', 'Penyusutan Kabel USB 02/2027', 'Penyusutan ASET-011 02/2027', 1, '2026-12-09 07:31:28'),
(185, 'DEP-ASET-011-202703', '2027-03-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202703', 'Penyusutan Kabel USB 03/2027', 'Penyusutan ASET-011 03/2027', 1, '2026-12-09 07:31:28'),
(186, 'DEP-ASET-011-202704', '2027-04-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202704', 'Penyusutan Kabel USB 04/2027', 'Penyusutan ASET-011 04/2027', 1, '2026-12-09 07:31:28'),
(187, 'DEP-ASET-011-202705', '2027-05-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202705', 'Penyusutan Kabel USB 05/2027', 'Penyusutan ASET-011 05/2027', 1, '2026-12-09 07:31:28'),
(188, 'DEP-ASET-011-202706', '2027-06-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202706', 'Penyusutan Kabel USB 06/2027', 'Penyusutan ASET-011 06/2027', 1, '2026-12-09 07:31:28'),
(189, 'DEP-ASET-011-202707', '2027-07-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202707', 'Penyusutan Kabel USB 07/2027', 'Penyusutan ASET-011 07/2027', 1, '2026-12-09 07:31:28'),
(190, 'DEP-ASET-011-202708', '2027-08-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202708', 'Penyusutan Kabel USB 08/2027', 'Penyusutan ASET-011 08/2027', 1, '2026-12-09 07:31:28'),
(191, 'DEP-ASET-011-202709', '2027-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202709', 'Penyusutan Kabel USB 09/2027', 'Penyusutan ASET-011 09/2027', 1, '2026-12-09 07:31:28'),
(192, 'DEP-ASET-011-202710', '2027-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202710', 'Penyusutan Kabel USB 10/2027', 'Penyusutan ASET-011 10/2027', 1, '2026-12-09 07:31:28'),
(193, 'DEP-ASET-011-202711', '2027-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202711', 'Penyusutan Kabel USB 11/2027', 'Penyusutan ASET-011 11/2027', 1, '2026-12-09 07:31:28'),
(194, 'DEP-ASET-011-202712', '2027-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-011-202712', 'Penyusutan Kabel USB 12/2027', 'Penyusutan ASET-011 12/2027', 1, '2026-12-09 07:31:28'),
(195, 'DEP-ASET-012-202701', '2027-01-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202701', 'Penyusutan Kabel HDMI 01/2027', 'Penyusutan ASET-012 01/2027', 1, '2026-12-09 07:31:28'),
(196, 'DEP-ASET-012-202702', '2027-02-28', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202702', 'Penyusutan Kabel HDMI 02/2027', 'Penyusutan ASET-012 02/2027', 1, '2026-12-09 07:31:28'),
(197, 'DEP-ASET-012-202703', '2027-03-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202703', 'Penyusutan Kabel HDMI 03/2027', 'Penyusutan ASET-012 03/2027', 1, '2026-12-09 07:31:28'),
(198, 'DEP-ASET-012-202704', '2027-04-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202704', 'Penyusutan Kabel HDMI 04/2027', 'Penyusutan ASET-012 04/2027', 1, '2026-12-09 07:31:28'),
(199, 'DEP-ASET-012-202705', '2027-05-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202705', 'Penyusutan Kabel HDMI 05/2027', 'Penyusutan ASET-012 05/2027', 1, '2026-12-09 07:31:28'),
(200, 'DEP-ASET-012-202706', '2027-06-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202706', 'Penyusutan Kabel HDMI 06/2027', 'Penyusutan ASET-012 06/2027', 1, '2026-12-09 07:31:28'),
(201, 'DEP-ASET-012-202707', '2027-07-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202707', 'Penyusutan Kabel HDMI 07/2027', 'Penyusutan ASET-012 07/2027', 1, '2026-12-09 07:31:28'),
(202, 'DEP-ASET-012-202708', '2027-08-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202708', 'Penyusutan Kabel HDMI 08/2027', 'Penyusutan ASET-012 08/2027', 1, '2026-12-09 07:31:28'),
(203, 'DEP-ASET-012-202709', '2027-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202709', 'Penyusutan Kabel HDMI 09/2027', 'Penyusutan ASET-012 09/2027', 1, '2026-12-09 07:31:28'),
(204, 'DEP-ASET-012-202710', '2027-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202710', 'Penyusutan Kabel HDMI 10/2027', 'Penyusutan ASET-012 10/2027', 1, '2026-12-09 07:31:28'),
(205, 'DEP-ASET-012-202711', '2027-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202711', 'Penyusutan Kabel HDMI 11/2027', 'Penyusutan ASET-012 11/2027', 1, '2026-12-09 07:31:28'),
(206, 'DEP-ASET-012-202712', '2027-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-012-202712', 'Penyusutan Kabel HDMI 12/2027', 'Penyusutan ASET-012 12/2027', 1, '2026-12-09 07:31:28'),
(207, 'DEP-ASET-013-202701', '2027-01-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202701', 'Penyusutan Audio Cable 01/2027', 'Penyusutan ASET-013 01/2027', 1, '2026-12-09 07:31:28'),
(208, 'DEP-ASET-013-202702', '2027-02-28', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202702', 'Penyusutan Audio Cable 02/2027', 'Penyusutan ASET-013 02/2027', 1, '2026-12-09 07:31:28'),
(209, 'DEP-ASET-013-202703', '2027-03-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202703', 'Penyusutan Audio Cable 03/2027', 'Penyusutan ASET-013 03/2027', 1, '2026-12-09 07:31:28'),
(210, 'DEP-ASET-013-202704', '2027-04-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202704', 'Penyusutan Audio Cable 04/2027', 'Penyusutan ASET-013 04/2027', 1, '2026-12-09 07:31:28'),
(211, 'DEP-ASET-013-202705', '2027-05-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202705', 'Penyusutan Audio Cable 05/2027', 'Penyusutan ASET-013 05/2027', 1, '2026-12-09 07:31:28'),
(212, 'DEP-ASET-013-202706', '2027-06-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202706', 'Penyusutan Audio Cable 06/2027', 'Penyusutan ASET-013 06/2027', 1, '2026-12-09 07:31:28'),
(213, 'DEP-ASET-013-202707', '2027-07-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202707', 'Penyusutan Audio Cable 07/2027', 'Penyusutan ASET-013 07/2027', 1, '2026-12-09 07:31:28'),
(214, 'DEP-ASET-013-202708', '2027-08-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202708', 'Penyusutan Audio Cable 08/2027', 'Penyusutan ASET-013 08/2027', 1, '2026-12-09 07:31:28'),
(215, 'DEP-ASET-013-202709', '2027-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202709', 'Penyusutan Audio Cable 09/2027', 'Penyusutan ASET-013 09/2027', 1, '2026-12-09 07:31:28'),
(216, 'DEP-ASET-013-202710', '2027-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202710', 'Penyusutan Audio Cable 10/2027', 'Penyusutan ASET-013 10/2027', 1, '2026-12-09 07:31:28'),
(217, 'DEP-ASET-013-202711', '2027-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202711', 'Penyusutan Audio Cable 11/2027', 'Penyusutan ASET-013 11/2027', 1, '2026-12-09 07:31:28'),
(218, 'DEP-ASET-013-202712', '2027-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-013-202712', 'Penyusutan Audio Cable 12/2027', 'Penyusutan ASET-013 12/2027', 1, '2026-12-09 07:31:28'),
(219, 'DEP-ASET-014-202701', '2027-01-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202701', 'Penyusutan Chest Holder Phone 01/2027', 'Penyusutan ASET-014 01/2027', 1, '2026-12-09 07:31:28'),
(220, 'DEP-ASET-014-202702', '2027-02-28', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202702', 'Penyusutan Chest Holder Phone 02/2027', 'Penyusutan ASET-014 02/2027', 1, '2026-12-09 07:31:28'),
(221, 'DEP-ASET-014-202703', '2027-03-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202703', 'Penyusutan Chest Holder Phone 03/2027', 'Penyusutan ASET-014 03/2027', 1, '2026-12-09 07:31:28'),
(222, 'DEP-ASET-014-202704', '2027-04-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202704', 'Penyusutan Chest Holder Phone 04/2027', 'Penyusutan ASET-014 04/2027', 1, '2026-12-09 07:31:28'),
(223, 'DEP-ASET-014-202705', '2027-05-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202705', 'Penyusutan Chest Holder Phone 05/2027', 'Penyusutan ASET-014 05/2027', 1, '2026-12-09 07:31:28'),
(224, 'DEP-ASET-014-202706', '2027-06-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202706', 'Penyusutan Chest Holder Phone 06/2027', 'Penyusutan ASET-014 06/2027', 1, '2026-12-09 07:31:28'),
(225, 'DEP-ASET-014-202707', '2027-07-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202707', 'Penyusutan Chest Holder Phone 07/2027', 'Penyusutan ASET-014 07/2027', 1, '2026-12-09 07:31:28'),
(226, 'DEP-ASET-014-202708', '2027-08-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202708', 'Penyusutan Chest Holder Phone 08/2027', 'Penyusutan ASET-014 08/2027', 1, '2026-12-09 07:31:28'),
(227, 'DEP-ASET-014-202709', '2027-09-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202709', 'Penyusutan Chest Holder Phone 09/2027', 'Penyusutan ASET-014 09/2027', 1, '2026-12-09 07:31:28'),
(228, 'DEP-ASET-014-202710', '2027-10-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202710', 'Penyusutan Chest Holder Phone 10/2027', 'Penyusutan ASET-014 10/2027', 1, '2026-12-09 07:31:28'),
(229, 'DEP-ASET-014-202711', '2027-11-30', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202711', 'Penyusutan Chest Holder Phone 11/2027', 'Penyusutan ASET-014 11/2027', 1, '2026-12-09 07:31:28'),
(230, 'DEP-ASET-014-202712', '2027-12-31', 'ADJ', 'DEP', NULL, 'DEP-ASET-014-202712', 'Penyusutan Chest Holder Phone 12/2027', 'Penyusutan ASET-014 12/2027', 1, '2026-12-09 07:31:28');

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
(1, 'CS-062', 'Putri', 'PIUTANG', '088228421833', 'putrisyakira@gmail.com', NULL, 1, '2026-11-30 13:12:16', '2026-11-30 13:12:16');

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
(1, 'Lucka Management', 'Sistem Informasi Akuntansi', '2026-05-01', 500000.00, 7, '2026-09-01', 2.00, 'Garis Lurus', 4, '2026-11-30', '2026-12-09 07:31:32');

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
(1, 1, '2026-09-30', 114583.00, 114583.00, 5385417.00, 'Diposting', 7, '2026-11-30 15:36:48', '2026-12-07 08:07:13'),
(2, 1, '2026-10-31', 114583.00, 229166.00, 5270834.00, 'Diposting', 8, '2026-11-30 15:36:48', '2026-12-07 08:07:13'),
(3, 1, '2026-11-30', 114583.00, 343749.00, 5156251.00, 'Diposting', 9, '2026-11-30 15:36:48', '2026-12-07 08:07:13'),
(4, 2, '2026-09-30', 37458.00, 37458.00, 1760542.00, 'Diposting', 10, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(5, 2, '2026-10-31', 37458.00, 74916.00, 1723084.00, 'Diposting', 11, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(6, 2, '2026-11-30', 37458.00, 112374.00, 1685626.00, 'Diposting', 12, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(7, 3, '2026-09-30', 6188.00, 6188.00, 290812.00, 'Diposting', 13, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(8, 3, '2026-10-31', 6188.00, 12376.00, 284624.00, 'Diposting', 14, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(9, 3, '2026-11-30', 6188.00, 18564.00, 278436.00, 'Diposting', 15, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(10, 4, '2026-09-30', 2500.00, 2500.00, 117500.00, 'Diposting', 16, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(11, 4, '2026-10-31', 2500.00, 5000.00, 115000.00, 'Diposting', 17, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(12, 4, '2026-11-30', 2500.00, 7500.00, 112500.00, 'Diposting', 18, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(13, 5, '2026-09-30', 28769.00, 28769.00, 1352131.00, 'Diposting', 19, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(14, 5, '2026-10-31', 28769.00, 57538.00, 1323362.00, 'Diposting', 20, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(15, 5, '2026-11-30', 28769.00, 86307.00, 1294593.00, 'Diposting', 21, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(16, 6, '2026-09-30', 6021.00, 6021.00, 282979.00, 'Diposting', 22, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(17, 6, '2026-10-31', 6021.00, 12042.00, 276958.00, 'Diposting', 23, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(18, 6, '2026-11-30', 6021.00, 18063.00, 270937.00, 'Diposting', 24, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(19, 7, '2026-09-30', 26563.00, 26563.00, 1248437.00, 'Diposting', 25, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(20, 7, '2026-10-31', 26563.00, 53126.00, 1221874.00, 'Diposting', 26, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(21, 7, '2026-11-30', 26563.00, 79689.00, 1195311.00, 'Diposting', 27, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(22, 8, '2026-09-30', 24647.00, 24647.00, 1158402.00, 'Diposting', 28, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(23, 8, '2026-10-31', 24647.00, 49294.00, 1133755.00, 'Diposting', 29, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(24, 8, '2026-11-30', 24647.00, 73941.00, 1109108.00, 'Diposting', 30, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(25, 9, '2026-09-30', 26164.00, 26164.00, 1229722.00, 'Diposting', 31, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(26, 9, '2026-10-31', 26164.00, 52328.00, 1203558.00, 'Diposting', 32, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(27, 9, '2026-11-30', 26164.00, 78492.00, 1177394.00, 'Diposting', 33, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(28, 10, '2026-09-30', 9292.00, 9292.00, 436708.00, 'Diposting', 34, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(29, 10, '2026-10-31', 9292.00, 18584.00, 427416.00, 'Diposting', 35, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(30, 10, '2026-11-30', 9292.00, 27876.00, 418124.00, 'Diposting', 36, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(31, 11, '2026-09-30', 6133.00, 6133.00, 288267.00, 'Diposting', 37, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(32, 11, '2026-10-31', 6133.00, 12266.00, 282134.00, 'Diposting', 38, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(33, 11, '2026-11-30', 6133.00, 18399.00, 276001.00, 'Diposting', 39, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(34, 12, '2026-09-30', 1667.00, 1667.00, 78331.00, 'Diposting', 40, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(35, 12, '2026-10-31', 1667.00, 3334.00, 76664.00, 'Diposting', 41, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(36, 12, '2026-11-30', 1667.00, 5001.00, 74997.00, 'Diposting', 42, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(37, 13, '2026-09-30', 1352.00, 1352.00, 63548.00, 'Diposting', 43, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(38, 13, '2026-10-31', 1352.00, 2704.00, 62196.00, 'Diposting', 44, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(39, 13, '2026-11-30', 1352.00, 4056.00, 60844.00, 'Diposting', 45, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(40, 14, '2026-09-30', 825.00, 825.00, 38775.00, 'Diposting', 46, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(41, 14, '2026-10-31', 825.00, 1650.00, 37950.00, 'Diposting', 47, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(42, 14, '2026-11-30', 825.00, 2475.00, 37125.00, 'Diposting', 48, '2026-11-30 15:36:48', '2026-11-30 15:36:48'),
(43, 1, '2026-12-31', 114583.00, 458332.00, 5041668.00, 'Diposting', 49, '2026-12-02 09:58:11', '2026-12-07 08:07:13'),
(44, 2, '2026-12-31', 37458.00, 149832.00, 1648168.00, 'Diposting', 50, '2026-12-02 09:58:11', '2026-12-02 09:58:11'),
(45, 3, '2026-12-31', 6188.00, 24752.00, 272248.00, 'Diposting', 51, '2026-12-02 09:58:11', '2026-12-02 09:58:11'),
(46, 4, '2026-12-31', 2500.00, 10000.00, 110000.00, 'Diposting', 52, '2026-12-02 09:58:11', '2026-12-02 09:58:11'),
(47, 5, '2026-12-31', 28769.00, 115076.00, 1265824.00, 'Diposting', 53, '2026-12-02 09:58:11', '2026-12-02 09:58:11'),
(48, 6, '2026-12-31', 6021.00, 24084.00, 264916.00, 'Diposting', 54, '2026-12-02 09:58:11', '2026-12-02 09:58:11'),
(49, 7, '2026-12-31', 26563.00, 106252.00, 1168748.00, 'Diposting', 55, '2026-12-02 09:58:11', '2026-12-02 09:58:11'),
(50, 8, '2026-12-31', 24647.00, 98588.00, 1084461.00, 'Diposting', 56, '2026-12-02 09:58:11', '2026-12-02 09:58:11'),
(51, 9, '2026-12-31', 26164.00, 104656.00, 1151230.00, 'Diposting', 57, '2026-12-02 09:58:11', '2026-12-02 09:58:11'),
(52, 10, '2026-12-31', 9292.00, 37168.00, 408832.00, 'Diposting', 58, '2026-12-02 09:58:11', '2026-12-02 09:58:11'),
(53, 11, '2026-12-31', 6133.00, 24532.00, 269868.00, 'Diposting', 59, '2026-12-02 09:58:12', '2026-12-02 09:58:12'),
(54, 12, '2026-12-31', 1667.00, 6668.00, 73330.00, 'Diposting', 60, '2026-12-02 09:58:12', '2026-12-02 09:58:12'),
(55, 13, '2026-12-31', 1352.00, 5408.00, 59492.00, 'Diposting', 61, '2026-12-02 09:58:12', '2026-12-02 09:58:12'),
(56, 14, '2026-12-31', 825.00, 3300.00, 36300.00, 'Diposting', 62, '2026-12-02 09:58:12', '2026-12-02 09:58:12'),
(57, 1, '2027-01-31', 114583.00, 572915.00, 4927085.00, 'Diposting', 63, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(58, 1, '2027-02-28', 114583.00, 687498.00, 4812502.00, 'Diposting', 64, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(59, 1, '2027-03-31', 114583.00, 802081.00, 4697919.00, 'Diposting', 65, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(60, 1, '2027-04-30', 114583.00, 916664.00, 4583336.00, 'Diposting', 66, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(61, 1, '2027-05-31', 114583.00, 1031247.00, 4468753.00, 'Diposting', 67, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(62, 1, '2027-06-30', 114583.00, 1145830.00, 4354170.00, 'Diposting', 68, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(63, 1, '2027-07-31', 114583.00, 1260413.00, 4239587.00, 'Diposting', 69, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(64, 1, '2027-08-31', 114583.00, 1374996.00, 4125004.00, 'Diposting', 70, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(65, 1, '2027-09-30', 114583.00, 1489579.00, 4010421.00, 'Diposting', 71, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(66, 1, '2027-10-31', 114583.00, 1604162.00, 3895838.00, 'Diposting', 72, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(67, 1, '2027-11-30', 114583.00, 1718745.00, 3781255.00, 'Diposting', 73, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(68, 1, '2027-12-31', 114583.00, 1833328.00, 3666672.00, 'Diposting', 74, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(69, 2, '2027-01-31', 37458.00, 187290.00, 1610710.00, 'Diposting', 75, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(70, 2, '2027-02-28', 37458.00, 224748.00, 1573252.00, 'Diposting', 76, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(71, 2, '2027-03-31', 37458.00, 262206.00, 1535794.00, 'Diposting', 77, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(72, 2, '2027-04-30', 37458.00, 299664.00, 1498336.00, 'Diposting', 78, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(73, 2, '2027-05-31', 37458.00, 337122.00, 1460878.00, 'Diposting', 79, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(74, 2, '2027-06-30', 37458.00, 374580.00, 1423420.00, 'Diposting', 80, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(75, 2, '2027-07-31', 37458.00, 412038.00, 1385962.00, 'Diposting', 81, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(76, 2, '2027-08-31', 37458.00, 449496.00, 1348504.00, 'Diposting', 82, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(77, 2, '2027-09-30', 37458.00, 486954.00, 1311046.00, 'Diposting', 83, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(78, 2, '2027-10-31', 37458.00, 524412.00, 1273588.00, 'Diposting', 84, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(79, 2, '2027-11-30', 37458.00, 561870.00, 1236130.00, 'Diposting', 85, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(80, 2, '2027-12-31', 37458.00, 599328.00, 1198672.00, 'Diposting', 86, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(81, 3, '2027-01-31', 6188.00, 30940.00, 266060.00, 'Diposting', 87, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(82, 3, '2027-02-28', 6188.00, 37128.00, 259872.00, 'Diposting', 88, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(83, 3, '2027-03-31', 6188.00, 43316.00, 253684.00, 'Diposting', 89, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(84, 3, '2027-04-30', 6188.00, 49504.00, 247496.00, 'Diposting', 90, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(85, 3, '2027-05-31', 6188.00, 55692.00, 241308.00, 'Diposting', 91, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(86, 3, '2027-06-30', 6188.00, 61880.00, 235120.00, 'Diposting', 92, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(87, 3, '2027-07-31', 6188.00, 68068.00, 228932.00, 'Diposting', 93, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(88, 3, '2027-08-31', 6188.00, 74256.00, 222744.00, 'Diposting', 94, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(89, 3, '2027-09-30', 6188.00, 80444.00, 216556.00, 'Diposting', 95, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(90, 3, '2027-10-31', 6188.00, 86632.00, 210368.00, 'Diposting', 96, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(91, 3, '2027-11-30', 6188.00, 92820.00, 204180.00, 'Diposting', 97, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(92, 3, '2027-12-31', 6188.00, 99008.00, 197992.00, 'Diposting', 98, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(93, 4, '2027-01-31', 2500.00, 12500.00, 107500.00, 'Diposting', 99, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(94, 4, '2027-02-28', 2500.00, 15000.00, 105000.00, 'Diposting', 100, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(95, 4, '2027-03-31', 2500.00, 17500.00, 102500.00, 'Diposting', 101, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(96, 4, '2027-04-30', 2500.00, 20000.00, 100000.00, 'Diposting', 102, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(97, 4, '2027-05-31', 2500.00, 22500.00, 97500.00, 'Diposting', 103, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(98, 4, '2027-06-30', 2500.00, 25000.00, 95000.00, 'Diposting', 104, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(99, 4, '2027-07-31', 2500.00, 27500.00, 92500.00, 'Diposting', 105, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(100, 4, '2027-08-31', 2500.00, 30000.00, 90000.00, 'Diposting', 106, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(101, 4, '2027-09-30', 2500.00, 32500.00, 87500.00, 'Diposting', 107, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(102, 4, '2027-10-31', 2500.00, 35000.00, 85000.00, 'Diposting', 108, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(103, 4, '2027-11-30', 2500.00, 37500.00, 82500.00, 'Diposting', 109, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(104, 4, '2027-12-31', 2500.00, 40000.00, 80000.00, 'Diposting', 110, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(105, 5, '2027-01-31', 28769.00, 143845.00, 1237055.00, 'Diposting', 111, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(106, 5, '2027-02-28', 28769.00, 172614.00, 1208286.00, 'Diposting', 112, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(107, 5, '2027-03-31', 28769.00, 201383.00, 1179517.00, 'Diposting', 113, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(108, 5, '2027-04-30', 28769.00, 230152.00, 1150748.00, 'Diposting', 114, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(109, 5, '2027-05-31', 28769.00, 258921.00, 1121979.00, 'Diposting', 115, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(110, 5, '2027-06-30', 28769.00, 287690.00, 1093210.00, 'Diposting', 116, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(111, 5, '2027-07-31', 28769.00, 316459.00, 1064441.00, 'Diposting', 117, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(112, 5, '2027-08-31', 28769.00, 345228.00, 1035672.00, 'Diposting', 118, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(113, 5, '2027-09-30', 28769.00, 373997.00, 1006903.00, 'Diposting', 119, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(114, 5, '2027-10-31', 28769.00, 402766.00, 978134.00, 'Diposting', 120, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(115, 5, '2027-11-30', 28769.00, 431535.00, 949365.00, 'Diposting', 121, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(116, 5, '2027-12-31', 28769.00, 460304.00, 920596.00, 'Diposting', 122, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(117, 6, '2027-01-31', 6021.00, 30105.00, 258895.00, 'Diposting', 123, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(118, 6, '2027-02-28', 6021.00, 36126.00, 252874.00, 'Diposting', 124, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(119, 6, '2027-03-31', 6021.00, 42147.00, 246853.00, 'Diposting', 125, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(120, 6, '2027-04-30', 6021.00, 48168.00, 240832.00, 'Diposting', 126, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(121, 6, '2027-05-31', 6021.00, 54189.00, 234811.00, 'Diposting', 127, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(122, 6, '2027-06-30', 6021.00, 60210.00, 228790.00, 'Diposting', 128, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(123, 6, '2027-07-31', 6021.00, 66231.00, 222769.00, 'Diposting', 129, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(124, 6, '2027-08-31', 6021.00, 72252.00, 216748.00, 'Diposting', 130, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(125, 6, '2027-09-30', 6021.00, 78273.00, 210727.00, 'Diposting', 131, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(126, 6, '2027-10-31', 6021.00, 84294.00, 204706.00, 'Diposting', 132, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(127, 6, '2027-11-30', 6021.00, 90315.00, 198685.00, 'Diposting', 133, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(128, 6, '2027-12-31', 6021.00, 96336.00, 192664.00, 'Diposting', 134, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(129, 7, '2027-01-31', 26563.00, 132815.00, 1142185.00, 'Diposting', 135, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(130, 7, '2027-02-28', 26563.00, 159378.00, 1115622.00, 'Diposting', 136, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(131, 7, '2027-03-31', 26563.00, 185941.00, 1089059.00, 'Diposting', 137, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(132, 7, '2027-04-30', 26563.00, 212504.00, 1062496.00, 'Diposting', 138, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(133, 7, '2027-05-31', 26563.00, 239067.00, 1035933.00, 'Diposting', 139, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(134, 7, '2027-06-30', 26563.00, 265630.00, 1009370.00, 'Diposting', 140, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(135, 7, '2027-07-31', 26563.00, 292193.00, 982807.00, 'Diposting', 141, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(136, 7, '2027-08-31', 26563.00, 318756.00, 956244.00, 'Diposting', 142, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(137, 7, '2027-09-30', 26563.00, 345319.00, 929681.00, 'Diposting', 143, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(138, 7, '2027-10-31', 26563.00, 371882.00, 903118.00, 'Diposting', 144, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(139, 7, '2027-11-30', 26563.00, 398445.00, 876555.00, 'Diposting', 145, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(140, 7, '2027-12-31', 26563.00, 425008.00, 849992.00, 'Diposting', 146, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(141, 8, '2027-01-31', 24647.00, 123235.00, 1059814.00, 'Diposting', 147, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(142, 8, '2027-02-28', 24647.00, 147882.00, 1035167.00, 'Diposting', 148, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(143, 8, '2027-03-31', 24647.00, 172529.00, 1010520.00, 'Diposting', 149, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(144, 8, '2027-04-30', 24647.00, 197176.00, 985873.00, 'Diposting', 150, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(145, 8, '2027-05-31', 24647.00, 221823.00, 961226.00, 'Diposting', 151, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(146, 8, '2027-06-30', 24647.00, 246470.00, 936579.00, 'Diposting', 152, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(147, 8, '2027-07-31', 24647.00, 271117.00, 911932.00, 'Diposting', 153, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(148, 8, '2027-08-31', 24647.00, 295764.00, 887285.00, 'Diposting', 154, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(149, 8, '2027-09-30', 24647.00, 320411.00, 862638.00, 'Diposting', 155, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(150, 8, '2027-10-31', 24647.00, 345058.00, 837991.00, 'Diposting', 156, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(151, 8, '2027-11-30', 24647.00, 369705.00, 813344.00, 'Diposting', 157, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(152, 8, '2027-12-31', 24647.00, 394352.00, 788697.00, 'Diposting', 158, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(153, 9, '2027-01-31', 26164.00, 130820.00, 1125066.00, 'Diposting', 159, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(154, 9, '2027-02-28', 26164.00, 156984.00, 1098902.00, 'Diposting', 160, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(155, 9, '2027-03-31', 26164.00, 183148.00, 1072738.00, 'Diposting', 161, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(156, 9, '2027-04-30', 26164.00, 209312.00, 1046574.00, 'Diposting', 162, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(157, 9, '2027-05-31', 26164.00, 235476.00, 1020410.00, 'Diposting', 163, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(158, 9, '2027-06-30', 26164.00, 261640.00, 994246.00, 'Diposting', 164, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(159, 9, '2027-07-31', 26164.00, 287804.00, 968082.00, 'Diposting', 165, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(160, 9, '2027-08-31', 26164.00, 313968.00, 941918.00, 'Diposting', 166, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(161, 9, '2027-09-30', 26164.00, 340132.00, 915754.00, 'Diposting', 167, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(162, 9, '2027-10-31', 26164.00, 366296.00, 889590.00, 'Diposting', 168, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(163, 9, '2027-11-30', 26164.00, 392460.00, 863426.00, 'Diposting', 169, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(164, 9, '2027-12-31', 26164.00, 418624.00, 837262.00, 'Diposting', 170, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(165, 10, '2027-01-31', 9292.00, 46460.00, 399540.00, 'Diposting', 171, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(166, 10, '2027-02-28', 9292.00, 55752.00, 390248.00, 'Diposting', 172, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(167, 10, '2027-03-31', 9292.00, 65044.00, 380956.00, 'Diposting', 173, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(168, 10, '2027-04-30', 9292.00, 74336.00, 371664.00, 'Diposting', 174, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(169, 10, '2027-05-31', 9292.00, 83628.00, 362372.00, 'Diposting', 175, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(170, 10, '2027-06-30', 9292.00, 92920.00, 353080.00, 'Diposting', 176, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(171, 10, '2027-07-31', 9292.00, 102212.00, 343788.00, 'Diposting', 177, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(172, 10, '2027-08-31', 9292.00, 111504.00, 334496.00, 'Diposting', 178, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(173, 10, '2027-09-30', 9292.00, 120796.00, 325204.00, 'Diposting', 179, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(174, 10, '2027-10-31', 9292.00, 130088.00, 315912.00, 'Diposting', 180, '2026-12-09 07:31:27', '2026-12-09 07:31:27'),
(175, 10, '2027-11-30', 9292.00, 139380.00, 306620.00, 'Diposting', 181, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(176, 10, '2027-12-31', 9292.00, 148672.00, 297328.00, 'Diposting', 182, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(177, 11, '2027-01-31', 6133.00, 30665.00, 263735.00, 'Diposting', 183, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(178, 11, '2027-02-28', 6133.00, 36798.00, 257602.00, 'Diposting', 184, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(179, 11, '2027-03-31', 6133.00, 42931.00, 251469.00, 'Diposting', 185, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(180, 11, '2027-04-30', 6133.00, 49064.00, 245336.00, 'Diposting', 186, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(181, 11, '2027-05-31', 6133.00, 55197.00, 239203.00, 'Diposting', 187, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(182, 11, '2027-06-30', 6133.00, 61330.00, 233070.00, 'Diposting', 188, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(183, 11, '2027-07-31', 6133.00, 67463.00, 226937.00, 'Diposting', 189, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(184, 11, '2027-08-31', 6133.00, 73596.00, 220804.00, 'Diposting', 190, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(185, 11, '2027-09-30', 6133.00, 79729.00, 214671.00, 'Diposting', 191, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(186, 11, '2027-10-31', 6133.00, 85862.00, 208538.00, 'Diposting', 192, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(187, 11, '2027-11-30', 6133.00, 91995.00, 202405.00, 'Diposting', 193, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(188, 11, '2027-12-31', 6133.00, 98128.00, 196272.00, 'Diposting', 194, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(189, 12, '2027-01-31', 1667.00, 8335.00, 71663.00, 'Diposting', 195, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(190, 12, '2027-02-28', 1667.00, 10002.00, 69996.00, 'Diposting', 196, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(191, 12, '2027-03-31', 1667.00, 11669.00, 68329.00, 'Diposting', 197, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(192, 12, '2027-04-30', 1667.00, 13336.00, 66662.00, 'Diposting', 198, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(193, 12, '2027-05-31', 1667.00, 15003.00, 64995.00, 'Diposting', 199, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(194, 12, '2027-06-30', 1667.00, 16670.00, 63328.00, 'Diposting', 200, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(195, 12, '2027-07-31', 1667.00, 18337.00, 61661.00, 'Diposting', 201, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(196, 12, '2027-08-31', 1667.00, 20004.00, 59994.00, 'Diposting', 202, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(197, 12, '2027-09-30', 1667.00, 21671.00, 58327.00, 'Diposting', 203, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(198, 12, '2027-10-31', 1667.00, 23338.00, 56660.00, 'Diposting', 204, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(199, 12, '2027-11-30', 1667.00, 25005.00, 54993.00, 'Diposting', 205, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(200, 12, '2027-12-31', 1667.00, 26672.00, 53326.00, 'Diposting', 206, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(201, 13, '2027-01-31', 1352.00, 6760.00, 58140.00, 'Diposting', 207, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(202, 13, '2027-02-28', 1352.00, 8112.00, 56788.00, 'Diposting', 208, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(203, 13, '2027-03-31', 1352.00, 9464.00, 55436.00, 'Diposting', 209, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(204, 13, '2027-04-30', 1352.00, 10816.00, 54084.00, 'Diposting', 210, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(205, 13, '2027-05-31', 1352.00, 12168.00, 52732.00, 'Diposting', 211, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(206, 13, '2027-06-30', 1352.00, 13520.00, 51380.00, 'Diposting', 212, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(207, 13, '2027-07-31', 1352.00, 14872.00, 50028.00, 'Diposting', 213, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(208, 13, '2027-08-31', 1352.00, 16224.00, 48676.00, 'Diposting', 214, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(209, 13, '2027-09-30', 1352.00, 17576.00, 47324.00, 'Diposting', 215, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(210, 13, '2027-10-31', 1352.00, 18928.00, 45972.00, 'Diposting', 216, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(211, 13, '2027-11-30', 1352.00, 20280.00, 44620.00, 'Diposting', 217, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(212, 13, '2027-12-31', 1352.00, 21632.00, 43268.00, 'Diposting', 218, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(213, 14, '2027-01-31', 825.00, 4125.00, 35475.00, 'Diposting', 219, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(214, 14, '2027-02-28', 825.00, 4950.00, 34650.00, 'Diposting', 220, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(215, 14, '2027-03-31', 825.00, 5775.00, 33825.00, 'Diposting', 221, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(216, 14, '2027-04-30', 825.00, 6600.00, 33000.00, 'Diposting', 222, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(217, 14, '2027-05-31', 825.00, 7425.00, 32175.00, 'Diposting', 223, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(218, 14, '2027-06-30', 825.00, 8250.00, 31350.00, 'Diposting', 224, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(219, 14, '2027-07-31', 825.00, 9075.00, 30525.00, 'Diposting', 225, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(220, 14, '2027-08-31', 825.00, 9900.00, 29700.00, 'Diposting', 226, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(221, 14, '2027-09-30', 825.00, 10725.00, 28875.00, 'Diposting', 227, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(222, 14, '2027-10-31', 825.00, 11550.00, 28050.00, 'Diposting', 228, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(223, 14, '2027-11-30', 825.00, 12375.00, 27225.00, 'Diposting', 229, '2026-12-09 07:31:28', '2026-12-09 07:31:28'),
(224, 14, '2027-12-31', 825.00, 13200.00, 26400.00, 'Diposting', 230, '2026-12-09 07:31:28', '2026-12-09 07:31:28');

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
(1, 'TRX-0005', 'PIUTANG', 1, 'Transaksi', NULL, 5, '2026-09-30', '2026-11-30', 300000.00, 0.00, 'DIBATALKAN', 'Jasa Dokumentasi Wisuda', '2026-11-30 13:25:25', '2026-11-30 13:29:19');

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
(1, 1, '2026-07-01', 809650.00, 0.00, NULL, '2026-11-30 13:09:28', '2026-12-07 04:39:32'),
(2, 3, '2026-09-01', 297500.00, 0.00, NULL, '2026-11-30 13:24:09', '2026-11-30 13:24:09'),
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
(31, 57, '2026-09-01', 150000.00, 0.00, NULL, '2026-11-30 14:07:40', '2026-11-30 14:07:40'),
(32, 42, '2026-07-01', 0.00, 0.00, NULL, '2026-11-30 16:12:51', '2026-11-30 16:13:41'),
(33, 10, '2026-05-01', 5500000.00, 0.00, NULL, '2026-12-07 05:40:29', '2026-12-07 08:07:13');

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
(3, 2, 'Karyawan 2', 'karyawan2@lucka.agency', '$2y$10$VCVKmrLxdpinDzX6OJ5vX.D98BGjAH8rZ.mD/XXZvkRVafeV7lCSW', 'Karyawan Lucka 2', 1, '2026-12-09 14:16:15', '2026-12-09 07:15:59', '2026-12-09 07:16:15');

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
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=461;

--
-- AUTO_INCREMENT untuk tabel `hak_akses_role`
--
ALTER TABLE `hak_akses_role`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT untuk tabel `input_transaksi`
--
ALTER TABLE `input_transaksi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `jenis_transaksi`
--
ALTER TABLE `jenis_transaksi`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `jurnal_umum`
--
ALTER TABLE `jurnal_umum`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=231;

--
-- AUTO_INCREMENT untuk tabel `kategori_aset`
--
ALTER TABLE `kategori_aset`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `kode_akun`
--
ALTER TABLE `kode_akun`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT untuk tabel `kode_bantu`
--
ALTER TABLE `kode_bantu`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `penyusutan`
--
ALTER TABLE `penyusutan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=225;

--
-- AUTO_INCREMENT untuk tabel `perlengkapan`
--
ALTER TABLE `perlengkapan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `piutang_utang`
--
ALTER TABLE `piutang_utang`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT untuk tabel `saldo_awal_bantu`
--
ALTER TABLE `saldo_awal_bantu`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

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

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_jurnal_umum`  AS SELECT `ju`.`id` AS `jurnal_umum_id`, `ju`.`no_jurnal` AS `no_jurnal`, `ju`.`tanggal` AS `tanggal`, `ju`.`bukti_transaksi` AS `bukti_transaksi`, `ju`.`keterangan` AS `keterangan`, `ju`.`jenis_jurnal` AS `jenis_jurnal`, `ju`.`sumber` AS `sumber`, `ju`.`referensi_sumber` AS `referensi_sumber`, `dju`.`baris_ke` AS `baris_ke`, `ka`.`id` AS `akun_id`, `ka`.`kode_akun` AS `kode_akun`, `ka`.`nama_akun` AS `nama_akun`, `ka`.`kelas` AS `kelas`, `kb`.`id` AS `kode_bantu_id`, `kb`.`kode_bantu` AS `kode_bantu`, `kb`.`nama` AS `nama_pihak`, `dju`.`debet` AS `debet`, `dju`.`kredit` AS `kredit` FROM (((`jurnal_umum` `ju` join `detail_jurnal_umum` `dju` on((`dju`.`jurnal_umum_id` = `ju`.`id`))) join `kode_akun` `ka` on((`ka`.`id` = `dju`.`akun_id`))) left join `kode_bantu` `kb` on((`kb`.`id` = `dju`.`kode_bantu_id`))) ORDER BY `ju`.`tanggal` ASC, `ju`.`id` ASC, `dju`.`baris_ke` ASC ;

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

<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (! function_exists('v_jurnal_umum_sql')) {
	/**
	 * Pengganti VIEW v_jurnal_umum dalam bentuk derived table (subquery)
	 * untuk kompatibilitas shared hosting InfinityFree.
	 *
	 * @return string
	 */
	function v_jurnal_umum_sql()
	{
		return "(
			SELECT
				`ju`.`id` AS `jurnal_umum_id`,
				`ju`.`no_jurnal` AS `no_jurnal`,
				`ju`.`tanggal` AS `tanggal`,
				`ju`.`bukti_transaksi` AS `bukti_transaksi`,
				`ju`.`keterangan` AS `keterangan`,
				`ju`.`jenis_jurnal` AS `jenis_jurnal`,
				`ju`.`sumber` AS `sumber`,
				`ju`.`referensi_sumber` AS `referensi_sumber`,
				`dju`.`baris_ke` AS `baris_ke`,
				`ka`.`id` AS `akun_id`,
				`ka`.`kode_akun` AS `kode_akun`,
				`ka`.`nama_akun` AS `nama_akun`,
				`ka`.`kelas` AS `kelas`,
				`kb`.`id` AS `kode_bantu_id`,
				`kb`.`kode_bantu` AS `kode_bantu`,
				`kb`.`nama` AS `nama_pihak`,
				`dju`.`debet` AS `debet`,
				`dju`.`kredit` AS `kredit`
			FROM `jurnal_umum` `ju`
			JOIN `detail_jurnal_umum` `dju` ON `dju`.`jurnal_umum_id` = `ju`.`id`
			JOIN `kode_akun` `ka` ON `ka`.`id` = `dju`.`akun_id`
			LEFT JOIN `kode_bantu` `kb` ON `kb`.`id` = `dju`.`kode_bantu_id`
		) AS `v_jurnal_umum`";
	}
}

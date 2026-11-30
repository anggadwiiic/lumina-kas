<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if ( ! function_exists('rbac_can')) {
	function rbac_can($kode_modul, $aksi = 'lihat')
	{
		$CI =& get_instance();
		if ( ! isset($CI->rbac)) {
			$CI->load->library('rbac');
		}
		return $CI->rbac->can($kode_modul, $aksi);
	}
}

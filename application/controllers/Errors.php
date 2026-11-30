<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Errors extends MY_Controller
{
	public function not_found()
	{
		if ($this->input->is_ajax_request()) {
			return $this->json_response(array(
				'status'  => 'danger',
				'message' => 'Halaman atau endpoint tidak ditemukan.',
			), 404);
		}

		$this->output->set_status_header(404);
		$this->load->view('errors/lumina_404');
	}
}

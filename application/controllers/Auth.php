<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
	public function __construct() {
		parent::__construct();
        $this->load->library('form_validation');
        $this->load->library('session');
		$this->load->model('Auth_model');
	}

	public function index() {
		$session = $this->session->userdata('status');
		if ($session == '') {
			$this->load->view('login');
		} else {
			redirect('dashboard/index');
		}
	}
	public function login() {
		$this->form_validation->set_rules('username', 'Username', 'required|min_length[5]');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() == TRUE) {
			$username = trim($_POST['username']);
			$password = md5(trim($_POST['password']));
			$data = $this->Auth_model->login($username, $password);

			if ($data == false) {
				$this->session->set_flashdata('error_msg', 'Username / Password incorrectos.');
				redirect('Auth');
			} else {
				$session = array(  
					'id_usuario' => $data[0]->id_usuario,
					'id_perfil' => $data[0]->id_perfil,
					'nombre_perfil' => $data[0]->nombre_perfil,
					'nombre_usuario' => $data[0]->nombre_usuario,
					'id_cliente' => $data[0]->id_cliente,
					//'email_usuario' => $data[0]->$email_usuario,
					'status' => "Loged in",
					'logged_in' => TRUE
				);

				$this->session->set_userdata($session);
				redirect('dashboard/index');
			}
		} else {
			$this->session->sess_destroy();
			$this->session->set_flashdata('error_msg', validation_errors());
			//redirect('Auth');
			$this->load->view('login');
		}
	}
	public function logout() {
		$this->session->sess_destroy();
		redirect('Auth');
	}
}
/* End of file Login.php */
/* Location: ./application/controllers/Login.php */
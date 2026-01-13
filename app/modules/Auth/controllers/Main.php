<?php defined('BASEPATH') or exit('No direct script access allowed');


class Main extends CI_Controller
{
	public function index()
	{
		$this->pageLogin();
	}

	private function view()
	{
		$Data['PageTitle'] = $this->_getTitle() . ' | Halaman Login';
		$Data['appData']   = $this->M_Main->_getApps();

		$this->load->view('Auth/Login', $Data);
	}

	public function pageLogin()
	{
		$getCookie = get_cookie('cookie_apps_' . date('Y'));
		$UserAgent = $this->input->ip_address() . '%' . $this->agent->agent_string();

		if ($this->session->userdata('loginTrue')) {

			if ($this->session->userdata('userLevel') == 'Member') {

				redirect('beranda');
			} elseif ($this->session->userdata('userLevel') == 'Admin') {

				redirect('admin_panel/beranda');
			}
		} elseif ($getCookie != NULL) {

			$LoginResult = $this->M_Auth->attempToken($getCookie, $UserAgent);

			if ($LoginResult == TRUE) {

				if ($this->session->userdata('userLevel') == 'Member') {

					redirect('beranda');
				} elseif ($this->session->userdata('userLevel') == 'Admin') {

					redirect('admin_panel/beranda');
				}
			} else {

				$this->session->sess_destroy();
				delete_cookie('cookie_apps_' . date('Y'));
				redirect('login');
			}
		} else {

			$this->view();

			delete_cookie('cookie_apps_' . date('Y'));
		}
	}

	public function doLogin()
	{
		$this->form_validation->set_rules('vUsername', 'Nama Pengguna', 'trim|required|max_length[20]');
		$this->form_validation->set_rules('vPassword', 'Kata Sandi', 'trim|required|max_length[16]');

		if ($this->form_validation->run() == TRUE) {

			$dateTime = date('Y-m-d H:i:s');
			$username = $this->security->xss_clean($this->input->post('vUsername', TRUE));
			$password = $this->security->xss_clean($this->input->post('vPassword', TRUE));
			$remember = $this->security->xss_clean($this->input->post('vRemember', TRUE));

			$LoginResult = $this->M_Auth->attempt($username, $password);

			if ($LoginResult == TRUE) {

				if ($remember) {

					$UserAgent = $this->input->ip_address() . '%' . $this->agent->agent_string();
					$PlainText = bin2hex(random_bytes(256)) . $UserAgent;
					$RememberToken = hash('sha512', $PlainText);

					set_cookie('cookie_apps_' . date('Y'), $RememberToken, 3600 * 24 * 7);

					$Users = array(
						'cookie' => $RememberToken,
						'user_agent' => $UserAgent,
						'updated_at' => $dateTime
					);

					$updateCookie = $this->M_Main->_update('tbl_data_pengguna', $Users, array('username' => $username));

					if ($updateCookie == TRUE) {

						$this->_storeLog();

						if ($this->session->userdata('userLevel') == 'Member') {

							redirect('beranda');
						} elseif ($this->session->userdata('userLevel') == 'Admin') {

							redirect('admin_panel/beranda');
						}
					} else {

						$this->session->sess_destroy();
						delete_cookie('cookie_apps_' . date('Y'));
						redirect('login');
					}
				} else {

					$this->_storeLog();

					if ($this->session->userdata('userLevel') == 'Member') {

						redirect('beranda');
					} elseif ($this->session->userdata('userLevel') == 'Admin') {

						redirect('admin_panel/beranda');
					} else {

						$this->session->sess_destroy();
						delete_cookie('cookie_apps_' . date('Y'));
						redirect('login');
					}
				}
			} else {

				$this->session->set_flashdata('pesan_error', 'Nama pengguna atau kata sandi tidak sesuai');
				redirect('login');
			}
		} else {

			$this->view();

			delete_cookie('cookie_apps_' . date('Y'));
		}
	}

	public function doLogout()
	{
		$userID   = $this->session->userdata('userID');
		$userName = $this->session->userdata('userName');

		$Users = array(
			'cookie' => NULL,
			'user_agent' => NULL
		);

		$this->M_Main->_update('tbl_data_pengguna', $Users, array('id_pengguna' => $userID, 'username' => $userName));
		$this->session->sess_destroy();
		delete_cookie('cookie_apps_' . date('Y'));
		redirect('login');
	}

	private function _storeLog()
	{
		$userName = $this->session->userdata('userName');
		$userFullName = $this->session->userdata('userFullName');

		$authLogs = array(
			'last_login' => date('Y-m-d H:i:s'),
			'ip_address' => $this->input->ip_address()
		);

		$this->M_Main->_update('tbl_data_pengguna', $authLogs, array('username' => $userName));

		$systemLogs = array(
			'nama_akun' => $userName,
			'nama_lengkap' => $userFullName,
			'keterangan' => 'Berhasil login ke aplikasi',
			'waktu' => date('Y-m-d H:i:s'),
			'ip_address' => $this->input->ip_address(),
			'status' => 'Berhasil'
		);

		$this->M_Main->_add('tbl_data_log', $systemLogs);
	}

	private function _getTitle()
	{
		$getApp = $this->M_Main->_getApps();

		return $getApp['appJHU'];
	}
}

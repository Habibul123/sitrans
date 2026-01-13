<?php defined('BASEPATH') or exit('No direct script access allowed');



class Main extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->driver('cache', array('adapter' => 'file'));
	}

	public function index()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			redirect('admin_panel/beranda');
		} else {
			redirect('beranda');
		}
	}

	public function pageBeranda()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$userClass 	  = $this->session->userdata('userClass');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator') {

						$getAdmin   = $this->M_Main->_specific('tbl_data_pengguna', 'id_pengguna', array('level' => 'Admin'))->num_rows();
						$getUser    = $this->M_Main->_specific('tbl_data_pengguna', 'id_pengguna', array('level' => 'Member'))->num_rows();
						$getStudent = $this->M_Main->_get('tbl_data_siswa', 'id_siswa')->num_rows();
						$lastLogin  = $this->M_Main->_specific('tbl_data_pengguna', 'last_login', array('id_pengguna' => $userID), 1);
						$Logins     = $this->M_Main->_specific('tbl_data_pengguna', array('nama_lengkap', 'level', 'last_login'), 'last_login IS NOT NULL', 15, 'last_login DESC');

						if ($lastLogin->num_rows() == 1) {

							foreach ($lastLogin->result() as $value) {

								$loginTime = $value->last_login;
							}
						}

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['loginTime']    = $loginTime;
						$data['AdminTotal']   = $getAdmin;
						$data['UserTotal']    = $getUser;
						$data['StudentTotal'] = $getStudent;
						$data['Logins']		  = $Logins;
						$data['PageTitle']    = $this->_getTitle() . ' | Beranda';
						$data['appData']      = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();

						$this->load->view('Admin/page_beranda_1', $data);
					} elseif ($userRole == 'Super-Admin') {

						$UnpaidBill  = $this->M_Main->_getSum('tbl_data_tagihan', 'sisa_tagihan', array('status_tagihan' => 'Belum Lunas'));
						$PaidPayment = $this->M_Main->_getSum('tbl_data_pembayaran', 'total_pembayaran', array('status' => 'Lunas'));
						$transTotal  = $this->M_Main->_getSum('tbl_data_transaksi', 'total_pembayaran');
						$getStudent  = $this->M_Main->_get('tbl_data_siswa', 'id_siswa')->num_rows();
						$lastLogin   = $this->M_Main->_specific('tbl_data_pengguna', 'last_login', array('id_pengguna' => $userID), 1);

						if ($lastLogin->num_rows() == 1) {

							foreach ($lastLogin->result() as $value) {

								$loginTime = $value->last_login;
							}
						}

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['loginTime']    = $loginTime;
						$data['UnpaidBill']   = $UnpaidBill;
						$data['PaidPayment']  = $PaidPayment;
						$data['TransTotal']   = $transTotal;
						$data['StudentTotal'] = $getStudent;
						$data['PageTitle']    = $this->_getTitle() . ' | Beranda';
						$data['appData']      = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();
						$data['Income']		  = $this->cache->get('_Incomes');

						$this->load->view('Admin/page_beranda_2', $data);
					} elseif ($userRole == 'Admin') {

						$getStudent = $this->M_Main->_specific('tbl_data_siswa', 'id_siswa', array('kode_kelas' => $userClass))->num_rows();
						$getUser = $this->M_Main->_specific('tbl_data_pengguna', 'id_pengguna', array('kode_kelas' => $userClass, 'level' => 'Member'))->num_rows();
						$lastLogin = $this->M_Main->_specific('tbl_data_pengguna', 'last_login', array('id_pengguna' => $userID), 1);

						if ($lastLogin->num_rows() == 1) {

							foreach ($lastLogin->result() as $value) {

								$loginTime = $value->last_login;
							}
						}

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['loginTime']    = $loginTime;
						$data['StudentTotal'] = $getStudent;
						$data['UserTotal']    = $getUser;
						$data['PageTitle']    = $this->_getTitle() . ' | Beranda';
						$data['appData']      = $this->M_Main->_getApps();

						$this->load->view('Admin/page_beranda_3', $data);
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageManualPayment()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$data['Maintenance']  = $Maintenance;
					$data['userFullName'] = $userFullName;
					$data['userPicture']  = $userPicture;
					$data['userRole']     = $userRole;
					$data['PageTitle']    = $this->_getTitle() . ' | Pembayaran Tunai';
					$data['appData']      = $this->M_Main->_getApps();
					$data['countData'] 	  = $this->M_Main->_countPayments();
					$data['classname']    = $this->M_Main->_getForm('nama_kelas');
					$data['classmajor']   = $this->M_Main->_getForm('jurusan');
					$data['classyear']    = $this->M_Main->_getForm('tahun_ajaran');
					$data['NisDisabled']  = FALSE;

					$this->load->view('Admin/page_pembayaran_tunai_1', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageManualPayment_BL($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$studentID = $this->security->xss_clean($Var);

					$getStudent = $this->_getStudentDetail($studentID, 1);

					if ($getStudent != FALSE) {

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['StudentID']	  = $studentID;
						$data['PageTitle'] 	  = $this->_getTitle() . ' | Daftar Tagihan Siswa';
						$data['appData']      = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();
						$data['studentData']  = $getStudent;
						$data['unpaidBill']	  = $this->M_Main->_specific('tbl_data_tagihan', '*', array('id_siswa' => $studentID, 'status_tagihan' => 'Belum Lunas'));
						$data['paidBill']  	  = $this->M_Main->_specific('tbl_data_tagihan', '*', array('id_siswa' => $studentID, 'status_tagihan' => 'Lunas'));

						$this->load->view('Admin/page_pembayaran_tunai_2', $data);
					} else {

						redirect('admin_panel/pembayaran/tunai');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		}
	}

	public function pageManualPayment_BD($Var, $Var_2)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$studentID = $this->security->xss_clean($Var);
					$billID    = $this->security->xss_clean($Var_2);

					$getStudent = $this->_getStudentDetail($studentID, 1);

					if ($getStudent != FALSE) {

						$getBill = $this->M_Main->_specific('tbl_data_tagihan', '*', array('id_siswa' => $studentID, 'id_tagihan' => $billID), 1);

						if ($getBill->num_rows() == 1) {

							foreach ($getBill->result() as $value) {

								$paymentHis1 = $value->kode_pembayaran_1;
								$paymentHis2 = $value->kode_pembayaran_2;
								$paymentHis3 = $value->kode_pembayaran_3;
								$paymentHis4 = $value->kode_pembayaran_4;
								$paymentHis5 = $value->kode_pembayaran_5;
								$paymentHis6 = $value->kode_pembayaran_6;
								$billStatus  = $value->status_tagihan;

								$paymentCode = array($paymentHis1, $paymentHis2, $paymentHis3, $paymentHis4, $paymentHis5, $paymentHis6);
							}

							$data['Maintenance']  = $Maintenance;
							$data['userFullName'] = $userFullName;
							$data['userPicture']  = $userPicture;
							$data['userRole']     = $userRole;
							$data['StudentID']	  = $Var;
							$data['PageTitle'] 	  = $this->_getTitle() . ' | Detail Tagihan Siswa';
							$data['appData']      = $this->M_Main->_getApps();
							$data['countData'] 	  = $this->M_Main->_countPayments();
							$data['BillID']	 	  = $billID;
							$data['BillStatus']   = $billStatus;
							$data['studentData']  = $getStudent;
							$data['billData'] 	  = $getBill;
							$data['paymentData']  = $this->M_Main->_specificIn('tbl_data_pembayaran', 'kode_pembayaran', $paymentCode, array('id_data', 'nama_penyetor', 'status_penyetor', 'total_pembayaran', 'tipe_pembayaran', 'metode_pembayaran', 'waktu_pembayaran', 'status', 'sistem_pembayaran'));

							$this->load->view('Admin/page_pembayaran_tunai_3', $data);
						} else {

							redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
						}
					} else {

						redirect('admin_panel/pembayaran/tunai');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageManualPayment_PSB($Var, $Var_2)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

						$studentID = $this->security->xss_clean($Var);
						$billID    = encryptor('decrypt', $this->security->xss_clean($Var_2));

						$getStudent = $this->_getStudentDetail($studentID, 1);

						if ($getStudent != FALSE) {

							$getBill = $this->M_Main->_specific('tbl_data_tagihan', '*', array('id_siswa' => $studentID, 'id_tagihan' => $billID), 1);

							if ($getBill->num_rows() == 1) {

								foreach ($getBill->result() as $value) {

									$billStatus = $value->status_tagihan;
								}

								if ($billStatus == 'Belum Lunas') {

									$data['Maintenance']  = $Maintenance;
									$data['userFullName'] = $userFullName;
									$data['userPicture']  = $userPicture;
									$data['userRole']     = $userRole;
									$data['StudentID']	  = $Var;
									$data['BillID']	 	  = $billID;
									$data['PageTitle'] 	  = $this->_getTitle() . ' | Bayar Tagihan Siswa';
									$data['appData']      = $this->M_Main->_getApps();
									$data['countData'] 	  = $this->M_Main->_countPayments();
									$data['billData'] 	  = $getBill;
									$data['MinInstment']  = $this->_getSystem('minimal_cicilan_tagihan');

									$this->load->view('Admin/page_pembayaran_tunai_4', $data);
								} else {

									redirect('admin_panel/pembayaran/tunai/' . $Var . '/detail_tagihan/' . $billID);
								}
							} else {

								redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
							}
						} else {

							redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
						}
					} else {

						redirect('admin_panel/beranda');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageManualPayment_PMB($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

						if (!empty($_POST['BillID'])) {

							$studentID = $this->security->xss_clean($Var);

							$getStudent = $this->_getStudentDetail($studentID, 1);

							if ($getStudent != FALSE) {

								$getBill = $this->M_Main->_specificInWithParams('tbl_data_tagihan', 'id_tagihan', $_POST['BillID'], array('id_siswa' => $studentID, 'status_tagihan' => 'Belum Lunas'));

								if ($getBill->num_rows() >= 1) {

									$data['Maintenance']  = $Maintenance;
									$data['userFullName'] = $userFullName;
									$data['userPicture']  = $userPicture;
									$data['userRole']     = $userRole;
									$data['StudentID']	  = $Var;
									$data['Function'] 	  = $this;
									$data['PageTitle'] 	  = $this->_getTitle() . ' | Bayar Tagihan Siswa';
									$data['appData']      = $this->M_Main->_getApps();
									$data['countData'] 	  = $this->M_Main->_countPayments();
									$data['studentData']  = $getStudent;
									$data['billData'] 	  = $getBill;

									$this->load->view('Admin/page_pembayaran_tunai_5', $data);
								} else {

									redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
								}
							} else {

								redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses pembayaran tagihan gagal');
							$this->session->set_flashdata('msgError_c', 'Tidak ada data tagihan yang dipilih');
							redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
						}
					} else {

						redirect('admin_panel/beranda');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageManualPayment_PSP($Var, $Var_2)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userRole    = $this->session->userdata('userRole');
			$Maintenance = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$studentID = $this->security->xss_clean($Var);
					$paymentID = encryptor('decrypt', $this->security->xss_clean($Var_2));

					$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', '*', array('id_siswa' => $studentID, 'id_data' => $paymentID, 'status' => 'Lunas'), 1);

					if ($getPayment->num_rows() == 1) {

						foreach ($getPayment->result() as $value) {

							$billID    	   = $value->id_tagihan;
							$studentNIS    = $value->nis;
							$studentName   = $value->nama_siswa;
							$className     = $value->nama_kelas;
							$classMajor    = $value->jurusan;
							$classYear     = $value->tahun_ajaran;
							$paymentStatus = $value->status;
							$paymentCode   = $value->kode_pembayaran;
							$billMonth     = $value->pembayaran_tagihan;
							$paymentTotal  = $value->total_pembayaran;
							$paymentTime   = $value->waktu_pembayaran;
							$AdminName     = $value->nama_staff;
						}

						if ($paymentStatus == 'Lunas') {

							$this->load->library('pdf');

							$fields = array(
								'tagihan_1',
								'tagihan_2',
								'tagihan_3',
								'tagihan_4',
								'tagihan_5',
								'tagihan_6',
								'tagihan_7',
								'tagihan_8',
								'tagihan_9',
								'tagihan_10',
								'nama_tagihan_1',
								'nama_tagihan_2',
								'nama_tagihan_3',
								'nama_tagihan_4',
								'nama_tagihan_5',
								'nama_tagihan_6',
								'nama_tagihan_7',
								'nama_tagihan_8',
								'nama_tagihan_9',
								'nama_tagihan_10',
								'total_biaya',
								'sisa_tagihan'
							);

							$getBill = $this->M_Main->_specific('tbl_data_tagihan', $fields, array('id_tagihan' => $billID), 1);

							foreach ($getBill->result() as $value) {

								$RestBill = $value->sisa_tagihan;
							}

							$data['appData']  	  = $this->M_Main->_getApps();
							$data['DataID']		  = $paymentID;
							$data['StudentNIS']   = $studentNIS;
							$data['StudentName']  = $studentName;
							$data['ClassName']	  = $className;
							$data['ClassMajor']	  = $classMajor;
							$data['ClassYear']	  = $classYear;
							$data['PaymentTime']  = $paymentTime;
							$data['PaymentCode']  = $paymentCode;
							$data['BillMonth']	  = $billMonth;
							$data['PaymentTotal'] = $paymentTotal;
							$data['AdminName']    = $AdminName;
							$data['billData'] 	  = $getBill;
							$data['RestBill']	  = $RestBill;

							$html = $this->load->view('Admin/page_cetak_nota_1', $data, TRUE);

							$filename = 'Bukti Pembayaran No. ' . $paymentID;
							$this->pdf->generate($html, $filename, TRUE, 'A4', 'portrait');
						} else {

							redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
						}
					} else {

						redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageManualPayment_PMP($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			if (!empty($_POST['DataID'])) {

				$userRole    = $this->session->userdata('userRole');
				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

						$studentID = $this->security->xss_clean($Var);
						$dataID    = $_POST['DataID'];

						$getStudent = $this->_getStudentDetail($studentID, 1);

						if ($getStudent != FALSE) {

							$getPayment = $this->M_Main->_specificInWithParams('tbl_data_pembayaran', 'id_data', $dataID, array('id_siswa' => $studentID, 'status' => 'Lunas'));

							if ($getPayment->num_rows() >= 1) {

								$this->load->library('pdf');

								foreach ($getPayment->result() as $value) {

									$billID         = $value->id_tagihan;
									$studentNIS     = $value->nis;
									$studentName    = $value->nama_siswa;
									$className		= $value->nama_kelas;
									$classMajor		= $value->jurusan;
									$classYear		= $value->tahun_ajaran;
									$AdminName      = $value->nama_staff;
									$paymentTotal[] = $value->total_pembayaran;
								}

								$fields = array(
									'bulan_tahun',
									'tagihan_1',
									'tagihan_2',
									'tagihan_3',
									'tagihan_4',
									'tagihan_5',
									'tagihan_6',
									'tagihan_7',
									'tagihan_8',
									'tagihan_9',
									'tagihan_10',
									'nama_tagihan_1',
									'nama_tagihan_2',
									'nama_tagihan_3',
									'nama_tagihan_4',
									'nama_tagihan_5',
									'nama_tagihan_6',
									'nama_tagihan_7',
									'nama_tagihan_8',
									'nama_tagihan_9',
									'nama_tagihan_10',
									'total_biaya'
								);

								$getBill = $this->M_Main->_specificIn('tbl_data_tagihan', 'id_tagihan', $billID, $fields, NULL, FALSE);

								$data['appData']      = $this->M_Main->_getApps();
								$data['StudentNIS']   = $studentNIS;
								$data['StudentName']  = $studentName;
								$data['ClassName']	  = $className;
								$data['ClassMajor']	  = $classMajor;
								$data['ClassYear']	  = $classYear;
								$data['AdminName']    = $AdminName;
								$data['billData']     = $getBill;
								$data['paymentData']  = $getPayment;

								$html = $this->load->view('Admin/page_cetak_nota_2', $data, TRUE);

								$filename = 'Bukti Pembayaran Tagihan';
								$this->pdf->generate($html, $filename, TRUE, 'A4', 'portrait');
							} else {

								redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
							}
						} else {

							redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
						}
					} else {

						redirect('admin_panel/beranda');
					}
				}
			} else {

				$this->session->set_flashdata('msgError', 'Proses cetak bukti pembayaran gagal');
				$this->session->set_flashdata('msgError_c', 'Tidak ada data pembayaran yang dipilih');
				redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
			}
		} else {

			redirect('beranda');
		}
	}

	public function doManualPayment_SP($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('form_1', 'ID Tagihan', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('nama_penyetor', 'Nama Penyetor', 'required|min_length[3]|max_length[35]');
					$this->form_validation->set_rules('status_penyetor', 'Status Penyetor', 'required');
					$this->form_validation->set_rules('total_pembayaran', 'Total Pembayaran', 'trim|required|numeric|min_length[3]|max_length[14]');
					$this->form_validation->set_rules('tipe_pembayaran', 'Tipe Pembayaran', 'required');

					$billID   = $this->security->xss_clean($this->input->post('form_1', TRUE));
					$newBillID = encryptor('decrypt', $billID);

					if ($this->form_validation->run() == TRUE) {

						$dateTime     = date('Y-m-d H:i:s');
						$PayerName    = $this->security->xss_clean($this->input->post('nama_penyetor', TRUE));
						$PayerStatus  = $this->security->xss_clean($this->input->post('status_penyetor', TRUE));
						$paymentTotal = $this->security->xss_clean($this->input->post('total_pembayaran', TRUE));
						$paymentType  = $this->security->xss_clean($this->input->post('tipe_pembayaran', TRUE));

						$getBill = $this->M_Main->_specific('tbl_data_tagihan', '*', array('id_tagihan' => $newBillID, 'status_tagihan' => 'Belum Lunas'), 1);

						if ($getBill->num_rows() == 1) {

							$MinInstallment = $this->_getSystem('minimal_cicilan_tagihan');

							foreach ($getBill->result() as $value) {

								$studentID    = $value->id_siswa;
								$studentNIS   = $value->nis;
								$paymentID    = $value->id_pembayaran;
								$studentName  = $value->nama_siswa;
								$className    = $value->nama_kelas;
								$classMajor   = $value->jurusan;
								$classYear    = $value->tahun_ajaran;
								$classCode    = $value->kode_kelas;
								$billCode	  = $value->kode_tagihan;
								$billInvoice  = $value->invoice_pembayaran;
								$AmountPaid   = $value->jumlah_dibayar;
								$billStatus   = $value->status_tagihan;
								$billTotal    = $value->total_biaya - $value->jumlah_dibayar;
								$paymentHis1  = $value->pembayaran_1;
								$paymentHis2  = $value->pembayaran_2;
								$paymentHis3  = $value->pembayaran_3;
								$paymentHis4  = $value->pembayaran_4;
								$paymentHis5  = $value->pembayaran_5;
								$paymentHis6  = $value->pembayaran_6;
								$MonthYear    = $value->bulan_tahun;
							}

							if ($billStatus == 'Belum Lunas') {

								if ($paymentTotal > $billTotal) {

									$this->session->set_flashdata('msgError', 'Proses pembayaran gagal');
									$this->session->set_flashdata('msgError_c', 'Total biaya yang dibayarkan tidak sesuai (terlalu besar)');
									redirect('admin_panel/pembayaran/tunai/' . $Var . '/bayar_tagihan/' . $billID);
								} else {

									if ($paymentType == 'Cicilan' and $paymentHis1 == 0) {

										if ($paymentTotal < $MinInstallment) {

											$this->session->set_flashdata('msgError', 'Proses pembayaran gagal');
											$this->session->set_flashdata('msgError_c', 'Minimal pembayaran cicilan adalah Rp.' . number_format($MinInstallment));
											redirect('admin_panel/pembayaran/tunai/' . $Var . '/bayar_tagihan/' . $billID);
										}
									} elseif ($paymentType == 'Cicilan' and $paymentHis2 == 0) {

										if ($paymentTotal < $MinInstallment) {

											$this->session->set_flashdata('msgError', 'Proses pembayaran gagal');
											$this->session->set_flashdata('msgError_c', 'Minimal pembayaran cicilan adalah Rp.' . number_format($MinInstallment));
											redirect('admin_panel/pembayaran/tunai/' . $Var . '/bayar_tagihan/' . $billID);
										}
									}

									$newPaymentCode = $this->_createPaymentCode();

									$RestBill 		  = $billTotal - $paymentTotal;
									$newBillStatus = $paymentTotal == $billTotal ? 'Lunas' : 'Belum Lunas';
									$newPaymentTotal  = $paymentTotal + $AmountPaid;

									if ($paymentType == 'Cicilan' or $paymentType == 'Bayar Lunas') {

										if ($paymentHis1 == 0 or $paymentHis1 == NULL) {

											$arrBills = array(
												'sisa_tagihan' 		 => $RestBill,
												'jumlah_dibayar' 	 => $newPaymentTotal,
												'kode_pembayaran'	 => $newPaymentCode,
												'invoice_pembayaran' => NULL,
												'status_tagihan' 	 => $newBillStatus,
												'tipe_pembayaran' 	 => $paymentType,
												'pembayaran_1'		 => $paymentTotal,
												'kode_pembayaran_1'  => $newPaymentCode,
												'updated_at' 		 => $dateTime
											);
										} elseif ($paymentHis2 == 0 or $paymentHis2 == NULL) {

											$arrBills = array(
												'sisa_tagihan' 		 => $RestBill,
												'jumlah_dibayar' 	 => $newPaymentTotal,
												'kode_pembayaran'	 => $newPaymentCode,
												'invoice_pembayaran' => NULL,
												'status_tagihan' 	 => $newBillStatus,
												'tipe_pembayaran' 	 => $paymentType,
												'pembayaran_2'		 => $paymentTotal,
												'kode_pembayaran_2'  => $newPaymentCode,
												'updated_at' 		 => $dateTime
											);
										} elseif ($paymentHis3 == 0 or $paymentHis3 == NULL) {

											$arrBills = array(
												'sisa_tagihan' 		 => $RestBill,
												'jumlah_dibayar' 	 => $newPaymentTotal,
												'kode_pembayaran'	 => $newPaymentCode,
												'invoice_pembayaran' => NULL,
												'status_tagihan' 	 => $newBillStatus,
												'tipe_pembayaran' 	 => $paymentType,
												'pembayaran_3'		 => $paymentTotal,
												'kode_pembayaran_3'  => $newPaymentCode,
												'updated_at' 		 => $dateTime
											);
										} elseif ($paymentHis4 == 0 or $paymentHis4 == NULL) {

											$arrBills = array(
												'sisa_tagihan' 		 => $RestBill,
												'jumlah_dibayar' 	 => $newPaymentTotal,
												'kode_pembayaran'	 => $newPaymentCode,
												'invoice_pembayaran' => NULL,
												'status_tagihan' 	 => $newBillStatus,
												'tipe_pembayaran' 	 => $paymentType,
												'pembayaran_4'		 => $paymentTotal,
												'kode_pembayaran_4'  => $newPaymentCode,
												'updated_at' 		 => $dateTime
											);
										} elseif ($paymentHis5 == 0 or $paymentHis5 == NULL) {

											$arrBills = array(
												'sisa_tagihan' 		 => $RestBill,
												'jumlah_dibayar' 	 => $newPaymentTotal,
												'kode_pembayaran'	 => $newPaymentCode,
												'invoice_pembayaran' => NULL,
												'status_tagihan' 	 => $newBillStatus,
												'tipe_pembayaran' 	 => $paymentType,
												'pembayaran_5'		 => $paymentTotal,
												'kode_pembayaran_5'  => $newPaymentCode,
												'updated_at' 		 => $dateTime
											);
										} elseif ($paymentHis6 == 0 or $paymentHis6 == NULL) {

											$arrBills = array(
												'sisa_tagihan' 		 => $RestBill,
												'jumlah_dibayar' 	 => $newPaymentTotal,
												'kode_pembayaran'	 => $newPaymentCode,
												'invoice_pembayaran' => NULL,
												'status_tagihan' 	 => $newBillStatus,
												'tipe_pembayaran' 	 => $paymentType,
												'pembayaran_6'		 => $paymentTotal,
												'kode_pembayaran_6'  => $newPaymentCode,
												'updated_at' 		 => $dateTime
											);
										} else {

											$arrBills = array(
												'sisa_tagihan' 		 => $RestBill,
												'jumlah_dibayar' 	 => $newPaymentTotal,
												'kode_pembayaran'	 => $newPaymentCode,
												'invoice_pembayaran' => NULL,
												'status_tagihan' 	 => $newBillStatus,
												'tipe_pembayaran' 	 => $paymentType,
												'updated_at' 		 => $dateTime
											);
										}
									} else {

										$arrBills = array(
											'sisa_tagihan' 		=> $RestBill,
											'jumlah_dibayar' 	=> $newPaymentTotal,
											'kode_pembayaran'	=> $newPaymentCode,
											'status_tagihan' 	=> $newBillStatus,
											'tipe_pembayaran' 	=> $paymentType,
											'updated_at' 		=> $dateTime
										);
									}

									$arrPayments = array(
										'id_siswa'			 => $studentID,
										'id_pembayaran' 	 => $paymentID,
										'id_tagihan' 		 => $newBillID,
										'nis'				 => $studentNIS,
										'nama_siswa' 		 => $studentName,
										'nama_kelas'		 => $className,
										'jurusan'			 => $classMajor,
										'tahun_ajaran'		 => $classYear,
										'kode_kelas' 		 => $classCode,
										'pembayaran_tagihan' => "\r - " . $MonthYear . "\r",
										'kode_tagihan' 		 => $billCode,
										'kode_pembayaran' 	 => $newPaymentCode,
										'nama_penyetor' 	 => $PayerName,
										'status_penyetor' 	 => $PayerStatus,
										'total_pembayaran' 	 => $paymentTotal,
										'tipe_pembayaran' 	 => $paymentType,
										'metode_pembayaran'  => 'Tunai',
										'tanggal_pembayaran' => date('Y-m-d'),
										'bulan_pembayaran'   => date('Y-m'),
										'tahun_pembayaran'   => date('Y'),
										'waktu_pembayaran' 	 => $dateTime,
										'waktu_konfirmasi' 	 => $dateTime,
										'status' 			 => 'Lunas',
										'akun_staff'		 => $userName,
										'nama_staff' 		 => $userFullName,
										'sistem_pembayaran'  => 's_pay',
										'created_at' 		 => $dateTime
									);

									$arrTrans = array(
										'id_siswa'			 => $studentID,
										'id_pembayaran' 	 => $paymentID,
										'id_tagihan' 		 => $newBillID,
										'nis'				 => $studentNIS,
										'nama_siswa' 		 => $studentName,
										'nama_kelas'		 => $className,
										'jurusan'			 => $classMajor,
										'tahun_ajaran'		 => $classYear,
										'kode_kelas' 		 => $classCode,
										'kode_tagihan' 		 => $billCode,
										'kode_pembayaran' 	 => $newPaymentCode,
										'kode_transaksi'	 => $billCode . $newPaymentCode,
										'pembayaran_tagihan' => "\r - " . $MonthYear . "\r",
										'total_pembayaran' 	 => $paymentTotal,
										'metode_pembayaran'  => 'Tunai',
										'tanggal_transaksi'  => date('Y-m-d'),
										'waktu_transaksi' 	 => $dateTime,
										'status' 			 => 'Berhasil',
										'akun_staff'		 => $userName,
										'nama_staff' 		 => $userFullName,
										'created_at' 		 => $dateTime
									);

									$inputPayments = $this->M_Main->_add('tbl_data_pembayaran', $arrPayments);

									if ($inputPayments == TRUE) {

										$updateBills = $this->M_Main->_update('tbl_data_tagihan', $arrBills, array('id_tagihan' => $newBillID, 'status_tagihan' => 'Belum Lunas'));

										if ($updateBills == TRUE) {

											$inputTrans = $this->M_Main->_add('tbl_data_transaksi', $arrTrans);

											if ($inputTrans == TRUE) {

												$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', 'id_data', array('nomor_invoice' => $billInvoice, 'status' => 'Menunggu Pembayaran'))->num_rows();

												if ($getPayment >= 1) {

													$arrPayments = array(
														'status' 			=> 'Dibatalkan',
														'alasan_pembatalan' => 'Pembayaran untuk invoice ini tidak valid.',
														'waktu_pembatalan'	=> $dateTime,
														'akun_staff'		=> 'sistem',
														'nama_staff'		=> 'Sistem',
														'updated_at'		=> $dateTime
													);

													$updateBills = $this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('nomor_invoice' => $billInvoice, 'status' => 'Menunggu Pembayaran'));
												}

												$Logs = array(
													'id' => "Kode [$billCode]",
													'nama_akun' => $userName,
													'nama_lengkap' => $userFullName,
													'keterangan' => 'Berhasil melakukan konfirmasi pembayaran tunai',
													'waktu' => $dateTime,
													'ip_address' => $this->input->ip_address(),
													'status' => 'Berhasil'
												);

												$this->M_Main->_add('tbl_data_log', $Logs);

												$this->session->set_flashdata('msgSuccess', 'Proses pembayaran tagihan berhasil');
												redirect('admin_panel/pembayaran/tunai/' . $Var . '/detail_tagihan/' . $newBillID);
											} else {

												$this->session->set_flashdata('msgSuccess', 'Proses pembayaran tagihan berhasil');
												$this->session->set_flashdata('msgSuccess_c', 'Terjadi kesalahan pada saat memproses data transaksi');
												redirect('admin_panel/pembayaran/tunai/' . $Var . '/detail_tagihan/' . $newBillID);
											}
										} else {

											$this->session->set_flashdata('msgError', 'Proses pembayaran tagihan gagal');
											$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data tagihan dari database');
											redirect('admin_panel/pembayaran/tunai/' . $Var . '/bayar_tagihan/' . $billID);
										}
									} else {

										$this->session->set_flashdata('msgError', 'Proses pembayaran tagihan gagal');
										$this->session->set_flashdata('msgError_c', 'Gagal menyimpan data pembayaran ke database');
										redirect('admin_panel/pembayaran/tunai/' . $Var . '/bayar_tagihan/' . $billID);
									}
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses pembayaran tagihan gagal');
								$this->session->set_flashdata('msgError_c', 'Pembayaran tidak valid, status tagihan sudah lunas');
								redirect('admin_panel/pembayaran/tunai/' . $Var . '/bayar_tagihan/' . $billID);
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses pembayaran tagihan gagal');
							$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
							redirect('admin_panel/pembayaran/tunai/' . $Var . '/bayar_tagihan/' . $billID);
						}
					} else {

						$this->session->set_flashdata('msgError', 'Proses pembayaran tagihan gagal');
						$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
						redirect('admin_panel/pembayaran/tunai/' . $Var . '/bayar_tagihan/' . $billID);
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doManualPayment_MP($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$billID = $_POST['form_1'];

					if (empty($billID)) {

						$this->session->set_flashdata('msgError', 'Proses pembayaran tagihan gagal');
						$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
						redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
					} else {

						$this->form_validation->set_rules('nama_penyetor', 'Nama Penyetor', 'required|min_length[3]|max_length[35]');
						$this->form_validation->set_rules('status_penyetor', 'Status Penyetor', 'required');

						if ($this->form_validation->run() == TRUE) {

							$dateTime  	 = date('Y-m-d H:i:s');
							$studentID   = $this->security->xss_clean($Var);
							$PayerName   = $this->security->xss_clean($this->input->post('nama_penyetor', TRUE));
							$PayerStatus = $this->security->xss_clean($this->input->post('status_penyetor', TRUE));

							$getBill = $this->M_Main->_specificInWithParams('tbl_data_tagihan', 'id_tagihan', $billID, array('id_siswa' => $studentID, 'status_tagihan' => 'Belum Lunas'));

							if ($getBill->num_rows() >= 1) {

								$arrPayments = array();
								$arrTrans    = array();
								$arrBills 	 = array();

								foreach ($getBill->result() as $value) {

									$studentNIS  = $value->nis;
									$billStatus  = $value->status_tagihan;
									$billInvoice = $value->invoice_pembayaran;
									$paymentHis1 = $value->pembayaran_1;
									$paymentHis2 = $value->pembayaran_2;
									$paymentHis3 = $value->pembayaran_3;
									$paymentHis4 = $value->pembayaran_4;
									$paymentHis5 = $value->pembayaran_5;
									$paymentHis6 = $value->pembayaran_6;
									$paymentType = ($paymentHis1 == 0 or $paymentHis1 == NULL) ? 'Bayar Lunas' : 'Cicilan';

									if ($billStatus == 'Belum Lunas') {

										$getStudent = $this->_getStudentDetail($studentID, 1);

										if ($getStudent != FALSE) {

											$newPaymentCode   = $this->_createPaymentCode();
											$arrPaymentCode[] = $newPaymentCode;

											array_push($arrPayments, array(
												'id_siswa'			 => $value->id_siswa,
												'id_pembayaran' 	 => $value->id_pembayaran,
												'id_tagihan' 		 => $value->id_tagihan,
												'nis'				 => $studentNIS,
												'nama_siswa' 		 => $value->nama_siswa,
												'nama_kelas'		 => $value->nama_kelas,
												'jurusan'			 => $value->jurusan,
												'tahun_ajaran'		 => $value->tahun_ajaran,
												'kode_kelas' 		 => $value->kode_kelas,
												'pembayaran_tagihan' => "\r - " . $value->bulan_tahun . "\r",
												'kode_tagihan' 		 => $value->kode_tagihan,
												'kode_pembayaran' 	 => $newPaymentCode,
												'nama_penyetor' 	 => $PayerName,
												'status_penyetor' 	 => $PayerStatus,
												'total_pembayaran' 	 => $value->sisa_tagihan,
												'tipe_pembayaran' 	 => $paymentType,
												'metode_pembayaran'  => 'Tunai',
												'tanggal_pembayaran' => date('Y-m-d'),
												'bulan_pembayaran'   => date('Y-m'),
												'tahun_pembayaran'   => date('Y'),
												'waktu_pembayaran' 	 => $dateTime,
												'waktu_konfirmasi' 	 => $dateTime,
												'status' 			 => 'Lunas',
												'akun_staff'		 => $userName,
												'nama_staff' 		 => $userFullName,
												'sistem_pembayaran'  => 's_pay',
												'created_at' 		 => $dateTime
											));

											array_push($arrTrans, array(
												'id_tagihan' 		 => $value->id_tagihan,
												'id_siswa'			 => $value->id_siswa,
												'id_pembayaran' 	 => $value->id_pembayaran,
												'nis'				 => $studentNIS,
												'nama_siswa' 		 => $value->nama_siswa,
												'nama_kelas'		 => $value->nama_kelas,
												'jurusan'			 => $value->jurusan,
												'tahun_ajaran'		 => $value->tahun_ajaran,
												'pembayaran_tagihan' => $value->bulan_tahun,
												'kode_kelas' 		 => $value->kode_kelas,
												'kode_tagihan' 		 => $value->kode_tagihan,
												'kode_pembayaran' 	 => $newPaymentCode,
												'kode_transaksi'	 => $value->kode_tagihan . $newPaymentCode,
												'pembayaran_tagihan' => "\r - " . $value->bulan_tahun . "\r",
												'total_pembayaran' 	 => $value->sisa_tagihan,
												'metode_pembayaran'  => 'Tunai',
												'tanggal_transaksi'  => date('Y-m-d'),
												'waktu_transaksi' 	 => $dateTime,
												'status' 			 => 'Berhasil',
												'akun_staff'		 => $userName,
												'nama_staff' 		 => $userFullName,
												'created_at' 		 => $dateTime
											));

											if ($paymentHis1 == 0 or $paymentHis1 == NULL) {

												$arrBills = array(
													'sisa_tagihan' 		 => 0,
													'jumlah_dibayar' 	 => $value->sisa_tagihan + $value->jumlah_dibayar,
													'status_tagihan' 	 => 'Lunas',
													'tipe_pembayaran' 	 => 'Bayar Lunas',
													'kode_pembayaran'	 => $newPaymentCode,
													'invoice_pembayaran' => NULL,
													'pembayaran_1'		 => $value->sisa_tagihan,
													'kode_pembayaran_1'  => $newPaymentCode,
													'updated_at' 		 => $dateTime
												);
											} elseif ($paymentHis2 == 0 or $paymentHis2 == NULL) {

												$arrBills = array(
													'sisa_tagihan' 		 => 0,
													'jumlah_dibayar' 	 => $value->sisa_tagihan + $value->jumlah_dibayar,
													'status_tagihan' 	 => 'Lunas',
													'tipe_pembayaran' 	 => 'Cicilan',
													'kode_pembayaran'	 => $newPaymentCode,
													'invoice_pembayaran' => NULL,
													'pembayaran_2'		 => $value->sisa_tagihan,
													'kode_pembayaran_2'  => $newPaymentCode,
													'updated_at' 		 => $dateTime
												);
											} elseif ($paymentHis3 == 0 or $paymentHis3 == NULL) {

												$arrBills = array(
													'sisa_tagihan' 		 => 0,
													'jumlah_dibayar' 	 => $value->sisa_tagihan + $value->jumlah_dibayar,
													'status_tagihan' 	 => 'Lunas',
													'tipe_pembayaran' 	 => 'Cicilan',
													'kode_pembayaran'	 => $newPaymentCode,
													'invoice_pembayaran' => NULL,
													'pembayaran_3'		 => $value->sisa_tagihan,
													'kode_pembayaran_3'  => $newPaymentCode,
													'updated_at' 		 => $dateTime
												);
											} elseif ($paymentHis4 == 0 or $paymentHis4 == NULL) {

												$arrBills = array(
													'sisa_tagihan' 		 => 0,
													'jumlah_dibayar' 	 => $value->sisa_tagihan + $value->jumlah_dibayar,
													'status_tagihan' 	 => 'Lunas',
													'tipe_pembayaran' 	 => 'Cicilan',
													'kode_pembayaran'	 => $newPaymentCode,
													'invoice_pembayaran' => NULL,
													'pembayaran_4'		 => $value->sisa_tagihan,
													'kode_pembayaran_4'  => $newPaymentCode,
													'updated_at' 		 => $dateTime
												);
											} elseif ($paymentHis5 == 0 or $paymentHis5 == NULL) {

												$arrBills = array(
													'sisa_tagihan' 		 => 0,
													'jumlah_dibayar' 	 => $value->sisa_tagihan,
													'status_tagihan' 	 => 'Lunas',
													'tipe_pembayaran' 	 => 'Cicilan',
													'kode_pembayaran'	 => $newPaymentCode,
													'invoice_pembayaran' => NULL,
													'pembayaran_5'		 => $value->sisa_tagihan,
													'kode_pembayaran_5'  => $newPaymentCode,
													'updated_at' 		 => $dateTime
												);
											} elseif ($paymentHis6 == 0 or $paymentHis6 == NULL) {

												$arrBills = array(
													'sisa_tagihan' 		 => 0,
													'jumlah_dibayar' 	 => $value->sisa_tagihan,
													'status_tagihan' 	 => 'Lunas',
													'tipe_pembayaran' 	 => 'Cicilan',
													'kode_pembayaran'	 => $newPaymentCode,
													'invoice_pembayaran' => NULL,
													'pembayaran_6'		 => $value->sisa_tagihan,
													'kode_pembayaran_6'  => $newPaymentCode,
													'updated_at' 		 => $dateTime
												);
											} else {

												$arrBills = array(
													'sisa_tagihan' 		 => 0,
													'jumlah_dibayar' 	 => $value->sisa_tagihan,
													'status_tagihan' 	 => 'Lunas',
													'tipe_pembayaran' 	 => 'Bayar Lunas',
													'kode_pembayaran'	 => $newPaymentCode,
													'invoice_pembayaran' => NULL,
													'updated_at' 		 => $dateTime
												);
											}

											$Logs = array(
												'id' => "Kode [$value->kode_tagihan]",
												'nama_akun' => $userName,
												'nama_lengkap' => $userFullName,
												'keterangan' => 'Berhasil melakukan konfirmasi pembayaran tunai',
												'waktu' => $dateTime,
												'ip_address' => $this->input->ip_address(),
												'status' => 'Berhasil'
											);

											$updateBills = $this->M_Main->_updates('tbl_data_tagihan', $arrBills, 'id_tagihan', $value->id_tagihan);

											$this->M_Main->_add('tbl_data_log', $Logs);
										} else {

											$updateBills = FALSE;
											$ErrorReason  = 'Pembayaran tidak valid, silahkan dicoba kembali';
										}
									} else {

										$updateBills = FALSE;
										$ErrorReason  = 'Pembayaran tidak valid, terdapat data tagihan yang sudah lunas';
									}
								}

								if ($updateBills == TRUE) {

									$inputPayments = $this->M_Main->insert_batch('tbl_data_pembayaran', $arrPayments);

									if ($inputPayments == TRUE) {

										$inputTrans = $this->M_Main->insert_batch('tbl_data_transaksi', $arrTrans);

										if ($inputTrans == TRUE) {

											$countOnlinePayment = $this->M_Main->_specificIn('tbl_data_pembayaran', 'nomor_invoice', $billInvoice, 'id_data')->num_rows();

											if ($countOnlinePayment >= 1) {

												$arrPayments = array(
													'status' 			=> 'Dibatalkan',
													'alasan_pembatalan' => 'Pembayaran untuk invoice ini tidak valid.',
													'waktu_pembatalan'	=> $dateTime,
													'nama_staff'		=> 'Sistem',
													'updated_at'		=> $dateTime
												);

												$updateBills = $this->M_Main->_updates('tbl_data_pembayaran', $arrPayments, 'id_tagihan', $billID, array('status' => 'Menunggu Pembayaran'));
											}

											$fields = array(
												'x.id_siswa',
												'x.nis',
												'x.nama_siswa',
												'x.nama_kelas',
												'x.jurusan',
												'x.tahun_ajaran',
												'x.bulan_tahun',
												'x.tagihan_1',
												'x.tagihan_2',
												'x.tagihan_3',
												'x.tagihan_4',
												'x.tagihan_5',
												'x.tagihan_6',
												'x.tagihan_7',
												'x.tagihan_8',
												'x.tagihan_9',
												'x.tagihan_10',
												'x.nama_tagihan_1',
												'x.nama_tagihan_2',
												'x.nama_tagihan_3',
												'x.nama_tagihan_4',
												'x.nama_tagihan_5',
												'x.nama_tagihan_6',
												'x.nama_tagihan_7',
												'x.nama_tagihan_8',
												'x.nama_tagihan_9',
												'x.nama_tagihan_10',
												'x.total_biaya',
												'y.total_pembayaran',
												'y.waktu_pembayaran',
												'y.nama_staff'
											);

											$getPayment = $this->M_Main->_joinIn('tbl_data_tagihan as x', 'tbl_data_pembayaran as y', 'x.id_tagihan = y.id_tagihan', 'y.kode_pembayaran', $arrPaymentCode, $fields);

											if ($getPayment->num_rows() >= 1) {

												$this->load->library('pdf');

												foreach ($getPayment->result() as $value) {

													$studentNIS     = $value->nis;
													$studentName    = $value->nama_siswa;
													$className		= $value->nama_kelas;
													$classMajor		= $value->jurusan;
													$classYear		= $value->tahun_ajaran;
													$paymentTime    = $value->waktu_pembayaran;
													$AdminName      = $value->nama_staff;
													$paymentTotal[] = $value->total_pembayaran;
												}

												$data['appData']      = $this->M_Main->_getApps();
												$data['StudentNIS']   = $studentNIS;
												$data['StudentName']  = $studentName;
												$data['ClassName']	  = $className;
												$data['ClassMajor']	  = $classMajor;
												$data['ClassYear']	  = $classYear;
												$data['PaymentTime']  = $paymentTime;
												$data['AdminName']    = $AdminName;
												$data['PaymentTotal'] = array_sum($paymentTotal);
												$data['billData']     = $getPayment;

												$html = $this->load->view('Admin/page_cetak_nota_3', $data, TRUE);

												$filename = 'Bukti Pembayaran Tagihan';
												$this->pdf->generate($html, $filename, TRUE, 'A4', 'portrait');
											} else {

												$this->session->set_flashdata('msgSuccess', 'Proses pembayaran tagihan berhasil');
												redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
											}
										} else {

											$this->session->set_flashdata('msgSuccess', 'Proses pembayaran tagihan berhasil');
											$this->session->set_flashdata('msgSuccess_c', 'Terjadi kesalahan pada saat memproses data transaksi');
											redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
										}
									} else {

										$this->session->set_flashdata('msgError', 'Proses pembayaran tagihan gagal');
										$this->session->set_flashdata('msgError_c', 'Gagal menambahkan data pembayaran ke database');
										redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
									}
								} else {

									$ErrorReason = 'Gagal memperbarui data tagihan dari database';

									$this->session->set_flashdata('msgError', 'Proses pembayaran tagihan gagal');
									$this->session->set_flashdata('msgError_c', $ErrorReason);
									redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses pembayaran tagihan gagal');
								$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan saat mendapatkan data tagihan');
								redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses pembayaran tagihan gagal');
							$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
							redirect('admin_panel/pembayaran/tunai/' . $Var . '/list_tagihan');
						}
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageOnlinePayment($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					if ($Var == 'unpaid') {

						$paymentStatus = 'Menunggu Pembayaran';
					} elseif ($Var == 'pending') {

						$paymentStatus = 'Menunggu Konfirmasi';
					} elseif ($Var == 'cancel') {

						$paymentStatus = 'Dibatalkan';
					} else {
						redirect('admin_panel/pembayaran/online/unpaid');
					}

					$data['Maintenance']  = $Maintenance;
					$data['userFullName'] = $userFullName;
					$data['userPicture']  = $userPicture;
					$data['userRole']     = $userRole;
					$data['Status']		  = $Var;
					$data['PageTitle'] 	  = $this->_getTitle() . ' | Pembayaran Online';
					$data['appData']      = $this->M_Main->_getApps();
					$data['countData'] 	  = $this->M_Main->_countPayments();
					$data['classname']    = $this->M_Main->_getForm('nama_kelas');
					$data['classmajor']   = $this->M_Main->_getForm('jurusan');
					$data['classyear']    = $this->M_Main->_getForm('tahun_ajaran');
					$data['NisDisabled']  = FALSE;
					$data['paymentData']  = $this->M_Main->_specific('tbl_data_pembayaran', 'id_data', array('status' => $paymentStatus))->num_rows();

					$this->load->view('Admin/page_pembayaran_online_1', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageOnlinePayment_PD($Var, $Var_2)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					if ($Var == 'unpaid' or $Var == 'pending' or $Var == 'paid' or $Var == 'cancel') {

						$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', '*', array('id_data' => $Var_2), 1);

						if ($getPayment->num_rows() == 1) {

							foreach ($getPayment->result() as $value) {

								$dataID 	   = $value->id_data;
								$billID 	   = $value->id_tagihan;
								$studentID     = $value->id_siswa;
								$paymentStatus = $value->status;
								$paymentMethod = $value->metode_pembayaran;
								$paymentSystem = $value->sistem_pembayaran;
							}

							if ($paymentMethod == 'Non-Tunai') {

								$getStudent = $this->_getStudentDetail($studentID, 1);

								if ($getStudent != FALSE) {

									if ($Var == 'unpaid' and $paymentStatus == 'Menunggu Konfirmasi') {

										redirect('admin_panel/pembayaran/online/pending/' . $dataID . '/detail');
									}

									if ($paymentSystem == 's_pay') {

										$fields = array(
											'id_tagihan',
											'kode_tagihan',
											'bulan_tahun',
											'periode',
											'jatuh_tempo',
											'tagihan_1',
											'tagihan_2',
											'tagihan_3',
											'tagihan_4',
											'tagihan_5',
											'tagihan_6',
											'tagihan_7',
											'tagihan_8',
											'tagihan_9',
											'tagihan_10',
											'nama_tagihan_1',
											'nama_tagihan_2',
											'nama_tagihan_3',
											'nama_tagihan_4',
											'nama_tagihan_5',
											'nama_tagihan_6',
											'nama_tagihan_7',
											'nama_tagihan_8',
											'nama_tagihan_9',
											'nama_tagihan_10',
											'total_biaya',
											'jumlah_dibayar',
											'sisa_tagihan',
											'status_tagihan',
											'pembayaran_1',
											'pembayaran_2',
											'pembayaran_3',
											'pembayaran_4',
											'pembayaran_5',
											'pembayaran_6'
										);

										$getBill = $this->M_Main->_specific('tbl_data_tagihan', $fields, array('id_tagihan' => $billID, 'id_siswa' => $studentID), 1);

										if ($getBill->num_rows() == 1) {

											foreach ($getBill->result() as $value) {

												$billStatus = $value->status_tagihan;
											}
										}

										$data['Maintenance']   = $Maintenance;
										$data['userFullName']  = $userFullName;
										$data['userPicture']   = $userPicture;
										$data['userRole']      = $userRole;
										$data['Status']		   = $Var;
										$data['PageTitle'] 	   = $this->_getTitle() . ' | Detail Pembayaran Online';
										$data['appData']       = $this->M_Main->_getApps();
										$data['countData'] 	   = $this->M_Main->_countPayments();
										$data['StudentID']	   = $studentID;
										$data['PaymentStatus'] = $paymentStatus;
										$data['BillStatus']    = $billStatus;
										$data['studentData']   = $getStudent;
										$data['paymentData']   = $getPayment;
										$data['billData']      = $getBill;

										$this->load->view('Admin/page_pembayaran_online_2', $data);
									} else {

										$getBill = $this->M_Main->_specificIn('tbl_data_tagihan', 'id_tagihan', $billID, array('id_tagihan', 'bulan', 'tahun', 'periode', 'jatuh_tempo', 'total_biaya', 'jumlah_dibayar', 'sisa_tagihan', 'status_tagihan'), NULL, FALSE);

										if ($getBill->num_rows() >= 1) {

											foreach ($getBill->result() as $value) {

												$billStatus[] = $value->status_tagihan;
											}
										}

										$data['Maintenance']   = $Maintenance;
										$data['userFullName']  = $userFullName;
										$data['userPicture']   = $userPicture;
										$data['userRole']      = $userRole;
										$data['Status']		   = $Var;
										$data['PageTitle'] 	   = $this->_getTitle() . ' | Detail Pembayaran Online';
										$data['appData']       = $this->M_Main->_getApps();
										$data['countData'] 	   = $this->M_Main->_countPayments();
										$data['StudentID']	   = $studentID;
										$data['PaymentStatus'] = $paymentStatus;
										$data['BillTotal']	   = $getBill->num_rows();
										$data['BillStatus']	   = $billStatus;
										$data['studentData']   = $getStudent;
										$data['paymentData']   = $getPayment;
										$data['billData'] 	   = $getBill;

										$this->load->view('Admin/page_pembayaran_online_3', $data);
									}
								} else {

									redirect('admin_panel/pembayaran/online/unpaid');
								}
							} else {

								redirect('admin_panel/pembayaran/online/unpaid');
							}
						} else {

							redirect('admin_panel/pembayaran/online/unpaid');
						}
					} else {

						redirect('admin_panel/pembayaran/online/unpaid');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doOnlinePayment_PC($Var, $Var_2)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userRole 	  = $this->session->userdata('userRole');
			$userFullName = $this->session->userdata('userFullName');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($Var == 'unpaid') {
					$URL = 'unpaid';
				} elseif ($Var == 'pending') {
					$URL = 'pending';
				} elseif ($Var == 'cancel') {
					$URL = 'cancel';
				} else {
					$URL = 'pending';
				}

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('form_0', '', 'trim|required|min_length[5]|max_length[5]');
					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('form_2', '', 'trim|required|min_length[6]|max_length[32]');

					if ($this->form_validation->run() == TRUE) {

						$dateTime 		= date('Y-m-d H:i:s');
						$paymentSystem	= $this->security->xss_clean($this->input->post('form_0', TRUE));
						$dataID 		= $this->security->xss_clean($this->input->post('form_1', TRUE));
						$paymentCode    = $this->security->xss_clean($this->input->post('form_2', TRUE));
						$newDataID 	    = encryptor('decrypt', $dataID);

						$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', '*', array('id_data' => $newDataID, 'kode_pembayaran' => $paymentCode), 1);

						if ($getPayment->num_rows() >= 1) {

							if ($paymentSystem == 's_pay') {

								foreach ($getPayment->result() as $value) {

									$studentID       = $value->id_siswa;
									$paymentID       = $value->id_pembayaran;
									$billID          = $value->id_tagihan;
									$studentNIS		 = $value->nis;
									$studentName     = $value->nama_siswa;
									$classCode       = $value->kode_kelas;
									$billCode     	 = $value->kode_tagihan;
									$paymentBill     = $value->pembayaran_tagihan;
									$paymentTotal    = $value->total_pembayaran;
									$paymentType     = $value->tipe_pembayaran;
									$paymentMethod   = $value->metode_pembayaran;
									$paymentTime     = $value->waktu_pembayaran;
									$paymentDateTime = $value->tanggal_pembayaran;
									$invoiceNumber   = $value->nomor_invoice;
									$paymentStatus   = $value->status;
								}

								$billPaymentTotal = $paymentTotal;

								if ($paymentStatus == 'Menunggu Konfirmasi' or $paymentStatus == 'Menunggu Pembayaran') {

									$getBill = $this->M_Main->_specific('tbl_data_tagihan', '*', array('id_tagihan' => $billID, 'id_siswa' => $studentID, 'kode_pembayaran' => $paymentCode), 1);

									if ($getBill->num_rows() == 1) {

										foreach ($getBill->result() as $value) {

											$className	 = $value->nama_kelas;
											$classMajor  = $value->jurusan;
											$classYear   = $value->tahun_ajaran;
											$billStatus  = $value->status_tagihan;
											$AmmounPaid  = $value->jumlah_dibayar;
											$billRest    = $value->sisa_tagihan;
											$paymentHis1 = $value->pembayaran_1;
											$paymentHis2 = $value->pembayaran_2;
											$paymentHis3 = $value->pembayaran_3;
											$paymentHis4 = $value->pembayaran_4;
											$paymentHis5 = $value->pembayaran_5;
											$paymentHis6 = $value->pembayaran_6;
										}

										if (empty($paymentDateTime) or $paymentDateTime == NULL) {

											$newDatePayment  = date('Y-m-d');
											$newMonthPayment = date('Y-m');
											$newYearPayment  = date('Y');
										} else {

											$newDatePayment  = $paymentDateTime;
											$newMonthPayment = date('Y-m', strtotime($paymentDateTime));
											$newYearPayment  = date('Y', strtotime($paymentDateTime));
										}

										$newPaymentTime = (empty($paymentTime) or $paymentTime != NULL) ? $dateTime : $paymentTime;

										if ($billStatus == 'Belum Lunas') {

											$arrPayments = array(
												'status'			 => 'Lunas',
												'waktu_pembayaran'   => $newPaymentTime,
												'tanggal_pembayaran' => $newDatePayment,
												'bulan_pembayaran'   => $newMonthPayment,
												'tahun_pembayaran'   => $newYearPayment,
												'waktu_konfirmasi'	 => $dateTime,
												'akun_staff'		 => $userName,
												'nama_staff'		 => $userFullName,
												'updated_at'		 => $dateTime
											);

											$arrTrans = array(
												'id_siswa'           => $studentID,
												'id_pembayaran' 	 => $paymentID,
												'id_tagihan'	     => $billID,
												'nis'				 => $studentNIS,
												'nama_siswa' 		 => $studentName,
												'nama_kelas'		 => $className,
												'jurusan'			 => $classMajor,
												'tahun_ajaran'	  	 => $classYear,
												'kode_kelas' 		 => $classCode,
												'kode_tagihan' 		 => $billCode,
												'kode_pembayaran' 	 => $paymentCode,
												'kode_transaksi'	 => $billCode . $paymentCode,
												'nomor_invoice'		 => $invoiceNumber,
												'pembayaran_tagihan' => $paymentBill,
												'total_pembayaran' 	 => $paymentTotal,
												'metode_pembayaran'  => $paymentMethod,
												'tanggal_transaksi'  => date('Y-m-d'),
												'waktu_transaksi' 	 => $dateTime,
												'status' 			 => 'Berhasil',
												'akun_staff'		 => $userName,
												'nama_staff' 		 => $userFullName,
												'created_at' 		 => $dateTime
											);

											$newAmmounPaid = $billPaymentTotal + $AmmounPaid;
											$newBillRest   = $billRest - $billPaymentTotal;
											$newBillStatus = $billPaymentTotal == $billRest ? 'Lunas' : 'Belum Lunas';

											if ($paymentHis1 == 0 or $paymentHis1 == NULL) {

												$arrBills = array(
													'jumlah_dibayar'    => $newAmmounPaid,
													'sisa_tagihan'	    => $newBillRest,
													'status_tagihan'    => $newBillStatus,
													'tipe_pembayaran'   => $paymentType,
													'pembayaran_1'	    => $billPaymentTotal,
													'kode_pembayaran_1' => $paymentCode,
													'updated_at'	    => $dateTime
												);
											} elseif ($paymentHis2 == 0 or $paymentHis2 == NULL) {

												$arrBills = array(
													'jumlah_dibayar'    => $newAmmounPaid,
													'sisa_tagihan'	    => $newBillRest,
													'status_tagihan'    => $newBillStatus,
													'tipe_pembayaran'   => $paymentType,
													'pembayaran_2'	    => $billPaymentTotal,
													'kode_pembayaran_2' => $paymentCode,
													'updated_at'	    => $dateTime
												);
											} elseif ($paymentHis3 == 0 or $paymentHis3 == NULL) {

												$arrBills = array(
													'jumlah_dibayar'    => $newAmmounPaid,
													'sisa_tagihan'	    => $newBillRest,
													'status_tagihan'    => $newBillStatus,
													'tipe_pembayaran'   => $paymentType,
													'pembayaran_3'	    => $billPaymentTotal,
													'kode_pembayaran_3' => $paymentCode,
													'updated_at'	    => $dateTime
												);
											} elseif ($paymentHis4 == 0 or $paymentHis4 == NULL) {

												$arrBills = array(
													'jumlah_dibayar'    => $newAmmounPaid,
													'sisa_tagihan'	    => $newBillRest,
													'status_tagihan'    => $newBillStatus,
													'tipe_pembayaran'   => $paymentType,
													'pembayaran_4'	    => $billPaymentTotal,
													'kode_pembayaran_4' => $paymentCode,
													'updated_at'	    => $dateTime
												);
											} elseif ($paymentHis5 == 0 or $paymentHis5 == NULL) {

												$arrBills = array(
													'jumlah_dibayar'    => $newAmmounPaid,
													'sisa_tagihan'	    => $newBillRest,
													'status_tagihan'    => $newBillStatus,
													'tipe_pembayaran'   => $paymentType,
													'pembayaran_5'	    => $billPaymentTotal,
													'kode_pembayaran_5' => $paymentCode,
													'updated_at'	    => $dateTime
												);
											} elseif ($paymentHis6 == 0 or $paymentHis6 == NULL) {

												$arrBills = array(
													'jumlah_dibayar'    => $newAmmounPaid,
													'sisa_tagihan'	    => $newBillRest,
													'status_tagihan'    => $newBillStatus,
													'tipe_pembayaran'   => $paymentType,
													'pembayaran_6'	    => $billPaymentTotal,
													'kode_pembayaran_6' => $paymentCode,
													'updated_at'	    => $dateTime
												);
											} else {

												$arrBills = array(
													'jumlah_dibayar'	=> $newAmmounPaid,
													'sisa_tagihan'		=> $newBillRest,
													'status_tagihan'	=> $newBillStatus,
													'tipe_pembayaran'	=> $paymentType,
													'updated_at'		=> $dateTime
												);
											}

											$updateBills = $this->M_Main->_update('tbl_data_tagihan', $arrBills, array('id_tagihan' => $billID, 'id_siswa' => $studentID, 'kode_pembayaran' => $paymentCode));

											if ($updateBills == TRUE) {

												$updatePaymens = $this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('id_data' => $newDataID, 'kode_pembayaran' => $paymentCode));

												if ($updatePaymens == TRUE) {

													$inputTrans = $this->M_Main->_add('tbl_data_transaksi', $arrTrans);

													if ($inputTrans == TRUE) {

														$this->_createNotifApp('payment_confirmation', $studentID, $paymentID, $invoiceNumber, $paymentTotal);

														$this->_createNotifEmail('payment_confirmation', $paymentID, $invoiceNumber, $paymentTotal);

														$Logs = array(
															'id' => "Kode [$invoiceNumber]",
															'nama_akun' => $userName,
															'nama_lengkap' => $userFullName,
															'keterangan' => 'Berhasil melakukan konfirmasi pembayaran online',
															'waktu' => $dateTime,
															'ip_address' => $this->input->ip_address(),
															'status' => 'Berhasil'
														);

														$this->M_Main->_add('tbl_data_log', $Logs);

														$this->cache->delete('_countPayments');
														$this->session->set_flashdata('msgSuccess', 'Proses konfirmasi pembayaran berhasil');
														redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
													} else {

														$this->session->set_flashdata('msgSuccess', 'Proses konfirmasi pembayaran berhasil');
														$this->session->set_flashdata('msgSuccess_c', 'Terjadi kesalahan pada saat menambah data transaksi');
														redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
													}
												} else {

													$this->session->set_flashdata('msgError', 'Proses konfirmasi pembayaran gagal');
													$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan pada saat memperbarui data pembayaran');
													redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
												}
											} else {

												$this->session->set_flashdata('msgError', 'Proses konfirmasi pembayaran gagal');
												$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan pada saat memperbarui data tagihan');
												redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
											}
										} else {

											$this->session->set_flashdata('msgError', 'Proses konfirmasi pembayaran gagal');
											$this->session->set_flashdata('msgError_c', 'Pembayaran tidak valid, status tagihan sudah lunas');
											redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
										}
									} else {

										$this->session->set_flashdata('msgError', 'Proses konfirmasi pembayaran gagal');
										$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan silahkan dicoba kembali');
										redirect('admin_panel/pembayaran/online/cancel/' . $Var_2 . '/detail');
									}
								} elseif ($paymentStatus == 'Lunas') {

									$this->session->set_flashdata('msgError', 'Proses konfirmasi pembayaran gagal');
									$this->session->set_flashdata('msgError_c', 'Pembayaran tidak valid, status pembayaran sudah lunas');
									redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
								} elseif ($paymentStatus == 'Dibatalkan') {

									$this->session->set_flashdata('msgError', 'Proses konfirmasi pembayaran gagal');
									$this->session->set_flashdata('msgError_c', 'Pembayaran tidak valid, status pembayaran telah dibatalkan');
									redirect('admin_panel/pembayaran/online/cancel/' . $Var_2 . '/detail');
								} else {

									$this->session->set_flashdata('msgError', 'Proses konfirmasi pembayaran gagal');
									$this->session->set_flashdata('msgError_c', 'Pembayaran tidak valid, status pembayaran telah dibatalkan');
									redirect('admin_panel/pembayaran/online/cancel/' . $Var_2 . '/detail');
								}
							} elseif ($paymentSystem == 'm_pay') {

								foreach ($getPayment->result() as $value) {

									$billID 	     = $value->id_tagihan;
									$studentID 	     = $value->id_siswa;
									$paymentID       = $value->id_pembayaran;
									$studentNIS		 = $value->nis;
									$studentName     = $value->nama_siswa;
									$className	     = $value->nama_kelas;
									$classMajor      = $value->jurusan;
									$classYear       = $value->tahun_ajaran;
									$classCode       = $value->kode_kelas;
									$invoiceNumber   = $value->nomor_invoice;
									$paymentBill     = $value->pembayaran_tagihan;
									$paymentTotal  	 = $value->total_pembayaran;
									$paymentType   	 = $value->tipe_pembayaran;
									$paymentMethod 	 = $value->metode_pembayaran;
									$paymentTime   	 = $value->waktu_pembayaran;
									$paymentDateTime = $value->tanggal_pembayaran;
									$invoiceNumber   = $value->nomor_invoice;
									$paymentStatus   = $value->status;
								}

								$billPaymentTotal = $paymentTotal;

								if ($paymentStatus == 'Menunggu Konfirmasi' or $paymentStatus == 'Menunggu Pembayaran') {

									$getBill = $this->M_Main->_specificIn('tbl_data_tagihan', 'id_tagihan', $billID, array('id_tagihan', 'jumlah_dibayar', 'sisa_tagihan', 'status_tagihan', 'pembayaran_1', 'pembayaran_2', 'pembayaran_3', 'pembayaran_4', 'pembayaran_5', 'pembayaran_6'), NULL, FALSE);

									if ($getBill->num_rows() >= 1) {

										if (empty($paymentDateTime) or $paymentDateTime == NULL) {

											$newDatePayment  = date('Y-m-d');
											$newMonthPayment = date('Y-m');
											$newYearPayment  = date('Y');
										} else {

											$newDatePayment  = $paymentDateTime;
											$newMonthPayment = date('Y-m', strtotime($paymentDateTime));
											$newYearPayment  = date('Y', strtotime($paymentDateTime));
										}

										if (empty($paymentTime)) {

											$newPaymentTime = $dateTime;
										} else {
											$newPaymentTime = $paymentTime;
										}

										foreach ($getBill->result() as $value) {

											$AmountPaid   = $value->jumlah_dibayar;
											$RestBill     = $value->sisa_tagihan;
											$paymentHis1  = $value->pembayaran_1;
											$paymentHis2  = $value->pembayaran_2;
											$paymentHis3  = $value->pembayaran_3;
											$paymentHis4  = $value->pembayaran_4;
											$paymentHis5  = $value->pembayaran_5;
											$paymentHis6  = $value->pembayaran_6;
											$arrBillID[]  = $value->id_tagihan;
											$billStatus[] = $value->status_tagihan;

											if (in_array('Lunas', $billStatus)) {

												$this->session->set_flashdata('msgError', 'Proses konfirmasi pembayaran gagal');
												$this->session->set_flashdata('msgError_c', 'Pembayaran tidak valid, terdapat tagihan yang berstatus lunas');
												redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
											} else {

												$newRestBill   = $RestBill == NULL ? 0 : $RestBill;
												$newAmountPaid = $newRestBill + $AmountPaid;

												if ($paymentHis1 == 0 or $paymentHis1 == NULL) {

													$arrBills = array(
														'status_tagihan'	=> 'Lunas',
														'jumlah_dibayar'	=> $newAmountPaid,
														'sisa_tagihan'		=> 0,
														'tipe_pembayaran'	=> $paymentType,
														'pembayaran_1'		=> $newAmountPaid,
														'kode_pembayaran_1' => $paymentCode,
														'updated_at'		=> $dateTime
													);
												} elseif ($paymentHis2 == 0 or $paymentHis2 == NULL) {

													$arrBills = array(
														'status_tagihan'	=> 'Lunas',
														'jumlah_dibayar'	=> $newAmountPaid,
														'sisa_tagihan'		=> 0,
														'tipe_pembayaran'	=> $paymentType,
														'pembayaran_2'		=> $RestBill,
														'kode_pembayaran_2' => $paymentCode,
														'updated_at'		=> $dateTime
													);
												} elseif ($paymentHis3 == 0 or $paymentHis3 == NULL) {

													$arrBills = array(
														'status_tagihan'	=> 'Lunas',
														'jumlah_dibayar'	=> $newAmountPaid,
														'sisa_tagihan'		=> 0,
														'tipe_pembayaran'	=> $paymentType,
														'pembayaran_3'		=> $RestBill,
														'kode_pembayaran_3' => $paymentCode,
														'updated_at'		=> $dateTime
													);
												} elseif ($paymentHis4 == 0 or $paymentHis4 == NULL) {

													$arrBills = array(
														'status_tagihan'	=> 'Lunas',
														'jumlah_dibayar'	=> $newAmountPaid,
														'sisa_tagihan'		=> 0,
														'tipe_pembayaran'	=> $paymentType,
														'pembayaran_4'		=> $RestBill,
														'kode_pembayaran_4' => $paymentCode,
														'updated_at'		=> $dateTime
													);
												} elseif ($paymentHis5 == 0 or $paymentHis5 == NULL) {

													$arrBills = array(
														'status_tagihan'	=> 'Lunas',
														'jumlah_dibayar'	=> $newAmountPaid,
														'sisa_tagihan'		=> 0,
														'tipe_pembayaran'	=> $paymentType,
														'pembayaran_5'		=> $RestBill,
														'kode_pembayaran_5' => $paymentCode,
														'updated_at'		=> $dateTime
													);
												} elseif ($paymentHis6 == 0 or $paymentHis6 == NULL) {

													$arrBills = array(
														'status_tagihan'	=> 'Lunas',
														'jumlah_dibayar'	=> $newAmountPaid,
														'sisa_tagihan'		=> 0,
														'tipe_pembayaran'	=> $paymentType,
														'pembayaran_6'		=> $RestBill,
														'kode_pembayaran_6' => $paymentCode,
														'updated_at'		=> $dateTime
													);
												} else {

													$arrBills = array(
														'status_tagihan'	=> 'Lunas',
														'jumlah_dibayar'	=> $newAmountPaid,
														'sisa_tagihan'		=> 0,
														'tipe_pembayaran'	=> $paymentType,
														'updated_at'		=> $dateTime
													);
												}

												$updateBills = $this->M_Main->_update('tbl_data_tagihan', $arrBills, array('id_tagihan' => $value->id_tagihan));
											}
										}

										$arrPayments = array(
											'status'			 => 'Lunas',
											'waktu_pembayaran'	 => $newPaymentTime,
											'tanggal_pembayaran' => $newDatePayment,
											'bulan_pembayaran'   => $newMonthPayment,
											'tahun_pembayaran'   => $newYearPayment,
											'waktu_konfirmasi'	 => $dateTime,
											'akun_staff'		 => $userName,
											'nama_staff'		 => $userFullName,
											'updated_at'		 => $dateTime
										);

										$arrTrans = array(
											'id_tagihan'	     => implode(", ", $arrBillID),
											'id_siswa'			 => $studentID,
											'id_pembayaran' 	 => $paymentID,
											'nis'				 => $studentNIS,
											'nama_siswa' 		 => $studentName,
											'nama_kelas'		 => $className,
											'jurusan'			 => $classMajor,
											'tahun_ajaran'	     => $classYear,
											'kode_kelas' 		 => $classCode,
											'kode_pembayaran' 	 => $paymentCode,
											'kode_transaksi'	 => $paymentCode,
											'nomor_invoice'		 => $invoiceNumber,
											'pembayaran_tagihan' => $paymentBill,
											'total_pembayaran' 	 => $paymentTotal,
											'metode_pembayaran'  => $paymentMethod,
											'tanggal_transaksi'  => date('Y-m-d'),
											'waktu_transaksi' 	 => $dateTime,
											'status' 			 => 'Berhasil',
											'akun_staff'		 => $userName,
											'nama_staff' 		 => $userFullName,
											'created_at' 		 => $dateTime
										);

										if ($updateBills == TRUE) {

											$updatePaymens = $this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('id_data' => $newDataID, 'kode_pembayaran' => $paymentCode));

											if ($updatePaymens == TRUE) {

												$inputTrans = $this->M_Main->_add('tbl_data_transaksi', $arrTrans);

												if ($inputTrans == TRUE) {

													$this->_createNotifApp('payment_confirmation', $studentID, $paymentID, $invoiceNumber, $paymentTotal);

													$this->_createNotifEmail('payment_confirmation', $paymentID, $invoiceNumber, $paymentTotal);

													$Logs = array(
														'id' => "Kode [$invoiceNumber]",
														'nama_akun' => $userName,
														'nama_lengkap' => $userFullName,
														'keterangan' => 'Berhasil melakukan konfirmasi pembayaran online',
														'waktu' => $dateTime,
														'ip_address' => $this->input->ip_address(),
														'status' => 'Berhasil'
													);

													$this->M_Main->_add('tbl_data_log', $Logs);

													$this->cache->delete('_countPayments');
													$this->session->set_flashdata('msgSuccess', 'Proses konfirmasi pembayaran berhasil');
													redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
												} else {

													$this->session->set_flashdata('msgSuccess', 'Proses konfirmasi pembayaran berhasil');
													$this->session->set_flashdata('msgSuccess_c', 'Terjadi kesalahan pada saat menambah data transaksi');
													redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
												}
											} else {

												$this->session->set_flashdata('msgError', 'Proses konfirmasi pembayaran gagal');
												$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan pada saat memperbarui data pembayaran');
												redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
											}
										} else {

											$this->session->set_flashdata('msgError', 'Proses konfirmasi pembayaran gagal');
											$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan pada saat memperbarui data tagihan');
											redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
										}
									} else {

										$this->session->set_flashdata('msgError', 'Proses konfirmasi pembayaran gagal');
										$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan silahkan dicoba kembali');
										redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
									}
								} elseif ($paymentStatus == 'Lunas') {

									$this->session->set_flashdata('msgError', 'Proses konfirmasi pembayaran gagal');
									$this->session->set_flashdata('msgError_c', 'Pembayaran tidak valid, status pembayaran sudah lunas');
									redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
								} elseif ($paymentStatus == 'Dibatalkan') {

									$this->session->set_flashdata('msgError', 'Proses konfirmasi pembayaran gagal');
									$this->session->set_flashdata('msgError_c', 'Pembayaran tidak valid, status pembayaran telah dibatalkan');
									redirect('admin_panel/pembayaran/online/cancel/' . $Var_2 . '/detail');
								} else {

									$this->session->set_flashdata('msgError', 'Proses konfirmasi pembayaran gagal');
									$this->session->set_flashdata('msgError_c', 'Pembayaran tidak valid, status pembayaran telah dibatalkan');
									redirect('admin_panel/pembayaran/online/cancel/' . $Var_2 . '/detail');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses konfirmasi pembayaran gagal');
								$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan silahkan dicoba kembali');
								redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses konfirmasi pembayaran gagal');
							$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan saat mendapatkan data pembayaran');
							redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
						}
					} else {

						redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doOnlinePayment_PA($Var, $Var_2)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($Var == 'unpaid') {
					$URL = 'unpaid';
				} elseif ($Var == 'pending') {
					$URL = 'pending';
				} elseif ($Var == 'cancel') {
					$URL = 'cancel';
				} else {
					$URL = 'pending';
				}

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('form_0', '', 'trim|required|min_length[5]|max_length[5]');
					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('form_2', '', 'trim|required|max_length[32]');
					$this->form_validation->set_rules('alasan_pembatalan', 'Alasan Pembatalan', 'max_length[128]');

					if ($this->form_validation->run() == TRUE) {

						$dateTime 	   = date('Y-m-d H:i:s');
						$paymentSystem = $this->security->xss_clean($this->input->post('form_0', TRUE));
						$dataID 	   = $this->security->xss_clean($this->input->post('form_1', TRUE));
						$paymentCode   = $this->security->xss_clean($this->input->post('form_2', TRUE));
						$Reason  	   = $this->security->xss_clean($this->input->post('alasan_pembatalan', TRUE));
						$newDataID 	   = encryptor('decrypt', $dataID);

						$fields = array(
							'id_tagihan',
							'id_siswa',
							'id_pembayaran',
							'kode_tagihan',
							'kode_pembayaran',
							'kode_kelas',
							'nis',
							'nama_siswa',
							'nama_kelas',
							'jurusan',
							'tahun_ajaran',
							'nomor_invoice',
							'pembayaran_tagihan',
							'total_pembayaran',
							'metode_pembayaran'
						);

						$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', $fields, array('id_data' => $newDataID, 'kode_pembayaran' => $paymentCode), 1);

						if ($getPayment->num_rows() == 1) {

							if ($paymentSystem == 's_pay') {

								foreach ($getPayment->result() as $value) {

									$billID         = $value->id_tagihan;
									$studentID      = $value->id_siswa;
									$paymentID 	    = $value->id_pembayaran;
									$billCode       = $value->kode_tagihan;
									$classCode      = $value->kode_kelas;
									$studentNIS		= $value->nis;
									$studentName    = $value->nama_siswa;
									$className	 	= $value->nama_kelas;
									$classMajor  	= $value->jurusan;
									$classYear   	= $value->tahun_ajaran;
									$invoiceNumber  = $value->nomor_invoice;
									$paymentBill    = $value->pembayaran_tagihan;
									$paymentTotal   = $value->total_pembayaran;
									$paymentMethod  = $value->metode_pembayaran;
								}

								$arrPayments = array(
									'status'			=> 'Dibatalkan',
									'alasan_pembatalan'	=> $Reason,
									'waktu_pembatalan'	=> $dateTime,
									'akun_staff'		=> $userName,
									'nama_staff'		=> $userFullName,
									'updated_at'		=> $dateTime
								);

								$arrTrans = array(
									'id_siswa'			 => $studentID,
									'id_pembayaran' 	 => $paymentID,
									'id_tagihan'		 => $billID,
									'nis'				 => $studentNIS,
									'nama_siswa' 		 => $studentName,
									'nama_kelas'		 => $className,
									'jurusan'			 => $classMajor,
									'tahun_ajaran'	  	 => $classYear,
									'kode_kelas' 		 => $classCode,
									'kode_tagihan' 		 => $billCode,
									'kode_pembayaran' 	 => $paymentCode,
									'kode_transaksi'	 => $billCode . $paymentCode,
									'nomor_invoice'		 => $invoiceNumber,
									'pembayaran_tagihan' => $paymentBill,
									'total_pembayaran' 	 => $paymentTotal,
									'metode_pembayaran'  => $paymentMethod,
									'tanggal_transaksi'  => date('Y-m-d'),
									'waktu_transaksi' 	 => $dateTime,
									'status' 			 => 'Dibatalkan',
									'akun_staff'	   	 => $userName,
									'nama_staff' 		 => $userFullName,
									'created_at' 		 => $dateTime
								);

								$updatePaymens = $this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('id_data' => $newDataID, 'kode_pembayaran' => $paymentCode));

								if ($updatePaymens == TRUE) {

									$inputTrans = $this->M_Main->_add('tbl_data_transaksi', $arrTrans);

									if ($inputTrans == TRUE) {

										$this->_createNotifApp('payment_cancellation', $studentID, $paymentID, $invoiceNumber, $paymentTotal);

										$this->_createNotifEmail('payment_cancellation', $paymentID, $invoiceNumber, $paymentTotal);

										$Logs = array(
											'id' => "Kode [$invoiceNumber]",
											'nama_akun' => $userName,
											'nama_lengkap' => $userFullName,
											'keterangan' => 'Berhasil melakukan pembatalan status pembayaran online',
											'waktu' => $dateTime,
											'ip_address' => $this->input->ip_address(),
											'status' => 'Berhasil'
										);

										$this->M_Main->_add('tbl_data_log', $Logs);

										$this->cache->delete('_countPayments');
										$this->session->set_flashdata('msgSuccess', 'Proses pembatalan status pembayaran berhasil');
										redirect('admin_panel/pembayaran/online/cancel/' . $Var_2 . '/detail');
									} else {

										$this->session->set_flashdata('msgSuccess', 'Proses pembatalan status pembayaran berhasil');
										$this->session->set_flashdata('msgSuccess_c', 'Gagal menambahkan data transaksi ke database');
										redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
									}
								} else {

									$this->session->set_flashdata('msgError', 'Proses pembatalan status pembayaran gagal');
									$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data pembayaran dari database');
									redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
								}
							} elseif ($paymentSystem == 'm_pay') {

								foreach ($getPayment->result() as $value) {

									$studentID      = $value->id_siswa;
									$billID 	    = $value->id_tagihan;
									$arrBillID[] 	= $value->id_tagihan;
									$paymentID      = $value->id_pembayaran;
									$invoiceNumber  = $value->nomor_invoice;
									$paymentTotal   = $value->total_pembayaran;

									$arrPayments = array(
										'status'			=> 'Dibatalkan',
										'alasan_pembatalan'	=> $Reason,
										'waktu_pembatalan'	=> $dateTime,
										'nama_staff'		=> $userFullName,
										'updated_at'		=> $dateTime
									);

									$arrTrans = array(
										'id_tagihan'	     => implode(", ", $arrBillID),
										'id_siswa'			 => $studentID,
										'id_pembayaran' 	 => $value->id_pembayaran,
										'nis'				 => $value->nis,
										'nama_siswa' 		 => $value->nama_siswa,
										'nama_kelas'		 => $value->nama_kelas,
										'jurusan'			 => $value->jurusan,
										'tahun_ajaran'	  	 => $value->tahun_ajaran,
										'kode_kelas' 		 => $value->kode_kelas,
										'kode_pembayaran' 	 => $value->kode_pembayaran,
										'kode_transaksi'	 => $value->kode_pembayaran,
										'nomor_invoice'		 => $value->nomor_invoice,
										'pembayaran_tagihan' => $value->pembayaran_tagihan,
										'total_pembayaran' 	 => $paymentTotal,
										'metode_pembayaran'  => $value->metode_pembayaran,
										'tanggal_transaksi'  => date('Y-m-d'),
										'waktu_transaksi' 	 => $dateTime,
										'status' 			 => 'Dibatalkan',
										'akun_staff'		 => $userName,
										'nama_staff' 		 => $userFullName,
										'created_at' 		 => $dateTime
									);
								}

								$updatePaymens = $this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('id_data' => $newDataID, 'kode_pembayaran' => $paymentCode));

								if ($updatePaymens == TRUE) {

									$inputTrans = $this->M_Main->_add('tbl_data_transaksi', $arrTrans);

									if ($inputTrans == TRUE) {

										$this->_createNotifApp('payment_cancellation', $studentID, $paymentID, $invoiceNumber, $paymentTotal);

										$this->_createNotifEmail('payment_cancellation', $paymentID, $invoiceNumber, $paymentTotal);

										$Logs = array(
											'id' => "Kode [$invoiceNumber]",
											'nama_akun' => $userName,
											'nama_lengkap' => $userFullName,
											'keterangan' => 'Berhasil melakukan pembatalan status pembayaran online',
											'waktu' => $dateTime,
											'ip_address' => $this->input->ip_address(),
											'status' => 'Berhasil'
										);

										$this->M_Main->_add('tbl_data_log', $Logs);

										$this->cache->delete('_countPayments');
										$this->session->set_flashdata('msgSuccess', 'Proses pembatalan status pembayaran berhasil');
										redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
									} else {

										$this->session->set_flashdata('msgSuccess', 'Proses pembatalan status pembayaran berhasil');
										$this->session->set_flashdata('msgSuccess_c', 'Gagal menambahkan data transaksi ke database');
										redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
									}
								} else {

									$this->session->set_flashdata('msgError', 'Proses pembatalan status pembayaran gagal');
									$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data pembayaran dari database');
									redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses pembatalan status pembayaran gagal');
								$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan silahkan dicoba kembali');
								redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses pembatalan status pembayaran gagal');
							$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan saat mendapatkan data pembayaran');
							redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
						}
					} else {

						redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doOnlinePayment_DMP($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($Var == 'unpaid') {
					$URL = 'unpaid';
				} elseif ($Var == 'pending') {
					$URL = 'pending';
				} elseif ($Var == 'cancel') {
					$URL = 'cancel';
				} else {
					$URL = 'pending';
				}

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$dateTime = date('Y-m-d H:i:s');
					$dataID   = $_POST['DataID'];

					if (empty($dataID)) {

						$this->session->set_flashdata('msgError', 'Proses hapus data pembayaran gagal');
						$this->session->set_flashdata('msgError_c', 'Tidak ada data pembayaran yang dipilih');
						redirect('admin_panel/pembayaran/online/' . $URL);
					} else {

						$deletePayments = $this->M_Main->_deletes('tbl_data_pembayaran', 'id_data', $dataID);

						if ($deletePayments > 0) {

							$Logs = array(
								'id' => "Total [$deletePayments]",
								'nama_akun' => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil melakukan penghapusan masal data pembayaran online',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->cache->delete('_countPayments');
							$this->session->set_flashdata('msgSuccess', 'Proses hapus data pembayaran berhasil');
							$this->session->set_flashdata('msgSuccess_c', $deletePayments . ' data pembayaran berhasil dihapus');
							redirect('admin_panel/pembayaran/online/' . $URL);
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus data pembayaran gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus data pembayaran dari database');
							redirect('admin_panel/pembayaran/online/' . $URL);
						}
					}
				} else {

					redirect('admin_panel/pembayaran/online/' . $Var);
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doOnlinePayment_DSP($Var, $Var_2)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$dateTime  = date('Y-m-d H:i:s');
					$PayDataID = encryptor('decrypt', $this->security->xss_clean($Var_2));

					$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', 'nomor_invoice', array('id_data' => $PayDataID), 1);

					if ($getPayment->num_rows() == 1) {

						foreach ($getPayment->result() as $value) {

							$invoiceNumber = $value->nomor_invoice;
						}
					} else {

						$invoiceNumber = NULL;
					}

					$deletePayments = $this->M_Main->_delete('tbl_data_pembayaran', array('id_data' => $PayDataID));

					if ($deletePayments == TRUE) {

						$Logs = array(
							'id' => "ID [$invoiceNumber]",
							'nama_akun'   => $userName,
							'nama_lengkap' => $userFullName,
							'keterangan' => 'Berhasil melakukan penghapusan data pembayaran online',
							'waktu' => $dateTime,
							'ip_address' => $this->input->ip_address(),
							'status' => 'Berhasil'
						);

						$this->M_Main->_add('tbl_data_log', $Logs);

						$this->cache->delete('_countPayments');
						$this->session->set_flashdata('msgSuccess', 'Proses hapus data pembayaran berhasil');
						$this->session->set_flashdata('msgSuccess_c', '1 data pembayaran berhasil dihapus');
						redirect('admin_panel/pembayaran/online/' . $Var);
					} else {

						$this->session->set_flashdata('msgError', 'Proses hapus data pembayaran gagal');
						$this->session->set_flashdata('msgError_c', 'Gagal menghapus data pembayaran dari database');
						redirect('admin_panel/pembayaran/online/' . $Var);
					}
				} else {

					redirect('admin_panel/pembayaran/online/' . $Var);
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doOnlinePayment_DP($Var, $Var_2)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole     = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($Var == 'unpaid') {
					$URL = 'unpaid';
				} elseif ($Var == 'pending') {
					$URL = 'pending';
				} elseif ($Var == 'cancel') {
					$URL = 'cancel';
				} else {
					$URL = 'pending';
				}

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('form_1', 'ID Data', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('form_2', 'Kode Tagihan', 'trim|required|min_length[6]|max_length[32]');

					$dataID 	 = $this->security->xss_clean($this->input->post('form_1'));
					$paymentCode = $this->security->xss_clean($this->input->post('form_2'));

					if ($this->form_validation->run() == TRUE) {

						$dateTime = date('Y-m-d H:i:s');
						$newDataID = encryptor('decrypt', $dataID);

						$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', 'nomor_invoice', array('id_data' => $newDataID, 'kode_pembayaran' => $paymentCode), 1);

						if ($getPayment->num_rows() >= 1) {

							foreach ($getPayment->result() as $value) {

								$invoiceNumber = $value->nomor_invoice;
							}
						} else {

							$invoiceNumber = NULL;
						}

						$deletePayments = $this->M_Main->_delete('tbl_data_pembayaran', array('id_data' => $newDataID, 'kode_pembayaran' => $paymentCode));

						if ($deletePayments == TRUE) {

							$Logs = array(
								'id' => "Kode [$invoiceNumber]",
								'nama_akun'   => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil melakukan penghapusan data pembayaran online',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->cache->delete('_countPayments');
							$this->session->set_flashdata('msgSuccess', 'Proses hapus data pembayaran berhasil');
							$this->session->set_flashdata('msgSuccess_c', '1 data pembayaran berhasil dihapus');
							redirect('admin_panel/pembayaran/online/' . $URL);
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus data pembayaran gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus data pembayaran dari database');
							redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
						}
					} else {

						redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
					}
				} else {

					redirect('admin_panel/pembayaran/online/' . $URL . '/' . $Var_2 . '/detail');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageTransactionData()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$transTotal1 = $this->M_Main->_getSum('tbl_data_transaksi', 'total_pembayaran', array('status' => 'Berhasil'));
					$transTotal2 = $this->M_Main->_getSum('tbl_data_transaksi', 'total_pembayaran', array('status' => 'Dibatalkan'));

					$data['Maintenance']  = $Maintenance;
					$data['userFullName'] = $userFullName;
					$data['userPicture']  = $userPicture;
					$data['userRole']     = $userRole;
					$data['PageTitle'] 	  = $this->_getTitle() . ' | Riwayat Transaksi';
					$data['appData']  	  = $this->M_Main->_getApps();
					$data['countData'] 	  = $this->M_Main->_countPayments();
					$data['classname']    = $this->M_Main->_getForm('nama_kelas');
					$data['classmajor']   = $this->M_Main->_getForm('jurusan');
					$data['classyear']    = $this->M_Main->_getForm('tahun_ajaran');
					$data['NisDisabled']  = TRUE;
					$data['TransTotal1']  = $transTotal1;
					$data['TransTotal2']  = $transTotal2;
					$data['transData']	  = $this->M_Main->_specific('tbl_data_transaksi', 'id_transaksi')->num_rows();

					$this->load->view('Admin/page_data_transaksi_1', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageTransactionData_TD($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$transID = $this->security->xss_clean($Var);

					$getTrans = $this->M_Main->_specific('tbl_data_transaksi', array('id_transaksi', 'id_siswa', 'kode_pembayaran', 'kode_transaksi', 'nomor_invoice', 'total_pembayaran', 'metode_pembayaran', 'pilihan_pembayaran', 'status', 'waktu_transaksi', 'nama_staff'), array('id_transaksi' => $transID), 1);

					if ($getTrans->num_rows() == 1) {

						foreach ($getTrans->result() as $value) {

							$studentID = $value->id_siswa;
						}

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['TransID'] 	  = $transID;
						$data['PageTitle'] 	  = $this->_getTitle() . ' | Detail Riwayat Transaksi';
						$data['appData']  	  = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();
						$data['studentData']  = $this->_getStudentDetail($studentID, 1);
						$data['transData']    = $getTrans;

						$this->load->view('Admin/page_data_transaksi_2', $data);
					} else {

						redirect('admin_panel/data_transaksi');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doTransactionData_DMT()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$dateTime = date('Y-m-d H:i:s');
					$dataID   = $_POST['DataID'];

					if (empty($dataID)) {

						$this->session->set_flashdata('msgError', 'Proses hapus data transaksi gagal');
						$this->session->set_flashdata('msgError_c', 'Tidak ada data transaksi yang dipilih');
						redirect('admin_panel/data_transaksi');
					} else {

						$deleteTrans = $this->M_Main->_deletes('tbl_data_transaksi', 'id_transaksi', $dataID);

						if ($deleteTrans > 0) {

							$Logs = array(
								'id' => "Total [$deleteTrans]",
								'nama_akun' => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus masal data riwayat transaksi',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus data transaksi berhasil');
							$this->session->set_flashdata('msgSuccess_c', $deleteTrans . ' data transaksi berhasil dihapus');
							redirect('admin_panel/data_transaksi');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus data pembayara gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus data transaksi dari database');
							redirect('admin_panel/data_transaksi');
						}
					}
				} else {

					redirect('admin_panel/data_transaksi');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doTransactionData_DST($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$dateTime = date('Y-m-d H:i:s');
					$dataID   = encryptor('decrypt', $Var);

					$getTrans = $this->M_Main->_specific('tbl_data_transaksi', 'kode_transaksi', array('id_transaksi' => $dataID));

					if ($getTrans->num_rows() == 1) {

						foreach ($getTrans->result() as $value) {

							$transCode = $value->kode_transaksi;
						}
					} else {

						$transCode = NULL;
					}

					$deleteTrans = $this->M_Main->_delete('tbl_data_transaksi', array('id_transaksi' => $dataID));

					if ($deleteTrans == TRUE) {

						$Logs = array(
							'id' => "Kode [$transCode]",
							'nama_akun'   => $userName,
							'nama_lengkap' => $userFullName,
							'keterangan' => 'Berhasil menghapus data riwayat transaksi',
							'waktu' => $dateTime,
							'ip_address' => $this->input->ip_address(),
							'status' => 'Berhasil'
						);

						$this->M_Main->_add('tbl_data_log', $Logs);

						$this->session->set_flashdata('msgSuccess', 'Proses hapus data transaksi berhasil');
						$this->session->set_flashdata('msgSuccess_c', '1 data transaksi berhasil dihapus');
						redirect('admin_panel/data_transaksi');
					} else {

						$this->session->set_flashdata('msgError', 'Proses hapus data transaksi gagal');
						$this->session->set_flashdata('msgError_c', 'Gagal menghapus data transaksi dari database');
						redirect('admin_panel/data_transaksi');
					}
				} else {

					redirect('admin_panel/data_transaksi');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doTransactionData_DT($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole     = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('form_2', '', 'trim|required|min_length[6]|max_length[32]');

					$transID   = $this->security->xss_clean($this->input->post('form_1'));
					$transCode = $this->security->xss_clean($this->input->post('form_2'));

					if ($this->form_validation->run() == TRUE) {

						$dateTime     = date('Y-m-d H:i:s');
						$newTransID   = encryptor('decrypt', $transID);
						$newTransCode = encryptor('decrypt', $transCode);

						$deleteTrans = $this->M_Main->_delete('tbl_data_transaksi', array('id_transaksi' => $newTransID, 'kode_transaksi' => $newTransCode));

						if ($deleteTrans == TRUE) {

							$Logs = array(
								'id' => "Kode [$newTransCode]",
								'nama_akun' => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus data riwayat transaksi',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus data transaksi berhasil');
							$this->session->set_flashdata('msgSuccess_c', '1 data transaksi berhasil dihapus');
							redirect('admin_panel/data_transaksi');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus data transaksi gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus data transaksi dari database');
							redirect('admin_panel/data_transaksi/' . $Var . '/detail');
						}
					} else {

						$this->session->set_flashdata('msgError', 'Proses hapus data transaksi gagal');
						$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
						redirect('admin_panel/data_transaksi/' . $Var . '/detail');
					}
				} else {

					redirect('admin_panel/data_transaksi/' . $Var . '/detail');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pagePaymentData()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$paymentTotal = $this->M_Main->_getSum('tbl_data_pembayaran', 'total_pembayaran', array('status' => 'Lunas'));

					$data['Maintenance']  = $Maintenance;
					$data['userFullName'] = $userFullName;
					$data['userPicture']  = $userPicture;
					$data['userRole']     = $userRole;
					$data['PageTitle'] 	  = $this->_getTitle() . ' | Daftar Pembayaran Lunas';
					$data['appData']  	  = $this->M_Main->_getApps();
					$data['countData'] 	  = $this->M_Main->_countPayments();
					$data['classname']    = $this->M_Main->_getForm('nama_kelas');
					$data['classmajor']   = $this->M_Main->_getForm('jurusan');
					$data['classyear']    = $this->M_Main->_getForm('tahun_ajaran');
					$data['NisDisabled']  = FALSE;
					$data['PaymentTotal'] = $paymentTotal;
					$data['paymentData']  = $this->M_Main->_specific('tbl_data_pembayaran', 'id_data', array('status' => 'Lunas'))->num_rows();

					$this->load->view('Admin/page_data_pembayaran_1', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pagePaymentData_PD($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$dataID 	= $this->security->xss_clean($Var);
					$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', '*', array('id_data' => $dataID), 1);

					if ($getPayment->num_rows() == 1) {

						foreach ($getPayment->result() as $value) {

							$billID 	   = $value->id_tagihan;
							$studentID     = $value->id_siswa;
							$paymentMethod = $value->metode_pembayaran;
							$paymentStatus = $value->status;
							$paymentSystem = $value->sistem_pembayaran;
						}

						if ($paymentStatus == 'Lunas' or $paymentStatus == 'Dibatalkan') {

							if ($paymentSystem == 's_pay') {

								$fields = array(
									'id_tagihan',
									'kode_tagihan',
									'bulan_tahun',
									'periode',
									'jatuh_tempo',
									'tagihan_1',
									'tagihan_2',
									'tagihan_3',
									'tagihan_4',
									'tagihan_5',
									'tagihan_6',
									'tagihan_7',
									'tagihan_8',
									'tagihan_9',
									'tagihan_10',
									'nama_tagihan_1',
									'nama_tagihan_2',
									'nama_tagihan_3',
									'nama_tagihan_4',
									'nama_tagihan_5',
									'nama_tagihan_6',
									'nama_tagihan_7',
									'nama_tagihan_8',
									'nama_tagihan_9',
									'nama_tagihan_10',
									'total_biaya',
									'jumlah_dibayar',
									'sisa_tagihan',
									'status_tagihan',
									'pembayaran_1',
									'pembayaran_2',
									'pembayaran_3',
									'pembayaran_4',
									'pembayaran_5',
									'pembayaran_6'
								);

								$getBill = $this->M_Main->_specific('tbl_data_tagihan', $fields, array('id_tagihan' => $billID, 'id_siswa' => $studentID), 1);

								$data['Maintenance']   = $Maintenance;
								$data['userFullName']  = $userFullName;
								$data['userPicture']   = $userPicture;
								$data['userRole']      = $userRole;
								$data['PageTitle'] 	   = $this->_getTitle() . ' | Detail Pembayaran Lunas';
								$data['appData']       = $this->M_Main->_getApps();
								$data['countData'] 	   = $this->M_Main->_countPayments();
								$data['PaymentStatus'] = $paymentStatus;
								$data['paymentData']   = $getPayment;
								$data['billData']      = $getBill;
								$data['studentData']   = $this->_getStudentDetail($studentID, 1);

								$this->load->view('Admin/page_data_pembayaran_2', $data);
							} else {

								$getBill = $this->M_Main->_specificIn('tbl_data_tagihan', 'id_tagihan', $billID, array('id_tagihan', 'bulan', 'tahun', 'periode', 'jatuh_tempo', 'total_biaya', 'jumlah_dibayar', 'sisa_tagihan', 'status_tagihan'), NULL, FALSE);

								if ($getBill->num_rows() >= 1) {

									foreach ($getBill->result() as $value) {

										$billStatus[] = $value->status_tagihan;
									}
								}

								$data['Maintenance']   = $Maintenance;
								$data['userFullName']  = $userFullName;
								$data['userPicture']   = $userPicture;
								$data['userRole']      = $userRole;
								$data['Function'] 	   = $this;
								$data['PageTitle'] 	   = $this->_getTitle() . ' | Detail Pembayaran Lunas';
								$data['appData']       = $this->M_Main->_getApps();
								$data['countData'] 	   = $this->M_Main->_countPayments();
								$data['StudentID']     = $studentID;
								$data['PaymentStatus'] = $paymentStatus;
								$data['billData'] 	   = $getBill;
								$data['paymentData']   = $getPayment;
								$data['studentData']   = $this->_getStudentDetail($studentID, 1);

								$this->load->view('Admin/page_data_pembayaran_3', $data);
							}
						} else {

							redirect('admin_panel/data_pembayaran');
						}
					} else {

						redirect('admin_panel/data_pembayaran');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pagePaymentData_PP($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userRole    = $this->session->userdata('userRole');
			$Maintenance = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$paymentID = encryptor('decrypt', $Var);

					$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', '*', array('id_data' => $paymentID, 'status' => 'Lunas'), 1);

					if ($getPayment->num_rows() == 1) {

						foreach ($getPayment->result() as $value) {

							$billID    	   = $value->id_tagihan;
							$studentNIS    = $value->nis;
							$studentName   = $value->nama_siswa;
							$className     = $value->nama_kelas;
							$classMajor    = $value->jurusan;
							$classYear     = $value->tahun_ajaran;
							$paymentStatus = $value->status;
							$paymentCode   = $value->kode_pembayaran;
							$billMonth     = $value->pembayaran_tagihan;
							$paymentTotal  = $value->total_pembayaran;
							$paymentTime   = $value->waktu_pembayaran;
							$paymentSystem = $value->sistem_pembayaran;
							$AdminName     = $value->nama_staff;
						}

						if ($paymentStatus == 'Lunas') {

							if ($paymentSystem == 's_pay') {

								$this->load->library('pdf');

								$fields = array(
									'tagihan_1',
									'tagihan_2',
									'tagihan_3',
									'tagihan_4',
									'tagihan_5',
									'tagihan_6',
									'tagihan_7',
									'tagihan_8',
									'tagihan_9',
									'tagihan_10',
									'nama_tagihan_1',
									'nama_tagihan_2',
									'nama_tagihan_3',
									'nama_tagihan_4',
									'nama_tagihan_5',
									'nama_tagihan_6',
									'nama_tagihan_7',
									'nama_tagihan_8',
									'nama_tagihan_9',
									'nama_tagihan_10',
									'total_biaya',
									'sisa_tagihan'
								);

								$getBill = $this->M_Main->_specific('tbl_data_tagihan', $fields, array('id_tagihan' => $billID), 1);

								foreach ($getBill->result() as $value) {

									$RestBill = $value->sisa_tagihan;
								}

								$data['appData']  	  = $this->M_Main->_getApps();
								$data['DataID']		  = $paymentID;
								$data['StudentNIS']   = $studentNIS;
								$data['StudentName']  = $studentName;
								$data['ClassName']	  = $className;
								$data['ClassMajor']	  = $classMajor;
								$data['ClassYear']	  = $classYear;
								$data['PaymentTime']  = $paymentTime;
								$data['PaymentCode']  = $paymentCode;
								$data['BillMonth']	  = $billMonth;
								$data['PaymentTotal'] = $paymentTotal;
								$data['AdminName']    = $AdminName;
								$data['billData'] 	  = $getBill;
								$data['RestBill']	  = $RestBill;

								$html = $this->load->view('Admin/page_cetak_nota_1', $data, TRUE);

								$filename = 'Bukti Pembayaran No. ' . $paymentID;
								$this->pdf->generate($html, $filename, TRUE, 'A4', 'portrait');
							} elseif ($paymentSystem == 'm_pay') {

								$this->load->library('pdf');

								$fields = array(
									'bulan_tahun',
									'nama_tagihan_1',
									'nama_tagihan_2',
									'nama_tagihan_3',
									'nama_tagihan_4',
									'nama_tagihan_5',
									'nama_tagihan_6',
									'nama_tagihan_7',
									'nama_tagihan_8',
									'nama_tagihan_9',
									'nama_tagihan_10',
									'tagihan_1',
									'tagihan_2',
									'tagihan_3',
									'tagihan_4',
									'tagihan_5',
									'tagihan_6',
									'tagihan_7',
									'tagihan_8',
									'tagihan_9',
									'tagihan_10',
									'total_biaya',
									'pembayaran_1',
									'pembayaran_2',
									'pembayaran_3',
									'pembayaran_4',
									'pembayaran_5',
									'pembayaran_6',
									'kode_pembayaran_1',
									'kode_pembayaran_2',
									'kode_pembayaran_3',
									'kode_pembayaran_4',
									'kode_pembayaran_5',
									'kode_pembayaran_6'
								);

								$getBill = $this->M_Main->_specific('tbl_data_tagihan', $fields, array('kode_pembayaran' => $paymentCode));

								$data['appData']  	  = $this->M_Main->_getApps();
								$data['DataID']		  = $paymentID;
								$data['StudentNIS']   = $studentNIS;
								$data['StudentName']  = $studentName;
								$data['ClassName']	  = $className;
								$data['ClassMajor']	  = $classMajor;
								$data['ClassYear']	  = $classYear;
								$data['PaymentTime']  = $paymentTime;
								$data['PaymentCode']  = $paymentCode;
								$data['BillMonth']	  = $billMonth;
								$data['PaymentTotal'] = $paymentTotal;
								$data['AdminName']    = $AdminName;
								$data['billData'] 	  = $getBill;

								$html = $this->load->view('Admin/page_cetak_nota_4', $data, TRUE);

								$filename = 'Bukti Pembayaran No. ' . $paymentID;
								$this->pdf->generate($html, $filename, TRUE, 'A4', 'portrait');
							} else {

								redirect('admin_panel/data_pembayaran/' . $paymentID . '/detail');
							}
						} else {

							redirect('admin_panel/data_pembayaran/' . $paymentID . '/detail');
						}
					} else {

						redirect('admin_panel/data_pembayaran');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doPaymentData_AP($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('form_2', '', 'trim|required|min_length[6]|max_length[32]');

					if ($this->form_validation->run() == TRUE) {

						$dateTime  	 = date('Y-m-d H:i:s');
						$dataID   	 = $this->security->xss_clean($this->input->post('form_1'));
						$newDataID 	 = encryptor('decrypt', $dataID);
						$paymentCode = $this->security->xss_clean($this->input->post('form_2'));

						$fields = array(
							'id_siswa',
							'id_pembayaran',
							'id_tagihan',
							'kode_tagihan',
							'kode_pembayaran',
							'nomor_invoice',
							'kode_kelas',
							'nis',
							'nama_siswa',
							'nama_kelas',
							'jurusan',
							'tahun_ajaran',
							'pembayaran_tagihan',
							'total_pembayaran',
							'tipe_pembayaran',
							'status',
							'sistem_pembayaran'
						);

						$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', $fields, array('id_data' => $newDataID, 'kode_pembayaran' => $paymentCode), 1);

						if ($getPayment->num_rows() == 1) {

							foreach ($getPayment->result() as $value) {

								$billID        = $value->id_tagihan;
								$paymentID     = $value->id_pembayaran;
								$studentID     = $value->id_siswa;
								$paymentCode   = $value->kode_pembayaran;
								$paymentTotal  = $value->total_pembayaran;
								$paymentSystem = $value->sistem_pembayaran;
							}

							if ($paymentSystem == 's_pay') {

								$fields2 = array(
									'total_biaya',
									'jumlah_dibayar',
									'sisa_tagihan',
									'tipe_pembayaran',
									'kode_pembayaran_1',
									'kode_pembayaran_2',
									'kode_pembayaran_3',
									'kode_pembayaran_4',
									'kode_pembayaran_5',
									'kode_pembayaran_6'
								);

								$getBill = $this->M_Main->_specific('tbl_data_tagihan', $fields2, array('id_tagihan' => $billID), 1);

								if ($getBill->num_rows() == 1) {

									foreach ($getBill->result() as $value) {

										$billTotal   = $value->total_biaya;
										$PaidBill    = $value->jumlah_dibayar;
										$billRest    = $value->sisa_tagihan;
										$paymentType = $value->tipe_pembayaran;
										$paymentHC1  = $value->kode_pembayaran_1;
										$paymentHC2  = $value->kode_pembayaran_2;
										$paymentHC3  = $value->kode_pembayaran_3;
										$paymentHC4  = $value->kode_pembayaran_4;
										$paymentHC5  = $value->kode_pembayaran_5;
										$paymentHC6  = $value->kode_pembayaran_6;
									}

									if ($paymentTotal == $billTotal) {

										$newRestBill 	= $billTotal;
										$newPaidBill 	= $billTotal - $paymentTotal;
										$newPaymentType = $paymentType;
									} elseif ($paymentTotal < $billTotal) {

										$newRestBill = $billRest + $paymentTotal;

										if ($newRestBill == $billTotal) {

											$newPaidBill 	= 0;
											$newPaymentType = NULL;
										} else {

											$newPaidBill 	= $PaidBill - $paymentTotal;
											$newPaymentType = $paymentType;
										}
									}

									if ($paymentCode == $paymentHC6) {

										$arrBills = array(
											'jumlah_dibayar'     => $newPaidBill,
											'sisa_tagihan'       => $newRestBill,
											'kode_pembayaran'    => $paymentHC5,
											'status_tagihan'     => 'Belum Lunas',
											'tipe_pembayaran'	 => $newPaymentType,
											'pembayaran_6'       => 0,
											'kode_pembayaran_6'  => NULL,
											'updated_at'         => $dateTime
										);
									} elseif ($paymentCode == $paymentHC5) {

										$arrBills = array(
											'jumlah_dibayar'     => $newPaidBill,
											'sisa_tagihan'       => $newRestBill,
											'kode_pembayaran'    => $paymentHC4,
											'status_tagihan'     => 'Belum Lunas',
											'tipe_pembayaran'	 => $newPaymentType,
											'pembayaran_5'       => 0,
											'kode_pembayaran_5'  => NULL,
											'updated_at'         => $dateTime
										);
									} elseif ($paymentCode == $paymentHC4) {

										$arrBills = array(
											'jumlah_dibayar'     => $newPaidBill,
											'sisa_tagihan'       => $newRestBill,
											'kode_pembayaran'    => $paymentHC3,
											'status_tagihan'     => 'Belum Lunas',
											'tipe_pembayaran'	 => $newPaymentType,
											'pembayaran_4'       => 0,
											'kode_pembayaran_4'  => NULL,
											'updated_at'         => $dateTime
										);
									} elseif ($paymentCode == $paymentHC3) {

										$arrBills = array(
											'jumlah_dibayar'     => $newPaidBill,
											'sisa_tagihan'       => $newRestBill,
											'kode_pembayaran'    => $paymentHC2,
											'status_tagihan'     => 'Belum Lunas',
											'tipe_pembayaran'	 => $newPaymentType,
											'pembayaran_3'       => 0,
											'kode_pembayaran_3'  => NULL,
											'updated_at'         => $dateTime
										);
									} elseif ($paymentCode == $paymentHC2) {

										$arrBills = array(
											'jumlah_dibayar'     => $newPaidBill,
											'sisa_tagihan'       => $newRestBill,
											'kode_pembayaran'    => $paymentHC1,
											'status_tagihan'     => 'Belum Lunas',
											'tipe_pembayaran'	 => $newPaymentType,
											'pembayaran_2'       => 0,
											'kode_pembayaran_2'  => NULL,
											'updated_at'         => $dateTime
										);
									} elseif ($paymentCode == $paymentHC1) {

										$arrBills = array(
											'jumlah_dibayar'     => $newPaidBill,
											'sisa_tagihan'       => $newRestBill,
											'invoice_pembayaran' => NULL,
											'kode_pembayaran'    => NULL,
											'status_tagihan'     => 'Belum Lunas',
											'tipe_pembayaran'	 => $newPaymentType,
											'pembayaran_1'       => 0,
											'kode_pembayaran_1'  => NULL,
											'updated_at'         => $dateTime
										);
									} else {
										$arrBills = array(
											'jumlah_dibayar'     => $newPaidBill,
											'sisa_tagihan'       => $newRestBill,
											'invoice_pembayaran' => NULL,
											'kode_pembayaran'    => NULL,
											'status_tagihan'     => 'Belum Lunas',
											'tipe_pembayaran'	 => $newPaymentType,
											'pembayaran_1'       => 0,
											'kode_pembayaran_1'  => NULL,
											'updated_at'         => $dateTime
										);
									}

									$arrPayments = array(
										'status'           => 'Dibatalkan',
										'waktu_pembatalan' => $dateTime,
										'akun_staff'       => $userName,
										'nama_staff'       => $userFullName,
										'updated_at'       => $dateTime
									);

									$arrTrans = array(
										'status'     => 'Dibatalkan',
										'akun_staff' => $userName,
										'nama_staff' => $userFullName,
										'updated_at' => $dateTime
									);

									$updateBills = $this->M_Main->_update('tbl_data_tagihan', $arrBills, array('id_tagihan' => $billID));

									if ($updateBills == TRUE) {

										$updatePaymens = $this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('id_data' => $newDataID, 'kode_pembayaran' => $paymentCode));

										if ($updatePaymens == TRUE) {

											$updatesTrans = $this->M_Main->_update('tbl_data_transaksi', $arrTrans, array('kode_pembayaran' => $paymentCode));

											if ($updatesTrans == TRUE) {

												$this->_createNotifApp('payment_abort', $studentID, $paymentID, $paymentCode, $paymentTotal);

												$this->_createNotifEmail('payment_abort', $paymentID, $paymentCode, $paymentTotal);

												$Logs = array(
													'id' => "Kode [$paymentCode]",
													'nama_akun' => $userName,
													'nama_lengkap' => $userFullName,
													'keterangan' => 'Berhasil melakukan pembatalan pembayaran tagihan',
													'waktu' => $dateTime,
													'ip_address' => $this->input->ip_address(),
													'status' => 'Berhasil'
												);

												$this->M_Main->_add('tbl_data_log', $Logs);

												$this->session->set_flashdata('msgSuccess', 'Proses pembatalan data pembayaran berhasil');
												redirect('admin_panel/data_pembayaran/' . $Var . '/detail');
											} else {

												$this->session->set_flashdata('msgError', 'Proses pembatalan data pembayaran gagal');
												$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data transaksi dari database');
												redirect('admin_panel/data_pembayaran/' . $Var . '/detail');
											}
										} else {

											$this->session->set_flashdata('msgError', 'Proses pembatalan data pembayaran gagal');
											$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data pembayaran dari database');
											redirect('admin_panel/data_pembayaran/' . $Var . '/detail');
										}
									} else {

										$this->session->set_flashdata('msgError', 'Proses pembatalan data pembayaran gagal');
										$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data tagihan dari database');
										redirect('admin_panel/data_pembayaran/' . $Var . '/detail');
									}
								} else {

									$this->session->set_flashdata('msgError', 'Proses pembatalan data pembayaran gagal');
									$this->session->set_flashdata('msgError_c', 'Data tagihan tidak dapat ditemukan dari database');
									redirect('admin_panel/data_pembayaran/' . $Var . '/detail');
								}
							} elseif ($paymentSystem == 'm_pay') {

								$fields2 = array(
									'id_tagihan',
									'total_biaya',
									'jumlah_dibayar',
									'sisa_tagihan',
									'tipe_pembayaran',
									'pembayaran_1',
									'pembayaran_2',
									'pembayaran_3',
									'pembayaran_4',
									'pembayaran_5',
									'kode_pembayaran_1',
									'kode_pembayaran_2',
									'kode_pembayaran_3',
									'kode_pembayaran_4',
									'kode_pembayaran_5',
									'kode_pembayaran_6'
								);

								$getBill = $this->M_Main->_specificIn('tbl_data_tagihan', 'id_tagihan', $billID, $fields2, NULL, FALSE);

								if ($getBill->num_rows() >= 1) {

									foreach ($getBill->result() as $value) {

										$billTotal   = $value->total_biaya;
										$PaidBill    = $value->jumlah_dibayar;
										$billRest    = $value->sisa_tagihan;
										$paymentType = $value->tipe_pembayaran;
										$paymentH1   = $value->pembayaran_1;
										$paymentH2   = $value->pembayaran_2;
										$paymentH3   = $value->pembayaran_3;
										$paymentH4   = $value->pembayaran_4;
										$paymentH5   = $value->pembayaran_5;
										$paymentHC1  = $value->kode_pembayaran_1;
										$paymentHC2  = $value->kode_pembayaran_2;
										$paymentHC3  = $value->kode_pembayaran_3;
										$paymentHC4  = $value->kode_pembayaran_4;
										$paymentHC5  = $value->kode_pembayaran_5;
										$paymentHC6  = $value->kode_pembayaran_6;

										if ($paymentCode == $paymentHC6) {

											$newPaidBill 	= $paymentH5 + $paymentH4 + $paymentH3 + $paymentH2 + $paymentH1;
											$newRestBill 	= $billTotal - $newPaidBill;
											$newPaymentType = $billTotal == $newRestBill ? NULL : $paymentType;

											$arrBills = array(
												'jumlah_dibayar'     => $newPaidBill,
												'sisa_tagihan'       => $newRestBill,
												'kode_pembayaran'    => $paymentHC5,
												'status_tagihan'     => 'Belum Lunas',
												'tipe_pembayaran'	 => $newPaymentType,
												'pembayaran_6'       => 0,
												'kode_pembayaran_6'  => NULL,
												'updated_at'         => $dateTime
											);
										} elseif ($paymentCode == $paymentHC5) {

											$newPaidBill 	= $paymentH4 + $paymentH3 + $paymentH2 + $paymentH1;
											$newRestBill 	= $billTotal - $newPaidBill;
											$newPaymentType = $billTotal == $newRestBill ? NULL : $paymentType;

											$arrBills = array(
												'jumlah_dibayar'     => $newPaidBill,
												'sisa_tagihan'       => $newRestBill,
												'kode_pembayaran'    => $paymentHC4,
												'status_tagihan'     => 'Belum Lunas',
												'tipe_pembayaran'	 => $newPaymentType,
												'pembayaran_5'       => 0,
												'kode_pembayaran_5'  => NULL,
												'updated_at'         => $dateTime
											);
										} elseif ($paymentCode == $paymentHC4) {

											$newPaidBill 	= $paymentH3 + $paymentH2 + $paymentH1;
											$newRestBill 	= $billTotal - $newPaidBill;
											$newPaymentType = $billTotal == $newRestBill ? NULL : $paymentType;

											$arrBills = array(
												'jumlah_dibayar'     => $newPaidBill,
												'sisa_tagihan'       => $newRestBill,
												'kode_pembayaran'    => $paymentHC3,
												'status_tagihan'     => 'Belum Lunas',
												'tipe_pembayaran'	 => $newPaymentType,
												'pembayaran_4'       => 0,
												'kode_pembayaran_4'  => NULL,
												'updated_at'         => $dateTime
											);
										} elseif ($paymentCode == $paymentHC3) {

											$newPaidBill 	= $paymentH2 + $paymentH1;
											$newRestBill 	= $billTotal - $newPaidBill;
											$newPaymentType = $billTotal == $newRestBill ? NULL : $paymentType;

											$arrBills = array(
												'jumlah_dibayar'     => $newPaidBill,
												'sisa_tagihan'       => $newRestBill,
												'kode_pembayaran'    => $paymentHC2,
												'status_tagihan'     => 'Belum Lunas',
												'tipe_pembayaran'	 => $newPaymentType,
												'pembayaran_3'       => 0,
												'kode_pembayaran_3'  => NULL,
												'updated_at'         => $dateTime
											);
										} elseif ($paymentCode == $paymentHC2) {

											$newPaidBill 	= $paymentH1;
											$newRestBill 	= $billTotal - $newPaidBill;
											$newPaymentType = $billTotal == $newRestBill ? NULL : $paymentType;

											$arrBills = array(
												'jumlah_dibayar'     => $newPaidBill,
												'sisa_tagihan'       => $newRestBill,
												'kode_pembayaran'    => $paymentHC1,
												'status_tagihan'     => 'Belum Lunas',
												'tipe_pembayaran'	 => $newPaymentType,
												'pembayaran_2'       => 0,
												'kode_pembayaran_2'  => NULL,
												'updated_at'         => $dateTime
											);
										} elseif ($paymentCode == $paymentHC1) {

											$newPaidBill 	= 0;
											$newRestBill 	= $billTotal - $newPaidBill;
											$newPaymentType = $billTotal == $newRestBill ? NULL : $paymentType;

											$arrBills = array(
												'jumlah_dibayar'     => $newPaidBill,
												'sisa_tagihan'       => $newRestBill,
												'invoice_pembayaran' => NULL,
												'kode_pembayaran'    => NULL,
												'status_tagihan'     => 'Belum Lunas',
												'tipe_pembayaran'	 => $newPaymentType,
												'pembayaran_1'       => 0,
												'kode_pembayaran_1'  => NULL,
												'updated_at'         => $dateTime
											);
										} else {

											$newPaidBill 	= 0;
											$newRestBill 	= $billTotal - $newPaidBill;
											$newPaymentType = $billTotal == $newRestBill ? NULL : $paymentType;

											$arrBills = array(
												'jumlah_dibayar'     => $newPaidBill,
												'sisa_tagihan'       => $newRestBill,
												'invoice_pembayaran' => NULL,
												'kode_pembayaran'    => NULL,
												'status_tagihan'     => 'Belum Lunas',
												'tipe_pembayaran'	 => $newPaymentType,
												'pembayaran_1'       => 0,
												'kode_pembayaran_1'  => NULL,
												'updated_at'         => $dateTime
											);
										}

										$updateBills = $this->M_Main->_update('tbl_data_tagihan', $arrBills, array('id_tagihan' => $value->id_tagihan));
									}

									$arrPayments = array(
										'status'           => 'Dibatalkan',
										'waktu_pembatalan' => $dateTime,
										'akun_staff'       => $userName,
										'nama_staff'       => $userFullName,
										'updated_at'       => $dateTime
									);

									$arrTrans = array(
										'status'     => 'Dibatalkan',
										'akun_staff' => $userName,
										'nama_staff' => $userFullName,
										'updated_at' => $dateTime
									);

									if ($updateBills == TRUE) {

										$updatePaymens = $this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('id_data' => $newDataID, 'kode_pembayaran' => $paymentCode));

										if ($updatePaymens == TRUE) {

											$updatesTrans = $this->M_Main->_update('tbl_data_transaksi', $arrTrans, array('kode_pembayaran' => $paymentCode));

											if ($updatesTrans == TRUE) {

												$this->_createNotifApp('payment_abort', $studentID, $paymentID, $paymentCode, $paymentTotal);

												$this->_createNotifEmail('payment_abort', $paymentID, $paymentCode, $paymentTotal);

												$Logs = array(
													'id' => "Kode [$paymentCode]",
													'nama_akun' => $userName,
													'nama_lengkap' => $userFullName,
													'keterangan' => 'Berhasil melakukan pembatalan pembayaran tagihan',
													'waktu' => $dateTime,
													'ip_address' => $this->input->ip_address(),
													'status' => 'Berhasil'
												);

												$this->M_Main->_add('tbl_data_log', $Logs);

												$this->session->set_flashdata('msgSuccess', 'Proses pembatalan data pembayaran berhasil');
												redirect('admin_panel/data_pembayaran/' . $Var . '/detail');
											} else {

												$this->session->set_flashdata('msgError', 'Proses pembatalan data pembayaran gagal');
												$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data transaksi dari database');
												redirect('admin_panel/data_pembayaran/' . $Var . '/detail');
											}
										} else {

											$this->session->set_flashdata('msgError', 'Proses pembatalan data pembayaran gagal');
											$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data pembayaran dari database');
											redirect('admin_panel/data_pembayaran/' . $Var . '/detail');
										}
									} else {

										$this->session->set_flashdata('msgError', 'Proses pembatalan data pembayaran gagal');
										$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data tagihan dari database');
										redirect('admin_panel/data_pembayaran/' . $Var . '/detail');
									}
								} else {

									$this->session->set_flashdata('msgError', 'Proses pembatalan data pembayaran gagal');
									$this->session->set_flashdata('msgError_c', 'Data tagihan tidak dapat ditemukan dari database');
									redirect('admin_panel/data_pembayaran/' . $Var . '/detail');
								}
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses pembatalan data pembayaran gagal');
							$this->session->set_flashdata('msgError_c', 'Data pembayaran tidak dapat ditemukan dari database');
							redirect('admin_panel/data_pembayaran/' . $Var . '/detail');
						}
					} else {

						redirect('admin_panel/data_pembayaran/' . $Var . '/detail');
					}
				} else {

					redirect('admin_panel/data_pembayaran/' . $Var . '/detail');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doPaymentData_DMP()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userRole 	  = $this->session->userdata('userRole');
			$userFullName = $this->session->userdata('userFullName');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$dateTime = date('Y-m-d H:i:s');
					$dataID   = $_POST['DataID'];

					if (empty($dataID)) {

						$this->session->set_flashdata('msgError', 'Proses hapus data pembayara gagal');
						$this->session->set_flashdata('msgError_c', 'Tidak ada data pembayaran yang dipilih');
						redirect('admin_panel/data_pembayaran');
					} else {

						$deletePayments = $this->M_Main->_deletes('tbl_data_pembayaran', 'id_data', $dataID);

						if ($deletePayments > 0) {

							$Logs = array(
								'id' => "Total [$deletePayments]",
								'nama_akun'	 => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus masal data pembayaran lunas',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus data pembayaran berhasil');
							$this->session->set_flashdata('msgSuccess_c', $deletePayments . ' data pembayaran berhasil dihapus');
							redirect('admin_panel/data_pembayaran');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus data pembayara gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus data pembayaran dari database');
							redirect('admin_panel/data_pembayaran');
						}
					}
				} else {

					redirect('admin_panel/data_pembayaran');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doPaymentData_DSP($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$dateTime = date('Y-m-d H:i:s');
					$dataID   = encryptor('decrypt', $Var);

					$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', 'kode_pembayaran', array('id_data' => $dataID), 1);

					if ($getPayment->num_rows() == 1) {

						foreach ($getPayment->result() as $value) {

							$paymentCode = $value->kode_pembayaran;
						}
					} else {

						$paymentCode = NULL;
					}

					$deletePayments = $this->M_Main->_delete('tbl_data_pembayaran', array('id_data' => $dataID));

					if ($deletePayments == TRUE) {

						$Logs = array(
							'id' => "Kode [$paymentCode]",
							'nama_akun' => $userName,
							'nama_lengkap' => $userFullName,
							'keterangan' => 'Berhasil menghapus data pembayaran lunas',
							'waktu' => $dateTime,
							'ip_address' => $this->input->ip_address(),
							'status' => 'Berhasil'
						);

						$this->M_Main->_add('tbl_data_log', $Logs);

						$this->session->set_flashdata('msgSuccess', 'Proses hapus data pembayaran berhasil');
						$this->session->set_flashdata('msgSuccess_c', '1 data pembayaran berhasil dihapus');
						redirect('admin_panel/data_pembayaran');
					} else {

						$this->session->set_flashdata('msgError', 'Proses hapus data pembayaran gagal');
						$this->session->set_flashdata('msgError_c', 'Gagal menghapus data pembayaran dari database');
						redirect('admin_panel/data_pembayaran');
					}
				} else {

					redirect('admin_panel/data_pembayaran');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doPaymentData_DP($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('form_2', '', 'trim|required|min_length[6]|max_length[32]');

					if ($this->form_validation->run() == TRUE) {

						$dateTime  	 = date('Y-m-d H:i:s');
						$dataID   	 = $this->security->xss_clean($this->input->post('form_1'));
						$paymentCode = $this->security->xss_clean($this->input->post('form_2'));
						$newDataID 	 = encryptor('decrypt', $dataID);

						$deletePayments = $this->M_Main->_delete('tbl_data_pembayaran', array('id_data' => $newDataID, 'kode_pembayaran' => $paymentCode));

						if ($deletePayments == TRUE) {

							$Logs = array(
								'id' => "Kode [$paymentCode]",
								'nama_akun' => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus data pembayaran online',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus data pembayaran berhasil');
							$this->session->set_flashdata('msgSuccess_c', '1 data pembayaran berhasil dihapus');
							redirect('admin_panel/data_pembayaran');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus data pembayaran gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus data pembayaran dari database');
							redirect('admin_panel/data_pembayaran/' . $Var . '/detail');
						}
					} else {

						redirect('admin_panel/data_pembayaran/' . $Var . '/detail');
					}
				} else {

					redirect('admin_panel/data_pembayaran/' . $Var . '/detail');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageBillData()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$PaidBill   = $this->M_Main->_getSum('tbl_data_tagihan', 'jumlah_dibayar', array('status_tagihan' => 'Lunas'));
					$UnpaidBill = $this->M_Main->_getSum('tbl_data_tagihan', 'sisa_tagihan', array('status_tagihan' => 'Belum Lunas'));

					$data['Maintenance']  	 = $Maintenance;
					$data['userFullName'] 	 = $userFullName;
					$data['userPicture']  	 = $userPicture;
					$data['userRole']     	 = $userRole;
					$data['PaidBillTotal']   = $PaidBill;
					$data['UnpaidBillTotal'] = $UnpaidBill;
					$data['PageTitle'] 	 	 = $this->_getTitle() . ' | Data Tagihan Siswa';
					$data['appData']     	 = $this->M_Main->_getApps();
					$data['countData']     	 = $this->M_Main->_countPayments();
					$data['classname']    	 = $this->M_Main->_getForm('nama_kelas');
					$data['classmajor']   	 = $this->M_Main->_getForm('jurusan');
					$data['classyear']    	 = $this->M_Main->_getForm('tahun_ajaran');
					$data['NisDisabled']     = FALSE;
					$data['PaidBill']		 = $this->M_Main->_specific('tbl_data_tagihan', 'id_tagihan', array('status_tagihan' => 'Lunas'))->num_rows();
					$data['UnpaidBill']		 = $this->M_Main->_specific('tbl_data_tagihan', 'id_tagihan', array('status_tagihan' => 'Belum Lunas'))->num_rows();

					$this->load->view('Admin/page_data_tagihan_1', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageBillData_VA()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$PaidBill   = $this->M_Main->_getSUM('tbl_data_tagihan', 'jumlah_dibayar', array('status_tagihan' => 'Lunas'));
					$UnpaidBill = $this->M_Main->_getSUM('tbl_data_tagihan', 'sisa_tagihan', array('status_tagihan' => 'Belum Lunas'));

					$data['Maintenance']  	 = $Maintenance;
					$data['userFullName'] 	 = $userFullName;
					$data['userPicture']  	 = $userPicture;
					$data['userRole']     	 = $userRole;
					$data['PaidBillTotal']   = $PaidBill;
					$data['UnpaidBillTotal'] = $UnpaidBill;
					$data['PageTitle'] 	  	 = $this->_getTitle() . ' | Data Tagihan Siswa';
					$data['appData']      	 = $this->M_Main->_getApps();
					$data['countData']    	 = $this->M_Main->_countPayments();
					$data['billPaid']	  	 = $this->M_Main->_specific('tbl_data_tagihan', 'id_tagihan', array('status_tagihan' => 'Lunas'))->num_rows();
					$data['billUnpaid']	  	 = $this->M_Main->_specific('tbl_data_tagihan', 'id_tagihan', array('status_tagihan' => 'Belum Lunas'))->num_rows();

					$this->load->view('Admin/page_data_tagihan_7', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageBillData_AB()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$data['Maintenance']  = $Maintenance;
					$data['userFullName'] = $userFullName;
					$data['userPicture']  = $userPicture;
					$data['userRole']     = $userRole;
					$data['PageTitle'] 	  = $this->_getTitle() . ' | Tambah Data Tagihan';
					$data['appData']  	  = $this->M_Main->_getApps();
					$data['countData']    = $this->M_Main->_countPayments();
					$data['classData']	  = $this->M_Main->_get('tbl_data_kelas');
					$data['studentData']  = $this->M_Main->_get('tbl_data_siswa');
					$data['billtagData']  = $this->M_Main->_get('tbl_label_tagihan');
					$data['DueDate']	  = $this->_getSystem('tanggal_jatuh_tempo');
					$data['BillPM']  	  = $this->_getSystem('jumlah_tagihan_perbulan');

					$this->load->view('Admin/page_data_tagihan_2', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageBillData_BL($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$studentID = $this->security->xss_clean($Var);

					$getStudent = $this->_getStudentDetail($studentID, 1);

					if ($getStudent != FALSE) {

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['StudentID']	  = $studentID;
						$data['PageTitle'] 	  = $this->_getTitle() . ' | Daftar Tagihan Siswa';
						$data['appData']      = $this->M_Main->_getApps();
						$data['countData']    = $this->M_Main->_countPayments();
						$data['studentData']  = $getStudent;
						$data['unpaidBill']	  = $this->M_Main->_specific('tbl_data_tagihan', '*', array('id_siswa' => $studentID, 'status_tagihan' => 'Belum Lunas'));
						$data['paidBill']  	  = $this->M_Main->_specific('tbl_data_tagihan', '*', array('id_siswa' => $studentID, 'status_tagihan' => 'Lunas'));

						$this->load->view('Admin/page_data_tagihan_3', $data);
					} else {

						redirect('admin_panel/data_tagihan');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		}
	}

	public function pageBillData_BD($Var, $Var_2)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$studentID = $this->security->xss_clean($Var);
					$billID    = $this->security->xss_clean($Var_2);

					$getStudent = $this->_getStudentDetail($studentID, 1);

					if ($getStudent != FALSE) {

						$getBill = $this->M_Main->_specific('tbl_data_tagihan', '*', array('id_siswa' => $studentID, 'id_tagihan' => $billID), 1);

						if ($getBill->num_rows() == 1) {

							foreach ($getBill->result() as $value) {

								$paymentHis1 = $value->kode_pembayaran_1;
								$paymentHis2 = $value->kode_pembayaran_2;
								$paymentHis3 = $value->kode_pembayaran_3;
								$paymentHis4 = $value->kode_pembayaran_4;
								$paymentHis5 = $value->kode_pembayaran_5;
								$paymentHis6 = $value->kode_pembayaran_6;
								$billStatus  = $value->status_tagihan;
								$billCode    = $value->kode_tagihan;

								$paymentCode = array($paymentHis1, $paymentHis2, $paymentHis3, $paymentHis4, $paymentHis5, $paymentHis6);
							}

							$data['Maintenance']  = $Maintenance;
							$data['userFullName'] = $userFullName;
							$data['userPicture']  = $userPicture;
							$data['userRole']     = $userRole;
							$data['StudentID']	  = $studentID;
							$data['PageTitle'] 	  = $this->_getTitle() . ' | Detail Tagihan Siswa';
							$data['appData']      = $this->M_Main->_getApps();
							$data['countData'] 	  = $this->M_Main->_countPayments();
							$data['BillID']	 	  = $billID;
							$data['BillCode']	  = $billCode;
							$data['BillStatus']   = $billStatus;
							$data['studentData']  = $getStudent;
							$data['billData'] 	  = $getBill;
							$data['paymentData']  = $this->M_Main->_specificIn('tbl_data_pembayaran', 'kode_pembayaran', $paymentCode, array('id_data', 'nama_penyetor', 'status_penyetor', 'total_pembayaran', 'tipe_pembayaran', 'metode_pembayaran', 'waktu_pembayaran', 'status', 'sistem_pembayaran'));

							$this->load->view('Admin/page_data_tagihan_4', $data);
						} else {

							redirect('admin_panel/data_tagihan/' . $Var . '/list_tagihan');
						}
					} else {

						redirect('admin_panel/data_tagihan');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageBillData_UB($Var, $Var_2)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

						$studentID = $this->security->xss_clean($Var);
						$billID    = $this->security->xss_clean($Var_2);

						$getBill = $this->M_Main->_specific('tbl_data_tagihan', '*', array('id_siswa' => $studentID, 'id_tagihan' => $billID, 'status_tagihan' => 'Belum Lunas'), 1);

						if ($getBill->num_rows() == 1) {

							$data['Maintenance']  = $Maintenance;
							$data['userFullName'] = $userFullName;
							$data['userPicture']  = $userPicture;
							$data['userRole']     = $userRole;
							$data['StudentID']	  = $studentID;
							$data['BillID']	 	  = $billID;
							$data['PageTitle'] 	  = $this->_getTitle() . ' | Ubah Data Tagihan';
							$data['appData']      = $this->M_Main->_getApps();
							$data['countData'] 	  = $this->M_Main->_countPayments();
							$data['BillPM']	 	  = $this->_getSystem('jumlah_tagihan_perbulan');
							$data['billData'] 	  = $getBill;
							$data['billtagData']  = $this->M_Main->_get('tbl_label_tagihan', array('kode_tagihan', 'nama_tagihan', 'total_biaya'));

							$this->load->view('Admin/page_data_tagihan_5', $data);
						} else {

							redirect('admin_panel/data_tagihan/' . $Var . '/detail_tagihan/' . $Var_2);
						}
					} else {

						redirect('admin_panel/beranda');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageBillData_BS()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$getBill = $this->M_Main->_get('tbl_data_tagihan');

					if ($getBill->num_rows() >= 1) {

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['PageTitle']    = $this->_getTitle() . ' | Singkronisasi Data Tagihan';
						$data['appData']      = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();
						$data['classData']	  = $this->M_Main->_get('tbl_data_kelas', array('kode_kelas', 'nama_kelas', 'jurusan', 'tahun_ajaran'));
						$data['studentData']  = $this->M_Main->_get('tbl_data_siswa', 'id_siswa');

						$this->load->view('Admin/page_data_tagihan_6', $data);
					} else {

						redirect('admin_panel/data_tagihan');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillData_AB()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('form_1', '', 'trim|required|max_length[64]');
					$this->form_validation->set_rules('form_2', '', 'trim|required|max_length[64]');
					$this->form_validation->set_rules('v_BillRecurring', 'Tagihan Berulang', 'required|max_length[24]');
					$this->form_validation->set_rules('v_TimePeriod', 'Jangka Waktu Tagihan', 'min_length[7]|max_length[12]');
					$this->form_validation->set_rules('v_Month', 'Bulan', 'trim|required|numeric|max_length[2]');
					$this->form_validation->set_rules('v_Year', 'Tahun', 'trim|required|numeric|max_length[4]');
					$this->form_validation->set_rules('v_BillPeriod', 'Periode Tagihan', 'trim|required|max_length[9]');
					$this->form_validation->set_rules('v_DueDate', 'Tanggal Jatuh Tempo', 'trim|required|numeric|max_length[2]');

					$Form_1 = $this->security->xss_clean(encryptor('decrypt', $this->input->post('form_1', TRUE)));
					$Form_2 = $this->security->xss_clean(encryptor('decrypt', $this->input->post('form_2', TRUE)));

					if ($Form_1 == 'otomatis') {

						$this->form_validation->set_rules('v_ClassCode', 'Kelas', 'required|max_length[16]');
						$this->form_validation->set_rules('v_StudentID', 'Siswa/i', 'required|max_length[16]');
					} else {

						$this->form_validation->set_rules('v_StudentID', 'ID Siswa/i', 'trim|required|max_length[16]');
						$this->form_validation->set_rules('v_PaymentID', 'ID Pembayaran', 'trim|required|max_length[16]');
						$this->form_validation->set_rules('v_StudentName', 'Nama Siswa/i', 'required|min_length[3]|max_length[32]');
						$this->form_validation->set_rules('v_ClassName', 'Nama Kelas', 'required|max_length[16]');
						$this->form_validation->set_rules('v_ClassMajor', 'Jurusan', 'max_length[32]');
						$this->form_validation->set_rules('v_ClassYear', 'Tahun Ajaran', 'required|max_length[9]');
						$this->form_validation->set_rules('v_ClassCode', 'Kode Kelas', 'trim|max_length[16]');
					}

					if ($Form_2 == 'otomatis') {

						$this->form_validation->set_rules('Bill_1', 'Biaya Tagihan 1', 'trim|required|max_length[15]');
						$this->form_validation->set_rules('Bill_2', 'Biaya Tagihan 2', 'trim|max_length[15]');
						$this->form_validation->set_rules('Bill_3', 'Biaya Tagihan 3', 'trim|max_length[15]');
						$this->form_validation->set_rules('Bill_4', 'Biaya Tagihan 4', 'trim|max_length[15]');
						$this->form_validation->set_rules('Bill_5', 'Biaya Tagihan 5', 'trim|max_length[15]');
						$this->form_validation->set_rules('Bill_6', 'Biaya Tagihan 5', 'trim|max_length[15]');
						$this->form_validation->set_rules('Bill_7', 'Biaya Tagihan 5', 'trim|max_length[15]');
						$this->form_validation->set_rules('Bill_8', 'Biaya Tagihan 5', 'trim|max_length[15]');
						$this->form_validation->set_rules('Bill_9', 'Biaya Tagihan 5', 'trim|max_length[15]');
						$this->form_validation->set_rules('Bill_10', 'Biaya Tagihan 5', 'trim|max_length[15]');
					} else {

						$this->form_validation->set_rules('Bill_1', 'Biaya Tagihan 1', 'trim|numeric|required|max_length[15]');
						$this->form_validation->set_rules('BillName_1', 'Nama Tagihan 1', 'max_length[25]');
						$this->form_validation->set_rules('Bill_2', 'Biaya Tagihan 2', 'trim|numeric|max_length[15]');
						$this->form_validation->set_rules('BillName_2', 'Nama Tagihan 2', 'max_length[25]');
						$this->form_validation->set_rules('Bill_3', 'Biaya Tagihan 3', 'trim|numeric|max_length[15]');
						$this->form_validation->set_rules('BillName_3', 'Nama Tagihan 3', 'max_length[25]');
						$this->form_validation->set_rules('Bill_4', 'Biaya Tagihan 4', 'trim|numeric|max_length[15]');
						$this->form_validation->set_rules('BillName_4', 'Nama Tagihan 4', 'max_length[25]');
						$this->form_validation->set_rules('Bill_5', 'Biaya Tagihan 5', 'trim|numeric|max_length[15]');
						$this->form_validation->set_rules('BillName_5', 'Nama Tagihan 5', 'max_length[25]');
						$this->form_validation->set_rules('Bill_6', 'Biaya Tagihan 6', 'trim|numeric|max_length[15]');
						$this->form_validation->set_rules('BillName_6', 'Nama Tagihan 6', 'max_length[25]');
						$this->form_validation->set_rules('Bill_7', 'Biaya Tagihan 7', 'trim|numeric|max_length[15]');
						$this->form_validation->set_rules('BillName_7', 'Nama Tagihan 7', 'max_length[25]');
						$this->form_validation->set_rules('Bill_8', 'Biaya Tagihan 8', 'trim|numeric|max_length[15]');
						$this->form_validation->set_rules('BillName_8', 'Nama Tagihan 8', 'max_length[25]');
						$this->form_validation->set_rules('Bill_9', 'Biaya Tagihan 9', 'trim|numeric|max_length[15]');
						$this->form_validation->set_rules('BillName_9', 'Nama Tagihan 9', 'max_length[25]');
						$this->form_validation->set_rules('Bill_10', 'Biaya Tagihan 10', 'trim|numeric|max_length[15]');
						$this->form_validation->set_rules('BillName_10', 'Nama Tagihan 10', 'max_length[25]');
					}

					$dateTime   	  = date('Y-m-d H:i:s');
					$classCode 	  	  = $this->security->xss_clean($this->input->post('v_ClassCode', TRUE));
					$studentID 	  	  = $this->security->xss_clean($this->input->post('v_StudentID', TRUE));
					$paymentID 	  	  = $this->security->xss_clean($this->input->post('v_PaymentID', TRUE));
					$studentName 	  = $this->security->xss_clean($this->input->post('v_StudentName', TRUE));
					$billRecurring    = $this->security->xss_clean($this->input->post('v_BillRecurring', TRUE));
					$TimePeriod	 	  = $this->security->xss_clean($this->input->post('v_TimePeriod', TRUE));
					$Month			  = $this->security->xss_clean($this->input->post('v_Month', TRUE));
					$Year			  = $this->security->xss_clean($this->input->post('v_Year', TRUE));
					$billPeriod	      = $this->security->xss_clean($this->input->post('v_BillPeriod', TRUE));
					$dueDate	  	  = $this->security->xss_clean($this->input->post('v_DueDate', TRUE));

					if ($Form_2 == 'otomatis') {

						$cBilling_1		  = $this->security->xss_clean($this->input->post('Bill_1', TRUE));
						$cBilling_2		  = $this->security->xss_clean($this->input->post('Bill_2', TRUE));
						$cBilling_3		  = $this->security->xss_clean($this->input->post('Bill_3', TRUE));
						$cBilling_4		  = $this->security->xss_clean($this->input->post('Bill_4', TRUE));
						$cBilling_5		  = $this->security->xss_clean($this->input->post('Bill_5', TRUE));
						$cBilling_6		  = $this->security->xss_clean($this->input->post('Bill_6', TRUE));
						$cBilling_7		  = $this->security->xss_clean($this->input->post('Bill_7', TRUE));
						$cBilling_8		  = $this->security->xss_clean($this->input->post('Bill_8', TRUE));
						$cBilling_9		  = $this->security->xss_clean($this->input->post('Bill_9', TRUE));
						$cBilling_10	  = $this->security->xss_clean($this->input->post('Bill_10', TRUE));
					} else {

						$bill_1		  = $this->security->xss_clean($this->input->post('Bill_1', TRUE));
						$bill_2		  = $this->security->xss_clean($this->input->post('Bill_2', TRUE));
						$bill_3		  = $this->security->xss_clean($this->input->post('Bill_3', TRUE));
						$bill_4		  = $this->security->xss_clean($this->input->post('Bill_4', TRUE));
						$bill_5		  = $this->security->xss_clean($this->input->post('Bill_5', TRUE));
						$bill_6		  = $this->security->xss_clean($this->input->post('Bill_6', TRUE));
						$bill_7		  = $this->security->xss_clean($this->input->post('Bill_7', TRUE));
						$bill_8		  = $this->security->xss_clean($this->input->post('Bill_8', TRUE));
						$bill_9		  = $this->security->xss_clean($this->input->post('Bill_9', TRUE));
						$bill_10	  = $this->security->xss_clean($this->input->post('Bill_10', TRUE));
						$billName_1	  = $this->security->xss_clean($this->input->post('BillName_1', TRUE));
						$billName_2	  = $this->security->xss_clean($this->input->post('BillName_2', TRUE));
						$billName_3	  = $this->security->xss_clean($this->input->post('BillName_3', TRUE));
						$billName_4	  = $this->security->xss_clean($this->input->post('BillName_4', TRUE));
						$billName_5	  = $this->security->xss_clean($this->input->post('BillName_5', TRUE));
						$billName_6	  = $this->security->xss_clean($this->input->post('BillName_6', TRUE));
						$billName_7	  = $this->security->xss_clean($this->input->post('BillName_7', TRUE));
						$billName_8	  = $this->security->xss_clean($this->input->post('BillName_8', TRUE));
						$billName_9	  = $this->security->xss_clean($this->input->post('BillName_9', TRUE));
						$billName_10  = $this->security->xss_clean($this->input->post('BillName_10', TRUE));
					}

					if ($this->form_validation->run() == TRUE) {

						if ($billRecurring == 'Hanya Sekali') {

							$Loop = 1;
						}

						if ($TimePeriod == '1 Bulan') {

							$Loop = 1;
						} elseif ($TimePeriod == '2 Bulan') {

							$Loop = 2;
						} elseif ($TimePeriod == '3 Bulan') {

							$Loop = 3;
						} elseif ($TimePeriod == '4 Bulan') {

							$Loop = 4;
						} elseif ($TimePeriod == '5 Bulan') {

							$Loop = 5;
						} elseif ($TimePeriod == '1 Semester') {

							$Loop = 6;
						} elseif ($TimePeriod == '2 Semester') {

							$Loop = 12;
						} else {

							$Loop = 1;
						}

						if ($Form_2 == 'otomatis') {

							$billPerMonth = $this->_getSystem('jumlah_tagihan_perbulan');

							if ($billPerMonth == 1) {

								$getBillLabel_1  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_1), 1);

								if ($getBillLabel_1->num_rows() == 1) {

									foreach ($getBillLabel_1->result() as $value) {

										$bill_1     = $value->total_biaya;
										$billName_1 = $value->nama_tagihan;
									}
								} else {
									$bill_1 = 0;
									$billName_1 = NULL;
								}

								$bill_2 = 0;
								$bill_3 = 0;
								$bill_4 = 0;
								$bill_5 = 0;
								$bill_6 = 0;
								$bill_7 = 0;
								$bill_8 = 0;
								$bill_9 = 0;
								$bill_10 = 0;
								$billName_2 = NULL;
								$billName_3 = NULL;
								$billName_4 = NULL;
								$billName_5 = NULL;
								$billName_6 = NULL;
								$billName_7 = NULL;
								$billName_8 = NULL;
								$billName_9 = NULL;
								$billName_10 = NULL;
							} elseif ($billPerMonth == 2) {

								$getBillLabel_1  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_1), 1);
								$getBillLabel_2  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_2), 1);

								if ($getBillLabel_1->num_rows() == 1) {

									foreach ($getBillLabel_1->result() as $value) {

										$bill_1     = $value->total_biaya;
										$billName_1 = $value->nama_tagihan;
									}
								} else {
									$bill_1 = 0;
									$billName_1 = NULL;
								}

								if ($getBillLabel_2->num_rows() == 1) {

									foreach ($getBillLabel_2->result() as $value) {

										$bill_2     = $value->total_biaya;
										$billName_2 = $value->nama_tagihan;
									}
								} else {
									$bill_2 = 0;
									$billName_2 = NULL;
								}

								$bill_3 = 0;
								$bill_4 = 0;
								$bill_5 = 0;
								$bill_6 = 0;
								$bill_7 = 0;
								$bill_8 = 0;
								$bill_9 = 0;
								$bill_10 = 0;
								$billName_3 = NULL;
								$billName_4 = NULL;
								$billName_5 = NULL;
								$billName_6 = NULL;
								$billName_7 = NULL;
								$billName_8 = NULL;
								$billName_9 = NULL;
								$billName_10 = NULL;
							} elseif ($billPerMonth == 3) {

								$getBillLabel_1  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_1), 1);
								$getBillLabel_2  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_2), 1);
								$getBillLabel_3  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_3), 1);

								if ($getBillLabel_1->num_rows() == 1) {

									foreach ($getBillLabel_1->result() as $value) {

										$bill_1     = $value->total_biaya;
										$billName_1 = $value->nama_tagihan;
									}
								} else {
									$bill_1 = 0;
									$billName_1 = NULL;
								}

								if ($getBillLabel_2->num_rows() == 1) {

									foreach ($getBillLabel_2->result() as $value) {

										$bill_2     = $value->total_biaya;
										$billName_2 = $value->nama_tagihan;
									}
								} else {
									$bill_2 = 0;
									$billName_2 = NULL;
								}

								if ($getBillLabel_3->num_rows() == 1) {

									foreach ($getBillLabel_3->result() as $value) {

										$bill_3     = $value->total_biaya;
										$billName_3 = $value->nama_tagihan;
									}
								} else {
									$bill_3 = 0;
									$billName_3 = NULL;
								}

								$bill_4 = 0;
								$bill_5 = 0;
								$bill_6 = 0;
								$bill_7 = 0;
								$bill_8 = 0;
								$bill_9 = 0;
								$bill_10 = 0;
								$billName_4 = NULL;
								$billName_5 = NULL;
								$billName_6 = NULL;
								$billName_7 = NULL;
								$billName_8 = NULL;
								$billName_9 = NULL;
								$billName_10 = NULL;
							} elseif ($billPerMonth == 4) {

								$getBillLabel_1  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_1), 1);
								$getBillLabel_2  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_2), 1);
								$getBillLabel_3  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_3), 1);
								$getBillLabel_4  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_4), 1);

								if ($getBillLabel_1->num_rows() == 1) {

									foreach ($getBillLabel_1->result() as $value) {

										$bill_1     = $value->total_biaya;
										$billName_1 = $value->nama_tagihan;
									}
								} else {
									$bill_1 = 0;
									$billName_1 = NULL;
								}

								if ($getBillLabel_2->num_rows() == 1) {

									foreach ($getBillLabel_2->result() as $value) {

										$bill_2     = $value->total_biaya;
										$billName_2 = $value->nama_tagihan;
									}
								} else {
									$bill_2 = 0;
									$billName_2 = NULL;
								}

								if ($getBillLabel_3->num_rows() == 1) {

									foreach ($getBillLabel_3->result() as $value) {

										$bill_3     = $value->total_biaya;
										$billName_3 = $value->nama_tagihan;
									}
								} else {
									$bill_3 = 0;
									$billName_3 = NULL;
								}

								if ($getBillLabel_4->num_rows() == 1) {

									foreach ($getBillLabel_4->result() as $value) {

										$bill_4     = $value->total_biaya;
										$billName_4 = $value->nama_tagihan;
									}
								} else {
									$bill_4 = 0;
									$billName_4 = NULL;
								}

								$bill_5 = 0;
								$bill_6 = 0;
								$bill_7 = 0;
								$bill_8 = 0;
								$bill_9 = 0;
								$bill_10 = 0;
								$billName_5 = NULL;
								$billName_6 = NULL;
								$billName_7 = NULL;
								$billName_8 = NULL;
								$billName_9 = NULL;
								$billName_10 = NULL;
							} elseif ($billPerMonth == 5) {

								$getBillLabel_1  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_1), 1);
								$getBillLabel_2  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_2), 1);
								$getBillLabel_3  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_3), 1);
								$getBillLabel_4  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_4), 1);
								$getBillLabel_5  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_5), 1);

								if ($getBillLabel_1->num_rows() == 1) {

									foreach ($getBillLabel_1->result() as $value) {

										$bill_1     = $value->total_biaya;
										$billName_1 = $value->nama_tagihan;
									}
								} else {
									$bill_1 = 0;
									$billName_1 = NULL;
								}

								if ($getBillLabel_2->num_rows() == 1) {

									foreach ($getBillLabel_2->result() as $value) {

										$bill_2     = $value->total_biaya;
										$billName_2 = $value->nama_tagihan;
									}
								} else {
									$bill_2 = 0;
									$billName_2 = NULL;
								}

								if ($getBillLabel_3->num_rows() == 1) {

									foreach ($getBillLabel_3->result() as $value) {

										$bill_3     = $value->total_biaya;
										$billName_3 = $value->nama_tagihan;
									}
								} else {
									$bill_3 = 0;
									$billName_3 = NULL;
								}

								if ($getBillLabel_4->num_rows() == 1) {

									foreach ($getBillLabel_4->result() as $value) {

										$bill_4     = $value->total_biaya;
										$billName_4 = $value->nama_tagihan;
									}
								} else {
									$bill_4 = 0;
									$billName_4 = NULL;
								}

								if ($getBillLabel_5->num_rows() == 1) {

									foreach ($getBillLabel_5->result() as $value) {

										$bill_5     = $value->total_biaya;
										$billName_5 = $value->nama_tagihan;
									}
								} else {
									$bill_5 = 0;
									$billName_5 = NULL;
								}

								$bill_6 = 0;
								$bill_7 = 0;
								$bill_8 = 0;
								$bill_9 = 0;
								$bill_10 = 0;
								$billName_6 = NULL;
								$billName_7 = NULL;
								$billName_8 = NULL;
								$billName_9 = NULL;
								$billName_10 = NULL;
							} elseif ($billPerMonth == 6) {

								$getBillLabel_1  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_1), 1);
								$getBillLabel_2  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_2), 1);
								$getBillLabel_3  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_3), 1);
								$getBillLabel_4  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_4), 1);
								$getBillLabel_5  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_5), 1);
								$getBillLabel_6  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_6), 1);

								if ($getBillLabel_1->num_rows() == 1) {

									foreach ($getBillLabel_1->result() as $value) {

										$bill_1     = $value->total_biaya;
										$billName_1 = $value->nama_tagihan;
									}
								} else {
									$bill_1 = 0;
									$billName_1 = NULL;
								}

								if ($getBillLabel_2->num_rows() == 1) {

									foreach ($getBillLabel_2->result() as $value) {

										$bill_2     = $value->total_biaya;
										$billName_2 = $value->nama_tagihan;
									}
								} else {
									$bill_2 = 0;
									$billName_2 = NULL;
								}

								if ($getBillLabel_3->num_rows() == 1) {

									foreach ($getBillLabel_3->result() as $value) {

										$bill_3     = $value->total_biaya;
										$billName_3 = $value->nama_tagihan;
									}
								} else {
									$bill_3 = 0;
									$billName_3 = NULL;
								}

								if ($getBillLabel_4->num_rows() == 1) {

									foreach ($getBillLabel_4->result() as $value) {

										$bill_4     = $value->total_biaya;
										$billName_4 = $value->nama_tagihan;
									}
								} else {
									$bill_4 = 0;
									$billName_4 = NULL;
								}

								if ($getBillLabel_5->num_rows() == 1) {

									foreach ($getBillLabel_5->result() as $value) {

										$bill_5     = $value->total_biaya;
										$billName_5 = $value->nama_tagihan;
									}
								} else {
									$bill_5 = 0;
									$billName_5 = NULL;
								}

								if ($getBillLabel_6->num_rows() == 1) {

									foreach ($getBillLabel_6->result() as $value) {

										$bill_6     = $value->total_biaya;
										$billName_6 = $value->nama_tagihan;
									}
								} else {
									$bill_6 = 0;
									$billName_6 = NULL;
								}

								$bill_7 = 0;
								$bill_8 = 0;
								$bill_9 = 0;
								$bill_10 = 0;
								$billName_7 = NULL;
								$billName_8 = NULL;
								$billName_9 = NULL;
								$billName_10 = NULL;
							} elseif ($billPerMonth == 7) {

								$getBillLabel_1  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_1), 1);
								$getBillLabel_2  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_2), 1);
								$getBillLabel_3  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_3), 1);
								$getBillLabel_4  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_4), 1);
								$getBillLabel_5  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_5), 1);
								$getBillLabel_6  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_6), 1);
								$getBillLabel_7  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_7), 1);

								if ($getBillLabel_1->num_rows() == 1) {

									foreach ($getBillLabel_1->result() as $value) {

										$bill_1     = $value->total_biaya;
										$billName_1 = $value->nama_tagihan;
									}
								} else {
									$bill_1 = 0;
									$billName_1 = NULL;
								}

								if ($getBillLabel_2->num_rows() == 1) {

									foreach ($getBillLabel_2->result() as $value) {

										$bill_2     = $value->total_biaya;
										$billName_2 = $value->nama_tagihan;
									}
								} else {
									$bill_2 = 0;
									$billName_2 = NULL;
								}

								if ($getBillLabel_3->num_rows() == 1) {

									foreach ($getBillLabel_3->result() as $value) {

										$bill_3     = $value->total_biaya;
										$billName_3 = $value->nama_tagihan;
									}
								} else {
									$bill_3 = 0;
									$billName_3 = NULL;
								}

								if ($getBillLabel_4->num_rows() == 1) {

									foreach ($getBillLabel_4->result() as $value) {

										$bill_4     = $value->total_biaya;
										$billName_4 = $value->nama_tagihan;
									}
								} else {
									$bill_4 = 0;
									$billName_4 = NULL;
								}

								if ($getBillLabel_5->num_rows() == 1) {

									foreach ($getBillLabel_5->result() as $value) {

										$bill_5     = $value->total_biaya;
										$billName_5 = $value->nama_tagihan;
									}
								} else {
									$bill_5 = 0;
									$billName_5 = NULL;
								}

								if ($getBillLabel_6->num_rows() == 1) {

									foreach ($getBillLabel_6->result() as $value) {

										$bill_6     = $value->total_biaya;
										$billName_6 = $value->nama_tagihan;
									}
								} else {
									$bill_6 = 0;
									$billName_6 = NULL;
								}

								if ($getBillLabel_7->num_rows() == 1) {

									foreach ($getBillLabel_7->result() as $value) {

										$bill_7     = $value->total_biaya;
										$billName_7 = $value->nama_tagihan;
									}
								} else {
									$bill_7 = 0;
									$billName_7 = NULL;
								}

								$bill_8 = 0;
								$bill_9 = 0;
								$bill_10 = 0;
								$billName_8 = NULL;
								$billName_9 = NULL;
								$billName_10 = NULL;
							} elseif ($billPerMonth == 8) {

								$getBillLabel_1  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_1), 1);
								$getBillLabel_2  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_2), 1);
								$getBillLabel_3  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_3), 1);
								$getBillLabel_4  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_4), 1);
								$getBillLabel_5  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_5), 1);
								$getBillLabel_6  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_6), 1);
								$getBillLabel_7  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_7), 1);
								$getBillLabel_8  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_8), 1);

								if ($getBillLabel_1->num_rows() == 1) {

									foreach ($getBillLabel_1->result() as $value) {

										$bill_1     = $value->total_biaya;
										$billName_1 = $value->nama_tagihan;
									}
								} else {
									$bill_1 = 0;
									$billName_1 = NULL;
								}

								if ($getBillLabel_2->num_rows() == 1) {

									foreach ($getBillLabel_2->result() as $value) {

										$bill_2     = $value->total_biaya;
										$billName_2 = $value->nama_tagihan;
									}
								} else {
									$bill_2 = 0;
									$billName_2 = NULL;
								}

								if ($getBillLabel_3->num_rows() == 1) {

									foreach ($getBillLabel_3->result() as $value) {

										$bill_3     = $value->total_biaya;
										$billName_3 = $value->nama_tagihan;
									}
								} else {
									$bill_3 = 0;
									$billName_3 = NULL;
								}

								if ($getBillLabel_4->num_rows() == 1) {

									foreach ($getBillLabel_4->result() as $value) {

										$bill_4     = $value->total_biaya;
										$billName_4 = $value->nama_tagihan;
									}
								} else {
									$bill_4 = 0;
									$billName_4 = NULL;
								}

								if ($getBillLabel_5->num_rows() == 1) {

									foreach ($getBillLabel_5->result() as $value) {

										$bill_5     = $value->total_biaya;
										$billName_5 = $value->nama_tagihan;
									}
								} else {
									$bill_5 = 0;
									$billName_5 = NULL;
								}

								if ($getBillLabel_6->num_rows() == 1) {

									foreach ($getBillLabel_6->result() as $value) {

										$bill_6     = $value->total_biaya;
										$billName_6 = $value->nama_tagihan;
									}
								} else {
									$bill_6 = 0;
									$billName_6 = NULL;
								}

								if ($getBillLabel_7->num_rows() == 1) {

									foreach ($getBillLabel_7->result() as $value) {

										$bill_7     = $value->total_biaya;
										$billName_7 = $value->nama_tagihan;
									}
								} else {
									$bill_7 = 0;
									$billName_7 = NULL;
								}

								if ($getBillLabel_8->num_rows() == 1) {

									foreach ($getBillLabel_8->result() as $value) {

										$bill_8     = $value->total_biaya;
										$billName_8 = $value->nama_tagihan;
									}
								} else {
									$bill_8 = 0;
									$billName_8 = NULL;
								}

								$bill_9 = 0;
								$bill_10 = 0;
								$billName_9 = NULL;
								$billName_10 = NULL;
							} elseif ($billPerMonth == 9) {

								$getBillLabel_1  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_1), 1);
								$getBillLabel_2  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_2), 1);
								$getBillLabel_3  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_3), 1);
								$getBillLabel_4  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_4), 1);
								$getBillLabel_5  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_5), 1);
								$getBillLabel_6  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_6), 1);
								$getBillLabel_7  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_7), 1);
								$getBillLabel_8  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_8), 1);
								$getBillLabel_9  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_9), 1);

								if ($getBillLabel_1->num_rows() == 1) {

									foreach ($getBillLabel_1->result() as $value) {

										$bill_1     = $value->total_biaya;
										$billName_1 = $value->nama_tagihan;
									}
								} else {
									$bill_1 = 0;
									$billName_1 = NULL;
								}

								if ($getBillLabel_2->num_rows() == 1) {

									foreach ($getBillLabel_2->result() as $value) {

										$bill_2     = $value->total_biaya;
										$billName_2 = $value->nama_tagihan;
									}
								} else {
									$bill_2 = 0;
									$billName_2 = NULL;
								}

								if ($getBillLabel_3->num_rows() == 1) {

									foreach ($getBillLabel_3->result() as $value) {

										$bill_3     = $value->total_biaya;
										$billName_3 = $value->nama_tagihan;
									}
								} else {
									$bill_3 = 0;
									$billName_3 = NULL;
								}

								if ($getBillLabel_4->num_rows() == 1) {

									foreach ($getBillLabel_4->result() as $value) {

										$bill_4     = $value->total_biaya;
										$billName_4 = $value->nama_tagihan;
									}
								} else {
									$bill_4 = 0;
									$billName_4 = NULL;
								}

								if ($getBillLabel_5->num_rows() == 1) {

									foreach ($getBillLabel_5->result() as $value) {

										$bill_5     = $value->total_biaya;
										$billName_5 = $value->nama_tagihan;
									}
								} else {
									$bill_5 = 0;
									$billName_5 = NULL;
								}

								if ($getBillLabel_6->num_rows() == 1) {

									foreach ($getBillLabel_6->result() as $value) {

										$bill_6     = $value->total_biaya;
										$billName_6 = $value->nama_tagihan;
									}
								} else {
									$bill_6 = 0;
									$billName_6 = NULL;
								}

								if ($getBillLabel_7->num_rows() == 1) {

									foreach ($getBillLabel_7->result() as $value) {

										$bill_7     = $value->total_biaya;
										$billName_7 = $value->nama_tagihan;
									}
								} else {
									$bill_7 = 0;
									$billName_7 = NULL;
								}

								if ($getBillLabel_8->num_rows() == 1) {

									foreach ($getBillLabel_8->result() as $value) {

										$bill_8     = $value->total_biaya;
										$billName_8 = $value->nama_tagihan;
									}
								} else {
									$bill_8 = 0;
									$billName_8 = NULL;
								}

								if ($getBillLabel_9->num_rows() == 1) {

									foreach ($getBillLabel_9->result() as $value) {

										$bill_9     = $value->total_biaya;
										$billName_9 = $value->nama_tagihan;
									}
								} else {
									$bill_9 = 0;
									$billName_9 = NULL;
								}

								$bill_10 = 0;
								$billName_10 = NULL;
							} elseif ($billPerMonth == 10) {

								$getBillLabel_1  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_1), 1);
								$getBillLabel_2  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_2), 1);
								$getBillLabel_3  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_3), 1);
								$getBillLabel_4  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_4), 1);
								$getBillLabel_5  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_5), 1);
								$getBillLabel_6  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_6), 1);
								$getBillLabel_7  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_7), 1);
								$getBillLabel_8  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_8), 1);
								$getBillLabel_9  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_9), 1);
								$getBillLabel_10 = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_10), 1);

								if ($getBillLabel_1->num_rows() == 1) {

									foreach ($getBillLabel_1->result() as $value) {

										$bill_1     = $value->total_biaya;
										$billName_1 = $value->nama_tagihan;
									}
								} else {
									$bill_1 = 0;
									$billName_1 = NULL;
								}

								if ($getBillLabel_2->num_rows() == 1) {

									foreach ($getBillLabel_2->result() as $value) {

										$bill_2     = $value->total_biaya;
										$billName_2 = $value->nama_tagihan;
									}
								} else {
									$bill_2 = 0;
									$billName_2 = NULL;
								}

								if ($getBillLabel_3->num_rows() == 1) {

									foreach ($getBillLabel_3->result() as $value) {

										$bill_3     = $value->total_biaya;
										$billName_3 = $value->nama_tagihan;
									}
								} else {
									$bill_3 = 0;
									$billName_3 = NULL;
								}

								if ($getBillLabel_4->num_rows() == 1) {

									foreach ($getBillLabel_4->result() as $value) {

										$bill_4     = $value->total_biaya;
										$billName_4 = $value->nama_tagihan;
									}
								} else {
									$bill_4 = 0;
									$billName_4 = NULL;
								}

								if ($getBillLabel_5->num_rows() == 1) {

									foreach ($getBillLabel_5->result() as $value) {

										$bill_5     = $value->total_biaya;
										$billName_5 = $value->nama_tagihan;
									}
								} else {
									$bill_5 = 0;
									$billName_5 = NULL;
								}

								if ($getBillLabel_6->num_rows() == 1) {

									foreach ($getBillLabel_6->result() as $value) {

										$bill_6     = $value->total_biaya;
										$billName_6 = $value->nama_tagihan;
									}
								} else {
									$bill_6 = 0;
									$billName_6 = NULL;
								}

								if ($getBillLabel_7->num_rows() == 1) {

									foreach ($getBillLabel_7->result() as $value) {

										$bill_7     = $value->total_biaya;
										$billName_7 = $value->nama_tagihan;
									}
								} else {
									$bill_7 = 0;
									$billName_7 = NULL;
								}

								if ($getBillLabel_8->num_rows() == 1) {

									foreach ($getBillLabel_8->result() as $value) {

										$bill_8     = $value->total_biaya;
										$billName_8 = $value->nama_tagihan;
									}
								} else {
									$bill_8 = 0;
									$billName_8 = NULL;
								}

								if ($getBillLabel_9->num_rows() == 1) {

									foreach ($getBillLabel_9->result() as $value) {

										$bill_9     = $value->total_biaya;
										$billName_9 = $value->nama_tagihan;
									}
								} else {
									$bill_9 = 0;
									$billName_9 = NULL;
								}

								if ($getBillLabel_10->num_rows() == 1) {

									foreach ($getBillLabel_10->result() as $value) {

										$bill_10     = $value->total_biaya;
										$billName_10 = $value->nama_tagihan;
									}
								} else {
									$bill_10 = 0;
									$billName_10 = NULL;
								}
							} else {

								$getBillLabel_1  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_1), 1);
								$getBillLabel_2  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_2), 1);
								$getBillLabel_3  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_3), 1);
								$getBillLabel_4  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_4), 1);
								$getBillLabel_5  = $this->M_Main->_specific('tbl_label_tagihan', array('total_biaya', 'nama_tagihan'), array('kode_tagihan' => $cBilling_5), 1);

								if ($getBillLabel_1->num_rows() == 1) {

									foreach ($getBillLabel_1->result() as $value) {

										$bill_1     = $value->total_biaya;
										$billName_1 = $value->nama_tagihan;
									}
								} else {
									$bill_1 = 0;
									$billName_1 = NULL;
								}

								if ($getBillLabel_2->num_rows() == 1) {

									foreach ($getBillLabel_2->result() as $value) {

										$bill_2     = $value->total_biaya;
										$billName_2 = $value->nama_tagihan;
									}
								} else {
									$bill_2 = 0;
									$billName_2 = NULL;
								}

								if ($getBillLabel_3->num_rows() == 1) {

									foreach ($getBillLabel_3->result() as $value) {

										$bill_3     = $value->total_biaya;
										$billName_3 = $value->nama_tagihan;
									}
								} else {
									$bill_3 = 0;
									$billName_3 = NULL;
								}

								if ($getBillLabel_4->num_rows() == 1) {

									foreach ($getBillLabel_4->result() as $value) {

										$bill_4     = $value->total_biaya;
										$billName_4 = $value->nama_tagihan;
									}
								} else {
									$bill_4 = 0;
									$billName_4 = NULL;
								}

								if ($getBillLabel_5->num_rows() == 1) {

									foreach ($getBillLabel_5->result() as $value) {

										$bill_5     = $value->total_biaya;
										$billName_5 = $value->nama_tagihan;
									}
								} else {
									$bill_5 = 0;
									$billName_5 = NULL;
								}

								$bill_6 = 0;
								$bill_7 = 0;
								$bill_8 = 0;
								$bill_9 = 0;
								$bill_10 = 0;
								$billName_6 = NULL;
								$billName_7 = NULL;
								$billName_8 = NULL;
								$billName_9 = NULL;
								$billName_10 = NULL;
							}
						}

						if ($Form_1 == 'otomatis') {

							if ($studentID == 'Semua') {

								$getStudent = $this->M_Main->_specific('tbl_data_siswa', array('id_siswa', 'nis', 'id_pembayaran', 'nama_siswa'), array('kode_kelas' => $classCode, 'status_siswa' => 'Aktif'));
							} else {

								$getStudent = $this->M_Main->_specific('tbl_data_siswa', array('id_siswa', 'nis', 'id_pembayaran', 'nama_siswa'), array('kode_kelas' => $classCode, 'id_siswa' => $studentID, 'status_siswa' => 'Aktif'), 1);
							}

							if ($getStudent->num_rows() >= 1) {

								$getClass = $this->M_Main->_specific('tbl_data_kelas', array('nama_kelas', 'tahun_ajaran', 'jurusan', 'kode_kelas'), array('kode_kelas' => $classCode), 1);

								if ($getClass->num_rows() == 1) {

									foreach ($getClass->result() as $value) {

										$newClassName  = $value->nama_kelas;
										$newClassYear  = $value->tahun_ajaran;
										$newClassMajor = $value->jurusan;
										$newClassCode  = $value->kode_kelas;
									}
								} else {

									$newClassName  = NULL;
									$newClassYear  = NULL;
									$newClassMajor = NULL;
									$newClassCode  = $classCode;
								}

								foreach ($getStudent->result() as $value) {

									$newStudentID = $value->id_siswa;
									$studentNIS   = $value->nis;
									$paymentID    = $value->id_pembayaran;
									$studentName  = $value->nama_siswa;

									$newBill_1 = $this->_setZero($bill_1);
									$newBill_2 = $this->_setZero($bill_2);
									$newBill_3 = $this->_setZero($bill_3);
									$newBill_4 = $this->_setZero($bill_4);
									$newBill_5 = $this->_setZero($bill_5);
									$newBill_6 = $this->_setZero($bill_6);
									$newBill_7 = $this->_setZero($bill_7);
									$newBill_8 = $this->_setZero($bill_8);
									$newBill_9 = $this->_setZero($bill_9);
									$newBill_10 = $this->_setZero($bill_10);

									$CostTotal   = $newBill_1 + $newBill_2 + $newBill_3 + $newBill_4 + $newBill_5 + $newBill_6 + $newBill_7 + $newBill_8 + $newBill_9 + $newBill_10;
									$RestBilling = $CostTotal;
									$rawDate  	 = $dueDate . '-' . $Month . '-' . $Year;
									$date  	   	 = date('d-m-Y', strtotime($rawDate));
									$startMonth  = 0;

									for ($i = 1; $i <= $Loop; $i++) {

										$dueDateDay = date('d-m-Y', strtotime('+' . $startMonth++ . ' month', strtotime($date)));
										$sNumber 	= date('y', strtotime($dueDateDay)) . date('m', strtotime($dueDateDay));
										$plainText  = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0987654321"), 0, 24);
										$billCode   = date('M-y', strtotime($dueDateDay)) . '-' . $plainText;

										$checkCode = $this->M_Main->_specific('tbl_data_tagihan', 'kode_tagihan', array('kode_tagihan' => $billCode), 1)->num_rows();

										$newBillCode = $checkCode == 0 ? $billCode : $billCode . date('is');
										$newMonth 	 = dateind(date('m', strtotime($dueDateDay)));
										$newYear  	 = date('Y', strtotime($dueDateDay));

										$arrBills = array(
											'id_siswa'		  => $newStudentID,
											'nis'		  	  => $studentNIS,
											'id_pembayaran'	  => $paymentID,
											'nama_siswa'	  => $studentName,
											'nama_kelas'	  => $newClassName,
											'jurusan'		  => $newClassMajor,
											'tahun_ajaran'	  => $newClassYear,
											'kode_kelas'	  => $newClassCode,
											'kode_tagihan'	  => strtoupper($newBillCode),
											'bulan'			  => $newMonth,
											'tahun'			  => $newYear,
											'periode'		  => $billPeriod,
											'jatuh_tempo'	  => $dueDateDay,
											'kode_label_1'	  => $cBilling_1,
											'kode_label_2'	  => $cBilling_2,
											'kode_label_3'	  => $cBilling_3,
											'kode_label_4'	  => $cBilling_4,
											'kode_label_5'	  => $cBilling_5,
											'kode_label_6'	  => $cBilling_6,
											'kode_label_7'	  => $cBilling_7,
											'kode_label_8'	  => $cBilling_8,
											'kode_label_9'	  => $cBilling_9,
											'kode_label_10'	  => $cBilling_10,
											'tagihan_1'		  => $newBill_1,
											'tagihan_2'		  => $newBill_2,
											'tagihan_3'		  => $newBill_3,
											'tagihan_4'		  => $newBill_4,
											'tagihan_5'		  => $newBill_5,
											'tagihan_6'		  => $newBill_6,
											'tagihan_7'		  => $newBill_7,
											'tagihan_8'		  => $newBill_8,
											'tagihan_9'		  => $newBill_9,
											'tagihan_10'	  => $newBill_10,
											'nama_tagihan_1'  => $billName_1,
											'nama_tagihan_2'  => $billName_2,
											'nama_tagihan_3'  => $billName_3,
											'nama_tagihan_4'  => $billName_4,
											'nama_tagihan_5'  => $billName_5,
											'nama_tagihan_6'  => $billName_6,
											'nama_tagihan_7'  => $billName_7,
											'nama_tagihan_8'  => $billName_8,
											'nama_tagihan_9'  => $billName_9,
											'nama_tagihan_10' => $billName_10,
											'total_biaya'	  => $CostTotal,
											'sisa_tagihan'	  => $RestBilling,
											'no_urut'		  => $sNumber,
											'created_at'	  => $dateTime,
											'bulan_tahun'	  => $newMonth . ' ' . $newYear
										);

										$billTotal = $getStudent->num_rows() * $Loop;

										$inputBills = $this->M_Main->_add('tbl_data_tagihan', $arrBills);
									}
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses tambah data tagihan gagal');
								$this->session->set_flashdata('msgError_c', 'Gagal mendapatkan data siswa dengan kriteria yang dipilih');
								redirect('admin_panel/data_tagihan/add');
							}
						} else {

							$newStudentID = $studentID;

							$getStudent = $this->_getStudentDetail($studentID, 1);

							if ($getStudent != FALSE) {

								foreach ($getStudent->result() as $value) {

									$studentNIS = $value->nis;
								}
							}

							$newBill_1 = $this->_setZero($bill_1);
							$newBill_2 = $this->_setZero($bill_2);
							$newBill_3 = $this->_setZero($bill_3);
							$newBill_4 = $this->_setZero($bill_4);
							$newBill_5 = $this->_setZero($bill_5);
							$newBill_6 = $this->_setZero($bill_6);
							$newBill_7 = $this->_setZero($bill_7);
							$newBill_8 = $this->_setZero($bill_8);
							$newBill_9 = $this->_setZero($bill_9);
							$newBill_10 = $this->_setZero($bill_10);

							$CostTotal    = $newBill_1 + $newBill_2 + $newBill_3 + $newBill_4 + $newBill_5 + $newBill_6 + $newBill_7 + $newBill_8 + $newBill_9 + $newBill_10;
							$RestBilling  = $CostTotal;

							$rawDate   = $dueDate . '-' . $Month . '-' . $Year;
							$date  	    = date('d-m-Y', strtotime($rawDate));
							$startMonth = 1;

							for ($i = 1; $i <= $Loop; $i++) {

								$dueDateDay = date('d-m-Y', strtotime('+' . $startMonth++ . ' month', strtotime($date)));
								$sNumber 	= date('y', strtotime($dueDateDay)) . date('m', strtotime($dueDateDay));
								$plainText  = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0987654321"), 0, 24);
								$billCode   = date('M-y', strtotime($dueDateDay)) . '-' . $plainText;

								$checkCode = $this->M_Main->_specific('tbl_data_tagihan', 'kode_tagihan', array('kode_tagihan' => $billCode), 1)->num_rows();

								$newBillCode = $checkCode == 0 ? $billCode : $billCode . date('is');
								$newMonth 	 = dateind(date('m', strtotime($dueDateDay)));
								$newYear  	 = date('Y', strtotime($dueDateDay));

								$arrBills = array(
									'id_siswa'		  => $newStudentID,
									'nis'			  => $studentNIS,
									'id_pembayaran'	  => $paymentID,
									'nama_siswa'	  => $studentName,
									'kode_kelas'	  => $classCode,
									'kode_tagihan'	  => strtoupper($newBillCode),
									'bulan'			  => $newMonth,
									'tahun'			  => $newYear,
									'periode'		  => $billPeriod,
									'jatuh_tempo'	  => $dueDateDay,
									'kode_label_1'	  => $cBilling_1,
									'kode_label_2'	  => $cBilling_2,
									'kode_label_3'	  => $cBilling_3,
									'kode_label_4'	  => $cBilling_4,
									'kode_label_5'	  => $cBilling_5,
									'kode_label_6'	  => $cBilling_6,
									'kode_label_7'	  => $cBilling_7,
									'kode_label_8'	  => $cBilling_8,
									'kode_label_9'	  => $cBilling_9,
									'kode_label_10'	  => $cBilling_10,
									'tagihan_1'		  => $newBill_1,
									'tagihan_2'		  => $newBill_2,
									'tagihan_3'		  => $newBill_3,
									'tagihan_4'		  => $newBill_4,
									'tagihan_5'		  => $newBill_5,
									'tagihan_6'		  => $newBill_6,
									'tagihan_7'		  => $newBill_7,
									'tagihan_8'		  => $newBill_8,
									'tagihan_9'		  => $newBill_9,
									'tagihan_10'	  => $newBill_10,
									'nama_tagihan_1'  => $billName_1,
									'nama_tagihan_2'  => $billName_2,
									'nama_tagihan_3'  => $billName_3,
									'nama_tagihan_4'  => $billName_4,
									'nama_tagihan_5'  => $billName_5,
									'nama_tagihan_6'  => $billName_6,
									'nama_tagihan_7'  => $billName_7,
									'nama_tagihan_8'  => $billName_8,
									'nama_tagihan_9'  => $billName_9,
									'nama_tagihan_10' => $billName_10,
									'total_biaya'	  => $CostTotal,
									'sisa_tagihan'	  => $RestBilling,
									'no_urut'		  => $sNumber,
									'created_at'	  => $dateTime
								);

								$billTotal = $Loop;

								$inputBills = $this->M_Main->_add('tbl_data_tagihan', $arrBills);
							}
						}

						if ($inputBills == TRUE) {

							$Logs = array(
								'id' => "Kode [$classCode] ID [$studentID]",
								'nama_akun'	=> $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menambah data tagihan',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses tambah data tagihan berhasil');
							$this->session->set_flashdata('msgSuccess_c', $billTotal . ' data tagihan berhasil ditambahkan');
							redirect('admin_panel/data_tagihan/add');
						} else {

							$this->session->set_flashdata('msgError', 'Proses tambah data tagihan gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menambahkan data tagihan ke database');
							redirect('admin_panel/data_tagihan/add');
						}
					} else {

						$this->pageBillData_AB();
					}
				} else {

					redirect('admin_panel/data_tagihan');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillData_UB($Var, $Var_2)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('v_SName', 'Nama Siswa', 'required|min_length[3]|max_length[35]');
					$this->form_validation->set_rules('v_ClassCode', 'Kode Kelas', 'required|max_length[15]');
					$this->form_validation->set_rules('v_Month', 'Bulan', 'required|min_length[3]|max_length[15]');
					$this->form_validation->set_rules('v_Year', 'Tahun', 'trim|numeric|min_length[4]|max_length[4]');
					$this->form_validation->set_rules('v_BillingPeriod', 'Periode Tagihan', 'trim|min_length[9]|max_length[10]');
					$this->form_validation->set_rules('v_DueDate', 'Tanggal Jatuh Tempo', 'trim|required|max_length[12]');
					$this->form_validation->set_rules('FU_BillingTCode_1', 'Kode Label Tagihan 1', 'trim|required|max_length[16]');
					$this->form_validation->set_rules('FU_Billing_1', 'Biaya Tagihan 1', 'trim|numeric|required|min_length[3]|max_length[12]');
					$this->form_validation->set_rules('FU_BillingName_1', 'Nama Tagihan 1', 'required|max_length[128]');
					$this->form_validation->set_rules('FU_BillingTCode_2', 'Kode Label Tagihan 2', 'trim|max_length[16]');
					$this->form_validation->set_rules('FU_BillingTCode_3', 'Kode Label Tagihan 3', 'trim|max_length[16]');
					$this->form_validation->set_rules('FU_BillingTCode_4', 'Kode Label Tagihan 4', 'trim|max_length[16]');
					$this->form_validation->set_rules('FU_BillingTCode_5', 'Kode Label Tagihan 5', 'trim|max_length[16]');
					$this->form_validation->set_rules('FU_BillingTCode_6', 'Kode Label Tagihan 6', 'trim|max_length[16]');
					$this->form_validation->set_rules('FU_BillingTCode_7', 'Kode Label Tagihan 7', 'trim|max_length[16]');
					$this->form_validation->set_rules('FU_BillingTCode_8', 'Kode Label Tagihan 8', 'trim|max_length[16]');
					$this->form_validation->set_rules('FU_BillingTCode_9', 'Kode Label Tagihan 9', 'trim|max_length[16]');
					$this->form_validation->set_rules('FU_BillingTCode_10', 'Kode Label Tagihan 10', 'trim|max_length[16]');
					$this->form_validation->set_rules('FU_Billing_2', 'Biaya Tagihan 2', 'trim|numeric|max_length[12]');
					$this->form_validation->set_rules('FU_Billing_3', 'Biaya Tagihan 3', 'trim|numeric|max_length[12]');
					$this->form_validation->set_rules('FU_Billing_4', 'Biaya Tagihan 4', 'trim|numeric|max_length[12]');
					$this->form_validation->set_rules('FU_Billing_5', 'Biaya Tagihan 5', 'trim|numeric|max_length[12]');
					$this->form_validation->set_rules('FU_Billing_6', 'Biaya Tagihan 6', 'trim|numeric|max_length[12]');
					$this->form_validation->set_rules('FU_Billing_7', 'Biaya Tagihan 7', 'trim|numeric|max_length[12]');
					$this->form_validation->set_rules('FU_Billing_8', 'Biaya Tagihan 8', 'trim|numeric|max_length[12]');
					$this->form_validation->set_rules('FU_Billing_9', 'Biaya Tagihan 9', 'trim|numeric|max_length[12]');
					$this->form_validation->set_rules('FU_Billing_10', 'Biaya Tagihan 10', 'trim|numeric|max_length[12]');
					$this->form_validation->set_rules('FU_BillingName_2', 'Nama Tagihan 2', 'max_length[128]');
					$this->form_validation->set_rules('FU_BillingName_3', 'Nama Tagihan 3', 'max_length[128]');
					$this->form_validation->set_rules('FU_BillingName_4', 'Nama Tagihan 4', 'max_length[128]');
					$this->form_validation->set_rules('FU_BillingName_5', 'Nama Tagihan 5', 'max_length[128]');
					$this->form_validation->set_rules('FU_BillingName_6', 'Nama Tagihan 6', 'max_length[128]');
					$this->form_validation->set_rules('FU_BillingName_7', 'Nama Tagihan 7', 'max_length[128]');
					$this->form_validation->set_rules('FU_BillingName_8', 'Nama Tagihan 8', 'max_length[128]');
					$this->form_validation->set_rules('FU_BillingName_9', 'Nama Tagihan 9', 'max_length[128]');
					$this->form_validation->set_rules('FU_BillingName_10', 'Nama Tagihan 10', 'max_length[128]');
					$this->form_validation->set_rules('FI_BillingTCode_2', 'Kode Label Tagihan 2', 'trim|max_length[16]');
					$this->form_validation->set_rules('FI_BillingTCode_3', 'Kode Label Tagihan 3', 'trim|max_length[16]');
					$this->form_validation->set_rules('FI_BillingTCode_4', 'Kode Label Tagihan 4', 'trim|max_length[16]');
					$this->form_validation->set_rules('FI_BillingTCode_5', 'Kode Label Tagihan 5', 'trim|max_length[16]');
					$this->form_validation->set_rules('FI_BillingTCode_6', 'Kode Label Tagihan 6', 'trim|max_length[16]');
					$this->form_validation->set_rules('FI_BillingTCode_7', 'Kode Label Tagihan 7', 'trim|max_length[16]');
					$this->form_validation->set_rules('FI_BillingTCode_8', 'Kode Label Tagihan 8', 'trim|max_length[16]');
					$this->form_validation->set_rules('FI_BillingTCode_9', 'Kode Label Tagihan 9', 'trim|max_length[16]');
					$this->form_validation->set_rules('FI_BillingTCode_10', 'Kode Label Tagihan 10', 'trim|max_length[16]');

					if ($this->form_validation->run() == TRUE) {

						$dateTime 		 = date('Y-m-d H:i:s');
						$billID 		 = encryptor('decrypt', $this->security->xss_clean($this->input->post('form_1', TRUE)));
						$billCode	 = $this->security->xss_clean($this->input->post('form_2', TRUE));
						$studentName	 = $this->security->xss_clean($this->input->post('v_SName', TRUE));
						$Month			 = $this->security->xss_clean($this->input->post('v_Month', TRUE));
						$Year			 = $this->security->xss_clean($this->input->post('v_Year', TRUE));
						$billPeriod	     = $this->security->xss_clean($this->input->post('v_BillingPeriod', TRUE));
						$dueDate		 = $this->security->xss_clean($this->input->post('v_DueDate', TRUE));
						$billTCode_1	 = $this->security->xss_clean($this->input->post('FU_BillingTCode_1', TRUE));
						$bill_1		 = $this->security->xss_clean($this->input->post('FU_Billing_1', TRUE));
						$billName_1	 = $this->security->xss_clean($this->input->post('FU_BillingName_1', TRUE));
						$billTCode_2	 = $this->security->xss_clean($this->input->post('FU_BillingTCode_2', TRUE));
						$billTCode_3	 = $this->security->xss_clean($this->input->post('FU_BillingTCode_3', TRUE));
						$billTCode_4	 = $this->security->xss_clean($this->input->post('FU_BillingTCode_4', TRUE));
						$billTCode_5	 = $this->security->xss_clean($this->input->post('FU_BillingTCode_5', TRUE));
						$billTCode_6	 = $this->security->xss_clean($this->input->post('FU_BillingTCode_6', TRUE));
						$billTCode_7	 = $this->security->xss_clean($this->input->post('FU_BillingTCode_7', TRUE));
						$billTCode_8	 = $this->security->xss_clean($this->input->post('FU_BillingTCode_8', TRUE));
						$billTCode_9	 = $this->security->xss_clean($this->input->post('FU_BillingTCode_9', TRUE));
						$billTCode_10 = $this->security->xss_clean($this->input->post('FU_BillingTCode_10', TRUE));
						$bill_2		 = $this->security->xss_clean($this->input->post('FU_Billing_2', TRUE));
						$bill_3		 = $this->security->xss_clean($this->input->post('FU_Billing_3', TRUE));
						$bill_4		 = $this->security->xss_clean($this->input->post('FU_Billing_4', TRUE));
						$bill_5		 = $this->security->xss_clean($this->input->post('FU_Billing_5', TRUE));
						$bill_6		 = $this->security->xss_clean($this->input->post('FU_Billing_6', TRUE));
						$bill_7		 = $this->security->xss_clean($this->input->post('FU_Billing_7', TRUE));
						$bill_8		 = $this->security->xss_clean($this->input->post('FU_Billing_8', TRUE));
						$bill_9		 = $this->security->xss_clean($this->input->post('FU_Billing_9', TRUE));
						$bill_10		 = $this->security->xss_clean($this->input->post('FU_Billing_10', TRUE));
						$billName_2	 = $this->security->xss_clean($this->input->post('FU_BillingName_2', TRUE));
						$billName_3	 = $this->security->xss_clean($this->input->post('FU_BillingName_3', TRUE));
						$billName_4	 = $this->security->xss_clean($this->input->post('FU_BillingName_4', TRUE));
						$billName_5	 = $this->security->xss_clean($this->input->post('FU_BillingName_5', TRUE));
						$billName_6	 = $this->security->xss_clean($this->input->post('FU_BillingName_6', TRUE));
						$billName_7	 = $this->security->xss_clean($this->input->post('FU_BillingName_7', TRUE));
						$billName_8	 = $this->security->xss_clean($this->input->post('FU_BillingName_8', TRUE));
						$billName_9	 = $this->security->xss_clean($this->input->post('FU_BillingName_9', TRUE));
						$billName_10	 = $this->security->xss_clean($this->input->post('FU_BillingName_10', TRUE));
						$FI_BillingTCode_2  = $this->security->xss_clean($this->input->post('FI_BillingTCode_2', TRUE));
						$FI_BillingTCode_3  = $this->security->xss_clean($this->input->post('FI_BillingTCode_3', TRUE));
						$FI_BillingTCode_4  = $this->security->xss_clean($this->input->post('FI_BillingTCode_4', TRUE));
						$FI_BillingTCode_5  = $this->security->xss_clean($this->input->post('FI_BillingTCode_5', TRUE));
						$FI_BillingTCode_6  = $this->security->xss_clean($this->input->post('FI_BillingTCode_6', TRUE));
						$FI_BillingTCode_7  = $this->security->xss_clean($this->input->post('FI_BillingTCode_7', TRUE));
						$FI_BillingTCode_8  = $this->security->xss_clean($this->input->post('FI_BillingTCode_8', TRUE));
						$FI_BillingTCode_9  = $this->security->xss_clean($this->input->post('FI_BillingTCode_9', TRUE));
						$FI_BillingTCode_10 = $this->security->xss_clean($this->input->post('FI_BillingTCode_10', TRUE));

						$getBill = $this->M_Main->_specific('tbl_data_tagihan', array('kode_tagihan', 'jumlah_dibayar', 'status_tagihan', 'pembayaran_1', 'pembayaran_2', 'pembayaran_3', 'pembayaran_4', 'pembayaran_5', 'pembayaran_6'), array('id_tagihan' => $Var_2, 'kode_tagihan' => $billCode), 1);

						if ($getBill->num_rows() == 1) {

							$newBill_1  = $this->_setZero($bill_1);
							$newBill_2  = $this->_setZero($bill_2);
							$newBill_3  = $this->_setZero($bill_3);
							$newBill_4  = $this->_setZero($bill_4);
							$newBill_5  = $this->_setZero($bill_5);
							$newBill_6  = $this->_setZero($bill_6);
							$newBill_7  = $this->_setZero($bill_7);
							$newBill_8  = $this->_setZero($bill_8);
							$newBill_9  = $this->_setZero($bill_9);
							$newBill_10 = $this->_setZero($bill_10);

							foreach ($getBill->result() as $value) {

								$billCode      = $value->kode_tagihan;
								$AmmounPaid    = $value->jumlah_dibayar;
								$billStatus    = $value->status_tagihan;
								$paymentHis1   = $value->pembayaran_1;
								$paymentHis2   = $value->pembayaran_2;
								$paymentHis3   = $value->pembayaran_3;
								$paymentHis4   = $value->pembayaran_4;
								$paymentHis5   = $value->pembayaran_5;
								$paymentHis6   = $value->pembayaran_6;
							}

							if ($billStatus == 'Belum Lunas') {

								$CrPaymentTotal = $paymentHis1 + $paymentHis2 + $paymentHis3 + $paymentHis4 + $paymentHis5 + $paymentHis6;

								if ($FI_BillingTCode_2) {

									$getBillTag_2 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya', 'kode_tagihan'), array('kode_tagihan' => $FI_BillingTCode_2), 1);

									if ($getBillTag_2->num_rows() == 1) {

										foreach ($getBillTag_2->result() as $value) {

											$newBillName_2  = $value->nama_tagihan;
											$newBillCost_2  = $value->total_biaya;
											$newBillTCode_2 = $value->kode_tagihan;
										}
									} else {
										$newBillTCode_2 = NULL;
										$newBillName_2 = NULL;
										$newBillCost_2 = 0;
									}
								} else {
									$newBillTCode_2 = $billTCode_2;
									$newBillName_2 = $billName_2;
									$newBillCost_2 = $newBill_2;
								}

								if ($FI_BillingTCode_3) {

									$getBillTag_3 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya', 'kode_tagihan'), array('kode_tagihan' => $FI_BillingTCode_3), 1);

									if ($getBillTag_3->num_rows() == 1) {

										foreach ($getBillTag_3->result() as $value) {

											$newBillName_3  = $value->nama_tagihan;
											$newBillCost_3  = $value->total_biaya;
											$newBillTCode_3 = $value->kode_tagihan;
										}
									} else {
										$newBillTCode_3 = NULL;
										$newBillName_3 = NULL;
										$newBillCost_3 = 0;
									}
								} else {
									$newBillTCode_3 = $billTCode_3;
									$newBillName_3 = $billName_3;
									$newBillCost_3 = $newBill_3;
								}

								if ($FI_BillingTCode_4) {

									$getBillTag_4 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya', 'kode_tagihan'), array('kode_tagihan' => $FI_BillingTCode_4), 1);

									if ($getBillTag_4->num_rows() == 1) {

										foreach ($getBillTag_4->result() as $value) {

											$newBillName_4  = $value->nama_tagihan;
											$newBillCost_4  = $value->total_biaya;
											$newBillTCode_4 = $value->kode_tagihan;
										}
									} else {
										$newBillTCode_4 = NULL;
										$newBillName_4 = NULL;
										$newBillCost_4 = 0;
									}
								} else {
									$newBillTCode_4 = $billTCode_4;
									$newBillName_4 = $billName_4;
									$newBillCost_4 = $newBill_4;
								}

								if ($FI_BillingTCode_5) {

									$getBillTag_5 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya', 'kode_tagihan'), array('kode_tagihan' => $FI_BillingTCode_5), 1);

									if ($getBillTag_5->num_rows() == 1) {

										foreach ($getBillTag_5->result() as $value) {

											$newBillName_5  = $value->nama_tagihan;
											$newBillCost_5  = $value->total_biaya;
											$newBillTCode_5 = $value->kode_tagihan;
										}
									} else {
										$newBillTCode_5 = NULL;
										$newBillName_5 = NULL;
										$newBillCost_5 = 0;
									}
								} else {
									$newBillTCode_5 = $billTCode_5;
									$newBillName_5 = $billName_5;
									$newBillCost_5 = $newBill_5;
								}

								if ($FI_BillingTCode_6) {

									$getBillTag_6 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya', 'kode_tagihan'), array('kode_tagihan' => $FI_BillingTCode_6), 1);

									if ($getBillTag_6->num_rows() == 1) {

										foreach ($getBillTag_6->result() as $value) {

											$newBillName_6  = $value->nama_tagihan;
											$newBillCost_6  = $value->total_biaya;
											$newBillTCode_6 = $value->kode_tagihan;
										}
									} else {
										$newBillTCode_6 = NULL;
										$newBillName_6 = NULL;
										$newBillCost_6 = 0;
									}
								} else {
									$newBillTCode_6 = $billTCode_6;
									$newBillName_6 = $billName_6;
									$newBillCost_6 = $newBill_6;
								}

								if ($FI_BillingTCode_7) {

									$getBillTag_7 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya', 'kode_tagihan'), array('kode_tagihan' => $FI_BillingTCode_7), 1);

									if ($getBillTag_7->num_rows() == 1) {

										foreach ($getBillTag_7->result() as $value) {

											$newBillName_7  = $value->nama_tagihan;
											$newBillCost_7  = $value->total_biaya;
											$newBillTCode_7 = $value->kode_tagihan;
										}
									} else {
										$newBillTCode_7 = NULL;
										$newBillName_7 = NULL;
										$newBillCost_7 = 0;
									}
								} else {
									$newBillTCode_7 = $billTCode_7;
									$newBillName_7 = $billName_7;
									$newBillCost_7 = $newBill_7;
								}

								if ($FI_BillingTCode_8) {

									$getBillTag_8 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya', 'kode_tagihan'), array('kode_tagihan' => $FI_BillingTCode_8), 1);

									if ($getBillTag_8->num_rows() == 1) {

										foreach ($getBillTag_8->result() as $value) {

											$newBillName_8  = $value->nama_tagihan;
											$newBillCost_8  = $value->total_biaya;
											$newBillTCode_8 = $value->kode_tagihan;
										}
									} else {
										$newBillTCode_8 = NULL;
										$newBillName_8 = NULL;
										$newBillCost_8 = 0;
									}
								} else {
									$newBillTCode_8 = $billTCode_8;
									$newBillName_8 = $billName_8;
									$newBillCost_8 = $newBill_8;
								}

								if ($FI_BillingTCode_9) {

									$getBillTag_9 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya', 'kode_tagihan'), array('kode_tagihan' => $FI_BillingTCode_9), 1);

									if ($getBillTag_9->num_rows() == 1) {

										foreach ($getBillTag_9->result() as $value) {

											$newBillName_9  = $value->nama_tagihan;
											$newBillCost_9  = $value->total_biaya;
											$newBillTCode_9 = $value->kode_tagihan;
										}
									} else {
										$newBillTCode_9 = NULL;
										$newBillName_9 = NULL;
										$newBillCost_9 = 0;
									}
								} else {
									$newBillTCode_9 = $billTCode_9;
									$newBillName_9 = $billName_9;
									$newBillCost_9 = $newBill_9;
								}

								if ($FI_BillingTCode_10) {

									$getBillTag_10 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya', 'kode_tagihan'), array('kode_tagihan' => $FI_BillingTCode_10), 1);

									if ($getBillTag_10->num_rows() == 1) {

										foreach ($getBillTag_10->result() as $value) {

											$newBillName_10  = $value->nama_tagihan;
											$newBillCost_10  = $value->total_biaya;
											$newBillTCode_10 = $value->kode_tagihan;
										}
									} else {
										$newBillTCode_10 = NULL;
										$newBillName_10 = NULL;
										$newBillCost_10 = 0;
									}
								} else {
									$newBillTCode_10 = $billTCode_10;
									$newBillName_10 = $billName_10;
									$newBillCost_10 = $newBill_10;
								}

								$CostTotal = $newBill_1 + $newBillCost_2 + $newBillCost_3 + $newBillCost_4 + $newBillCost_5 + $newBillCost_6 + $newBillCost_7 + $newBillCost_8 + $newBillCost_9 + $newBillCost_10;

								$newAmmounPaid  = $this->_setZero($AmmounPaid);

								$RestBilling = $CostTotal - $newAmmounPaid;

								if ($CostTotal >= $CrPaymentTotal) {

									if ($CrPaymentTotal == $CostTotal) {

										$newBillStatus = 'Lunas';
									} else {
										$newBillStatus = 'Belum Lunas';
									}

									$arrBills = array(
										'nama_siswa'	  => $studentName,
										'bulan'			  => $Month,
										'tahun'			  => $Year,
										'periode'         => $billPeriod,
										'kode_label_1'	  => $billTCode_1,
										'kode_label_2'	  => $newBillTCode_2,
										'kode_label_3'	  => $newBillTCode_3,
										'kode_label_4'	  => $newBillTCode_4,
										'kode_label_5'	  => $newBillTCode_5,
										'kode_label_6'	  => $newBillTCode_6,
										'kode_label_7'	  => $newBillTCode_7,
										'kode_label_8'	  => $newBillTCode_8,
										'kode_label_9'	  => $newBillTCode_9,
										'kode_label_10'	  => $newBillTCode_10,
										'tagihan_1'		  => $newBill_1,
										'tagihan_2'		  => $newBillCost_2,
										'tagihan_3'		  => $newBillCost_3,
										'tagihan_4'		  => $newBillCost_4,
										'tagihan_5'		  => $newBillCost_5,
										'tagihan_6'		  => $newBillCost_6,
										'tagihan_7'		  => $newBillCost_7,
										'tagihan_8'		  => $newBillCost_8,
										'tagihan_9'		  => $newBillCost_9,
										'tagihan_10'      => $newBillCost_10,
										'nama_tagihan_1'  => $billName_1,
										'nama_tagihan_2'  => $newBillName_2,
										'nama_tagihan_3'  => $newBillName_3,
										'nama_tagihan_4'  => $newBillName_4,
										'nama_tagihan_5'  => $newBillName_5,
										'nama_tagihan_6'  => $newBillName_6,
										'nama_tagihan_7'  => $newBillName_7,
										'nama_tagihan_8'  => $newBillName_8,
										'nama_tagihan_9'  => $newBillName_9,
										'nama_tagihan_10' => $newBillName_10,
										'total_biaya'	  => $CostTotal,
										'sisa_tagihan'	  => $RestBilling,
										'jatuh_tempo'	  => $dueDate,
										'status_tagihan'  => $newBillStatus,
										'updated_at'	  => $dateTime
									);

									$updateBills = $this->M_Main->_update('tbl_data_tagihan', $arrBills, array('id_tagihan' => $Var_2, 'kode_tagihan' => $billCode));

									if ($updateBills == TRUE) {

										$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', 'id_data', array('kode_tagihan' => $billCode, 'metode_pembayaran' => 'Non-Tunai', 'status' => 'Menunggu Pembayaran'))->num_rows();

										if ($getPayment >= 1) {

											$arrPayments = array(
												'status' 			=> 'Dibatalkan',
												'alasan_pembatalan' => 'Pembayaran untuk invoice ini tidak valid, silahkan menerbitkan ulang invoice.',
												'waktu_pembatalan'	=> $dateTime,
												'akun_staff'		=> 'sistem',
												'nama_staff'		=> 'Sistem',
												'updated_at'		=> $dateTime
											);

											$this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('kode_tagihan' => $billCode, 'metode_pembayaran' => 'Non-Tunai', 'status' => 'Menunggu Pembayaran'));
										}

										$Logs = array(
											'id' => "Kode [$billCode]",
											'nama_akun' => $userName,
											'nama_lengkap' => $userFullName,
											'keterangan' => 'Berhasil memperbarui data tagihan',
											'waktu' => $dateTime,
											'ip_address' => $this->input->ip_address(),
											'status' => 'Berhasil'
										);

										$this->M_Main->_add('tbl_data_log', $Logs);

										$this->session->set_flashdata('msgSuccess', 'Proses ubah data tagihan berhasil');
										$this->session->set_flashdata('msgSuccess_c', 'Data tagihan berhasil diperbarui');
										redirect('admin_panel/data_tagihan/' . $Var . '/detail_tagihan/' . $Var_2);
									} else {

										$this->session->set_flashdata('msgError', 'Proses ubah data tagihan gagal');
										$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data tagihan dari database');
										redirect('admin_panel/data_tagihan/' . $Var . '/edit_tagihan/' . $Var_2);
									}
								} else {

									$this->session->set_flashdata('msgError', 'Proses ubah data tagihan gagal');
									$this->session->set_flashdata('msgError_c', 'Total biaya tagihan yang ditambahkan tidak sesuai dengan jumlah tagihan yang telah dibayar');
									redirect('admin_panel/data_tagihan/' . $Var . '/edit_tagihan/' . $Var_2);
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses ubah data tagihan gagal');
								$this->session->set_flashdata('msgError_c', 'Tagihan sudah berstatus lunas, tidak bisa diubah');
								redirect('admin_panel/data_tagihan/' . $Var . '/detail_tagihan/' . $Var_2);
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses ubah data tagihan gagal');
							$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
							redirect('admin_panel/data_tagihan/' . $Var . '/edit_tagihan/' . $Var_2);
						}
					} else {

						$this->pageBillData_UB($Var, $Var_2);
					}
				} else {

					redirect('admin_panel/data_tagihan/' . $Var . '/detail_tagihan/' . $Var_2);
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillData_BS()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('v_ClassCode', 'Nama Kelas', 'required');

					$dateTime  = date('Y-m-d H:i:s');
					$classCode = $this->security->xss_clean($this->input->post('v_ClassCode', TRUE));
					$studentID = $this->security->xss_clean($this->input->post('v_StudentID', TRUE));

					if ($this->form_validation->run() == TRUE) {

						if ($classCode == 'Semua Kelas') {

							$getBill = $this->M_Main->_specific('tbl_data_tagihan', array('id_tagihan', 'kode_label_1', 'kode_label_2', 'kode_label_3', 'kode_label_4', 'kode_label_5', 'kode_label_6', 'kode_label_7', 'kode_label_8', 'kode_label_9', 'kode_label_10', 'new_syn', 'invoice_pembayaran', 'jumlah_dibayar'), array('status_tagihan' => 'Belum Lunas'));
						} else {

							if ($studentID == 'Semua') {

								$getBill = $this->M_Main->_specific('tbl_data_tagihan', array('id_tagihan', 'kode_label_1', 'kode_label_2', 'kode_label_3', 'kode_label_4', 'kode_label_5', 'kode_label_6', 'kode_label_7', 'kode_label_8', 'kode_label_9', 'kode_label_10', 'new_syn', 'invoice_pembayaran', 'jumlah_dibayar'), array('status_tagihan' => 'Belum Lunas', 'kode_kelas' => $classCode));
							} else {

								$getBill = $this->M_Main->_specific('tbl_data_tagihan', array('id_tagihan', 'kode_label_1', 'kode_label_2', 'kode_label_3', 'kode_label_4', 'kode_label_5', 'kode_label_6', 'kode_label_7', 'kode_label_8', 'kode_label_9', 'kode_label_10', 'new_syn', 'invoice_pembayaran', 'jumlah_dibayar'), array('status_tagihan' => 'Belum Lunas', 'kode_kelas' => $classCode, 'id_siswa' => $studentID));
							}
						}

						if ($getBill->num_rows() >= 1) {

							foreach ($getBill->result() as $bill) {

								$LabelCode_1   = $bill->kode_label_1;
								$LabelCode_2   = $bill->kode_label_2;
								$LabelCode_3   = $bill->kode_label_3;
								$LabelCode_4   = $bill->kode_label_4;
								$LabelCode_5   = $bill->kode_label_5;
								$LabelCode_6   = $bill->kode_label_6;
								$LabelCode_7   = $bill->kode_label_7;
								$LabelCode_8   = $bill->kode_label_8;
								$LabelCode_9   = $bill->kode_label_9;
								$LabelCode_10  = $bill->kode_label_10;
								$LastSyn	   = $bill->new_syn;
								$billInvoice[] = $bill->invoice_pembayaran;

								$getBillTag_1 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_1), 1);

								if ($getBillTag_1->num_rows() == 1) {

									foreach ($getBillTag_1->result() as $value) {

										$billTName_1 = $value->nama_tagihan;
										$billTCost_1 = $value->total_biaya;
									}
								}

								if (!empty($LabelCode_2) or $LabelCode_2 != NULL) {

									$getBillTag_2 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_2), 1);

									if ($getBillTag_2->num_rows() == 1) {

										foreach ($getBillTag_2->result() as $value) {

											$billTName_2 = $value->nama_tagihan;
											$billTCost_2 = $value->total_biaya;
										}
									} else {
										$billTName_2 = NULL;
										$billTCost_2 = 0;
									}
								} else {
									$billTName_2 = NULL;
									$billTCost_2 = 0;
								}

								if (!empty($LabelCode_3) or $LabelCode_3 != NULL) {

									$getBillTag_3 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_3), 1);

									if ($getBillTag_3->num_rows() == 1) {

										foreach ($getBillTag_3->result() as $value) {

											$billTName_3 = $value->nama_tagihan;
											$billTCost_3 = $value->total_biaya;
										}
									} else {
										$billTName_3 = NULL;
										$billTCost_3 = 0;
									}
								} else {
									$billTName_3 = NULL;
									$billTCost_3 = 0;
								}

								if (!empty($LabelCode_4) or $LabelCode_4 != NULL) {

									$getBillTag_4 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_4), 1);

									if ($getBillTag_4->num_rows() == 1) {

										foreach ($getBillTag_4->result() as $value) {

											$billTName_4 = $value->nama_tagihan;
											$billTCost_4 = $value->total_biaya;
										}
									} else {
										$billTName_4 = NULL;
										$billTCost_4 = 0;
									}
								} else {
									$billTName_4 = NULL;
									$billTCost_4 = 0;
								}

								if (!empty($LabelCode_5) or $LabelCode_5 != NULL) {

									$getBillTag_5 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_5), 1);

									if ($getBillTag_5->num_rows() == 1) {

										foreach ($getBillTag_5->result() as $value) {

											$billTName_5 = $value->nama_tagihan;
											$billTCost_5 = $value->total_biaya;
										}
									} else {
										$billTName_5 = NULL;
										$billTCost_5 = 0;
									}
								} else {
									$billTName_5 = NULL;
									$billTCost_5 = 0;
								}

								if (!empty($LabelCode_6) or $LabelCode_6 != NULL) {

									$getBillTag_6 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_6), 1);

									if ($getBillTag_6->num_rows() == 1) {

										foreach ($getBillTag_6->result() as $value) {

											$billTName_6 = $value->nama_tagihan;
											$billTCost_6 = $value->total_biaya;
										}
									} else {
										$billTName_6 = NULL;
										$billTCost_6 = 0;
									}
								} else {
									$billTName_6 = NULL;
									$billTCost_6 = 0;
								}

								if (!empty($LabelCode_7) or $LabelCode_7 != NULL) {

									$getBillTag_7 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_7), 1);

									if ($getBillTag_7->num_rows() == 1) {

										foreach ($getBillTag_7->result() as $value) {

											$billTName_7 = $value->nama_tagihan;
											$billTCost_7 = $value->total_biaya;
										}
									} else {
										$billTName_7 = NULL;
										$billTCost_7 = 0;
									}
								} else {
									$billTName_7 = NULL;
									$billTCost_7 = 0;
								}

								if (!empty($LabelCode_8) or $LabelCode_8 != NULL) {

									$getBillTag_8 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_8), 1);

									if ($getBillTag_8->num_rows() == 1) {

										foreach ($getBillTag_8->result() as $value) {

											$billTName_8 = $value->nama_tagihan;
											$billTCost_8 = $value->total_biaya;
										}
									} else {
										$billTName_8 = NULL;
										$billTCost_8 = 0;
									}
								} else {
									$billTName_8 = NULL;
									$billTCost_8 = 0;
								}

								if (!empty($LabelCode_9) or $LabelCode_9 != NULL) {

									$getBillTag_9 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_9), 1);

									if ($getBillTag_9->num_rows() == 1) {

										foreach ($getBillTag_9->result() as $value) {

											$billTName_9 = $value->nama_tagihan;
											$billTCost_9 = $value->total_biaya;
										}
									} else {
										$billTName_9 = NULL;
										$billTCost_9 = 0;
									}
								} else {
									$billTName_9 = NULL;
									$billTCost_9 = 0;
								}

								if (!empty($LabelCode_10) or $LabelCode_10 != NULL) {

									$getBillTag_10 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_10), 1);

									if ($getBillTag_10->num_rows() == 1) {

										foreach ($getBillTag_10->result() as $value) {

											$billTName_10 = $value->nama_tagihan;
											$billTCost_10 = $value->total_biaya;
										}
									} else {
										$billTName_10 = NULL;
										$billTCost_10 = 0;
									}
								} else {
									$billTName_10 = NULL;
									$billTCost_10 = 0;
								}

								$billAmounPaid = $bill->jumlah_dibayar;
								$billTotalCost = $billTCost_1 + $billTCost_2 + $billTCost_3 + $billTCost_4 + $billTCost_5 + $billTCost_6 + $billTCost_7 + $billTCost_8 + $billTCost_9 + $billTCost_10;
								$billRest      = $billTotalCost - $billAmounPaid;

								$arrBills = array(
									'tagihan_1'		  => $billTCost_1,
									'tagihan_2'		  => $billTCost_2,
									'tagihan_3'		  => $billTCost_3,
									'tagihan_4'		  => $billTCost_4,
									'tagihan_5'		  => $billTCost_5,
									'tagihan_6'		  => $billTCost_6,
									'tagihan_7'		  => $billTCost_7,
									'tagihan_8'		  => $billTCost_8,
									'tagihan_9'		  => $billTCost_9,
									'tagihan_10'	  => $billTCost_10,
									'nama_tagihan_1'  => $billTName_1,
									'nama_tagihan_2'  => $billTName_2,
									'nama_tagihan_3'  => $billTName_3,
									'nama_tagihan_4'  => $billTName_4,
									'nama_tagihan_5'  => $billTName_5,
									'nama_tagihan_6'  => $billTName_6,
									'nama_tagihan_7'  => $billTName_7,
									'nama_tagihan_8'  => $billTName_8,
									'nama_tagihan_9'  => $billTName_9,
									'nama_tagihan_10' => $billTName_10,
									'total_biaya'	  => $billTotalCost,
									'sisa_tagihan'	  => $billRest,
									'new_syn'		  => $dateTime,
									'last_syn'		  => $LastSyn,
									'updated_at'	  => $dateTime
								);

								$updateBills = $this->M_Main->_updates('tbl_data_tagihan', $arrBills, 'id_tagihan', $bill->id_tagihan);
							}

							if ($updateBills == TRUE) {

								$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', 'id_data', array('metode_pembayaran' => 'Non-Tunai', 'status' => 'Menunggu Pembayaran'))->num_rows();

								if ($getPayment >= 1) {

									$arrPayments = array(
										'status' 			=> 'Dibatalkan',
										'alasan_pembatalan' => 'Pembayaran untuk invoice ini tidak valid, silahkan menerbitkan ulang invoice.',
										'waktu_pembatalan'	=> $dateTime,
										'akun_staff'		=> 'sistem',
										'nama_staff'		=> 'Sistem',
										'updated_at'		=> $dateTime
									);

									$this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('metode_pembayaran' => 'Non-Tunai', 'status' => 'Menunggu Pembayaran'));
								}

								$Logs = array(
									'id' => "Kode [$classCode] ID [$studentID]",
									'nama_akun' => $userName,
									'nama_lengkap' => $userFullName,
									'keterangan' => 'Berhasil melakukan singkronisasi data tagihan',
									'waktu' => $dateTime,
									'ip_address' => $this->input->ip_address(),
									'status' => 'Berhasil'
								);

								$this->M_Main->_add('tbl_data_log', $Logs);

								$this->session->set_flashdata('msgSuccess', 'Proses singkronisasi data tagihan berhasil');
								$this->session->set_flashdata('msgSuccess_c', $getBill->num_rows() . ' data tagihan berhasil disingkronisasi');
								redirect('admin_panel/data_tagihan/syn');
							} else {

								$this->session->set_flashdata('msgError', 'Proses singkronisasi data tagihan gagal');
								$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data tagihan dari database');
								redirect('admin_panel/data_tagihan/syn');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses singkronisasi data tagihan gagal');
							$this->session->set_flashdata('msgError_c', 'Tidak dapat menemukan data tagihan dengan kriteria yang dipilih');
							redirect('admin_panel/data_tagihan/syn');
						}
					} else {

						$this->pageBillData_BS();
					}
				} else {

					redirect('admin_panel/data_tagihan');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillData_BSPS($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$dateTime  = date('Y-m-d H:i:s');
					$studentID = $this->security->xss_clean($Var);

					$getBill = $this->M_Main->_specific('tbl_data_tagihan', array('id_pembayaran', 'id_tagihan', 'kode_label_1', 'kode_label_2', 'kode_label_3', 'kode_label_4', 'kode_label_5', 'kode_label_6', 'kode_label_7', 'kode_label_8', 'kode_label_9', 'kode_label_10', 'new_syn', 'invoice_pembayaran', 'jumlah_dibayar'), array('id_siswa' => $studentID, 'status_tagihan' => 'Belum Lunas'));

					if ($getBill->num_rows() >= 1) {

						foreach ($getBill->result() as $bill) {

							$paymentID     = $bill->id_pembayaran;
							$LabelCode_1   = $bill->kode_label_1;
							$LabelCode_2   = $bill->kode_label_2;
							$LabelCode_3   = $bill->kode_label_3;
							$LabelCode_4   = $bill->kode_label_4;
							$LabelCode_5   = $bill->kode_label_5;
							$LabelCode_6   = $bill->kode_label_6;
							$LabelCode_7   = $bill->kode_label_7;
							$LabelCode_8   = $bill->kode_label_8;
							$LabelCode_9   = $bill->kode_label_9;
							$LabelCode_10  = $bill->kode_label_10;
							$LastSyn	   = $bill->new_syn;
							$billInvoice[] = $bill->invoice_pembayaran;

							$getBillTag_1 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_1), 1);

							if ($getBillTag_1->num_rows() == 1) {

								foreach ($getBillTag_1->result() as $value) {

									$billTName_1 = $value->nama_tagihan;
									$billTCost_1 = $value->total_biaya;
								}
							}

							if (!empty($LabelCode_2) or $LabelCode_2 != NULL) {

								$getBillTag_2 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_2), 1);

								if ($getBillTag_2->num_rows() == 1) {

									foreach ($getBillTag_2->result() as $value) {

										$billTName_2 = $value->nama_tagihan;
										$billTCost_2 = $value->total_biaya;
									}
								} else {
									$billTName_2 = NULL;
									$billTCost_2 = 0;
								}
							} else {
								$billTName_2 = NULL;
								$billTCost_2 = 0;
							}

							if (!empty($LabelCode_3) or $LabelCode_3 != NULL) {

								$getBillTag_3 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_3), 1);

								if ($getBillTag_3->num_rows() == 1) {

									foreach ($getBillTag_3->result() as $value) {

										$billTName_3 = $value->nama_tagihan;
										$billTCost_3 = $value->total_biaya;
									}
								} else {
									$billTName_3 = NULL;
									$billTCost_3 = 0;
								}
							} else {
								$billTName_3 = NULL;
								$billTCost_3 = 0;
							}

							if (!empty($LabelCode_4) or $LabelCode_4 != NULL) {

								$getBillTag_4 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_4), 1);

								if ($getBillTag_4->num_rows() == 1) {

									foreach ($getBillTag_4->result() as $value) {

										$billTName_4 = $value->nama_tagihan;
										$billTCost_4 = $value->total_biaya;
									}
								} else {
									$billTName_4 = NULL;
									$billTCost_4 = 0;
								}
							} else {
								$billTName_4 = NULL;
								$billTCost_4 = 0;
							}

							if (!empty($LabelCode_5) or $LabelCode_5 != NULL) {

								$getBillTag_5 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_5), 1);

								if ($getBillTag_5->num_rows() == 1) {

									foreach ($getBillTag_5->result() as $value) {

										$billTName_5 = $value->nama_tagihan;
										$billTCost_5 = $value->total_biaya;
									}
								} else {
									$billTName_5 = NULL;
									$billTCost_5 = 0;
								}
							} else {
								$billTName_5 = NULL;
								$billTCost_5 = 0;
							}

							if (!empty($LabelCode_6) or $LabelCode_6 != NULL) {

								$getBillTag_6 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_6), 1);

								if ($getBillTag_6->num_rows() == 1) {

									foreach ($getBillTag_6->result() as $value) {

										$billTName_6 = $value->nama_tagihan;
										$billTCost_6 = $value->total_biaya;
									}
								} else {
									$billTName_6 = NULL;
									$billTCost_6 = 0;
								}
							} else {
								$billTName_6 = NULL;
								$billTCost_6 = 0;
							}

							if (!empty($LabelCode_7) or $LabelCode_7 != NULL) {

								$getBillTag_7 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_7), 1);

								if ($getBillTag_7->num_rows() == 1) {

									foreach ($getBillTag_7->result() as $value) {

										$billTName_7 = $value->nama_tagihan;
										$billTCost_7 = $value->total_biaya;
									}
								} else {
									$billTName_7 = NULL;
									$billTCost_7 = 0;
								}
							} else {
								$billTName_7 = NULL;
								$billTCost_7 = 0;
							}

							if (!empty($LabelCode_8) or $LabelCode_8 != NULL) {

								$getBillTag_8 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_8), 1);

								if ($getBillTag_8->num_rows() == 1) {

									foreach ($getBillTag_8->result() as $value) {

										$billTName_8 = $value->nama_tagihan;
										$billTCost_8 = $value->total_biaya;
									}
								} else {
									$billTName_8 = NULL;
									$billTCost_8 = 0;
								}
							} else {
								$billTName_8 = NULL;
								$billTCost_8 = 0;
							}

							if (!empty($LabelCode_9) or $LabelCode_9 != NULL) {

								$getBillTag_9 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_9), 1);

								if ($getBillTag_9->num_rows() == 1) {

									foreach ($getBillTag_9->result() as $value) {

										$billTName_9 = $value->nama_tagihan;
										$billTCost_9 = $value->total_biaya;
									}
								} else {
									$billTName_9 = NULL;
									$billTCost_9 = 0;
								}
							} else {
								$billTName_9 = NULL;
								$billTCost_9 = 0;
							}

							if (!empty($LabelCode_10) or $LabelCode_10 != NULL) {

								$getBillTag_10 = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $LabelCode_10), 1);

								if ($getBillTag_10->num_rows() == 1) {

									foreach ($getBillTag_10->result() as $value) {

										$billTName_10 = $value->nama_tagihan;
										$billTCost_10 = $value->total_biaya;
									}
								} else {
									$billTName_10 = NULL;
									$billTCost_10 = 0;
								}
							} else {
								$billTName_10 = NULL;
								$billTCost_10 = 0;
							}

							$billAmounPaid = $bill->jumlah_dibayar;
							$billTotalCost = $billTCost_1 + $billTCost_2 + $billTCost_3 + $billTCost_4 + $billTCost_5 + $billTCost_6 + $billTCost_7 + $billTCost_8 + $billTCost_9 + $billTCost_10;
							$billRest      = $billTotalCost - $billAmounPaid;

							$arrBills = array(
								'tagihan_1'		  => $billTCost_1,
								'tagihan_2'		  => $billTCost_2,
								'tagihan_3'		  => $billTCost_3,
								'tagihan_4'		  => $billTCost_4,
								'tagihan_5'		  => $billTCost_5,
								'tagihan_6'		  => $billTCost_6,
								'tagihan_7'		  => $billTCost_7,
								'tagihan_8'		  => $billTCost_8,
								'tagihan_9'		  => $billTCost_9,
								'tagihan_10'	  => $billTCost_10,
								'nama_tagihan_1'  => $billTName_1,
								'nama_tagihan_2'  => $billTName_2,
								'nama_tagihan_3'  => $billTName_3,
								'nama_tagihan_4'  => $billTName_4,
								'nama_tagihan_5'  => $billTName_5,
								'nama_tagihan_6'  => $billTName_6,
								'nama_tagihan_7'  => $billTName_7,
								'nama_tagihan_8'  => $billTName_8,
								'nama_tagihan_9'  => $billTName_9,
								'nama_tagihan_10' => $billTName_10,
								'total_biaya'	  => $billTotalCost,
								'sisa_tagihan'	  => $billRest,
								'new_syn'		  => $dateTime,
								'last_syn'		  => $LastSyn,
								'updated_at'	  => $dateTime
							);

							$updateBills = $this->M_Main->_updates('tbl_data_tagihan', $arrBills, 'id_tagihan', $bill->id_tagihan);
						}

						if ($updateBills == TRUE) {

							$getPayment = $this->M_Main->_specificOr('tbl_data_pembayaran', 'id_data', array('id_siswa' => $studentID, 'metode_pembayaran' => 'Non-Tunai', 'status' => 'Menunggu Pembayaran'))->num_rows();

							if ($getPayment >= 1) {

								$arrPayments = array(
									'status' 			=> 'Dibatalkan',
									'alasan_pembatalan' => 'Pembayaran untuk invoice ini tidak valid, silahkan menerbitkan ulang invoice.',
									'waktu_pembatalan'	=> $dateTime,
									'akun_staff'		=> 'sistem',
									'nama_staff'		=> 'Sistem',
									'updated_at'		=> $dateTime
								);

								$this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('id_siswa' => $studentID, 'metode_pembayaran' => 'Non-Tunai', 'status' => 'Menunggu Pembayaran'));
							}

							$Logs = array(
								'id' => "Kode [$paymentID]",
								'nama_akun' => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil melakukan singkronisasi data tagihan',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses singkronisasi data tagihan berhasil');
							$this->session->set_flashdata('msgSuccess_c', $getBill->num_rows() . ' data tagihan berhasil disingkronisasi');
							redirect('admin_panel/data_tagihan/' . $Var . '/list_tagihan');
						} else {

							$this->session->set_flashdata('msgError', 'Proses singkronisasi data tagihan gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data tagihan dari database');
							redirect('admin_panel/data_tagihan/' . $Var . '/list_tagihan');
						}
					} else {

						$this->session->set_flashdata('msgError', 'Proses singkronisasi data tagihan gagal');
						$this->session->set_flashdata('msgError_c', 'Tagihan belum lunas tidak ditemukan untuk siswa ini');
						redirect('admin_panel/data_tagihan/' . $Var . '/list_tagihan');
					}
				} else {

					redirect('admin_panel/data_tagihan/' . $Var . '/list_tagihan');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillData_DMB($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	   = $this->session->userdata('userID');
			$userName 	   = $this->session->userdata('userName');
			$userFullName  = $this->session->userdata('userFullName');
			$userRole 	   = $this->session->userdata('userRole');
			$checkResult   = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$dateTime = date('Y-m-d H:i:s');
					$billID   = $_POST['BillingID'];

					if (empty($billID)) {

						$this->session->set_flashdata('msgError', 'Proses hapus data tagihan gagal');
						$this->session->set_flashdata('msgError_c', 'Tidak ada data tagihan yang dipilih');
						redirect('admin_panel/data_tagihan/' . $Var . '/list_tagihan');
					} else {

						$deleteBills = $this->M_Main->_deletes('tbl_data_tagihan', 'id_tagihan', $billID);

						if ($deleteBills > 0) {

							$Logs = array(
								'id' => "Total [$deleteBills]",
								'nama_akun'	 => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus masal data tagihan',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus data tagihan berhasil');
							$this->session->set_flashdata('msgSuccess_c', $deleteBills . ' data tagihan berhasil dihapus');
							redirect('admin_panel/data_tagihan/' . $Var . '/list_tagihan');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus data tagihan gagal');
							$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan sistem, silahkan dicoba kembali');
							redirect('admin_panel/data_tagihan/' . $Var . '/list_tagihan');
						}
					}
				} else {

					redirect('admin_panel/data_tagihan/' . $Var . '/list_tagihan');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillData_DMB_VA()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	   = $this->session->userdata('userID');
			$userName 	   = $this->session->userdata('userName');
			$userFullName  = $this->session->userdata('userFullName');
			$userRole 	   = $this->session->userdata('userRole');
			$checkResult   = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$dateTime = date('Y-m-d H:i:s');
					$billID   = $_POST['BillID'];

					if (empty($billID)) {

						$this->session->set_flashdata('msgError', 'Proses hapus data tagihan gagal');
						$this->session->set_flashdata('msgError_c', 'Tidak ada data tagihan yang dipilih');
						redirect('admin_panel/data_tagihan/view/all');
					} else {

						$deleteBills = $this->M_Main->_deletes('tbl_data_tagihan', 'id_tagihan', $billID);

						if ($deleteBills > 0) {

							$Logs = array(
								'id' => "Total [$deleteBills]",
								'nama_akun'	=> $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus masal data tagihan',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus data tagihan berhasil');
							$this->session->set_flashdata('msgSuccess_c', $deleteBills . ' data tagihan berhasil dihapus');
							redirect('admin_panel/data_tagihan/view/all');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus data tagihan gagal');
							$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan sistem, silahkan dicoba kembali');
							redirect('admin_panel/data_tagihan/view/all');
						}
					}
				} else {

					redirect('admin_panel/data_tagihan/view/all');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillData_DSB($Var, $Var_2)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	   = $this->session->userdata('userID');
			$userName 	   = $this->session->userdata('userName');
			$userFullName  = $this->session->userdata('userFullName');
			$userRole 	   = $this->session->userdata('userRole');
			$checkResult   = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$dateTime = date('Y-m-d H:i:s');
					$billID   = encryptor('decrypt', $Var_2);

					$getBill = $this->M_Main->_specific('tbl_data_tagihan', 'kode_tagihan', array('id_tagihan' => $billID), 1);

					if ($getBill->num_rows() == 1) {

						foreach ($getBill->result() as $value) {

							$billCode = $value->kode_tagihan;
						}
					} else {

						$billCode = NULL;
					}

					$deleteBills = $this->M_Main->_delete('tbl_data_tagihan', array('id_tagihan' => $billID));

					if ($deleteBills == TRUE) {

						$Logs = array(
							'id' => "Kode [$billCode]",
							'nama_akun' => $userName,
							'nama_lengkap' => $userFullName,
							'keterangan' => 'Berhasil menghapus data tagihan',
							'waktu' => $dateTime,
							'ip_address' => $this->input->ip_address(),
							'status' => 'Berhasil'
						);

						$this->M_Main->_add('tbl_data_log', $Logs);

						$this->session->set_flashdata('msgSuccess', 'Proses hapus data tagihan berhasil');
						$this->session->set_flashdata('msgSuccess_c', '1 data tagihan berhasil dihapus');
						redirect('admin_panel/data_tagihan/' . $Var . '/list_tagihan');
					} else {

						$this->session->set_flashdata('msgError', 'Proses hapus data tagihan gagal');
						$this->session->set_flashdata('msgError_c', 'Gagal menghapus data tagihan dari database');
						redirect('admin_panel/data_tagihan/' . $Var . '/list_tagihan');
					}
				} else {

					redirect('admin_panel/data_tagihan/' . $Var . '/list_tagihan');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillData_DSB_VA($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	   = $this->session->userdata('userID');
			$userName 	   = $this->session->userdata('userName');
			$userFullName  = $this->session->userdata('userFullName');
			$userRole 	   = $this->session->userdata('userRole');
			$checkResult   = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$dateTime = date('Y-m-d H:i:s');
					$billID   = encryptor('decrypt', $Var);

					$getBill = $this->M_Main->_specifiic('tbl_data_tagihan', 'kode_tagihan', array('id_tagihan' => $billID), 1);

					if ($getBill->num_rows() == 1) {

						foreach ($getBill->result() as $value) {

							$billCode = $value->kode_tagihan;
						}
					} else {

						$billCode = NULL;
					}

					$deleteBills = $this->M_Main->_delete('tbl_data_tagihan', array('id_tagihan' => $billID));

					if ($deleteBills == TRUE) {

						$Logs = array(
							'id' => "Kode [$billCode]",
							'nama_akun'	=> $userName,
							'nama_lengkap' => $userFullName,
							'keterangan' => 'Berhasil menghapus data tagihan',
							'waktu' => $dateTime,
							'ip_address' => $this->input->ip_address(),
							'status' => 'Berhasil'
						);

						$this->M_Main->_add('tbl_data_log', $Logs);

						$this->session->set_flashdata('msgSuccess', 'Proses hapus data tagihan berhasil');
						$this->session->set_flashdata('msgSuccess_c', '1 data tagihan berhasil dihapus');
						redirect('admin_panel/data_tagihan/view/all');
					} else {

						$this->session->set_flashdata('msgError', 'Proses hapus data tagihan gagal');
						$this->session->set_flashdata('msgError_c', 'Gagal menghapus data tagihan dari database');
						redirect('admin_panel/data_tagihan/view/all');
					}
				} else {

					redirect('admin_panel/data_tagihan/view/all');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillData_DB($Var, $Var_2)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	   = $this->session->userdata('userID');
			$userName 	   = $this->session->userdata('userName');
			$userFullName  = $this->session->userdata('userFullName');
			$userRole 	   = $this->session->userdata('userRole');
			$checkResult   = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('form_2', '', 'trim|required|min_length[16]|max_length[64]');

					if ($this->form_validation->run() == TRUE) {

						$dateTime    = date('Y-m-d H:i:s');
						$billID      = $this->security->xss_clean($this->input->post('form_1'));
						$billCode    = $this->security->xss_clean($this->input->post('form_2'));
						$newBillID   = encryptor('decrypt', $billID);
						$newBillCode = encryptor('decrypt', $billCode);

						$deleteBills = $this->M_Main->_delete('tbl_data_tagihan', array('id_tagihan' => $newBillID, 'kode_tagihan' => $newBillCode));

						if ($deleteBills == TRUE) {

							$Logs = array(
								'id' => "Kode [$newBillCode]",
								'nama_akun' => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus data tagihan',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus data tagihan berhasil');
							$this->session->set_flashdata('msgSuccess_c', '1 data tagihan berhasil dihapus');
							redirect('admin_panel/data_tagihan/' . $Var . '/list_tagihan');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus data tagihan gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus data tagihan dari database');
							redirect('admin_panel/data_tagihan/' . $Var . '/detail_tagihan/' . $Var_2);
						}
					} else {

						redirect('admin_panel/data_tagihan/' . $Var . '/detail_tagihan/' . $Var_2);
					}
				} else {

					redirect('admin_panel/data_tagihan/' . $Var . '/detail_tagihan/' . $Var_2);
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillData_ID()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					if (!empty($_FILES['file_impor']['name'])) {

						$Path_File = 'media/upload/admin/documents/';
						$dateTime  = date('Y-m-d H:i:s');

						$config['upload_path']   = $Path_File;
						$config['file_name']     = 'IMPOR-BDATA-' . date('Y-m-d-H-i-s');
						$config['allowed_types'] = 'xlsx|xls';
						$config['max_size']      = 10000;

						$this->load->library('upload', $config);
						$this->upload->initialize($config);

						if (!$this->upload->do_upload('file_impor')) {

							$error = array('error' => $this->upload->display_errors());
						} else {

							$data = array('upload_data' => $this->upload->data());
						}

						if (empty($error)) {

							if (!empty($data['upload_data']['file_name'])) {

								$import_xls_file = $config['file_name'] . $this->upload->data('file_ext');
							} else {

								$import_xls_file = $config['file_name'] . $this->upload->data('file_ext');
							}

							$inputFileName = $Path_File . $import_xls_file;

							try {

								$inputFileType = PHPExcel_IOFactory::identify($inputFileName);
								$objReader = PHPExcel_IOFactory::createReader($inputFileType);
								$objPHPExcel = $objReader->load($inputFileName);
								$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
								$flag = true;
								$i = 0;

								foreach ($allDataInSheet as $value) {

									if ($flag) {

										$flag = false;
										continue;
									}

									$insertData[$i]['id_siswa'] 		= $value['B'];
									$insertData[$i]['id_pembayaran'] = $value['C'];
									$insertData[$i]['nama_siswa'] 	= $value['D'];
									$insertData[$i]['kode_kelas'] 	= $value['E'];
									$insertData[$i]['bulan'] 		= $value['F'];
									$insertData[$i]['tahun'] 		= $value['G'];
									$insertData[$i]['periode'] 		= $value['H'];
									$insertData[$i]['jatuh_tempo']	= $value['I'];
									$insertData[$i]['tagihan_1'] 	= $value['J'];
									$insertData[$i]['tagihan_2'] 	= $value['K'];
									$insertData[$i]['tagihan_3'] 	= $value['L'];
									$insertData[$i]['tagihan_4'] 	= $value['M'];
									$insertData[$i]['tagihan_5'] 	= $value['N'];
									$insertData[$i]['tagihan_6'] 	= $value['O'];
									$insertData[$i]['tagihan_7'] 	= $value['P'];
									$insertData[$i]['tagihan_8'] 	= $value['Q'];
									$insertData[$i]['tagihan_9'] 	= $value['R'];
									$insertData[$i]['tagihan_10'] 	= $value['S'];
									$insertData[$i]['id_tagihan']	= $value['T'];

									$Value1[]  =  $value['J'];
									$Value2[]  =  $value['K'];
									$Value3[]  =  $value['L'];
									$Value4[]  =  $value['M'];
									$Value5[]  =  $value['N'];
									$Value6[]  =  $value['O'];
									$Value7[]  =  $value['P'];
									$Value8[]  =  $value['Q'];
									$Value9[]  =  $value['R'];
									$Value10[] =  $value['S'];

									if ($value['J'] != NULL) {

										$getBillLabel_1 = $this->M_Main->_specificIn('tbl_label_tagihan', 'kode_tagihan', $Value1, array('total_biaya', 'nama_tagihan'));

										if ($getBillLabel_1->num_rows() >= 1) {

											foreach ($getBillLabel_1->result() as $Label) {

												$bill1 = $Label->total_biaya;
												$billName_1 = $Label->nama_tagihan;
											}
										}
									} else {
										$bill1 = 0;
										$billName_1 = '';
									}

									if ($value['K'] != NULL) {

										$getBillLabel_2 = $this->M_Main->_specificIn('tbl_label_tagihan', 'kode_tagihan', $Value2, array('total_biaya', 'nama_tagihan'));

										if ($getBillLabel_2->num_rows() >= 1) {

											foreach ($getBillLabel_2->result() as $Label) {

												$bill2 = $Label->total_biaya;
												$billName_2 = $Label->nama_tagihan;
											}
										}
									} else {
										$bill2 = 0;
										$billName_2 = '';
									}

									if ($value['L'] != NULL) {

										$getBillLabel_3 = $this->M_Main->_specificIn('tbl_label_tagihan', 'kode_tagihan', $Value3, array('total_biaya', 'nama_tagihan'));

										if ($getBillLabel_3->num_rows() >= 1) {

											foreach ($getBillLabel_3->result() as $Label) {

												$bill3 = $Label->total_biaya;
												$billName_3 = $Label->nama_tagihan;
											}
										}
									} else {
										$bill3 = 0;
										$billName_3 = '';
									}

									if ($value['M'] != NULL) {

										$getBillLabel_4 = $this->M_Main->_specificIn('tbl_label_tagihan', 'kode_tagihan', $Value4, array('total_biaya', 'nama_tagihan'));

										if ($getBillLabel_4->num_rows() >= 1) {

											foreach ($getBillLabel_4->result() as $Label) {

												$bill4 = $Label->total_biaya;
												$billName_4 = $Label->nama_tagihan;
											}
										}
									} else {
										$bill4 = 0;
										$billName_4 = '';
									}

									if ($value['N'] != NULL) {

										$getBillLabel_5 = $this->M_Main->_specificIn('tbl_label_tagihan', 'kode_tagihan', $Value5, array('total_biaya', 'nama_tagihan'));

										if ($getBillLabel_5->num_rows() >= 1) {

											foreach ($getBillLabel_5->result() as $Label) {

												$bill5 = $Label->total_biaya;
												$billName_5 = $Label->nama_tagihan;
											}
										}
									} else {
										$bill5 = 0;
										$billName_5 = '';
									}

									if ($value['O'] != NULL) {

										$getBillLabel_6 = $this->M_Main->_specificIn('tbl_label_tagihan', 'kode_tagihan', $Value6, array('total_biaya', 'nama_tagihan'));

										if ($getBillLabel_6->num_rows() >= 1) {

											foreach ($getBillLabel_6->result() as $Label) {

												$bill6 = $Label->total_biaya;
												$billName_6 = $Label->nama_tagihan;
											}
										}
									} else {
										$bill6 = 0;
										$billName_6 = '';
									}

									if ($value['P'] != NULL) {

										$getBillLabel_7 = $this->M_Main->_specificIn('tbl_label_tagihan', 'kode_tagihan', $Value7, array('total_biaya', 'nama_tagihan'));

										if ($getBillLabel_7->num_rows() >= 1) {

											foreach ($getBillLabel_7->result() as $Label) {

												$bill7 = $Label->total_biaya;
												$billName_7 = $Label->nama_tagihan;
											}
										}
									} else {
										$bill7 = 0;
										$billName_7 = '';
									}

									if ($value['Q'] != NULL) {

										$getBillLabel_8 = $this->M_Main->_specificIn('tbl_label_tagihan', 'kode_tagihan', $Value8, array('total_biaya', 'nama_tagihan'));

										if ($getBillLabel_8->num_rows() >= 1) {

											foreach ($getBillLabel_8->result() as $Label) {

												$bill8 = $Label->total_biaya;
												$billName_8 = $Label->nama_tagihan;
											}
										}
									} else {
										$bill8 = 0;
										$billName_8 = '';
									}

									if ($value['R'] != NULL) {

										$getBillLabel_9 = $this->M_Main->_specificIn('tbl_label_tagihan', 'kode_tagihan', $Value9, array('total_biaya', 'nama_tagihan'));

										if ($getBillLabel_9->num_rows() >= 1) {

											foreach ($getBillLabel_9->result() as $Label) {

												$bill9 = $Label->total_biaya;
												$billName_9 = $Label->nama_tagihan;
											}
										}
									} else {
										$bill9 = 0;
										$billName_9 = '';
									}

									if ($value['S'] != NULL) {

										$getBillLabel_10 = $this->M_Main->_specificIn('tbl_label_tagihan', 'kode_tagihan', $Value10, array('total_biaya', 'nama_tagihan'));

										if ($getBillLabel_10->num_rows() >= 1) {

											foreach ($getBillLabel_10->result() as $Label) {

												$bill10 = $Label->total_biaya;
												$billName_10 = $Label->nama_tagihan;
											}
										}
									} else {
										$bill10 = 0;
										$billName_10 = '';
									}

									$billPerMonth = $this->_getSystem('jumlah_tagihan_perbulan');

									if ($billPerMonth == 1) {

										$newBill_1 = $bill1;
										$newBillName_1 = $billName_1;
										$Total_Biaya = $bill1;

										$newBill_2 = 0;
										$newBillName_2 = NULL;
										$newBill_3 = 0;
										$newBillName_3 = NULL;
										$newBill_4 = 0;
										$newBillName_4 = NULL;
										$newBill_5 = 0;
										$newBillName_5 = NULL;
										$newBill_6 = 0;
										$newBillName_6 = NULL;
										$newBill_7 = 0;
										$newBillName_7 = NULL;
										$newBill_8 = 0;
										$newBillName_8 = NULL;
										$newBill_9 = 0;
										$newBillName_9 = NULL;
										$newBill_10 = 0;
										$newBillName_10 = NULL;
									} elseif ($billPerMonth == 2) {

										$newBill_1 = $bill1;
										$newBillName_1 = $billName_1;
										$newBill_2 = $bill2;
										$newBillName_2 = $billName_2;
										$Total_Biaya = $bill1 + $bill2;

										$newBill_3 = 0;
										$newBillName_3 = NULL;
										$newBill_4 = 0;
										$newBillName_4 = NULL;
										$newBill_5 = 0;
										$newBillName_5 = NULL;
										$newBill_6 = 0;
										$newBillName_6 = NULL;
										$newBill_7 = 0;
										$newBillName_7 = NULL;
										$newBill_8 = 0;
										$newBillName_8 = NULL;
										$newBill_9 = 0;
										$newBillName_9 = NULL;
										$newBill_10 = 0;
										$newBillName_10 = NULL;
									} elseif ($billPerMonth == 3) {

										$newBill_1 = $bill1;
										$newBillName_1 = $billName_1;
										$newBill_2 = $bill2;
										$newBillName_2 = $billName_2;
										$newBill_3 = $bill3;
										$newBillName_3 = $billName_3;
										$Total_Biaya = $bill1 + $bill2 + $bill3;

										$newBill_4 = 0;
										$newBillName_4 = NULL;
										$newBill_5 = 0;
										$newBillName_5 = NULL;
										$newBill_6 = 0;
										$newBillName_6 = NULL;
										$newBill_7 = 0;
										$newBillName_7 = NULL;
										$newBill_8 = 0;
										$newBillName_8 = NULL;
										$newBill_9 = 0;
										$newBillName_9 = NULL;
										$newBill_10 = 0;
										$newBillName_10 = NULL;
									} elseif ($billPerMonth == 4) {

										$newBill_1 = $bill1;
										$newBillName_1 = $billName_1;
										$newBill_2 = $bill2;
										$newBillName_2 = $billName_2;
										$newBill_3 = $bill3;
										$newBillName_3 = $billName_3;
										$newBill_4 = $bill4;
										$newBillName_4 = $billName_4;
										$Total_Biaya = $bill1 + $bill2 + $bill3 + $bill4;

										$newBill_5 = 0;
										$newBillName_5 = NULL;
										$newBill_6 = 0;
										$newBillName_6 = NULL;
										$newBill_7 = 0;
										$newBillName_7 = NULL;
										$newBill_8 = 0;
										$newBillName_8 = NULL;
										$newBill_9 = 0;
										$newBillName_9 = NULL;
										$newBill_10 = 0;
										$newBillName_10 = NULL;
									} elseif ($billPerMonth == 5) {

										$newBill_1 = $bill1;
										$newBillName_1 = $billName_1;
										$newBill_2 = $bill2;
										$newBillName_2 = $billName_2;
										$newBill_3 = $bill3;
										$newBillName_3 = $billName_3;
										$newBill_4 = $bill4;
										$newBillName_4 = $billName_4;
										$newBill_5 = $bill5;
										$newBillName_5 = $billName_5;
										$Total_Biaya = $bill1 + $bill2 + $bill3 + $bill4 + $bill5;

										$newBill_6 = 0;
										$newBillName_6 = NULL;
										$newBill_7 = 0;
										$newBillName_7 = NULL;
										$newBill_8 = 0;
										$newBillName_8 = NULL;
										$newBill_9 = 0;
										$newBillName_9 = NULL;
										$newBill_10 = 0;
										$newBillName_10 = NULL;
									} elseif ($billPerMonth == 6) {

										$newBill_1 = $bill1;
										$newBillName_1 = $billName_1;
										$newBill_2 = $bill2;
										$newBillName_2 = $billName_2;
										$newBill_3 = $bill3;
										$newBillName_3 = $billName_3;
										$newBill_4 = $bill4;
										$newBillName_4 = $billName_4;
										$newBill_5 = $bill5;
										$newBillName_5 = $billName_5;
										$newBill_6 = $bill6;
										$newBillName_6 = $billName_6;
										$Total_Biaya = $bill1 + $bill2 + $bill3 + $bill4 + $bill5 + $bill6;

										$newBill_7 = 0;
										$newBillName_7 = NULL;
										$newBill_8 = 0;
										$newBillName_8 = NULL;
										$newBill_9 = 0;
										$newBillName_9 = NULL;
										$newBill_10 = 0;
										$newBillName_10 = NULL;
									} elseif ($billPerMonth == 7) {

										$newBill_1 = $bill1;
										$newBillName_1 = $billName_1;
										$newBill_2 = $bill2;
										$newBillName_2 = $billName_2;
										$newBill_3 = $bill3;
										$newBillName_3 = $billName_3;
										$newBill_4 = $bill4;
										$newBillName_4 = $billName_4;
										$newBill_5 = $bill5;
										$newBillName_5 = $billName_5;
										$newBill_6 = $bill6;
										$newBillName_6 = $billName_6;
										$newBill_7 = $bill7;
										$newBillName_7 = $billName_7;
										$Total_Biaya = $bill1 + $bill2 + $bill3 + $bill4 + $bill5 + $bill6 + $bill7;

										$newBill_8 = 0;
										$newBillName_8 = NULL;
										$newBill_9 = 0;
										$newBillName_9 = NULL;
										$newBill_10 = 0;
										$newBillName_10 = NULL;
									} elseif ($billPerMonth == 8) {

										$newBill_1 = $bill1;
										$newBillName_1 = $billName_1;
										$newBill_2 = $bill2;
										$newBillName_2 = $billName_2;
										$newBill_3 = $bill3;
										$newBillName_3 = $billName_3;
										$newBill_4 = $bill4;
										$newBillName_4 = $billName_4;
										$newBill_5 = $bill5;
										$newBillName_5 = $billName_5;
										$newBill_6 = $bill6;
										$newBillName_6 = $billName_6;
										$newBill_7 = $bill7;
										$newBillName_7 = $billName_7;
										$newBill_8 = $bill8;
										$newBillName_8 = $billName_8;
										$Total_Biaya = $bill1 + $bill2 + $bill3 + $bill4 + $bill5 + $bill6 + $bill7 + $bill8;

										$newBill_9 = 0;
										$newBillName_9 = NULL;
										$newBill_10 = 0;
										$newBillName_10 = NULL;
									} elseif ($billPerMonth == 9) {

										$newBill_1 = $bill1;
										$newBillName_1 = $billName_1;
										$newBill_2 = $bill2;
										$newBillName_2 = $billName_2;
										$newBill_3 = $bill3;
										$newBillName_3 = $billName_3;
										$newBill_4 = $bill4;
										$newBillName_4 = $billName_4;
										$newBill_5 = $bill5;
										$newBillName_5 = $billName_5;
										$newBill_6 = $bill6;
										$newBillName_6 = $billName_6;
										$newBill_7 = $bill7;
										$newBillName_7 = $billName_7;
										$newBill_8 = $bill8;
										$newBillName_8 = $billName_8;
										$newBill_9 = $bill9;
										$newBillName_9 = $billName_9;
										$Total_Biaya = $bill1 + $bill2 + $bill3 + $bill4 + $bill5 + $bill6 + $bill7 + $bill8 + $bill9;

										$newBill_10 = 0;
										$newBillName_10 = NULL;
									} elseif ($billPerMonth == 10) {

										$newBill_1 = $bill1;
										$newBillName_1 = $billName_1;
										$newBill_2 = $bill2;
										$newBillName_2 = $billName_2;
										$newBill_3 = $bill3;
										$newBillName_3 = $billName_3;
										$newBill_4 = $bill4;
										$newBillName_4 = $billName_4;
										$newBill_5 = $bill5;
										$newBillName_5 = $billName_5;
										$newBill_6 = $bill6;
										$newBillName_6 = $billName_6;
										$newBill_7 = $bill7;
										$newBillName_7 = $billName_7;
										$newBill_8 = $bill8;
										$newBillName_8 = $billName_8;
										$newBill_9 = $bill9;
										$newBillName_9 = $billName_9;
										$newBill_10 = $bill10;
										$newBillName_10 = $billName_10;
										$Total_Biaya = $bill1 + $bill2 + $bill3 + $bill4 + $bill5 + $bill6 + $bill7 + $bill8 + $bill9 + $bill10;
									} else {

										$newBill_1 = $bill1;
										$newBillName_1 = $billName_1;
										$newBill_2 = $bill2;
										$newBillName_2 = $billName_2;
										$newBill_3 = $bill3;
										$newBillName_3 = $billName_3;
										$newBill_4 = $bill4;
										$newBillName_4 = $billName_4;
										$newBill_5 = $bill5;
										$newBillName_5 = $billName_5;
										$newBill_6 = $bill6;
										$newBillName_6 = $billName_6;
										$newBill_7 = $bill7;
										$newBillName_7 = $billName_7;
										$newBill_8 = $bill8;
										$newBillName_8 = $billName_8;
										$newBill_9 = $bill9;
										$newBillName_9 = $billName_9;
										$newBill_10 = $bill10;
										$newBillName_10 = $billName_10;
										$Total_Biaya = $bill1 + $bill2 + $bill3 + $bill4 + $bill5 + $bill6 + $bill7 + $bill8 + $bill9 + $bill10;
									}

									$Bulan = $value['F'];
									$Tahun = $value['G'];
									$newBulan = dateind($Bulan);

									if ($Bulan == 1) {
										$m_Bulan = '01';
									} elseif ($Bulan == 2) {
										$m_Bulan = '02';
									} elseif ($Bulan == 3) {
										$m_Bulan = '03';
									} elseif ($Bulan == 4) {
										$m_Bulan = '04';
									} elseif ($Bulan == 5) {
										$m_Bulan = '05';
									} elseif ($Bulan == 6) {
										$m_Bulan = '06';
									} elseif ($Bulan == 7) {
										$m_Bulan = '07';
									} elseif ($Bulan == 8) {
										$m_Bulan = '08';
									} elseif ($Bulan == 9) {
										$m_Bulan = '09';
									} elseif ($Bulan == 10) {
										$m_Bulan = '10';
									} elseif ($Bulan == 11) {
										$m_Bulan = '11';
									} elseif ($Bulan == 12) {
										$m_Bulan = '12';
									} else {
										$m_Bulan = '1';
									}

									$sNumber   = date('y', strtotime($Tahun)) . $m_Bulan;
									$plainText = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0987654321"), 0, 24);
									$billCode  = substr($newBulan, 0, 3) . '-' . date('y', strtotime($Tahun)) . '-' . $plainText;
									$dueDate   = $insertData[$i]['jatuh_tempo'] . '-' . $m_Bulan . '-' . $Tahun;

									$getBill = $this->M_Main->_specific('tbl_data_tagihan', array('jumlah_dibayar', 'invoice_pembayaran'), array('id_tagihan' => $insertData[$i]['id_tagihan']));

									if ($getBill->num_rows() >= 1) {

										foreach ($getBill->result() as $value) {

											$AmmounPaid      = $value->jumlah_dibayar;
											$invoiceNumber[] = $value->invoice_pembayaran;
										}

										$newBillRest = $Total_Biaya - $AmmounPaid;
									} else {

										$newBillRest = $Total_Biaya;
										$invoiceNumber = NULL;
									}

									$getClass = $this->M_Main->_specific('tbl_data_kelas', array('kode_kelas', 'nama_kelas', 'jurusan', 'tahun_ajaran'), array('kode_kelas' => $insertData[$i]['kode_kelas']), 1);

									if ($getClass->num_rows() == 1) {

										foreach ($getClass->result() as $value) {

											$classCode  = $value->kode_kelas;
											$className  = $value->nama_kelas;
											$classMajor = $value->jurusan;
											$classYear  = $value->tahun_ajaran;
										}
									} else {

										$className  = NULL;
										$classMajor = NULL;
										$classYear  = NULL;
										$classCode  = $insertData[$i]['kode_kelas'];
									}

									$getNis = $this->M_Main->_specific('tbl_data_siswa', 'nis', array('id_siswa' => $insertData[$i]['id_siswa']), 1);

									if ($getNis->num_rows() == 1) {

										foreach ($getNis->result() as $student) {

											$studentNis = $student->nis;
										}
									} else {

										$studentNis = NULL;
									}

									$arrBills = array(
										'id_tagihan'		=> $insertData[$i]['id_tagihan'],
										'id_siswa'			=> $insertData[$i]['id_siswa'],
										'id_pembayaran' 	=> $insertData[$i]['id_pembayaran'],
										'nis'				=> $studentNis,
										'nama_siswa'   		=> $insertData[$i]['nama_siswa'],
										'nama_kelas'		=> $className,
										'jurusan'			=> $classMajor,
										'tahun_ajaran'		=> $classYear,
										'kode_kelas' 		=> $classCode,
										'kode_tagihan'		=> strtoupper($billCode),
										'bulan' 			=> $newBulan,
										'tahun' 			=> $insertData[$i]['tahun'],
										'periode' 			=> $insertData[$i]['periode'],
										'kode_label_1'	  	=> $insertData[$i]['tagihan_1'],
										'kode_label_2'	  	=> $insertData[$i]['tagihan_2'],
										'kode_label_3'	  	=> $insertData[$i]['tagihan_3'],
										'kode_label_4'	  	=> $insertData[$i]['tagihan_4'],
										'kode_label_5'	 	=> $insertData[$i]['tagihan_5'],
										'kode_label_6'	  	=> $insertData[$i]['tagihan_6'],
										'kode_label_7'	  	=> $insertData[$i]['tagihan_7'],
										'kode_label_8'	  	=> $insertData[$i]['tagihan_8'],
										'kode_label_9'	  	=> $insertData[$i]['tagihan_9'],
										'kode_label_10'	  	=> $insertData[$i]['tagihan_10'],
										'tagihan_1' 		=> $newBill_1,
										'tagihan_2' 		=> $newBill_2,
										'tagihan_3' 		=> $newBill_3,
										'tagihan_4' 		=> $newBill_4,
										'tagihan_5' 		=> $newBill_5,
										'tagihan_6' 		=> $newBill_6,
										'tagihan_7' 		=> $newBill_7,
										'tagihan_8' 		=> $newBill_8,
										'tagihan_9' 		=> $newBill_9,
										'tagihan_10' 		=> $newBill_10,
										'nama_tagihan_1' 	=> $newBillName_1,
										'nama_tagihan_2' 	=> $newBillName_2,
										'nama_tagihan_3' 	=> $newBillName_3,
										'nama_tagihan_4' 	=> $newBillName_4,
										'nama_tagihan_5' 	=> $newBillName_5,
										'nama_tagihan_6' 	=> $newBillName_6,
										'nama_tagihan_7' 	=> $newBillName_7,
										'nama_tagihan_8' 	=> $newBillName_8,
										'nama_tagihan_9' 	=> $newBillName_9,
										'nama_tagihan_10'  	=> $newBillName_10,
										'total_biaya'		=> $Total_Biaya,
										'sisa_tagihan'		=> $newBillRest,
										'jatuh_tempo'		=> $dueDate,
										'no_urut'			=> $sNumber,
										'created_at'		=> $dateTime,
										'bulan_tahun'		=> $newBulan . ' ' . $insertData[$i]['tahun']
									);

									$inputBills = $this->M_Main->_import('tbl_data_tagihan', $arrBills);

									$Rows[] = $insertData[$i]['id_pembayaran'];

									$i++;
								}

								if ($inputBills > 0) {

									unlink($inputFileName);

									$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', 'id_data', array('metode_pembayaran' => 'Non-Tunai', 'status' => 'Menunggu Pembayaran'))->num_rows();

									if ($getPayment >= 1) {

										$arrPayments = array(
											'status' 			=> 'Dibatalkan',
											'alasan_pembatalan' => 'Pembayaran untuk invoice ini tidak valid, silahkan menerbitkan ulang invoice.',
											'waktu_pembatalan'	=> $dateTime,
											'akun_staff'		=> 'sistem',
											'nama_staff'		=> 'Sistem',
											'updated_at'		=> $dateTime
										);

										$this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('metode_pembayaran' => 'Non-Tunai', 'status' => 'Menunggu Pembayaran'));
									}

									$this->M_Main->_clearNull(3);

									$Logs = array(
										'id' => 'Total [' . count($Rows) . ']',
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil melakukan impor data tagihan',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);

									$this->session->set_flashdata('msgSuccess', 'Proses impor data tagihan berhasil');
									redirect('admin_panel/data_tagihan');
								} else {

									$this->session->set_flashdata('msgSuccess', 'Proses impor data tagihan berhasil');
									redirect('admin_panel/data_tagihan');
								}
							} catch (Exception $e) {

								$this->session->set_flashdata('msgError', 'Proses impor data tagihan gagal');
								$this->session->set_flashdata('msgErro_c', 'Gagal memuat file impor');
								redirect('admin_panel/data_tagihan');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses impor data tagihan gagal');
							$this->session->set_flashdata('msgError_c', $error['error']);
							redirect('admin_panel/data_tagihan');
						}
					} else {

						$this->session->set_flashdata('msgError', 'Proses impor data tagihan gagal');
						$this->session->set_flashdata('msgError_c', 'File impor tagihan diperlukan');
						redirect('admin_panel/data_tagihan');
					}
				} else {

					redirect('admin_panel/data_tagihan');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillData_ED()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	 = $this->session->userdata('userID');
			$userName 	 = $this->session->userdata('userName');
			$userRole 	 = $this->session->userdata('userRole');
			$checkResult = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$getBill = $this->M_Main->_get('tbl_data_tagihan', 'id_tagihan')->num_rows();

					if ($getBill >= 1) {

						$object = new PHPExcel();
						$object->setActiveSheetIndex(0);
						$object->getActiveSheet()->setTitle("DATA TAGIHAN SISWA");
						$object->getActiveSheet()->getStyle('A1:T1')->applyFromArray(array(
							'borders' => array(
								'allborders' => array(
									'style' => PHPExcel_Style_Border::BORDER_THIN
								)
							),
							'fill' => array(
								'type' => PHPExcel_Style_Fill::FILL_SOLID,
								'color' => array(
									'rgb' => '9BC2E6'
								)
							),
							'font' => array(
								'name' => 'Verdana',
								'size' => 10
							)
						));
						$object->getActiveSheet()->getStyle('A1:T1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$object->getActiveSheet()->getStyle('A1:T1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
						$object->getActiveSheet()->getStyle('A:C')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$object->getActiveSheet()->getStyle('E:T')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$object->getActiveSheet()->getRowDimension('1')->setRowHeight(40);
						$object->getActiveSheet()->getColumnDimension('A')->setWidth(7);	// NO
						$object->getActiveSheet()->getColumnDimension('B')->setWidth(20);	// ID Siswa
						$object->getActiveSheet()->getColumnDimension('C')->setWidth(20);	// ID Pembayaran
						$object->getActiveSheet()->getColumnDimension('D')->setWidth(35);	// Nama Siswa
						$object->getActiveSheet()->getColumnDimension('E')->setWidth(20);	// Kode Kelas
						$object->getActiveSheet()->getColumnDimension('F')->setWidth(35);	// Tagihan Bulan
						$object->getActiveSheet()->getColumnDimension('G')->setWidth(35);	// Tagihan Tahun
						$object->getActiveSheet()->getColumnDimension('H')->setWidth(35);	// Periode Tagihan
						$object->getActiveSheet()->getColumnDimension('I')->setWidth(30);	// Tanggal Jatuh Tempo
						$object->getActiveSheet()->getColumnDimension('J')->setWidth(60);	// Tanggal 1
						$object->getActiveSheet()->getColumnDimension('K')->setWidth(25);	// Tanggal 2
						$object->getActiveSheet()->getColumnDimension('L')->setWidth(25);	// Tanggal 3
						$object->getActiveSheet()->getColumnDimension('M')->setWidth(25);	// Tanggal 4
						$object->getActiveSheet()->getColumnDimension('N')->setWidth(25);	// Tanggal 5
						$object->getActiveSheet()->getColumnDimension('O')->setWidth(25);	// Tanggal 6
						$object->getActiveSheet()->getColumnDimension('P')->setWidth(25);	// Tanggal 7
						$object->getActiveSheet()->getColumnDimension('Q')->setWidth(25);	// Tanggal 8
						$object->getActiveSheet()->getColumnDimension('R')->setWidth(25);	// Tanggal 9
						$object->getActiveSheet()->getColumnDimension('S')->setWidth(25);	// Tanggal 10
						$object->getActiveSheet()->getColumnDimension('T')->setWidth(60);	// ID Tagihan

						$table_columns = array(
							"NO",
							"ID DATA SISWA",
							"ID PEMBAYARAN",
							"NAMA SISWA",
							"KODE KELAS",
							"TAGIHAN BULAN (M)",
							"TAGIHAN TAHUN (YYYY)",
							"PERIODE TAGIHAN (YYYY/YYYY)",
							"JATUH TEMPO (DD)",
							"TAGIHAN 1 (WAJIB) DIISI DENGAN KODE LABEL TAGIHAN",
							"TAGIHAN 2 (OPSIONAL)",
							"TAGIHAN 3 (OPSIONAL)",
							"TAGIHAN 4 (OPSIONAL)",
							"TAGIHAN 5 (OPSIONAL)",
							"TAGIHAN 6 (OPSIONAL)",
							"TAGIHAN 7 (OPSIONAL)",
							"TAGIHAN 8 (OPSIONAL)",
							"TAGIHAN 9 (OPSIONAL)",
							"TAGIHAN 10 (OPSIONAL)",
							"ID DATA TAGIHAN (BIARKAN KOSONG/JANGAN DIUBAH)"
						);

						$column = 0;

						foreach ($table_columns as $field) {
							$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
							$column++;
						}

						$excel_row 	= 2;
						$nomor 		= 1;
						$Where_Query = "WHERE status_tagihan = 'Belum Lunas'";
						$Order_Query = "ORDER BY id_siswa ASC";

						$getBill = $this->M_Main->_export('tbl_data_tagihan', $Where_Query, $Order_Query);

						foreach ($getBill as $bill) {

							$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $nomor++);
							$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $bill->id_siswa);
							$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $bill->id_pembayaran);
							$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $bill->nama_siswa);
							$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $bill->kode_kelas);
							$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $this->_setLocalMonth($bill->bulan));
							$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $bill->tahun);
							$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $bill->periode);
							$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, date('d', strtotime($bill->jatuh_tempo)));
							$object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $bill->kode_label_1);
							$object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $bill->kode_label_2);
							$object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, $bill->kode_label_3);
							$object->getActiveSheet()->setCellValueByColumnAndRow(12, $excel_row, $bill->kode_label_4);
							$object->getActiveSheet()->setCellValueByColumnAndRow(13, $excel_row, $bill->kode_label_5);
							$object->getActiveSheet()->setCellValueByColumnAndRow(14, $excel_row, $bill->kode_label_6);
							$object->getActiveSheet()->setCellValueByColumnAndRow(15, $excel_row, $bill->kode_label_7);
							$object->getActiveSheet()->setCellValueByColumnAndRow(16, $excel_row, $bill->kode_label_8);
							$object->getActiveSheet()->setCellValueByColumnAndRow(17, $excel_row, $bill->kode_label_9);
							$object->getActiveSheet()->setCellValueByColumnAndRow(18, $excel_row, $bill->kode_label_10);
							$object->getActiveSheet()->setCellValueByColumnAndRow(19, $excel_row, $bill->id_tagihan);
							$excel_row++;
						}

						$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
						header('Content-Type: application/vnd.ms-excel');
						header('Content-Disposition: attachment; filename = "FILE EKSPOR DATA TAGIHAN ' . date('d-m-Y H-i-s') . '.xls"');
						$object_writer->save('php://output');
					} else {

						redirect('admin_panel/data_tagihan');
					}
				} else {

					redirect('admin_panel/data_tagihan');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillData_EDPS($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   = $this->session->userdata('userID');
			$userName = $this->session->userdata('userName');
			$userRole = $this->session->userdata('userRole');

			$checkResult = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin' or $userRole == 'Admin') {

					$studentID = $this->security->xss_clean($Var);

					$getBill = $this->M_Main->_specific('tbl_data_tagihan', 'id_tagihan', array('id_siswa' => $studentID))->num_rows();

					if ($getBill >= 1) {

						$object = new PHPExcel();
						$object->setActiveSheetIndex(0);
						$object->getActiveSheet()->setTitle("DATA TAGIHAN SISWA");
						$object->getActiveSheet()->getStyle('A1:T1')->applyFromArray(array(
							'borders' => array(
								'allborders' => array(
									'style' => PHPExcel_Style_Border::BORDER_THIN
								)
							),
							'fill' => array(
								'type' => PHPExcel_Style_Fill::FILL_SOLID,
								'color' => array(
									'rgb' => '9BC2E6'
								)
							),
							'font' => array(
								'name' => 'Verdana',
								'size' => 10
							)
						));
						$object->getActiveSheet()->getStyle('A1:T1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$object->getActiveSheet()->getStyle('A1:T1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
						$object->getActiveSheet()->getStyle('A:C')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$object->getActiveSheet()->getStyle('E:T')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$object->getActiveSheet()->getRowDimension('1')->setRowHeight(40);
						$object->getActiveSheet()->getColumnDimension('A')->setWidth(7);	// NO
						$object->getActiveSheet()->getColumnDimension('B')->setWidth(20);	// ID Siswa
						$object->getActiveSheet()->getColumnDimension('C')->setWidth(20);	// ID Pembayaran
						$object->getActiveSheet()->getColumnDimension('D')->setWidth(35);	// Nama Siswa
						$object->getActiveSheet()->getColumnDimension('E')->setWidth(20);	// Kode Kelas
						$object->getActiveSheet()->getColumnDimension('F')->setWidth(35);	// Tagihan Bulan
						$object->getActiveSheet()->getColumnDimension('G')->setWidth(35);	// Tagihan Tahun
						$object->getActiveSheet()->getColumnDimension('H')->setWidth(35);	// Periode Tagihan
						$object->getActiveSheet()->getColumnDimension('I')->setWidth(30);	// Tanggal Jatuh Tempo
						$object->getActiveSheet()->getColumnDimension('J')->setWidth(60);	// Tanggal 1
						$object->getActiveSheet()->getColumnDimension('K')->setWidth(25);	// Tanggal 2
						$object->getActiveSheet()->getColumnDimension('L')->setWidth(25);	// Tanggal 3
						$object->getActiveSheet()->getColumnDimension('M')->setWidth(25);	// Tanggal 4
						$object->getActiveSheet()->getColumnDimension('N')->setWidth(25);	// Tanggal 5
						$object->getActiveSheet()->getColumnDimension('O')->setWidth(25);	// Tanggal 6
						$object->getActiveSheet()->getColumnDimension('P')->setWidth(25);	// Tanggal 7
						$object->getActiveSheet()->getColumnDimension('Q')->setWidth(25);	// Tanggal 8
						$object->getActiveSheet()->getColumnDimension('R')->setWidth(25);	// Tanggal 9
						$object->getActiveSheet()->getColumnDimension('S')->setWidth(25);	// Tanggal 10
						$object->getActiveSheet()->getColumnDimension('T')->setWidth(60);	// ID Tagihan

						$table_columns = array(
							"NO",
							"ID DATA SISWA",
							"ID PEMBAYARAN",
							"NAMA SISWA",
							"KODE KELAS",
							"TAGIHAN BULAN (M)",
							"TAGIHAN TAHUN (YYYY)",
							"PERIODE TAGIHAN (YYYY/YYYY)",
							"JATUH TEMPO (DD)",
							"TAGIHAN 1 (WAJIB) DIISI DENGAN KODE LABEL TAGIHAN",
							"TAGIHAN 2 (OPSIONAL)",
							"TAGIHAN 3 (OPSIONAL)",
							"TAGIHAN 4 (OPSIONAL)",
							"TAGIHAN 5 (OPSIONAL)",
							"TAGIHAN 6 (OPSIONAL)",
							"TAGIHAN 7 (OPSIONAL)",
							"TAGIHAN 8 (OPSIONAL)",
							"TAGIHAN 9 (OPSIONAL)",
							"TAGIHAN 10 (OPSIONAL)",
							"ID DATA TAGIHAN (BIARKAN KOSONG/JANGAN DIUBAH)"
						);

						$column = 0;

						foreach ($table_columns as $field) {
							$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
							$column++;
						}

						$excel_row 	= 2;
						$nomor 		= 1;
						$Where_Query = "WHERE id_siswa = '" . $Var . "' AND status_tagihan = 'Belum Lunas'";
						$Order_Query = "ORDER BY no_urut ASC";

						$getBill = $this->M_Main->_export('tbl_data_tagihan', $Where_Query, $Order_Query);

						foreach ($getBill as $bill) {

							$studentName = $bill->nama_siswa;
							$classCode   = $bill->kode_kelas;

							$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $nomor++);
							$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $bill->id_siswa);
							$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $bill->id_pembayaran);
							$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $bill->nama_siswa);
							$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $bill->kode_kelas);
							$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $this->_setLocalMonth($bill->bulan));
							$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $bill->tahun);
							$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $bill->periode);
							$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, date('d', strtotime($bill->jatuh_tempo)));
							$object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $bill->kode_label_1);
							$object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $bill->kode_label_2);
							$object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, $bill->kode_label_3);
							$object->getActiveSheet()->setCellValueByColumnAndRow(12, $excel_row, $bill->kode_label_4);
							$object->getActiveSheet()->setCellValueByColumnAndRow(13, $excel_row, $bill->kode_label_5);
							$object->getActiveSheet()->setCellValueByColumnAndRow(14, $excel_row, $bill->kode_label_6);
							$object->getActiveSheet()->setCellValueByColumnAndRow(15, $excel_row, $bill->kode_label_7);
							$object->getActiveSheet()->setCellValueByColumnAndRow(16, $excel_row, $bill->kode_label_8);
							$object->getActiveSheet()->setCellValueByColumnAndRow(17, $excel_row, $bill->kode_label_9);
							$object->getActiveSheet()->setCellValueByColumnAndRow(18, $excel_row, $bill->kode_label_10);
							$object->getActiveSheet()->setCellValueByColumnAndRow(19, $excel_row, $bill->id_tagihan);
							$excel_row++;
						}

						$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
						header('Content-Type: application/vnd.ms-excel');
						header('Content-Disposition: attachment; filename = "FILE EKSPOR DATA TAGIHAN ' . $studentName . ' ' . $classCode . ' ' . date('d-m-Y H-i-s') . '.xls"');
						$object_writer->save('php://output');
					} else {

						redirect('admin_panel/data_tagihan/' . $Var . '/list_tagihan');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillData_GS()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$classCode  = $this->security->xss_clean($this->input->post('kode_kelas'));
			$getStudent = $this->M_Main->_specific('tbl_data_siswa', array('id_siswa', 'nama_siswa'), array('kode_kelas' => $classCode, 'status_siswa' => 'Aktif'))->result();

			echo json_encode($getStudent);
		} else {

			redirect('beranda');
		}
	}

	public function pageStudentData()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$userClass 	  = $this->session->userdata('userClass');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					if ($userRole == 'Administrator') {

						$studentData = $this->M_Main->_get('tbl_data_siswa', 'id_siswa')->num_rows();
						$classData   = $this->M_Main->_get('tbl_data_kelas', array('kode_kelas', 'nama_kelas', 'jurusan', 'tahun_ajaran'));
					} elseif ($userRole == 'Admin') {

						$studentData = $this->M_Main->_specific('tbl_data_siswa', 'id_siswa', array('kode_kelas' => $userClass))->num_rows();
						$classData   = $this->M_Main->_specific('tbl_data_kelas', array('kode_kelas', 'nama_kelas', 'jurusan', 'tahun_ajaran'), array('kode_kelas' => $userClass));
					}

					$data['Maintenance']  = $Maintenance;
					$data['userFullName'] = $userFullName;
					$data['userPicture']  = $userPicture;
					$data['userRole']     = $userRole;
					$data['NisDisabled']  = FALSE;
					$data['PageTitle'] 	  = $this->_getTitle() . ' | Master Data Siswa';
					$data['appData']      = $this->M_Main->_getApps();
					$data['countData'] 	  = $this->M_Main->_countPayments();
					$data['classname']    = $this->M_Main->_getForm('nama_kelas');
					$data['classmajor']   = $this->M_Main->_getForm('jurusan');
					$data['classyear']    = $this->M_Main->_getForm('tahun_ajaran');
					$data['studentData']  = $studentData;
					$data['classData']    = $classData;

					$this->load->view('Admin/page_data_siswa_1', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageStudentData_AS()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$newUsername = substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0987654321"), 0, 8);

					$data['Maintenance']  = $Maintenance;
					$data['userFullName'] = $userFullName;
					$data['userPicture']  = $userPicture;
					$data['userRole']     = $userRole;
					$data['PageTitle'] 	  = $this->_getTitle() . ' | Tambah Data Siswa';
					$data['appData']      = $this->M_Main->_getApps();
					$data['countData'] 	  = $this->M_Main->_countPayments();
					$data['classname']    = $this->M_Main->_getForm('nama_kelas');
					$data['classmajor']   = $this->M_Main->_getForm('jurusan');
					$data['classyear']    = $this->M_Main->_getForm('tahun_ajaran');
					$data['newUsername']  = $newUsername;

					$this->load->view('Admin/page_data_siswa_2', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageStudentData_IC()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$data['Maintenance']  = $Maintenance;
					$data['userFullName'] = $userFullName;
					$data['userPicture']  = $userPicture;
					$data['userRole']     = $userRole;
					$data['PageTitle'] 	  = $this->_getTitle() . ' | Perubahan Kelas Data Siswa';
					$data['appData']      = $this->M_Main->_getApps();
					$data['countData'] 	  = $this->M_Main->_countPayments();
					$data['classData']	  = $this->M_Main->_get('tbl_data_kelas', array('kode_kelas', 'nama_kelas', 'jurusan', 'tahun_ajaran'));
					$data['studentData']  = $this->M_Main->_get('tbl_data_siswa', 'id_siswa');

					$this->load->view('Admin/page_data_siswa_5', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageStudentData_SD($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$studentID = $this->security->xss_clean($Var);
					$getStudent = $this->M_Main->_specific('tbl_data_siswa', '*', array('id_siswa' => $studentID), 1);

					if ($getStudent->num_rows() == 1) {

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['StudentID']	  = $studentID;
						$data['PageTitle'] 	  = $this->_getTitle() . ' | Detail Data Siswa';
						$data['appData']      = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();
						$data['studentData']  = $getStudent;

						$this->load->view('Admin/page_data_siswa_3', $data);
					} else {

						redirect('admin_panel/data_siswa');
					}
				} else {

					redirect('admin_panel/data_siswa');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageStudentData_US($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$studentID = $this->security->xss_clean($Var);
					$getStudent = $this->M_Main->_specific('tbl_data_siswa', '*', array('id_siswa' => $studentID), 1);

					if ($getStudent->num_rows() == 1) {

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['StudentID']	  = $studentID;
						$data['PageTitle'] 	  = $this->_getTitle() . ' | Ubah Data Siswa';
						$data['appData']      = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();
						$data['studentData']  = $getStudent;
						$data['classname']   = $this->M_Main->_getForm('nama_kelas');
						$data['classmajor']   = $this->M_Main->_getForm('jurusan');
						$data['classyear']   = $this->M_Main->_getForm('tahun_ajaran');

						$this->load->view('Admin/page_data_siswa_4', $data);
					} else {

						redirect('admin_panel/data_siswa');
					}
				} else {

					redirect('admin_panel/data_siswa');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doStudentData_AS()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userData('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$this->form_validation->set_rules('v_PaymentID', 'ID pembayaran', 'trim|required|max_length[16]');
					$this->form_validation->set_rules('v_StudentNIS', 'Nomor Induk Siswa (NIS)', 'trim|required|min_length[6]|max_length[16]');
					$this->form_validation->set_rules('v_StudentName', 'Nama Lengkap', 'required|min_length[3]|max_length[35]');
					$this->form_validation->set_rules('v_Gender', 'Jenis Kelamin', 'required');
					$this->form_validation->set_rules('v_Religion', 'Agama', 'required');
					$this->form_validation->set_rules('v_PlaceOB', 'Tempat Lahir', 'required|max_length[20]');
					$this->form_validation->set_rules('v_Date', 'Tanggal Lahir', 'trim|required|max_length[2]');
					$this->form_validation->set_rules('v_Month', 'Tanggal Lahir', 'trim|required');
					$this->form_validation->set_rules('v_Year', 'Tanggal Lahir', 'trim|required|max_length[4]');
					$this->form_validation->set_rules('v_Address', 'Alamat Tempat Tinggal', 'max_length[128]');
					$this->form_validation->set_rules('v_FName', 'Nama Ayah', 'max_length[35]');
					$this->form_validation->set_rules('v_MName', 'Nama Ibu', 'max_length[35]');
					$this->form_validation->set_rules('v_PNumber', 'Nomor Handphone', 'trim|max_length[16]');
					$this->form_validation->set_rules('v_Email', 'Alamat Email', 'trim|valid_email|max_length[32]');
					$this->form_validation->set_rules('v_ClassName', 'Nama Kelas', 'required');
					$this->form_validation->set_rules('v_Major', 'Nama Jurusan', 'max_length[35]');
					$this->form_validation->set_rules('v_SYear', 'Tahun Ajaran', 'required|max_length[10]');
					$this->form_validation->set_rules('v_ClasCode', 'Kode Kelas', 'trim|max_length[16]');
					$this->form_validation->set_rules('v_Status', 'Status Siswa', 'required');
					$this->form_validation->set_rules('v_Username', 'Nama Pengguna Aplikasi', 'trim|min_length[6]|max_length[18]');
					$this->form_validation->set_rules('v_Password', 'Kata Sandi Aplikasi', 'trim|min_length[8]|max_length[16]');

					if ($this->form_validation->run() == TRUE) {

						$dateTime 	 = date('Y-m-d H:i:s');
						$paymentID   = $this->security->xss_clean($this->input->post('v_PaymentID', TRUE));
						$studentNIS  = $this->security->xss_clean($this->input->post('v_StudentNIS', TRUE));
						$studentName = $this->security->xss_clean($this->input->post('v_StudentName', TRUE));
						$gender  	 = $this->security->xss_clean($this->input->post('v_Gender', TRUE));
						$Religion  	 = $this->security->xss_clean($this->input->post('v_Religion', TRUE));
						$PlaceoB   	 = $this->security->xss_clean($this->input->post('v_PlaceOB', TRUE));
						$dateOB  	 = $this->security->xss_clean($this->input->post('v_Date', TRUE));
						$MonthOB  	 = $this->security->xss_clean($this->input->post('v_Month', TRUE));
						$YearOB  	 = $this->security->xss_clean($this->input->post('v_Year', TRUE));
						$Address 	 = $this->security->xss_clean($this->input->post('v_Address', TRUE));
						$FName 		 = $this->security->xss_clean($this->input->post('v_FName', TRUE));
						$MName 		 = $this->security->xss_clean($this->input->post('v_MName', TRUE));
						$Email		 = $this->security->xss_clean($this->input->post('v_Email', TRUE));
						$PNumber 	 = $this->security->xss_clean($this->input->post('v_PNumber', TRUE));
						$className   = $this->security->xss_clean($this->input->post('v_ClassName', TRUE));
						$classMajor  = $this->security->xss_clean($this->input->post('v_Major', TRUE));
						$classYear   = $this->security->xss_clean($this->input->post('v_SYear', TRUE));
						$classCode   = $this->security->xss_clean($this->input->post('v_ClasCode', TRUE));
						$status      = $this->security->xss_clean($this->input->post('v_Status', TRUE));
						$createUser  = $this->security->xss_clean($this->input->post('v_createUser', TRUE));
						$Username    = $this->security->xss_clean($this->input->post('v_Username', TRUE));
						$Password    = $this->security->xss_clean($this->input->post('v_Password', TRUE));

						if ($Religion == 'Islam' or $Religion == 'Hindu' or $Religion == 'Budha' or $Religion == 'Konghucu' or $Religion == 'Kristen Katolik' or $Religion == 'Kristen Protestan') {

							$Religion = $Religion;
						} else {

							$Religion = 'Islam';
						}

						$newMonthOB = $this->_setLocalMonthStr($MonthOB);

						$gender = ($gender == 'L' or $gender == 'P') ? $gender : 'L';
						$dateOB = ($dateOB >= 1 and $dateOB <= 31) ? $dateOB : '1';
						$YearOB = ($YearOB >= 1985 and $YearOB <= date('Y')) ? $YearOB : 1990;

						if ($status == 'Aktif') {

							$status = 'Aktif';
						} elseif ($status == 'Lulus') {

							$status = 'Lulus';
						} elseif ($status == 'Keluar') {

							$status = 'Keluar';
						} else {

							$status = 'Aktif';
						}

						$getStudent = $this->M_Main->_specific('tbl_data_siswa', 'id_siswa', array('id_pembayaran' => $paymentID), 1);

						if ($getStudent->num_rows() == 0) {

							$getStudent = $this->M_Main->_specific('tbl_data_siswa', 'nis', array('nis' => $studentNIS), 1)->num_rows();

							if ($getStudent == 0) {

								$newDateOB = $this->_addZero($dateOB);

								$getClass = $this->M_Main->_specific('tbl_data_kelas', 'kode_kelas', array('nama_kelas' => $className, 'jurusan' => $classMajor, 'tahun_ajaran' => $classYear), 1);

								if ($getClass->num_rows() == 1) {

									foreach ($getClass->result() as $value) {

										$newClassCode = $value->kode_kelas;
									}
								} else {
									$newClassCode = $classCode;
								}

								$arrStudents = array(
									'id_pembayaran' => $paymentID,
									'kode_kelas'	=> $newClassCode,
									'nis'			=> $studentNIS,
									'nama_siswa'	=> $studentName,
									'jenis_kelamin' => $gender,
									'agama'			=> $Religion,
									'tempat_lahir' 	=> $PlaceoB,
									'tanggal_lahir'	=> $newDateOB . '-' . $newMonthOB . '-' . $YearOB,
									'alamat'		=> $Address,
									'nama_ayah'		=> $FName,
									'nama_ibu'		=> $MName,
									'alamat_email'	=> $Email,
									'nomor_hp'		=> $PNumber,
									'nama_kelas'	=> $className,
									'jurusan'		=> $classMajor,
									'tahun_ajaran'	=> $classYear,
									'status_siswa'	=> $status,
									'created_at'	=> $dateTime
								);

								if ($createUser == 'on' and !empty($Username)) {

									$getUser = $this->M_Main->_specific('tbl_data_pengguna', 'username', array('username' => $Username), 1)->num_rows();

									if ($getUser == 0) {

										if (empty($Password)) {

											$rPassword  = $newDateOB . $MonthOB . $YearOB;
											$Salt = crypt(bin2hex(random_bytes(16)), config_item('encryption_key'));
											$EncPassword = hash('sha512', md5($Username . $rPassword . $Salt));
											$HashedPassword = password_hash($EncPassword, PASSWORD_BCRYPT);
										} else {

											$rPassword  = $newDateOB . $MonthOB . $YearOB;
											$Salt = crypt(bin2hex(random_bytes(16)), config_item('encryption_key'));
											$EncPassword = hash('sha512', md5($Username . $Password . $Salt));
											$HashedPassword = password_hash($EncPassword, PASSWORD_BCRYPT);
										}

										$arrUsers = array(
											'id_pembayaran' => $paymentID,
											'nis'		    => $studentNIS,
											'kode_kelas'	=> $newClassCode,
											'nama_lengkap'	=> $studentName,
											'username'		=> $Username,
											'password'		=> $HashedPassword,
											'salt'			=> $Salt,
											'level'			=> 'Member',
											'peran'			=> 'Siswa',
											'email'			=> $Email,
											'nomor_hp'		=> $PNumber,
											'foto_profil'	=> 'avatar.jpg',
											'created_at'	=> $dateTime
										);

										$this->M_Main->_add('tbl_data_pengguna', $arrUsers);
									} else {

										$this->session->set_flashdata('msgError', 'Proses tambah data siswa gagal');
										$this->session->set_flashdata('msgError_c', 'Nama pengguna aplikasi telah digunakan, silahkan periksa kembali');
										redirect('admin_panel/data_siswa/add');
									}
								}

								$inputStudents = $this->M_Main->_add('tbl_data_siswa', $arrStudents);

								if ($inputStudents == TRUE) {

									$Logs = array(
										'id' => "Kode [$studentNIS]",
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil menambah data siswa',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);

									$this->session->set_flashdata('msgSuccess', 'Proses tambah data siswa berhasil');
									$this->session->set_flashdata('msgSuccess_c', 'Data siswa berhasil disimpan ke database');
									redirect('admin_panel/data_siswa/add');
								} else {

									$this->session->set_flashdata('msgError', 'Proses tambah data siswa gagal');
									$this->session->set_flashdata('msgError_c', 'Tidak bisa menyimpan data siswa ke database');
									redirect('admin_panel/data_siswa/add');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses tambah data siswa gagal');
								$this->session->set_flashdata('msgError_c', 'Nomor induk siswa telah digunakan, silahkan periksa kembali');
								redirect('admin_panel/data_siswa/add');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses tambah data siswa gagal');
							$this->session->set_flashdata('msgError_c', 'ID pembayaran telah digunakan, silahkan periksa kembali');
							redirect('admin_panel/data_siswa/add');
						}
					} else {

						$this->pageStudentData_AS();
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doStudentData_IC()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userData('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$this->form_validation->set_rules('v_ClassCode', 'Pilih Kelas Asal', 'required');
					$this->form_validation->set_rules('v_StudentID', 'Pilih Siswa', 'required');
					$this->form_validation->set_rules('v_toClassCode', 'Pilih Tujuan Kelas', 'required');

					if ($this->form_validation->run() == TRUE) {

						$dateTime  	 = date('Y-m-d H:i:s');
						$classCode 	 = $this->security->xss_clean($this->input->post('v_ClassCode', TRUE));
						$StudentID   = $this->security->xss_clean($this->input->post('v_StudentID', TRUE));
						$toClassCode = $this->security->xss_clean($this->input->post('v_toClassCode', TRUE));

						if ($StudentID == 'Semua') {

							$Params = array('kode_kelas' => $classCode);
							$logID  = "Kode [$classCode => $toClassCode]";
						} else {

							$Params = array('id_siswa' => $StudentID);
							$logID  = "Kode [$StudentID => $toClassCode]";
						}

						$getStudent = $this->M_Main->_specific('tbl_data_siswa', 'id_pembayaran', $Params);

						if ($getStudent->num_rows() >= 1) {

							$getClass = $this->M_Main->_specific('tbl_data_kelas', array('nama_kelas', 'jurusan', 'tahun_ajaran'), array('kode_kelas' => $toClassCode), 1);

							if ($getClass->num_rows() == 1) {

								foreach ($getStudent->result() as $value) {

									$paymentID = $value->id_pembayaran;
								}

								foreach ($getClass->result() as $value) {

									$className	  = $value->nama_kelas;
									$classMajor	  = $value->jurusan;
									$classYear	  = $value->tahun_ajaran;
								}

								$arrStudents = array(
									'kode_kelas'   => $toClassCode,
									'nama_kelas'   => $className,
									'jurusan'	   => $classMajor,
									'tahun_ajaran' => $classYear,
									'created_at'   => $dateTime
								);

								$updateStudents = $this->M_Main->_update('tbl_data_siswa', $arrStudents, $Params);

								if ($updateStudents == TRUE) {

									if ($StudentID == 'Semua') {

										$Params2 = array('kode_kelas' => $classCode);
									} else {

										$Params2 = array('id_pembayaran' => $paymentID);
									}

									$arrUsers = array(
										'kode_kelas' => $toClassCode,
										'updated_at' => $dateTime
									);

									$this->M_Main->_update('tbl_data_pengguna', $arrUsers, $Params2);

									$Logs = array(
										'id' => $logID,
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil melakukan perubahan kelas data siswa',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);

									$this->session->set_flashdata('msgSuccess', 'Proses perubahan kelas data siswa berhasil');
									$this->session->set_flashdata('msgSuccess_c', 'Data siswa berhasil diperbarui dari database');
									redirect('admin_panel/data_siswa/perubahan_kelas');
								} else {

									$this->session->set_flashdata('msgError', 'Proses perubahan kelas data siswa gagal');
									$this->session->set_flashdata('msgError_c', 'Tidak bisa memperbarui data siswa dari database');
									redirect('admin_panel/data_siswa/perubahan_kelas');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses perubahan kelas data siswa gagal');
								$this->session->set_flashdata('msgError_c', 'Data kelas tujuan tidak dapat ditemukan, silahkan periksa kembali');
								redirect('admin_panel/data_siswa/perubahan_kelas');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses perubahan kelas data siswa gagal');
							$this->session->set_flashdata('msgError_c', 'Data siswa tidak dapat ditemukan, silahkan periksa kembali');
							redirect('admin_panel/data_siswa/perubahan_kelas');
						}
					} else {

						$this->pageStudentData_IC();
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doStudentData_US($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$this->form_validation->set_rules('form_1', '', 'required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('form_2', '', 'required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('v_SName', 'Nama Siswa', 'required|min_length[3]|max_length[35]');
					$this->form_validation->set_rules('v_Religion', 'Agama', 'required');
					$this->form_validation->set_rules('v_Gender', 'Jenis Kelamin', 'required');
					$this->form_validation->set_rules('v_PoB', 'Tempat Lahir', 'max_length[20]');
					$this->form_validation->set_rules('v_Date', 'Tanggal Lahir', 'trim|required|max_length[2]');
					$this->form_validation->set_rules('v_Month', 'Bulan Lahir', 'trim|required');
					$this->form_validation->set_rules('v_Year', 'Tahun Lahir', 'trim|required|max_length[4]');
					$this->form_validation->set_rules('v_Address', 'Alamat Tempat Tinggal', 'max_length[128]');
					$this->form_validation->set_rules('v_FName', 'Nama Lengkap Ayah', 'max_length[35]');
					$this->form_validation->set_rules('v_MName', 'Nama Lengkap Ibu', 'max_length[35]');
					$this->form_validation->set_rules('v_PNumber', 'Nomor Handphone', 'trim|max_length[16]');
					$this->form_validation->set_rules('v_Email', 'Alamat Email', 'trim|valid_email|max_length[32]');
					$this->form_validation->set_rules('v_ClassName', 'Nama Kelas', 'required');
					$this->form_validation->set_rules('v_Major', 'Nama Jurusan', 'max_length[35]');
					$this->form_validation->set_rules('v_SYear', 'Tahun Ajaran', 'required|max_length[10]');
					$this->form_validation->set_rules('v_ClasCode', 'Kode Kelas', 'trim|max_length[16]');
					$this->form_validation->set_rules('v_Status', 'Status Siswa', 'required');

					if ($this->form_validation->run() == TRUE) {

						$dateTime 	 = date('Y-m-d H:i:s');
						$studentID 	 = $this->security->xss_clean($this->input->post('form_1', TRUE));
						$paymentID 	 = $this->security->xss_clean($this->input->post('form_2', TRUE));
						$studentNIS	 = $this->security->xss_clean($this->input->post('form_3', TRUE));
						$studentName = $this->security->xss_clean($this->input->post('v_SName', TRUE));
						$gender  	 = $this->security->xss_clean($this->input->post('v_Gender', TRUE));
						$Religion  	 = $this->security->xss_clean($this->input->post('v_Religion', TRUE));
						$PlaceoB   	 = $this->security->xss_clean($this->input->post('v_PoB', TRUE));
						$dateOB  	 = $this->security->xss_clean($this->input->post('v_Date', TRUE));
						$MonthOB  	 = $this->security->xss_clean($this->input->post('v_Month', TRUE));
						$YearOB  	 = $this->security->xss_clean($this->input->post('v_Year', TRUE));
						$Address 	 = $this->security->xss_clean($this->input->post('v_Address', TRUE));
						$FName 		 = $this->security->xss_clean($this->input->post('v_FName', TRUE));
						$MName 		 = $this->security->xss_clean($this->input->post('v_MName', TRUE));
						$Email		 = $this->security->xss_clean($this->input->post('v_Email', TRUE));
						$PNumber 	 = $this->security->xss_clean($this->input->post('v_PNumber', TRUE));
						$className   = $this->security->xss_clean($this->input->post('v_ClassName', TRUE));
						$classMajor  = $this->security->xss_clean($this->input->post('v_Major', TRUE));
						$classYear   = $this->security->xss_clean($this->input->post('v_SYear', TRUE));
						$classCode   = $this->security->xss_clean($this->input->post('v_ClasCode', TRUE));
						$status      = $this->security->xss_clean($this->input->post('v_Status', TRUE));

						$newStudentID  = encryptor('decrypt', $studentID);
						$newPaymentID  = encryptor('decrypt', $paymentID);
						$newStudentNIS = encryptor('decrypt', $studentNIS);

						if ($Religion == 'Islam' or $Religion == 'Hindu' or $Religion == 'Budha' or $Religion == 'Konghucu' or $Religion == 'Kristen Katolik' or $Religion == 'Kristen Protestan') {

							$Religion = $Religion;
						} else {

							$Religion = 'Islam';
						}

						$newMonthOB = $this->_setLocalMonthStr($MonthOB);

						$gender = ($gender == 'L' or $gender == 'P') ? $gender : 'L';
						$dateOB = ($dateOB >= 1 and $dateOB <= 31) ? $dateOB : '1';
						$YearOB = ($YearOB >= 1985 and $YearOB <= date('Y')) ? $YearOB : 1990;

						if ($status == 'Aktif') {

							$status = 'Aktif';
						} elseif ($status == 'Lulus') {

							$status = 'Lulus';
						} elseif ($status == 'Keluar') {

							$status = 'Keluar';
						} else {

							$status = 'Aktif';
						}

						$getStudent  = $this->M_Main->_specific('tbl_data_siswa', 'id_siswa', array('id_siswa' => $newStudentID), 1);

						if ($getStudent->num_rows() == 1) {

							$getClass = $this->M_Main->_specific('tbl_data_kelas', 'kode_kelas', array('nama_kelas' => $className, 'jurusan' => $classMajor, 'tahun_ajaran' => $classYear), 1);

							if ($getClass->num_rows() == 1) {

								foreach ($getClass->result() as $value) {

									$newClassCode = $value->kode_kelas;
								}
							} else {
								$newClassCode = $classCode;
							}

							$newMonthOB = $this->_setLocalMonthStr($MonthOB);
							$newAddress = $this->_setEmpty($Address);
							$newFName   = $this->_setEmpty($FName);
							$newMName   = $this->_setEmpty($MName);
							$newEmail   = $this->_setEmpty($Email);
							$newPNumber = $this->_setEmpty($PNumber);

							$arrStudents = array(
								'kode_kelas'	=> $newClassCode,
								'nama_siswa'	=> $studentName,
								'nama_kelas'	=> $className,
								'jurusan'		=> $classMajor,
								'tahun_ajaran'	=> $classYear,
								'jenis_kelamin' => $gender,
								'agama'			=> $Religion,
								'tempat_lahir' 	=> $PlaceoB,
								'tanggal_lahir'	=> $dateOB . '-' . $newMonthOB . '-' . $YearOB,
								'alamat'		=> $newAddress,
								'nama_ayah'		=> $newFName,
								'nama_ibu'		=> $newMName,
								'alamat_email'	=> $newEmail,
								'nomor_hp'		=> $newPNumber,
								'status_siswa'	=> $status,
								'updated_at'	=> $dateTime
							);

							$updateStudents = $this->M_Main->_update('tbl_data_siswa', $arrStudents, array('id_siswa' => $newStudentID));

							if ($updateStudents == TRUE) {

								$arrUsers = array(
									'nama_lengkap'  => $studentName,
									'kode_kelas'    => $newClassCode,
									'email'	     	=> $newEmail,
									'nomor_hp'	 	=> $newPNumber,
									'updated_at' 	=> $dateTime
								);

								$this->M_Main->_update('tbl_data_pengguna', $arrUsers, array('id_pembayaran' => $newPaymentID));

								$arrBills = array(
									'nama_siswa' => $studentName,
									'updated_at' => $dateTime
								);

								$this->M_Main->_update('tbl_data_tagihan', $arrBills, array('id_siswa' => $newStudentID));
								$this->M_Main->_update('tbl_data_pembayaran', $arrBills, array('id_siswa' => $newStudentID));
								$this->M_Main->_update('tbl_data_transaksi', $arrBills, array('id_siswa' => $newStudentID));

								$Logs = array(
									'id' => "Kode [$newStudentNIS]",
									'nama_akun' => $userName,
									'nama_lengkap' => $userFullName,
									'keterangan' => 'Berhasil melakukan perubahan data siswa',
									'waktu' => $dateTime,
									'ip_address' => $this->input->ip_address(),
									'status' => 'Berhasil'
								);

								$this->M_Main->_add('tbl_data_log', $Logs);

								$this->session->set_flashdata('msgSuccess', 'Proses ubah data siswa berhasil');
								$this->session->set_flashdata('msgSuccess_c', 'Data siswa berhasil diperbarui');
								redirect('admin_panel/data_siswa/' . $newStudentID . '/detail');
							} else {

								$this->session->set_flashdata('msgError', 'Proses ubah data siswa gagal');
								$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data siswa dari database');
								redirect('admin_panel/data_siswa/' . $newStudentID . '/edit');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses ubah data siswa gagal');
							$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
							redirect('admin_panel/data_siswa/' . $newStudentID . '/edit');
						}
					} else {

						$this->pageStudentData_US($Var);
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doStudentData_DMS()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$dateTime  = date('Y-m-d H:i:s');
					$studentID = $_POST['StudentID'];

					if (empty($studentID)) {

						$this->session->set_flashdata('msgError', 'Proses hapus data siswa gagal');
						$this->session->set_flashdata('msgError_c', 'Tidak ada data siswa yang dipilih');
						redirect('admin_panel/data_siswa');
					} else {

						$deleteStudents = $this->M_Main->_deletes('tbl_data_siswa', 'id_siswa', $studentID);

						if ($deleteStudents > 0) {

							if ($this->_getSystem('hapus_total_data_siswa') == 1) {

								$this->M_Main->_deletes('tbl_data_tagihan', 'id_siswa', $studentID);
								$this->M_Main->_deletes('tbl_data_pembayaran', 'id_siswa', $studentID);
								$this->M_Main->_deletes('tbl_data_transaksi', 'id_siswa', $studentID);
							}

							$Logs = array(
								'id' => "Total [$deleteStudents]",
								'nama_akun' => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus masal data siswa',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus data siswa berhasil');
							$this->session->set_flashdata('msgSuccess_c', $deleteStudents . ' data siswa berhasil dihapus');
							redirect('admin_panel/data_siswa');
						} else {

							$this->session->set_flashdata('msgError', 'proses hapus data siswa gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus data siswa dari database');
							redirect('admin_panel/data_siswa');
						}
					}
				} else {

					redirect('admin_panel/data_siswa');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doStudentData_DSS($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userData('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$dateTime  = date('Y-m-d H:i:s');
					$studentID = encryptor('decrypt', $Var);

					$getStudent = $this->M_Main->_specific('tbl_data_siswa', 'nis', array('id_siswa' => $studentID), 1);

					if ($getStudent->num_rows() == 1) {

						foreach ($getStudent->result() as $value) {

							$studentNIS = $value->nis;
						}
					} else {

						$studentNIS = NULL;
					}

					$deleteStudents = $this->M_Main->_delete('tbl_data_siswa', array('id_siswa' => $studentID));

					if ($deleteStudents == TRUE) {

						if ($this->_getSystem('hapus_total_data_siswa') == 1) {

							$this->M_Main->_delete('tbl_data_tagihan', array('id_siswa' => $studentID));
							$this->M_Main->_delete('tbl_data_pembayaran', array('id_siswa' => $studentID));
							$this->M_Main->_delete('tbl_data_transaksi', array('id_siswa' => $studentID));
						}

						$Logs = array(
							'id' => "Kode [$studentNIS]",
							'nama_akun'	=> $userName,
							'nama_lengkap' => $userFullName,
							'keterangan' => 'Berhasil menghapus data siswa',
							'waktu' => $dateTime,
							'ip_address' => $this->input->ip_address(),
							'status' => 'berhasil'
						);

						$this->M_Main->_add('tbl_data_log', $Logs);

						$this->session->set_flashdata('msgSuccess', 'Proses hapus data siswa berhasil');
						$this->session->set_flashdata('msgSuccess_c', '1 data siswa berhasil dihapus');
						redirect('admin_panel/data_siswa');
					} else {

						$this->session->set_flashdata('msgError', 'Proses hapus data siswa gagal');
						$this->session->set_flashdata('msgError_c', 'Gagal menghapus data siswa dari database');
						redirect('admin_panel/data_siswa');
					}
				} else {

					redirect('admin_panel/data_siswa');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doStudentData_DS($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userData('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[8]|max_length[64]');
					$this->form_validation->set_rules('form_2', '', 'trim|required|min_length[8]|max_length[64]');

					$dateTime      = date('Y-m-d H:i:s');
					$studentID 	   = $this->security->xss_clean($this->input->post('form_1', TRUE));
					$studentNIS    = $this->security->xss_clean($this->input->post('form_2', TRUE));
					$newStudentID  = encryptor('decrypt', $studentID);
					$newStudentNIS = encryptor('decrypt', $studentNIS);

					if ($this->form_validation->run() == TRUE) {

						$deleteStudents = $this->M_Main->_delete('tbl_data_siswa', array('id_siswa' => $newStudentID, 'nis' => $newStudentNIS));

						if ($deleteStudents == TRUE) {

							if ($this->_getSystem('hapus_total_data_siswa') == 1) {

								$this->M_Main->_delete('tbl_data_tagihan', array('id_siswa' => $newStudentID));
								$this->M_Main->_delete('tbl_data_pembayaran', array('id_siswa' => $newStudentID));
								$this->M_Main->_delete('tbl_data_transaksi', array('id_siswa' => $newStudentID));
							}

							$Logs = array(
								'id' => "Kode [$newStudentNIS]",
								'nama_akun'	 => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus data siswa',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus data siswa berhasil');
							$this->session->set_flashdata('msgSuccess_c', '1 data siswa berhasil dihapus dari database');
							redirect('admin_panel/data_siswa');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus data siswa gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus data siswa dari database');
							redirect('admin_panel/data_siswa/' . $Var . '/detail');
						}
					} else {

						redirect('admin_panel/data_siswa/' . $Var . '/detail');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doStudentData_ID()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userRole 	  = $this->session->userdata('userRole');
			$userFullName = $this->session->userData('userFullName');
			$userClass	  = $this->session->userData('userClass');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					if (!empty($_FILES['ImportFile']['name'])) {

						$PathFile = 'media/upload/admin/documents/';
						$dateTime = date('Y-m-d H:i:s');

						$config['upload_path']   = $PathFile;
						$config['file_name']     = 'IMPOR-SDATA-' . date('Y-m-d-H-i-s');
						$config['allowed_types'] = 'xlsx|xls';

						$this->load->library('upload', $config);
						$this->upload->initialize($config);

						if (!$this->upload->do_upload('ImportFile')) {

							$error = array('error' => $this->upload->display_errors());
						} else {

							$data = array('upload_data' => $this->upload->data());
						}

						if (empty($error)) {

							if (!empty($data['upload_data']['file_name'])) {

								$imporFile = $config['file_name'] . $this->upload->data('file_ext');
							} else {

								$imporFile = $config['file_name'] . $this->upload->data('file_ext');
							}

							$inputFileName = $PathFile . $imporFile;

							try {

								$inputFileType = PHPExcel_IOFactory::identify($inputFileName);
								$objReader = PHPExcel_IOFactory::createReader($inputFileType);
								$objPHPExcel = $objReader->load($inputFileName);
								$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
								$flag = true;
								$i = 0;

								foreach ($allDataInSheet as $value) {

									if ($flag) {

										$flag = false;
										continue;
									}

									if ($userRole == 'Admin' and $userClass != NULL) {

										$classCode   = $userClass;
										$classParams = array('kode_kelas' => $userClass);
									} else {

										$insertData[$i]['kode_kelas'] = $value['E'];
										$classCode 	 = $insertData[$i]['kode_kelas'];
										$classParams = array('kode_kelas' => $value['E']);
									}

									$insertData[$i]['id_pembayaran'] = $value['B'];
									$insertData[$i]['nis'] 			= $value['C'];
									$insertData[$i]['nama_siswa'] 	= $value['D'];
									$insertData[$i]['jenis_kelamin'] = $value['F'];
									$insertData[$i]['agama'] 		= $value['G'];
									$insertData[$i]['tempat_lahir'] 	= $value['H'];
									$insertData[$i]['tanggal_lahir'] = $value['I'];
									$insertData[$i]['alamat'] 		= $value['J'];
									$insertData[$i]['nama_ibu'] 		= $value['K'];
									$insertData[$i]['nama_ayah'] 	= $value['L'];
									$insertData[$i]['nomor_hp'] 		= $value['M'];
									$insertData[$i]['alamat_email']	= $value['N'];
									$insertData[$i]['status_siswa']	= $value['O'];
									$insertData[$i]['id_siswa'] 		= $value['P'];

									$paymentID     = $insertData[$i]['id_pembayaran'];
									$studentID     = $insertData[$i]['id_siswa'];
									$studentNIS    = $insertData[$i]['nis'];
									$studentName   = $insertData[$i]['nama_siswa'];
									$studentGndr   = $insertData[$i]['jenis_kelamin'];
									$studentDOB    = $insertData[$i]['tanggal_lahir'];
									$studentEmail  = $insertData[$i]['alamat_email'];
									$studentPhone  = $insertData[$i]['nomor_hp'];
									$studentStatus = $insertData[$i]['status_siswa'];

									$getClass = $this->M_Main->_specific('tbl_data_kelas', array('nama_kelas', 'jurusan', 'tahun_ajaran'), $classParams);

									if ($getClass->num_rows() >= 1) {

										foreach ($getClass->result() as $value) {

											$className  = $value->nama_kelas;
											$classMajor = $value->jurusan;
											$classYear  = $value->tahun_ajaran;
										}
									} else {
										$className  = NULL;
										$classMajor = NULL;
										$classYear  = NULL;
									}

									if ($studentGndr == 'Laki-Laki') {

										$studentGndr = 'L';
									} elseif ($studentGndr == 'Perempuan') {

										$studentGndr = 'P';
									} elseif ($studentGndr == 'L') {

										$studentGndr = 'L';
									} elseif ($studentGndr == 'P') {

										$studentGndr = 'P';
									} else {
										$studentGndr = 'L';
									}

									if ($studentStatus == 'Aktif') {

										$studentStatus = $studentStatus;
									} elseif ($studentStatus == 'Lulus') {

										$studentStatus = $studentStatus;
									} elseif ($studentStatus == 'Keluar') {

										$studentStatus = $studentStatus;
									} else {

										$studentStatus = 'Aktif';
									}

									$arrStudents = array(
										'id_siswa'		=> $insertData[$i]['id_siswa'],
										'id_pembayaran'	=> $paymentID,
										'nis'			=> $studentNIS,
										'nama_siswa'   	=> $studentName,
										'nama_kelas'   	=> $className,
										'jurusan'   	=> $classMajor,
										'tahun_ajaran'  => $classYear,
										'kode_kelas'   	=> $classCode,
										'jenis_kelamin' => $studentGndr,
										'agama'  		=> $insertData[$i]['agama'],
										'tempat_lahir'  => $insertData[$i]['tempat_lahir'],
										'tanggal_lahir' => date('d', strtotime($studentDOB)) . '-' . date('m', strtotime($studentDOB)) . '-' . date('Y', strtotime($studentDOB)),
										'alamat'   		=> $insertData[$i]['alamat'],
										'nama_ibu'   	=> $insertData[$i]['nama_ibu'],
										'nama_ayah'   	=> $insertData[$i]['nama_ayah'],
										'nomor_hp'   	=> $studentPhone,
										'alamat_email'  => $studentEmail,
										'status_siswa'	=> $studentStatus,
										'created_at'	=> $dateTime
									);

									$importResult = $this->M_Main->_import('tbl_data_siswa', $arrStudents);

									$getUser = $this->M_Main->_specific('tbl_data_pengguna', 'id_pengguna', array('level' => 'Member', 'id_pembayaran' => $paymentID, 'nis' => $studentNIS))->num_rows();

									if ($getUser >= 1) {

										$arrUsers = array(
											'nis'			=> $studentNIS,
											'nama_lengkap'	=> $studentName,
											'kode_kelas'	=> $classCode,
											'email'     	=> $studentEmail,
											'nomor_hp'		=> $studentPhone,
											'updated_at'	=> $dateTime
										);

										$this->M_Main->_update('tbl_data_pengguna', $arrUsers, array('level' => 'Member', 'id_pembayaran' => $paymentID, 'nis' => $studentNIS));
									} elseif ($getUser < 1) {

										$RandomStr = substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0987654321"), 0, 8);
										$Username  = $RandomStr;

										$checkUsername = $this->M_Main->_specific('tbl_data_pengguna', 'id_pengguna', array('username' => $Username), 1)->num_rows();

										if ($checkUsername == 0) {
											$newUsername = $Username;
										} else {
											$newUsername = $Username . date('s');
										}

										if ($studentDOB != NULL) {

											$rPassword  = date('d', strtotime($studentDOB)) . date('m', strtotime($studentDOB)) . date('Y', strtotime($studentDOB));
											$Salt = crypt(bin2hex(random_bytes(16)), config_item('encryption_key'));
											$EncPassword = hash('sha512', md5($newUsername . $rPassword . $Salt));
											$HashedPassword = password_hash($EncPassword, PASSWORD_BCRYPT);
										} else {

											$dPassword  = gzuncompress($this->_getSystem('password_default'));
											$Salt = crypt(bin2hex(random_bytes(16)), config_item('encryption_key'));
											$EncPassword = hash('sha512', md5($newUsername . $dPassword . $Salt));
											$HashedPassword = password_hash($EncPassword, PASSWORD_BCRYPT);
										}

										$arrUsers = array(
											'id_pembayaran' => $paymentID,
											'nis'			=> $studentNIS,
											'nama_lengkap'	=> $studentName,
											'kode_kelas'	=> $classCode,
											'username' 		=> $newUsername,
											'password'  	=> $HashedPassword,
											'salt' 			=> $Salt,
											'level' 		=> 'Member',
											'peran' 	    => 'Siswa',
											'email'     	=> $studentEmail,
											'nomor_hp'		=> $studentPhone,
											'foto_profil'	=> 'avatar.jpg',
											'created_at'	=> $dateTime
										);

										$this->M_Main->_add('tbl_data_pengguna', $arrUsers);
									}

									$arrBills = array(
										'nis'		 => $studentNIS,
										'nama_siswa' => $studentName,
										'updated_at' => $dateTime
									);

									$this->M_Main->_update('tbl_data_tagihan', $arrBills, array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID));
									$this->M_Main->_update('tbl_data_pembayaran', $arrBills, array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID));
									$this->M_Main->_update('tbl_data_transaksi', $arrBills, array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID));

									$Rows[] = $paymentID;

									$i++;
								}

								if ($importResult > 0) {

									unlink($inputFileName);

									$this->M_Main->_clearNull(1);
									$this->M_Main->_clearNull(2);

									$Logs = array(
										'id' => 'Total [' . count($Rows) . ']',
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil melakukan impor data siswa',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);

									$this->session->set_flashdata('msgSuccess', 'Proses impor data siswa berhasil');
									redirect('admin_panel/data_siswa');
								} else {

									$this->session->set_flashdata('msgError', 'Proses impor data siswa gagal');
									$this->session->set_flashdata('msgError_c', 'Gagal menambahkan data siswa ke database');
									redirect('admin_panel/data_siswa');
								}
							} catch (Exception $e) {

								$this->session->set_flashdata('msgError', 'Proses impor data siswa gagal');
								$this->session->set_flashdata('msgError_c', 'Gagal mendapatkan file impor yang telah diupload');
								redirect('admin_panel/data_siswa');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses impor data siswa gagal');
							$this->session->set_flashdata('msgError_c', $error['error']);
							redirect('admin_panel/data_siswa');
						}
					} else {

						$this->session->set_flashdata('msgError', 'Proses impor data siswa gagal');
						$this->session->set_flashdata('msgError_c', 'Silahkan pilih file impor dan coba kembali');
						redirect('admin_panel/data_siswa');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doStudentData_ED()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	 = $this->session->userdata('userID');
			$userName 	 = $this->session->userdata('userName');
			$userRole 	 = $this->session->userdata('userRole');
			$checkResult = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$this->form_validation->set_rules('ekspor_token', '', 'trim|required');
					$this->form_validation->set_rules('v_ClassCode', 'Kelas', 'required');

					if ($this->form_validation->run() == TRUE) {

						$classCode = $this->security->xss_clean($this->input->post('v_ClassCode', TRUE));

						if ($classCode == 'Semua Kelas') {

							$SheetTitle   = "DATA SISWA SEMUA KELAS";
							$SheetName    = "FILE EKSPOR DATA SISWA " . date('d-m-Y H-i-s') . ".xls";
							$studentTotal = $this->M_Main->_get('tbl_data_siswa', 'id_siswa')->num_rows();
						} else {

							$getClass = $this->M_Main->_specific('tbl_data_kelas', array('nama_kelas', 'jurusan', 'tahun_ajaran'), array('kode_kelas' => $classCode), 1);

							if ($getClass->num_rows() >= 1) {

								foreach ($getClass->result() as $value) {

									$className  = $value->nama_kelas;
									$classMajor = $value->jurusan;
									$classYear  = $value->tahun_ajaran;
								}
							} else {
								$className  = NULL;
								$classMajor = NULL;
								$classYear  = NULL;
							}

							$SheetTitle   = "DATA SISWA $classCode";
							$SheetName    = "FILE EKSPOR DATA SISWA " . $className . " " . $classMajor . " " . $classYear . " " . date('d-m-Y H-i-s') . ".xls";
							$studentTotal = $this->M_Main->_specific('tbl_data_siswa', 'id_siswa', array('kode_kelas' => $classCode))->num_rows();
						}

						if ($studentTotal >= 1) {

							$object = new PHPExcel();
							$object->setActiveSheetIndex(0);
							$object->getActiveSheet()->setTitle($SheetTitle);
							$object->getActiveSheet()->getStyle('A1:P1')->applyFromArray(array(
								'borders' => array(
									'allborders' => array(
										'style' => PHPExcel_Style_Border::BORDER_THIN
									)
								),
								'fill' => array(
									'type' => PHPExcel_Style_Fill::FILL_SOLID,
									'color' => array(
										'rgb' => '9BC2E6'
									)
								),
								'font' => array(
									'name' => 'Verdana',
									'size' => 10
								)
							));
							$object->getActiveSheet()->getStyle('A1:P1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
							$object->getActiveSheet()->getStyle('A1:P1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
							$object->getActiveSheet()->getStyle('A:C')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
							$object->getActiveSheet()->getStyle('E:G')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
							$object->getActiveSheet()->getStyle('E:G')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
							$object->getActiveSheet()->getStyle('I')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
							$object->getActiveSheet()->getStyle('M')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
							$object->getActiveSheet()->getStyle('O:P')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
							$object->getActiveSheet()->getRowDimension('1')->setRowHeight(40);
							$object->getActiveSheet()->getColumnDimension('A')->setWidth(7);
							$object->getActiveSheet()->getColumnDimension('B')->setWidth(25);
							$object->getActiveSheet()->getColumnDimension('C')->setWidth(35);
							$object->getActiveSheet()->getColumnDimension('D')->setWidth(35);
							$object->getActiveSheet()->getColumnDimension('E')->setWidth(25);
							$object->getActiveSheet()->getColumnDimension('F')->setWidth(25);
							$object->getActiveSheet()->getColumnDimension('G')->setWidth(25);
							$object->getActiveSheet()->getColumnDimension('H')->setWidth(30);
							$object->getActiveSheet()->getColumnDimension('I')->setWidth(35);
							$object->getActiveSheet()->getColumnDimension('J')->setWidth(50);
							$object->getActiveSheet()->getColumnDimension('K')->setWidth(35);
							$object->getActiveSheet()->getColumnDimension('L')->setWidth(35);
							$object->getActiveSheet()->getColumnDimension('M')->setWidth(25);
							$object->getActiveSheet()->getColumnDimension('N')->setWidth(35);
							$object->getActiveSheet()->getColumnDimension('O')->setWidth(25);
							$object->getActiveSheet()->getColumnDimension('P')->setWidth(55);

							$table_columns = array(
								"NO",
								"ID PEMBAYARAN",
								"NOMOR INDUK SISWA (NIS)",
								"NAMA LENGKAP SISWA",
								"KODE DATA KELAS",
								"JENIS KELAMIN (L/P)",
								"AGAMA",
								"KOTA/TEMPAT LAHIR",
								"TANGGAL LAHIR (DD-MM-YYYY)",
								"ALAMAT TEMPAT TINGGAL",
								"NAMA IBU KANDUNG",
								"NAMA AYAH KANDUNG",
								"NOMOR HANDPHONE",
								"ALAMAT EMAIL",
								"STATUS SISWA",
								"ID DATA SISWA (BIARKAN KOSONG/JANGAN DIUBAH)"
							);
							$column = 0;

							foreach ($table_columns as $field) {
								$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
								$column++;
							}

							$excel_row = 2;
							$nomor 	   = 1;

							if ($classCode != "Semua Kelas") {

								$Where_Query = "WHERE kode_kelas = '" . $classCode . "'";
							} else {
								$Where_Query = "none";
							}

							$Order_Query = "ORDER BY id_siswa ASC";

							$getStudent = $this->M_Main->_export('tbl_data_siswa', $Where_Query, $Order_Query);

							foreach ($getStudent as $value) {

								$gender = $value->jenis_kelamin == 'L' ? 'L' : 'P';

								$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $nomor++);
								$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value->id_pembayaran);
								$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value->nis);
								$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value->nama_siswa);
								$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value->kode_kelas);
								$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $gender);
								$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $value->agama);
								$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $value->tempat_lahir);
								$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $value->tanggal_lahir);
								$object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $value->alamat);
								$object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $value->nama_ibu);
								$object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, $value->nama_ayah);
								$object->getActiveSheet()->setCellValueByColumnAndRow(12, $excel_row, $value->nomor_hp);
								$object->getActiveSheet()->setCellValueByColumnAndRow(13, $excel_row, $value->alamat_email);
								$object->getActiveSheet()->setCellValueByColumnAndRow(14, $excel_row, $value->status_siswa);
								$object->getActiveSheet()->setCellValueByColumnAndRow(15, $excel_row, $value->id_siswa);
								$excel_row++;
							}

							$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
							header('Content-Type: application/vnd.ms-excel');
							header('Content-Disposition: attachment;filename="' . $SheetName . '"');
							$object_writer->save('php://output');
						} else {

							$this->session->set_flashdata('msgError', 'Proses ekspor data siswa gagal');
							$this->session->set_flashdata('msgError_c', 'Tidak ada data siswa ditemukan');
							redirect('admin_panel/data_siswa');
						}
					} else {

						redirect('admin_panel/data_siswa');
					}
				} else {

					redirect('admin_panel/data_siswa');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageUserData()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$userClass 	  = $this->session->userdata('userClass');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator' or $userRole == 'Admin') {

						if ($userRole == 'Admin') {

							$classData = $this->M_Main->_specific('tbl_data_kelas', array('kode_kelas', 'nama_kelas', 'jurusan', 'tahun_ajaran'), array('kode_kelas' => $userClass));
							$userData = $this->M_Main->_specific('tbl_data_pengguna', 'id_pengguna', array('kode_kelas' => $userClass, 'level' => 'Member'))->num_rows();
						} else {

							$classData = $this->M_Main->_get('tbl_data_kelas', array('kode_kelas', 'nama_kelas', 'jurusan', 'tahun_ajaran'));
							$userData = $this->M_Main->_specific('tbl_data_pengguna', 'id_pengguna', array('level' => 'Member'))->num_rows();
						}

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['PageTitle']    = $this->_getTitle() . ' | Master Data Pengguna';
						$data['appData']      = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();
						$data['classData']	  = $classData;
						$data['UserData']     = $userData;

						$this->load->view('Admin/page_data_pengguna_1', $data);
					} else {

						redirect('admin_panel/beranda');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageUserData_AU()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$userClass 	  = $this->session->userdata('userClass');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$newUsername = substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0987654321"), 0, 8);

					if ($userRole == 'Admin') {

						$classData = $this->M_Main->_specific('tbl_data_kelas', array('kode_kelas', 'nama_kelas', 'jurusan', 'tahun_ajaran'), array('kode_kelas' => $userClass), 1);
					} else {

						$classData = $this->M_Main->_get('tbl_data_kelas', array('kode_kelas', 'nama_kelas', 'jurusan', 'tahun_ajaran'));
					}

					$data['Maintenance']  = $Maintenance;
					$data['userFullName'] = $userFullName;
					$data['userPicture']  = $userPicture;
					$data['userRole']     = $userRole;
					$data['PageTitle'] 	  = $this->_getTitle() . ' | Tambah Data Pengguna';
					$data['appData']  	  = $this->M_Main->_getApps();
					$data['countData'] 	  = $this->M_Main->_countPayments();
					$data['classData']	  = $classData;
					$data['newUsername']  = $newUsername;

					$this->load->view('Admin/page_data_pengguna_2', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageUserData_DU($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$userID = $this->security->xss_clean($Var);

					$fields = array(
						'id_pengguna',
						'id_pembayaran',
						'nama_lengkap',
						'username',
						'email',
						'nomor_hp',
						'foto_profil',
						'last_login'
					);

					$getUser = $this->M_Main->_specific('tbl_data_pengguna', $fields, array('id_pengguna' => $userID, 'level' => 'Member'), 1);

					if ($getUser->num_rows() == 1) {

						foreach ($getUser->result() as $value) {

							$paymentID = $value->id_pembayaran;
						}

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['PageTitle'] 	  = $this->_getTitle() . ' | Detail Data Pengguna';
						$data['appData']  	  = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();
						$data['studentData']  = $this->M_Main->_specific('tbl_data_siswa', array('nama_kelas', 'jurusan', 'tahun_ajaran', 'tempat_lahir', 'tanggal_lahir'), array('id_pembayaran' => $paymentID), 1);
						$data['UserData'] 	  = $getUser;

						$this->load->view('Admin/page_data_pengguna_3', $data);
					} else {

						redirect('admin_panel/data_pengguna');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageUserData_UU($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator' or $userRole == 'Admin') {

						$userID  = $this->security->xss_clean($Var);
						$getUser = $this->M_Main->_specific('tbl_data_pengguna', '*', array('id_pengguna' => $userID, 'level' => 'Member'), 1);

						if ($getUser->num_rows() == 1) {

							$data['Maintenance']  = $Maintenance;
							$data['userFullName'] = $userFullName;
							$data['userPicture']  = $userPicture;
							$data['userRole']     = $userRole;
							$data['userID']       = $userID;
							$data['PageTitle']    = $this->_getTitle() . ' | Ubah Data Pengguna';
							$data['appData']      = $this->M_Main->_getApps();
							$data['countData'] 	  = $this->M_Main->_countPayments();
							$data['UserData']     = $getUser;

							$this->load->view('Admin/page_data_pengguna_4', $data);
						} else {

							redirect('admin_panel/data_pengguna');
						}
					} else {

						redirect('admin_panel/beranda');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doUserData_AU()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$this->form_validation->set_rules('v_userPaymentID', 'ID Pembayaran', 'trim|required|min_length[1]|max_length[16]');
					$this->form_validation->set_rules('v_userNIS', 'Nomor Induk Siswa (NIS)', 'trim|required|min_length[1]|max_length[16]');
					$this->form_validation->set_rules('v_userFullName', 'Nama Siswa/i', 'required|min_length[3]|max_length[35]');
					$this->form_validation->set_rules('v_userClassCode', 'Kelas', 'trim|required');
					$this->form_validation->set_rules('v_userName', 'Username Login Aplikasi', 'trim|required|min_length[6]|max_length[18]');
					$this->form_validation->set_rules('v_userPassword', 'Password Login Aplikasi', 'trim|required|min_length[8]|max_length[16]');
					$this->form_validation->set_rules('v_userEmail', 'Alamat Email', 'trim|valid_email|min_length[3]|max_length[32]');
					$this->form_validation->set_rules('v_userPhone', 'Nomor Handphone', 'trim|numeric|min_length[10]|max_length[13]');

					if ($this->form_validation->run() == TRUE) {

						$dateTime 	     = date('Y-m-d H:i:s');
						$v_userNIS 		 = $this->security->xss_clean($this->input->post('v_userNIS', TRUE));
						$v_userPaymentID = $this->security->xss_clean($this->input->post('v_userPaymentID', TRUE));
						$v_UserFullName  = $this->security->xss_clean($this->input->post('v_userFullName', TRUE));
						$v_ClassCode     = $this->security->xss_clean($this->input->post('v_userClassCode', TRUE));
						$v_userName 	 = $this->security->xss_clean($this->input->post('v_userName', TRUE));
						$v_UserPassword  = $this->security->xss_clean($this->input->post('v_userPassword', TRUE));
						$v_UserEmail  	 = $this->security->xss_clean($this->input->post('v_userEmail', TRUE));
						$v_UserPhone	 = $this->security->xss_clean($this->input->post('v_userPhone', TRUE));

						$CheckPaymentID = $this->M_Main->_specific('tbl_data_pengguna', 'id_pembayaran', array('id_pembayaran' => $v_userPaymentID), 1)->num_rows();

						if ($CheckPaymentID == 0) {

							$checkUserName = $this->M_Main->_specific('tbl_data_pengguna', 'username', array('username' => $v_userName), 1)->num_rows();

							if ($checkUserName == 0) {

								$Salt = crypt(bin2hex(random_bytes(16)), config_item('encryption_key'));
								$EncPassword = hash('sha512', md5($v_userName . $v_UserPassword . $Salt));
								$HashedPassword = password_hash($EncPassword, PASSWORD_BCRYPT);

								$arrUsers = array(
									'nis'			=> $v_userNIS,
									'id_pembayaran' => $v_userPaymentID,
									'kode_kelas'	=> $v_ClassCode,
									'nama_lengkap'	=> $v_UserFullName,
									'username'		=> $v_userName,
									'password'		=> $HashedPassword,
									'salt'		    => $Salt,
									'email'			=> $v_UserEmail,
									'nomor_hp'		=> $v_UserPhone,
									'foto_profil'	=> 'avatar.jpg',
									'created_at'	=> $dateTime
								);

								$inputUsers = $this->M_Main->_add('tbl_data_pengguna', $arrUsers);

								if ($inputUsers == TRUE) {

									$Logs = array(
										'id' => "Kode [$v_userName]",
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil menambahkan data pengguna',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);

									$this->session->set_flashdata('msgSuccess', 'Proses tambah data pengguna berhasil');
									$this->session->set_flashdata('msgSuccess_c', 'Data pengguna berhasil ditambahkan ke database');
									redirect('admin_panel/data_pengguna');
								} else {

									$this->session->set_flashdata('msgError', 'Proses tambah data pengguna gagal');
									$this->session->set_flashdata('msgError_c', 'Gagal menyimpan data pengguna ke database');
									redirect('admin_panel/data_pengguna/add');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses tambah data pengguna gagal');
								$this->session->set_flashdata('msgError_c', 'Username login aplikasi telah digunakan, silahkan periksa kembali');
								redirect('admin_panel/data_pengguna/add');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses tambah data pengguna gagal');
							$this->session->set_flashdata('msgError_c', 'ID pembayaran telah digunakan, silahkan periksa kembali');
							redirect('admin_panel/data_pengguna/add');
						}
					} else {

						$this->pageUserData_AU();
					}
				} else {

					redirect('admin_panel/data_pengguna');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doUserData_UU($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$dateTime 	    = date('Y-m-d H:i:s');
					$v_UserID 		= $this->security->xss_clean($this->input->post('form_1', TRUE));
					$v_UserFullName = $this->security->xss_clean($this->input->post('v_UFName', TRUE));
					$v_UserPassword = $this->security->xss_clean($this->input->post('v_UPassword', TRUE));
					$v_UserEmail  	= $this->security->xss_clean($this->input->post('v_UEmail', TRUE));
					$v_UserPhone	= $this->security->xss_clean($this->input->post('v_UPhone', TRUE));
					$v_UClassID     = $this->security->xss_clean($this->input->post('v_UClassID', TRUE));
					$new_UserID		= encryptor('decrypt', $v_UserID);

					if (!empty($_POST['v_UPassword'])) {

						$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
						$this->form_validation->set_rules('v_UFName', 'Nama Lengkap', 'required|min_length[3]|max_length[50]');
						$this->form_validation->set_rules('v_UPassword', 'Password Login Baru', 'trim|min_length[8]|max_length[16]');
						$this->form_validation->set_rules('Kv_UPassword', 'Konfirmasi Password Login Baru', 'trim|min_length[8]|max_length[16]|matches[v_UPassword]');
						$this->form_validation->set_rules('v_UEmail', 'Alamat Email', 'trim|valid_email|min_length[3]|max_length[32]');
						$this->form_validation->set_rules('v_UPhone', 'Nomor Handphone', 'trim|numeric|min_length[10]|max_length[14]');
						$this->form_validation->set_rules('v_UClassID', 'Kode Kelas', 'trim|required|max_length[16]');

						if ($this->form_validation->run() == TRUE) {

							$getUser = $this->M_Main->_specific('tbl_data_pengguna', array('id_pembayaran', 'username'), array('id_pengguna' => $new_UserID), 1);

							if ($getUser->num_rows() == 1) {

								foreach ($getUser->result() as $value) {

									$paymentID = $value->id_pembayaran;
									$v_UserName = $value->username;
								}

								$Salt = crypt(bin2hex(random_bytes(16)), config_item('encryption_key'));
								$EncPassword = hash('sha512', md5($v_UserName . $v_UserPassword . $Salt));
								$HashedPassword = password_hash($EncPassword, PASSWORD_BCRYPT);

								$arrUsers = array(
									'kode_kelas'	=> $v_UClassID,
									'nama_lengkap'	=> $v_UserFullName,
									'password'		=> $HashedPassword,
									'salt'			=> $Salt,
									'email'			=> $v_UserEmail,
									'nomor_hp'		=> $v_UserPhone,
									'updated_at'	=> $dateTime
								);

								$updateUsers = $this->M_Main->_update('tbl_data_pengguna', $arrUsers, array('id_pengguna' => $new_UserID));

								if ($updateUsers == TRUE) {

									$arrStudents = array(
										'alamat_email' => $v_UserEmail,
										'nomor_hp'	   => $v_UserPhone,
										'updated_at'   => $dateTime
									);

									$this->M_Main->_update('tbl_data_siswa', $arrStudents, array('id_pembayaran' => $paymentID));

									$Logs = array(
										'id' => "Kode [$v_UserName]",
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil memperbarui data pengguna',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);

									$this->session->set_flashdata('msgSuccess', 'Proses ubah data pengguna berhasil');
									$this->session->set_flashdata('msgSuccess_c', 'Data pengguna berhasil diperbarui');
									redirect('admin_panel/data_pengguna/' . $Var . '/detail');
								} else {

									$this->session->set_flashdata('msgError', 'Proses ubah data pengguna gagal');
									$this->session->set_flashdata('msgError_c', 'Gagal menyimpan data pengguna ke database');
									redirect('admin_panel/data_pengguna/' . $Var . '/edit');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses ubah data pengguna gagal');
								$this->session->set_flashdata('msgError_c', 'Gagal menemukan data pengguna');
								redirect('admin_panel/data_pengguna/' . $Var . '/edit');
							}
						} else {

							$this->pageUserData_UU($Var);
						}
					} else {

						$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
						$this->form_validation->set_rules('v_UFName', 'Nama Lengkap', 'required|min_length[3]|max_length[35]');
						$this->form_validation->set_rules('v_UEmail', 'Alamat Email', 'trim|valid_email|min_length[3]|max_length[32]');
						$this->form_validation->set_rules('v_UPhone', 'Nomor Handphone', 'trim|numeric|min_length[10]|max_length[14]');
						$this->form_validation->set_rules('v_UClassID', 'Kode Kelas', 'trim|required|max_length[16]');

						if ($this->form_validation->run() == TRUE) {

							$getUser = $this->M_Main->_specific('tbl_data_pengguna', array('id_pembayaran', 'username'), array('id_pengguna' => $new_UserID), 1);

							if ($getUser->num_rows() == 1) {

								foreach ($getUser->result() as $value) {

									$paymentID  = $value->id_pembayaran;
									$v_userName = $value->username;
								}

								$arrUsers = array(
									'kode_kelas'	=> $v_UClassID,
									'nama_lengkap'	=> $v_UserFullName,
									'email'			=> $v_UserEmail,
									'nomor_hp'		=> $v_UserPhone,
									'updated_at'	=> $dateTime
								);

								$updateUsers = $this->M_Main->_update('tbl_data_pengguna', $arrUsers, array('id_pengguna' => $new_UserID));

								if ($updateUsers == TRUE) {

									$arrStudents = array(
										'alamat_email'	=> $v_UserEmail,
										'nomor_hp'		=> $v_UserPhone,
										'updated_at'	=> $dateTime
									);

									$this->M_Main->_update('tbl_data_siswa', $arrStudents, array('id_pembayaran' => $paymentID));

									$Logs = array(
										'id' => "Kode [$v_userName]",
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil memperbarui data pengguna',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);

									$this->session->set_flashdata('msgSuccess', 'Proses ubah data pengguna berhasil');
									$this->session->set_flashdata('msgSuccess_c', 'Data pengguna berhasil diperbarui');
									redirect('admin_panel/data_pengguna/' . $Var . '/detail');
								} else {

									$this->session->set_flashdata('msgError', 'Proses ubah data pengguna gagal');
									$this->session->set_flashdata('msgError_c', 'Gagal menyimpan data pengguna ke database');
									redirect('admin_panel/data_pengguna/' . $Var . '/edit');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses ubah data pengguna gagal');
								$this->session->set_flashdata('msgError_c', 'Gagal menemukan data pengguna');
								redirect('admin_panel/data_pengguna/' . $Var . '/edit');
							}
						} else {

							$this->pageUserData_UU($Var);
						}
					}
				} else {

					redirect('admin_panel/data_pengguna/' . $Var . '/detail');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doUserData_DMU()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$dateTime = date('Y-m-d H:i:s');
					$userID   = $_POST['userID'];

					if (empty($userID)) {

						$this->session->set_flashdata('msgError', 'Proses hapus data pengguna gagal');
						$this->session->set_flashdata('msgError_c', 'Tidak ada data pengguna yang dipilih');
						redirect('admin_panel/data_pengguna');
					} else {

						$deleteUsers = $this->M_Main->_deletes('tbl_data_pengguna', 'id_pengguna', $userID);

						if ($deleteUsers > 0) {

							$Logs = array(
								'id' => "Total [$deleteUsers]",
								'nama_akun' => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus masal data pengguna',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus data pengguna berhasil');
							$this->session->set_flashdata('msgSuccess_c', $deleteUsers . ' data pengguna berhasil dihapus');
							redirect('admin_panel/data_pengguna');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus data pengguna gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus data pengguna dari database');
							redirect('admin_panel/data_pengguna');
						}
					}
				} else {

					redirect('admin_panel/data_pengguna');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doUserData_DSU($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$dateTime = date('Y-m-d H:i:s');
					$UserID   = encryptor('decrypt', $Var);

					$getUser = $this->M_Main->_specific('tbl_data_pengguna', 'username', array('id_pengguna' => $UserID), 1);

					if ($getUser->num_rows() == 1) {

						foreach ($getUser->result() as $value) {

							$UserName = $value->username;
						}
					} else {

						$UserName = NULL;
					}

					$deleteUsers = $this->M_Main->_delete('tbl_data_pengguna', array('id_pengguna' => $UserID, 'level' => 'Member'));

					if ($deleteUsers == TRUE) {

						$Logs = array(
							'id' => "Kode [$UserName]",
							'nama_akun' => $userName,
							'nama_lengkap' => $userFullName,
							'keterangan' => 'Berhasil menghapus data pengguna',
							'waktu' => $dateTime,
							'ip_address' => $this->input->ip_address(),
							'status' => 'Berhasil'
						);

						$this->M_Main->_add('tbl_data_log', $Logs);

						$this->session->set_flashdata('msgSuccess', 'Proses hapus data pengguna berhasil');
						$this->session->set_flashdata('msgSuccess_c', '1 data pengguna berhasil dihapus');
						redirect('admin_panel/data_pengguna');
					} else {

						$this->session->set_flashdata('msgError', 'Proses hapus data pengguna gagal');
						$this->session->set_flashdata('msgError_c', 'Gagal menghapus data pengguna dari database');
						redirect('admin_panel/data_pengguna');
					}
				} else {

					redirect('admin_panel/data_pengguna');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doUserData_DU($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('form_2', '', 'trim|required|min_length[16]|max_length[64]');

					$dateTime    = date('Y-m-d H:i:s');
					$UserID      = $this->security->xss_clean($this->input->post('form_1', TRUE));
					$UserName    = $this->security->xss_clean($this->input->post('form_2', TRUE));
					$newUserID   = encryptor('decrypt', $UserID);
					$newUserName = encryptor('decrypt', $UserName);

					if ($this->form_validation->run() == TRUE) {

						$deleteUsers = $this->M_Main->_delete('tbl_data_pengguna', array('id_pengguna' => $newUserID, 'username' => $newUserName, 'level' => 'Member'));

						if ($deleteUsers == TRUE) {

							$Logs = array(
								'id' => "Kode [$newUserName]",
								'nama_akun' => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus data pengguna',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus data pengguna berhasil');
							$this->session->set_flashdata('msgSuccess_c', '1 data pengguna berhasil dihapus');
							redirect('admin_panel/data_pengguna');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus data pengguna gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus data pengguna dari database');
							redirect('admin_panel/data_pengguna/' . $Var . '/detail');
						}
					} else {

						$this->session->set_flashdata('msgError', 'Proses hapus data pengguna gagal');
						$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
						redirect('admin_panel/data_pengguna/' . $Var . '/detail');
					}
				} else {

					redirect('admin_panel/data_pengguna/' . $Var . '/detail');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doUserData_PMU()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID      = $this->session->userdata('userID');
			$userName    = $this->session->userdata('userName');
			$userRole    = $this->session->userdata('userRole');
			$checkResult = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$this->form_validation->set_rules('print_token', '', 'trim|required');
					$this->form_validation->set_rules('v_ClassCode', 'Kelas', 'required');

					if ($this->form_validation->run() == TRUE) {

						$classCode = $this->security->xss_clean($this->input->post('v_ClassCode', TRUE));

						if ($classCode == 'Semua Kelas') {

							$getUser = $this->M_Main->_specific('tbl_data_pengguna', array('id_pembayaran', 'nama_lengkap', 'username'), array('level' => 'Member'));

							$data['PageTitle'] = 'Akun Pengguna Aplikasi';
						} else {

							$getClass = $this->M_Main->_specific('tbl_data_kelas', array('nama_kelas', 'jurusan', 'tahun_ajaran'), array('kode_kelas' => $classCode), 1);

							if ($getClass->num_rows() >= 1) {

								foreach ($getClass->result() as $dataKelas) {

									$className  = $dataKelas->nama_kelas;
									$classMajor = $dataKelas->jurusan;
									$classYear  = $dataKelas->tahun_ajaran;
								}
							} else {
								$className  = NULL;
								$classMajor = NULL;
								$classYear  = NULL;
							}

							$getUser = $this->M_Main->_specific('tbl_data_pengguna', array('id_pembayaran', 'nama_lengkap', 'username'), array('level' => 'Member', 'kode_kelas' => $classCode));

							$data['PageTitle']   = 'Akun Pengguna Aplikasi ' . $className . ' ' . $classMajor . ' ' . $classYear;
						}

						if ($getUser->num_rows() >= 1) {

							foreach ($getUser->result() as $value) {

								$UserPaymentID = $value->id_pembayaran;
							}

							$data['appData']     = $this->M_Main->_getApps();
							$data['studentData'] = $this->M_Main->_specific('tbl_data_siswa', array('nama_kelas', 'jurusan', 'tahun_ajaran'), array('id_pembayaran' => $UserPaymentID));
							$data['UserData']    = $getUser;

							$this->load->view('Admin/page_data_pengguna_6', $data);
						} else {

							$this->session->set_flashdata('msgError', 'Proses cetak data pengguna gagal');
							$this->session->set_flashdata('msgError_c', 'Tidak ada data pengguna ditemukan');
							redirect('admin_panel/data_pengguna');
						}
					} else {

						redirect('admin_panel/data_pengguna');
					}
				} else {

					redirect('admin_panel/data_pengguna');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doUserData_PU($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$userID  = $this->security->xss_clean($Var);
					$getUser = $this->M_Main->_specific('tbl_data_pengguna', array('id_pembayaran', 'id_pengguna', 'username', 'nama_lengkap'), array('id_pengguna' => $userID, 'level' => 'Member'), 1);

					if ($getUser->num_rows() == 1) {

						foreach ($getUser->result() as $value) {

							$paymentID    = $value->id_pembayaran;
							$UserID   	  = $value->id_pengguna;
							$UserName     = $value->username;
							$UserFullName = $value->nama_lengkap;
						}

						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['UserName']     = $UserName;
						$data['PaymentID']    = $paymentID;
						$data['FullName']     = $UserFullName;
						$data['PageTitle']    = '#' . $UserID . ' Akun Pengguna Aplikasi ' . $UserFullName;
						$data['appData']      = $this->M_Main->_getApps();
						$data['studentData']  = $this->M_Main->_specific('tbl_data_siswa', array('nama_kelas', 'jurusan', 'tahun_ajaran', 'tempat_lahir', 'tanggal_lahir'), array('id_pembayaran' => $paymentID), 1);

						$this->load->view('Admin/page_data_pengguna_5', $data);
					} else {

						redirect('admin_panel/data_pengguna');
					}
				} else {

					redirect('admin_panel/data_pengguna');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageClassData()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$data['Maintenance']  = $Maintenance;
					$data['userFullName'] = $userFullName;
					$data['userPicture']  = $userPicture;
					$data['userRole']     = $userRole;
					$data['PageTitle'] 	  = $this->_getTitle() . ' | Master Data Kelas';
					$data['appData']      = $this->M_Main->_getApps();
					$data['countData'] 	  = $this->M_Main->_countPayments();
					$data['classData']    = $this->M_Main->_get('tbl_data_kelas', 'id_data')->num_rows();

					$this->load->view('Admin/page_data_kelas_1', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageClassData_CD($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Admin') {

					$classID  = $this->security->xss_clean($Var);
					$getClass = $this->M_Main->_specific('tbl_data_kelas', '*', array('id_data' => $classID), 1);

					if ($getClass->num_rows() == 1) {

						foreach ($getClass->result() as $value) {

							$classCode = $value->kode_kelas;
						}

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['ClassID']	  = $classID;
						$data['PageTitle'] 	  = $this->_getTitle() . ' | Detail Data Kelas';
						$data['appData']   	  = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();
						$data['StudentTotal'] = $this->M_Main->_specific('tbl_data_siswa', 'id_siswa', array('kode_kelas' => $classCode))->num_rows();
						$data['classData'] 	  = $getClass;

						$this->load->view('Admin/page_data_kelas_2', $data);
					} else {

						redirect('admin_panel/data_kelas');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageClassData_UC($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator') {

						$classID  = $this->security->xss_clean($Var);
						$getClass = $this->M_Main->_specific('tbl_data_kelas', '*', array('id_data' => $classID), 1);

						if ($getClass->num_rows() == 1) {

							$data['Maintenance']  = $Maintenance;
							$data['userFullName'] = $userFullName;
							$data['userPicture']  = $userPicture;
							$data['userRole']     = $userRole;
							$data['ClassID']      = $classID;
							$data['PageTitle']    = $this->_getTitle() . ' | Ubah Data Kelas';
							$data['appData']      = $this->M_Main->_getApps();
							$data['countData'] 	  = $this->M_Main->_countPayments();
							$data['classData']    = $getClass;

							$this->load->view('Admin/page_data_kelas_3', $data);
						} else {

							redirect('admin_panel/data_kelas');
						}
					} else {

						redirect('admin_panel/beranda');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doClassData_AC()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole     = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$this->form_validation->set_rules('v_ClassCode', 'Kode Kelas', 'trim|required|min_length[1]|max_length[15]');
					$this->form_validation->set_rules('v_ClassName', 'Nama Kelas', 'required|min_length[1]|max_length[35]');
					$this->form_validation->set_rules('v_ClassMajor', 'Nama Jurusan', 'max_length[35]');
					$this->form_validation->set_rules('v_ClassYear', 'Tahun Ajaran', 'trim|required|max_length[9]');

					$dateTime   = date('Y-m-d H:i:s');
					$classCode	= $this->security->xss_clean($this->input->post('v_ClassCode', TRUE));
					$className  = $this->security->xss_clean($this->input->post('v_ClassName', TRUE));
					$classMajor = $this->security->xss_clean($this->input->post('v_ClassMajor', TRUE));
					$classYear  = $this->security->xss_clean($this->input->post('v_ClassYear', TRUE));

					if ($this->form_validation->run() == TRUE) {

						$getClass = $this->M_Main->_specific('tbl_data_kelas', 'kode_kelas', array('kode_kelas' => $classCode), 1)->num_rows();

						if ($getClass == 0) {

							$arrClass = array(
								'kode_kelas'   => $classCode,
								'nama_kelas'   => $className,
								'jurusan'	   => $classMajor,
								'tahun_ajaran' => $classYear,
								'created_at'   => $dateTime
							);

							$inputClass = $this->M_Main->_add('tbl_data_kelas', $arrClass);

							if ($inputClass == TRUE) {

								$Logs = array(
									'id' => "Kode [$classCode]",
									'nama_akun' => $userName,
									'nama_lengkap' => $userFullName,
									'keterangan' => 'Berhasil menambahkan data kelas',
									'waktu' => $dateTime,
									'ip_address' => $this->input->ip_address(),
									'status' => 'Berhasil'
								);

								$this->M_Main->_add('tbl_data_log', $Logs);

								$this->session->set_flashdata('msgSuccess', 'Proses tambah data kelas berhasil');
								$this->session->set_flashdata('msgSuccess_c', 'Data kelas berhasil disimpan ke database');
								redirect('admin_panel/data_kelas');
							} else {

								$this->session->set_flashdata('msgError', 'Proses tambah data kelas gagal');
								$this->session->set_flashdata('msgError_c', 'Gagal menyimpan Data kelas ke database');
								redirect('admin_panel/data_kelas');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses tambah data kelas gagal');
							$this->session->set_flashdata('msgError_c', 'Kode kelas telah digunakan, silahkan periksa kembali');
							redirect('admin_panel/data_kelas');
						}
					} else {

						$this->pageClassData();
					}
				} else {

					redirect('admin_panel/data_kelas');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doClassData_UC($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole     = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$this->form_validation->set_rules('form_1', '', 'required|min_length[8]|max_length[64]');
					$this->form_validation->set_rules('v_ClassName', 'Nama Kelas', 'required|min_length[1]|max_length[35]');
					$this->form_validation->set_rules('v_ClassMajor', 'Nama Jurusan', 'max_length[35]');
					$this->form_validation->set_rules('v_ClassYear', 'Tahun Ajaran', 'trim|required|max_length[9]');

					$dateTime   = date('Y-m-d H:i:s');
					$classID	= $this->security->xss_clean($this->input->post('form_1', TRUE));
					$className  = $this->security->xss_clean($this->input->post('v_ClassName', TRUE));
					$classMajor = $this->security->xss_clean($this->input->post('v_ClassMajor', TRUE));
					$classYear  = $this->security->xss_clean($this->input->post('v_ClassYear', TRUE));
					$newClassID	= encryptor('decrypt', $classID);

					if ($this->form_validation->run() == TRUE) {

						$getClass = $this->M_Main->_specific('tbl_data_kelas', 'kode_kelas', array('id_data' => $newClassID), 1);

						if ($getClass->num_rows() == 1) {

							foreach ($getClass->result() as $value) {

								$classCode = $value->kode_kelas;
							}

							$arrClass = array(
								'nama_kelas'	=> $className,
								'jurusan'		=> $classMajor,
								'tahun_ajaran'	=> $classYear,
								'updated_at'	=> $dateTime
							);

							$updateClass = $this->M_Main->_update('tbl_data_kelas', $arrClass, array('id_data' => $newClassID));

							if ($updateClass == TRUE) {

								$Logs = array(
									'id' => "Kode [$classCode]",
									'nama_akun' => $userName,
									'nama_lengkap' => $userFullName,
									'keterangan' => 'Berhasil memperbarui data kelas',
									'waktu' => $dateTime,
									'ip_address' => $this->input->ip_address(),
									'status' => 'Berhasil'
								);

								$this->M_Main->_add('tbl_data_log', $Logs);

								$this->session->set_flashdata('msgSuccess', 'Proses ubah data kelas berhasil');
								$this->session->set_flashdata('msgSuccess_c', 'Data kelas berhasil diperbarui');
								redirect('admin_panel/data_kelas/' . $Var . '/detail');
							} else {

								$this->session->set_flashdata('msgError', 'Proses ubah data kelas gagal');
								$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data kelas dari database');
								redirect('admin_panel/data_kelas/' . $Var . '/edit');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses ubah data kelas gagal');
							$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
							redirect('admin_panel/data_kelas/' . $Var . '/edit');
						}
					} else {

						$this->pageClassData_UC($Var);
					}
				} else {

					redirect('admin_panel/data_kelas/' . $Var . '/detail');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doClassData_DMC()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$dateTime = date('Y-m-d H:i:s');
					$classID  = $_POST['ClassID'];

					if (empty($classID)) {

						$this->session->set_flashdata('msgError', 'Proses hapus data kelas gagal');
						$this->session->set_flashdata('msgError_c', 'Tidak ada data kelas yang dipilih');
						redirect('admin_panel/data_kelas');
					} else {

						$deleteClass = $this->M_Main->_deletes('tbl_data_kelas', 'id_data', $classID);

						if ($deleteClass > 0) {

							$Logs = array(
								'id' => "Total [$deleteClass]",
								'nama_akun'	=> $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus masal data kelas',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus data kelas berhasil');
							$this->session->set_flashdata('msgSuccess_c', $deleteClass . ' data kelas berhasil dihapus');
							redirect('admin_panel/data_kelas');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus data kelas gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus data kelas dari database');
							redirect('admin_panel/data_kelas');
						}
					}
				} else {

					redirect('admin_panel/data_kelas');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doClassData_DSC($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$dateTime = date('Y-m-d H:i:s');
					$classID  = encryptor('decrypt', $Var);

					$getClass = $this->M_Main->_specific('tbl_data_kelas', 'kode_kelas', array('id_data' => $classID), 1);

					if ($getClass->num_rows() == 1) {

						foreach ($getClass->result() as $value) {

							$classCode = $value->kode_kelas;
						}
					} else {

						$classCode = NULL;
					}

					$deleteClass = $this->M_Main->_delete('tbl_data_kelas', array('id_data' => $classID));

					if ($deleteClass == TRUE) {

						$Logs = array(
							'id' => "Kode [$classCode]",
							'nama_akun' => $userName,
							'nama_lengkap' => $userFullName,
							'keterangan' => 'Berhasil menghapus data kelas',
							'waktu' => $dateTime,
							'ip_address' => $this->input->ip_address(),
							'status' => 'Berhasil'
						);

						$this->M_Main->_add('tbl_data_log', $Logs);

						$this->session->set_flashdata('msgSuccess', 'Proses hapus data kelas berhasil');
						$this->session->set_flashdata('msgSuccess_c', '1 data kelas berhasil dihapus');
						redirect('admin_panel/data_kelas');
					} else {

						$this->session->set_flashdata('msgError', 'Proses hapus data kelas gagal');
						$this->session->set_flashdata('msgError_c', 'Gagal menghapus data kelas dari database');
						redirect('admin_panel/data_kelas');
					}
				} else {

					redirect('admin_panel/data_kelas');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doClassData_DC($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('form_2', '', 'trim|required|min_length[16]|max_length[64]');

					if ($this->form_validation->run() == TRUE) {

						$dateTime     = date('Y-m-d H:i:s');
						$classID      = $this->security->xss_clean($this->input->post('form_1'));
						$classCode    = $this->security->xss_clean($this->input->post('form_2'));
						$newClassID   = encryptor('decrypt', $classID);
						$newClassCode = encryptor('decrypt', $classCode);

						$deleteClass = $this->M_Main->_delete('tbl_data_kelas', array('id_data' => $newClassID, 'kode_kelas' => $newClassCode));

						if ($deleteClass == TRUE) {

							$Logs = array(
								'id' => "Kode [$newClassCode]",
								'nama_akun' => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus data kelas',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus data kelas berhasil');
							$this->session->set_flashdata('msgSuccess_c', '1 data kelas berhasil dihapus dari database');
							redirect('admin_panel/data_kelas');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus data kelas gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus data kelas dari database');
							redirect('admin_panel/data_kelas/' . $Var . '/detail');
						}
					} else {

						$this->session->set_flashdata('msgError', 'Proses hapus data kelas gagal');
						$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
						redirect('admin_panel/data_kelas/' . $Var . '/detail');
					}
				} else {

					redirect('admin_panel/data_kelas/' . $Var . '/detail');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageBillingTag()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$data['Maintenance']  = $Maintenance;
					$data['userFullName'] = $userFullName;
					$data['userPicture']  = $userPicture;
					$data['userRole']     = $userRole;
					$data['PageTitle'] 	  = $this->_getTitle() . ' | Master Label Tagihan';
					$data['appData']      = $this->M_Main->_getApps();
					$data['countData'] 	  = $this->M_Main->_countPayments();
					$data['billtagData']  = $this->M_Main->_get('tbl_label_tagihan', 'id_data');

					$this->load->view('Admin/page_data_label_1', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageBillingTag_TD($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$dataID = $this->security->xss_clean($Var);

					$getBillTag = $this->M_Main->_specific('tbl_label_tagihan', '*', array('id_data' => $dataID), 1);

					if ($getBillTag->num_rows() == 1) {

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['BTagID']		  = $dataID;
						$data['PageTitle'] 	  = $this->_getTitle() . ' | Detail Label Tagihan';
						$data['appData']  	  = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();
						$data['billtagData']  = $getBillTag;

						$this->load->view('Admin/page_data_label_2', $data);
					} else {

						redirect('admin_panel/label_tagihan');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageBillingTag_UT($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

						$dataID = $this->security->xss_clean($Var);

						$getBillTag = $this->M_Main->_specific('tbl_label_tagihan', '*', array('id_data' => $dataID), 1);

						if ($getBillTag->num_rows() == 1) {

							$data['Maintenance']  = $Maintenance;
							$data['userFullName'] = $userFullName;
							$data['userPicture']  = $userPicture;
							$data['userRole']     = $userRole;
							$data['BillTagID']    = $Var;
							$data['PageTitle'] 	  = $this->_getTitle() . ' | Ubah Label Tagihan';
							$data['appData']  	  = $this->M_Main->_getApps();
							$data['countData'] 	  = $this->M_Main->_countPayments();
							$data['billtagData']  = $getBillTag;

							$this->load->view('Admin/page_data_label_3', $data);
						} else {

							redirect('admin_panel/label_tagihan');
						}
					} else {

						redirect('admin_panel/beranda');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillingTag_AT()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('v_BTagCode', 'Kode Tagihan', 'trim|required|min_length[1]|max_length[15]');
					$this->form_validation->set_rules('v_BTagName', 'Nama Tagihan', 'required|min_length[3]|max_length[128]');
					$this->form_validation->set_rules('v_BTagCat', 'Kategori Tagihan', 'required');
					$this->form_validation->set_rules('v_BTagCost', 'Biaya Tagihan', 'trim|required|numeric|min_length[4]|max_length[12]');

					$dateTime    = date('Y-m-d H:i:s');
					$billTagCode = $this->security->xss_clean($this->input->post('v_BTagCode', TRUE));
					$BTagName    = $this->security->xss_clean($this->input->post('v_BTagName', TRUE));
					$BTagCat     = $this->security->xss_clean($this->input->post('v_BTagCat', TRUE));
					$BTagCost    = $this->security->xss_clean($this->input->post('v_BTagCost', TRUE));

					if ($this->form_validation->run() == TRUE) {

						$getBillTag = $this->M_Main->_specific('tbl_label_tagihan', 'kode_tagihan', array('kode_tagihan' => $billTagCode), 1);

						if ($getBillTag->num_rows() < 1) {

							$MinBillCost = $this->_getSystem('minimal_biaya_tagihan');

							if ($BTagCost >= $MinBillCost) {

								$arrBTags = array(
									'kode_tagihan' => $billTagCode,
									'nama_tagihan' => $BTagName,
									'kategori'     => $BTagCat,
									'total_biaya'  => $BTagCost,
									'created_at'   => $dateTime
								);

								$inputBillTags = $this->M_Main->_add('tbl_label_tagihan', $arrBTags, array('kode_tagihan' => $billTagCode));

								if ($inputBillTags == TRUE) {

									$Logs = array(
										'id' => "Kode [$billTagCode]",
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil menambah data label tagihan',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);

									$this->session->set_flashdata('msgSuccess', 'Proses tambah label tagihan berhasil');
									$this->session->set_flashdata('msgSuccess_c', 'Label tagihan berhasil disimpan ke database');
									redirect('admin_panel/label_tagihan');
								} else {

									$this->session->set_flashdata('msgError', 'Proses tambah label tagihan gagal');
									$this->session->set_flashdata('msgError_c', 'Gagal menyimpan label tagihan ke database');
									redirect('admin_panel/label_tagihan');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses tambah label tagihan gagal');
								$this->session->set_flashdata('msgError_c', 'Minimal biaya tagihan adalah Rp. ' . number_format($MinBillCost));
								redirect('admin_panel/label_tagihan');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses tambah label tagihan gagal');
							$this->session->set_flashdata('msgError_c', 'Kode tagihan sudah digunakan, silahkan periksa kembali');
							redirect('admin_panel/label_tagihan');
						}
					} else {

						$this->pageBillingTag();
					}
				} else {

					redirect('admin_panel/label_tagihan');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillingTag_UT($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');

			$checkResult = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('form_2', '', 'trim|required');
					$this->form_validation->set_rules('v_BTagName', 'Nama Tagihan', 'required|min_length[3]|max_length[35]');
					$this->form_validation->set_rules('v_BTagCat', 'Kategori Tagihan', 'required');
					$this->form_validation->set_rules('v_BTagCost', 'Biaya Tagihan', 'trim|required|numeric|min_length[4]|max_length[12]');

					$dateTime  = date('Y-m-d H:i:s');
					$billTagID = $this->security->xss_clean($this->input->post('form_1', TRUE));
					$BTagCode  = $this->security->xss_clean($this->input->post('form_2', TRUE));
					$BTagName  = $this->security->xss_clean($this->input->post('v_BTagName', TRUE));
					$BTagCat   = $this->security->xss_clean($this->input->post('v_BTagCat', TRUE));
					$BTagCost  = $this->security->xss_clean($this->input->post('v_BTagCost', TRUE));

					$newBillTagID = encryptor('decrypt', $billTagID);

					if ($this->form_validation->run() == TRUE) {

						$getBillTag = $this->M_Main->_specific('tbl_label_tagihan', 'id_data', array('id_data' => $newBillTagID), 1);

						if ($getBillTag->num_rows() == 1) {

							$MinBillCost = $this->_getSystem('minimal_biaya_tagihan');

							if ($BTagCost >= $MinBillCost) {

								$arrBTags = array(
									'nama_tagihan' => $BTagName,
									'kategori'     => $BTagCat,
									'total_biaya'  => $BTagCost,
									'updated_at'   => $dateTime
								);

								$updateBillTags = $this->M_Main->_update('tbl_label_tagihan', $arrBTags, array('id_data' => $newBillTagID));

								if ($updateBillTags == TRUE) {

									$Logs = array(
										'id' => "Kode [$BTagCode]",
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil memperbarui data label tagihan',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);

									$this->session->set_flashdata('msgSuccess', 'Proses ubah label tagihan berhasil');
									$this->session->set_flashdata('msgSuccess_c', 'Label tagihan berhasil diperbarui');
									redirect('admin_panel/label_tagihan/' . $Var . '/detail');
								} else {

									$this->session->set_flashdata('msgError', 'Proses ubah label tagihan gagal');
									$this->session->set_flashdata('msgError_c', 'Gagal memperbarui label tagihan dari database');
									redirect('admin_panel/label_tagihan/' . $Var . '/edit');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses ubah label tagihan gagal');
								$this->session->set_flashdata('msgError_c', 'Minimal biaya tagihan adalah Rp. ' . number_format($MinBillCost));
								redirect('admin_panel/label_tagihan/' . $Var . '/edit');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses ubah label tagihan gagal');
							$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
							redirect('admin_panel/label_tagihan/' . $Var . '/edit');
						}
					} else {

						$this->pageBillingTag_UT($Var);
					}
				} else {

					redirect('admin_panel/label_tagihan/' . $Var . '/detail');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillingTag_DMT()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$dateTime  = date('Y-m-d H:i:s');
					$billTagID = $_POST['TagID'];

					if (empty($billTagID)) {

						$this->session->set_flashdata('msgError', 'Proses hapus label tagihan gagal');
						$this->session->set_flashdata('msgError_c', 'Tidak ada label tagihan yang dipilih');
						redirect('admin_panel/label_tagihan');
					} else {

						$deleteBillTags = $this->M_Main->_deletes('tbl_label_tagihan', 'id_data', $billTagID);

						if ($deleteBillTags > 0) {

							$Logs = array(
								'id' => "Total [$deleteBillTags]",
								'nama_akun' => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus masal data label tagihan',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus label tagihan berhasil');
							$this->session->set_flashdata('msgSuccess_c', $deleteBillTags . ' label tagihan berhasil dihapus');
							redirect('admin_panel/label_tagihan');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus label tagihan gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus label tagihan dari database');
							redirect('admin_panel/label_tagihan');
						}
					}
				} else {

					redirect('admin_panel/label_tagihan');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillingTag_DST($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');

			$checkResult = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$dateTime  = date('Y-m-d H:i:s');
					$billTagID = encryptor('decrypt', $Var);

					$getLabel = $this->M_Main->_specific('tbl_label_tagihan', 'kode_tagihan', array('id_data' => $billTagID), 1);

					if ($getLabel->num_rows() == 1) {

						foreach ($getLabel->result() as $value) {

							$billTagCode = $value->kode_tagihan;
						}
					}

					$deleteResult = $this->M_Main->_delete('tbl_label_tagihan', array('id_data' => $billTagID));

					if ($deleteResult == TRUE) {

						$Logs = array(
							'id' => "Kode [$billTagCode]",
							'nama_akun' => $userName,
							'nama_lengkap' => $userFullName,
							'keterangan' => 'Berhasil menghapus data label tagihan',
							'waktu' => $dateTime,
							'ip_address' => $this->input->ip_address(),
							'status' => 'Berhasil'
						);

						$this->M_Main->_add('tbl_data_log', $Logs);

						$this->session->set_flashdata('msgSuccess', 'Proses hapus label tagihan berhasil');
						$this->session->set_flashdata('msgSuccess_c', '1 label tagihan berhasil dihapus dari database');
						redirect('admin_panel/label_tagihan');
					} else {

						$this->session->set_flashdata('msgError', 'Proses hapus label tagihan gagal');
						$this->session->set_flashdata('msgError_c', 'Gagal menghapus label tagihan dari database');
						redirect('admin_panel/label_tagihan');
					}
				} else {

					redirect('admin_panel/label_tagihan');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBillingTag_DT($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('form_2', '', 'trim|required|min_length[16]|max_length[64]');

					if ($this->form_validation->run() == TRUE) {

						$dateTime       = date('Y-m-d H:i:s');
						$billTagID      = $this->security->xss_clean($this->input->post('form_1'));
						$billTagCode    = $this->security->xss_clean($this->input->post('form_2'));
						$newBillTagID   = encryptor('decrypt', $billTagID);
						$newBillTagCode = encryptor('decrypt', $billTagCode);

						$deleteBillTags = $this->M_Main->_delete('tbl_label_tagihan', array('id_data' => $newBillTagID, 'kode_tagihan' => $newBillTagCode));

						if ($deleteBillTags == TRUE) {

							$Logs = array(
								'id' => "Kode [$newBillTagCode]",
								'nama_akun' => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus data label tagihan',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus label tagihan berhasil');
							$this->session->set_flashdata('msgSuccess_c', '1 label tagihan berhasil dihapus dari database');
							redirect('admin_panel/label_tagihan');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus label tagihan gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus label tagihan dari database');
							redirect('admin_panel/label_tagihan/' . $Var . '/detail');
						}
					} else {

						redirect('admin_panel/label_tagihan/' . $Var . '/detail');
					}
				} else {

					redirect('admin_panel/label_tagihan/' . $Var . '/detail');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageBankData()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$data['Maintenance']  = $Maintenance;
					$data['userFullName'] = $userFullName;
					$data['userPicture']  = $userPicture;
					$data['userRole']     = $userRole;
					$data['PageTitle']    = $this->_getTitle() . ' | Daftar Bank Pembayaran';
					$data['appData']      = $this->M_Main->_getApps();
					$data['countData']	  = $this->M_Main->_countPayments();
					$data['bankData']     = $this->M_Main->_get('tbl_data_bank', array('id_data', 'nama_pemilik', 'nama_bank', 'nomor_rekening', 'nama_kcp', 'url_mbanking', 'logo_bank', 'status'))->result();

					$this->load->view('Admin/page_data_bank_1', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageBankData_BD($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$BankID = $this->security->xss_clean($Var);
					$getBank = $this->M_Main->_specific('tbl_data_bank', '*', array('id_data' => $BankID), 1);

					if ($getBank->num_rows() == 1) {

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['PageTitle']    = $this->_getTitle() . ' | Detail Bank Pembayaran';
						$data['appData']      = $this->M_Main->_getApps();
						$data['countData']	  = $this->M_Main->_countPayments();
						$data['bankData']     = $getBank;

						$this->load->view('Admin/page_data_bank_2', $data);
					} else {

						redirect('admin_panel/data_bank');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageBankData_UB($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');

			$Maintenance = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$BankID = $this->security->xss_clean($Var);
					$getBank = $this->M_Main->_specific('tbl_data_bank', '*', array('id_data' => $BankID), 1);

					if ($getBank->num_rows() == 1) {

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['BankID']       = $BankID;
						$data['PageTitle']    = $this->_getTitle() . ' | Ubah Data Bank';
						$data['appData']      = $this->M_Main->_getApps();
						$data['countData']	  = $this->M_Main->_countPayments();
						$data['bankData']     = $getBank;

						$this->load->view('Admin/page_data_bank_3', $data);
					} else {

						redirect('admin_panel/data_bank');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBankData_AB()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');

			$checkResult = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('v_BankCode', 'Kode Bank', 'trim|max_length[16]');
					$this->form_validation->set_rules('v_BankName', 'Nama Bank', 'required|min_length[3]|max_length[32]');
					$this->form_validation->set_rules('v_BankOName', 'Nama KCP', 'required|min_length[3]|max_length[64]');
					$this->form_validation->set_rules('v_BankUName', 'Nama Pemilik Rekening', 'required|min_length[3]|max_length[64]');
					$this->form_validation->set_rules('v_BankNumber', 'Nomor Rekening', 'trim|required|numeric|min_length[6]|max_length[16]');
					$this->form_validation->set_rules('v_BankUrl', 'URL Internet Banking Web', 'min_length[5]|max_length[256]');
					$this->form_validation->set_rules('v_BankStatus', 'Status Bank', 'required');

					$dateTime 	= date('Y-m-d H:i:s');
					$BankCode 	= $this->security->xss_clean($this->input->post('v_BankCode', TRUE));
					$BankName 	= $this->security->xss_clean($this->input->post('v_BankName', TRUE));
					$BankOName  = $this->security->xss_clean($this->input->post('v_BankOName', TRUE));
					$BankUName  = $this->security->xss_clean($this->input->post('v_BankUName', TRUE));
					$BankNumber = $this->security->xss_clean($this->input->post('v_BankNumber', TRUE));
					$BankUrl 	= $this->security->xss_clean($this->input->post('v_BankUrl', TRUE));
					$BankStatus	= $this->security->xss_clean($this->input->post('v_BankStatus', TRUE));

					if ($this->form_validation->run() == TRUE) {

						if (empty($_FILES['v_BankLogo']['name'])) {

							if ($BankName == 'BCA') {
								$BankLogo = 'bank-bca.png';
							} elseif ($BankName == 'Mandiri') {
								$BankLogo = 'bank-mandiri.png';
							} elseif ($BankName == 'BNI') {
								$BankLogo = 'bank-bni.png';
							} elseif ($BankName == 'BRI') {
								$BankLogo = 'bank-bri.png';
							} elseif ($BankName == 'BCA Syariah') {
								$BankLogo = 'bank-bca-syariah.png';
							} elseif ($BankName == 'Mandiri Syariah') {
								$BankLogo = 'bank-mandiri-syariah.png';
							} else {
								$BankLogo = 'logo-bank.png';
							}
						}

						$newBankStatus = $BankStatus == 'Aktif' ? 1 : 0;

						if (!empty($_FILES['v_BankLogo']['name'])) {

							$config['file_name']	 = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0987654321"), 0, 16);
							$config['upload_path']   = 'media/upload/admin/images/bank/';
							$config['allowed_types'] = 'jpg|jpeg|png';
							$config['max_size']      = 2000;
							$config['overwrite']	 = true;

							$this->load->library('upload', $config);

							if ($this->upload->do_upload('v_BankLogo')) {

								$BankLogo = $config['file_name'] . $this->upload->data('file_ext');

								$arrBanks = array(
									'kode_bank'		 => $BankCode,
									'nama_bank'		 => $BankName,
									'nama_kcp'		 => $BankOName,
									'nama_pemilik' 	 => $BankUName,
									'nomor_rekening' => $BankNumber,
									'url_mbanking'	 => $BankUrl,
									'logo_bank'		 => $BankLogo,
									'status'		 => $newBankStatus,
									'created_at'	 => $dateTime
								);

								$inputBanks = $this->M_Main->_add('tbl_data_bank', $arrBanks);

								if ($inputBanks == TRUE) {

									$Logs = array(
										'id' => "Kode [$BankName ($BankNumber)]",
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil menambah data bank pembayaran',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);

									$this->session->set_flashdata('msgSuccess', 'Proses tambah data bank pembayaran berhasil');
									$this->session->set_flashdata('msgSuccess_c', 'Data bank pembayaran berhasil disimpan ke database');
									redirect('admin_panel/data_bank');
								} else {

									$this->session->set_flashdata('msgError', 'Proses ubah data bank pembayaran gagal');
									$this->session->set_flashdata('msgError_c', 'Gagal menyimpan data bank pembayaran dari database');
									redirect('admin_panel/data_bank');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses ubah data bank pembayaran gagal');
								$this->session->set_flashdata('msgError_c', $this->upload->display_errors());
								redirect('admin_panel/data_bank');
							}
						} else {

							$arrBanks = array(
								'kode_bank'		 => $BankCode,
								'nama_bank'		 => $BankName,
								'nama_kcp'		 => $BankOName,
								'nama_pemilik' 	 => $BankUName,
								'nomor_rekening' => $BankNumber,
								'url_mbanking'	 => $BankUrl,
								'logo_bank'		 => $BankLogo,
								'status'		 => $newBankStatus,
								'created_at'	 => $dateTime
							);

							$inputBanks = $this->M_Main->_add('tbl_data_bank', $arrBanks);

							if ($inputBanks == TRUE) {

								$Logs = array(
									'id' => "Kode [$BankName ($BankNumber)]",
									'nama_akun' => $userName,
									'nama_lengkap' => $userFullName,
									'keterangan' => 'Berhasil menambah data bank pembayaran',
									'waktu' => $dateTime,
									'ip_address' => $this->input->ip_address(),
									'status' => 'Berhasil'
								);

								$this->M_Main->_add('tbl_data_log', $Logs);

								$this->session->set_flashdata('msgSuccess', 'Proses tambah data bank pembayaran berhasil');
								$this->session->set_flashdata('msgSuccess_c', 'Data bank pembayaran berhasil disimpan ke database');
								redirect('admin_panel/data_bank');
							} else {

								$this->session->set_flashdata('msgError', 'Proses ubah data bank pembayaran gagal');
								$this->session->set_flashdata('msgError_c', 'Gagal menyimpan data bank pembayaran dari database');
								redirect('admin_panel/data_bank');
							}
						}
					} else {

						$this->pageBankData();
					}
				} else {

					redirect('admin_panel/data_bank');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBankData_UB($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');

			$checkResult = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('v_BankCode', 'Kode Bank', 'trim|max_length[6]');
					$this->form_validation->set_rules('v_BankName', 'Nama Bank', 'required|min_length[3]|max_length[25]');
					$this->form_validation->set_rules('v_BankOName', 'Nama KCP', 'required|min_length[3]|max_length[35]');
					$this->form_validation->set_rules('v_BankUName', 'Nama Pemilik Rekening', 'required|min_length[3]|max_length[30]');
					$this->form_validation->set_rules('v_BankNumber', 'Nomor Rekening', 'trim|required|numeric|min_length[6]|max_length[15]');
					$this->form_validation->set_rules('v_BankUrl', 'URL Internet Banking Web', 'min_length[5]|max_length[256]');
					$this->form_validation->set_rules('v_BankStatus', 'Status Bank', 'required');

					$dateTime 	= date('Y-m-d H:i:s');
					$BankID 	= $this->security->xss_clean($this->input->post('form_1', TRUE));
					$BankCode 	= $this->security->xss_clean($this->input->post('v_BankCode', TRUE));
					$BankName 	= $this->security->xss_clean($this->input->post('v_BankName', TRUE));
					$BankOName  = $this->security->xss_clean($this->input->post('v_BankOName', TRUE));
					$BankUName  = $this->security->xss_clean($this->input->post('v_BankUName', TRUE));
					$BankNumber = $this->security->xss_clean($this->input->post('v_BankNumber', TRUE));
					$BankUrl 	= $this->security->xss_clean($this->input->post('v_BankUrl', TRUE));
					$BankStatus	= $this->security->xss_clean($this->input->post('v_BankStatus', TRUE));

					if ($this->form_validation->run() == TRUE) {

						$newBankStatus = $BankStatus == 'Aktif' ? 1 : 0;

						$newBankID = encryptor('decrypt', $BankID);

						$getBank = $this->M_Main->_specific('tbl_data_bank', 'id_data', array('id_data' => $newBankID), 1);

						if ($getBank->num_rows() == 1) {

							if (!empty($_FILES['v_BankLogo']['name'])) {

								$config['file_name']	 = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0987654321"), 0, 16);
								$config['upload_path']   = 'media/upload/admin/images/bank/';
								$config['allowed_types'] = 'jpg|jpeg|png';
								$config['max_size']      = 2000;
								$config['overwrite']	 = true;

								$this->load->library('upload', $config);

								if ($this->upload->do_upload('v_BankLogo')) {

									$BankLogo = $config['file_name'] . $this->upload->data('file_ext');

									$arrBanks = array(
										'kode_bank'		 => $BankCode,
										'nama_bank'		 => $BankName,
										'nama_kcp'		 => $BankOName,
										'nama_pemilik' 	 => $BankUName,
										'nomor_rekening' => $BankNumber,
										'url_mbanking'	 => $BankUrl,
										'logo_bank'		 => $BankLogo,
										'status'		 => $newBankStatus,
										'updated_at'	 => $dateTime
									);

									$updateBanks = $this->M_Main->_update('tbl_data_bank', $arrBanks, array('id_data' => $newBankID));

									if ($updateBanks == TRUE) {

										$Logs = array(
											'id' => "Kode [$BankName ($BankNumber)]",
											'nama_akun' => $userName,
											'nama_lengkap' => $userFullName,
											'keterangan' => 'Berhasil merubah data bank pembayaran',
											'waktu' => $dateTime,
											'ip_address' => $this->input->ip_address(),
											'status' => 'Berhasil'
										);

										$this->M_Main->_add('tbl_data_log', $Logs);

										$this->session->set_flashdata('msgSuccess', 'Proses ubah data bank pembayaran berhasil');
										$this->session->set_flashdata('msgSuccess_c', 'Data bank pembayaran berhasil diperbarui');
										redirect('admin_panel/data_bank/' . $Var . '/detail');
									} else {

										$this->session->set_flashdata('msgError', 'Proses ubah data bank pembayaran gagal');
										$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data bank pembayaran dari database');
										redirect('admin_panel/data_bank/' . $Var . '/edit');
									}
								} else {

									$this->session->set_flashdata('msgError', 'Proses ubah data bank pembayaran gagal');
									$this->session->set_flashdata('msgError_c', $this->upload->display_errors());
									redirect('admin_panel/data_bank/' . $Var . '/edit');
								}
							} else {

								$arrBanks = array(
									'kode_bank'			=> $BankCode,
									'nama_bank'			=> $BankName,
									'nama_kcp'			=> $BankOName,
									'nama_pemilik' 	 	=> $BankUName,
									'nomor_rekening'	=> $BankNumber,
									'url_mbanking'		=> $BankUrl,
									'status'			=> $newBankStatus,
									'updated_at'		=> $dateTime
								);

								$updateResult = $this->M_Main->_update('tbl_data_bank', $arrBanks, array('id_data' => $newBankID));

								if ($updateResult == TRUE) {

									$Logs = array(
										'id' => "Kode [$BankName ($BankNumber)]",
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil merubah data bank pembayaran',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);

									$this->session->set_flashdata('msgSuccess', 'Proses ubah data bank pembayaran berhasil');
									$this->session->set_flashdata('msgSuccess_c', 'Data bank pembayaran berhasil diperbarui');
									redirect('admin_panel/data_bank/' . $Var . '/detail');
								} else {

									$this->session->set_flashdata('msgError', 'Proses ubah data bank pembayaran gagal');
									$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data bank pembayaran dari database');
									redirect('admin_panel/data_bank/' . $Var . '/edit');
								}
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses ubah data bank pembayaran gagal');
							$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
							redirect('admin_panel/data_bank/' . $Var . '/edit');
						}
					} else {

						$this->pageBankData_UB($Var);
					}
				} else {

					redirect('admin_panel/data_bank/' . $Var . '/detail');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doBankData_DB($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');

			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('form_2', '', 'trim|required|min_length[16]|max_length[64]');

					if ($this->form_validation->run() == TRUE) {

						$dateTime    = date('Y-m-d H:i:s');
						$BankID      = $this->security->xss_clean($this->input->post('form_1'));
						$BankCode    = $this->security->xss_clean($this->input->post('form_2'));
						$newBankID   = encryptor('decrypt', $BankID);
						$newBankCode = encryptor('decrypt', $BankCode);

						$deleteBanks = $this->M_Main->_delete('tbl_data_bank', array('id_data' => $newBankID));

						if ($deleteBanks == TRUE) {

							$Logs = array(
								'id' => "Kode [$newBankCode]",
								'nama_akun' => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus data bank pembayaran',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus data bank pembayaran berhasil');
							$this->session->set_flashdata('msgSuccess_c', 'Data bank pembayaran berhasil dihapus');
							redirect('admin_panel/data_bank');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus data bank pembayaran gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus data bank pembayaran dari database');
							redirect('admin_panel/data_bank/' . $Var . '/detail');
						}
					} else {

						$this->session->set_flashdata('msgError', 'Proses hapus data bank pembayaran gagal');
						$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
						redirect('admin_panel/data_bank/' . $Var . '/detail');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pagePrintReport()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$data['Maintenance']  = $Maintenance;
					$data['userFullName'] = $userFullName;
					$data['userPicture']  = $userPicture;
					$data['userRole']     = $userRole;
					$data['PageTitle']    = $this->_getTitle() . ' | Cetak Data Laporan';
					$data['appData']      = $this->M_Main->_getApps();
					$data['countData'] 	  = $this->M_Main->_countPayments();
					$data['classData']    = $this->M_Main->_get('tbl_data_kelas', array('kode_kelas', 'nama_kelas', 'jurusan', 'tahun_ajaran'));
					$data['studentData']  = $this->M_Main->_get('tbl_data_siswa', 'id_siswa')->num_rows();
					$data['billtagData']  = $this->M_Main->_get('tbl_label_tagihan', array('kode_tagihan', 'nama_tagihan', 'total_biaya'));
					$data['billPeriod']   = $this->M_Main->_groups('tbl_data_tagihan', 'periode');
					$data['Paymentyear']  = $this->M_Main->_groups('tbl_data_pembayaran', 'tahun_pembayaran', array('status' => 'Lunas'));

					$this->load->view('Admin/page_laporan', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doPrintReport()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

					$this->form_validation->set_rules('DataLaporan', 'Data Laporan', 'trim|required');

					$dataLaporan 	= $this->security->xss_clean($this->input->post('DataLaporan', TRUE));
					$billTag 	 	= $this->security->xss_clean($this->input->post('BillTag', TRUE));
					$transStatus 	= $this->security->xss_clean($this->input->post('StatusTrans', TRUE));
					$billStatus  	= $this->security->xss_clean($this->input->post('billStatus', TRUE));
					$billPeriod  	= $this->security->xss_clean($this->input->post('billPeriod', TRUE));
					$IncomePeriod   = $this->security->xss_clean($this->input->post('IncomePeriod', TRUE));
					$IncomePerDay   = $this->security->xss_clean($this->input->post('IncomePerDay', TRUE));
					$IncomePerMonth = $this->security->xss_clean($this->input->post('IncomePerMonth', TRUE));
					$IncomeYear     = $this->security->xss_clean($this->input->post('IncomeYear', TRUE));
					$classCode   	= $this->security->xss_clean($this->input->post('ClassCode', TRUE));
					$studentID   	= $this->security->xss_clean($this->input->post('StudentID', TRUE));
					$dateFrom 	 	= $this->security->xss_clean($this->input->post('dateFrom', TRUE));
					$dateTo 	 	= $this->security->xss_clean($this->input->post('dateTo', TRUE));
					$printType 	 	= $this->security->xss_clean($this->input->post('printType', TRUE));

					if ($this->form_validation->run() == TRUE) {

						$datePeriode = date('d', strtotime($dateFrom)) . "-" . dateind(date('m', strtotime($dateFrom))) . "-" . date('Y', strtotime($dateFrom)) . " s/d " . date('d', strtotime($dateTo)) . "-" . dateind(date('m', strtotime($dateTo))) . "-" . date('Y', strtotime($dateTo));

						if ($dataLaporan == 'type-at') {

							$transactionTotal = $this->M_Main->cTransData($classCode, $studentID, $transStatus, $dateFrom, $dateTo, $printType);

							if ($transactionTotal >= 1) {

								if ($classCode != 'Semua') {

									$getClass = $this->M_Main->_specific('tbl_data_kelas', array('nama_kelas', 'tahun_ajaran'), array('kode_kelas' => $classCode));

									if ($getClass->num_rows() >= 1) {

										foreach ($getClass->result() as $value) {

											$className  = $value->nama_kelas;
											$classYear  = $value->tahun_ajaran;
										}
									} else {
										$className = '-';
										$classYear = '-';
									}
								} else {
									$className = '-';
									$classYear = '-';
								}

								$appData = $this->M_Main->_getApps();

								$SchName  = $appData['schName'];
								$SchAddr  = $appData['schAddress'];
								$SchPhone = $appData['schPhone'];
								$SchEmail = $appData['schEmail'];

								$SchName = strtoupper($SchName);
								$SchInfo = "\r$SchAddr\rTelepon: $SchPhone Email: $SchEmail";
								$DocInfo = "LAPORAN DATA TRANSAKSI\r\rFilter Kelas : $classCode\rNama Kelas : $className\rTahun Ajaran : $classYear";

								$object = new PHPExcel();
								$object->setActiveSheetIndex(0);
								$object->getActiveSheet()->setTitle("LAPORAN DATA TRANSAKSI");
								$object->setActiveSheetIndex(0)->setCellValue('A1', $SchName);
								$object->setActiveSheetIndex(0)->setCellValue('A2', $SchInfo);
								$object->setActiveSheetIndex(0)->setCellValue('A3', $DocInfo);
								$object->getDefaultStyle()->applyFromArray(array(
									'font' => array(
										'bold' => FALSE,
										'size' => 9,
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A1:K1')->applyFromArray(array(
									'font' => array(
										'bold' => TRUE,
										'size' => 14,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A1:K1')->getBorders()->getTop()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A1:K1')->getBorders()->getLeft()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A1:K1')->getBorders()->getRight()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A2:K2')->applyFromArray(array(
									'font' => array(
										'bold' => FALSE,
										'size' => 8,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A2:K2')->getBorders()->getLeft()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A2:K2')->getBorders()->getRight()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A3:K3')->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
									'fill' => array(
										'type' => PHPExcel_Style_Fill::FILL_SOLID,
										'color' => array(
											'rgb' => 'f2f2f2'
										)
									),
									'font' => array(
										'bold' => FALSE,
										'size' => 7.5,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A4:K4')->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
									'fill' => array(
										'type' => PHPExcel_Style_Fill::FILL_SOLID,
										'color' => array(
											'rgb' => '92d050'
										)
									),
									'font' => array(
										'bold' => TRUE,
										'size' => 8,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->mergeCells('A1:K1');
								$object->getActiveSheet()->mergeCells('A2:K2');
								$object->getActiveSheet()->mergeCells('A3:K3');
								$object->getActiveSheet()->getRowDimension('1')->setRowHeight(30);
								$object->getActiveSheet()->getRowDimension('2')->setRowHeight(35);
								$object->getActiveSheet()->getRowDimension('3')->setRowHeight(65);
								$object->getActiveSheet()->getRowDimension('4')->setRowHeight(25);
								$object->getActiveSheet()->getStyle('A2')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('A3')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('A')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('A3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('A4:K4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('A1:K1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_BOTTOM);
								$object->getActiveSheet()->getStyle('A2:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
								$object->getActiveSheet()->getStyle('A3:K3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
								$object->getActiveSheet()->getStyle('A4:K4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
								$object->getActiveSheet()->getStyle('E')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('C:D')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('F:J')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('A:D')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
								$object->getActiveSheet()->getStyle('F:K')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
								$object->getActiveSheet()->getColumnDimension('A')->setWidth(7);	// NO
								$object->getActiveSheet()->getColumnDimension('B')->setWidth(35);	// Nama Siswa/i
								$object->getActiveSheet()->getColumnDimension('C')->setWidth(20);	// Nama Kelas
								$object->getActiveSheet()->getColumnDimension('D')->setWidth(20);	// T.A (Tahun AJaran)
								$object->getActiveSheet()->getColumnDimension('E')->setWidth(25);	// Pembayaran Tagihan
								$object->getActiveSheet()->getColumnDimension('F')->setWidth(25);	// Kode Pembayaran
								$object->getActiveSheet()->getColumnDimension('G')->setWidth(25);	// Metode Pembayaran
								$object->getActiveSheet()->getColumnDimension('H')->setWidth(25);	// Waktu Transaksi
								$object->getActiveSheet()->getColumnDimension('I')->setWidth(15);	// Jumlah
								$object->getActiveSheet()->getColumnDimension('J')->setWidth(15);	// Status
								$object->getActiveSheet()->getColumnDimension('K')->setWidth(35);	// Admin Pemroses

								$table_columns = array(
									"No",
									"Nama Siswa/i",
									"Nama Kelas",
									"T.A",
									"Pembayaran Tagihan",
									"Kode Pembayaran",
									"Metode Pembayaran",
									"Waktu Transaksi",
									"Jumlah",
									"Status",
									"Admin Pemroses"
								);

								$column = 0;

								foreach ($table_columns as $field) {
									$object->getActiveSheet()->setCellValueByColumnAndRow($column, 4, $field);
									$column++;
								}

								$excel_row = 5;
								$nomor 	   = 1;

								$getTrans = $this->M_Main->gTransData($classCode, $studentID, $transStatus, $dateFrom, $dateTo, $printType);

								foreach ($getTrans as $value) {;

									$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $nomor++);
									$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value->nama_siswa);
									$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value->nama_kelas);
									$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value->tahun_ajaran);
									$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value->pembayaran_tagihan);
									$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $value->kode_pembayaran);
									$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $value->metode_pembayaran);
									$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $value->waktu_transaksi);
									$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $value->total_pembayaran);
									$object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $value->status);
									$object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $value->nama_staff);
									$excel_row++;

									$countTotal[] = $value->total_pembayaran;
								}

								if ($printType == 'type-1') {

									$StaffName = $userFullName;
								} else {

									$StaffName = 'Seluruh Admin';
								}

								if (isset($countTotal)) {

									$countTotal = array_sum($countTotal);
								} else {

									$countTotal = 0;
								}

								if ($classCode == 'Semua') {

									$FileName = "Laporan Data Transaksi Periode $dateFrom s.d $dateTo";
								} else {

									if ($studentID == 'Semua') {

										$FileName = "Laporan Data Transaksi Kelas $className $classYear Periode $dateFrom s.d $dateTo";
									} else {

										$FileName = "Laporan Data Transaksi Kelas $className $classYear Periode $dateFrom s.d $dateTo";
									}
								}

								$LastRow = $object->setActiveSheetIndex(0)->getHighestRow() + 1;
								$LastRow2 = $LastRow + 1;
								$LastRow3 = $LastRow2 + 1;
								$LastRow4 = $LastRow3 + 1;
								$LastRow5 = $LastRow4 + 1;

								$object->getActiveSheet()->getStyle('A5' . ':K' . $LastRow)->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
								));
								$object->getActiveSheet()->mergeCells('A' . $LastRow . ':K' . $LastRow);
								$object->getActiveSheet()->getStyle('A' . $LastRow . ':K' . $LastRow)->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
									'fill' => array(
										'type' => PHPExcel_Style_Fill::FILL_SOLID,
										'color' => array(
											'rgb' => '92d050'
										)
									)
								));
								$object->getActiveSheet()->getStyle('B' . $LastRow3 . ':D' . $LastRow5)->applyFromArray(
									array(
										'fill' => array(
											'type' => PHPExcel_Style_Fill::FILL_SOLID,
											'color' => array(
												'rgb' => 'f2f2f2'
											)
										),
										'font' => array(
											'bold' => FALSE,
											'size' => 7.5,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									)
								);
								$object->getActiveSheet()->getStyle('C' . $LastRow3 . ':C' . $LastRow5)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->mergeCells('C' . $LastRow3 . ':D' . $LastRow3);
								$object->getActiveSheet()->mergeCells('C' . $LastRow4 . ':D' . $LastRow4);
								$object->getActiveSheet()->mergeCells('C' . $LastRow5 . ':D' . $LastRow5);
								$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow3, "Periode");
								$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow3, ": $datePeriode");
								$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow4, "Laporan Admin");
								$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow4, ": $StaffName");
								$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow5, "Total Transaksi");
								$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow5, ": Rp. " . number_format($countTotal));
								$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
								header('Content-Type: application/vnd.ms-excel');
								header('Content-Disposition: attachment; filename = "' . $FileName . '.xls"');
								$object_writer->save('php://output');
							} else {

								$this->session->set_flashdata('msgError', 'Tidak ada data laporan ditemukan');
								$this->session->set_flashdata('msgError_c', 'Tidak ada data transaksi ditemukan dengan kriteria yang dipilih');
								redirect('admin_panel/laporan');
							}
						} elseif ($dataLaporan == 'type-ps') {

							$paymentTotal = $this->M_Main->cPaymentTotal($classCode, $studentID, $dateFrom, $dateTo, $printType);

							if ($paymentTotal >= 1) {

								if ($classCode != 'Semua') {

									$getClass = $this->M_Main->_specific('tbl_data_kelas', array('nama_kelas', 'tahun_ajaran'), array('kode_kelas' => $classCode));

									if ($getClass->num_rows() >= 1) {

										foreach ($getClass->result() as $value) {

											$className  = $value->nama_kelas;
											$classYear  = $value->tahun_ajaran;
										}
									} else {
										$className = '-';
										$classYear = '-';
									}
								} else {
									$className = '-';
									$classYear = '-';
								}

								$appData = $this->M_Main->_getApps();

								$SchName  = $appData['schName'];
								$SchAddr  = $appData['schAddress'];
								$SchPhone = $appData['schPhone'];
								$SchEmail = $appData['schEmail'];

								$SchName = strtoupper($SchName);
								$SchInfo = "\r$SchAddr\rTelepon: $SchPhone Email: $SchEmail";
								$DocInfo = "LAPORAN DATA PEMBAYARAN\r\rFilter Kelas : $classCode\rNama Kelas : $className\rTahun Ajaran : $classYear";

								$object = new PHPExcel();
								$object->setActiveSheetIndex(0);
								$object->getActiveSheet()->setTitle("LAPORAN DATA PEMBAYARAN");
								$object->setActiveSheetIndex(0)->setCellValue('A1', $SchName);
								$object->setActiveSheetIndex(0)->setCellValue('A2', $SchInfo);
								$object->setActiveSheetIndex(0)->setCellValue('A3', $DocInfo);
								$object->getDefaultStyle()->applyFromArray(array(
									'font' => array(
										'bold' => FALSE,
										'size' => 9,
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A1:L1')->applyFromArray(array(
									'font' => array(
										'bold' => TRUE,
										'size' => 14,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A1:L1')->getBorders()->getTop()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A1:L1')->getBorders()->getLeft()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A1:L1')->getBorders()->getRight()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A2:L2')->applyFromArray(array(
									'font' => array(
										'bold' => FALSE,
										'size' => 8,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A2:L2')->getBorders()->getLeft()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A2:L2')->getBorders()->getRight()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A3:L3')->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
									'fill' => array(
										'type' => PHPExcel_Style_Fill::FILL_SOLID,
										'color' => array(
											'rgb' => 'f2f2f2'
										)
									),
									'font' => array(
										'bold' => FALSE,
										'size' => 7.5,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A4:L4')->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
									'fill' => array(
										'type' => PHPExcel_Style_Fill::FILL_SOLID,
										'color' => array(
											'rgb' => '92d050'
										)
									),
									'font' => array(
										'bold' => TRUE,
										'size' => 8,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->mergeCells('A1:L1');
								$object->getActiveSheet()->mergeCells('A2:L2');
								$object->getActiveSheet()->mergeCells('A3:L3');
								$object->getActiveSheet()->getRowDimension('1')->setRowHeight(30);
								$object->getActiveSheet()->getRowDimension('2')->setRowHeight(35);
								$object->getActiveSheet()->getRowDimension('3')->setRowHeight(65);
								$object->getActiveSheet()->getRowDimension('4')->setRowHeight(25);
								$object->getActiveSheet()->getStyle('A2')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('A3')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('A')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('A3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('A1:L2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('A1:L2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('A4:L4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('A1:L1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_BOTTOM);
								$object->getActiveSheet()->getStyle('A2:L2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
								$object->getActiveSheet()->getStyle('A3:L3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
								$object->getActiveSheet()->getStyle('A4:L4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
								$object->getActiveSheet()->getStyle('A:L')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
								$object->getActiveSheet()->getStyle('E')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('F')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('C:D')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('G:K')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getColumnDimension('A')->setWidth(7);	// NO
								$object->getActiveSheet()->getColumnDimension('B')->setWidth(35);	// Nama Siswa/i
								$object->getActiveSheet()->getColumnDimension('C')->setWidth(20);	// Nama Kelas
								$object->getActiveSheet()->getColumnDimension('D')->setWidth(20);	// T.A (Tahun AJaran)
								$object->getActiveSheet()->getColumnDimension('E')->setWidth(25);	// Pembayaran Tagihan
								$object->getActiveSheet()->getColumnDimension('F')->setWidth(40);	// Rincian Tagihan
								$object->getActiveSheet()->getColumnDimension('G')->setWidth(25);	// Kode Pembayaran
								$object->getActiveSheet()->getColumnDimension('H')->setWidth(20);	// Tipe Pembayaran
								$object->getActiveSheet()->getColumnDimension('I')->setWidth(25);	// Metode Pembayaran
								$object->getActiveSheet()->getColumnDimension('J')->setWidth(25);	// Waktu Pembayaran
								$object->getActiveSheet()->getColumnDimension('K')->setWidth(15);	// Jumlah
								$object->getActiveSheet()->getColumnDimension('L')->setWidth(35);	// Admin Pemroses							

								$table_columns = array(
									"No",
									"Nama Siswa/i",
									"Nama Kelas",
									"T.A",
									"Pembayaran Tagihan",
									"Rincian Tagihan",
									"Kode Pembayaran",
									"Tipe Pembayaran",
									"Metode Pembayaran",
									"Waktu Pembayaran",
									"Jumlah",
									"Admin Pemroses"
								);

								$column = 0;

								foreach ($table_columns as $field) {
									$object->getActiveSheet()->setCellValueByColumnAndRow($column, 4, $field);
									$column++;
								}

								$excel_row 	= 5;
								$nomor 		= 1;

								$getPayment = $this->M_Main->gPaymentData($classCode, $studentID, $dateFrom, $dateTo, $printType);

								foreach ($getPayment as $value) {

									$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $nomor++);
									$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value->nama_siswa);
									$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value->nama_kelas);
									$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value->tahun_ajaran);
									$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value->pembayaran_tagihan);

									$getBill = $this->db->query("SELECT tagihan_1, tagihan_2, tagihan_3, tagihan_4, tagihan_5, tagihan_6, tagihan_7, tagihan_8, tagihan_9, tagihan_10, nama_tagihan_1, nama_tagihan_2, nama_tagihan_3, nama_tagihan_4, nama_tagihan_5, nama_tagihan_6, nama_tagihan_7, nama_tagihan_8, nama_tagihan_9, nama_tagihan_10 FROM tbl_data_tagihan WHERE id_tagihan IN ($value->id_tagihan)");

									if ($getBill->num_rows() >= 1) {

										foreach ($getBill->result() as $bill) {

											if ($bill->tagihan_10 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $bill->nama_tagihan_1 . "\r " . $bill->nama_tagihan_2 . "\r " . $bill->nama_tagihan_3 . "\r " . $bill->nama_tagihan_4 . "\r " . $bill->nama_tagihan_5 . "\r " . $bill->nama_tagihan_6 . "\r " . $bill->nama_tagihan_7 . "\r " . $bill->nama_tagihan_8 . "\r " . $bill->nama_tagihan_9 . "\r " . $bill->nama_tagihan_10 . "\r ");
											} elseif ($bill->tagihan_9 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $bill->nama_tagihan_1 . "\r " . $bill->nama_tagihan_2 . "\r " . $bill->nama_tagihan_3 . "\r " . $bill->nama_tagihan_4 . "\r " . $bill->nama_tagihan_5 . "\r " . $bill->nama_tagihan_6 . "\r " . $bill->nama_tagihan_7 . "\r " . $bill->nama_tagihan_8 . "\r " . $bill->nama_tagihan_9 . "\r ");
											} elseif ($bill->tagihan_8 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $bill->nama_tagihan_1 . "\r " . $bill->nama_tagihan_2 . "\r " . $bill->nama_tagihan_3 . "\r " . $bill->nama_tagihan_4 . "\r " . $bill->nama_tagihan_5 . "\r " . $bill->nama_tagihan_6 . "\r " . $bill->nama_tagihan_7 . "\r " . $bill->nama_tagihan_8 . "\r ");
											} elseif ($bill->tagihan_7 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $bill->nama_tagihan_1 . "\r " . $bill->nama_tagihan_2 . "\r " . $bill->nama_tagihan_3 . "\r " . $bill->nama_tagihan_4 . "\r " . $bill->nama_tagihan_5 . "\r " . $bill->nama_tagihan_6 . "\r " . $bill->nama_tagihan_7 . "\r ");
											} elseif ($bill->tagihan_6 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $bill->nama_tagihan_1 . "\r " . $bill->nama_tagihan_2 . "\r " . $bill->nama_tagihan_3 . "\r " . $bill->nama_tagihan_4 . "\r " . $bill->nama_tagihan_5 . "\r " . $bill->nama_tagihan_6 . "\r ");
											} elseif ($bill->tagihan_5 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $bill->nama_tagihan_1 . "\r " . $bill->nama_tagihan_2 . "\r " . $bill->nama_tagihan_3 . "\r " . $bill->nama_tagihan_4 . "\r " . $bill->nama_tagihan_5 . "\r ");
											} elseif ($bill->tagihan_4 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $bill->nama_tagihan_1 . "\r " . $bill->nama_tagihan_2 . "\r " . $bill->nama_tagihan_3 . "\r " . $bill->nama_tagihan_4 . "\r ");
											} elseif ($bill->tagihan_3 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $bill->nama_tagihan_1 . "\r " . $bill->nama_tagihan_2 . "\r " . $bill->nama_tagihan_3 . "\r ");
											} elseif ($bill->tagihan_2 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $bill->nama_tagihan_1 . "\r " . $bill->nama_tagihan_2 . "\r ");
											} elseif ($bill->tagihan_1 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $bill->nama_tagihan_1 . "\r ");
											} else {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $bill->nama_tagihan_1 . "\r ");
											}
										}
									} else {

										$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r -");
									}

									$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $value->kode_pembayaran);
									$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $value->tipe_pembayaran);
									$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $value->metode_pembayaran);
									$object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $value->waktu_pembayaran);
									$object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $value->total_pembayaran);
									$object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, $value->nama_staff);
									$excel_row++;

									$countTotal[] = $value->total_pembayaran;
								}

								if ($printType == 'type-1') {

									$StaffName = $userFullName;
								} else {

									$StaffName = 'Seluruh Admin';
								}

								if (isset($countTotal)) {

									$countTotal = array_sum($countTotal);
								} else {

									$countTotal = 0;
								}

								if ($classCode == 'Semua') {

									$FileName = "Laporan Data Pembayaran Periode $dateFrom s.d $dateTo";
								} else {

									if ($studentID == 'Semua') {

										$FileName = "Laporan Data Pembayaran Kelas $className $classYear Periode $dateFrom s.d $dateTo";
									} else {

										$FileName = "Laporan Data Pembayaran Kelas $className $classYear Periode $dateFrom s.d $dateTo";
									}
								}

								$LastRow = $object->setActiveSheetIndex(0)->getHighestRow() + 1;
								$LastRow2 = $LastRow + 1;
								$LastRow3 = $LastRow2 + 1;
								$LastRow4 = $LastRow3 + 1;
								$LastRow5 = $LastRow4 + 1;

								$object->getActiveSheet()->getStyle('A5' . ':L' . $LastRow)->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
								));
								$object->getActiveSheet()->mergeCells('A' . $LastRow . ':L' . $LastRow);
								$object->getActiveSheet()->getStyle('A' . $LastRow . ':L' . $LastRow)->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
									'fill' => array(
										'type' => PHPExcel_Style_Fill::FILL_SOLID,
										'color' => array(
											'rgb' => '92d050'
										)
									)
								));
								$object->getActiveSheet()->getStyle('B' . $LastRow3 . ':D' . $LastRow5)->applyFromArray(
									array(
										'fill' => array(
											'type' => PHPExcel_Style_Fill::FILL_SOLID,
											'color' => array(
												'rgb' => 'f2f2f2'
											)
										),
										'font' => array(
											'bold' => FALSE,
											'size' => 7.5,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									)
								);
								$object->getActiveSheet()->getStyle('C' . $LastRow3 . ':C' . $LastRow5)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->mergeCells('C' . $LastRow3 . ':D' . $LastRow3);
								$object->getActiveSheet()->mergeCells('C' . $LastRow4 . ':D' . $LastRow4);
								$object->getActiveSheet()->mergeCells('C' . $LastRow5 . ':D' . $LastRow5);
								$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow3, "Periode");
								$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow3, ": $datePeriode");
								$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow4, "Laporan Admin");
								$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow4, ": $StaffName");
								$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow5, "Total Pembayaran");
								$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow5, ": Rp. " . number_format($countTotal));
								$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
								header('Content-Type: application/vnd.ms-excel');
								header('Content-Disposition: attachment; filename = "' . $FileName . '.xls"');
								$object_writer->save('php://output');
							} else {

								$this->session->set_flashdata('msgError', 'Tidak ada data laporan ditemukan');
								$this->session->set_flashdata('msgError_c', 'Tidak ada data pembayaran ditemukan dengan kriteria yang dipilih');
								redirect('admin_panel/laporan');
							}
						} elseif ($dataLaporan == 'type-ts') {

							$billTotal = $this->M_Main->cBillingData($classCode, $studentID, $billStatus, $billPeriod);

							if ($billTotal >= 1) {

								if ($classCode != 'Semua') {

									$getClass = $this->M_Main->_specific('tbl_data_kelas', array('nama_kelas', 'tahun_ajaran'), array('kode_kelas' => $classCode));

									if ($getClass->num_rows() >= 1) {

										foreach ($getClass->result() as $value) {

											$className  = $value->nama_kelas;
											$classYear  = $value->tahun_ajaran;
										}
									} else {
										$className = '-';
										$classYear = '-';
									}
								} else {
									$className = '-';
									$classYear = '-';
								}

								$appData = $this->M_Main->_getApps();

								$SchName  = $appData['schName'];
								$SchAddr  = $appData['schAddress'];
								$SchPhone = $appData['schPhone'];
								$SchEmail = $appData['schEmail'];

								$SchName = strtoupper($SchName);
								$SchInfo = "\r$SchAddr\rTelepon: $SchPhone Email: $SchEmail";
								$DocInfo = "LAPORAN DATA TAGIHAN\r\rFilter Kelas : $classCode\rNama Kelas : $className\rTahun Ajaran : $classYear";

								$object = new PHPExcel();
								$object->setActiveSheetIndex(0);
								$object->getActiveSheet()->setTitle("LAPORAN DATA TAGIHAN");
								$object->setActiveSheetIndex(0)->setCellValue('A1', $SchName);
								$object->setActiveSheetIndex(0)->setCellValue('A2', $SchInfo);
								$object->setActiveSheetIndex(0)->setCellValue('A3', $DocInfo);
								$object->getDefaultStyle()->applyFromArray(array(
									'font' => array(
										'bold' => FALSE,
										'size' => 9,
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A1:L1')->applyFromArray(array(
									'font' => array(
										'bold' => TRUE,
										'size' => 14,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A1:L1')->getBorders()->getTop()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A1:L1')->getBorders()->getLeft()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A1:L1')->getBorders()->getRight()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A2:L2')->applyFromArray(array(
									'font' => array(
										'bold' => FALSE,
										'size' => 8,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A2:L2')->getBorders()->getLeft()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A2:L2')->getBorders()->getRight()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A3:L3')->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
									'fill' => array(
										'type' => PHPExcel_Style_Fill::FILL_SOLID,
										'color' => array(
											'rgb' => 'f2f2f2'
										)
									),
									'font' => array(
										'bold' => FALSE,
										'size' => 7.5,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A4:L4')->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
									'fill' => array(
										'type' => PHPExcel_Style_Fill::FILL_SOLID,
										'color' => array(
											'rgb' => '92d050'
										)
									),
									'font' => array(
										'bold' => TRUE,
										'size' => 8,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->mergeCells('A1:L1');
								$object->getActiveSheet()->mergeCells('A2:L2');
								$object->getActiveSheet()->mergeCells('A3:L3');
								$object->getActiveSheet()->getRowDimension('1')->setRowHeight(30);
								$object->getActiveSheet()->getRowDimension('2')->setRowHeight(35);
								$object->getActiveSheet()->getRowDimension('3')->setRowHeight(65);
								$object->getActiveSheet()->getRowDimension('4')->setRowHeight(25);
								$object->getActiveSheet()->getStyle('A2')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('A3')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('A')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('A3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('A1:L2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('A1:L2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('A4:L4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('A1:L1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_BOTTOM);
								$object->getActiveSheet()->getStyle('A2:L2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
								$object->getActiveSheet()->getStyle('A3:L3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
								$object->getActiveSheet()->getStyle('A4:L4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
								$object->getActiveSheet()->getStyle('A:L')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
								$object->getActiveSheet()->getStyle('F')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('C:D')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('G:L')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getColumnDimension('A')->setWidth(7);	// NO
								$object->getActiveSheet()->getColumnDimension('B')->setWidth(35);	// Nama Siswa/i
								$object->getActiveSheet()->getColumnDimension('C')->setWidth(25);	// Nama Kelas
								$object->getActiveSheet()->getColumnDimension('D')->setWidth(20); 	// Tahun Ajaran
								$object->getActiveSheet()->getColumnDimension('E')->setWidth(20);	// Bulan
								$object->getActiveSheet()->getColumnDimension('F')->setWidth(40);	// Rincian Tagihan
								$object->getActiveSheet()->getColumnDimension('G')->setWidth(15);	// Periode
								$object->getActiveSheet()->getColumnDimension('H')->setWidth(15);	// Jatuh Tempo
								$object->getActiveSheet()->getColumnDimension('I')->setWidth(15);	// Total Biaya
								$object->getActiveSheet()->getColumnDimension('J')->setWidth(15);	// Dibayar
								$object->getActiveSheet()->getColumnDimension('K')->setWidth(15);	// Tunggakan
								$object->getActiveSheet()->getColumnDimension('L')->setWidth(15);	// Status

								$table_columns = array(
									"No",
									"Nama Siswa/i",
									"Nama Kelas",
									"Tahun Ajaran",
									"Tagihan Bulan",
									"Rincian Tagihan",
									"Periode",
									"Jatuh Tempo",
									"Total Biaya",
									"Dibayar",
									"Tunggakan",
									"Status"
								);

								$column = 0;

								foreach ($table_columns as $field) {
									$object->getActiveSheet()->setCellValueByColumnAndRow($column, 4, $field);
									$column++;
								}

								$excel_row = 5;
								$nomor 	   = 1;

								$getBill = $this->M_Main->gBillingData($classCode, $studentID, $billStatus, $billPeriod);

								foreach ($getBill as $value) {

									if ($value->tagihan_10 != 0) {

										$billDetail = "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r" . $value->nama_tagihan_5 . "\r" . $value->nama_tagihan_6 . "\r" . $value->nama_tagihan_7 . "\r" . $value->nama_tagihan_8 . "\r" . $value->nama_tagihan_9 . "\r" . $value->nama_tagihan_10 . "\r";
									} elseif ($value->tagihan_9 != 0) {

										$billDetail = "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r" . $value->nama_tagihan_5 . "\r" . $value->nama_tagihan_6 . "\r" . $value->nama_tagihan_7 . "\r" . $value->nama_tagihan_8 . "\r" . $value->nama_tagihan_9 . "\r";
									} elseif ($value->tagihan_8 != 0) {

										$billDetail = "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r" . $value->nama_tagihan_5 . "\r" . $value->nama_tagihan_6 . "\r" . $value->nama_tagihan_7 . "\r" . $value->nama_tagihan_8 . "\r";
									} elseif ($value->tagihan_7 != 0) {

										$billDetail = "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r" . $value->nama_tagihan_5 . "\r" . $value->nama_tagihan_6 . "\r" . $value->nama_tagihan_7 . "\r";
									} elseif ($value->tagihan_6 != 0) {

										$billDetail = "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r" . $value->nama_tagihan_5 . "\r" . $value->nama_tagihan_6 . "\r";
									} elseif ($value->tagihan_5 != 0) {

										$billDetail = "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r" . $value->nama_tagihan_5 . "\r";
									} elseif ($value->tagihan_4 != 0) {

										$billDetail = "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r";
									} elseif ($value->tagihan_3 != 0) {

										$billDetail = "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r";
									} elseif ($value->tagihan_2 != 0) {

										$billDetail = "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r";
									} else {

										$billDetail = "\r " . $value->nama_tagihan_1 . "\r";
									}

									$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $nomor++);
									$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value->nama_siswa);
									$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value->nama_kelas);
									$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value->tahun_ajaran);
									$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value->bulan . ' ' . $value->tahun);
									$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $billDetail);
									$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $value->periode);
									$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $value->jatuh_tempo);
									$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $value->total_biaya);
									$object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $value->jumlah_dibayar);
									$object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $value->sisa_tagihan);
									$object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, $value->status_tagihan);
									$excel_row++;

									$countTotal[]  = $value->total_biaya;
									$countTotal2[] = $value->jumlah_dibayar;
									$countTotal3[] = $value->sisa_tagihan;
								}

								if ($printType == 'type-1') {

									$StaffName = $userFullName;
								} else {

									$StaffName = 'Seluruh Admin';
								}

								if (isset($countTotal)) {

									$countTotal = array_sum($countTotal);
								} else {

									$countTotal = 0;
								}

								if (isset($countTotal2)) {

									$countTotal2 = array_sum($countTotal2);
								} else {

									$countTotal2 = 0;
								}

								if (isset($countTotal3)) {

									$countTotal3 = array_sum($countTotal3);
								} else {

									$countTotal3 = 0;
								}

								if ($classCode == 'Semua') {

									$FileName = "Laporan Data Tagihan Periode $billPeriod";
								} else {

									if ($studentID == 'Semua') {

										$FileName = "Laporan Data Tagihan Kelas $className $classYear Periode $billPeriod";
									} else {

										$FileName = "Laporan Data Tagihan Kelas $className $classYear Periode $billPeriod";
									}
								}

								$LastRow = $object->setActiveSheetIndex(0)->getHighestRow() + 1;
								$LastRow2 = $LastRow + 1;
								$LastRow3 = $LastRow2 + 1;
								$LastRow4 = $LastRow3 + 1;
								$LastRow5 = $LastRow4 + 1;
								$LastRow6 = $LastRow5 + 1;
								$LastRow7 = $LastRow6 + 1;

								$object->getActiveSheet()->getStyle('A5' . ':L' . $LastRow)->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
								));
								$object->getActiveSheet()->mergeCells('A' . $LastRow . ':L' . $LastRow);
								$object->getActiveSheet()->getStyle('A' . $LastRow . ':L' . $LastRow)->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
									'fill' => array(
										'type' => PHPExcel_Style_Fill::FILL_SOLID,
										'color' => array(
											'rgb' => '92d050'
										)
									)
								));
								$object->getActiveSheet()->getStyle('B' . $LastRow3 . ':D' . $LastRow7)->applyFromArray(
									array(
										'fill' => array(
											'type' => PHPExcel_Style_Fill::FILL_SOLID,
											'color' => array(
												'rgb' => 'f2f2f2'
											)
										),
										'font' => array(
											'bold' => FALSE,
											'size' => 7.5,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									)
								);
								$object->getActiveSheet()->getStyle('C' . $LastRow3 . ':C' . $LastRow5)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('C' . $LastRow3 . ':C' . $LastRow6)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('C' . $LastRow3 . ':C' . $LastRow7)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->mergeCells('C' . $LastRow3 . ':D' . $LastRow3);
								$object->getActiveSheet()->mergeCells('C' . $LastRow4 . ':D' . $LastRow4);
								$object->getActiveSheet()->mergeCells('C' . $LastRow5 . ':D' . $LastRow5);
								$object->getActiveSheet()->mergeCells('C' . $LastRow6 . ':D' . $LastRow6);
								$object->getActiveSheet()->mergeCells('C' . $LastRow7 . ':D' . $LastRow7);
								$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow3, "Periode");
								$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow3, ": $billPeriod");
								$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow4, "Laporan Admin");
								$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow4, ": $StaffName");
								$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow5, "Total Tagihan");
								$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow5, ": Rp. " . number_format($countTotal));
								$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow6, "Total Dibayar");
								$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow6, ": Rp. " . number_format($countTotal2));
								$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow7, "Total Tunggakan");
								$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow7, ": Rp. " . number_format($countTotal3));
								$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
								header('Content-Type: application/vnd.ms-excel');
								header('Content-Disposition: attachment; filename = "' . $FileName . '.xls"');
								$object_writer->save('php://output');
							} else {

								$this->session->set_flashdata('msgError', 'Proses cetak data laporan gagal');
								$this->session->set_flashdata('msgError_c', 'Tidak ada data tagihan ditemukan dengan kriteria yang dipilih');
								redirect('admin_panel/laporan');
							}
						} elseif ($dataLaporan == 'type-rp') {

							if ($IncomePeriod == 'Harian') {

								$paymentTotal = $this->M_Main->cIncomePDTotal($classCode, $studentID, $IncomePerDay, $printType);

								if ($paymentTotal >= 1) {

									if ($classCode != 'Semua') {

										$getClass = $this->M_Main->_specific('tbl_data_kelas', array('nama_kelas', 'tahun_ajaran'), array('kode_kelas' => $classCode));

										if ($getClass->num_rows() >= 1) {

											foreach ($getClass->result() as $value) {

												$className  = $value->nama_kelas;
												$classYear  = $value->tahun_ajaran;
											}
										} else {
											$className = '-';
											$classYear = '-';
										}
									} else {
										$className = '-';
										$classYear = '-';
									}

									$appData = $this->M_Main->_getApps();

									$SchName  = $appData['schName'];
									$SchAddr  = $appData['schAddress'];
									$SchPhone = $appData['schPhone'];
									$SchEmail = $appData['schEmail'];

									$SchName = strtoupper($SchName);
									$SchInfo = "\r$SchAddr\rTelepon: $SchPhone Email: $SchEmail";
									$DocInfo = "LAPORAN TOTAL PENDAPATAN HARIAN\r\rFilter Kelas : $classCode\rNama Kelas : $className\rTahun Ajaran : $classYear";

									$object = new PHPExcel();
									$object->setActiveSheetIndex(0);
									$object->getActiveSheet()->setTitle("LAPORAN TOTAL PENDAPATAN");
									$object->setActiveSheetIndex(0)->setCellValue('A1', $SchName);
									$object->setActiveSheetIndex(0)->setCellValue('A2', $SchInfo);
									$object->setActiveSheetIndex(0)->setCellValue('A3', $DocInfo);

									$object->getDefaultStyle()->applyFromArray(array(
										'font' => array(
											'bold' => FALSE,
											'size' => 9,
											'color' => array(
												'rgb' => '333333'
											)
										)
									));

									$object->getActiveSheet()->getStyle('A1:I1')->applyFromArray(array(
										'font' => array(
											'bold' => TRUE,
											'size' => 14,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									));
									$object->getActiveSheet()->getStyle('A1:I1')->getBorders()->getTop()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
									$object->getActiveSheet()->getStyle('A1:I1')->getBorders()->getLeft()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
									$object->getActiveSheet()->getStyle('A1:I1')->getBorders()->getRight()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
									$object->getActiveSheet()->getStyle('A2:I2')->applyFromArray(array(
										'font' => array(
											'bold' => FALSE,
											'size' => 8,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									));
									$object->getActiveSheet()->getStyle('A2:I2')->getBorders()->getLeft()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
									$object->getActiveSheet()->getStyle('A2:I2')->getBorders()->getRight()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
									$object->getActiveSheet()->getStyle('A3:I3')->applyFromArray(array(
										'borders' => array(
											'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN
											)
										),
										'fill' => array(
											'type' => PHPExcel_Style_Fill::FILL_SOLID,
											'color' => array(
												'rgb' => 'f2f2f2'
											)
										),
										'font' => array(
											'bold' => FALSE,
											'size' => 7.5,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									));

									$object->getActiveSheet()->getStyle('A4:I4')->applyFromArray(array(
										'borders' => array(
											'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN
											)
										),
										'fill' => array(
											'type' => PHPExcel_Style_Fill::FILL_SOLID,
											'color' => array(
												'rgb' => '92d050'
											)
										),
										'font' => array(
											'bold' => TRUE,
											'size' => 8,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									));

									$object->getActiveSheet()->mergeCells('A1:I1');
									$object->getActiveSheet()->mergeCells('A2:I2');
									$object->getActiveSheet()->mergeCells('A3:I3');
									$object->getActiveSheet()->getRowDimension('1')->setRowHeight(30);
									$object->getActiveSheet()->getRowDimension('2')->setRowHeight(35);
									$object->getActiveSheet()->getRowDimension('3')->setRowHeight(65);
									$object->getActiveSheet()->getRowDimension('4')->setRowHeight(25);
									$object->getActiveSheet()->getStyle('A2')->getAlignment()->setWrapText(true);
									$object->getActiveSheet()->getStyle('A3')->getAlignment()->setWrapText(true);
									$object->getActiveSheet()->getStyle('A')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
									$object->getActiveSheet()->getStyle('A3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
									$object->getActiveSheet()->getStyle('A1:I2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
									$object->getActiveSheet()->getStyle('A1:I2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
									$object->getActiveSheet()->getStyle('A4:I4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
									$object->getActiveSheet()->getStyle('A1:I1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_BOTTOM);
									$object->getActiveSheet()->getStyle('A2:I2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
									$object->getActiveSheet()->getStyle('A3:I3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
									$object->getActiveSheet()->getStyle('A4:I4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
									$object->getActiveSheet()->getStyle('E')->getAlignment()->setWrapText(true);
									$object->getActiveSheet()->getStyle('F')->getAlignment()->setWrapText(true);
									$object->getActiveSheet()->getStyle('C:D')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
									$object->getActiveSheet()->getStyle('G:H')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
									$object->getActiveSheet()->getStyle('A:I')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
									$object->getActiveSheet()->getColumnDimension('A')->setWidth(7);	// NO
									$object->getActiveSheet()->getColumnDimension('B')->setWidth(35);	// Nama Siswa/i
									$object->getActiveSheet()->getColumnDimension('C')->setWidth(20);	// Nama Kelas
									$object->getActiveSheet()->getColumnDimension('D')->setWidth(20);	// T.A (Tahun AJaran)
									$object->getActiveSheet()->getColumnDimension('E')->setWidth(25);	// Pembayaran Tagihan
									$object->getActiveSheet()->getColumnDimension('F')->setWidth(40);	// Rincian Tagihan
									$object->getActiveSheet()->getColumnDimension('G')->setWidth(25);	// Waktu Pembayaran
									$object->getActiveSheet()->getColumnDimension('H')->setWidth(15);	// Jumlah
									$object->getActiveSheet()->getColumnDimension('I')->setWidth(35);	// Admin Pemroses

									$table_columns = array(
										"No",
										"Nama Siswa/i",
										"Nama Kelas",
										"T.A",
										"Pembayaran Tagihan",
										"Detail Tagihan",
										"Waktu Pembayaran",
										"Jumlah",
										"Admin Pemroses"
									);

									$column = 0;

									foreach ($table_columns as $field) {
										$object->getActiveSheet()->setCellValueByColumnAndRow($column, 4, $field);
										$column++;
									}

									$excel_row = 5;
									$nomor 	   = 1;

									$getPayment = $this->M_Main->gIncomePDTotal($classCode, $studentID, $IncomePerDay, $printType);

									foreach ($getPayment as $payment) {

										$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $nomor++);
										$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $payment->nama_siswa);
										$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $payment->nama_kelas);
										$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $payment->tahun_ajaran);
										$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $payment->pembayaran_tagihan);

										$query = $this->db->query("SELECT tagihan_1, tagihan_2, tagihan_3, tagihan_4, tagihan_5, tagihan_6, tagihan_7, tagihan_8, tagihan_9, tagihan_10, nama_tagihan_1, nama_tagihan_2, nama_tagihan_3, nama_tagihan_4, nama_tagihan_5, nama_tagihan_6, nama_tagihan_7, nama_tagihan_8, nama_tagihan_9, nama_tagihan_10 FROM tbl_data_tagihan WHERE id_tagihan IN ($payment->id_tagihan)");

										foreach ($query->result() as $value) {

											if ($value->tagihan_10 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r - " . $value->nama_tagihan_6 . "\r - " . $value->nama_tagihan_7 . "\r - " . $value->nama_tagihan_8 . "\r - " . $value->nama_tagihan_9 . "\r - " . $value->nama_tagihan_10 . "\r");
											} elseif ($value->tagihan_9 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r - " . $value->nama_tagihan_6 . "\r - " . $value->nama_tagihan_7 . "\r - " . $value->nama_tagihan_8 . "\r - " . $value->nama_tagihan_9 . "\r");
											} elseif ($value->tagihan_8 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r - " . $value->nama_tagihan_6 . "\r - " . $value->nama_tagihan_7 . "\r - " . $value->nama_tagihan_8 . "\r");
											} elseif ($value->tagihan_7 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r - " . $value->nama_tagihan_6 . "\r - " . $value->nama_tagihan_7 . "\r");
											} elseif ($value->tagihan_6 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r - " . $value->nama_tagihan_6 . "\r");
											} elseif ($value->tagihan_5 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r");
											} elseif ($value->tagihan_4 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r");
											} elseif ($value->tagihan_3 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r");
											} elseif ($value->tagihan_2 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r");
											} elseif ($value->tagihan_1 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r");
											} else {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r");
											}
										}

										$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $payment->waktu_pembayaran);
										$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $payment->total_pembayaran);
										$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $payment->nama_staff);
										$excel_row++;

										$countTotal[] = $payment->total_pembayaran;
									}

									if (isset($countTotal)) {

										$countTotal = array_sum($countTotal);
									} else {

										$countTotal = 0;
									}

									if ($printType == 'type-1') {

										$StaffName = $userFullName;
									} else {

										$StaffName = 'Seluruh Admin';
									}

									if ($classCode == 'Semua') {

										$FileName = "Laporan Total Pendapatan Harian Tanggal $IncomePerDay";
									} else {

										if ($studentID == 'Semua') {

											$FileName = "Laporan Total Pendapatan Harian Kelas $className $classYear Tanggal $IncomePerDay";
										} else {

											$FileName = "Laporan Total Pendapatan Harian Kelas $className $classYear Tanggal $IncomePerDay";
										}
									}

									$LastRow = $object->setActiveSheetIndex(0)->getHighestRow() + 1;
									$LastRow2 = $LastRow + 1;
									$LastRow3 = $LastRow2 + 1;
									$LastRow4 = $LastRow3 + 1;
									$LastRow5 = $LastRow4 + 1;

									$object->getActiveSheet()->getStyle('A5' . ':I' . $LastRow)->applyFromArray(array(
										'borders' => array(
											'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN
											)
										),
									));

									$object->getActiveSheet()->mergeCells('A' . $LastRow . ':I' . $LastRow);
									$object->getActiveSheet()->getStyle('A' . $LastRow . ':I' . $LastRow)->applyFromArray(array(
										'borders' => array(
											'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN
											)
										),
										'fill' => array(
											'type' => PHPExcel_Style_Fill::FILL_SOLID,
											'color' => array(
												'rgb' => '92d050'
											)
										)
									));

									$object->getActiveSheet()->getStyle('B' . $LastRow3 . ':D' . $LastRow5)->applyFromArray(
										array(
											'fill' => array(
												'type' => PHPExcel_Style_Fill::FILL_SOLID,
												'color' => array(
													'rgb' => 'f2f2f2'
												)
											),
											'font' => array(
												'bold' => FALSE,
												'size' => 7.5,
												'name' => 'Verdana',
												'color' => array(
													'rgb' => '333333'
												)
											)
										)
									);

									$IncomePerDay = date('d', strtotime($IncomePerDay)) . '-' . dateind(date('m', strtotime($IncomePerDay))) . '-' . date('Y', strtotime($IncomePerDay));

									$object->getActiveSheet()->getStyle('C' . $LastRow3 . ':C' . $LastRow5)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
									$object->getActiveSheet()->mergeCells('C' . $LastRow3 . ':D' . $LastRow3);
									$object->getActiveSheet()->mergeCells('C' . $LastRow4 . ':D' . $LastRow4);
									$object->getActiveSheet()->mergeCells('C' . $LastRow5 . ':D' . $LastRow5);
									$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow3, "Tanggal");
									$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow3, ": $IncomePerDay");
									$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow4, "Laporan Admin");
									$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow4, ": $StaffName");
									$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow5, "Total Pendapatan");
									$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow5, ": Rp. " . number_format($countTotal));

									$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
									header('Content-Type: application/vnd.ms-excel');
									header('Content-Disposition: attachment; filename = "' . $FileName . '.xls"');
									$object_writer->save('php://output');
								} else {

									$this->session->set_flashdata('msgError', 'Proses cetak data laporan pendapatan gagal');
									$this->session->set_flashdata('msgError_c', 'Tidak ada data pembayaran ditemukan dengan kriteria yang dipilih');
									redirect('admin_panel/laporan');
								}
							} elseif ($IncomePeriod == 'Bulanan') {

								$paymentTotal = $this->M_Main->cIncomePMTotal($classCode, $studentID, $IncomePerMonth, $IncomeYear, $printType);

								if ($paymentTotal >= 1) {

									if ($classCode != 'Semua') {

										$getClass = $this->M_Main->_specific('tbl_data_kelas', array('nama_kelas', 'tahun_ajaran'), array('kode_kelas' => $classCode));

										if ($getClass->num_rows() >= 1) {

											foreach ($getClass->result() as $value) {

												$className  = $value->nama_kelas;
												$classYear  = $value->tahun_ajaran;
											}
										} else {
											$className = '-';
											$classYear = '-';
										}
									} else {
										$className = '-';
										$classYear = '-';
									}

									$appData = $this->M_Main->_getApps();

									$SchName  = $appData['schName'];
									$SchAddr  = $appData['schAddress'];
									$SchPhone = $appData['schPhone'];
									$SchEmail = $appData['schEmail'];

									$SchName = strtoupper($SchName);
									$SchInfo = "\r$SchAddr\rTelepon: $SchPhone Email: $SchEmail";
									$DocInfo = "LAPORAN TOTAL PENDAPATAN BULANAN\r\rFilter Kelas : $classCode\rNama Kelas : $className\rTahun Ajaran : $classYear";

									$object = new PHPExcel();
									$object->setActiveSheetIndex(0);
									$object->getActiveSheet()->setTitle("LAPORAN TOTAL PENDAPATAN");
									$object->setActiveSheetIndex(0)->setCellValue('A1', $SchName);
									$object->setActiveSheetIndex(0)->setCellValue('A2', $SchInfo);
									$object->setActiveSheetIndex(0)->setCellValue('A3', $DocInfo);

									$object->getDefaultStyle()->applyFromArray(array(
										'font' => array(
											'bold' => FALSE,
											'size' => 9,
											'color' => array(
												'rgb' => '333333'
											)
										)
									));

									$object->getActiveSheet()->getStyle('A1:I1')->applyFromArray(array(
										'font' => array(
											'bold' => TRUE,
											'size' => 14,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									));
									$object->getActiveSheet()->getStyle('A1:I1')->getBorders()->getTop()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
									$object->getActiveSheet()->getStyle('A1:I1')->getBorders()->getLeft()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
									$object->getActiveSheet()->getStyle('A1:I1')->getBorders()->getRight()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
									$object->getActiveSheet()->getStyle('A2:I2')->applyFromArray(array(
										'font' => array(
											'bold' => FALSE,
											'size' => 8,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									));
									$object->getActiveSheet()->getStyle('A2:I2')->getBorders()->getLeft()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
									$object->getActiveSheet()->getStyle('A2:I2')->getBorders()->getRight()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
									$object->getActiveSheet()->getStyle('A3:I3')->applyFromArray(array(
										'borders' => array(
											'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN
											)
										),
										'fill' => array(
											'type' => PHPExcel_Style_Fill::FILL_SOLID,
											'color' => array(
												'rgb' => 'f2f2f2'
											)
										),
										'font' => array(
											'bold' => FALSE,
											'size' => 7.5,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									));

									$object->getActiveSheet()->getStyle('A4:I4')->applyFromArray(array(
										'borders' => array(
											'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN
											)
										),
										'fill' => array(
											'type' => PHPExcel_Style_Fill::FILL_SOLID,
											'color' => array(
												'rgb' => '92d050'
											)
										),
										'font' => array(
											'bold' => TRUE,
											'size' => 8,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									));

									$object->getActiveSheet()->mergeCells('A1:I1');
									$object->getActiveSheet()->mergeCells('A2:I2');
									$object->getActiveSheet()->mergeCells('A3:I3');
									$object->getActiveSheet()->getRowDimension('1')->setRowHeight(30);
									$object->getActiveSheet()->getRowDimension('2')->setRowHeight(35);
									$object->getActiveSheet()->getRowDimension('3')->setRowHeight(65);
									$object->getActiveSheet()->getRowDimension('4')->setRowHeight(25);
									$object->getActiveSheet()->getStyle('A2')->getAlignment()->setWrapText(true);
									$object->getActiveSheet()->getStyle('A3')->getAlignment()->setWrapText(true);
									$object->getActiveSheet()->getStyle('A')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
									$object->getActiveSheet()->getStyle('A3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
									$object->getActiveSheet()->getStyle('A1:I2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
									$object->getActiveSheet()->getStyle('A1:I2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
									$object->getActiveSheet()->getStyle('A4:I4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
									$object->getActiveSheet()->getStyle('A1:I1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_BOTTOM);
									$object->getActiveSheet()->getStyle('A2:I2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
									$object->getActiveSheet()->getStyle('A3:I3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
									$object->getActiveSheet()->getStyle('A4:I4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
									$object->getActiveSheet()->getStyle('E')->getAlignment()->setWrapText(true);
									$object->getActiveSheet()->getStyle('F')->getAlignment()->setWrapText(true);
									$object->getActiveSheet()->getStyle('C:D')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
									$object->getActiveSheet()->getStyle('G:H')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
									$object->getActiveSheet()->getStyle('A:I')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
									$object->getActiveSheet()->getColumnDimension('A')->setWidth(7);	// NO
									$object->getActiveSheet()->getColumnDimension('B')->setWidth(35);	// Nama Siswa/i
									$object->getActiveSheet()->getColumnDimension('C')->setWidth(20);	// Nama Kelas
									$object->getActiveSheet()->getColumnDimension('D')->setWidth(20);	// T.A (Tahun AJaran)
									$object->getActiveSheet()->getColumnDimension('E')->setWidth(25);	// Pembayaran Tagihan
									$object->getActiveSheet()->getColumnDimension('F')->setWidth(40);	// Rincian Tagihan
									$object->getActiveSheet()->getColumnDimension('G')->setWidth(25);	// Waktu Pembayaran
									$object->getActiveSheet()->getColumnDimension('H')->setWidth(15);	// Jumlah
									$object->getActiveSheet()->getColumnDimension('I')->setWidth(35);	// Admin Pemroses

									$table_columns = array(
										"No",
										"Nama Siswa/i",
										"Nama Kelas",
										"T.A",
										"Pembayaran Tagihan",
										"Detail Tagihan",
										"Waktu Pembayaran",
										"Jumlah",
										"Admin Pemroses"
									);

									$column = 0;

									foreach ($table_columns as $field) {
										$object->getActiveSheet()->setCellValueByColumnAndRow($column, 4, $field);
										$column++;
									}

									$excel_row = 5;
									$nomor 	   = 1;

									$getPayment = $this->M_Main->gIncomePMTotal($classCode, $studentID, $IncomePerMonth, $IncomeYear, $printType);

									foreach ($getPayment as $payment) {

										$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $nomor++);
										$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $payment->nama_siswa);
										$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $payment->nama_kelas);
										$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $payment->tahun_ajaran);
										$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $payment->pembayaran_tagihan);

										$query = $this->db->query("SELECT tagihan_1, tagihan_2, tagihan_3, tagihan_4, tagihan_5, tagihan_6, tagihan_7, tagihan_8, tagihan_9, tagihan_10, nama_tagihan_1, nama_tagihan_2, nama_tagihan_3, nama_tagihan_4, nama_tagihan_5, nama_tagihan_6, nama_tagihan_7, nama_tagihan_8, nama_tagihan_9, nama_tagihan_10 FROM tbl_data_tagihan WHERE id_tagihan IN ($payment->id_tagihan)");

										foreach ($query->result() as $value) {

											if ($value->tagihan_10 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r - " . $value->nama_tagihan_6 . "\r - " . $value->nama_tagihan_7 . "\r - " . $value->nama_tagihan_8 . "\r - " . $value->nama_tagihan_9 . "\r - " . $value->nama_tagihan_10 . "\r");
											} elseif ($value->tagihan_9 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r - " . $value->nama_tagihan_6 . "\r - " . $value->nama_tagihan_7 . "\r - " . $value->nama_tagihan_8 . "\r - " . $value->nama_tagihan_9 . "\r");
											} elseif ($value->tagihan_8 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r - " . $value->nama_tagihan_6 . "\r - " . $value->nama_tagihan_7 . "\r - " . $value->nama_tagihan_8 . "\r");
											} elseif ($value->tagihan_7 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r - " . $value->nama_tagihan_6 . "\r - " . $value->nama_tagihan_7 . "\r");
											} elseif ($value->tagihan_6 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r - " . $value->nama_tagihan_6 . "\r");
											} elseif ($value->tagihan_5 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r");
											} elseif ($value->tagihan_4 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r");
											} elseif ($value->tagihan_3 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r");
											} elseif ($value->tagihan_2 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r");
											} elseif ($value->tagihan_1 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r");
											} else {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r");
											}
										}

										$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $payment->waktu_pembayaran);
										$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $payment->total_pembayaran);
										$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $payment->nama_staff);
										$excel_row++;

										$countTotal[] = $payment->total_pembayaran;
									}

									if (isset($countTotal)) {

										$countTotal = array_sum($countTotal);
									} else {

										$countTotal = 0;
									}

									if ($printType == 'type-1') {

										$StaffName = $userFullName;
									} else {

										$StaffName = 'Seluruh Admin';
									}

									$IncomePerMonth = dateind($IncomePerMonth);

									if ($classCode == 'Semua') {

										$FileName = "Laporan Total Pendapatan Bulan $IncomePerMonth $IncomeYear";
									} else {

										if ($studentID == 'Semua') {

											$FileName = "Laporan Total Pendapatan Bulan $IncomePerMonth $IncomeYear Kelas $className $classYear";
										} else {

											$FileName = "Laporan Total Pendapatan Bulan $IncomePerMonth $IncomeYear Kelas $className $classYear";
										}
									}

									$LastRow = $object->setActiveSheetIndex(0)->getHighestRow() + 1;
									$LastRow2 = $LastRow + 1;
									$LastRow3 = $LastRow2 + 1;
									$LastRow4 = $LastRow3 + 1;
									$LastRow5 = $LastRow4 + 1;

									$object->getActiveSheet()->getStyle('A5' . ':I' . $LastRow)->applyFromArray(array(
										'borders' => array(
											'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN
											)
										),
									));

									$object->getActiveSheet()->mergeCells('A' . $LastRow . ':I' . $LastRow);
									$object->getActiveSheet()->getStyle('A' . $LastRow . ':I' . $LastRow)->applyFromArray(array(
										'borders' => array(
											'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN
											)
										),
										'fill' => array(
											'type' => PHPExcel_Style_Fill::FILL_SOLID,
											'color' => array(
												'rgb' => '92d050'
											)
										)
									));

									$object->getActiveSheet()->getStyle('B' . $LastRow3 . ':D' . $LastRow5)->applyFromArray(
										array(
											'fill' => array(
												'type' => PHPExcel_Style_Fill::FILL_SOLID,
												'color' => array(
													'rgb' => 'f2f2f2'
												)
											),
											'font' => array(
												'bold' => FALSE,
												'size' => 7.5,
												'name' => 'Verdana',
												'color' => array(
													'rgb' => '333333'
												)
											)
										)
									);

									$object->getActiveSheet()->getStyle('C' . $LastRow3 . ':C' . $LastRow5)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
									$object->getActiveSheet()->mergeCells('C' . $LastRow3 . ':D' . $LastRow3);
									$object->getActiveSheet()->mergeCells('C' . $LastRow4 . ':D' . $LastRow4);
									$object->getActiveSheet()->mergeCells('C' . $LastRow5 . ':D' . $LastRow5);
									$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow3, "Bulan");
									$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow3, ": $IncomePerMonth $IncomeYear");
									$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow4, "Laporan Admin");
									$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow4, ": $StaffName");
									$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow5, "Total Pendapatan");
									$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow5, ": Rp. " . number_format($countTotal));

									$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
									header('Content-Type: application/vnd.ms-excel');
									header('Content-Disposition: attachment; filename = "' . $FileName . '.xls"');
									$object_writer->save('php://output');
								} else {

									$this->session->set_flashdata('msgError', 'Proses cetak data laporan pendapatan gagal');
									$this->session->set_flashdata('msgError_c', 'Tidak ada data pembayaran ditemukan dengan kriteria yang dipilih');
									redirect('admin_panel/laporan');
								}
							} elseif ($IncomePeriod == 'Tahunan') {

								$paymentTotal = $this->M_Main->cIncomePYTotal($classCode, $studentID, $IncomeYear, $printType);

								if ($paymentTotal >= 1) {

									if ($classCode != 'Semua') {

										$getClass = $this->M_Main->_specific('tbl_data_kelas', array('nama_kelas', 'tahun_ajaran'), array('kode_kelas' => $classCode));

										if ($getClass->num_rows() >= 1) {

											foreach ($getClass->result() as $value) {

												$className  = $value->nama_kelas;
												$classYear  = $value->tahun_ajaran;
											}
										} else {
											$className = '-';
											$classYear = '-';
										}
									} else {
										$className = '-';
										$classYear = '-';
									}

									$appData = $this->M_Main->_getApps();

									$SchName  = $appData['schName'];
									$SchAddr  = $appData['schAddress'];
									$SchPhone = $appData['schPhone'];
									$SchEmail = $appData['schEmail'];

									$SchName = strtoupper($SchName);
									$SchInfo = "\r$SchAddr\rTelepon: $SchPhone Email: $SchEmail";
									$DocInfo = "LAPORAN TOTAL PENDAPATAN TAHUNAN\r\rFilter Kelas : $classCode\rNama Kelas : $className\rTahun Ajaran : $classYear";

									$object = new PHPExcel();
									$object->setActiveSheetIndex(0);
									$object->getActiveSheet()->setTitle("LAPORAN TOTAL PENDAPATAN");
									$object->setActiveSheetIndex(0)->setCellValue('A1', $SchName);
									$object->setActiveSheetIndex(0)->setCellValue('A2', $SchInfo);
									$object->setActiveSheetIndex(0)->setCellValue('A3', $DocInfo);

									$object->getDefaultStyle()->applyFromArray(array(
										'font' => array(
											'bold' => FALSE,
											'size' => 9,
											'color' => array(
												'rgb' => '333333'
											)
										)
									));

									$object->getActiveSheet()->getStyle('A1:I1')->applyFromArray(array(
										'font' => array(
											'bold' => TRUE,
											'size' => 14,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									));
									$object->getActiveSheet()->getStyle('A1:I1')->getBorders()->getTop()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
									$object->getActiveSheet()->getStyle('A1:I1')->getBorders()->getLeft()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
									$object->getActiveSheet()->getStyle('A1:I1')->getBorders()->getRight()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
									$object->getActiveSheet()->getStyle('A2:I2')->applyFromArray(array(
										'font' => array(
											'bold' => FALSE,
											'size' => 8,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									));
									$object->getActiveSheet()->getStyle('A2:I2')->getBorders()->getLeft()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
									$object->getActiveSheet()->getStyle('A2:I2')->getBorders()->getRight()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
									$object->getActiveSheet()->getStyle('A3:I3')->applyFromArray(array(
										'borders' => array(
											'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN
											)
										),
										'fill' => array(
											'type' => PHPExcel_Style_Fill::FILL_SOLID,
											'color' => array(
												'rgb' => 'f2f2f2'
											)
										),
										'font' => array(
											'bold' => FALSE,
											'size' => 7.5,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									));

									$object->getActiveSheet()->getStyle('A4:I4')->applyFromArray(array(
										'borders' => array(
											'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN
											)
										),
										'fill' => array(
											'type' => PHPExcel_Style_Fill::FILL_SOLID,
											'color' => array(
												'rgb' => '92d050'
											)
										),
										'font' => array(
											'bold' => TRUE,
											'size' => 8,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									));

									$object->getActiveSheet()->mergeCells('A1:I1');
									$object->getActiveSheet()->mergeCells('A2:I2');
									$object->getActiveSheet()->mergeCells('A3:I3');
									$object->getActiveSheet()->getRowDimension('1')->setRowHeight(30);
									$object->getActiveSheet()->getRowDimension('2')->setRowHeight(35);
									$object->getActiveSheet()->getRowDimension('3')->setRowHeight(65);
									$object->getActiveSheet()->getRowDimension('4')->setRowHeight(25);
									$object->getActiveSheet()->getStyle('A2')->getAlignment()->setWrapText(true);
									$object->getActiveSheet()->getStyle('A3')->getAlignment()->setWrapText(true);
									$object->getActiveSheet()->getStyle('A')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
									$object->getActiveSheet()->getStyle('A3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
									$object->getActiveSheet()->getStyle('A1:I2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
									$object->getActiveSheet()->getStyle('A1:I2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
									$object->getActiveSheet()->getStyle('A4:I4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
									$object->getActiveSheet()->getStyle('A1:I1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_BOTTOM);
									$object->getActiveSheet()->getStyle('A2:I2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
									$object->getActiveSheet()->getStyle('A3:I3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
									$object->getActiveSheet()->getStyle('A4:I4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
									$object->getActiveSheet()->getStyle('E')->getAlignment()->setWrapText(true);
									$object->getActiveSheet()->getStyle('F')->getAlignment()->setWrapText(true);
									$object->getActiveSheet()->getStyle('C:D')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
									$object->getActiveSheet()->getStyle('G:H')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
									$object->getActiveSheet()->getStyle('A:I')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
									$object->getActiveSheet()->getColumnDimension('A')->setWidth(7);	// NO
									$object->getActiveSheet()->getColumnDimension('B')->setWidth(35);	// Nama Siswa/i
									$object->getActiveSheet()->getColumnDimension('C')->setWidth(20);	// Nama Kelas
									$object->getActiveSheet()->getColumnDimension('D')->setWidth(20);	// T.A (Tahun AJaran)
									$object->getActiveSheet()->getColumnDimension('E')->setWidth(25);	// Pembayaran Tagihan
									$object->getActiveSheet()->getColumnDimension('F')->setWidth(40);	// Rincian Tagihan
									$object->getActiveSheet()->getColumnDimension('G')->setWidth(25);	// Waktu Pembayaran
									$object->getActiveSheet()->getColumnDimension('H')->setWidth(15);	// Jumlah
									$object->getActiveSheet()->getColumnDimension('I')->setWidth(35);	// Admin Pemroses

									$table_columns = array(
										"No",
										"Nama Siswa/i",
										"Nama Kelas",
										"T.A",
										"Pembayaran Tagihan",
										"Detail Tagihan",
										"Waktu Pembayaran",
										"Jumlah",
										"Admin Pemroses"
									);

									$column = 0;

									foreach ($table_columns as $field) {
										$object->getActiveSheet()->setCellValueByColumnAndRow($column, 4, $field);
										$column++;
									}

									$excel_row = 5;
									$nomor 	   = 1;

									$getPayment = $this->M_Main->gIncomePYTotal($classCode, $studentID, $IncomeYear, $printType);

									foreach ($getPayment as $payment) {

										$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $nomor++);
										$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $payment->nama_siswa);
										$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $payment->nama_kelas);
										$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $payment->tahun_ajaran);
										$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $payment->pembayaran_tagihan);

										$query = $this->db->query("SELECT tagihan_1, tagihan_2, tagihan_3, tagihan_4, tagihan_5, tagihan_6, tagihan_7, tagihan_8, tagihan_9, tagihan_10, nama_tagihan_1, nama_tagihan_2, nama_tagihan_3, nama_tagihan_4, nama_tagihan_5, nama_tagihan_6, nama_tagihan_7, nama_tagihan_8, nama_tagihan_9, nama_tagihan_10 FROM tbl_data_tagihan WHERE id_tagihan IN ($payment->id_tagihan)");

										foreach ($query->result() as $value) {

											if ($value->tagihan_10 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r - " . $value->nama_tagihan_6 . "\r - " . $value->nama_tagihan_7 . "\r - " . $value->nama_tagihan_8 . "\r - " . $value->nama_tagihan_9 . "\r - " . $value->nama_tagihan_10 . "\r");
											} elseif ($value->tagihan_9 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r - " . $value->nama_tagihan_6 . "\r - " . $value->nama_tagihan_7 . "\r - " . $value->nama_tagihan_8 . "\r - " . $value->nama_tagihan_9 . "\r");
											} elseif ($value->tagihan_8 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r - " . $value->nama_tagihan_6 . "\r - " . $value->nama_tagihan_7 . "\r - " . $value->nama_tagihan_8 . "\r");
											} elseif ($value->tagihan_7 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r - " . $value->nama_tagihan_6 . "\r - " . $value->nama_tagihan_7 . "\r");
											} elseif ($value->tagihan_6 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r - " . $value->nama_tagihan_6 . "\r");
											} elseif ($value->tagihan_5 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r - " . $value->nama_tagihan_5 . "\r");
											} elseif ($value->tagihan_4 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r - " . $value->nama_tagihan_4 . "\r");
											} elseif ($value->tagihan_3 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r - " . $value->nama_tagihan_3 . "\r");
											} elseif ($value->tagihan_2 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r - " . $value->nama_tagihan_1 . "\r - " . $value->nama_tagihan_2 . "\r");
											} elseif ($value->tagihan_1 != 0) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r");
											} else {

												$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r");
											}
										}

										$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $payment->waktu_pembayaran);
										$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $payment->total_pembayaran);
										$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $payment->nama_staff);
										$excel_row++;

										$countTotal[] = $payment->total_pembayaran;
									}

									if (isset($countTotal)) {

										$countTotal = array_sum($countTotal);
									} else {

										$countTotal = 0;
									}

									if ($printType == 'type-1') {

										$StaffName = $userFullName;
									} else {

										$StaffName = 'Seluruh Admin';
									}

									if ($classCode == 'Semua') {

										$FileName = "Laporan Total Pendapatan Tahun $IncomeYear";
									} else {

										if ($studentID == 'Semua') {

											$FileName = "Laporan Total Pendapatan Tahun $IncomeYear Kelas $className $classYear";
										} else {

											$FileName = "Laporan Total Pendapatan Tahun $IncomeYear Kelas $className $classYear";
										}
									}

									$LastRow = $object->setActiveSheetIndex(0)->getHighestRow() + 1;
									$LastRow2 = $LastRow + 1;
									$LastRow3 = $LastRow2 + 1;
									$LastRow4 = $LastRow3 + 1;
									$LastRow5 = $LastRow4 + 1;

									$object->getActiveSheet()->getStyle('A5' . ':I' . $LastRow)->applyFromArray(array(
										'borders' => array(
											'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN
											)
										),
									));

									$object->getActiveSheet()->mergeCells('A' . $LastRow . ':I' . $LastRow);
									$object->getActiveSheet()->getStyle('A' . $LastRow . ':I' . $LastRow)->applyFromArray(array(
										'borders' => array(
											'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN
											)
										),
										'fill' => array(
											'type' => PHPExcel_Style_Fill::FILL_SOLID,
											'color' => array(
												'rgb' => '92d050'
											)
										)
									));

									$object->getActiveSheet()->getStyle('B' . $LastRow3 . ':D' . $LastRow5)->applyFromArray(
										array(
											'fill' => array(
												'type' => PHPExcel_Style_Fill::FILL_SOLID,
												'color' => array(
													'rgb' => 'f2f2f2'
												)
											),
											'font' => array(
												'bold' => FALSE,
												'size' => 7.5,
												'name' => 'Verdana',
												'color' => array(
													'rgb' => '333333'
												)
											)
										)
									);

									$object->getActiveSheet()->getStyle('C' . $LastRow3 . ':C' . $LastRow5)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
									$object->getActiveSheet()->mergeCells('C' . $LastRow3 . ':D' . $LastRow3);
									$object->getActiveSheet()->mergeCells('C' . $LastRow4 . ':D' . $LastRow4);
									$object->getActiveSheet()->mergeCells('C' . $LastRow5 . ':D' . $LastRow5);
									$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow3, "Tahun");
									$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow3, ": $IncomeYear");
									$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow4, "Laporan Admin");
									$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow4, ": $StaffName");
									$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow5, "Total Pendapatan");
									$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow5, ": Rp. " . number_format($countTotal));

									$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
									header('Content-Type: application/vnd.ms-excel');
									header('Content-Disposition: attachment; filename = "' . $FileName . '.xls"');
									$object_writer->save('php://output');
								} else {

									$this->session->set_flashdata('msgError', 'Proses cetak data laporan pendapatan gagal');
									$this->session->set_flashdata('msgError_c', 'Tidak ada data pembayaran ditemukan dengan kriteria yang dipilih');
									redirect('admin_panel/laporan');
								}
							} else {

								redirect('admin_panel/laporan');
							}
						} elseif ($dataLaporan == 'type-lt') {

							$paymentTotal = $this->M_Main->cIncomePBTTotal($billTag, $classCode, $studentID);

							if ($paymentTotal >= 1) {

								$getBillTag = $this->M_Main->_specific('tbl_label_tagihan', array('nama_tagihan', 'total_biaya'), array('kode_tagihan' => $billTag));

								if ($getBillTag->num_rows() >= 1) {

									foreach ($getBillTag->result() as $value) {

										$billName  = $value->nama_tagihan;
										$billTotal = $value->total_biaya;
									}
								} else {
									$billName  = $billTag;
									$billTotal = 0;
								}

								if ($classCode != 'Semua') {

									$getClass = $this->M_Main->_specific('tbl_data_kelas', array('nama_kelas', 'tahun_ajaran'), array('kode_kelas' => $classCode));

									if ($getClass->num_rows() >= 1) {

										foreach ($getClass->result() as $value) {

											$className  = $value->nama_kelas;
											$classYear  = $value->tahun_ajaran;
										}
									} else {
										$className = '-';
										$classYear = '-';
									}
								} else {
									$className = '-';
									$classYear = '-';
								}

								$appData = $this->M_Main->_getApps();

								$SchName  = $appData['schName'];
								$SchAddr  = $appData['schAddress'];
								$SchPhone = $appData['schPhone'];
								$SchEmail = $appData['schEmail'];

								$SchName = strtoupper($SchName);
								$SchInfo = "\r$SchAddr\rTelepon: $SchPhone Email: $SchEmail";
								$DocInfo = "LAPORAN PEMBAYARAN LABEL TAGIHAN\r\rKode Tagihan : $billTag\rNama Tagihan : $billName\rBiaya Tagihan : Rp. " . number_format($billTotal);

								$object = new PHPExcel();
								$object->setActiveSheetIndex(0);
								$object->getActiveSheet()->setTitle("LAPORAN LABEL TAGIHAN");
								$object->setActiveSheetIndex(0)->setCellValue('A1', $SchName);
								$object->setActiveSheetIndex(0)->setCellValue('A2', $SchInfo);
								$object->setActiveSheetIndex(0)->setCellValue('A3', $DocInfo);
								$object->getDefaultStyle()->applyFromArray(array(
									'font' => array(
										'bold' => FALSE,
										'size' => 9,
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A1:I1')->applyFromArray(array(
									'font' => array(
										'bold' => TRUE,
										'size' => 14,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A1:I1')->getBorders()->getTop()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A1:I1')->getBorders()->getLeft()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A1:I1')->getBorders()->getRight()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A2:I2')->applyFromArray(array(
									'font' => array(
										'bold' => FALSE,
										'size' => 8,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A2:I2')->getBorders()->getLeft()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A2:I2')->getBorders()->getRight()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A3:I3')->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
									'fill' => array(
										'type' => PHPExcel_Style_Fill::FILL_SOLID,
										'color' => array(
											'rgb' => 'f2f2f2'
										)
									),
									'font' => array(
										'bold' => FALSE,
										'size' => 7.5,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A4:I4')->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
									'fill' => array(
										'type' => PHPExcel_Style_Fill::FILL_SOLID,
										'color' => array(
											'rgb' => '92d050'
										)
									),
									'font' => array(
										'bold' => TRUE,
										'size' => 8,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->mergeCells('A1:I1');
								$object->getActiveSheet()->mergeCells('A2:I2');
								$object->getActiveSheet()->mergeCells('A3:I3');
								$object->getActiveSheet()->getRowDimension('1')->setRowHeight(30);
								$object->getActiveSheet()->getRowDimension('2')->setRowHeight(35);
								$object->getActiveSheet()->getRowDimension('3')->setRowHeight(65);
								$object->getActiveSheet()->getRowDimension('4')->setRowHeight(25);
								$object->getActiveSheet()->getStyle('A2')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('A3')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('A')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('A3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('A1:I2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('A1:I2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('A4:I4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('A1:I1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_BOTTOM);
								$object->getActiveSheet()->getStyle('A2:I2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
								$object->getActiveSheet()->getStyle('A3:I3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
								$object->getActiveSheet()->getStyle('A4:I4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
								$object->getActiveSheet()->getStyle('E')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('F')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('C:D')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('G:H')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('A:I')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
								$object->getActiveSheet()->getColumnDimension('A')->setWidth(7);	// NO
								$object->getActiveSheet()->getColumnDimension('B')->setWidth(35);	// Nama Siswa/i
								$object->getActiveSheet()->getColumnDimension('C')->setWidth(20);	// Nama Kelas
								$object->getActiveSheet()->getColumnDimension('D')->setWidth(20);	// T.A (Tahun AJaran)
								$object->getActiveSheet()->getColumnDimension('E')->setWidth(25);	// Pembayaran Tagihan
								$object->getActiveSheet()->getColumnDimension('F')->setWidth(40);	// Rincian Tagihan
								$object->getActiveSheet()->getColumnDimension('G')->setWidth(25);	// Waktu Pembayaran
								$object->getActiveSheet()->getColumnDimension('H')->setWidth(15);	// Jumlah
								$object->getActiveSheet()->getColumnDimension('I')->setWidth(35);	// Admin Pemroses

								$column = 0;

								$table_columns = array(
									"No",
									"Nama Siswa/i",
									"Kelas",
									"T.A",
									"Pembayaran Tagihan",
									"Rincian Tagihan",
									"Waktu Pembayaran",
									"Jumlah",
									"Admin Pemroses"
								);

								foreach ($table_columns as $field) {
									$object->getActiveSheet()->setCellValueByColumnAndRow($column, 4, $field);
									$column++;
								}

								$excel_row = 5;
								$nomor 	   = 1;

								if ($printType == 'type-1') {

									$AddStaffName = "AND nama_staff = '$userFullName'";
									$StaffName = $userFullName;
								} else {

									$AddStaffName = '';
									$StaffName = 'Seluruh Admin';
								}

								if ($classCode == 'Semua') {

									$getBill = $this->db->query("SELECT * FROM tbl_data_tagihan WHERE kode_label_1 = '$billTag' OR kode_label_2 = '$billTag' OR kode_label_3 = '$billTag' OR kode_label_4 = '$billTag' OR kode_label_5 = '$billTag' OR kode_label_6 = '$billTag' OR kode_label_7 = '$billTag' OR kode_label_8 = '$billTag' OR kode_label_9 = '$billTag' OR kode_label_10 = '$billTag' ORDER BY updated_at ASC");

									if ($getBill->num_rows() >= 1) {

										foreach ($getBill->result() as $value) {

											$paymentCode1 = $value->kode_pembayaran_1;
											$paymentCode2 = $value->kode_pembayaran_2;
											$paymentCode3 = $value->kode_pembayaran_3;
											$paymentCode4 = $value->kode_pembayaran_4;
											$paymentCode5 = $value->kode_pembayaran_5;
											$paymentCode6 = $value->kode_pembayaran_6;

											if ($paymentCode6 != NULL) {

												$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1', '$paymentCode2', '$paymentCode3', '$paymentCode4', '$paymentCode5', '$paymentCode6') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
											} elseif ($paymentCode5 != NULL) {

												$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1', '$paymentCode2', '$paymentCode3' ,'$paymentCode4', '$paymentCode5') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
											} elseif ($paymentCode4 != NULL) {

												$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1', '$paymentCode2', '$paymentCode3', '$paymentCode4') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
											} elseif ($paymentCode3 != NULL) {

												$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1', '$paymentCode2', '$paymentCode3') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
											} elseif ($paymentCode2 != NULL) {

												$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1', '$paymentCode2') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
											} elseif ($paymentCode1 != NULL) {

												$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
											} else {

												$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
											}

											foreach ($query->result() as $payment) {

												$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $nomor++);
												$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $payment->nama_siswa);
												$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $payment->nama_kelas);
												$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $payment->tahun_ajaran);
												$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $payment->pembayaran_tagihan);

												if ($value->tagihan_10 != 0) {

													$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r " . $value->nama_tagihan_6 . "\r " . $value->nama_tagihan_7 . "\r " . $value->nama_tagihan_8 . "\r " . $value->nama_tagihan_9 . "\r " . $value->nama_tagihan_10 . "\r ");
												} elseif ($value->tagihan_9 != 0) {

													$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r " . $value->nama_tagihan_6 . "\r " . $value->nama_tagihan_7 . "\r " . $value->nama_tagihan_8 . "\r " . $value->nama_tagihan_9 . "\r ");
												} elseif ($value->tagihan_8 != 0) {

													$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r " . $value->nama_tagihan_6 . "\r " . $value->nama_tagihan_7 . "\r " . $value->nama_tagihan_8 . "\r ");
												} elseif ($value->tagihan_7 != 0) {

													$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r " . $value->nama_tagihan_6 . "\r " . $value->nama_tagihan_7 . "\r ");
												} elseif ($value->tagihan_6 != 0) {

													$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r " . $value->nama_tagihan_6 . "\r ");
												} elseif ($value->tagihan_5 != 0) {

													$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r ");
												} elseif ($value->tagihan_4 != 0) {

													$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r ");
												} elseif ($value->tagihan_3 != 0) {

													$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r ");
												} elseif ($value->tagihan_2 != 0) {

													$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r ");
												} elseif ($value->tagihan_1 != 0) {

													$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r ");
												} else {

													$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r ");
												}

												$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $payment->waktu_pembayaran);
												$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $payment->total_pembayaran);
												$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $payment->nama_staff);
												$excel_row++;

												$countTotal[] = $payment->total_pembayaran;
											}
										}
									} else {

										$this->session->set_flashdata('msgError', 'Proses cetak data laporan label tagihan gagal');
										$this->session->set_flashdata('msgError_c', 'Tidak ada data pembayaran ditemukan dengan kriteria yang dipilih');
										redirect('admin_panel/laporan');
									}
								} else {

									if ($studentID == 'Semua') {

										$getBill = $this->db->query("SELECT * FROM tbl_data_tagihan WHERE kode_kelas = '$classCode' AND kode_label_1 = '$billTag' OR kode_label_2 = '$billTag' OR kode_label_3 = '$billTag' OR kode_label_4 = '$billTag' OR kode_label_5 = '$billTag' ORDER BY updated_at ASC");

										if ($getBill->num_rows() >= 1) {

											foreach ($getBill->result() as $value) {

												$paymentCode1 = $value->kode_pembayaran_1;
												$paymentCode2 = $value->kode_pembayaran_2;
												$paymentCode3 = $value->kode_pembayaran_3;
												$paymentCode4 = $value->kode_pembayaran_4;
												$paymentCode5 = $value->kode_pembayaran_5;
												$paymentCode6 = $value->kode_pembayaran_6;

												if ($paymentCode6 != NULL) {

													$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1', '$paymentCode2', '$paymentCode3', '$paymentCode4', '$paymentCode5', '$paymentCode6') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
												} elseif ($paymentCode5 != NULL) {

													$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1', '$paymentCode2', '$paymentCode3', '$paymentCode4', '$paymentCode5') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
												} elseif ($paymentCode4 != NULL) {

													$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1', '$paymentCode2', '$paymentCode3', '$paymentCode4') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
												} elseif ($paymentCode3 != NULL) {

													$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1', '$paymentCode2', '$paymentCode3') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
												} elseif ($paymentCode2 != NULL) {

													$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1', '$paymentCode2') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
												} elseif ($paymentCode1 != NULL) {

													$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran = '$paymentCode1' $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
												} else {

													$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran = '$paymentCode1' $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
												}

												foreach ($query->result() as $payment) {

													$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $nomor++);
													$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $payment->nama_siswa);
													$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $payment->nama_kelas);
													$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $payment->tahun_ajaran);
													$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $payment->pembayaran_tagihan);

													if ($value->tagihan_10 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r " . $value->nama_tagihan_6 . "\r " . $value->nama_tagihan_7 . "\r " . $value->nama_tagihan_8 . "\r " . $value->nama_tagihan_9 . "\r " . $value->nama_tagihan_10 . "\r ");
													} elseif ($value->tagihan_9 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r " . $value->nama_tagihan_6 . "\r " . $value->nama_tagihan_7 . "\r " . $value->nama_tagihan_8 . "\r " . $value->nama_tagihan_9 . "\r ");
													} elseif ($value->tagihan_8 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r " . $value->nama_tagihan_6 . "\r " . $value->nama_tagihan_7 . "\r " . $value->nama_tagihan_8 . "\r ");
													} elseif ($value->tagihan_7 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r " . $value->nama_tagihan_6 . "\r " . $value->nama_tagihan_7 . "\r ");
													} elseif ($value->tagihan_6 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r " . $value->nama_tagihan_6 . "\r ");
													} elseif ($value->tagihan_5 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r ");
													} elseif ($value->tagihan_4 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r ");
													} elseif ($value->tagihan_3 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r ");
													} elseif ($value->tagihan_2 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r ");
													} elseif ($value->tagihan_1 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r ");
													} else {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r ");
													}

													$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $payment->waktu_pembayaran);
													$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $payment->total_pembayaran);
													$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $payment->nama_staff);
													$excel_row++;

													$countTotal[] = $payment->total_pembayaran;
												}
											}
										} else {

											$this->session->set_flashdata('msgError', 'Proses cetak data laporan label tagihan gagal');
											$this->session->set_flashdata('msgError_c', 'Tidak ada data pembayaran ditemukan dengan kriteria yang dipilih');
											redirect('admin_panel/laporan');
										}
									} else {

										$getBill = $this->db->query("SELECT * FROM tbl_data_tagihan WHERE id_siswa = '$studentID' AND kode_label_1 = '$billTag' OR kode_label_2 = '$billTag' OR kode_label_3 = '$billTag' OR kode_label_4 = '$billTag' OR kode_label_5 = '$billTag' ORDER BY updated_at ASC");

										if ($getBill->num_rows() >= 1) {

											foreach ($getBill->result() as $value) {

												$paymentCode1 = $value->kode_pembayaran_1;
												$paymentCode2 = $value->kode_pembayaran_2;
												$paymentCode3 = $value->kode_pembayaran_3;
												$paymentCode4 = $value->kode_pembayaran_4;
												$paymentCode5 = $value->kode_pembayaran_5;
												$paymentCode6 = $value->kode_pembayaran_6;

												if ($paymentCode6 != NULL) {

													$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1', '$paymentCode2', '$paymentCode3', '$paymentCode4', '$paymentCode5', '$paymentCode6') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
												} elseif ($paymentCode5 != NULL) {

													$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1', '$paymentCode2', '$paymentCode3', '$paymentCode4', '$paymentCode5') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
												} elseif ($paymentCode4 != NULL) {

													$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1', '$paymentCode2', '$paymentCode3', '$paymentCode4') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
												} elseif ($paymentCode3 != NULL) {

													$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1', '$paymentCode2', '$paymentCode3') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
												} elseif ($paymentCode2 != NULL) {

													$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran IN('$paymentCode1', '$paymentCode2') $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
												} elseif ($paymentCode1 != NULL) {

													$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran = '$paymentCode1' $AddStaffName AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
												} else {

													$query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_pembayaran = '$paymentCode1' AND tanggal_pembayaran BETWEEN '$dateFrom' AND '$dateTo' ORDER BY waktu_pembayaran DESC");
												}

												foreach ($query->result() as $payment) {

													$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $nomor++);
													$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $payment->nama_siswa);
													$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $payment->nama_kelas);
													$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $payment->tahun_ajaran);
													$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $payment->pembayaran_tagihan);

													if ($value->tagihan_10 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r " . $value->nama_tagihan_6 . "\r " . $value->nama_tagihan_7 . "\r " . $value->nama_tagihan_8 . "\r " . $value->nama_tagihan_9 . "\r " . $value->nama_tagihan_10 . "\r ");
													} elseif ($value->tagihan_9 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r " . $value->nama_tagihan_6 . "\r " . $value->nama_tagihan_7 . "\r " . $value->nama_tagihan_8 . "\r " . $value->nama_tagihan_9 . "\r ");
													} elseif ($value->tagihan_8 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r " . $value->nama_tagihan_6 . "\r " . $value->nama_tagihan_7 . "\r " . $value->nama_tagihan_8 . "\r ");
													} elseif ($value->tagihan_7 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r " . $value->nama_tagihan_6 . "\r " . $value->nama_tagihan_7 . "\r ");
													} elseif ($value->tagihan_6 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r " . $value->nama_tagihan_6 . "\r ");
													} elseif ($value->tagihan_5 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r " . $value->nama_tagihan_5 . "\r ");
													} elseif ($value->tagihan_4 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r " . $value->nama_tagihan_4 . "\r ");
													} elseif ($value->tagihan_3 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r " . $value->nama_tagihan_3 . "\r ");
													} elseif ($value->tagihan_2 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r " . $value->nama_tagihan_2 . "\r ");
													} elseif ($value->tagihan_1 != 0) {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r ");
													} else {

														$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, "\r " . $value->nama_tagihan_1 . "\r ");
													}

													$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $payment->waktu_pembayaran);
													$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $payment->total_pembayaran);
													$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $payment->nama_staff);
													$excel_row++;

													$countTotal[] = $payment->total_pembayaran;
												}
											}
										} else {

											$this->session->set_flashdata('msgError', 'Proses cetak data laporan label tagihan gagal');
											$this->session->set_flashdata('msgError_c', 'Tidak ada data pembayaran ditemukan dengan kriteria yang dipilih');
											redirect('admin_panel/laporan');
										}
									}
								}

								if (isset($countTotal)) {

									$countTotal = array_sum($countTotal);
								} else {

									$countTotal = 0;
								}

								if ($classCode == 'Semua') {

									$FileName = "Laporan Label Tagihan $billTag Periode $dateFrom s.d $dateTo";
								} else {

									if ($studentID == 'Semua') {

										$FileName = "Laporan Label Tagihan $billTag Kelas $className $classYear Periode $dateFrom s.d $dateTo";
									} else {

										$FileName = "Laporan Label Tagihan $billTag Kelas $className $classYear Periode $dateFrom s.d $dateTo";
									}
								}

								$LastRow = $object->setActiveSheetIndex(0)->getHighestRow() + 1;
								$LastRow2 = $LastRow + 1;
								$LastRow3 = $LastRow2 + 1;
								$LastRow4 = $LastRow3 + 1;
								$LastRow5 = $LastRow4 + 1;

								$object->getActiveSheet()->getStyle('A5' . ':I' . $LastRow)->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
								));
								$object->getActiveSheet()->mergeCells('A' . $LastRow . ':I' . $LastRow);
								$object->getActiveSheet()->getStyle('A' . $LastRow . ':I' . $LastRow)->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
									'fill' => array(
										'type' => PHPExcel_Style_Fill::FILL_SOLID,
										'color' => array(
											'rgb' => '92d050'
										)
									)
								));
								$object->getActiveSheet()->getStyle('B' . $LastRow3 . ':D' . $LastRow5)->applyFromArray(
									array(
										'fill' => array(
											'type' => PHPExcel_Style_Fill::FILL_SOLID,
											'color' => array(
												'rgb' => 'f2f2f2'
											)
										),
										'font' => array(
											'bold' => FALSE,
											'size' => 7.5,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									)
								);
								$object->getActiveSheet()->getStyle('C' . $LastRow3 . ':C' . $LastRow5)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->mergeCells('C' . $LastRow3 . ':D' . $LastRow3);
								$object->getActiveSheet()->mergeCells('C' . $LastRow4 . ':D' . $LastRow4);
								$object->getActiveSheet()->mergeCells('C' . $LastRow5 . ':D' . $LastRow5);
								$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow3, "Periode");
								$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow3, ": $datePeriode");
								$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow4, "Laporan Admin");
								$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow4, ": $StaffName");
								$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow5, "Total Pembayaran");
								$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow5, ": Rp. " . number_format($countTotal));
								$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
								header('Content-Type: application/vnd.ms-excel');
								header('Content-Disposition: attachment; filename = "' . $FileName . '.xls"');
								$object_writer->save('php://output');
							} else {

								$this->session->set_flashdata('msgError', 'Proses cetak data laporan label tagihan gagal');
								$this->session->set_flashdata('msgError_c', 'Tidak ada data pembayaran ditemukan dengan kriteria yang dipilih');
								redirect('admin_panel/laporan');
							}
						} elseif ($dataLaporan == 'type-rt') {

							$studentTotal = $this->M_Main->cStudentData($classCode);

							if ($studentTotal >= 1) {

								if ($classCode != 'Semua') {

									$getClass = $this->M_Main->_specific('tbl_data_kelas', array('nama_kelas', 'tahun_ajaran'), array('kode_kelas' => $classCode));

									if ($getClass->num_rows() >= 1) {

										foreach ($getClass->result() as $value) {

											$className  = $value->nama_kelas;
											$classYear  = $value->tahun_ajaran;
										}
									} else {
										$className = '-';
										$classYear = '-';
									}
								} else {
									$className = '-';
									$classYear = '-';
								}

								$appData = $this->M_Main->_getApps();

								$SchName  = $appData['schName'];
								$SchAddr  = $appData['schAddress'];
								$SchPhone = $appData['schPhone'];
								$SchEmail = $appData['schEmail'];

								$SchName = strtoupper($SchName);
								$SchInfo = "\r$SchAddr\rTelepon: $SchPhone Email: $SchEmail";
								$DocInfo = "LAPORAN REKAP TAGIHAN PERKELAS\r\rFilter Kelas : $classCode\rNama Kelas : $className\rTahun Ajaran : $classYear";

								$object = new PHPExcel();
								$object->setActiveSheetIndex(0);
								$object->getActiveSheet()->setTitle("LAPORAN REKAP TAGIHAN");
								$object->setActiveSheetIndex(0)->setCellValue('A1', $SchName);
								$object->setActiveSheetIndex(0)->setCellValue('A2', $SchInfo);
								$object->setActiveSheetIndex(0)->setCellValue('A3', $DocInfo);
								$object->getDefaultStyle()->applyFromArray(array(
									'font' => array(
										'bold' => FALSE,
										'size' => 9,
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A1:O1')->applyFromArray(array(
									'font' => array(
										'bold' => TRUE,
										'size' => 14,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A1:O1')->getBorders()->getTop()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A1:O1')->getBorders()->getLeft()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A1:O1')->getBorders()->getRight()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A2:O2')->applyFromArray(array(
									'font' => array(
										'bold' => FALSE,
										'size' => 8,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A2:O2')->getBorders()->getLeft()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A2:O2')->getBorders()->getRight()->applyFromArray(array('style' => PHPExcel_Style_Border::BORDER_THIN));
								$object->getActiveSheet()->getStyle('A3:O3')->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
									'fill' => array(
										'type' => PHPExcel_Style_Fill::FILL_SOLID,
										'color' => array(
											'rgb' => 'f2f2f2'
										)
									),
									'font' => array(
										'bold' => FALSE,
										'size' => 7.5,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->getStyle('A4:O4')->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
									'fill' => array(
										'type' => PHPExcel_Style_Fill::FILL_SOLID,
										'color' => array(
											'rgb' => '92d050'
										)
									),
									'font' => array(
										'bold' => TRUE,
										'size' => 8,
										'name' => 'Verdana',
										'color' => array(
											'rgb' => '333333'
										)
									)
								));
								$object->getActiveSheet()->mergeCells('A1:O1');
								$object->getActiveSheet()->mergeCells('A2:O2');
								$object->getActiveSheet()->mergeCells('A3:O3');
								$object->getActiveSheet()->mergeCells('A4:A5');
								$object->getActiveSheet()->mergeCells('B4:B5');
								$object->getActiveSheet()->mergeCells('C4:C5');
								$object->getActiveSheet()->mergeCells('D4:D5');
								$object->getActiveSheet()->mergeCells('E4:E5');
								$object->getActiveSheet()->mergeCells('F4:F5');
								$object->getActiveSheet()->mergeCells('O4:O5');
								$object->getActiveSheet()->mergeCells('G4:J4');
								$object->getActiveSheet()->mergeCells('K4:N4');
								$object->getActiveSheet()->getRowDimension('1')->setRowHeight(30);
								$object->getActiveSheet()->getRowDimension('2')->setRowHeight(35);
								$object->getActiveSheet()->getRowDimension('3')->setRowHeight(65);
								$object->getActiveSheet()->getRowDimension('4')->setRowHeight(25);
								$object->getActiveSheet()->getStyle('A2')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('A3')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('A')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('A3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('A1:O2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('A1:O2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('A4:O4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('A1:O1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_BOTTOM);
								$object->getActiveSheet()->getStyle('A2:O2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
								$object->getActiveSheet()->getStyle('A3:O3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
								$object->getActiveSheet()->getStyle('A4:O4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
								$object->getActiveSheet()->getStyle('F')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('J')->getAlignment()->setWrapText(true);
								$object->getActiveSheet()->getStyle('A:B')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('D:F')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('G:O')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
								$object->getActiveSheet()->getStyle('G5:O5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$object->getActiveSheet()->getStyle('G5:O5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
								$object->getActiveSheet()->getColumnDimension('A')->setWidth(7);	// NO
								$object->getActiveSheet()->getColumnDimension('B')->setWidth(15);	// NIS
								$object->getActiveSheet()->getColumnDimension('C')->setWidth(35);	// Nama Siswa/I
								$object->getActiveSheet()->getColumnDimension('D')->setWidth(20);	// Nama Kelas
								$object->getActiveSheet()->getColumnDimension('E')->setWidth(20); 	// T.A (Tahun Ajaran)
								$object->getActiveSheet()->getColumnDimension('F')->setWidth(20);	// Jumlah Tagihan
								$object->getActiveSheet()->getColumnDimension('G')->setWidth(15);	// Tagihan Lunas
								$object->getActiveSheet()->getColumnDimension('H')->setWidth(15);	// Tagihan Lunas
								$object->getActiveSheet()->getColumnDimension('I')->setWidth(15);	// Tagihan Lunas
								$object->getActiveSheet()->getColumnDimension('J')->setWidth(15);	// Sisa Tunggakan
								$object->getActiveSheet()->getColumnDimension('K')->setWidth(15);	// Total Tagihan
								$object->getActiveSheet()->getColumnDimension('L')->setWidth(15);	// Total Tagihan
								$object->getActiveSheet()->getColumnDimension('M')->setWidth(15);	// Total Tagihan
								$object->getActiveSheet()->getColumnDimension('N')->setWidth(15);	// Total Tagihan
								$object->getActiveSheet()->getColumnDimension('O')->setWidth(15);	// Total Tagihan

								$table_columns = array(
									"No",
									"NIS",
									"Nama Siswa/i",
									"Nama Kelas",
									"T.A",
									"Jumlah Tagihan",
									"Tagihan Lunas",
									"",
									"",
									"",
									"Sisa Tunggakan",
									"",
									"",
									"",
									"Total"
								);

								$column = 0;

								foreach ($table_columns as $field) {
									$object->getActiveSheet()->setCellValueByColumnAndRow($column, 4, $field);
									$column++;
								}

								$excel_row = 6;
								$nomor 	   = 1;

								$getStudent = $this->M_Main->gStudentData($classCode);

								foreach ($getStudent as $value) {

									$getClass = $this->M_Main->_specific('tbl_data_kelas', array('nama_kelas', 'jurusan', 'tahun_ajaran'), array('kode_kelas' => $value->kode_kelas));

									if ($getClass->num_rows() >= 1) {

										foreach ($getClass->result() as $class) {

											$className2  = $class->nama_kelas;
											$classYear2  = $class->tahun_ajaran;
										}

										$YearMin2 = substr($classYear2, 0, 4) - 2;
										$YearMin = substr($classYear2, 0, 4) - 1;
										$YearPlus = substr($classYear2, 5) + 1;

										$classYearPrev2 =  $YearMin2 . "/" . $YearMin;
										$classYearPrev =  $YearMin . "/" . substr($classYear2, 0, 4);
										$classYearNext = substr($classYear2, 5) . "/" . $YearPlus;
									} else {
										$className2  = NULL;
										$classYear2  = NULL;
										$classYearPrev = NULL;
									}

									$object->setActiveSheetIndex(0)->setCellValue('G5', $classYearPrev2);
									$object->setActiveSheetIndex(0)->setCellValue('H5', $classYearPrev);
									$object->setActiveSheetIndex(0)->setCellValue('I5', $classYear2);
									$object->setActiveSheetIndex(0)->setCellValue('J5', $classYearNext);
									$object->setActiveSheetIndex(0)->setCellValue('K5', $classYearPrev2);
									$object->setActiveSheetIndex(0)->setCellValue('L5', $classYearPrev);
									$object->setActiveSheetIndex(0)->setCellValue('M5', $classYear2);
									$object->setActiveSheetIndex(0)->setCellValue('N5', $classYearNext);

									$billTotal = $this->M_Main->_specific('tbl_data_tagihan', 'id_tagihan', array('id_siswa' => $value->id_siswa))->num_rows();
									$PaidBill0 = $this->M_Main->_getSUM('tbl_data_tagihan', 'jumlah_dibayar', array('id_siswa' => $value->id_siswa, 'periode' => $classYearPrev2));
									$PaidBill1 = $this->M_Main->_getSUM('tbl_data_tagihan', 'jumlah_dibayar', array('id_siswa' => $value->id_siswa, 'periode' => $classYearPrev));
									$PaidBill2 = $this->M_Main->_getSUM('tbl_data_tagihan', 'jumlah_dibayar', array('id_siswa' => $value->id_siswa, 'periode' => $classYear2));
									$PaidBill3 = $this->M_Main->_getSUM('tbl_data_tagihan', 'jumlah_dibayar', array('id_siswa' => $value->id_siswa, 'periode' => $classYearNext));
									$UnpaidBill1 = $this->M_Main->_getSUM('tbl_data_tagihan', 'sisa_tagihan', array('id_siswa' => $value->id_siswa, 'status_tagihan' => 'Belum Lunas', 'periode' => $classYearPrev2));
									$UnpaidBill2 = $this->M_Main->_getSUM('tbl_data_tagihan', 'sisa_tagihan', array('id_siswa' => $value->id_siswa, 'status_tagihan' => 'Belum Lunas', 'periode' => $classYearPrev));
									$UnpaidBill3 = $this->M_Main->_getSUM('tbl_data_tagihan', 'sisa_tagihan', array('id_siswa' => $value->id_siswa, 'status_tagihan' => 'Belum Lunas', 'periode' => $classYear2));
									$UnpaidBill4 = $this->M_Main->_getSUM('tbl_data_tagihan', 'sisa_tagihan', array('id_siswa' => $value->id_siswa, 'status_tagihan' => 'Belum Lunas', 'periode' => $classYearNext));

									$grand_total = $PaidBill0 + $PaidBill1 + $PaidBill2 + $PaidBill3 + $UnpaidBill1 + $UnpaidBill2 + $UnpaidBill3 + $UnpaidBill4;

									$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $nomor++);
									$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value->nis);
									$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value->nama_siswa);
									$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $className2);
									$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $classYear2);
									$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $billTotal);
									$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, number_format($PaidBill0));
									$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, number_format($PaidBill1));
									$object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, number_format($PaidBill2));
									$object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, number_format($PaidBill3));
									$object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, number_format($UnpaidBill1));
									$object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, number_format($UnpaidBill2));
									$object->getActiveSheet()->setCellValueByColumnAndRow(12, $excel_row, number_format($UnpaidBill3));
									$object->getActiveSheet()->setCellValueByColumnAndRow(13, $excel_row, number_format($UnpaidBill4));
									$object->getActiveSheet()->setCellValueByColumnAndRow(14, $excel_row, number_format($grand_total));
									$excel_row++;

									$countTotal[] = $grand_total;
								}

								if ($printType == 'type-1') {

									$StaffName = $userFullName;
								} else {

									$StaffName = 'Seluruh Admin';
								}

								if (isset($countTotal)) {

									$countTotal = array_sum($countTotal);
								} else {

									$countTotal = 0;
								}

								if ($classCode == 'Semua') {

									$FileName = "Rekap Tagihan Perkelas " . date('Y-m-d');
								} else {

									if ($studentID == 'Semua') {

										$FileName = "Rekap Tagihan Kelas $className $classYear " . date('Y-m-d');
									} else {

										$FileName = "Rekap Tagihan Kelas $className $classYear " . date('Y-m-d');
									}
								}

								$LastRow = $object->setActiveSheetIndex(0)->getHighestRow() + 1;
								$LastRow2 = $LastRow + 1;
								$LastRow3 = $LastRow2 + 1;
								$LastRow4 = $LastRow3 + 1;
								$LastRow5 = $LastRow4 + 1;

								$object->getActiveSheet()->getStyle('A5' . ':O' . $LastRow)->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
								));
								$object->getActiveSheet()->mergeCells('A' . $LastRow . ':O' . $LastRow);
								$object->getActiveSheet()->getStyle('A' . $LastRow . ':O' . $LastRow)->applyFromArray(array(
									'borders' => array(
										'allborders' => array(
											'style' => PHPExcel_Style_Border::BORDER_THIN
										)
									),
									'fill' => array(
										'type' => PHPExcel_Style_Fill::FILL_SOLID,
										'color' => array(
											'rgb' => '92d050'
										)
									)
								));
								$object->getActiveSheet()->getStyle('B' . $LastRow3 . ':D' . $LastRow4)->applyFromArray(
									array(
										'fill' => array(
											'type' => PHPExcel_Style_Fill::FILL_SOLID,
											'color' => array(
												'rgb' => 'f2f2f2'
											)
										),
										'font' => array(
											'bold' => FALSE,
											'size' => 7.5,
											'name' => 'Verdana',
											'color' => array(
												'rgb' => '333333'
											)
										)
									)
								);
								$object->getActiveSheet()->getStyle('B' . $LastRow3 . ':B' . $LastRow4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->getStyle('C' . $LastRow3 . ':C' . $LastRow4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
								$object->getActiveSheet()->mergeCells('C' . $LastRow3 . ':D' . $LastRow3);
								$object->getActiveSheet()->mergeCells('C' . $LastRow4 . ':D' . $LastRow4);
								$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow3, "Laporan Admin");
								$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow3, ": $StaffName");
								$object->setActiveSheetIndex(0)->setCellValue('B' . $LastRow4, "Grand Total");
								$object->setActiveSheetIndex(0)->setCellValue('C' . $LastRow4, ": Rp. " . number_format($countTotal));
								$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
								header('Content-Type: application/vnd.ms-excel');
								header('Content-Disposition: attachment; filename = "' . $FileName . '.xls"');
								$object_writer->save('php://output');
							} else {

								$this->session->set_flashdata('msgError', 'Proses cetak data laporan gagal');
								$this->session->set_flashdata('msgError_c', 'Tidak ada data tagihan ditemukan dengan kriteria yang dipilih');
								redirect('admin_panel/laporan');
							}
						} else {

							redirect('admin_panel/laporan');
						}
					} else {

						$this->pagePrintReport();
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		}
	}

	public function pageProfilData()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userEmail    = $this->session->userdata('userEmail');
			$userPhone    = $this->session->userdata('userPhone');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				$data['Maintenance']  = $Maintenance;
				$data['userName'] 	  = $userName;
				$data['userFullName'] = $userFullName;
				$data['userPicture']  = $userPicture;
				$data['userEmail']    = $userEmail;
				$data['userPhone']    = $userPhone;
				$data['userRole']     = $userRole;
				$data['NavPos']		  = 1;
				$data['PageTitle']    = $this->_getTitle() . ' | Profil Akun';
				$data['appData']      = $this->M_Main->_getApps();
				$data['countData'] 	  = $this->M_Main->_countPayments();

				$this->load->view('Admin/page_profil_1', $data);
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageProfilData_CP()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				$data['Maintenance']  = $Maintenance;
				$data['userFullName'] = $userFullName;
				$data['userPicture']  = $userPicture;
				$data['userRole']     = $userRole;
				$data['userName']     = $userName;
				$data['NavPos']		  = 2;
				$data['PageTitle']    = $this->_getTitle() . ' | Kata Sandi Login';
				$data['appData']      = $this->M_Main->_getApps();
				$data['countData'] 	  = $this->M_Main->_countPayments();

				$this->load->view('Admin/page_profil_2', $data);
			}
		} else {

			redirect('beranda');
		}
	}

	public function doProfilData_UP()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
				$this->form_validation->set_rules('v_AdminFName', 'Nama Lengkap', 'required|min_length[3]|max_length[32]');
				$this->form_validation->set_rules('v_AdminEmail', 'Alamat Email', 'trim|valid_email|min_length[6]|max_length[32]');
				$this->form_validation->set_rules('v_AdminPhone', 'Nomor Handphone', 'trim|min_length[6]|max_length[16]');

				$dateTime 	= date('Y-m-d H:i:s');
				$AdminUName = $this->security->xss_clean($this->input->post('form_1', TRUE));
				$AdminFName = $this->security->xss_clean($this->input->post('v_AdminFName', TRUE));
				$AdminEmail = $this->security->xss_clean($this->input->post('v_AdminEmail', TRUE));
				$AdminPhone = $this->security->xss_clean($this->input->post('v_AdminPhone', TRUE));

				if ($this->form_validation->run() == TRUE) {

					$newAdminUName = encryptor('decrypt', $AdminUName);

					$getUser = $this->M_Main->_specific('tbl_data_pengguna', 'foto_profil', array('id_pengguna' => $userID, 'username' => $newAdminUName), 1);

					if ($getUser->num_rows() == 1) {

						if (!empty($_FILES['v_AdminPicture']['name'])) {

							foreach ($getUser->result() as $value) {

								$userPicture = $value->foto_profil;
							}

							$config['file_name']		= $newAdminUName . '-' . md5(date('Y-m-d H:i:s'));
							$config['upload_path']      = 'media/upload/admin/images/';
							$config['allowed_types']    = 'jpg|jpeg|png';
							$config['max_size']         = 2000;
							$config['overwrite']		= true;

							$this->load->library('upload', $config);

							if ($this->upload->do_upload('v_AdminPicture')) {

								$AdminPicture  = $config['file_name'] . $this->upload->data('file_ext');

								$config2['image_library']  = 'gd2';
								$config2['source_image']   = 'media/upload/admin/images/' . $AdminPicture;
								$config2['create_thumb']   = TRUE;
								$config2['maintain_ratio'] = FALSE;
								$config2['width']          = 720;
								$config2['height']         = 720;

								$this->load->library('image_lib', $config2);

								$this->image_lib->resize();

								$deleteImage  = 'media/upload/admin/images/' . $userPicture;
								$deleteImage2 = 'media/upload/admin/images/' . $AdminPicture;

								$newAdminPicture  = $config['file_name'] . '_thumb' . $this->upload->data('file_ext');

								$arrProfiles = array(
									'nama_lengkap'	 => $AdminFName,
									'foto_profil'	 => $newAdminPicture,
									'email'			 => $AdminEmail,
									'nomor_hp'		 => $AdminPhone,
									'updated_at'	 => $dateTime
								);

								$updateProfiles = $this->M_Main->_update('tbl_data_pengguna', $arrProfiles, array('id_pengguna' => $userID, 'username' => $newAdminUName));

								if ($updateProfiles == TRUE) {

									$checkResult = $this->M_Auth->checkLoginSession($userID, $userName);

									$Logs = array(
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil memperbarui detail profil akun',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);

									if ($userPicture != 'avatar.jpg') {

										unlink($deleteImage);
									}

									unlink($deleteImage2);

									$this->session->set_flashdata('msgSuccess', 'Proses ubah data profil berhasil');
									$this->session->set_flashdata('msgSuccess_c', 'Data profil akun anda berhasil diperbarui');
									redirect('admin_panel/profil');
								} else {

									$this->session->set_flashdata('msgError', 'Proses ubah data profil gagal');
									$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data profil akun dari database');
									redirect('admin_panel/profil');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses ubah data profil gagal');
								$this->session->set_flashdata('msgError_c', $this->upload->display_errors());
								redirect('admin_panel/profil');
							}
						} else {

							$arrProfiles = array(
								'nama_lengkap'	 => $AdminFName,
								'email'			 => $AdminEmail,
								'nomor_hp'		 => $AdminPhone,
								'updated_at'	 => $dateTime
							);

							$updateProfiles = $this->M_Main->_update('tbl_data_pengguna', $arrProfiles, array('id_pengguna' => $userID, 'username' => $newAdminUName));

							if ($updateProfiles == TRUE) {

								$Logs = array(
									'nama_akun' => $userName,
									'nama_lengkap' => $userFullName,
									'keterangan' => 'Berhasil memperbarui detail profil akun',
									'waktu' => $dateTime,
									'ip_address' => $this->input->ip_address(),
									'status' => 'Berhasil'
								);

								$this->M_Main->_add('tbl_data_log', $Logs);

								$this->session->set_flashdata('msgSuccess', 'Proses ubah data profil berhasil');
								$this->session->set_flashdata('msgSuccess_c', 'Data profil akun anda berhasil diperbarui');
								redirect('admin_panel/profil');
							} else {

								$this->session->set_flashdata('msgError', 'Proses ubah data profil gagal');
								$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data profil akun dari database');
								redirect('admin_panel/profil');
							}
						}
					} else {

						$this->session->set_flashdata('msgError', 'Proses ubah data profil gagal');
						$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
						redirect('admin_panel/profil');
					}
				} else {

					$this->pageProfilData();
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doProfilData_CP()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
				$this->form_validation->set_rules('v_AdminCPass', 'Password Login Saat Ini', 'trim|required|max_length[16]');
				$this->form_validation->set_rules('v_AdminNPass', 'Password Login Baru', 'trim|required|min_length[8]|max_length[16]');
				$this->form_validation->set_rules('v_AdminCnPass', 'Konfirmasi Password Login Baru', 'trim|required|min_length[8]|max_length[16]|matches[v_AdminNPass]');

				$dateTime 	 = date('Y-m-d H:i:s');
				$AdminUName  = $this->security->xss_clean($this->input->post('form_1', TRUE));
				$AdminCPass  = $this->security->xss_clean($this->input->post('v_AdminCPass', TRUE));
				$AdminNPass  = $this->security->xss_clean($this->input->post('v_AdminNPass', TRUE));

				if ($this->form_validation->run() == TRUE) {

					$newAdminUName = encryptor('decrypt', $AdminUName);

					$getUser = $this->M_Main->_specific('tbl_data_pengguna', 'id_pengguna', array('id_pengguna' => $userID, 'username' => $newAdminUName), 1);

					if ($getUser->num_rows() == 1) {

						$checkPassword = $this->M_Auth->_checkPassword($userName, $AdminCPass);

						if ($checkPassword == TRUE) {

							$Salt = crypt(bin2hex(random_bytes(16)), config_item('encryption_key'));
							$EncPassword = hash('sha512', md5($newAdminUName . $AdminNPass . $Salt));
							$HashedPassword = password_hash($EncPassword, PASSWORD_BCRYPT);

							$arrProfiles = array(
								'salt' 	     => $Salt,
								'password'	 => $HashedPassword,
								'updated_at' => $dateTime
							);

							$updateProfiles = $this->M_Main->_update('tbl_data_pengguna', $arrProfiles, array('id_pengguna' => $userID, 'username' => $newAdminUName));

							if ($updateProfiles == TRUE) {

								$Logs = array(
									'nama_akun' => $userName,
									'nama_lengkap' => $userFullName,
									'keterangan' => 'Berhasil memperbarui kata sandi login',
									'waktu' => $dateTime,
									'ip_address' => $this->input->ip_address(),
									'status' => 'Berhasil'
								);

								$this->M_Main->_add('tbl_data_log', $Logs);

								$this->session->set_flashdata('msgSuccess', 'Proses ubah informasi login berhasil');
								redirect('admin_panel/profil/password');
							} else {

								$this->session->set_flashdata('msgError', 'Proses ubah informasi login gagal');
								$this->session->set_flashdata('msgError_c', 'Gagal memperbarui password login dari database');
								redirect('admin_panel/profil/password');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses ubah informasi login gagal');
							$this->session->set_flashdata('msgError_c', 'Password login yang dimasukan salah atau tidak sesuai');
							redirect('admin_panel/profil/password');
						}
					} else {

						$this->session->set_flashdata('msgError', 'Proses ubah informasi login gagal');
						$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
						redirect('admin_panel/profil/password');
					}
				} else {

					$this->pageProfilData_CP();
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageAdminData()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator') {

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['PageTitle']    = $this->_getTitle() . ' | Daftar Akun Admin';
						$data['appData']      = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();
						$data['UserData']     = $this->M_Main->_specific('tbl_data_pengguna', 'id_pengguna', array('level' => 'Admin'))->num_rows();
						$data['classData']    = $this->M_Main->_get('tbl_data_kelas', array('kode_kelas', 'nama_kelas', 'jurusan', 'tahun_ajaran'));

						$this->load->view('Admin/page_data_admin_1', $data);
					} else {

						redirect('admin_panel/beranda');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageAdminData_DA($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator') {

						$AdminID = $this->security->xss_clean($Var);

						$fields = array(
							'id_pengguna',
							'username',
							'kode_kelas',
							'nama_lengkap',
							'peran',
							'email',
							'nomor_hp',
							'foto_profil',
							'last_login'
						);

						$getUser = $this->M_Main->_specific('tbl_data_pengguna', $fields, array('id_pengguna' => $AdminID, 'level' => 'Admin'));

						if ($getUser->num_rows() == 1) {

							foreach ($getUser->result() as $value) {

								$AdminRole  = $value->peran;
								$AdminClass = $value->kode_kelas;
							}

							if ($AdminRole == 'Administrator') {

								$newAdminRole = '<span class="label label-danger">Admin Sistem</span>';
							} elseif ($AdminRole == 'Super-Admin') {

								$newAdminRole = '<span class="label label-success">Admin Keuangan</span>';
							} elseif ($AdminRole == 'Admin') {

								$newAdminRole = '<span class="label label-primary">Admin Wali Kelas (' . $AdminClass . ')</span>';
							} else {

								$newAdminRole = '<span class="label label-primary">Admin Wali Kelas</span>';
							}

							$data['Maintenance']  = $Maintenance;
							$data['userFullName'] = $userFullName;
							$data['userPicture']  = $userPicture;
							$data['userRole']     = $userRole;
							$data['MyID']         = $userID;
							$data['AdminRole']	  = $newAdminRole;
							$data['PageTitle']    = $this->_getTitle() . ' | Detail Akun Admin';
							$data['appData']      = $this->M_Main->_getApps();
							$data['countData'] 	  = $this->M_Main->_countPayments();
							$data['UserData']     = $getUser;

							$this->load->view('Admin/page_data_admin_2', $data);
						} else {

							redirect('admin_panel/data_admin');
						}
					} else {

						redirect('admin_panel/beranda');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageAdminData_UA($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator') {

						$AdminID = $this->security->xss_clean($Var);

						$fields = array(
							'id_pengguna',
							'username',
							'kode_kelas',
							'nama_lengkap',
							'peran',
							'email',
							'nomor_hp',
							'foto_profil',
							'last_login'
						);

						$getUser = $this->M_Main->_specific('tbl_data_pengguna', $fields, array('id_pengguna' => $AdminID, 'level' => 'Admin'));

						if ($getUser->num_rows() == 1) {

							$data['Maintenance']  = $Maintenance;
							$data['userFullName'] = $userFullName;
							$data['userPicture']  = $userPicture;
							$data['userRole']     = $userRole;
							$data['sUserID']	  = $userID;
							$data['AdminID']	  = $AdminID;
							$data['PageTitle']    = $this->_getTitle() . ' | Ubah Akun Admin';
							$data['appData']      = $this->M_Main->_getApps();
							$data['countData'] 	  = $this->M_Main->_countPayments();
							$data['UserData']     = $getUser;

							$this->load->view('Admin/page_data_admin_3', $data);
						} else {

							redirect('admin_panel/data_admin');
						}
					} else {

						redirect('admin_panel/beranda');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doAdminData_AA()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$this->form_validation->set_rules('v_AdminFName', 'Nama Lengkap', 'required|min_length[3]|max_length[32]');
					$this->form_validation->set_rules('v_AdminUName', 'Username Login', 'trim|required|min_length[6]|max_length[18]');
					$this->form_validation->set_rules('v_AdminPass', 'Password Login', 'trim|required|min_length[8]|max_length[16]');
					$this->form_validation->set_rules('v_AdminRole', 'Peran Akun', 'required');
					$this->form_validation->set_rules('v_AdminEmail', 'Alamat Email', 'trim|valid_email|min_length[6]|max_length[32]');
					$this->form_validation->set_rules('v_AdminPhone', 'Nomor Handphone', 'trim|min_length[6]|max_length[16]');

					$dateTime 	 = date('Y-m-d H:i:s');
					$AdminFName  = $this->security->xss_clean($this->input->post('v_AdminFName', TRUE));
					$AdminUName  = $this->security->xss_clean($this->input->post('v_AdminUName', TRUE));
					$AdminPass 	 = $this->security->xss_clean($this->input->post('v_AdminPass', TRUE));
					$AdminRole   = $this->security->xss_clean($this->input->post('v_AdminRole', TRUE));
					$AdminEmail  = $this->security->xss_clean($this->input->post('v_AdminEmail', TRUE));
					$AdminPhone  = $this->security->xss_clean($this->input->post('v_AdminPhone', TRUE));
					$AdminClass  = $this->security->xss_clean($this->input->post('v_AdminClass', TRUE));

					if ($this->form_validation->run() == TRUE) {

						if ($AdminRole == 'Admin Wali Kelas') {

							$newAdminRole = 'Admin';
							$newAdminClass = $AdminClass;
						} elseif ($AdminRole == 'Admin Keuangan') {

							$newAdminRole = 'Super-Admin';
							$newAdminClass = NULL;
						} elseif ($AdminRole == 'Admin Sistem') {

							$newAdminRole = 'Administrator';
							$newAdminClass = NULL;
						} else {

							$newAdminRole = 'Super-Admin';
							$newAdminClass = $AdminClass;
						}

						$getUser = $this->M_Main->_specific('tbl_data_pengguna', 'username', array('username' => $AdminUName), 1)->num_rows();

						if ($getUser == 0) {

							$Salt = crypt(bin2hex(random_bytes(16)), config_item('encryption_key'));
							$EncPassword = hash('sha512', md5($AdminUName . $AdminPass . $Salt));
							$HashedPassword = password_hash($EncPassword, PASSWORD_BCRYPT);

							if (!empty($_FILES['v_AdminPicture']['name'])) {

								$config['file_name']		= $AdminUName . '-' . md5(date('Y-m-d H:i:s'));
								$config['upload_path']      = 'media/upload/admin/images/';
								$config['allowed_types']    = 'jpg|jpeg|png';
								$config['max_size']         = 2000;
								$config['overwrite']		= true;

								$this->load->library('upload', $config);

								if ($this->upload->do_upload('v_AdminPicture')) {

									$AdminPicture  = $config['file_name'] . $this->upload->data('file_ext');

									$config2['image_library']  = 'gd2';
									$config2['source_image']   = 'media/upload/admin/images/' . $AdminPicture;
									$config2['create_thumb']   = TRUE;
									$config2['maintain_ratio'] = FALSE;
									$config2['width']          = 720;
									$config2['height']         = 720;

									$this->load->library('image_lib', $config2);

									$this->image_lib->resize();

									$deleteImage    = 'media/upload/admin/images/' . $AdminPicture;

									$newAdminPicture  = $config['file_name'] . '_thumb' . $this->upload->data('file_ext');

									$arrAdmins = array(
										'username'		=> $AdminUName,
										'password'		=> $HashedPassword,
										'salt'			=> $Salt,
										'nama_lengkap'	=> $AdminFName,
										'peran'			=> $newAdminRole,
										'level'			=> 'Admin',
										'id_pembayaran'	=> NULL,
										'kode_kelas'    => $newAdminClass,
										'email'			=> $AdminEmail,
										'nomor_hp'		=> $AdminPhone,
										'foto_profil'	=> $newAdminPicture,
										'status'		=> 1,
										'created_at'	=> $dateTime
									);

									$inputAdmins = $this->M_Main->_add('tbl_data_pengguna', $arrAdmins);

									if ($inputAdmins == TRUE) {

										$Logs = array(
											'id' => "Kode [$AdminUName]",
											'nama_akun' => $userName,
											'nama_lengkap' => $userFullName,
											'keterangan' => 'Berhasil menambahkan data admin',
											'waktu' => $dateTime,
											'ip_address' => $this->input->ip_address(),
											'status' => 'Berhasil'
										);

										$this->M_Main->_add('tbl_data_log', $Logs);

										unlink($deleteImage);

										$this->session->set_flashdata('msgSuccess', 'Proses tambah data admin berhasil');
										$this->session->set_flashdata('msgSuccess_c', 'Data akun admin berhasil disimpan ke database');
										redirect('admin_panel/data_admin');
									} else {

										$this->session->set_flashdata('msgError', 'Proses tambah data admin gagal');
										$this->session->set_flashdata('msgError_c', 'Gagal menyimpan data akun admin ke database');
										redirect('admin_panel/data_admin');
									}
								} else {

									$this->session->set_flashdata('msgError', 'Proses tambah data admin gagal');
									$this->session->set_flashdata('msgError_c', $this->upload->display_errors());
									redirect('admin_panel/data_admin');
								}
							} else {

								$arrAdmins = array(
									'username'		=> $AdminUName,
									'password'		=> $HashedPassword,
									'salt'			=> $Salt,
									'nama_lengkap'	=> $AdminFName,
									'peran'			=> $newAdminRole,
									'level'			=> 'Admin',
									'id_pembayaran'	=> NULL,
									'kode_kelas'	=> $newAdminClass,
									'email'			=> $AdminEmail,
									'nomor_hp'		=> $AdminPhone,
									'foto_profil'	=> 'avatar.jpg',
									'status'		=> 1,
									'created_at'	=> $dateTime
								);

								$inputAdmins = $this->M_Main->_add('tbl_data_pengguna', $arrAdmins);

								if ($inputAdmins == TRUE) {

									$Logs = array(
										'id' => "Kode [$AdminUName]",
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil menambahkan data admin',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);

									$this->session->set_flashdata('msgSuccess', 'Proses tambah data admin berhasil');
									$this->session->set_flashdata('msgSuccess_c', 'Data akun admin berhasil disimpan ke database');
									redirect('admin_panel/data_admin');
								} else {

									$this->session->set_flashdata('msgError', 'Proses tambah data admin gagal');
									$this->session->set_flashdata('msgError_c', 'Gagal menyimpan data akun admin ke database');
									redirect('admin_panel/data_admin');
								}
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses tambah data admin gagal');
							$this->session->set_flashdata('msgError_c', 'Username login telah digunakan, silahkan periksa kembali');
							redirect('admin_panel/data_admin');
						}
					} else {

						$this->pageAdminData();
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doAdminData_UA($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('form_2', '', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('v_AdminFName', 'Nama Lengkap', 'required|min_length[3]|max_length[32]');
					$this->form_validation->set_rules('v_AdminEmail', 'Alamat Email', 'trim|valid_email|min_length[6]|max_length[32]');
					$this->form_validation->set_rules('v_AdminPhone', 'Nomor Handphone', 'trim|min_length[6]|max_length[16]');

					$dateTime 	 = date('Y-m-d H:i:s');
					$AdminID  	 = $this->security->xss_clean($this->input->post('form_1', TRUE));
					$AdminUName  = $this->security->xss_clean($this->input->post('form_2', TRUE));
					$AdminFName  = $this->security->xss_clean($this->input->post('v_AdminFName', TRUE));
					$AdminPass 	 = $this->security->xss_clean($this->input->post('v_AdminPass', TRUE));
					$AdminEmail  = $this->security->xss_clean($this->input->post('v_AdminEmail', TRUE));
					$AdminPhone  = $this->security->xss_clean($this->input->post('v_AdminPhone', TRUE));

					if (!empty($_POST['v_UPassword'])) {

						$this->form_validation->set_rules('v_UPassword', 'Password Login Baru', 'trim|min_length[8]|max_length[16]');
						$this->form_validation->set_rules('Kv_UPassword', 'Konfirmasi Password Login Baru', 'trim|min_length[8]|max_length[16]|matches[v_UPassword]');

						$AdminPass = $this->security->xss_clean($this->input->post('v_UPassword', TRUE));

						if ($this->form_validation->run() == TRUE) {

							$newAdminID    = encryptor('decrypt', $AdminID);
							$newAdminUName = encryptor('decrypt', $AdminUName);

							$getUser = $this->M_Main->_specific('tbl_data_pengguna', 'foto_profil', array('id_pengguna' => $newAdminID, 'username' => $newAdminUName));

							if ($getUser->num_rows() == 1) {

								foreach ($getUser->result() as $value) {

									$oAdminPicture = $value->foto_profil;
								}

								$Salt = crypt(bin2hex(random_bytes(16)), config_item('encryption_key'));
								$EncPassword = hash('sha512', md5($newAdminUName . $AdminPass . $Salt));
								$HashedPassword = password_hash($EncPassword, PASSWORD_BCRYPT);

								if (!empty($_FILES['v_AdminPicture']['name'])) {

									$config['file_name']		= $newAdminUName . '-' . md5(date('Y-m-d H:i:s'));
									$config['upload_path']      = 'media/upload/admin/images/';
									$config['allowed_types']    = 'jpg|jpeg|png';
									$config['max_size']         = 2000;
									$config['overwrite']		= true;

									$this->load->library('upload', $config);

									if ($this->upload->do_upload('v_AdminPicture')) {

										$AdminPicture  = $config['file_name'] . $this->upload->data('file_ext');

										$config2['image_library']  = 'gd2';
										$config2['source_image']   = 'media/upload/admin/images/' . $AdminPicture;
										$config2['create_thumb']   = TRUE;
										$config2['maintain_ratio'] = FALSE;
										$config2['width']          = 720;
										$config2['height']         = 720;

										$this->load->library('image_lib', $config2);

										$this->image_lib->resize();

										$deleteImage  = 'media/upload/admin/images/' . $AdminPicture;
										$deleteImage2 = 'media/upload/admin/images/' . $oAdminPicture;

										$newAdminPicture  = $config['file_name'] . '_thumb' . $this->upload->data('file_ext');

										$arrAdmins = array(
											'salt'		    => $Salt,
											'password'		=> $HashedPassword,
											'nama_lengkap'	=> $AdminFName,
											'email'			=> $AdminEmail,
											'nomor_hp'		=> $AdminPhone,
											'foto_profil'	=> $newAdminPicture,
											'status'		=> 1,
											'updated_at'	=> $dateTime
										);

										$updateAdmins = $this->M_Main->_update('tbl_data_pengguna', $arrAdmins, array('id_pengguna' => $newAdminID, 'username' => $newAdminUName));

										if ($updateAdmins == TRUE) {

											$checkResult = $this->M_Auth->checkLoginSession($userID, $userName);

											$Logs = array(
												'id' => "Kode [$newAdminUName]",
												'nama_akun' => $userName,
												'nama_lanekgp' => $userFullName,
												'keterangan' => 'Berhasil memperbarui data admin',
												'waktu' => $dateTime,
												'ip_address' => $this->input->ip_address(),
												'status' => 'Berhasil'
											);

											$this->M_Main->_add('tbl_data_log', $Logs);

											unlink($deleteImage);

											if ($oAdminPicture != 'avatar.jpg') {

												unlink($deleteImage2);
											}

											$this->session->set_flashdata('msgSuccess', 'Proses ubah data admin berhasil');
											$this->session->set_flashdata('msgSuccess_c', 'Data akun admin berhasil diperbarui');

											if ($newAdminID == $userID) {

												$_SESSION['msg'] = 'Silahkan login kembali';
												redirect('admin_panel/logout');
											} else {

												redirect('admin_panel/data_admin/' . $Var . '/detail');
											}
										} else {

											$this->session->set_flashdata('msgError', 'Proses ubah data admin gagal');
											$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data akun admin dari database');
											redirect('admin_panel/data_admin/' . $Var . '/edit');
										}
									} else {

										$this->session->set_flashdata('msgError', 'Proses ubah data admin gagal');
										$this->session->set_flashdata('msgError_c', $this->upload->display_errors());
										redirect('admin_panel/data_admin/' . $Var . '/edit');
									}
								} else {

									$arrAdmins = array(
										'salt'		    => $Salt,
										'password'		=> $HashedPassword,
										'nama_lengkap'	=> $AdminFName,
										'email'			=> $AdminEmail,
										'nomor_hp'		=> $AdminPhone,
										'status'		=> 1,
										'updated_at'	=> $dateTime
									);

									$updateAdmins = $this->M_Main->_update('tbl_data_pengguna', $arrAdmins, array('id_pengguna' => $newAdminID, 'username' => $newAdminUName));

									if ($updateAdmins == TRUE) {

										$Logs = array(
											'id' => "Kode [$newAdminUName]",
											'nama_akun' => $userName,
											'nama_lengkap' => $userFullName,
											'keterangan' => 'Berhasil memperbarui data admin',
											'waktu' => $dateTime,
											'ip_address' => $this->input->ip_address(),
											'status' => 'Berhasil'
										);

										$this->M_Main->_add('tbl_data_log', $Logs);

										$this->session->set_flashdata('msgSuccess', 'Proses ubah data admin berhasil');
										$this->session->set_flashdata('msgSuccess_c', 'Data akun admin berhasil diperbarui');

										if ($newAdminID == $userID) {

											redirect('admin_panel/logout');
										} else {

											redirect('admin_panel/data_admin/' . $Var . '/detail');
										}
									} else {

										$this->session->set_flashdata('msgError', 'Proses ubah data admin gagal');
										$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data akun admin dari database');
										redirect('admin_panel/data_admin/' . $Var . '/edit');
									}
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses ubah data admin gagal');
								$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
								redirect('admin_panel/data_admin/' . $Var . '/edit');
							}
						} else {

							$this->pageAdminData_UA($Var);
						}
					} else {

						if ($this->form_validation->run() == TRUE) {

							$newAdminID    = encryptor('decrypt', $AdminID);
							$newAdminUName = encryptor('decrypt', $AdminUName);

							$getUser = $this->M_Main->_specific('tbl_data_pengguna', array('salt', 'foto_profil'), array('id_pengguna' => $newAdminID, 'username' => $newAdminUName));

							if ($getUser->num_rows() == 1) {

								if (!empty($_FILES['v_AdminPicture']['name'])) {

									foreach ($getUser->result() as $value) {

										$oAdminPicture = $value->foto_profil;
									}

									$config['file_name']		= $newAdminUName . '-' . md5(date('Y-m-d H:i:s'));
									$config['upload_path']      = 'media/upload/admin/images/';
									$config['allowed_types']    = 'jpg|jpeg|png';
									$config['max_size']         = 2000;
									$config['overwrite']		= true;

									$this->load->library('upload', $config);

									if ($this->upload->do_upload('v_AdminPicture')) {

										$AdminPicture  = $config['file_name'] . $this->upload->data('file_ext');

										$config2['image_library']  = 'gd2';
										$config2['source_image']   = 'media/upload/admin/images/' . $AdminPicture;
										$config2['create_thumb']   = TRUE;
										$config2['maintain_ratio'] = FALSE;
										$config2['width']          = 720;
										$config2['height']         = 720;

										$this->load->library('image_lib', $config2);

										$this->image_lib->resize();

										$deleteImage  = 'media/upload/admin/images/' . $AdminPicture;
										$deleteImage2 = 'media/upload/admin/images/' . $oAdminPicture;

										$newAdminPicture  = $config['file_name'] . '_thumb' . $this->upload->data('file_ext');

										$arrAdmins = array(
											'nama_lengkap'	=> $AdminFName,
											'email'			=> $AdminEmail,
											'nomor_hp'		=> $AdminPhone,
											'foto_profil'	=> $newAdminPicture,
											'status'		=> 1,
											'updated_at'	=> $dateTime
										);

										$updateAdmins = $this->M_Main->_update('tbl_data_pengguna', $arrAdmins, array('id_pengguna' => $newAdminID, 'username' => $newAdminUName));

										if ($updateAdmins == TRUE) {

											$checkResult = $this->M_Auth->checkLoginSession($userID, $userName);

											$Logs = array(
												'id' => "Kode [$newAdminUName]",
												'nama_akun' => $userName,
												'nama_lengkap' => $userFullName,
												'keterangan' => 'Berhasil memperbarui data admin',
												'waktu' => $dateTime,
												'ip_address' => $this->input->ip_address(),
												'status' => 'Berhasil'
											);

											$this->M_Main->_add('tbl_data_log', $Logs);

											unlink($deleteImage);

											if ($oAdminPicture != 'avatar.jpg') {

												unlink($deleteImage2);
											}

											$this->session->set_flashdata('msgSuccess', 'Proses ubah data admin berhasil');
											$this->session->set_flashdata('msgSuccess_c', 'Data akun admin berhasil diperbarui');
											redirect('admin_panel/data_admin/' . $Var . '/detail');
										} else {

											$this->session->set_flashdata('msgError', 'Proses ubah data admin gagal');
											$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data akun admin dari database');
											redirect('admin_panel/data_admin/' . $Var . '/edit');
										}
									} else {

										$this->session->set_flashdata('msgError', 'Proses ubah data admin gagal');
										$this->session->set_flashdata('msgError_c', $this->upload->display_errors());
										redirect('admin_panel/data_admin/' . $Var . '/edit');
									}
								} else {

									$arrAdmins = array(
										'nama_lengkap'	=> $AdminFName,
										'email'			=> $AdminEmail,
										'nomor_hp'		=> $AdminPhone,
										'status'		=> 1,
										'updated_at'	=> $dateTime
									);

									$updateAdmins = $this->M_Main->_update('tbl_data_pengguna', $arrAdmins, array('id_pengguna' => $newAdminID, 'username' => $newAdminUName));

									if ($updateAdmins == TRUE) {

										$Logs = array(
											'id' => "Kode [$newAdminUName]",
											'nama_akun' => $userName,
											'nama_lengkap' => $userFullName,
											'keterangan' => 'Berhasil memperbarui data admin',
											'waktu' => $dateTime,
											'ip_address' => $this->input->ip_address(),
											'status' => 'Berhasil'
										);

										$this->M_Main->_add('tbl_data_log', $Logs);

										$this->session->set_flashdata('msgSuccess', 'Proses ubah data admin berhasil');
										$this->session->set_flashdata('msgSuccess_c', 'Data akun admin berhasil diperbarui');
										redirect('admin_panel/data_admin/' . $Var . '/detail');
									} else {

										$this->session->set_flashdata('msgError', 'Proses ubah data admin gagal');
										$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data akun admin dari database');
										redirect('admin_panel/data_admin/' . $Var . '/edit');
									}
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses ubah data admin gagal');
								$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan, silahkan dicoba kembali');
								redirect('admin_panel/data_admin/' . $Var . '/edit');
							}
						} else {

							$this->pageAdminData_UA($Var);
						}
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doAdminData_DMA()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');

			$checkResult = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$dateTime = date('Y-m-d H:i:s');
					$UserID   = $_POST['userID'];

					if (empty($UserID)) {

						$this->session->set_flashdata('msgError', 'Proses hapus data pengguna gagal');
						$this->session->set_flashdata('msgError_c', 'Tidak ada data pengguna yang dipilih');
						redirect('admin_panel/data_admin');
					} else {

						$deleteAdmins = $this->M_Main->_deletes('tbl_data_pengguna', 'id_pengguna', $UserID);

						if ($deleteAdmins > 0) {

							$Logs = array(
								'id' => "Total [$deleteAdmins]",
								'nama_akun' => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus masal data admin',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus akun admin berhasil');
							$this->session->set_flashdata('msgSuccess_c', $deleteAdmins . ' akun admin berhasil dihapus');
							redirect('admin_panel/data_admin');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus akun admin gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus akun admin dari database');
							redirect('admin_panel/data_admin');
						}
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doAdminData_DSA($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$dateTime = date('Y-m-d H:i:s');
					$AdminID  = encryptor('decrypt', $Var);

					$getAdmin = $this->M_Main->_specific('tbl_data_pengguna', 'username', array('id_pengguna' => $AdminID, 'level' => 'Admin'), 1);

					if ($getAdmin->num_rows() == 1) {

						foreach ($getAdmin->result() as $value) {

							$adminUName = $value->username;
						}
					} else {

						$adminUName = $AdminID;
					}

					$deteleAdmins = $this->M_Main->_delete('tbl_data_pengguna', array('id_pengguna' => $AdminID));

					if ($deteleAdmins == TRUE) {

						$Logs = array(
							'id' => "Kode [$adminUName]",
							'nama_akun' => $userName,
							'nama_lengkap' => $userFullName,
							'keterangan' => 'Berhasil menghapus data admin',
							'waktu' => $dateTime,
							'ip_address' => $this->input->ip_address(),
							'status' => 'Berhasil'
						);

						$this->M_Main->_add('tbl_data_log', $Logs);

						$this->session->set_flashdata('msgSuccess', 'Proses hapus data admin berhasil');
						$this->session->set_flashdata('msgSuccess_c', '1 data akun admin berhasil dihapus');
						redirect('admin_panel/data_admin');
					} else {

						$this->session->set_flashdata('msgError', 'Proses hapus data admin gagal');
						$this->session->set_flashdata('msgError_c', 'Gagal menghapus data akun admin dari database');
						redirect('admin_panel/data_admin');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doAdminData_DA($Var)
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');

			$checkResult = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');

					$dateTime = date('Y-m-d H:i:s');
					$AdminID  = $this->security->xss_clean($this->input->post('form_1'));

					if ($this->form_validation->run() == TRUE) {

						$newAdminID = encryptor('decrypt', $AdminID);

						$getAdmin = $this->M_Main->_specific('tbl_data_pengguna', 'username', array('id_pengguna' => $newAdminID, 'level' => 'Admin'), 1);

						if ($getAdmin->num_rows() == 1) {

							foreach ($getAdmin->result() as $value) {

								$adminUName = $value->username;
							}
						} else {

							$adminUName = $AdminID;
						}

						$deteleAdmins = $this->M_Main->_delete('tbl_data_pengguna', array('id_pengguna' => $newAdminID));

						if ($deteleAdmins == TRUE) {

							$Logs = array(
								'id' => "Kode [$adminUName]",
								'nama_akun' => $userName,
								'nama_lengkap' => $userFullName,
								'keterangan' => 'Berhasil menghapus data admin',
								'waktu' => $dateTime,
								'ip_address' => $this->input->ip_address(),
								'status' => 'Berhasil'
							);

							$this->M_Main->_add('tbl_data_log', $Logs);

							$this->session->set_flashdata('msgSuccess', 'Proses hapus data admin berhasil');
							$this->session->set_flashdata('msgSuccess_c', '1 data akun admin berhasil dihapus');
							redirect('admin_panel/data_admin');
						} else {

							$this->session->set_flashdata('msgError', 'Proses hapus data admin gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menghapus data akun admin dari database');
							redirect('admin_panel/data_admin/' . $Var . '/detail');
						}
					} else {

						$this->session->set_flashdata('msgError', 'Proses hapus data admin gagal');
						$this->session->set_flashdata('msgError_c', 'Terjadi kesalahan sistem, silahkan dicoba kembali');
						redirect('admin_panel/data_admin/' . $Var . '/detail');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageOptionApp()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator') {

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['NavPos']       = 0;
						$data['PageTitle']    = $this->_getTitle() . ' | Halaman Pengaturan';
						$data['appData']      = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();

						$this->load->view('Admin/page_pengaturan_1', $data);
					} else {

						redirect('admin_panel/beranda');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageOptionApp_UO()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator') {

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['NavPos']       = 1;
						$data['PageTitle']    = $this->_getTitle() . ' | Pengaturan Sistem Aplikasi';
						$data['appData']      = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();
						$data['AppData'] 	  = $this->M_Main->_get('tbl_aplikasi', NULL, 1);

						$this->load->view('Admin/page_pengaturan_2', $data);
					} else {

						redirect('admin_panel/beranda');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageOptionSystem_UO()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator') {

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['NavPos']       = 2;
						$data['PageTitle']    = $this->_getTitle() . ' | Pengaturan Umum Aplikasi';
						$data['appData']      = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();
						$data['systemData']   = $this->M_Main->_get('tbl_sistem', NULL, 1);

						$this->load->view('Admin/page_pengaturan_3', $data);
					} else {

						redirect('admin_panel/beranda');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageOptionSch_UO()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator') {

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['NavPos']       = 3;
						$data['PageTitle']    = $this->_getTitle() . ' | Detail Sekolah';
						$data['appData']      = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();
						$data['schoolData']   = $this->M_Main->_get('tbl_data_sekolah', NULL, 1);

						$this->load->view('Admin/page_pengaturan_4', $data);
					} else {

						redirect('admin_panel/beranda');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageOptionMM_UO()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$Maintenance = $this->_getSystem('mode_pemeliharaan');

				if ($Maintenance == 1 and $userRole != 'Administrator') {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($userRole == 'Administrator') {

						$data['Maintenance']  = $Maintenance;
						$data['userFullName'] = $userFullName;
						$data['userPicture']  = $userPicture;
						$data['userRole']     = $userRole;
						$data['NavPos']       = 4;
						$data['PageTitle']    = $this->_getTitle() . ' | Mode Pemeliharaan';
						$data['appData']      = $this->M_Main->_getApps();
						$data['countData'] 	  = $this->M_Main->_countPayments();
						$data['systemData']	  = $this->M_Main->_get('tbl_sistem', 'mode_pemeliharaan', 1);

						$this->load->view('Admin/page_pengaturan_5', $data);
					} else {

						redirect('admin_panel/beranda');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doOptionApp_UO()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$this->form_validation->set_rules('v_AppTitle', 'Judul Aplikasi', 'required|min_length[5]|max_length[15]');
					$this->form_validation->set_rules('v_AppName', 'Nama Aplikasi', 'required|min_length[5]|max_length[64]');
					$this->form_validation->set_rules('v_AppPageTitle', 'Judul Halaman Umum', 'required|min_length[5]|max_length[32]');
					$this->form_validation->set_rules('v_AppAdminPTitle', 'Judul Halaman Admin', 'required|min_length[5]|max_length[32]');
					$this->form_validation->set_rules('v_Password', 'Konfirmasi Kata Sandi', 'trim|required');

					if ($this->form_validation->run() == TRUE) {

						$dateTime       = date('Y-m-d H:i:s');
						$AppTitle 		= $this->security->xss_clean($this->input->post('v_AppTitle', TRUE));
						$AppName 		= $this->security->xss_clean($this->input->post('v_AppName', TRUE));
						$AppPageTitle 	= $this->security->xss_clean($this->input->post('v_AppPageTitle', TRUE));
						$AppAdminPTitle = $this->security->xss_clean($this->input->post('v_AppAdminPTitle', TRUE));
						$Password       = $this->security->xss_clean($this->input->post('v_Password', TRUE));

						$getSalt = $this->M_Auth->getSalt($userName);

						if ($getSalt->num_rows() == 1) {

							foreach ($getSalt->result() as $value) {

								$Salt = $value->salt;
							}

							$checkPassword = $this->M_Auth->_checkPassword($userName, $Password, $Salt);

							if ($checkPassword == TRUE) {

								if (!empty($_FILES['v_AppLogo']['name'])) {

									$config['file_name']	 = 'app-logo-' . md5(date('Y-m-d H:i:s'));
									$config['upload_path']   = 'assets/images/';
									$config['allowed_types'] = 'jpg|jpeg|png';
									$config['max_size']      = 300;

									$this->load->library('upload', $config);
									$this->upload->initialize($config);

									if ($this->upload->do_upload('v_AppLogo')) {

										$AppLogo = $config['file_name'] . $this->upload->data('file_ext');
									} else {

										$this->session->set_flashdata('msgError', 'Proses simpan pengaturan aplikasi gagal');
										$this->session->set_flashdata('msgError_c', $this->upload->display_errors());
										redirect('admin_panel/pengaturan/aplikasi');
									}
								}

								if (!empty($_FILES['v_ImgLogin']['name'])) {

									$config2['file_name']	 = 'login-img-' . md5(date('Y-m-d H:i:s'));
									$config2['upload_path']   = 'media/upload/global/';
									$config2['allowed_types'] = 'jpg|jpeg|png';
									$config2['max_size']      = 500;

									$this->load->library('upload', $config2);
									$this->upload->initialize($config2);

									if ($this->upload->do_upload('v_ImgLogin')) {

										$ImgLogin = $config2['file_name'] . $this->upload->data('file_ext');
									} else {

										$this->session->set_flashdata('msgError', 'Proses simpan pengaturan aplikasi gagal');
										$this->session->set_flashdata('msgError_c', $this->upload->display_errors());
										redirect('admin_panel/pengaturan/aplikasi');
									}
								}

								if (!empty($AppLogo) and !empty($ImgLogin)) {

									$arrApps = array(
										'judul_aplikasi'	   => $AppTitle,
										'nama_aplikasi' 	   => $AppName,
										'logo_aplikasi'		   => $AppLogo,
										'gambar_halaman_login' => $ImgLogin,
										'judul_halaman_umum'   => $AppPageTitle,
										'judul_halaman_admin'  => $AppAdminPTitle,
										'updated_at'		   => $dateTime
									);
								} elseif (!empty($AppLogo)) {

									$arrApps = array(
										'judul_aplikasi'	   => $AppTitle,
										'nama_aplikasi' 	   => $AppName,
										'logo_aplikasi'		   => $AppLogo,
										'judul_halaman_umum'   => $AppPageTitle,
										'judul_halaman_admin'  => $AppAdminPTitle,
										'updated_at'		   => $dateTime
									);
								} elseif (!empty($ImgLogin)) {

									$arrApps = array(
										'judul_aplikasi'	   => $AppTitle,
										'nama_aplikasi' 	   => $AppName,
										'gambar_halaman_login' => $ImgLogin,
										'judul_halaman_umum'   => $AppPageTitle,
										'judul_halaman_admin'  => $AppAdminPTitle,
										'updated_at'		   => $dateTime
									);
								} else {

									$arrApps = array(
										'judul_aplikasi'	   => $AppTitle,
										'nama_aplikasi' 	   => $AppName,
										'judul_halaman_umum'   => $AppPageTitle,
										'judul_halaman_admin'  => $AppAdminPTitle,
										'updated_at'		   => $dateTime
									);
								}

								$updateAppData = $this->M_Main->_update('tbl_aplikasi', $arrApps);

								if ($updateAppData == TRUE) {

									$this->cache->delete('_getApps');

									$Logs = array(
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil memperbarui pengaturan aplikasi',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);
									$this->session->set_flashdata('msgSuccess', 'Proses simpan pengaturan umum aplikasi berhasil');
									$this->session->set_flashdata('msgSuccess_c', 'Pengaturan umum aplikasi telah diperbarui');
									redirect('admin_panel/pengaturan/aplikasi');
								} else {

									$this->session->set_flashdata('msgError', 'Proses simpan pengaturan aplikasi gagal');
									$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data pengaturan umum aplikasi dari database');
									redirect('admin_panel/pengaturan/aplikasi');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses simpan pengaturan aplikasi gagal');
								$this->session->set_flashdata('msgError_c', 'Konfirmasi kata sandi yang dimasukan salah');
								redirect('admin_panel/pengaturan/aplikasi');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses simpan pengaturan aplikasi gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menemukan data administrator');
							redirect('admin_panel/pengaturan/aplikasi');
						}
					} else {

						$this->pageOptionApp_UO();
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doOptionSystem_UO()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$this->form_validation->set_rules('v_MinBillCost', 'Jumlah Minimal Biaya Tagihan', 'trim|required|numeric');
					$this->form_validation->set_rules('v_DueDate', 'Tanggal Jatuh Tempo Tagihan', 'trim|required|numeric');
					$this->form_validation->set_rules('v_BillingPM', 'Jumlah Maksimal Tagihan Perbulan', 'trim|required|numeric');
					$this->form_validation->set_rules('v_AllowPay', 'Izinkan Pembayaran Mandiri', 'required');
					$this->form_validation->set_rules('v_PaymentAuto', 'Sistem Pembayaran Otomatis', 'required');
					$this->form_validation->set_rules('v_AdminCost', 'Biaya Admin', 'trim|required|numeric');
					$this->form_validation->set_rules('v_MinInstallment', 'Jumlah Minimal Cicilan Tagihan', 'trim|required|numeric');
					$this->form_validation->set_rules('v_Minpay', 'Jumlah Minimal Pembayaran Tagihan', 'trim|required|numeric');
					$this->form_validation->set_rules('v_EmailNotif', 'Notifikasi Via Email', 'required');
					$this->form_validation->set_rules('v_AppNotif', 'Notifikasi Via Aplikasi', 'required');
					$this->form_validation->set_rules('v_DefaultPassword', 'Password Default Pengguna', 'trim|max_length[18]');
					$this->form_validation->set_rules('v_PurgeDelete', 'Hapus Total Data Siswa/i', 'required');
					$this->form_validation->set_rules('v_Password', 'Konfirmasi Kata Sandi', 'trim|required');

					if ($this->form_validation->run() == TRUE) {

						$dateTime        = date('Y-m-d H:i:s');
						$MinBillCost     = $this->security->xss_clean($this->input->post('v_MinBillCost', TRUE));
						$dueDate 	     = $this->security->xss_clean($this->input->post('v_DueDate', TRUE));
						$billPerMonth      	 = $this->security->xss_clean($this->input->post('v_BillingPM', TRUE));
						$AllowPay      	 = $this->security->xss_clean($this->input->post('v_AllowPay', TRUE));
						$paymentAuto     = $this->security->xss_clean($this->input->post('v_PaymentAuto', TRUE));
						$AdminCost       = $this->security->xss_clean($this->input->post('v_AdminCost', TRUE));
						$Minpay          = $this->security->xss_clean($this->input->post('v_Minpay', TRUE));
						$MinInstallment  = $this->security->xss_clean($this->input->post('v_MinInstallment', TRUE));
						$EmailNotif      = $this->security->xss_clean($this->input->post('v_EmailNotif', TRUE));
						$AppNotif 	     = $this->security->xss_clean($this->input->post('v_AppNotif', TRUE));
						$DefaultPassword = $this->security->xss_clean($this->input->post('v_DefaultPassword', TRUE));
						$PurgeDelete     = $this->security->xss_clean($this->input->post('v_PurgeDelete', TRUE));
						$Password        = $this->security->xss_clean($this->input->post('v_Password', TRUE));

						$getSalt = $this->M_Auth->getSalt($userName);

						if ($getSalt->num_rows() == 1) {

							foreach ($getSalt->result() as $value) {

								$Salt = $value->salt;
							}

							$checkPassword = $this->M_Auth->_checkPassword($userName, $Password, $Salt);

							if ($checkPassword == TRUE) {

								if ($billPerMonth <= 10) {

									if ($Minpay >= 5000) {

										$newEmailNotif  = $EmailNotif == 'Aktif' ? 1 : 0;
										$newAppNotif    = $AppNotif == 'Aktif' ? 1 : 0;
										$newAllowPay    = $AllowPay == 'Aktif' ? 1 : 0;
										$newPaymentAuto = $paymentAuto == 'Aktif' ? 1 : 0;
										$newPurgeDelete = $PurgeDelete == 'Aktif' ? 1 : 0;

										if ($_POST['v_DefaultPassword']) {

											$Password = gzcompress($DefaultPassword);

											$arrSystems = array(
												'notifikasi_email'		  => $newEmailNotif,
												'notifikasi_aplikasi'	  => $newAppNotif,
												'minimal_biaya_tagihan'   => $MinBillCost,
												'minimal_pembayaran'	  => $Minpay,
												'minimal_cicilan_tagihan' => $MinInstallment,
												'tanggal_jatuh_tempo' 	  => $dueDate,
												'jumlah_tagihan_perbulan' => $billPerMonth,
												'pembayaran_mandiri'	  => $newAllowPay,
												'pembayaran_otomatis'	  => $newPaymentAuto,
												'biaya_admin'			  => $AdminCost,
												'password_default'		  => $Password,
												'hapus_total_data_siswa'  => $newPurgeDelete,
												'updated_at'			  => $dateTime
											);
										} else {

											$arrSystems = array(
												'notifikasi_email'		  => $newEmailNotif,
												'notifikasi_aplikasi'	  => $newAppNotif,
												'minimal_biaya_tagihan'   => $MinBillCost,
												'minimal_pembayaran'	  => $Minpay,
												'minimal_cicilan_tagihan' => $MinInstallment,
												'tanggal_jatuh_tempo' 	  => $dueDate,
												'jumlah_tagihan_perbulan' => $billPerMonth,
												'pembayaran_mandiri'	  => $newAllowPay,
												'pembayaran_otomatis'	  => $newPaymentAuto,
												'biaya_admin'			  => $AdminCost,
												'hapus_total_data_siswa'  => $newPurgeDelete,
												'updated_at'			  => $dateTime
											);
										}

										$updateSystemData = $this->M_Main->_update('tbl_sistem', $arrSystems);

										if ($updateSystemData == TRUE) {

											$Logs = array(
												'nama_akun' => $userName,
												'nama_lengkap' => $userFullName,
												'keterangan' => 'Berhasil memperbarui pengaturan sistem',
												'waktu' => $dateTime,
												'ip_address' => $this->input->ip_address(),
												'status' => 'Berhasil'
											);

											$this->M_Main->_add('tbl_data_log', $Logs);

											$this->session->set_flashdata('msgSuccess', 'Proses simpan pengaturan sistem berhasil');
											$this->session->set_flashdata('msgSuccess_c', 'Pengaturan sistem aplikasi telah diperbarui');
											redirect('admin_panel/pengaturan/sistem');
										} else {

											$this->session->set_flashdata('msgError', 'Proses simpan pengaturan sistem gagal');
											$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data pengaturan sistem dari database');
											redirect('admin_panel/pengaturan/sistem');
										}
									} else {

										$this->session->set_flashdata('msgError', 'Proses simpan pengaturan sistem gagal');
										$this->session->set_flashdata('msgError_c', 'Jumlah minimal pembayaran harus diatas 5.000');
										redirect('admin_panel/pengaturan/sistem');
									}
								} else {

									$this->session->set_flashdata('msgError', 'Proses simpan pengaturan sistem gagal');
									$this->session->set_flashdata('msgError_c', 'Jumlah maksimal tagihan perbulan adalah 10');
									redirect('admin_panel/pengaturan/sistem');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses simpan pengaturan sistem gagal');
								$this->session->set_flashdata('msgError_c', 'Konfirmasi kata sandi yang dimasukan salah');
								redirect('admin_panel/pengaturan/sistem');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses simpan pengaturan sistem gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menemukan data administrator');
							redirect('admin_panel/pengaturan/sistem');
						}
					} else {

						$this->pageOptionSystem_UO();
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doOptionSch_UO()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$this->form_validation->set_rules('v_SchoolID', 'Nomor Induk Sekolah', 'trim|required|min_length[3]|max_length[32]');
					$this->form_validation->set_rules('v_SchoolName', 'Nama Sekolah', 'required|min_length[3]|max_length[64]');
					$this->form_validation->set_rules('v_SchoolLevel', 'Jenjang Pendidikan', 'required|min_length[2]|max_length[32]');
					$this->form_validation->set_rules('v_SchoolAcr', 'Status Akreditasi', 'trim|required|min_length[1]|max_length[2]');
					$this->form_validation->set_rules('v_SchoolHName', 'Nama Kepala Sekolah', 'min_length[3]|max_length[64]');
					$this->form_validation->set_rules('v_SchoolEmail', 'Alamat Email Sekolah', 'trim|valid_email|min_length[3]|max_length[32]');
					$this->form_validation->set_rules('v_SchoolPhone', 'Nomor Telepon Sekolah', 'trim|min_length[3]|max_length[16]');
					$this->form_validation->set_rules('v_SchoolAddress', 'Alamat Sekolah', 'min_length[3]|max_length[256]');
					$this->form_validation->set_rules('v_Password', 'Konfirmasi Kata Sandi', 'trim|required');


					if ($this->form_validation->run() == TRUE) {

						$dateTime   = date('Y-m-d H:i:s');
						$SchID 	    = $this->security->xss_clean($this->input->post('v_SchoolID', TRUE));
						$SchName    = $this->security->xss_clean($this->input->post('v_SchoolName', TRUE));
						$SchLevel   = $this->security->xss_clean($this->input->post('v_SchoolLevel', TRUE));
						$SchAcr     = $this->security->xss_clean($this->input->post('v_SchoolAcr', TRUE));
						$SchHName   = $this->security->xss_clean($this->input->post('v_SchoolHName', TRUE));
						$SchEmail   = $this->security->xss_clean($this->input->post('v_SchoolEmail', TRUE));
						$SchPhone   = $this->security->xss_clean($this->input->post('v_SchoolPhone', TRUE));
						$SchAddress = $this->security->xss_clean($this->input->post('v_SchoolAddress', TRUE));
						$Password   = $this->security->xss_clean($this->input->post('v_Password', TRUE));

						$getSalt = $this->M_Auth->getSalt($userName);

						if ($getSalt->num_rows() == 1) {

							foreach ($getSalt->result() as $value) {

								$Salt = $value->salt;
							}

							$checkPassword = $this->M_Auth->_checkPassword($userName, $Password, $Salt);

							if ($checkPassword == TRUE) {

								if (!empty($_FILES['v_SchoolLogo']['name'])) {

									$getSchool = $this->M_Main->_get('tbl_data_sekolah');

									if ($getSchool->num_rows() >= 1) {

										foreach ($getSchool->result() as $value) {

											$OSchLogo = $value->logo_sekolah;
										}
									} else {
										$OSchLogo = NULL;
									}

									$config['file_name']	 = 'sch-logo-' . md5(date('Y-m-d H:i:s'));
									$config['upload_path']   = 'assets/images/';
									$config['allowed_types'] = 'JPG|PNG|jpg|jpeg|png';
									$config['max_size']      = 1000;

									$this->load->library('upload', $config);

									if ($this->upload->do_upload('v_SchoolLogo')) {

										$SchLogo  = $config['file_name'] . $this->upload->data('file_ext');

										$config2['image_library']  = 'gd2';
										$config2['source_image']   = 'assets/images/' . $SchLogo;
										$config2['create_thumb']   = TRUE;
										$config2['maintain_ratio'] = FALSE;
										$config2['width']          = 720;
										$config2['height']         = 720;

										$this->load->library('image_lib', $config2);

										$this->image_lib->resize();

										$deleteImage    = 'assets/images/' . $SchLogo;
										$deleteImage2   = 'assets/images/' . $OSchLogo;

										$newSchLogo  = $config['file_name'] . '_thumb' . $this->upload->data('file_ext');

										$raw_SchData = array(
											'nomor_induk'		  => $SchID,
											'nama_sekolah'		  => $SchName,
											'nama_kepala_sekolah' => $SchHName,
											'jenjang_pendidikan'  => $SchLevel,
											'akreditasi' 		  => $SchAcr,
											'logo_sekolah'		  => $newSchLogo,
											'alamat_email'	      => $SchEmail,
											'nomor_telepon'	      => $SchPhone,
											'alamat_sekolah'	  => $SchAddress,
											'updated_at'		  => $dateTime
										);

										$updateSchData = $this->M_Main->_update('tbl_data_sekolah', $raw_SchData);

										if ($updateSchData == TRUE) {

											unlink($deleteImage);

											if ($OSchLogo != 'logo.png') {

												unlink($deleteImage2);
											}

											$this->cache->delete('_getApps');

											$Logs = array(
												'nama_akun' => $userName,
												'nama_lengkap' => $userFullName,
												'keterangan' => 'Berhasil memperbarui pengaturan detail sekolah',
												'waktu' => $dateTime,
												'ip_address' => $this->input->ip_address(),
												'status' => 'Berhasil'
											);

											$this->M_Main->_add('tbl_data_log', $Logs);
											$this->session->set_flashdata('msgSuccess', 'Proses simpan data sekolah berhasil');
											$this->session->set_flashdata('msgSuccess_c', 'Data sekolah berhasil diperbarui');
											redirect('admin_panel/pengaturan/sekolah');
										} else {

											$this->session->set_flashdata('msgError', 'Proses simpan data sekolah gagal');
											$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data sekolah dari database');
											redirect('admin_panel/pengaturan/sekolah');
										}
									} else {

										$this->session->set_flashdata('msgError', 'Proses simpan data sekolah gagal');
										$this->session->set_flashdata('msgError_c', $this->upload->display_errors());
										redirect('admin_panel/pengaturan/sekolah');
									}
								} else {

									$raw_SchData = array(
										'nomor_induk'		  => $SchID,
										'nama_sekolah'		  => $SchName,
										'nama_kepala_sekolah' => $SchHName,
										'jenjang_pendidikan'  => $SchLevel,
										'akreditasi' 		  => $SchAcr,
										'alamat_email'	      => $SchEmail,
										'nomor_telepon'	      => $SchPhone,
										'alamat_sekolah'	  => $SchAddress,
										'updated_at'		  => $dateTime
									);

									$updateSchData = $this->M_Main->_update('tbl_data_sekolah', $raw_SchData);
								}

								if ($updateSchData == TRUE) {

									$this->cache->delete('_getApps');

									$Logs = array(
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil memperbarui pengaturan detail sekolah',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);
									$this->session->set_flashdata('msgSuccess', 'Proses simpan data sekolah berhasil');
									$this->session->set_flashdata('msgSuccess_c', 'Data sekolah telah diperbarui');
									redirect('admin_panel/pengaturan/sekolah');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses simpan data sekolah gaga;');
								$this->session->set_flashdata('msgError_c', 'Konfirmasi kata sandi yang dimasukan salah');
								redirect('admin_panel/pengaturan/sekolah');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses simpan data sekolah gaga;');
							$this->session->set_flashdata('msgError_c', 'Gagal menemukan data administrator');
							redirect('admin_panel/pengaturan/sekolah');
						}
					} else {

						$this->pageOptionSch_UO();
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doOptionMM_UO()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$this->form_validation->set_rules('v_MMode', 'Notifikasi Via Email', 'required');
					$this->form_validation->set_rules('v_Password', 'Konfirmasi Kata Sandi', 'trim|required');

					if ($this->form_validation->run() == TRUE) {

						$dateTime = date('Y-m-d H:i:s');
						$MMode    = $this->security->xss_clean($this->input->post('v_MMode', TRUE));
						$Password = $this->security->xss_clean($this->input->post('v_Password', TRUE));
						$getSalt  = $this->M_Auth->getSalt($userName);

						if ($getSalt->num_rows() == 1) {

							foreach ($getSalt->result() as $value) {

								$Salt = $value->salt;
							}

							$checkPassword = $this->M_Auth->_checkPassword($userName, $Password, $Salt);

							if ($checkPassword == TRUE) {

								if ($MMode == 'Aktif') {
									$Status = 1;
									$LogNote = 'Berhasil mengaktifkan mode pemeliharaan';
								} else {
									$Status = 0;
									$LogNote = 'Berhasil menonaktifkan mode pemeliharaan';
								}

								$arrSystems = array(
									'mode_pemeliharaan' => $Status,
									'updated_at'	 => $dateTime
								);

								$Logs = array(
									'nama_akun' => $userName,
									'nama_lengkap' => $userFullName,
									'keterangan' => $LogNote,
									'waktu' => $dateTime,
									'ip_address' => $this->input->ip_address(),
									'status' => 'Berhasil'
								);

								$updateResult = $this->M_Main->_update('tbl_sistem', $arrSystems);

								if ($updateResult == TRUE) {

									$this->M_Main->_add('tbl_data_log', $Logs);

									$this->session->set_flashdata('msgSuccess', 'Proses simpan pengaturan pemeliharaan berhasil');
									$this->session->set_flashdata('msgSuccess_c', 'Pengaturan sistem aplikasi telah diperbarui');
									redirect('admin_panel/pengaturan/perawatan');
								} else {

									$this->session->set_flashdata('msgError', 'Proses simpan pengaturan pemeliharaan gagal');
									$this->session->set_flashdata('msgError_c', 'Gagal memperbarui data pengaturan pemeliharaan dari database');
									redirect('admin_panel/pengaturan/perawatan');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses simpan pengaturan pemeliharaan gagal');
								$this->session->set_flashdata('msgError_c', 'Konfirmasi kata sandi yang dimasukan salah');
								redirect('admin_panel/pengaturan/perawatan');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses simpan pengaturan pemeliharaan gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menemukan data administrator');
							redirect('admin_panel/pengaturan/perawatan');
						}
					} else {

						$this->pageOptionMM_UO();
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageSystemBackup()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator') {

					$data['Maintenance']  = $Maintenance;
					$data['userFullName'] = $userFullName;
					$data['userPicture']  = $userPicture;
					$data['userRole']     = $userRole;
					$data['PageTitle'] 	  = $this->_getTitle() . ' | Backup dan Restore Database';
					$data['appData']      = $this->M_Main->_getApps();
					$data['countData']    = $this->M_Main->_countPayments();

					$this->load->view('Admin/page_backup_restore', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doSystemBackup_DS()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	 = $this->session->userdata('userID');
			$userName 	 = $this->session->userdata('userName');
			$userRole 	 = $this->session->userdata('userRole');
			$checkResult = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$this->form_validation->set_rules('backup_token', 'backup_token', 'trim|required|min_length[32]');

					if ($this->form_validation->run() == TRUE) {

						$fileName = 'BACKUP-DATABASE-APPS-' . date('Y-m-d-H-i-s');
						$fileType = '.sql';
						$fileBkp  = $fileName . $fileType;

						$prefs = array(
							'format'        => 'sql',
							'filename'      => $fileName . $fileType,
							'add_insert'    => TRUE,
							'newline'       => "\n"
						);

						$this->load->dbutil();
						$backup = $this->dbutil->backup($prefs);

						$this->load->helper('download');
						force_download($fileBkp, $backup);
					} else {

						$this->session->set_flashdata('msgError', 'Proses download backup data sistem gagal');
						redirect('admin_panel/backup_restore');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doSystemBackup_RS()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userRole 	  = $this->session->userdata('userRole');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$this->form_validation->set_rules('restore_token', 'restore_token', 'trim|required|min_length[32]');
					$this->form_validation->set_rules('v_Password', 'Konfirmasi Kata Sandi', 'trim|required');

					if ($this->form_validation->run() == TRUE) {

						$Password   = $this->security->xss_clean($this->input->post('v_Password', TRUE));
						$fileName   = basename($_FILES["fileRestore"]["name"]);
						$filePath   = 'app/system/database/restore/';
						$fileUpload = $filePath . $fileName;
						$fileType   = strtolower(pathinfo($fileUpload, PATHINFO_EXTENSION));

						$getSalt = $this->M_Auth->getSalt($userName);

						if ($getSalt->num_rows() == 1) {

							foreach ($getSalt->result() as $value) {

								$Salt = $value->salt;
							}

							$checkPassword = $this->M_Auth->_checkPassword($userName, $Password, $Salt);

							if ($checkPassword == TRUE) {

								if ($fileType == 'sql') {

									if (move_uploaded_file($_FILES['fileRestore']['tmp_name'], $fileUpload)) {

										$getFile 	  = @file_get_contents($fileUpload);
										$string_query = rtrim($getFile, "\n;");
										$array_query  = explode(";", $string_query);

										foreach ($array_query as $query) {

											$this->db->query($query);
										}

										if (!empty($query)) {

											$deleteFile = 'app/system/database/restore/' . $fileName;

											unlink($deleteFile);

											$Logs = array(
												'nama_akun' => $userName,
												'nama_lengkap' => $userFullName,
												'keterangan' => 'Berhasil melakukan restore database',
												'waktu' => date('Y-m-d H:i:s'),
												'ip_address' => $this->input->ip_address(),
												'status' => 'Berhasil'
											);

											$this->M_Main->_add('tbl_data_log', $Logs);

											$this->session->set_flashdata('msgSuccess', 'Proses restore data sistem berhasil');
											redirect('admin_panel/backup_restore');
										} else {

											redirect('admin_panel/backup_restore');
										}
									} else {

										$this->session->set_flashdata('msgError', 'Proses restore data sistem gagal');
										$this->session->set_flashdata('msgError_c', 'Gagal mengupload data restore yang dipilih');
										redirect('admin_panel/backup_restore');
									}
								} else {

									$this->session->set_flashdata('msgError', 'Proses restore data sistem gagal');
									$this->session->set_flashdata('msgError_c', 'Tipe file yang diupload tidak sesuai');
									redirect('admin_panel/backup_restore');
								}
							} else {

								$this->session->set_flashdata('msgError', 'Proses restore data sistem gagal');
								$this->session->set_flashdata('msgError_c', 'Konfirmasi kata sandi yang dimasukan salah atau tidak sesuai');
								redirect('admin_panel/backup_restore');
							}
						} else {

							$this->session->set_flashdata('msgError', 'Proses restore data sistem gagal');
							$this->session->set_flashdata('msgError_c', 'Gagal menemukan data administrator');
							redirect('admin_panel/backup_restore');
						}
					} else {

						$this->session->set_flashdata('msgError', 'Proses restore data sistem gagal');
						redirect('admin_panel/backup_restore');
					}
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function pageAdminLog()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$userRole 	  = $this->session->userdata('userRole');
			$Maintenance  = $this->_getSystem('mode_pemeliharaan');

			if ($Maintenance == 1 and $userRole != 'Administrator') {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($userRole == 'Administrator') {

					$data['Maintenance']  = $Maintenance;
					$data['userFullName'] = $userFullName;
					$data['userPicture']  = $userPicture;
					$data['userRole']     = $userRole;
					$data['PageTitle']    = $this->_getTitle() . ' | Log Aktivitas Sistem';
					$data['appData']      = $this->M_Main->_getApps();
					$data['countData']    = $this->M_Main->_countPayments();
					$data['logData']      = $this->M_Main->_specific('tbl_data_log', 'id')->num_rows();

					$this->load->view('Admin/page_log_sistem', $data);
				} else {

					redirect('admin_panel/beranda');
				}
			}
		} else {

			redirect('beranda');
		}
	}

	public function doFlushLog()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userRole 	  = $this->session->userdata('userRole');
			$userFullName = $this->session->userdata('userFullName');
			$checkResult  = $this->M_Auth->checkLoginSession($userID, $userName);

			if (!$checkResult) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($userRole == 'Administrator') {

					$deleteLogs = $this->M_Main->_empty('tbl_data_log');

					if ($deleteLogs == TRUE) {

						$Logs = array(
							'nama_akun' => $userName,
							'nama_lengkap' => $userFullName,
							'keterangan' => 'Berhasil menghapus log aktivitas sistem',
							'waktu' => date('Y-m-d H:i:s'),
							'ip_address' => $this->input->ip_address(),
							'status' => 'Berhasil'
						);

						$this->M_Main->_add('tbl_data_log', $Logs);

						$this->session->set_flashdata('msgSuccess', 'Proses hapus data log sistem berhasil');
						redirect('admin_panel/log_sistem');
					} else {

						$this->session->set_flashdata('msgError', 'Proses hapus data log sistem gagal');
						redirect('admin_panel/log_sistem');
					}
				}
			}
		} else {

			redirect('beranda');
		}
	}

	private function _getTitle()
	{
		$getApp = $this->M_Main->_getApps();

		return $getApp['appJHA'];
	}

	private function _getSystem($Field)
	{
		$getSystem = $this->M_Main->_specific('tbl_sistem', $Field, NULL, 1);

		if ($getSystem->num_rows() == 1) {

			foreach ($getSystem->result() as $value) {

				$Result = $value->$Field;
			}

			return $Result;
		} else {

			return false;
		}
	}

	private function _createPaymentCode()
	{
		$plainText   = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0987654321"), 0, 16);
		$paymentCode = date('dm') . $plainText . rand();
		$checkCode   = $this->M_Main->_specific('tbl_data_pembayaran', 'kode_pembayaran', array('kode_pembayaran' => $paymentCode), 1)->num_rows();

		if ($checkCode == 0) {

			return $paymentCode;
		} else {

			return $paymentCode . date('is');
		}
	}

	public function phpinfo()
	{
		if ($this->session->userdata('userLevel') == 'Admin') {

			return phpinfo();
		} else {
			redirect('beranda');
		}
	}

	private function _setLocalMonth($Var)
	{
		if ($Var == 'Januari') {

			return 1;
		} elseif ($Var == 'Februari') {

			return 2;
		} elseif ($Var == 'Maret') {

			return 3;
		} elseif ($Var == 'April') {

			return 4;
		} elseif ($Var == 'Mei') {

			return 5;
		} elseif ($Var == 'Juni') {

			return 6;
		} elseif ($Var == 'Juli') {

			return 7;
		} elseif ($Var == 'Agustus') {

			return 8;
		} elseif ($Var == 'September') {

			return 9;
		} elseif ($Var == 'Oktober') {

			return 10;
		} elseif ($Var == 'November') {

			return 11;
		} elseif ($Var == 'Desember') {

			return 12;
		} else {

			return 1;
		}
	}

	private function _setLocalMonthStr($Var)
	{
		if ($Var == 'Januari') {

			return '01';
		} elseif ($Var == 'Februari') {

			return '02';
		} elseif ($Var == 'Maret') {

			return '03';
		} elseif ($Var == 'April') {

			return '04';
		} elseif ($Var == 'Mei') {

			return '05';
		} elseif ($Var == 'Juni') {

			return '06';
		} elseif ($Var == 'Juli') {

			return '07';
		} elseif ($Var == 'Agustus') {

			return '08';
		} elseif ($Var == 'September') {

			return '09';
		} elseif ($Var == 'Oktober') {

			return '10';
		} elseif ($Var == 'November') {

			return '11';
		} elseif ($Var == 'Desember') {

			return '12';
		} else {

			return '01';
		}
	}

	private function _addZero($date)
	{
		if ($date < 10) {

			$newDate = 0 . $date;
		} else {
			$newDate = $date;
		}

		return $newDate;
	}

	private function _setZero($Form)
	{
		if (empty($Form)) {

			$newForm = 0;
		} else {
			$newForm = $Form;
		}

		return $newForm;
	}

	private function _setEmpty($Form)
	{
		if (empty($Form)) {

			$newForm = NULL;
		} else {
			$newForm = $Form;
		}

		return $newForm;
	}

	private function _getStudentDetail($id, $option)
	{
		$fields = array('id_pembayaran', 'nis', 'nama_siswa', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'nama_kelas', 'jurusan', 'tahun_ajaran', 'nomor_hp', 'alamat_email');

		if ($option == 1) {

			$Params = array('id_siswa' => $id);
		} elseif ($option == 2) {

			$Params = array('id_pembayaran' => $id);
		}

		$getStudent = $this->M_Main->_specific('tbl_data_siswa', $fields, $Params, 1);

		if ($getStudent->num_rows() == 1) {

			return $getStudent;
		} else {

			return FALSE;
		}
	}

	private function _getStudentEmail($paymentID)
	{
		$getStudent = $this->M_Main->_specific('tbl_data_siswa', 'alamat_email', array('id_pembayaran' => $paymentID), 1);

		if ($getStudent->num_rows() == 1) {

			foreach ($getStudent->result() as $value) {

				$studentEmail = $value->alamat_email;
			}

			if (!empty($studentEmail) or $studentEmail != NULL) {

				return $studentEmail;
			} else {

				return FALSE;
			}
		} else {

			return FALSE;
		}
	}

	private function _createNotifApp($template, $studentID, $paymentID, $invoiceNumber, $paymentTotal)
	{
		if ($this->_getSystem('notifikasi_aplikasi') == 1) {

			$invoiceLink = '<a href="' . base_url('invoice') . '/' . $invoiceNumber . '/detail" style="color: #1e87f0">#' . $invoiceNumber . '</a>';

			if ($template == 'payment_confirmation') {

				$arrNotifs = array(
					'id_siswa'   	=> $studentID,
					'id_pembayaran' => $paymentID,
					'kode_data'		=> $invoiceNumber,
					'judul'			=> 'Invoice Pembayaran Tagihan',
					'konten'		=> 'Pembayaran tagihan Anda sebesar Rp. ' . number_format($paymentTotal) . ', dengan nomor invoice ' . $invoiceLink . ' telah terkonfirmasi.',
					'status'		=> 1,
					'waktu'			=> date('Y-m-d H:i:s')
				);

				$this->M_Main->_add('tbl_data_notifikasi', $arrNotifs);
			} elseif ($template == 'payment_cancellation') {

				$arrNotifs = array(
					'id_siswa'   	=> $studentID,
					'id_pembayaran' => $paymentID,
					'kode_data'		=> $invoiceNumber,
					'judul'			=> 'Invoice Pembayaran Tagihan',
					'konten'		=> 'Invoice pembayaran tagihan dengan nomor ' . $invoiceLink . ' telah dibatalkan.',
					'status'		=> 1,
					'waktu'			=> date('Y-m-d H:i:s')
				);

				$this->M_Main->_add('tbl_data_notifikasi', $arrNotifs);
			} elseif ($template == 'payment_abort') {

				$arrNotifs = array(
					'id_siswa'   	=> $studentID,
					'id_pembayaran' => $paymentID,
					'kode_data'		=> $invoiceNumber,
					'judul'			=> 'Pembatalan Pembayaran Tagihan',
					'konten'		=> 'Pembayaran tagihan Anda sebesar Rp. ' . number_format($paymentTotal) . ', dengan kode pembayaran ' . $invoiceNumber . ' telah dibatalkan.',
					'status'		=> 1,
					'waktu'			=> date('Y-m-d H:i:s')
				);

				$this->M_Main->_add('tbl_data_notifikasi', $arrNotifs);
			}
		}
	}

	private function _createNotifEmail($template, $paymentID, $invoiceNumber, $paymentTotal)
	{
		if ($this->_getSystem('notifikasi_email') == 1) {

			$emailRecipient = $this->_getStudentEmail($paymentID);

			if ($emailRecipient != FALSE) {

				if ($template == 'payment_confirmation') {

					$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', array('nama_siswa', 'pembayaran_tagihan', 'metode_pembayaran', 'pilihan_pembayaran', 'waktu_pembayaran', 'status', 'sistem_pembayaran'), array('nomor_invoice' => $invoiceNumber, 'status' => 'Lunas'), 1);

					if ($getPayment->num_rows() == 1) {

						foreach ($getPayment->result() as $value) {

							$studentName   = $value->nama_siswa;
							$paymentBill   = $value->pembayaran_tagihan;
							$paymentMethod = $value->metode_pembayaran;
							$paymentBank   = $value->pilihan_pembayaran;
							$paymentTime   = $value->waktu_pembayaran;
							$paymentStatus = $value->status;
							$paymentSystem = $value->sistem_pembayaran;
						}
					}

					$data['appData'] 	   = $this->M_Main->_getApps();
					$data['studentName']   = $studentName;
					$data['invoiceNumber'] = $invoiceNumber;
					$data['paymentBill']   = $paymentBill;
					$data['paymentTotal']  = $paymentTotal;
					$data['paymentMethod'] = $paymentMethod;
					$data['paymentBank']   = $paymentBank;
					$data['paymentTime']   = $paymentTime;
					$data['paymentStatus'] = $paymentStatus;
					$data['paymentSystem'] = $paymentSystem;

					$emailSend 	  = TRUE;
					$emailSubject = "[LUNAS] Invoice Pembayaran #$invoiceNumber";
				} elseif ($template == 'payment_cancellation') {

					$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', array('nama_siswa', 'pembayaran_tagihan', 'metode_pembayaran', 'waktu_pembatalan', 'status', 'alasan_pembatalan', 'sistem_pembayaran'), array('nomor_invoice' => $invoiceNumber, 'status' => 'Dibatalkan'), 1);

					if ($getPayment->num_rows() == 1) {

						foreach ($getPayment->result() as $value) {

							$studentName    = $value->nama_siswa;
							$paymentBill    = $value->pembayaran_tagihan;
							$paymentMethod  = $value->metode_pembayaran;
							$canceledTime   = $value->waktu_pembatalan;
							$paymentStatus  = $value->status;
							$canceledReason = $value->alasan_pembatalan;
							$paymentSystem  = $value->sistem_pembayaran;
						}
					}

					$data['appData'] 	    = $this->M_Main->_getApps();
					$data['studentName']    = $studentName;
					$data['invoiceNumber']  = $invoiceNumber;
					$data['paymentBill']    = $paymentBill;
					$data['paymentTotal']   = $paymentTotal;
					$data['paymentMethod']  = $paymentMethod;
					$data['canceledTime']   = $canceledTime;
					$data['paymentStatus']  = $paymentStatus;
					$data['canceledReason'] = $canceledReason;
					$data['paymentSystem']  = $paymentSystem;

					$emailSend 	  = TRUE;
					$emailSubject = "[DIBATALKAN] Invoice Pembayaran #$invoiceNumber";
				} elseif ($template == 'payment_abort') {

					$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', array('nama_siswa', 'pembayaran_tagihan', 'metode_pembayaran', 'waktu_pembatalan', 'status', 'alasan_pembatalan', 'sistem_pembayaran'), array('kode_pembayaran' => $invoiceNumber), 1);

					if ($getPayment->num_rows() == 1) {

						foreach ($getPayment->result() as $value) {

							$studentName    = $value->nama_siswa;
							$paymentBill    = $value->pembayaran_tagihan;
							$paymentMethod  = $value->metode_pembayaran;
							$canceledTime   = $value->waktu_pembatalan;
							$paymentStatus  = $value->status;
							$canceledReason = $value->alasan_pembatalan;
							$paymentSystem  = $value->sistem_pembayaran;
						}
					}

					$data['appData'] 	    = $this->M_Main->_getApps();
					$data['studentName']    = $studentName;
					$data['invoiceNumber']  = $invoiceNumber;
					$data['paymentBill']    = $paymentBill;
					$data['paymentTotal']   = $paymentTotal;
					$data['paymentMethod']  = $paymentMethod;
					$data['canceledTime']   = $canceledTime;
					$data['paymentStatus']  = $paymentStatus;
					$data['canceledReason'] = $canceledReason;
					$data['paymentSystem']  = $paymentSystem;

					$emailSend 	  = TRUE;
					$emailSubject = "[DIBATALKAN] Pembayaran Tagihan";
				}

				if ($emailSend == TRUE) {

					$this->load->config('smtp');

					$emailHost     = config_item('smtp_host');
					$emailSender   = config_item('smtp_user');
					$emailPassword = config_item('smtp_pass');
					$emailPort     = config_item('smtp_port');
					$emailName     = config_item('smtp_name');
					$emailTimeout  = config_item('timeout');
					$emailBody 	   = $this->load->view("Admin/includes/email/$template", $data, TRUE);

					$config['mailtype']     = 'html';
					$config['protocol']     = 'smtp';
					$config['smtp_host']    = $emailHost;
					$config['smtp_user']    = $emailSender;
					$config['smtp_pass'] 	= $emailPassword;
					$config['smtp_port'] 	= $emailPort;
					$config['newline']   	= "\n";
					$config['charset']   	= 'iso-8859-1';
					$config['smtp_timeout'] = $emailTimeout;

					$this->load->library('email');
					$this->email->initialize($config);
					$this->email->from($emailSender, $emailName);
					$this->email->to($emailRecipient);
					$this->email->subject($emailSubject);
					$this->email->message($emailBody);
					$this->email->send();
				}
			}
		}
	}
}

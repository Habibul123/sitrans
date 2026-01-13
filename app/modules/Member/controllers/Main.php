<?php defined('BASEPATH') or exit('No direct script access allowed');


class Main extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->driver('cache', array('adapter' => 'file'));
	}

	public function pageHome()
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			if ($this->_getSystem('mode_pemeliharaan') == 1) {

				$this->load->view('Auth/Maintenance');
			} else {

				$userNIS      = $this->session->userdata('userNIS');
				$userFullName = $this->session->userdata('userFullName');
				$userPicture  = $this->session->userdata('userPicture');
				$paymentID    = $this->session->userdata('userPaymentID');
				$studentID 	  = $this->_getStudentId($paymentID);

				$data['userNIS']	  = $userNIS;
				$data['userPicture']  = $userPicture;
				$data['userFullName'] = $userFullName;
				$data['PageTitle'] 	  = $this->_getTitle() . ' | Beranda';
				$data['appData']   	  = $this->M_Main->_getApps();
				$data['countNotif']   = $this->M_Main->_countNotif($studentID, $paymentID);
				$data['unpaidBill']	  = $this->M_Main->_getSUM('tbl_data_tagihan', 'sisa_tagihan', array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID));
				$data['paidBill']	  = $this->M_Main->_getSUM('tbl_data_tagihan', 'jumlah_dibayar', array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID));
				$data['lastPayment']  = $this->M_Main->_specific('tbl_data_pembayaran', array('nomor_invoice', 'total_pembayaran', 'waktu_pembayaran'), array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID, 'status' => 'Lunas', 'metode_pembayaran' => 'Non-Tunai'), 1, 'waktu_konfirmasi DESC');

				$this->load->view('Member/page_beranda', $data);
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function pageSBillList()
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			if ($this->_getSystem('mode_pemeliharaan') == 1) {

				$this->load->view('Auth/Maintenance');
			} else {

				$userNIS      = $this->session->userdata('userNIS');
				$userFullName = $this->session->userdata('userFullName');
				$userPicture  = $this->session->userdata('userPicture');
				$paymentID    = $this->session->userdata('userPaymentID');
				$studentID 	  = $this->_getStudentId($paymentID);

				$data['userNIS']	   = $userNIS;
				$data['userPicture']   = $userPicture;
				$data['userFullName']  = $userFullName;
				$data['PageTitle'] 	   = $this->_getTitle() . ' | Daftar Tagihan Siswa';
				$data['appData']   	   = $this->M_Main->_getApps();
				$data['countNotif']    = $this->M_Main->_countNotif($studentID, $paymentID);
				$data['billunpadData'] = $this->M_Main->_specific('tbl_data_tagihan', array('id_tagihan', 'nama_siswa', 'bulan', 'tahun', 'periode', 'jatuh_tempo', 'status_tagihan', 'total_biaya', 'jumlah_dibayar'), array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID, 'status_tagihan' => 'Belum Lunas'));
				$data['billpaidData']  = $this->M_Main->_specific('tbl_data_tagihan', array('id_tagihan', 'nama_siswa', 'bulan', 'tahun', 'periode', 'jatuh_tempo', 'status_tagihan', 'total_biaya', 'jumlah_dibayar', 'kode_pembayaran'), array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID, 'status_tagihan' => 'Lunas'));
				$data['allowPay']      = $this->_getSystem('pembayaran_mandiri');
				$data['billStatus']	   = $this->input->get('status');

				$this->load->view('Member/page_daftar_tagihan', $data);
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function pageMBillList()
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			if ($this->_getSystem('mode_pemeliharaan') == 1) {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($this->_getSystem('pembayaran_mandiri') == 1) {

					$userNIS      = $this->session->userdata('userNIS');
					$userFullName = $this->session->userdata('userFullName');
					$userPicture  = $this->session->userdata('userPicture');
					$paymentID    = $this->session->userdata('userPaymentID');
					$studentID 	  = $this->_getStudentId($paymentID);
					$Fields 	  = array('id_tagihan', 'bulan', 'tahun', 'periode', 'jatuh_tempo', 'total_biaya', 'jumlah_dibayar', 'sisa_tagihan');
					$Params		  = array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID, 'status_tagihan' => 'Belum Lunas');

					$data['userFullName'] = $userFullName;
					$data['userNIS']	  = $userNIS;
					$data['userPicture']  = $userPicture;
					$data['Function'] 	  = $this;
					$data['PageTitle'] 	  = $this->_getTitle() . ' | Daftar Tagihan';
					$data['appData']   	  = $this->M_Main->_getApps();
					$data['countNotif']   = $this->M_Main->_countNotif($studentID, $paymentID);
					$data['billData']     = $this->M_Main->_specific('tbl_data_tagihan', $Fields, $Params);

					$this->load->view('Member/page_tagihan_2', $data);
				} else {

					redirect('tagihan');
				}
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function pageSBillDetail($Var)
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			if ($this->_getSystem('mode_pemeliharaan') == 1) {

				$this->load->view('Auth/Maintenance');
			} else {

				$userNIS      = $this->session->userdata('userNIS');
				$userFullName = $this->session->userdata('userFullName');
				$userPicture  = $this->session->userdata('userPicture');
				$paymentID    = $this->session->userdata('userPaymentID');
				$studentID 	  = $this->_getStudentId($paymentID);
				$BillID    	  = encryptor('decrypt', $this->security->xss_clean($Var));

				$getStudent = $this->M_Main->_specific('tbl_data_siswa', 'id_siswa', array('id_siswa' => $studentID), 1);

				if ($getStudent->num_rows() == 1) {

					$Fields = array(
						'id_tagihan',
						'nis',
						'nama_siswa',
						'nama_kelas',
						'jurusan',
						'tahun_ajaran',
						'bulan',
						'tahun',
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
						'kode_pembayaran'
					);

					$Params = array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID, 'id_tagihan' => $BillID);

					$getBill = $this->M_Main->_specific('tbl_data_tagihan', $Fields, $Params, 1);

					if ($getBill->num_rows() == 1) {

						$data['userFullName']  = $userFullName;
						$data['userNIS']	   = $userNIS;
						$data['userPicture']   = $userPicture;
						$data['Function'] 	   = $this;
						$data['PageTitle'] 	   = $this->_getTitle() . ' | Detail Tagihan Siswa';
						$data['appData']   	   = $this->M_Main->_getApps();
						$data['countNotif']    = $this->M_Main->_countNotif($studentID, $paymentID);
						$data['billData']  	   = $getBill;
						$data['allowPay']      = $this->_getSystem('pembayaran_mandiri');

						$this->load->view('Member/page_tagihan_3', $data);
					} else {

						redirect('tagihan');
					}
				} else {

					redirect('tagihan');
				}
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function pageSBillPay($Var)
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			$userID   = $this->session->userdata('userID');
			$userName = $this->session->userdata('userName');

			if (!$this->M_Auth->checkLoginSession($userID, $userName)) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($this->_getSystem('mode_pemeliharaan') == 1) {

					$this->load->view('Auth/Maintenance');
				} else {

					if ($this->_getSystem('pembayaran_mandiri') == 1) {

						$userNIS      = $this->session->userdata('userNIS');
						$userFullName = $this->session->userdata('userFullName');
						$userPicture  = $this->session->userdata('userPicture');
						$paymentID    = $this->session->userdata('userPaymentID');
						$BillID    	  = encryptor('decrypt', $Var);
						$studentID 	  = $this->_getStudentId($paymentID);

						$getStudent = $this->M_Main->_specific('tbl_data_siswa', 'id_siswa', array('id_siswa' => $studentID), 1);

						if ($getStudent->num_rows() == 1) {

							$Fields = array(
								'id_tagihan',
								'nis',
								'nama_siswa',
								'nama_kelas',
								'jurusan',
								'tahun_ajaran',
								'bulan_tahun',
								'periode',
								'total_biaya',
								'jumlah_dibayar',
								'sisa_tagihan',
								'kode_pembayaran',
								'invoice_pembayaran',
								'status_tagihan'
							);

							$getBill = $this->M_Main->_specific('tbl_data_tagihan', $Fields, array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID, 'id_tagihan' => $BillID), 1);

							if ($getBill->num_rows() == 1) {

								foreach ($getBill->result() as $value) {

									$paymentCode   = $value->kode_pembayaran;
									$invoiceNumber = $value->invoice_pembayaran;
									$BillStatus    = $value->status_tagihan;
								}

								if ($BillStatus == 'Belum Lunas') {

									$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', 'status', array('kode_pembayaran' => $paymentCode, 'nomor_invoice' => $invoiceNumber), 1);

									if ($getPayment->num_rows() == 1) {

										foreach ($getPayment->result() as $value) {

											$paymentStatus = $value->status;
										}

										if (empty($invoiceNumber) or $invoiceNumber == NULL) {

											$data['BillID'] 	    = $BillID;
											$data['userFullName']   = $userFullName;
											$data['userNIS']	    = $userNIS;
											$data['userPicture']    = $userPicture;
											$data['PageTitle'] 		= $this->_getTitle() . ' | Pembayaran Tagihan Siswa';
											$data['AdminCost']  	= $this->_getAdminCost();
											$data['appData']   		= $this->M_Main->_getApps();
											$data['countNotif'] 	= $this->M_Main->_countNotif($studentID, $paymentID);
											$data['billData']  		= $getBill;

											$this->load->view('Member/page_bayar_tagihan_1', $data);
										} else {

											if ($paymentStatus == 'Dibatalkan') {

												$data['BillID'] 		= $BillID;
												$data['userFullName']   = $userFullName;
												$data['userNIS']	    = $userNIS;
												$data['userPicture']    = $userPicture;
												$data['PageTitle'] 		= $this->_getTitle() . ' | Pembayaran Tagihan Siswa';
												$data['AdminCost']  	= $this->_getAdminCost();
												$data['appData']   		= $this->M_Main->_getApps();
												$data['countNotif'] 	= $this->M_Main->_countNotif($studentID, $paymentID);
												$data['billData']  		= $getBill;

												$this->load->view('Member/page_bayar_tagihan_1', $data);
											} elseif ($paymentStatus == 'Menunggu Pembayaran' or $paymentStatus == 'Menunggu Konfirmasi' or $paymentStatus == 'Lunas') {

												redirect('invoice/' . $invoiceNumber . '/detail');
											}
										}
									} else {

										$data['BillID'] 		= $BillID;
										$data['userFullName']   = $userFullName;
										$data['userNIS']	    = $userNIS;
										$data['userPicture']    = $userPicture;
										$data['PageTitle'] 		= $this->_getTitle() . ' | Pembayaran Tagihan Siswa';
										$data['AdminCost']  	= $this->_getAdminCost();
										$data['appData']   		= $this->M_Main->_getApps();
										$data['countNotif'] 	= $this->M_Main->_countNotif($studentID, $paymentID);
										$data['billData']  		= $getBill;

										$this->load->view('Member/page_bayar_tagihan_1', $data);
									}
								} else {

									redirect('tagihan/detail/' . $Var);
								}
							} else {

								redirect('tagihan');
							}
						} else {

							redirect('tagihan');
						}
					} else {

						redirect('tagihan');
					}
				}
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function pageMBillPay()
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			$userID       = $this->session->userdata('userID');
			$userNIS      = $this->session->userdata('userNIS');
			$userName     = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');
			$userPicture  = $this->session->userdata('userPicture');
			$paymentID    = $this->session->userdata('userPaymentID');

			if (!$this->M_Auth->checkLoginSession($userID, $userName)) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($this->_getSystem('mode_pemeliharaan') == 1) {

					$this->load->view('Auth/Maintenance');
				} else {

					if (!empty($_POST['BillID'])) {

						$studentID = $this->_getStudentId($paymentID);
						$BillID    = $_POST['BillID'];

						$getStudent = $this->M_Main->_specific('tbl_data_siswa', array('nama_siswa', 'nama_kelas', 'jurusan', 'tahun_ajaran'), array('id_siswa' => $studentID), 1);

						if ($getStudent->num_rows() == 1) {

							$getBill = $this->M_Main->_specificInWithParams('tbl_data_tagihan', 'id_tagihan', $BillID, array('id_siswa' => $studentID, 'status_tagihan' => 'Belum Lunas'), array('id_tagihan', 'bulan', 'tahun', 'periode', 'sisa_tagihan'));

							if ($getBill->num_rows() >= 1) {

								$data['userFullName'] = $userFullName;
								$data['userNIS']	  = $userNIS;
								$data['userPicture']  = $userPicture;
								$data['AdminCost']	  = $this->_getAdminCost();
								$data['PageTitle'] 	  = $this->_getTitle() . ' | Pembayaran Tagihan Siswa';
								$data['appData']   	  = $this->M_Main->_getApps();
								$data['countNotif']   = $this->M_Main->_countNotif($studentID, $paymentID);
								$data['billData'] 	  = $getBill;
								$data['GetDataSiswa'] = $getStudent;

								$this->load->view('Member/page_bayar_tagihan_2', $data);
							} else {

								redirect('tagihan/ganda');
							}
						} else {

							redirect('tagihan/ganda');
						}
					}
				}
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function doSBillPay($Var)
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			$userID    = $this->session->userdata('userID');
			$userName  = $this->session->userdata('userName');
			$userEmail = $this->session->userdata('userEmail');
			$userPhone = $this->session->userdata('userPhone');
			$userFullName = $this->session->userdata('userFullName');

			if (!$this->M_Auth->checkLoginSession($userID, $userName)) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($this->_getSystem('pembayaran_mandiri') == 1) {

					$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
					$this->form_validation->set_rules('v_PaymentTotal', '', 'trim|numeric|required|min_length[4]|max_length[12]');

					if ($this->form_validation->run() == TRUE) {

						$dateTime 	  = date('Y-m-d H:i:s');
						$paymentID    = $this->session->userdata('userPaymentID');
						$BillID       = $this->security->xss_clean($this->input->post('form_1', TRUE));
						$paymentTotal = $this->security->xss_clean($this->input->post('v_PaymentTotal', TRUE));
						$studentID 	  = $this->_getStudentId($paymentID);
						$AdminCost    = $this->_getAdminCost();
						$newBillID 	  = encryptor('decrypt', $BillID);

						$Fields = array(
							'kode_tagihan',
							'kode_kelas',
							'nis',
							'nama_siswa',
							'nama_kelas',
							'jurusan',
							'tahun_ajaran',
							'bulan',
							'tahun',
							'sisa_tagihan',
							'status_tagihan',
							'pembayaran_1'
						);

						$getBill = $this->M_Main->_specific('tbl_data_tagihan', $Fields, array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID, 'id_tagihan' => $newBillID), 1);

						if ($getBill->num_rows() == 1) {

							foreach ($getBill->result() as $value) {

								$BillCode  = $value->kode_tagihan;
								$studentNIS   = $value->nis;
								$studentName  = $value->nama_siswa;
								$ClassName	  = $value->nama_kelas;
								$ClassMajor	  = $value->jurusan;
								$ClassYear	  = $value->tahun_ajaran;
								$ClassCode    = $value->kode_kelas;
								$BillCost 	  = $value->sisa_tagihan;
								$MonthYear    = $value->bulan . ' ' . $value->tahun;
								$BillStatus   = $value->status_tagihan;
								$paymentHis1  = $value->pembayaran_1;
							}

							if ($BillStatus == 'Belum Lunas') {

								$newBillCost = $BillCost + $AdminCost;

								if ($paymentTotal == $newBillCost) {

									$newInvoiceNumber = $this->_createInvoceNumber();
									$newPaymentCode   = $this->_createPaymentCode();

									if ($paymentHis1 == 0 or $paymentHis1 == NULL) {

										$paymentType = 'Bayar Lunas';
									} else {

										$paymentType = 'Cicilan';
									}

									$arrPayments = array(
										'id_siswa'				=> $studentID,
										'id_pembayaran' 		=> $paymentID,
										'nis'				    => $studentNIS,
										'nama_siswa' 			=> $studentName,
										'nama_kelas'			=> $ClassName,
										'jurusan'				=> $ClassMajor,
										'tahun_ajaran'			=> $ClassYear,
										'kode_kelas' 			=> $ClassCode,
										'id_tagihan' 			=> $newBillID,
										'kode_tagihan' 			=> $BillCode,
										'biaya_admin'			=> $AdminCost,
										'pembayaran_tagihan'	=> "\r - " . $MonthYear . "\r",
										'nomor_invoice' 		=> $newInvoiceNumber,
										'kode_pembayaran' 		=> $newPaymentCode,
										'nama_penyetor' 		=> $studentName,
										'status_penyetor' 		=> 'Siswa/i',
										'total_pembayaran' 		=> $newBillCost,
										'tipe_pembayaran' 		=> $paymentType,
										'metode_pembayaran' 	=> 'Non-Tunai',
										'waktu_terbit_invoice'  => $dateTime,
										'status' 				=> 'Menunggu Pembayaran',
										'sistem_pembayaran' 	=> 's_pay',
										'created_at' 			=> $dateTime
									);

									$arrBills = array(
										'invoice_pembayaran' => $newInvoiceNumber,
										'kode_pembayaran'	 => $newPaymentCode,
										'updated_at'		 => $dateTime
									);

									$inputPaymens = $this->M_Main->_add('tbl_data_pembayaran', $arrPayments);

									if ($inputPaymens == TRUE) {

										$this->cache->delete('_countPayments');

										$updateBills = $this->M_Main->_update('tbl_data_tagihan', $arrBills, array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID, 'id_tagihan' => $newBillID));

										if ($updateBills == TRUE) {

											if ($this->_getSystem('pembayaran_otomatis') == 1) {

												if (!empty(config_item('midtrans.merchantID')) and !empty(config_item('midtrans.clientKey')) and !empty(config_item('midtrans.serverKey'))) {

													$this->load->config('midtrans');

													require_once APPPATH . 'libraries/Midtrans.php';

													\Midtrans\Config::$serverKey = config_item('midtrans.serverKey');
													\Midtrans\Config::$isProduction = config_item('midtrans.isProduction');
													\Midtrans\Config::$isSanitized = true;
													\Midtrans\Config::$is3ds = true;

													$newUserEmail = $userEmail != NULL ? $userEmail : 'user@example.com';

													$arrParams = array(
														'transaction_details' => array(
															'order_id' => $newInvoiceNumber,
															'gross_amount' => $BillCost
														),
														'customer_details' => array(
															'first_name' => $studentName,
															'last_name' => '',
															'email' => $newUserEmail,
															'phone' => $userPhone
														)
													);

													$snap_token = \Midtrans\Snap::getSnapToken($arrParams);

													$arrSnaps = array(
														'nomor_invoice' => $newInvoiceNumber,
														'snap_token' 	=> $snap_token,
														'status'	 	=> 'pending',
														'created_at' 	=> $dateTime
													);

													$this->M_Main->_add('tbl_data_token', $arrSnaps);
												}
											}

											$this->_createNotifApp('invoice_detail', $studentID, $paymentID, $newInvoiceNumber);

											$this->_createNotifEmail('invoice_detail', $paymentID, $newInvoiceNumber, $BillCost);

											$Logs = array(
												'id' => "Kode [$newInvoiceNumber]",
												'nama_akun' => $userName,
												'nama_lengkap' => $userFullName,
												'keterangan' => 'Berhasil menerbitkan invoice pembayaran',
												'waktu' => $dateTime,
												'ip_address' => $this->input->ip_address(),
												'status' => 'Berhasil'
											);

											$this->M_Main->_add('tbl_data_log', $Logs);

											$this->session->set_flashdata('pesan_sukses', 'Invoice pembayaran berhasil dibuat');
											redirect('invoice/' . $newInvoiceNumber . '/detail');
										} else {

											$this->session->set_flashdata('pesan_gagal', 'Gagal memproses data tagihan');
											redirect('tagihan/bayar/' . $Var);
										}
									} else {

										$this->session->set_flashdata('pesan_gagal', 'Gagal memproses data pembayaran tagihan');
										redirect('tagihan/bayar/' . $Var);
									}
								} else {

									$this->session->set_flashdata('pesan_gagal', 'Pembayaran tidak valid, silahkan dicoba kembali');
									redirect('tagihan/bayar/' . $Var);
								}
							} else {

								$this->session->set_flashdata('pesan_gagal', 'Pembayaran tidak valid, tagihan sudah berstatus lunas');
								redirect('tagihan/detail/' . $newBillID);
							}
						} else {

							$this->session->set_flashdata('pesan_gagal', 'Terjadi kesalahan, proses pembayaran tagihan gagal');
							redirect('tagihan/bayar/' . $Var);
						}
					} else {

						$this->session->set_flashdata('pesan_gagal', 'Terjadi kesalahan, silahkan dicoba kembali');
						redirect('tagihan/bayar/' . $Var);
					}
				} else {

					redirect('tagihan/detail/' . $Var);
				}
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function doMBillPay()
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			$userID       = $this->session->userdata('userID');
			$userName     = $this->session->userdata('userName');
			$userEmail    = $this->session->userdata('userEmail');
			$userPhone    = $this->session->userdata('userPhone');
			$paymentID 	  = $this->session->userdata('userPaymentID');
			$userFullName = $this->session->userdata('userFullName');

			if (!$this->M_Auth->checkLoginSession($userID, $userName)) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($this->_getSystem('pembayaran_mandiri') == 1) {

					$this->form_validation->set_rules('v_PaymentTotal', 'Total Pembayaran', 'trim|numeric|required|min_length[4]|max_length[12]');

					if ($this->form_validation->run() == TRUE) {

						$studentID 	  = $this->_getStudentId($paymentID);
						$BillID    	  = $_POST['id_tagihan'];
						$paymentTotal = $this->security->xss_clean($this->input->post('v_PaymentTotal', TRUE));
						$dateTime 	  = date('Y-m-d H:i:s');
						$AdminCost    = $this->_getAdminCost();

						$arrPayments = array();

						$Fields = array(
							'id_tagihan',
							'id_siswa',
							'nis',
							'nama_siswa',
							'nama_kelas',
							'jurusan',
							'tahun_ajaran',
							'kode_kelas',
							'bulan_tahun',
							'sisa_tagihan',
							'pembayaran_1'
						);

						$getBill = $this->M_Main->_specificInWithParams('tbl_data_tagihan', 'id_tagihan', $BillID, array('id_siswa' => $studentID, 'status_tagihan' => 'Belum Lunas'), $Fields);

						if ($getBill->num_rows() >= 1) {

							foreach ($getBill->result() as $value) {

								$studentID    = $value->id_siswa;
								$studentNIS   = $value->nis;
								$studentName  = $value->nama_siswa;
								$ClassName	  = $value->nama_kelas;
								$ClassMajor   = $value->jurusan;
								$ClassYear    = $value->tahun_ajaran;
								$ClassCode 	  = $value->kode_kelas;
								$paymentHis1  = $value->pembayaran_1;
								$arrBillID[]  = $value->id_tagihan;
								$MonthYear[]  = $value->bulan_tahun;
								$BillRest[]   = $value->sisa_tagihan;
							}

							$newInvoiceNumber = $this->_createInvoceNumber();
							$newPaymentCode   = $this->_createPaymentCode();

							$BillCost    = array_sum($BillRest);
							$newBillRest = array_sum($BillRest) + $AdminCost;
							$paymentType = ($paymentHis1 == 0 or $paymentHis1 == NULL) ? 'Bayar Lunas' : 'Cicilan';

							if ($paymentTotal == $newBillRest) {

								$arrPayments = array(
									'id_tagihan'		   => implode(", ", $arrBillID),
									'id_siswa'			   => $studentID,
									'id_pembayaran' 	   => $paymentID,
									'nis'				   => $studentNIS,
									'nama_siswa' 		   => $studentName,
									'nama_kelas'		   => $ClassName,
									'jurusan'			   => $ClassMajor,
									'tahun_ajaran'	  	   => $ClassYear,
									'kode_kelas' 		   => $ClassCode,
									'pembayaran_tagihan'   => "\r - " . implode("\r - ", $MonthYear) . "\r",
									'nomor_invoice' 	   => $newInvoiceNumber,
									'kode_pembayaran' 	   => $newPaymentCode,
									'biaya_admin'		   => $AdminCost,
									'nama_penyetor' 	   => $studentName,
									'status_penyetor' 	   => 'Siswa/i',
									'total_pembayaran' 	   => $newBillRest,
									'tipe_pembayaran' 	   => $paymentType,
									'metode_pembayaran'    => 'Non-Tunai',
									'waktu_terbit_invoice' => $dateTime,
									'status' 			   => 'Menunggu Pembayaran',
									'sistem_pembayaran'    => 'm_pay',
									'created_at' 		   => $dateTime
								);

								$arrBills = array(
									'invoice_pembayaran' => $newInvoiceNumber,
									'kode_pembayaran'	 => $newPaymentCode,
									'updated_at'		 => $dateTime
								);

								$updateBills = $this->M_Main->_updates('tbl_data_tagihan', $arrBills, 'id_tagihan', $BillID);

								if ($updateBills == TRUE) {

									$inputPaymens = $this->M_Main->_add('tbl_data_pembayaran', $arrPayments);

									if ($inputPaymens == TRUE) {

										if ($this->_getSystem('pembayaran_otomatis') == 1) {

											if (!empty(config_item('midtrans.merchantID')) and !empty(config_item('midtrans.clientKey')) and !empty(config_item('midtrans.serverKey'))) {

												$this->load->config('midtrans');

												require_once APPPATH . 'libraries/Midtrans.php';

												\Midtrans\Config::$serverKey = config_item('midtrans.serverKey');
												\Midtrans\Config::$isProduction = config_item('midtrans.isProduction');
												\Midtrans\Config::$isSanitized = true;
												\Midtrans\Config::$is3ds = true;

												$arrParams = array(
													'transaction_details' => array(
														'order_id' => $newInvoiceNumber,
														'gross_amount' => $BillCost
													),
													'customer_details' => array(
														'first_name' => $studentName,
														'last_name' => '',
														'email' => $userEmail,
														'phone' => $userPhone
													)
												);

												$snap_token = \Midtrans\Snap::getSnapToken($arrParams);

												$arrSnaps = array(
													'nomor_invoice' => $newInvoiceNumber,
													'snap_token' 	=> $snap_token,
													'status'	 	=> 'pending',
													'created_at' 	=> $dateTime
												);

												$this->M_Main->_add('tbl_data_token', $arrSnaps);
											}
										}
										
										$this->_createNotifApp('invoice_detail', $studentID, $paymentID, $newInvoiceNumber);

										$this->_createNotifEmail('invoice_detail', $paymentID, $newInvoiceNumber, $BillCost);

										$Logs = array(
											'id' => "Kode [$newInvoiceNumber]",
											'nama_akun' => $userName,
											'nama_lengkap' => $userFullName,
											'keterangan' => 'Berhasil menerbitkan invoice pembayaran',
											'waktu' => $dateTime,
											'ip_address' => $this->input->ip_address(),
											'status' => 'Berhasil'
										);

										$this->M_Main->_add('tbl_data_log', $Logs);

										$this->cache->delete('_countPayments');
										$this->session->set_flashdata('pesan_sukses', 'Invoice pembayaran berhasil diterbikan');
										redirect('invoice/' . $newInvoiceNumber . '/detail');
									} else {

										$this->session->set_flashdata('pesan_gagal', 'Terjadi kesalahan ketika memproses pembayaran tagihan');
										redirect('tagihan/ganda');
									}
								} else {

									$this->session->set_flashdata('pesan_gagal', 'Terjadi kesalahan ketika memproses pembayaran tagihan');
									redirect('tagihan/ganda');
								}
							} else {

								$this->session->set_flashdata('pesan_gagal', 'Pembayaran tidak valid, silahkan dicoba kembali');
								redirect('tagihan/ganda');
							}
						} else {

							$this->session->set_flashdata('pesan_gagal', 'Terjadi kesalahan ketika memproses pembayaran tagihan');
							redirect('tagihan/ganda');
						}
					} else {

						$this->pageMBillPay();
					}
				} else {

					redirect('tagihan');
				}
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function pagePaymentList()
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			if ($this->_getSystem('mode_pemeliharaan') == 1) {

				$this->load->view('Auth/Maintenance');
			} else {

				$orderID = $this->input->get('order_id');
              
              	if ($orderID) {
                  
                	redirect("invoice/$orderID/detail");
                }

				$userNIS      = $this->session->userdata('userNIS');
				$userFullName = $this->session->userdata('userFullName');
				$userPicture  = $this->session->userdata('userPicture');
				$paymentID    = $this->session->userdata('userPaymentID');
				$studentID 	  = $this->_getStudentId($paymentID);
				$Fields 	  = array('id_data', 'nomor_invoice', 'nama_siswa', 'pembayaran_tagihan', 'total_pembayaran', 'waktu_terbit_invoice', 'status', 'sistem_pembayaran');
				$Params 	  = array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID, 'metode_pembayaran' => 'Non-Tunai');

				$data['userFullName'] = $userFullName;
				$data['userNIS']	  = $userNIS;
				$data['userPicture']  = $userPicture;
				$data['PageTitle'] 	  = $this->_getTitle() . ' | Invoice Pembayaran';
				$data['appData']   	  = $this->M_Main->_getApps();
				$data['countNotif']   = $this->M_Main->_countNotif($studentID, $paymentID);
				$data['paymenData']   = $this->M_Main->_specific('tbl_data_pembayaran', $Fields, $Params);

				$this->load->view('Member/page_daftar_pembayaran', $data);
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function pagePaymentDetail($Var)
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			if ($this->_getSystem('mode_pemeliharaan') == 1) {

				$this->load->view('Auth/Maintenance');
			} else {

				$userNIS      = $this->session->userdata('userNIS');
				$userFullName = $this->session->userdata('userFullName');
				$userPicture  = $this->session->userdata('userPicture');
				$userEmail    = $this->session->userdata('userEmail');
				$userPhone    = $this->session->userdata('userPhone');
				$paymentID    = $this->session->userdata('userPaymentID');
				$studentID 	  = $this->_getStudentId($paymentID);

				$getStudent = $this->M_Main->_specific('tbl_data_siswa', array('nama_siswa', 'nama_kelas', 'jurusan', 'tahun_ajaran'), array('id_siswa' => $studentID), 1);

				if ($getStudent->num_rows() == 1) {

					$invoiceNumber = $this->security->xss_clean($Var);

					$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', '*', array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID, 'nomor_invoice' => $invoiceNumber), 1);

					if ($getPayment->num_rows() >= 1) {

						$this->load->config('midtrans');

						foreach ($getPayment->result() as $value) {

							$BillID        = $value->id_tagihan;
							$studentName   = $value->nama_siswa;
							$paymentSystem = $value->sistem_pembayaran;
							$paymentStatus = $value->status;
							$paymentTotal  = $value->total_pembayaran;
						}

						if (strlen($invoiceNumber) == 7) {

							$invoiceDigit = substr($invoiceNumber, 4);
						} elseif (strlen($invoiceNumber) > 7) {

							$invoiceDigit = substr($invoiceNumber, 6);
						}

						if ($this->_getSystem('pembayaran_otomatis') == 1) {

							$getSnapToken = $this->M_Main->_specific('tbl_data_token', 'snap_token', array('nomor_invoice' => $invoiceNumber), 1);

							if ($getSnapToken->num_rows() == 1) {

								foreach ($getSnapToken->result() as $value) {

									$SnapToken = $value->snap_token;
								}
							} else {

								if (!empty(config_item('midtrans.merchantID')) and !empty(config_item('midtrans.clientKey')) and !empty(config_item('midtrans.serverKey'))) {

									require_once APPPATH . 'libraries/Midtrans.php';

									\Midtrans\Config::$serverKey = config_item('midtrans.serverKey');
									\Midtrans\Config::$isProduction = config_item('midtrans.isProduction');
									\Midtrans\Config::$isSanitized = true;
									\Midtrans\Config::$is3ds = true;

									$arrParams = array(
										'transaction_details' => array(
											'order_id' => $invoiceNumber,
											'gross_amount' => $paymentTotal
										),
										'customer_details' => array(
											'first_name' => $studentName,
											'last_name' => '',
											'email' => $userEmail,
											'phone' => $userPhone
										)
									);

									$SnapToken = \Midtrans\Snap::getSnapToken($arrParams);

									$arrSnaps = array(
										'nomor_invoice' => $invoiceNumber,
										'snap_token' 	=> $SnapToken,
										'status'	 	=> 'pending',
										'created_at' 	=> date('Y-m-d H:i:s')
									);

									$this->M_Main->_add('tbl_data_token', $arrSnaps);
								
								} else {

									$SnapToken = NULL;
								}
							}
						} else {

							$SnapToken = NULL;
						}

						if ($paymentSystem == 's_pay') {

							$data['userFullName']   = $userFullName;
							$data['userNIS']	    = $userNIS;
							$data['userPicture']    = $userPicture;
							$data['Function']	    = $this;
							$data['PageTitle'] 	    = $this->_getTitle() . ' | Detail Invoice Pembayaran';
							$data['appData']   	    = $this->M_Main->_getApps();
							$data['countNotif']     = $this->M_Main->_countNotif($studentID, $paymentID);
							$data['paymenData']     = $getPayment;
							$data['InvoiceDigit']   = $invoiceDigit;
							$data['PaymentStatus']  = $paymentStatus;
							$data['SnapToken']	    = $SnapToken;
							$data['billData']       = $this->M_Main->_specific('tbl_data_tagihan', array('id_tagihan', 'bulan', 'tahun', 'bulan_tahun', 'periode', 'sisa_tagihan', 'status_tagihan'), array('id_pembayaran' => $paymentID, 'id_tagihan' => $BillID), 1);
							$data['bankData']  	    = $this->M_Main->_specific('tbl_data_bank', array('nama_bank', 'nama_pemilik', 'nomor_rekening', 'nama_kcp', 'logo_bank'), array('status' => 1));
							$data['allowPay']       = $this->_getSystem('pembayaran_mandiri');
							$data['paymentAuto']    = $this->_getSystem('pembayaran_otomatis');
							$data['clientKey']	    = config_item('midtrans.clientKey');
							$data['snapURL']	    = config_item('midtrans.snapURL');

							$this->load->view('Member/page_detail_pembayaran_1', $data);
						} elseif ($paymentSystem == 'm_pay') {

							$data['userFullName']  = $userFullName;
							$data['userNIS']	   = $userNIS;
							$data['userPicture']   = $userPicture;
							$data['Function']	   = $this;
							$data['PageTitle'] 	   = $this->_getTitle() . ' | Detail Invoice Pembayaran';
							$data['appData']   	   = $this->M_Main->_getApps();
							$data['countNotif']    = $this->M_Main->_countNotif($studentID, $paymentID);
							$data['studentData']   = $getStudent;
							$data['paymenData']    = $getPayment;
							$data['InvoiceDigit']  = $invoiceDigit;
							$data['PaymentStatus'] = $paymentStatus;
							$data['SnapToken']	   = $SnapToken;
							$data['billData']      = $this->M_Main->_specificIn('tbl_data_tagihan', 'id_tagihan', $BillID, array('id_tagihan', 'bulan', 'tahun', 'periode', 'total_biaya', 'sisa_tagihan', 'status_tagihan'), NULL, FALSE);
							$data['bankData']  	   = $this->M_Main->_specific('tbl_data_bank', array('nama_bank', 'nama_pemilik', 'nomor_rekening', 'nama_kcp', 'logo_bank'), array('status' => 1));
							$data['allowPay']      = $this->_getSystem('pembayaran_mandiri');
							$data['paymentAuto']   = $this->_getSystem('pembayaran_otomatis');
							$data['clientKey']	   = config_item('midtrans.clientKey');
							$data['snapURL']	   = config_item('midtrans.snapURL');

							$this->load->view('Member/page_detail_pembayaran_2', $data);
						} else {

							redirect('invoice');
						}
					} else {

						redirect('invoice');
					}
				} else {

					redirect('tagihan');
				}
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function pagePaymentConfirm($Var)
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			if ($this->_getSystem('mode_pemeliharaan') == 1) {

				$this->load->view('Auth/Maintenance');
			} else {

				if ($this->_getSystem('pembayaran_mandiri') == 1) {

					$userNIS      = $this->session->userdata('userNIS');
					$userFullName = $this->session->userdata('userFullName');
					$userPicture  = $this->session->userdata('userPicture');
					$paymentID    = $this->session->userdata('userPaymentID');
					$studentID 	  = $this->_getStudentId($paymentID);

					if ($studentID != FALSE) {

						$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', array('id_data', 'id_tagihan', 'status', 'sistem_pembayaran'), array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID, 'nomor_invoice' => $Var), 1);

						if ($getPayment->num_rows() == 1) {

							foreach ($getPayment->result() as $value) {

								$BillID        = $value->id_tagihan;
								$paymentStatus = $value->status;
								$paymentSystem = $value->sistem_pembayaran;
							}

							if ($paymentStatus == 'Menunggu Pembayaran') {

								if ($paymentSystem == 's_pay') {

									$getBill = $this->M_Main->_specific('tbl_data_tagihan', 'status_tagihan', array('id_siswa' => $studentID, 'id_tagihan' => $BillID), 1);

									if ($getBill->num_rows() == 1) {

										foreach ($getBill->result() as $value) {

											$BillStatus = $value->status_tagihan;
										}

										if ($BillStatus == 'Belum Lunas') {

											$data['userFullName']  = $userFullName;
											$data['userNIS']	   = $userNIS;
											$data['userPicture']   = $userPicture;
											$data['InvoiceNumber'] = $Var;
											$data['PageTitle'] 	   = $this->_getTitle() . ' | Konfirmasi Pembayaran';
											$data['appData']   	   = $this->M_Main->_getApps();
											$data['countNotif']    = $this->M_Main->_countNotif($studentID, $paymentID);
											$data['paymenData']    = $getPayment;
											$data['bankData']  	   = $this->M_Main->_specific('tbl_data_bank', array('nama_bank', 'nama_pemilik', 'nomor_rekening', 'nama_kcp', 'logo_bank'), array('status' => 1));

											$this->load->view('Member/page_konfirmasi_pembayaran_1', $data);
										} else {

											redirect('invoice/' . $Var . '/detail');
										}
									} else {

										redirect('invoice/' . $Var . '/detail');
									}
								} elseif ($paymentSystem == 'm_pay') {

									$getBill = $this->M_Main->_specificIn('tbl_data_tagihan', 'id_tagihan', $BillID, 'status_tagihan', NULL, FALSE);

									if ($getBill->num_rows() >= 1) {

										foreach ($getBill->result() as $value) {

											$BillStatus[] = $value->status_tagihan;
										}

										if (in_array('Lunas', $BillStatus)) {

											redirect('invoicea/' . $Var . '/detail');
										} else {

											$data['userFullName']  = $userFullName;
											$data['userNIS']	   = $userNIS;
											$data['userPicture']   = $userPicture;
											$data['InvoiceNumber'] = $Var;
											$data['PageTitle'] 	   = $this->_getTitle() . ' | Konfirmasi Pembayaran';
											$data['appData']   	   = $this->M_Main->_getApps();
											$data['countNotif']    = $this->M_Main->_countNotif($studentID, $paymentID);
											$data['paymenData']    = $getPayment;
											$data['bankData']  	   = $this->M_Main->_specific('tbl_data_bank', array('nama_bank', 'nama_pemilik', 'nomor_rekening', 'nama_kcp', 'logo_bank'), array('status' => 1));

											$this->load->view('Member/page_konfirmasi_pembayaran_2', $data);
										}
									} else {

										redirect('invoice/' . $Var . '/detail');
									}
								} else {

									redirect('invoice/' . $Var . '/detail');
								}
							} else {

								redirect('invoice/' . $Var . '/detail');
							}
						} else {

							redirect('invoice');
						}
					} else {

						redirect('invoice/' . $Var . '/detail');
					}
				} else {

					redirect('invoice/' . $Var . '/detail');
				}
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function doPaymentConfirm($Var)
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			$userID   = $this->session->userdata('userID');
			$userName = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');

			if (!$this->M_Auth->checkLoginSession($userID, $userName)) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
				$this->form_validation->set_rules('v_BankName', 'Pilihan Bank Pembayaran', 'required');
				$this->form_validation->set_rules('v_Notes', 'v_Notes', 'max_length[50]');

				if ($this->form_validation->run() == TRUE) {

					$dateTime	   = date('Y-m-d H:i:s');
					$paymentDataID = $this->security->xss_clean($this->input->post('form_1', TRUE));
					$paymentBank   = $this->security->xss_clean($this->input->post('v_BankName', TRUE));
					$Notes 		   = $this->security->xss_clean($this->input->post('v_Notes', TRUE));
					$paymentID     = $this->session->userdata('userPaymentID');
					$studentID 	   = $this->_getStudentId($paymentID);

					if ($studentID != FALSE) {

						$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', array('nomor_invoice', 'status'), array('id_data' => encryptor('decrypt', $paymentDataID), 'id_siswa' => $studentID), 1);

						if ($getPayment->num_rows() == 1) {

							foreach ($getPayment->result() as $value) {

								$invoiceNumber = $value->nomor_invoice;
								$paymentStatus = $value->status;
							}

							if ($paymentStatus == 'Menunggu Pembayaran') {

								$fileName 				 = $invoiceNumber . '-' . md5(date('Y-m-d H:i:s'));
								$config['file_name']	 = $fileName;
								$config['upload_path']   = config_item('member_media_files') . 'images/payment/';
								$config['allowed_types'] = 'jpg|jpeg|png';
								$config['max_size']      = 2048;
								$config['overwrite']	 = false;

								$this->load->library('upload', $config);

								if ($this->upload->do_upload('v_PaymentFile')) {

									$fileName = $config['file_name'] . $this->upload->data('file_ext');

									$arrPayments = array(
										'pilihan_pembayaran' => $paymentBank,
										'tanggal_pembayaran' => date('Y-m-d'),
										'bulan_pembayaran'   => date('Y-m'),
										'tahun_pembayaran'   => date('Y'),
										'waktu_pembayaran' 	 => $dateTime,
										'bukti_pembayaran'	 => $fileName,
										'status'			 => 'Menunggu Konfirmasi',
										'catatan'			 => $Notes,
										'updated_at'		 => $dateTime
									);

									$updatePaymens = $this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('id_data' => encryptor('decrypt', $paymentDataID), 'id_siswa' => $studentID));

									if ($updatePaymens == TRUE) {

										$Logs = array(
											'id' => "Kode [$fileName]",
											'nama_akun' => $userName,
											'nama_lengkap' => $userFullName,
											'keterangan' => 'Mengupload file bukti pembayaran invoice #' . $invoiceNumber,
											'waktu' => $dateTime,
											'ip_address' => $this->input->ip_address(),
											'status' => 'Berhasil'
										);

										$this->M_Main->_add('tbl_data_log', $Logs);

										$this->cache->delete('_countPayments');
										$this->session->set_flashdata('pesan_sukses', 'Bukti pembayaran Anda berhasil diupload');
										redirect('invoice/' . $invoiceNumber . '/detail');
									} else {

										$this->session->set_flashdata('pesan_gagal', 'Gagal memproses data pembayaran');
										redirect('invoice/' . $invoiceNumber . '/konfirmasi');
									}
								} else {

									$this->session->set_flashdata('pesan_gagal', $this->upload->display_errors());
									redirect('invoice/' . $invoiceNumber . '/konfirmasi');
								}
							} else {

								redirect('invoice/' . $invoiceNumber . '/detail');
							}
						}
					} else {

						redirect('invoice');
					}
				} else {

					$this->pagePaymentConfirm($Var);
				}
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function pagePrintInvoice($Var)
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			$userID    = $this->session->userdata('userID');
			$userName  = $this->session->userdata('userName');

			if (!$this->M_Auth->checkLoginSession($userID, $userName)) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($this->_getSystem('mode_pemeliharaan') == 1) {

					$this->load->view('Auth/Maintenance');
				} else {

					$invoiceNumber = $this->security->xss_clean($Var);
					$paymentID 	   = $this->session->userdata('userPaymentID');
					$studentID 	   = $this->_getStudentId($paymentID);

					$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', '*', array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID, 'nomor_invoice' => $invoiceNumber), 1);

					if ($getPayment->num_rows() == 1) {

						foreach ($getPayment->result() as $value) {

							$BillID 	   = $value->id_tagihan;
							$paymentStatus = $value->status;
							$paymentSystem = $value->sistem_pembayaran;
						}

						if ($paymentStatus != 'Dibatalkan') {

							$this->load->library('pdf');

							if ($paymentSystem == 's_pay') {

								$getBill = $this->M_Main->_specific('tbl_data_tagihan', array('bulan', 'tahun', 'bulan_tahun', 'periode', 'sisa_tagihan', 'status_tagihan'), array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID, 'id_tagihan' => $BillID), 1);

								if ($getBill->num_rows() == 1) {

									$data['PageTitle'] 	= 'Invoice #' . $Var;
									$data['appData']  	= $this->M_Main->_getApps();
									$data['billData']   = $getBill;
									$data['paymenData'] = $getPayment;

									$html = $this->load->view('Member/page_cetak_pembayaran_1', $data, TRUE);

									$filename = 'Invoice #' . $Var;
									$this->pdf->generate($html, $filename, TRUE, 'A5', 'portrait');
								} else {

									redirect('invoice/' . $Var . '/detail');
								}
							} elseif ($paymentSystem == 'm_pay') {

								$getBill = $this->M_Main->_specificIn('tbl_data_tagihan', 'id_tagihan', $BillID, array('bulan', 'tahun', 'sisa_tagihan'), NULL, FALSE);

								if ($getBill->num_rows() >= 1) {

									foreach ($getBill->result() as $value) {

										$BillStatus[] = $value->status_tagihan;
									}

									$Action = in_array('Lunas', $BillStatus) ? FALSE : TRUE;

									$data['Action']		   = $Action;
									$data['InvoiceNumber'] = $Var;
									$data['PageTitle'] 	   = 'Invoice #' . $Var;
									$data['appData']   	   = $this->M_Main->_getApps();
									$data['billData']      = $getBill;
									$data['paymenData']    = $getPayment;

									$html = $this->load->view('Member/page_cetak_pembayaran_2', $data, TRUE);

									$filename = 'Invoice #' . $Var;
									$this->pdf->generate($html, $filename, TRUE, 'A5', 'portrait');
								} else {

									redirect('invoice/' . $Var . '/detail');
								}
							}
						} else {

							redirect('invoice/' . $Var . '/detail');
						}
					} else {

						redirect('invoice');
					}
				}
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function pageNotification()
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			$userID   = $this->session->userdata('userID');
			$userName = $this->session->userdata('userName');

			if (!$this->M_Auth->checkLoginSession($userID, $userName)) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($this->_getSystem('mode_pemeliharaan') == 1) {

					$this->load->view('Auth/Maintenance');
				} else {

					$userNIS      = $this->session->userdata('userNIS');
					$userFullName = $this->session->userdata('userFullName');
					$userPhone    = $this->session->userdata('userPhone');
					$userEmail    = $this->session->userdata('userEmail');
					$userPicture  = $this->session->userdata('userPicture');
					$paymentID    = $this->session->userdata('userPaymentID');
					$studentID 	  = $this->_getStudentId($paymentID);

					$data['userFullName'] = $userFullName;
					$data['userNIS']	  = $userNIS;
					$data['userName']	  = $userName;
					$data['userPhone']	  = $userPhone;
					$data['userEmail']	  = $userEmail;
					$data['userPicture']  = $userPicture;
					$data['PageTitle'] 	  = $this->_getTitle() . ' | Notifikasi Akun';
					$data['appData']   	  = $this->M_Main->_getApps();
					$data['countNotif']   = $this->M_Main->_countNotif($studentID, $paymentID);
					$data['activeNotif']  = $this->M_Main->_specific('tbl_data_notifikasi', 'id_data', array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID, 'status' => 1))->num_rows();
					$data['notifData']    = $this->M_Main->_specific('tbl_data_notifikasi', array('judul', 'konten', 'status', 'waktu'), array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID), NULL, 'waktu DESC');

					$this->load->view('Member/page_notifikasi', $data);
				}
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function doNotification_RN()
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			$paymentID = $this->session->userdata('userPaymentID');

			$updateAppNotif = $this->M_Main->_update('tbl_data_notifikasi', array('status' => 0), array('id_pembayaran' => $paymentID));

			if ($updateAppNotif == TRUE) {

				redirect('notifikasi');
			} else {

				redirect('notifikasi');
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function doNotification_DN()
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			$paymentID = $this->session->userdata('userPaymentID');

			$deleteAppNotif = $this->M_Main->_delete('tbl_data_notifikasi', array('id_pembayaran' => $paymentID));

			if ($deleteAppNotif == TRUE) {

				redirect('notifikasi');
			} else {

				redirect('notifikasi');
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function pageAccountDetail()
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			$userID   = $this->session->userdata('userID');
			$userName = $this->session->userdata('userName');

			if (!$this->M_Auth->checkLoginSession($userID, $userName)) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				if ($this->_getSystem('mode_pemeliharaan') == 1) {

					$this->load->view('Auth/Maintenance');
				} else {

					$userNIS      = $this->session->userdata('userNIS');
					$userFullName = $this->session->userdata('userFullName');
					$userPhone    = $this->session->userdata('userPhone');
					$userEmail    = $this->session->userdata('userEmail');
					$userPicture  = $this->session->userdata('userPicture');
					$paymentID    = $this->session->userdata('userPaymentID');
					$studentID 	  = $this->_getStudentId($paymentID);
					$Fields		  = array('nama_siswa', 'agama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'nama_kelas', 'jurusan', 'tahun_ajaran');

					$data['userFullName'] = $userFullName;
					$data['userNIS']	  = $userNIS;
					$data['userName']	  = $userName;
					$data['userPhone']	  = $userPhone;
					$data['userEmail']	  = $userEmail;
					$data['userPicture']  = $userPicture;
					$data['PageTitle'] 	  = $this->_getTitle() . ' | Rincian Akun';
					$data['appData']   	  = $this->M_Main->_getApps();
					$data['countNotif']   = $this->M_Main->_countNotif($studentID, $paymentID);
					$data['studentData']  = $this->M_Main->_specific('tbl_data_siswa', $Fields, array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID), 1);

					$this->load->view('Member/page_rincian_akun', $data);
				}
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function pageOption()
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			if ($this->_getSystem('mode_pemeliharaan') == 1) {

				$this->load->view('Auth/Maintenance');
			} else {

				$userNIS      = $this->session->userdata('userNIS');
				$userFullName = $this->session->userdata('userFullName');
				$userPicture  = $this->session->userdata('userPicture');
				$paymentID    = $this->session->userdata('userPaymentID');
				$studentID 	  = $this->_getStudentId($paymentID);

				$data['userFullName'] = $userFullName;
				$data['userNIS']	  = $userNIS;
				$data['userPicture']  = $userPicture;
				$data['PageTitle'] 	  = $this->_getTitle() . ' | Pengaturan Akun';
				$data['AppName']	  = $this->_getAppName();
				$data['appData']   	  = $this->M_Main->_getApps();
				$data['countNotif']   = $this->M_Main->_countNotif($studentID, $paymentID);

				$this->load->view('Member/page_pengaturan_1', $data);
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function pageOptionProfile()
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			if ($this->_getSystem('mode_pemeliharaan') == 1) {

				$this->load->view('Auth/Maintenance');
			} else {

				$userName     = $this->session->userdata('userName');
				$userNIS      = $this->session->userdata('userNIS');
				$userFullName = $this->session->userdata('userFullName');
				$userPicture  = $this->session->userdata('userPicture');
				$userPhone    = $this->session->userdata('userPhone');
				$userEmail    = $this->session->userdata('userEmail');
				$paymentID    = $this->session->userdata('userPaymentID');
				$studentID 	  = $this->_getStudentId($paymentID);

				$data['PaymentID']	  = $paymentID;
				$data['userName'] 	  = $userName;
				$data['userFullName'] = $userFullName;
				$data['userNIS']	  = $userNIS;
				$data['userPicture']  = $userPicture;
				$data['userPhone']    = $userPhone;
				$data['userEmail']    = $userEmail;
				$data['PageTitle'] 	  = $this->_getTitle() . ' | Perbarui Profil Akun';
				$data['AppName']	  = $this->_getAppName();
				$data['appData']   	  = $this->M_Main->_getApps();
				$data['countNotif']   = $this->M_Main->_countNotif($studentID, $paymentID);

				$this->load->view('Member/page_pengaturan_2', $data);
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function pageOptionPassword()
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			if ($this->_getSystem('mode_pemeliharaan') == 1) {

				$this->load->view('Auth/Maintenance');
			} else {

				$userNIS      = $this->session->userdata('userNIS');
				$userName     = $this->session->userdata('userName');
				$userFullName = $this->session->userdata('userFullName');
				$userPicture  = $this->session->userdata('userPicture');
				$paymentID    = $this->session->userdata('userPaymentID');
				$studentID 	  = $this->_getStudentId($paymentID);

				$data['PaymentID']	  = $paymentID;
				$data['userName'] 	  = $userName;
				$data['userFullName'] = $userFullName;
				$data['userNIS']	  = $userNIS;
				$data['userPicture']  = $userPicture;
				$data['PageTitle'] 	  = $this->_getTitle() . ' | Perbarui Kata Sandi Login';
				$data['AppName']	  = $this->_getAppName();
				$data['appData']   	  = $this->M_Main->_getApps();
				$data['countNotif']   = $this->M_Main->_countNotif($studentID, $paymentID);

				$this->load->view('Member/page_pengaturan_3', $data);
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function doOptionProfile()
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			$userID   = $this->session->userdata('userID');
			$userName = $this->session->userdata('userName');

			if (!$this->M_Auth->checkLoginSession($userID, $userName)) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$this->form_validation->set_rules('form_1', '', 'trim|min_length[16]|max_length[64]');
				$this->form_validation->set_rules('v_userFullName', 'Nama Lengkap', 'trim|min_length[3]|max_length[32]');
				$this->form_validation->set_rules('v_UserPhone', 'No. Handphone', 'trim|min_length[6]|max_length[16]');
				$this->form_validation->set_rules('v_UserEmail', 'Alamat Email', 'trim|valid_email|min_length[3]|max_length[35]');

				if ($this->form_validation->run() == TRUE) {

					$dateTime  	  = date('Y-m-d H:i:s');
					$paymentID 	  = encryptor('decrypt', $this->security->xss_clean($this->input->post('form_1', TRUE)));
					$UserPhone 	  = $this->security->xss_clean($this->input->post('v_UserPhone', TRUE));
					$UserEmail 	  = $this->security->xss_clean($this->input->post('v_UserEmail', TRUE));
					$userFullName = $this->security->xss_clean($this->input->post('v_userFullName', TRUE));
					$studentID 	  = $this->_getStudentId($paymentID);

					$getUser = $this->M_Main->_specific('tbl_data_pengguna', 'foto_profil', array('id_pengguna' => $userID, 'id_pembayaran' => $paymentID, 'level' => 'Member'), 1);

					if ($getUser->num_rows() == 1) {

						if (!empty($_FILES['v_UserPicture']['name'])) {

							foreach ($getUser->result() as $value) {

								$userPicture  = $value->foto_profil;
							}

							$config['file_name']	 = $userName . '-' . md5(date('Y-m-d H:i:s'));
							$config['upload_path']   = 'media/upload/member/images/';
							$config['allowed_types'] = 'jpg|jpeg|png';
							$config['max_size']      = 500;

							$this->load->library('upload', $config);

							if ($this->upload->do_upload('v_UserPicture')) {

								$UserPicture  = $config['file_name'] . $this->upload->data('file_ext');

								$config2['image_library']  = 'gd2';
								$config2['source_image']   = 'media/upload/member/images/' . $UserPicture;
								$config2['create_thumb']   = TRUE;
								$config2['maintain_ratio'] = FALSE;
								$config2['width']          = 720;
								$config2['height']         = 720;

								$this->load->library('image_lib', $config2);

								$this->image_lib->resize();

								$deleteImage  = 'media/upload/member/images/' . $userPicture;
								$deleteImage2 = 'media/upload/member/images/' . $UserPicture;

								$newUserPicture  = $config['file_name'] . '_thumb' . $this->upload->data('file_ext');

								$arrProfiles = array(
									'nama_lengkap'  => $userFullName,
									'nomor_hp'	 	=> $UserPhone,
									'email'		 	=> $UserEmail,
									'foto_profil'	=> $newUserPicture,
									'updated_at'	=> $dateTime
								);

								$updateProfils = $this->M_Main->_update('tbl_data_pengguna', $arrProfiles, array('id_pengguna' => $userID, 'id_pembayaran' => $paymentID, 'level' => 'Member'));

								if ($updateProfils == TRUE) {

									if ($userPicture != 'avatar.jpg') {

										unlink($deleteImage);
									}

									unlink($deleteImage2);

									$arrStudents = array(
										'nomor_hp'		=> $UserPhone,
										'alamat_email'	=> $UserEmail,
										'updated_at'	=> $dateTime
									);

									$this->M_Main->_update('tbl_data_siswa', $arrStudents, array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID));

									$this->M_Auth->checkLoginSession($userID, $userName);

									$Logs = array(
										'id' => "Kode [$userName]",
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil memperbarui detail profil akun',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);

									$this->session->set_flashdata('pesan_sukses', 'Data profil akun anda berhasil diperbarui');
									redirect('pengaturan/profil');
								} else {

									$this->session->set_flashdata('pesan_gagal', 'Gagal memperbarui data profil akun dari database');
									redirect('pengaturan/profil');
								}
							} else {

								$this->session->set_flashdata('pesan_gagal', $this->upload->display_errors());
								redirect('pengaturan/profil');
							}
						} else {

							$arrProfiles = array(
								'nama_lengkap' => $userFullName,
								'nomor_hp'	   => $UserPhone,
								'email'		   => $UserEmail,
								'updated_at'   => $dateTime
							);

							$updateProfils = $this->M_Main->_update('tbl_data_pengguna', $arrProfiles, array('id_pengguna' => $userID, 'id_pembayaran' => $paymentID));

							if ($updateProfils == TRUE) {

								$arrStudents = array(
									'nomor_hp'		=> $UserPhone,
									'alamat_email'	=> $UserEmail,
									'updated_at'	=> $dateTime
								);

								$this->M_Main->_update('tbl_data_siswa', $arrStudents, array('id_siswa' => $studentID, 'id_pembayaran' => $paymentID));

								$this->M_Auth->checkLoginSession($userID, $userName);

								$Logs = array(
									'id' => "Kode [$userName]",
									'nama_akun' => $userName,
									'nama_lengkap' => $userFullName,
									'keterangan' => 'Berhasil memperbarui detail profil akun',
									'waktu' => $dateTime,
									'ip_address' => $this->input->ip_address(),
									'status' => 'Berhasil'
								);

								$this->M_Main->_add('tbl_data_log', $Logs);

								$this->session->set_flashdata('pesan_sukses', 'Data profil akun anda berhasil diperbarui');
								redirect('pengaturan/profil');
							} else {

								$this->session->set_flashdata('pesan_gagal', 'Gagal memperbarui data profil akun dari database');
								redirect('pengaturan/profil');
							}
						}
					} else {

						redirect('beranda');
					}
				} else {

					$this->pageOptionProfile();
				}
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function doOptionPassword()
	{
		if ($this->session->userdata('userLevel') == 'Member') {

			$userID   	  = $this->session->userdata('userID');
			$userName 	  = $this->session->userdata('userName');
			$userFullName = $this->session->userdata('userFullName');

			if (!$this->M_Auth->checkLoginSession($userID, $userName)) {

				$this->session->sess_destroy();
				redirect('login');
			} else {

				$this->form_validation->set_rules('form_1', '', 'trim|required|min_length[16]|max_length[64]');
				$this->form_validation->set_rules('v_UserCrPassword', 'Kata Sandi Saat Ini', 'trim|required|max_length[16]');
				$this->form_validation->set_rules('v_UserNwPassword', 'Kata Sandi Baru', 'trim|required|min_length[8]|max_length[16]');
				$this->form_validation->set_rules('v_UserCfPassword', 'Konfirmasi Kata Sandi Baru', 'trim|required|min_length[8]|max_length[16]|matches[v_UserNwPassword]');

				if ($this->form_validation->run() == TRUE) {

					$dateTime 	 	 = date('Y-m-d H:i:s');
					$paymentID  	 = encryptor('decrypt', $this->security->xss_clean($this->input->post('form_1', TRUE)));
					$UserCrPassword  = $this->security->xss_clean($this->input->post('v_UserCrPassword', TRUE));
					$UserNwPassword  = $this->security->xss_clean($this->input->post('v_UserNwPassword', TRUE));

					if ($UserCrPassword != $UserNwPassword) {

						$getUser = $this->M_Main->_specific('tbl_data_pengguna', 'id_pengguna', array('id_pengguna' => $userID, 'id_pembayaran' => $paymentID, 'level' => 'Member'), 1);

						if ($getUser->num_rows() == 1) {

							$checkPassword = $this->M_Auth->_checkPassword($userName, $UserCrPassword);

							if ($checkPassword == TRUE) {

								$Salt = crypt(bin2hex(random_bytes(16)), config_item('encryption_key'));
								$EncPassword = hash('sha512', md5($userName . $UserNwPassword . $Salt));
								$HashedPassword = password_hash($EncPassword, PASSWORD_BCRYPT);

								$arrProfiles = array(
									'salt'		 => $Salt,
									'password'	 => $HashedPassword,
									'updated_at' => $dateTime
								);

								$updateProfils = $this->M_Main->_update('tbl_data_pengguna', $arrProfiles, array('id_pengguna' => $userID, 'id_pembayaran' => $paymentID));

								if ($updateProfils == TRUE) {

									$Logs = array(
										'id' => "Kode [$userName]",
										'nama_akun' => $userName,
										'nama_lengkap' => $userFullName,
										'keterangan' => 'Berhasil memperbarui kata sandi login',
										'waktu' => $dateTime,
										'ip_address' => $this->input->ip_address(),
										'status' => 'Berhasil'
									);

									$this->M_Main->_add('tbl_data_log', $Logs);

									$this->session->set_flashdata('pesan_sukses', 'Kata sandi login berhasil diperbarui');
									redirect('pengaturan/password');
								} else {

									$this->session->set_flashdata('pesan_gagal', 'Gagal memperbarui kata sandi login');
									redirect('pengaturan/password');
								}
							} else {

								$this->session->set_flashdata('pesan_gagal', 'Kata sandi login saat ini yang dimasukan salah');
								redirect('pengaturan/password');
							}
						} else {

							redirect('beranda');
						}
					} else {

						$this->session->set_flashdata('pesan_gagal', 'Silahkan gunakan kata sandi baru yang tidak sama');
						redirect('pengaturan/password');
					}
				} else {

					$this->pageOptionPassword();
				}
			}
		} else {

			redirect('admin_panel/beranda');
		}
	}

	public function _getAppName()
	{
		$getApp = $this->M_Main->_getApps();

		return $getApp['appName'];
	}

	private function _getTitle()
	{
		$getApp = $this->M_Main->_getApps();

		return $getApp['appJHU'];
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

	private function _getAdminCost()
	{
		$AdminCost = $this->M_Main->_get('tbl_sistem');

		if ($AdminCost->num_rows() == 1) {

			foreach ($AdminCost->result() as $value) {

				$Cost = $value->biaya_admin;
			}
		} else {
			$Cost = 0;
		}

		return $Cost;
	}

	private function _createInvoceNumber()
	{
		$plainText     = substr(str_shuffle('0123456789'), 0, 3);
		$invoiceNumber = date('dm') . $plainText;

		$checkCode = $this->M_Main->_specific('tbl_data_pembayaran', 'nomor_invoice', array('nomor_invoice' => $invoiceNumber), 1)->num_rows();

		if ($checkCode == 0) {

			return $invoiceNumber;
		} else {

			$newInvoiceNumber = $invoiceNumber + date('s');
			$checkCodeAgain   = $this->M_Main->_specific('tbl_data_pembayaran', 'nomor_invoice', array('nomor_invoice' => $newInvoiceNumber), 1)->num_rows();

			if ($checkCodeAgain == 0) {

				return $newInvoiceNumber;
			} else {

				return $newInvoiceNumber + date('s');
			}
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

	private function _getStudentEmail($paymentID)
	{
		$getStudent = $this->M_Main->_specific('tbl_data_siswa', 'alamat_email', array('id_pembayaran' => $paymentID), 1);

		if ($getStudent->num_rows() == 1) {

			foreach ($getStudent->result() as $value) {

				$studentEmail = $value->alamat_email;
			}

			if (!empty($studentEmail)) {

				return $studentEmail;
			} else {

				return FALSE;
			}
		} else {

			return FALSE;
		}
	}

	private function _getStudentId($paymentID)
	{
		$cacheName = '_' . md5($paymentID);

		if ($this->cache->get($cacheName)) {

			$result = $this->cache->get($cacheName);

			return encryptor('decrypt', $result['studentID']);
		} else {

			$getStudent = $this->M_Main->_specific('tbl_data_siswa', 'id_siswa', array('id_pembayaran' => $paymentID), 1);

			foreach ($getStudent->result() as $value) {

				$studentID = $value->id_siswa;
			}

			$result = array(
				'studentID' => encryptor('encrypt', $studentID)
			);

			$this->cache->file->save($cacheName, $result, 3600);

			return $studentID;
		}
	}

	private function _createNotifApp($template, $studentID, $paymentID, $invoiceNumber)
	{
		if ($this->_getSystem('notifikasi_aplikasi') == 1) {

			$studentID = $this->_getStudentId($paymentID);

			if ($template == 'invoice_detail') {

				$invoiceLink = '<a href="' . base_url('invoice') . '/' . $invoiceNumber . '/detail" style="color: #1e87f0">#' . $invoiceNumber . '</a>';

				$arrNotifs = array(
					'id_siswa'   	=> $studentID,
					'id_pembayaran' => $paymentID,
					'kode_data'		=> $invoiceNumber,
					'judul'			=> 'Invoice Pembayaran Tagihan',
					'konten'		=> 'Invoice pembayaran tagihan dengan nomor ' . $invoiceLink . ' berhasil diterbitkan.',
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

				if ($template == 'invoice_detail') {

					$getPayment = $this->M_Main->_specific('tbl_data_pembayaran', array('nama_siswa', 'pembayaran_tagihan', 'metode_pembayaran', 'status', 'sistem_pembayaran'), array('nomor_invoice' => $invoiceNumber), 1);

					if ($getPayment->num_rows() == 1) {

						foreach ($getPayment->result() as $value) {

							$studentName   = $value->nama_siswa;
							$paymentBill   = $value->pembayaran_tagihan;
							$paymentMethod = $value->metode_pembayaran;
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
					$data['paymentStatus'] = $paymentStatus;
					$data['paymentSystem'] = $paymentSystem;
					$data['bankData']  	   = $this->M_Main->_specific('tbl_data_bank', array('nama_bank', 'nama_pemilik', 'nomor_rekening', 'nama_kcp', 'logo_bank'), array('status' => 1));

					$emailSend 	  = TRUE;
					$emailSubject = "Invoice Pembayaran #$invoiceNumber";	
				}

				if ($emailSend == TRUE) {

					$this->load->config('smtp');

					$emailHost     = config_item('smtp_host');
					$emailSender   = config_item('smtp_user');
					$emailPassword = config_item('smtp_pass');
					$emailPort     = config_item('smtp_port');
					$emailName     = config_item('smtp_name');
					$emailTimeout  = config_item('timeout');
					$emailBody 	   = $this->load->view("Member/includes/email/$template", $data, TRUE);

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

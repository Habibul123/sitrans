<?php defined('BASEPATH') or exit('No direct script access allowed');


error_reporting(0);

class Payment extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        require_once APPPATH . 'libraries/Midtrans.php';

        $this->load->config('midtrans');
        $this->load->driver('cache', array('adapter' => 'file'));
    }

    public function index()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {

            \Midtrans\Config::$isProduction = config_item('midtrans.isProduction');
            \Midtrans\Config::$serverKey = config_item('midtrans.serverKey');

            $notif = new \Midtrans\Notification();

            if ($this->_checkSignature($notif) == TRUE) {

                $transStatus = $notif->transaction_status;

                if ($transStatus == 'capture') {

                    if ($notif->payment_type == 'credit_card') {

                        if ($notif->fraud_status == 'challenge') {

                            return $this->_setChallenge($notif);
                        } elseif ($notif->fraud_status == 'accept') {

                            return $this->_setSettlement($notif);
                        } elseif ($notif->fraud_status == 'deny') {

                            return $this->_setAbort($notif, 'deny');
                        }
                    }
                } elseif ($transStatus == 'pending') {

                    return $this->_setPending($notif);
                } elseif ($transStatus == 'settlement') {

                    return $this->_setSettlement($notif);
                } elseif ($transStatus == 'deny') {

                    return $this->_setAbort($notif, 'deny');
                } elseif ($transStatus == 'expire') {

                    return $this->_setAbort($notif, 'expire');
                } elseif ($transStatus == 'cancel') {

                    return $this->_setAbort($notif, 'cancel');
                }
            } else {

                return $this->output->set_status_header(401);
            }
        } else {

            return show_404();
        }
    }

    private function _setPending($notif)
    {
        $dateTime      = date('Y-m-d H:i:s');
        $orderID       = $notif->order_id;
        $transTime     = $notif->transaction_time;
        $transDate     = date('Y-m-d', strtotime($transTime));
        $transMonth    = date('Y-m', strtotime($transTime));
        $transYear     = date('Y', strtotime($transTime));
        $paymentMethod = $notif->payment_type;
        $invoiceNumber = $orderID;

        $fields = array(
            'id_siswa',
            'id_tagihan',
            'kode_pembayaran',
            'status'
        );

        $getPayment = $this->M_Main->_specific('tbl_data_pembayaran', $fields, array('nomor_invoice' => $orderID), 1);

        if ($getPayment->num_rows() == 1) {

            foreach ($getPayment->result() as $value) {

                $studentID     = $value->id_siswa;
                $billID        = $value->id_tagihan;
                $paymentCode   = $value->kode_pembayaran;
                $paymentStatus = $value->status;
            }

            if ($paymentStatus == 'Menunggu Pembayaran') {

                $getBill = $this->M_Main->_specific('tbl_data_tagihan', 'status_tagihan', array('id_tagihan' => $billID, 'id_siswa' => $studentID, 'kode_pembayaran' => $paymentCode), 1);

                if ($getBill->num_rows() == 1) {

                    if ($notif->bank != NULL) {

                        $paymentBank = strtoupper($notif->bank) . ' (' . strtoupper($paymentMethod) . ')';
                    } else {

                        if ($notif->va_numbers != NULL) {

                            $vaNumbers = unserialize(serialize($notif->va_numbers));

                            if ($vaNumbers[0]->bank != NULL) {

                                $paymentBank = strtoupper($vaNumbers[0]->bank) . ' (' . strtoupper($paymentMethod) . ')';
                            } else {

                                $paymentBank = strtoupper($notif->store) . ' (' . strtoupper($paymentMethod) . ')';
                            }
                        } else {

                            $paymentBank = strtoupper($notif->store) . ' (' . strtoupper($paymentMethod) . ')';
                        }
                    }

                    foreach ($getBill->result() as $value) {

                        $billtatus = $value->status_tagihan;
                    }

                    if ($billtatus == 'Belum Lunas') {

                        $arrPayments = array(
                            'pilihan_pembayaran' => $paymentBank,
                            'akun_staff'         => 'sistem',
                            'nama_staff'         => 'Payment Gateway',
                            'updated_at'         => $dateTime
                        );

                        $updatePayments = $this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('nomor_invoice' => $invoiceNumber));

                        if ($updatePayments == TRUE) {

                            $arrSnaps = array(
                                'status' => 'pending',
                                'updated_at' => $dateTime
                            );

                            $this->M_Main->_update('tbl_data_token', $arrSnaps, array('nomor_invoice' => $invoiceNumber));

                            $Logs = array(
                                'id' => "Kode [$orderID]",
                                'nama_akun' => 'sistem',
                                'nama_lengkap' => 'Payment Gateway',
                                'keterangan' => 'Berhasil merubah status pembayaran online',
                                'waktu' => $dateTime,
                                'ip_address' => $this->input->ip_address(),
                                'status' => 'Berhasil'
                            );

                            $this->M_Main->_add('tbl_data_log', $Logs);

                            $this->cache->delete('_countPayments');

                            return $this->output->set_status_header(200);
                        } else {

                            $Logs = array(
                                'id' => "Kode [$orderID]",
                                'nama_akun' => 'sistem',
                                'nama_lengkap' => 'Payment Gateway',
                                'keterangan' => 'Gagal merubah status pembayaran online, dengan alasan tidak dapat memproses data pembayaran',
                                'waktu' => $dateTime,
                                'ip_address' => $this->input->ip_address(),
                                'status' => 'Gagal'
                            );

                            $this->M_Main->_add('tbl_data_log', $Logs);

                            return $this->output->set_status_header(500);
                        }
                    } else {

                        $Logs = array(
                            'id' => "Kode [$orderID]",
                            'nama_akun' => 'sistem',
                            'nama_lengkap' => 'Payment Gateway',
                            'keterangan' => 'Gagal merubah status pembayaran online, dengan alasan data tagihan sudah berstatus lunas',
                            'waktu' => $dateTime,
                            'ip_address' => $this->input->ip_address(),
                            'status' => 'Gagal'
                        );

                        $this->M_Main->_add('tbl_data_log', $Logs);

                        return $this->output->set_status_header(200);
                    }
                } else {

                    $Logs = array(
                        'id' => "Kode [$orderID]",
                        'nama_akun' => 'sistem',
                        'nama_lengkap' => 'Payment Gateway',
                        'keterangan' => 'Gagal merubah status pembayaran online, dengan alasan data tagihan tidak ditemukan',
                        'waktu' => $dateTime,
                        'ip_address' => $this->input->ip_address(),
                        'status' => 'Gagal'
                    );

                    $this->M_Main->_add('tbl_data_log', $Logs);

                    return $this->output->set_status_header(500);
                }
            } else {

                $Logs = array(
                    'id' => "Kode [$orderID]",
                    'nama_akun' => 'sistem',
                    'nama_lengkap' => 'Payment Gateway',
                    'keterangan' => 'Gagal merubah status pembayaran online, dengan alasan invoice sudah berstatus lunas atau dibatalkan',
                    'waktu' => $dateTime,
                    'ip_address' => $this->input->ip_address(),
                    'status' => 'Gagal'
                );

                $this->M_Main->_add('tbl_data_log', $Logs);

                return $this->output->set_status_header(200);
            }
        } else {

            $Logs = array(
                'id' => "Kode [$orderID]",
                'nama_akun' => 'sistem',
                'nama_lengkap' => 'Payment Gateway',
                'keterangan' => 'Gagal merubah status pembayaran online, dengan alasan data invoice tidak ditemukan',
                'waktu' => $dateTime,
                'ip_address' => $this->input->ip_address(),
                'status' => 'Gagal'
            );

            $this->M_Main->_add('tbl_data_log', $Logs);

            return $this->output->set_status_header(500);
        }
    }

    private function _setSettlement($notif)
    {
        $dateTime      = date('Y-m-d H:i:s');
        $orderID       = $notif->order_id;
        $transCode     = $notif->transaction_id;
        $transTime     = $notif->transaction_time;
        $grossAmount   = substr($notif->gross_amount, 0, -3);
        $paymentMethod = $notif->payment_type;
        $transDate     = date('Y-m-d', strtotime($transTime));
        $transMonth    = date('Y-m', strtotime($transTime));
        $transYear     = date('Y', strtotime($transTime));
        $invoiceNumber = $orderID;

        $fields = array(
            'id_siswa',
            'id_pembayaran',
            'id_tagihan',
            'kode_tagihan',
            'kode_pembayaran',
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

        $getPayment = $this->M_Main->_specific('tbl_data_pembayaran', $fields, array('nomor_invoice' => $orderID), 1);

        if ($getPayment->num_rows() == 1) {

            foreach ($getPayment->result() as $value) {

                $studentID       = $value->id_siswa;
                $paymentID       = $value->id_pembayaran;
                $billID          = $value->id_tagihan;
                $billCode        = $value->kode_tagihan;
                $paymentCode     = $value->kode_pembayaran;
                $classCode       = $value->kode_kelas;
                $studentNIS      = $value->nis;
                $studentName     = $value->nama_siswa;
                $className       = $value->nama_kelas;
                $classMajor      = $value->jurusan;
                $classYear       = $value->tahun_ajaran;
                $paymentBill     = $value->pembayaran_tagihan;
                $paymentTotal    = $value->total_pembayaran;
                $paymentType     = $value->tipe_pembayaran;
                $paymentStatus   = $value->status;
                $paymentSystem   = $value->sistem_pembayaran;
            }

            if ($paymentStatus == 'Menunggu Konfirmasi' or $paymentStatus == 'Menunggu Pembayaran') {

                if ($notif->bank != NULL) {

                    $paymentBank = strtoupper($notif->bank) . ' (' . strtoupper($paymentMethod) . ')';
                } else {

                    if ($notif->va_numbers != NULL) {

                        $vaNumbers = unserialize(serialize($notif->va_numbers));

                        if ($vaNumbers[0]->bank != NULL) {

                            $paymentBank = strtoupper($vaNumbers[0]->bank) . ' (' . strtoupper($paymentMethod) . ')';
                        } else {

                            $paymentBank = strtoupper($notif->store) . ' (' . strtoupper($paymentMethod) . ')';
                        }
                    } else {

                        $paymentBank = strtoupper($notif->store) . ' (' . strtoupper($paymentMethod) . ')';
                    }
                }

                if ($paymentSystem == 's_pay') {

                    $getBill = $this->M_Main->_specific('tbl_data_tagihan', array('jumlah_dibayar', 'sisa_tagihan', 'status_tagihan', 'pembayaran_1', 'pembayaran_2', 'pembayaran_3', 'pembayaran_4', 'pembayaran_5', 'pembayaran_6'), array('id_tagihan' => $billID, 'id_siswa' => $studentID, 'kode_pembayaran' => $paymentCode), 1);

                    if ($getBill->num_rows() == 1) {

                        foreach ($getBill->result() as $value) {

                            $billtatus  = $value->status_tagihan;
                            $AmmounPaid  = $value->jumlah_dibayar;
                            $billRest    = $value->sisa_tagihan;
                            $paymentHis1 = $value->pembayaran_1;
                            $paymentHis2 = $value->pembayaran_2;
                            $paymentHis3 = $value->pembayaran_3;
                            $paymentHis4 = $value->pembayaran_4;
                            $paymentHis5 = $value->pembayaran_5;
                            $paymentHis6 = $value->pembayaran_6;
                        }

                        if ($billtatus == 'Belum Lunas') {

                            if ($grossAmount >= $paymentTotal) {

                                $paymentStatus = 'Lunas';
                            } elseif ($grossAmount < $paymentTotal) {

                                $paymentStatus = 'Menunggu Pembayaran';
                            }

                            $arrPayments = array(
                                'status'             => $paymentStatus,
                                'pilihan_pembayaran' => $paymentBank,
                                'waktu_pembayaran'   => $transTime,
                                'tanggal_pembayaran' => $transDate,
                                'bulan_pembayaran'   => $transMonth,
                                'tahun_pembayaran'   => $transYear,
                                'waktu_konfirmasi'   => $transTime,
                                'akun_staff'         => 'sistem',
                                'nama_staff'         => 'Payment Gateway',
                                'updated_at'         => $dateTime
                            );

                            $arrTrans = array(
                                'id_siswa'           => $studentID,
                                'id_pembayaran'      => $paymentID,
                                'id_tagihan'         => $billID,
                                'kode_tagihan'       => $billCode,
                                'kode_pembayaran'    => $paymentCode,
                                'kode_transaksi'     => $transCode,
                                'kode_kelas'         => $classCode,
                                'nis'                => $studentNIS,
                                'nama_siswa'         => $studentName,
                                'nama_kelas'         => $className,
                                'jurusan'            => $classMajor,
                                'tahun_ajaran'       => $classYear,
                                'nomor_invoice'      => $invoiceNumber,
                                'pembayaran_tagihan' => $paymentBill,
                                'total_pembayaran'   => $paymentTotal,
                                'metode_pembayaran'  => 'Non-Tunai',
                                'pilihan_pembayaran' => $paymentBank,
                                'waktu_transaksi'    => $transTime,
                                'tanggal_transaksi'  => $transDate,
                                'status'             => 'Berhasil',
                                'akun_staff'         => 'sistem',
                                'nama_staff'         => 'Payment Gateway',
                                'created_at'         => $dateTime
                            );

                            $billtatus = $paymentTotal == $billRest ? 'Lunas' : 'Belum Lunas';

                            $amountPaid = $paymentTotal + $AmmounPaid;
                            $newBillRest = $billRest - $paymentTotal;

                            if ($paymentHis1 == 0 or $paymentHis1 == NULL) {

                                $arrBills = array(
                                    'jumlah_dibayar'    => $amountPaid,
                                    'sisa_tagihan'      => $newBillRest,
                                    'status_tagihan'    => $billtatus,
                                    'tipe_pembayaran'   => $paymentType,
                                    'pembayaran_1'      => $paymentTotal,
                                    'kode_pembayaran_1' => $paymentCode,
                                    'updated_at'        => $dateTime
                                );
                            } elseif ($paymentHis2 == 0 or $paymentHis2 == NULL) {

                                $arrBills = array(
                                    'jumlah_dibayar'    => $amountPaid,
                                    'sisa_tagihan'      => $newBillRest,
                                    'status_tagihan'    => $billtatus,
                                    'tipe_pembayaran'   => $paymentType,
                                    'pembayaran_2'      => $paymentTotal,
                                    'kode_pembayaran_2' => $paymentCode,
                                    'updated_at'        => $dateTime
                                );
                            } elseif ($paymentHis3 == 0 or $paymentHis3 == NULL) {

                                $arrBills = array(
                                    'jumlah_dibayar'    => $amountPaid,
                                    'sisa_tagihan'      => $newBillRest,
                                    'status_tagihan'    => $billtatus,
                                    'tipe_pembayaran'   => $paymentType,
                                    'pembayaran_3'      => $paymentTotal,
                                    'kode_pembayaran_3' => $paymentCode,
                                    'updated_at'        => $dateTime
                                );
                            } elseif ($paymentHis4 == 0 or $paymentHis4 == NULL) {

                                $arrBills = array(
                                    'jumlah_dibayar'    => $amountPaid,
                                    'sisa_tagihan'      => $newBillRest,
                                    'status_tagihan'    => $billtatus,
                                    'tipe_pembayaran'   => $paymentType,
                                    'pembayaran_4'      => $paymentTotal,
                                    'kode_pembayaran_4' => $paymentCode,
                                    'updated_at'        => $dateTime
                                );
                            } elseif ($paymentHis5 == 0 or $paymentHis5 == NULL) {

                                $arrBills = array(
                                    'jumlah_dibayar'    => $amountPaid,
                                    'sisa_tagihan'      => $newBillRest,
                                    'status_tagihan'    => $billtatus,
                                    'tipe_pembayaran'   => $paymentType,
                                    'pembayaran_5'      => $paymentTotal,
                                    'kode_pembayaran_5' => $paymentCode,
                                    'updated_at'        => $dateTime
                                );
                            } elseif ($paymentHis6 == 0 or $paymentHis6 == NULL) {

                                $arrBills = array(
                                    'jumlah_dibayar'    => $amountPaid,
                                    'sisa_tagihan'      => $newBillRest,
                                    'status_tagihan'    => $billtatus,
                                    'tipe_pembayaran'   => $paymentType,
                                    'pembayaran_6'      => $paymentTotal,
                                    'kode_pembayaran_6' => $paymentCode,
                                    'updated_at'        => $dateTime
                                );
                            } else {

                                $arrBills = array(
                                    'jumlah_dibayar'    => $amountPaid,
                                    'sisa_tagihan'      => $newBillRest,
                                    'status_tagihan'    => $billtatus,
                                    'tipe_pembayaran'   => $paymentType,
                                    'updated_at'        => $dateTime
                                );
                            }

                            $updateBills = $this->M_Main->_update('tbl_data_tagihan', $arrBills, array('id_tagihan' => $billID, 'id_siswa' => $studentID, 'kode_pembayaran' => $paymentCode));

                            if ($updateBills == TRUE) {

                                $updatePayments = $this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('nomor_invoice' => $invoiceNumber));

                                if ($updatePayments == TRUE) {

                                    $inputTrans = $this->M_Main->_add('tbl_data_transaksi', $arrTrans);

                                    if ($inputTrans == TRUE) {

                                        $arrSnaps = array(
                                            'status' => 'settlement',
                                            'updated_at' => $dateTime
                                        );

                                        $this->M_Main->_update('tbl_data_token', $arrSnaps, array('nomor_invoice' => $invoiceNumber));

                                        $this->_createNotifApp('payment_confirmation', $studentID, $paymentID, $invoiceNumber, $paymentTotal);

                                        $this->_createNotifEmail('payment_confirmation', $paymentID, $invoiceNumber, $paymentTotal);

                                        $Logs = array(
                                            'id' => "Kode [$orderID]",
                                            'nama_akun' => 'sistem',
                                            'nama_lengkap' => 'Payment Gateway',
                                            'keterangan' => 'Berhasil melakukan konfirmasi pembayaran online',
                                            'waktu' => $dateTime,
                                            'ip_address' => $this->input->ip_address(),
                                            'status' => 'Berhasil'
                                        );

                                        $this->M_Main->_add('tbl_data_log', $Logs);

                                        $this->cache->delete('_countPayments');

                                        return $this->output->set_status_header(200);
                                    } else {

                                        $Logs = array(
                                            'id' => "Kode [$orderID]",
                                            'nama_akun' => 'sistem',
                                            'nama_lengkap' => 'Payment Gateway',
                                            'keterangan' => 'Gagal melakukan konfirmasi pembayaran online, dengan alasan tidak dapat memproses data transaksi',
                                            'waktu' => $dateTime,
                                            'ip_address' => $this->input->ip_address(),
                                            'status' => 'Gagal'
                                        );

                                        $this->M_Main->_add('tbl_data_log', $Logs);

                                        return $this->output->set_status_header(500);
                                    }
                                } else {

                                    $Logs = array(
                                        'id' => "Kode [$orderID]",
                                        'nama_akun' => 'sistem',
                                        'nama_lengkap' => 'Payment Gateway',
                                        'keterangan' => 'Gagal melakukan konfirmasi pembayaran online, dengan alasan tidak dapat memproses data pembayaran',
                                        'waktu' => $dateTime,
                                        'ip_address' => $this->input->ip_address(),
                                        'status' => 'Gagal'
                                    );

                                    $this->M_Main->_add('tbl_data_log', $Logs);

                                    return $this->output->set_status_header(500);
                                }
                            } else {

                                $Logs = array(
                                    'id' => "Kode [$orderID]",
                                    'nama_akun' => 'sistem',
                                    'nama_lengkap' => 'Payment Gateway',
                                    'keterangan' => 'Gagal melakukan konfirmasi pembayaran online, dengan alasan tidak dapat memproses data tagihan',
                                    'waktu' => $dateTime,
                                    'ip_address' => $this->input->ip_address(),
                                    'status' => 'Gagal'
                                );

                                $this->M_Main->_add('tbl_data_log', $Logs);

                                return $this->output->set_status_header(500);
                            }
                        } else {

                            $Logs = array(
                                'id' => "Kode [$orderID]",
                                'nama_akun' => 'sistem',
                                'nama_lengkap' => 'Payment Gateway',
                                'keterangan' => 'Gagal melakukan konfirmasi pembayaran online, dengan alasan data tagihan sudah berstatus lunas',
                                'waktu' => $dateTime,
                                'ip_address' => $this->input->ip_address(),
                                'status' => 'Gagal'
                            );

                            $this->M_Main->_add('tbl_data_log', $Logs);

                            return $this->output->set_status_header(200);
                        }
                    } else {

                        $Logs = array(
                            'id' => "Kode [$orderID]",
                            'nama_akun' => 'sistem',
                            'nama_lengkap' => 'Payment Gateway',
                            'keterangan' => 'Gagal melakukan konfirmasi pembayaran online, dengan alasan data tagihan tidak dapat ditemukan',
                            'waktu' => $dateTime,
                            'ip_address' => $this->input->ip_address(),
                            'status' => 'Gagal'
                        );

                        $this->M_Main->_add('tbl_data_log', $Logs);

                        return $this->output->set_status_header(500);
                    }
                } elseif ($paymentSystem == 'm_pay') {

                    $getBill = $this->M_Main->_specificIn('tbl_data_tagihan', 'id_tagihan', $billID, array('id_tagihan', 'jumlah_dibayar', 'sisa_tagihan', 'status_tagihan', 'pembayaran_1', 'pembayaran_2', 'pembayaran_3', 'pembayaran_4', 'pembayaran_5', 'pembayaran_6'), NULL, FALSE);

                    if ($getBill->num_rows() >= 1) {

                        if ($grossAmount >= $paymentTotal) {

                            $paymentStatus = 'Lunas';
                        } elseif ($grossAmount < $paymentTotal) {

                            $paymentStatus = 'Menunggu Pembayaran';
                        }

                        $arrPayments = array(
                            'status'             => $paymentStatus,
                            'pilihan_pembayaran' => $paymentBank,
                            'waktu_pembayaran'   => $transTime,
                            'tanggal_pembayaran' => $transDate,
                            'bulan_pembayaran'   => $transMonth,
                            'tahun_pembayaran'   => $transYear,
                            'waktu_konfirmasi'   => $transTime,
                            'akun_staff'         => 'sistem',
                            'nama_staff'         => 'Payment Gateway',
                            'updated_at'         => $dateTime
                        );

                        foreach ($getBill->result() as $value) {

                            $restBill     = $value->sisa_tagihan;
                            $amounPaid    = $value->jumlah_dibayar;
                            $paymentHis1  = $value->pembayaran_1;
                            $paymentHis2  = $value->pembayaran_2;
                            $paymentHis3  = $value->pembayaran_3;
                            $paymentHis4  = $value->pembayaran_4;
                            $paymentHis5  = $value->pembayaran_5;
                            $paymentHis6  = $value->pembayaran_6;
                            $arrBillID[]  = $value->id_tagihan;
                            $billtatus[]  = $value->status_tagihan;

                            if (in_array('Lunas', $billtatus)) {

                                $Logs = array(
                                    'id' => "Kode [$orderID]",
                                    'nama_akun' => 'sistem',
                                    'nama_lengkap' => 'Payment Gateway',
                                    'keterangan' => 'Gagal melakukan konfirmasi pembayaran online, dengan alasan terdapat data tagihan yang berstatus lunas',
                                    'waktu' => $dateTime,
                                    'ip_address' => $this->input->ip_address(),
                                    'status' => 'Gagal'
                                );

                                $this->M_Main->_add('tbl_data_log', $Logs);

                                return $this->output->set_status_header(200);
                            } else {

                                $newMRestBill    = $restBill == NULL ? 0 : $restBill;
                                $newMAmmountPaid = $newMRestBill + $amounPaid;

                                if ($paymentHis1 == 0 or $paymentHis1 == NULL) {

                                    $arrBills = array(
                                        'status_tagihan'    => 'Lunas',
                                        'jumlah_dibayar'    => $newMAmmountPaid,
                                        'sisa_tagihan'      => 0,
                                        'tipe_pembayaran'   => $paymentType,
                                        'pembayaran_1'      => $newMAmmountPaid,
                                        'kode_pembayaran_1' => $paymentCode,
                                        'updated_at'        => $dateTime
                                    );
                                } elseif ($paymentHis2 == 0 or $paymentHis2 == NULL) {

                                    $arrBills = array(
                                        'status_tagihan'    => 'Lunas',
                                        'jumlah_dibayar'    => $newMAmmountPaid,
                                        'sisa_tagihan'      => 0,
                                        'tipe_pembayaran'   => $paymentType,
                                        'pembayaran_2'      => $restBill,
                                        'kode_pembayaran_2' => $paymentCode,
                                        'updated_at'        => $dateTime
                                    );
                                } elseif ($paymentHis3 == 0 or $paymentHis3 == NULL) {

                                    $arrBills = array(
                                        'status_tagihan'    => 'Lunas',
                                        'jumlah_dibayar'    => $newMAmmountPaid,
                                        'sisa_tagihan'      => 0,
                                        'tipe_pembayaran'   => $paymentType,
                                        'pembayaran_3'      => $restBill,
                                        'kode_pembayaran_3' => $paymentCode,
                                        'updated_at'        => $dateTime
                                    );
                                } elseif ($paymentHis4 == 0 or $paymentHis4 == NULL) {

                                    $arrBills = array(
                                        'status_tagihan'    => 'Lunas',
                                        'jumlah_dibayar'    => $newMAmmountPaid,
                                        'sisa_tagihan'      => 0,
                                        'tipe_pembayaran'   => $paymentType,
                                        'pembayaran_4'      => $restBill,
                                        'kode_pembayaran_4' => $paymentCode,
                                        'updated_at'        => $dateTime
                                    );
                                } elseif ($paymentHis5 == 0 or $paymentHis5 == NULL) {

                                    $arrBills = array(
                                        'status_tagihan'    => 'Lunas',
                                        'jumlah_dibayar'    => $newMAmmountPaid,
                                        'sisa_tagihan'      => 0,
                                        'tipe_pembayaran'   => $paymentType,
                                        'pembayaran_5'      => $restBill,
                                        'kode_pembayaran_5' => $paymentCode,
                                        'updated_at'        => $dateTime
                                    );
                                } elseif ($paymentHis6 == 0 or $paymentHis6 == NULL) {

                                    $arrBills = array(
                                        'status_tagihan'    => 'Lunas',
                                        'jumlah_dibayar'    => $newMAmmountPaid,
                                        'sisa_tagihan'      => 0,
                                        'tipe_pembayaran'   => $paymentType,
                                        'pembayaran_6'      => $restBill,
                                        'kode_pembayaran_6' => $paymentCode,
                                        'updated_at'        => $dateTime
                                    );
                                } else {

                                    $arrBills = array(
                                        'status_tagihan'    => 'Lunas',
                                        'jumlah_dibayar'    => $newMAmmountPaid,
                                        'sisa_tagihan'      => 0,
                                        'tipe_pembayaran'   => $paymentType,
                                        'updated_at'        => $dateTime
                                    );
                                }

                                $updateBills = $this->M_Main->_update('tbl_data_tagihan', $arrBills, array('id_tagihan' => $value->id_tagihan));
                            }
                        }

                        $arrTrans = array(
                            'id_siswa'           => $studentID,
                            'id_pembayaran'      => $paymentID,
                            'id_tagihan'         => implode(", ", $arrBillID),
                            'kode_tagihan'       => $billCode,
                            'kode_pembayaran'    => $paymentCode,
                            'kode_transaksi'     => $transCode,
                            'kode_kelas'         => $classCode,
                            'nis'                => $studentNIS,
                            'nama_siswa'         => $studentName,
                            'nama_kelas'         => $className,
                            'jurusan'            => $classMajor,
                            'tahun_ajaran'       => $classYear,
                            'nomor_invoice'      => $invoiceNumber,
                            'pembayaran_tagihan' => $paymentBill,
                            'total_pembayaran'   => $paymentTotal,
                            'metode_pembayaran'  => 'Non-Tunai',
                            'pilihan_pembayaran' => $paymentBank,
                            'waktu_transaksi'    => $transTime,
                            'tanggal_transaksi'  => $transDate,
                            'status'             => 'Berhasil',
                            'akun_staff'         => 'sistem',
                            'nama_staff'         => 'Payment Gateway',
                            'created_at'         => $dateTime
                        );

                        if ($updateBills == TRUE) {

                            $updatePayments = $this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('nomor_invoice' => $invoiceNumber));

                            if ($updatePayments == TRUE) {

                                $inputTrans = $this->M_Main->_add('tbl_data_transaksi', $arrTrans);

                                if ($inputTrans == TRUE) {

                                    $arrSnaps = array(
                                        'status' => 'settlement',
                                        'updated_at' => $dateTime
                                    );

                                    $this->M_Main->_update('tbl_data_token', $arrSnaps, array('nomor_invoice' => $invoiceNumber));

                                    $this->_createNotifApp('payment_confirmation', $studentID, $paymentID, $invoiceNumber, $paymentTotal);

                                    $this->_createNotifEmail('payment_confirmation', $paymentID, $invoiceNumber, $paymentTotal);

                                    $Logs = array(
                                        'id' => "Kode [$orderID]",
                                        'nama_akun' => 'sistem',
                                        'nama_lengkap' => 'Payment Gateway',
                                        'keterangan' => 'Berhasil melakukan konfirmasi pembayaran online',
                                        'waktu' => $dateTime,
                                        'ip_address' => $this->input->ip_address(),
                                        'status' => 'Berhasil'
                                    );

                                    $this->M_Main->_add('tbl_data_log', $Logs);

                                    $this->cache->delete('_countPayments');

                                    return $this->output->set_status_header(200);
                                } else {

                                    $Logs = array(
                                        'id' => "Kode [$orderID]",
                                        'nama_akun' => 'sistem',
                                        'nama_lengkap' => 'Payment Gateway',
                                        'keterangan' => 'Gagal melakukan konfirmasi pembayaran online, dengan alasan tidak dapat memproses data transaksi',
                                        'waktu' => $dateTime,
                                        'ip_address' => $this->input->ip_address(),
                                        'status' => 'Gagal'
                                    );

                                    $this->M_Main->_add('tbl_data_log', $Logs);

                                    return $this->output->set_status_header(500);
                                }
                            } else {

                                $Logs = array(
                                    'id' => "Kode [$orderID]",
                                    'nama_akun' => 'sistem',
                                    'nama_lengkap' => 'Payment Gateway',
                                    'keterangan' => 'Gagal melakukan konfirmasi pembayaran online, dengan alasan tidak dapat memproses data pembayaran',
                                    'waktu' => $dateTime,
                                    'ip_address' => $this->input->ip_address(),
                                    'status' => 'Gagal'
                                );

                                $this->M_Main->_add('tbl_data_log', $Logs);

                                return $this->output->set_status_header(500);
                            }
                        } else {

                            $Logs = array(
                                'id' => "Kode [$orderID]",
                                'nama_akun' => 'sistem',
                                'nama_lengkap' => 'Payment Gateway',
                                'keterangan' => 'Gagal melakukan konfirmasi pembayaran online, dengan alasan tidak dapat memproses data tagihan',
                                'waktu' => $dateTime,
                                'ip_address' => $this->input->ip_address(),
                                'status' => 'Gagal'
                            );

                            $this->M_Main->_add('tbl_data_log', $Logs);

                            return $this->output->set_status_header(500);
                        }
                    } else {

                        $Logs = array(
                            'id' => "Kode [$orderID]",
                            'nama_akun' => 'sistem',
                            'nama_lengkap' => 'Payment Gateway',
                            'keterangan' => 'Gagal melakukan konfirmasi pembayaran online, dengan alasan data tagihan tidak dapat ditemukan',
                            'waktu' => $dateTime,
                            'ip_address' => $this->input->ip_address(),
                            'status' => 'Berhasil'
                        );

                        $this->M_Main->_add('tbl_data_log', $Logs);

                        return $this->output->set_status_header(500);
                    }
                }
            } else {

                $Logs = array(
                    'id' => "Kode [$orderID]",
                    'nama_akun' => 'sistem',
                    'nama_lengkap' => 'Payment Gateway',
                    'keterangan' => 'Gagal melakukan konfirmasi pembayaran online, dengan alasan status invoice sudah lunas atau dibatalkan',
                    'waktu' => $dateTime,
                    'ip_address' => $this->input->ip_address(),
                    'status' => 'Gagal'
                );

                $this->M_Main->_add('tbl_data_log', $Logs);

                return $this->output->set_status_header(200);
            }
        } else {

            $Logs = array(
                'id' => "Kode [$orderID]",
                'nama_akun' => 'sistem',
                'nama_lengkap' => 'Payment Gateway',
                'keterangan' => 'Gagal melakukan konfirmasi pembayaran online, dengan alasan data invoice tidak dapat ditemukan',
                'waktu' => $dateTime,
                'ip_address' => $this->input->ip_address(),
                'status' => 'Gagal'
            );

            $this->M_Main->_add('tbl_data_log', $Logs);

            return $this->output->set_status_header(500);
        }
    }

    private function _setChallenge($notif)
    {
        $dateTime      = date('Y-m-d H:i:s');
        $orderID       = $notif->order_id;
        $transTime     = $notif->transaction_time;
        $transDate     = date('Y-m-d', strtotime($transTime));
        $transMonth    = date('Y-m', strtotime($transTime));
        $transYear     = date('Y', strtotime($transTime));
        $paymentMethod = $notif->payment_type;
        $invoiceNumber = $orderID;

        $fields = array(
            'id_siswa',
            'id_tagihan',
            'kode_pembayaran',
            'status'
        );

        $getPayment = $this->M_Main->_specific('tbl_data_pembayaran', $fields, array('nomor_invoice' => $orderID), 1);

        if ($getPayment->num_rows() == 1) {

            foreach ($getPayment->result() as $value) {

                $studentID     = $value->id_siswa;
                $billID        = $value->id_tagihan;
                $paymentCode   = $value->kode_pembayaran;
                $paymentStatus = $value->status;
            }

            if ($paymentStatus == 'Menunggu Konfirmasi' or $paymentStatus == 'Menunggu Pembayaran') {

                $getBill = $this->M_Main->_specific('tbl_data_tagihan', 'status_tagihan', array('id_tagihan' => $billID, 'id_siswa' => $studentID, 'kode_pembayaran' => $paymentCode), 1);

                if ($getBill->num_rows() == 1) {

                    if ($notif->bank != NULL) {

                        $paymentBank = strtoupper($notif->bank) . ' (' . strtoupper($paymentMethod) . ')';
                    } else {

                        if ($notif->va_numbers != NULL) {

                            $vaNumbers = unserialize(serialize($notif->va_numbers));

                            if ($vaNumbers[0]->bank != NULL) {

                                $paymentBank = strtoupper($vaNumbers[0]->bank) . ' (' . strtoupper($paymentMethod) . ')';
                            } else {

                                $paymentBank = strtoupper($notif->store) . ' (' . strtoupper($paymentMethod) . ')';
                            }
                        } else {

                            $paymentBank = strtoupper($notif->store) . ' (' . strtoupper($paymentMethod) . ')';
                        }
                    }

                    foreach ($getBill->result() as $value) {

                        $billtatus = $value->status_tagihan;
                    }

                    if ($billtatus == 'Belum Lunas') {

                        $arrPayments = array(
                            'status'             => 'Menunggu konfirmasi',
                            'pilihan_pembayaran' => $paymentBank,
                            'waktu_pembayaran'   => $transTime,
                            'tanggal_pembayaran' => $transDate,
                            'bulan_pembayaran'   => $transMonth,
                            'tahun_pembayaran'   => $transYear,
                            'catatan'            => 'Pembayaran melalui kartu kredit berstatus Challenge oleh FDS, perlu konfirmasi admin.',
                            'akun_staff'         => 'sistem',
                            'nama_staff'         => 'Payment Gateway',
                            'updated_at'         => $dateTime
                        );

                        $updatePayments = $this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('nomor_invoice' => $invoiceNumber));

                        if ($updatePayments == TRUE) {

                            $arrSnaps = array(
                                'status' => 'challenge',
                                'updated_at' => $dateTime
                            );

                            $this->M_Main->_update('tbl_data_token', $arrSnaps, array('nomor_invoice' => $invoiceNumber));

                            $Logs = array(
                                'id' => "Kode [$orderID]",
                                'nama_akun' => 'sistem',
                                'nama_lengkap' => 'Payment Gateway',
                                'keterangan' => 'Berhasil merubah status pembayaran online',
                                'waktu' => $dateTime,
                                'ip_address' => $this->input->ip_address(),
                                'status' => 'Berhasil'
                            );

                            $this->M_Main->_add('tbl_data_log', $Logs);

                            $this->cache->delete('_countPayments');

                            return $this->output->set_status_header(200);
                        } else {

                            $Logs = array(
                                'id' => "Kode [$orderID]",
                                'nama_akun' => 'sistem',
                                'nama_lengkap' => 'Payment Gateway',
                                'keterangan' => 'Gagal merubah status pembayaran online, dengan alasan tidak dapat memproses data pembayaran',
                                'waktu' => $dateTime,
                                'ip_address' => $this->input->ip_address(),
                                'status' => 'Gagal'
                            );

                            $this->M_Main->_add('tbl_data_log', $Logs);

                            return $this->output->set_status_header(500);
                        }
                    } else {

                        $Logs = array(
                            'id' => "Kode [$orderID]",
                            'nama_akun' => 'sistem',
                            'nama_lengkap' => 'Payment Gateway',
                            'keterangan' => 'Gagal merubah status pembayaran online, dengan alasan data tagihan sudah berstatus lunas',
                            'waktu' => $dateTime,
                            'ip_address' => $this->input->ip_address(),
                            'status' => 'Gagal'
                        );

                        $this->M_Main->_add('tbl_data_log', $Logs);

                        return $this->output->set_status_header(200);
                    }
                } else {

                    $Logs = array(
                        'id' => "Kode [$orderID]",
                        'nama_akun' => 'sistem',
                        'nama_lengkap' => 'Payment Gateway',
                        'keterangan' => 'Gagal merubah status pembayaran online, dengan alasan data tagihan tidak ditemukan',
                        'waktu' => $dateTime,
                        'ip_address' => $this->input->ip_address(),
                        'status' => 'Gagal'
                    );

                    $this->M_Main->_add('tbl_data_log', $Logs);

                    return $this->output->set_status_header(500);
                }
            } else {

                $Logs = array(
                    'id' => "Kode [$orderID]",
                    'nama_akun' => 'sistem',
                    'nama_lengkap' => 'Payment Gateway',
                    'keterangan' => 'Gagal merubah status pembayaran online, dengan alasan invoice sudah berstatus lunas atau dibatalkan',
                    'waktu' => $dateTime,
                    'ip_address' => $this->input->ip_address(),
                    'status' => 'Gagal'
                );

                $this->M_Main->_add('tbl_data_log', $Logs);

                return $this->output->set_status_header(200);
            }
        } else {

            $Logs = array(
                'id' => "Kode [$orderID]",
                'nama_akun' => 'sistem',
                'nama_lengkap' => 'Payment Gateway',
                'keterangan' => 'Gagal merubah status pembayaran online, dengan alasan data invoice tidak ditemukan',
                'waktu' => $dateTime,
                'ip_address' => $this->input->ip_address(),
                'status' => 'Gagal'
            );

            $this->M_Main->_add('tbl_data_log', $Logs);

            return $this->output->set_status_header(500);
        }
    }

    private function _setAbort($notif, $status)
    {
        $dateTime      = date('Y-m-d H:i:s');
        $orderID       = $notif->order_id;
        $transCode     = $notif->transaction_id;
        $transTime     = $notif->transaction_time;
        $paymentMethod = $notif->payment_type;
        $transDate     = date('Y-m-d', strtotime($transTime));
        $invoiceNumber = $orderID;

        $fields = array(
            'id_siswa',
            'id_pembayaran',
            'id_tagihan',
            'kode_tagihan',
            'kode_pembayaran',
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

        $getPayment = $this->M_Main->_specific('tbl_data_pembayaran', $fields, array('nomor_invoice' => $orderID), 1);

        if ($getPayment->num_rows() == 1) {

            if ($notif->bank != NULL) {

                $paymentBank = strtoupper($notif->bank) . ' (' . strtoupper($paymentMethod) . ')';
            } else {

                if ($notif->va_numbers != NULL) {

                    $vaNumbers = unserialize(serialize($notif->va_numbers));

                    if ($vaNumbers[0]->bank != NULL) {

                        $paymentBank = strtoupper($vaNumbers[0]->bank) . ' (' . strtoupper($paymentMethod) . ')';
                    } else {

                        $paymentBank = strtoupper($notif->store) . ' (' . strtoupper($paymentMethod) . ')';
                    }
                } else {

                    $paymentBank = strtoupper($notif->store) . ' (' . strtoupper($paymentMethod) . ')';
                }
            }

            if ($status == 'deny') {

                $reason = 'Pembayaran untuk invoice ditolak, harap lakukan penerbitan ulang invoice.';
            } elseif ($status == 'expire') {

                $reason = 'Pembayaran untuk invoice sudah kadaluarsa, harap lakukan penerbitan ulang invoice.';
            } elseif ($status == 'cancel') {

                $reason = 'Pembayaran untuk invoice sudah dibatalkan, harap lakukan penerbitan ulang invoice.';
            }

            foreach ($getPayment->result() as $value) {

                $studentID     = $value->id_siswa;
                $paymentID     = $value->id_pembayaran;
                $billID        = $value->id_tagihan;
                $billCode      = $value->kode_tagihan;
                $paymentCode   = $value->kode_pembayaran;
                $classCode     = $value->kode_kelas;
                $studentNIS    = $value->nis;
                $studentName   = $value->nama_siswa;
                $className     = $value->nama_kelas;
                $classMajor    = $value->jurusan;
                $classYear     = $value->tahun_ajaran;
                $paymentBill   = $value->pembayaran_tagihan;
                $paymentTotal  = $value->total_pembayaran;
                $paymentType   = $value->tipe_pembayaran;
                $paymentStatus = $value->status;
                $paymentSystem = $value->sistem_pembayaran;
            }

            if ($status == 'cancel' and $paymentMethod == 'credit_card') {

                if ($paymentSystem == 's_pay') {

                    $fields2 = array(
                        'total_biaya',
                        'jumlah_dibayar',
                        'sisa_tagihan',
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

                            $newRestBill     = $billTotal;
                            $newPaidBill     = $billTotal - $paymentTotal;
                            $newPaymentType = $paymentType;
                        } elseif ($paymentTotal < $billTotal) {

                            $newRestBill = $billRest + $paymentTotal;

                            if ($newRestBill == $billTotal) {

                                $newPaidBill     = 0;
                                $newPaymentType = NULL;
                            } else {

                                $newPaidBill     = $PaidBill - $paymentTotal;
                                $newPaymentType = $paymentType;
                            }
                        }

                        if ($paymentCode == $paymentHC6) {

                            $arrBills = array(
                                'jumlah_dibayar'     => $newPaidBill,
                                'sisa_tagihan'       => $newRestBill,
                                'kode_pembayaran'    => $paymentHC5,
                                'status_tagihan'     => 'Belum Lunas',
                                'tipe_pembayaran'     => $newPaymentType,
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
                                'tipe_pembayaran'     => $newPaymentType,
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
                                'tipe_pembayaran'     => $newPaymentType,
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
                                'tipe_pembayaran'     => $newPaymentType,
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
                                'tipe_pembayaran'     => $newPaymentType,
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
                                'tipe_pembayaran'     => $newPaymentType,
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
                                'tipe_pembayaran'     => $newPaymentType,
                                'pembayaran_1'       => 0,
                                'kode_pembayaran_1'  => NULL,
                                'updated_at'         => $dateTime
                            );
                        }

                        $arrPayments = array(
                            'status'            => 'Dibatalkan',
                            'alasan_pembatalan' => $reason,
                            'waktu_pembatalan'  => $dateTime,
                            'akun_staff'        => 'sistem',
                            'nama_staff'        => 'Payment Gateway',
                            'updated_at'        => $dateTime
                        );

                        $arrTrans = array(
                            'status'     => 'Dibatalkan',
                            'akun_staff' => 'sistem',
                            'nama_staff' => 'Payment Gateway',
                            'updated_at' => $dateTime
                        );

                        $updateBills = $this->M_Main->_update('tbl_data_tagihan', $arrBills, array('id_tagihan' => $billID));

                        if ($updateBills == TRUE) {

                            $updatePayments = $this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('nomor_invoice' => $invoiceNumber));

                            if ($updatePayments == TRUE) {

                                $updateTrans = $this->M_Main->_update('tbl_data_transaksi', $arrTrans, array('nomor_invoice' => $invoiceNumber));

                                if ($updateTrans == TRUE) {

                                    $arrSnaps = array(
                                        'status' => $status,
                                        'updated_at' => $dateTime
                                    );

                                    $this->M_Main->_update('tbl_data_token', $arrSnaps, array('nomor_invoice' => $invoiceNumber));

                                    $this->_createNotifApp('payment_abort', $studentID, $paymentID, $invoiceNumber, $paymentTotal);

                                    $this->_createNotifEmail('payment_abort', $paymentID, $invoiceNumber, $paymentTotal);

                                    $Logs = array(
                                        'id' => "Kode [$invoiceNumber]",
                                        'nama_akun' => 'sistem',
                                        'nama_lengkap' => 'Payment Gateway',
                                        'keterangan' => 'Berhasil membatalkan pembayaran tagihan',
                                        'waktu' => $dateTime,
                                        'ip_address' => $this->input->ip_address(),
                                        'status' => 'Berhasil'
                                    );

                                    $this->M_Main->_add('tbl_data_log', $Logs);

                                    $this->cache->delete('_countPayments');

                                    return $this->output->set_status_header(200);
                                } else {

                                    $Logs = array(
                                        'id' => "Kode [$orderID]",
                                        'nama_akun' => 'sistem',
                                        'nama_lengkap' => 'Payment Gateway',
                                        'keterangan' => 'Gagal membatalkan pembayaran tagihan, dengan alasan tidak dapat memproses data transaksi',
                                        'waktu' => $dateTime,
                                        'ip_address' => $this->input->ip_address(),
                                        'status' => 'Gagal'
                                    );

                                    $this->M_Main->_add('tbl_data_log', $Logs);

                                    return $this->output->set_status_header(500);
                                }
                            } else {

                                $Logs = array(
                                    'id' => "Kode [$orderID]",
                                    'nama_akun' => 'sistem',
                                    'nama_lengkap' => 'Payment Gateway',
                                    'keterangan' => 'Gagal membatalkan pembayaran tagihan, dengan alasan tidak dapat memproses data pembayaran',
                                    'waktu' => $dateTime,
                                    'ip_address' => $this->input->ip_address(),
                                    'status' => 'Gagal'
                                );

                                $this->M_Main->_add('tbl_data_log', $Logs);

                                return $this->output->set_status_header(500);
                            }
                        } else {

                            $Logs = array(
                                'id' => "Kode [$orderID]",
                                'nama_akun' => 'sistem',
                                'nama_lengkap' => 'Payment Gateway',
                                'keterangan' => 'Gagal membatalkan pembayaran tagihan, dengan alasan tidak dapat memproses data tagihan',
                                'waktu' => $dateTime,
                                'ip_address' => $this->input->ip_address(),
                                'status' => 'Gagal'
                            );

                            $this->M_Main->_add('tbl_data_log', $Logs);

                            return $this->output->set_status_header(500);
                        }
                    } else {

                        $Logs = array(
                            'id' => "Kode [$orderID]",
                            'nama_akun' => 'sistem',
                            'nama_lengkap' => 'Payment Gateway',
                            'keterangan' => 'Gagal membatalkan pembayaran tagihan, dengan alasan tidak dapat memproses data tagihan',
                            'waktu' => $dateTime,
                            'ip_address' => $this->input->ip_address(),
                            'status' => 'Gagal'
                        );

                        $this->M_Main->_add('tbl_data_log', $Logs);

                        return $this->output->set_status_header(500);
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

                                $newPaidBill     = $paymentH5 + $paymentH4 + $paymentH3 + $paymentH2 + $paymentH1;
                                $newRestBill     = $billTotal - $newPaidBill;
                                $newPaymentType = $billTotal == $newRestBill ? NULL : $paymentType;

                                $arrBills = array(
                                    'jumlah_dibayar'     => $newPaidBill,
                                    'sisa_tagihan'       => $newRestBill,
                                    'kode_pembayaran'    => $paymentHC5,
                                    'status_tagihan'     => 'Belum Lunas',
                                    'tipe_pembayaran'     => $newPaymentType,
                                    'pembayaran_6'       => 0,
                                    'kode_pembayaran_6'  => NULL,
                                    'updated_at'         => $dateTime
                                );
                            } elseif ($paymentCode == $paymentHC5) {

                                $newPaidBill     = $paymentH4 + $paymentH3 + $paymentH2 + $paymentH1;
                                $newRestBill     = $billTotal - $newPaidBill;
                                $newPaymentType = $billTotal == $newRestBill ? NULL : $paymentType;

                                $arrBills = array(
                                    'jumlah_dibayar'     => $newPaidBill,
                                    'sisa_tagihan'       => $newRestBill,
                                    'kode_pembayaran'    => $paymentHC4,
                                    'status_tagihan'     => 'Belum Lunas',
                                    'tipe_pembayaran'     => $newPaymentType,
                                    'pembayaran_5'       => 0,
                                    'kode_pembayaran_5'  => NULL,
                                    'updated_at'         => $dateTime
                                );
                            } elseif ($paymentCode == $paymentHC4) {

                                $newPaidBill     = $paymentH3 + $paymentH2 + $paymentH1;
                                $newRestBill     = $billTotal - $newPaidBill;
                                $newPaymentType = $billTotal == $newRestBill ? NULL : $paymentType;

                                $arrBills = array(
                                    'jumlah_dibayar'     => $newPaidBill,
                                    'sisa_tagihan'       => $newRestBill,
                                    'kode_pembayaran'    => $paymentHC3,
                                    'status_tagihan'     => 'Belum Lunas',
                                    'tipe_pembayaran'     => $newPaymentType,
                                    'pembayaran_4'       => 0,
                                    'kode_pembayaran_4'  => NULL,
                                    'updated_at'         => $dateTime
                                );
                            } elseif ($paymentCode == $paymentHC3) {

                                $newPaidBill     = $paymentH2 + $paymentH1;
                                $newRestBill     = $billTotal - $newPaidBill;
                                $newPaymentType = $billTotal == $newRestBill ? NULL : $paymentType;

                                $arrBills = array(
                                    'jumlah_dibayar'     => $newPaidBill,
                                    'sisa_tagihan'       => $newRestBill,
                                    'kode_pembayaran'    => $paymentHC2,
                                    'status_tagihan'     => 'Belum Lunas',
                                    'tipe_pembayaran'     => $newPaymentType,
                                    'pembayaran_3'       => 0,
                                    'kode_pembayaran_3'  => NULL,
                                    'updated_at'         => $dateTime
                                );
                            } elseif ($paymentCode == $paymentHC2) {

                                $newPaidBill     = $paymentH1;
                                $newRestBill     = $billTotal - $newPaidBill;
                                $newPaymentType = $billTotal == $newRestBill ? NULL : $paymentType;

                                $arrBills = array(
                                    'jumlah_dibayar'     => $newPaidBill,
                                    'sisa_tagihan'       => $newRestBill,
                                    'kode_pembayaran'    => $paymentHC1,
                                    'status_tagihan'     => 'Belum Lunas',
                                    'tipe_pembayaran'     => $newPaymentType,
                                    'pembayaran_2'       => 0,
                                    'kode_pembayaran_2'  => NULL,
                                    'updated_at'         => $dateTime
                                );
                            } elseif ($paymentCode == $paymentHC1) {

                                $newPaidBill     = 0;
                                $newRestBill     = $billTotal - $newPaidBill;
                                $newPaymentType = $billTotal == $newRestBill ? NULL : $paymentType;

                                $arrBills = array(
                                    'jumlah_dibayar'     => $newPaidBill,
                                    'sisa_tagihan'       => $newRestBill,
                                    'invoice_pembayaran' => NULL,
                                    'kode_pembayaran'    => NULL,
                                    'status_tagihan'     => 'Belum Lunas',
                                    'tipe_pembayaran'    => $newPaymentType,
                                    'pembayaran_1'       => 0,
                                    'kode_pembayaran_1'  => NULL,
                                    'updated_at'         => $dateTime
                                );
                            } else {

                                $newPaidBill    = 0;
                                $newRestBill    = $billTotal - $newPaidBill;
                                $newPaymentType = $billTotal == $newRestBill ? NULL : $paymentType;

                                $arrBills = array(
                                    'jumlah_dibayar'     => $newPaidBill,
                                    'sisa_tagihan'       => $newRestBill,
                                    'invoice_pembayaran' => NULL,
                                    'kode_pembayaran'    => NULL,
                                    'status_tagihan'     => 'Belum Lunas',
                                    'tipe_pembayaran'    => $newPaymentType,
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
                            'akun_staff'       => 'sistem',
                            'nama_staff'       => 'Payment gateway',
                            'updated_at'       => $dateTime
                        );

                        $arrTrans = array(
                            'status'     => 'Dibatalkan',
                            'akun_staff' => 'sistem',
                            'nama_staff' => 'Payment gateway',
                            'updated_at' => $dateTime
                        );

                        if ($updateBills == TRUE) {

                            $updatePaymens = $this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('nomor_invoice' => $invoiceNumber));

                            if ($updatePaymens == TRUE) {

                                $updatesTrans = $this->M_Main->_update('tbl_data_transaksi', $arrTrans, array('nomor_invoice' => $invoiceNumber));

                                if ($updatesTrans == TRUE) {

                                    $arrSnaps = array(
                                        'status' => $status,
                                        'updated_at' => $dateTime
                                    );

                                    $this->M_Main->_update('tbl_data_token', $arrSnaps, array('nomor_invoice' => $invoiceNumber));

                                    $this->_createNotifApp('payment_abort', $studentID, $paymentID, $invoiceNumber, $paymentTotal);

                                    $this->_createNotifEmail('payment_abort', $paymentID, $invoiceNumber, $paymentTotal);

                                    $Logs = array(
                                        'id' => "Kode [$invoiceNumber]",
                                        'nama_akun' => 'sistem',
                                        'nama_lengkap' => 'Payment Gateway',
                                        'keterangan' => 'Berhasil membatalkan pembayaran tagihan',
                                        'waktu' => $dateTime,
                                        'ip_address' => $this->input->ip_address(),
                                        'status' => 'Berhasil'
                                    );

                                    $this->M_Main->_add('tbl_data_log', $Logs);

                                    $this->cache->delete('_countPayments');

                                    return $this->output->set_status_header(200);
                                } else {

                                    $Logs = array(
                                        'id' => "Kode [$orderID]",
                                        'nama_akun' => 'sistem',
                                        'nama_lengkap' => 'Payment Gateway',
                                        'keterangan' => 'Gagal membatalkan pembayaran tagihan, dengan alasan tidak dapat memproses data transaksi',
                                        'waktu' => $dateTime,
                                        'ip_address' => $this->input->ip_address(),
                                        'status' => 'Gagal'
                                    );

                                    $this->M_Main->_add('tbl_data_log', $Logs);

                                    return $this->output->set_status_header(500);
                                }
                            } else {

                                $Logs = array(
                                    'id' => "Kode [$orderID]",
                                    'nama_akun' => 'sistem',
                                    'nama_lengkap' => 'Payment Gateway',
                                    'keterangan' => 'Gagal membatalkan pembayaran tagihan, dengan alasan tidak dapat memproses data pembayaran',
                                    'waktu' => $dateTime,
                                    'ip_address' => $this->input->ip_address(),
                                    'status' => 'Gagal'
                                );

                                $this->M_Main->_add('tbl_data_log', $Logs);

                                return $this->output->set_status_header(500);
                            }
                        } else {

                            $Logs = array(
                                'id' => "Kode [$orderID]",
                                'nama_akun' => 'sistem',
                                'nama_lengkap' => 'Payment Gateway',
                                'keterangan' => 'Gagal membatalkan pembayaran tagihan, dengan alasan tidak dapat memproses data tagihan',
                                'waktu' => $dateTime,
                                'ip_address' => $this->input->ip_address(),
                                'status' => 'Gagal'
                            );

                            $this->M_Main->_add('tbl_data_log', $Logs);

                            return $this->output->set_status_header(500);
                        }
                    } else {

                        $Logs = array(
                            'id' => "Kode [$orderID]",
                            'nama_akun' => 'sistem',
                            'nama_lengkap' => 'Payment Gateway',
                            'keterangan' => 'Gagal membatalkan pembayaran tagihan, dengan alasan data tagihan tidak dapat ditemukan',
                            'waktu' => $dateTime,
                            'ip_address' => $this->input->ip_address(),
                            'status' => 'Gagal'
                        );

                        $this->M_Main->_add('tbl_data_log', $Logs);

                        return $this->output->set_status_header(500);
                    }
                }
            } else {

                if ($paymentStatus != 'Lunas') {

                    $arrPayments = array(
                        'status'            => 'Dibatalkan',
                        'alasan_pembatalan' => $reason,
                        'waktu_pembatalan'  => $dateTime,
                        'akun_staff'        => 'sistem',
                        'nama_staff'        => 'Payment Gateway',
                        'updated_at'        => $dateTime
                    );

                    $arrTrans = array(
                        'id_siswa'           => $studentID,
                        'id_pembayaran'      => $paymentID,
                        'id_tagihan'         => $billID,
                        'kode_tagihan'       => $billCode,
                        'kode_pembayaran'    => $paymentCode,
                        'kode_transaksi'     => $transCode,
                        'kode_kelas'         => $classCode,
                        'nis'                => $studentNIS,
                        'nama_siswa'         => $studentName,
                        'nama_kelas'         => $className,
                        'jurusan'            => $classMajor,
                        'tahun_ajaran'       => $classYear,
                        'nomor_invoice'      => $invoiceNumber,
                        'pembayaran_tagihan' => $paymentBill,
                        'total_pembayaran'   => $paymentTotal,
                        'metode_pembayaran'  => 'Non-Tunai',
                        'pilihan_pembayaran' => $paymentBank,
                        'waktu_transaksi'    => $transTime,
                        'tanggal_transaksi'  => $transDate,
                        'status'             => 'Dibatalkan',
                        'akun_staff'         => 'sistem',
                        'nama_staff'         => 'Payment Gateway',
                        'created_at'         => $dateTime
                    );

                    $updatePayments = $this->M_Main->_update('tbl_data_pembayaran', $arrPayments, array('nomor_invoice' => $invoiceNumber));

                    if ($updatePayments == TRUE) {

                        $inputTrans = $this->M_Main->_add('tbl_data_transaksi', $arrTrans);

                        if ($inputTrans == TRUE) {

                            $arrSnaps = array(
                                'status' => $status,
                                'updated_at' => $dateTime
                            );

                            $this->M_Main->_update('tbl_data_token', $arrSnaps, array('nomor_invoice' => $invoiceNumber));

                            $this->_createNotifApp('payment_cancellation', $studentID, $paymentID, $invoiceNumber, $paymentTotal);

                            $this->_createNotifEmail('payment_cancellation', $paymentID, $invoiceNumber, $paymentTotal);

                            $Logs = array(
                                'id' => "Kode [$invoiceNumber]",
                                'nama_akun' => 'sistem',
                                'nama_lengkap' => 'Payment Gateway',
                                'keterangan' => 'Berhasil membatalkan status pembayaran online',
                                'waktu' => $dateTime,
                                'ip_address' => $this->input->ip_address(),
                                'status' => 'Berhasil'
                            );

                            $this->M_Main->_add('tbl_data_log', $Logs);

                            $this->cache->delete('_countPayments');

                            return $this->output->set_status_header(200);
                        } else {

                            $Logs = array(
                                'id' => "Kode [$orderID]",
                                'nama_akun' => 'sistem',
                                'nama_lengkap' => 'Payment Gateway',
                                'keterangan' => 'Gagal membatalkan status pembayaran online, dengan alasan tidak dapat memproses data transaksi',
                                'waktu' => $dateTime,
                                'ip_address' => $this->input->ip_address(),
                                'status' => 'Gagal'
                            );

                            $this->M_Main->_add('tbl_data_log', $Logs);

                            return $this->output->set_status_header(500);
                        }
                    } else {

                        $Logs = array(
                            'id' => "Kode [$orderID]",
                            'nama_akun' => 'sistem',
                            'nama_lengkap' => 'Payment Gateway',
                            'keterangan' => 'Gagal membatalkan status pembayaran online, dengan alasan tidak dapat memproses data pembayaran',
                            'waktu' => $dateTime,
                            'ip_address' => $this->input->ip_address(),
                            'status' => 'Gagal'
                        );

                        $this->M_Main->_add('tbl_data_log', $Logs);

                        return $this->output->set_status_header(500);
                    }
                } else {

                    $Logs = array(
                        'id' => "Kode [$orderID]",
                        'nama_akun' => 'sistem',
                        'nama_lengkap' => 'Payment Gateway',
                        'keterangan' => 'Gagal membatalkan status pembayaran online, dengan alasan invoice sudah berstatus lunas',
                        'waktu' => $dateTime,
                        'ip_address' => $this->input->ip_address(),
                        'status' => 'Gagal'
                    );

                    $this->M_Main->_add('tbl_data_log', $Logs);

                    return $this->output->set_status_header(200);
                }
            }
        } else {

            $Logs = array(
                'id' => "Kode [$orderID]",
                'nama_akun' => 'sistem',
                'nama_lengkap' => 'Payment Gateway',
                'keterangan' => 'Gagal membatalkan pembayaran tagihan, dengan alasan data invoice tidak dapat ditemukan',
                'waktu' => $dateTime,
                'ip_address' => $this->input->ip_address(),
                'status' => 'Gagal'
            );

            $this->M_Main->_add('tbl_data_log', $Logs);

            return $this->output->set_status_header(500);
        }
    }

    private function _checkSignature($notif)
    {
        $data = $notif->order_id;
        $data .= $notif->status_code;
        $data .= $notif->gross_amount;
        $data .= config_item('midtrans.serverKey');
        $key = hash('sha512', $data);

        return ($notif->signature_key === $key) ? TRUE : FALSE;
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
                    'id_siswa'       => $studentID,
                    'id_pembayaran' => $paymentID,
                    'kode_data'        => $invoiceNumber,
                    'judul'            => 'Invoice Pembayaran Tagihan',
                    'konten'        => 'Pembayaran tagihan Anda sebesar Rp. ' . number_format($paymentTotal) . ', dengan nomor invoice ' . $invoiceLink . ' telah terkonfirmasi.',
                    'status'        => 1,
                    'waktu'            => date('Y-m-d H:i:s')
                );

                $this->M_Main->_add('tbl_data_notifikasi', $arrNotifs);
            } elseif ($template == 'payment_cancellation') {

                $arrNotifs = array(
                    'id_siswa'       => $studentID,
                    'id_pembayaran' => $paymentID,
                    'kode_data'        => $invoiceNumber,
                    'judul'            => 'Invoice Pembayaran Tagihan',
                    'konten'        => 'Invoice pembayaran tagihan dengan nomor ' . $invoiceLink . ' telah dibatalkan.',
                    'status'        => 1,
                    'waktu'            => date('Y-m-d H:i:s')
                );

                $this->M_Main->_add('tbl_data_notifikasi', $arrNotifs);
            } elseif ($template == 'payment_abort') {

                $arrNotifs = array(
                    'id_siswa'       => $studentID,
                    'id_pembayaran' => $paymentID,
                    'kode_data'        => $invoiceNumber,
                    'judul'            => 'Pembatalan Pembayaran Tagihan',
                    'konten'        => 'Pembayaran tagihan Anda sebesar Rp. ' . number_format($paymentTotal) . ', dengan kode pembayaran ' . $invoiceNumber . ' telah dibatalkan.',
                    'status'        => 1,
                    'waktu'            => date('Y-m-d H:i:s')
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

                    $data['appData']        = $this->M_Main->_getApps();
                    $data['studentName']   = $studentName;
                    $data['invoiceNumber'] = $invoiceNumber;
                    $data['paymentBill']   = $paymentBill;
                    $data['paymentTotal']  = $paymentTotal;
                    $data['paymentMethod'] = $paymentMethod;
                    $data['paymentBank']   = $paymentBank;
                    $data['paymentTime']   = $paymentTime;
                    $data['paymentStatus'] = $paymentStatus;
                    $data['paymentSystem'] = $paymentSystem;

                    $emailSend       = TRUE;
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

                    $data['appData']         = $this->M_Main->_getApps();
                    $data['studentName']    = $studentName;
                    $data['invoiceNumber']  = $invoiceNumber;
                    $data['paymentBill']    = $paymentBill;
                    $data['paymentTotal']   = $paymentTotal;
                    $data['paymentMethod']  = $paymentMethod;
                    $data['canceledTime']   = $canceledTime;
                    $data['paymentStatus']  = $paymentStatus;
                    $data['canceledReason'] = $canceledReason;
                    $data['paymentSystem']  = $paymentSystem;

                    $emailSend       = TRUE;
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

                    $data['appData']         = $this->M_Main->_getApps();
                    $data['studentName']    = $studentName;
                    $data['invoiceNumber']  = $invoiceNumber;
                    $data['paymentBill']    = $paymentBill;
                    $data['paymentTotal']   = $paymentTotal;
                    $data['paymentMethod']  = $paymentMethod;
                    $data['canceledTime']   = $canceledTime;
                    $data['paymentStatus']  = $paymentStatus;
                    $data['canceledReason'] = $canceledReason;
                    $data['paymentSystem']  = $paymentSystem;

                    $emailSend       = TRUE;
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
                    $emailBody        = $this->load->view("Admin/includes/email/$template", $data, TRUE);

                    $config['mailtype']     = 'html';
                    $config['protocol']     = 'smtp';
                    $config['smtp_host']    = $emailHost;
                    $config['smtp_user']    = $emailSender;
                    $config['smtp_pass']     = $emailPassword;
                    $config['smtp_port']     = $emailPort;
                    $config['newline']       = "\n";
                    $config['charset']       = 'iso-8859-1';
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

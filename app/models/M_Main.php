<?php defined('BASEPATH') or exit('No direct script access allowed');


class M_Main extends CI_Model
{
    private $DataPengguna       = 'tbl_data_pengguna';
    private $DataAplikasi       = 'tbl_aplikasi';
    private $DataSekolah        = 'tbl_data_sekolah';
    private $DataSiswa          = 'tbl_data_siswa';
    private $DataTagihan        = 'tbl_data_tagihan';
    private $Notifikasi         = 'tbl_data_notifikasi';

    public function __construct()
    {
        parent::__construct();
        $this->load->driver('cache', array('adapter' => 'file'));
    }

    public function _add($Table, $Data)
    {
        $this->db->insert($Table, $Data);

        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }

    public function _get($Table, $Fields = NULL, $Limit = NULL, $Order = NULL)
    {
        if ($Limit != NULL) {

            $this->db->limit($Limit);
        }

        if ($Fields != NULL) {

            $this->db->select($Fields);
        }

        if ($Order != NULL) {

            $this->db->order_by($Order);
        }

        return $this->db->get($Table);
    }

    public function _update($Table, $Data, $Params = NULL)
    {
        if ($Params != NULL) {

            $this->db->where($Params);
        }

        $this->db->update($Table, $Data);

        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }

    public function _updates($Table, $Data, $Key, $Value, $Params = NULL, $Option = TRUE)
    {
        if ($Params != NULL) {
            
            $this->db->where($Params);
        }

        $this->db->where_in($Key, $Value, $Option);
        $this->db->update($Table, $Data);

        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }

    public function _updatesWithOr($Table, $Data, $Params, $Params2, $Key, $Value)
    {
        $this->db->where($Params);
        $this->db->or_where($Params2);
        $this->db->where_in($Key, $Value);
        $this->db->update($Table, $Data);

        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }

    public function _delete($Table, $Params)
    {
        $this->db->where($Params);
        $this->db->delete($Table);

        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }

    public function _deletes($Table, $Field, $Value)
    {
        $this->db->where_in($Field, $Value);
        $this->db->delete($Table);

        return $this->db->affected_rows();
    }

    public function _empty($Table)
    {
        $this->db->empty_table($Table);

        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }

    public function _specific($Table, $Fields, $Params = NULL, $Limit = NULL, $Order = NULL)
    {
        if ($Limit != NULL) {

            $this->db->limit($Limit);
        }

        if ($Params != NULL) {

            $this->db->where($Params);
        }

        if ($Order != NULL) {

            $this->db->order_by($Order);
        }

        $this->db->select($Fields);

        return $this->db->get($Table);
    }

    public function _specificIn($Table, $Key, $Value, $Fields = NULL, $Limit = NULL, $Option = TRUE)
    {
        if ($Limit != NULL) {

            $this->db->limit($Limit);
        }

        if ($Fields != NULL) {

            $this->db->select($Fields);
        }

        $this->db->where_in($Key, $Value, $Option);

        return $this->db->get($Table);
    }

    public function _specificInWithParams($Table, $Key, $Value, $Params, $Fields = NULL, $Limit = NULL)
    {
        if ($Limit != NULL) {

            $this->db->limit($Limit);
        }

        if ($Fields != NULL) {

            $this->db->select($Fields);
        }

        $this->db->where_in($Key, $Value, FALSE);
        $this->db->where($Params);

        return $this->db->get($Table);
    }

    public function _specificInOr($Table, $Params, $Params2, $Key, $Value, $Fields = NULL, $Limit = NULL)
    {
        if ($Limit != NULL) {

            $this->db->limit($Limit);
        }

        if ($Fields != NULL) {

            $this->db->select($Fields);
        }

        $this->db->where($Params);
        $this->db->or_where($Params2);
        $this->db->where_in($Key, $Value);

        return $this->db->get($Table);
    }
    
    public function _specificOr($Table, $Params, $Params2, $Fields = NULL, $Limit = NULL)
    {
        if ($Limit != NULL) {

            $this->db->limit($Limit);
        }

        if ($Fields != NULL) {

            $this->db->select($Fields);
        }
        
        $this->db->where($Params);
        $this->db->or_where($Params2);

        return $this->db->get($Table);
    }

    public function _joinIn($Table, $Table2, $Key, $Field, $Value, $Fields = NULL, $Limit = NULL, $Option = TRUE)
    {
        if ($Limit != NULL) {

            $this->db->limit($Limit);
        }

        if ($Fields != NULL) {

            $this->db->select($Fields);
        }

        $this->db->join($Table2, $Key);
        $this->db->where_in($Field, $Value, $Option);

        return $this->db->get($Table);
    }

    public function _import($Table, $Data)
    {
        $this->db->on_duplicate($Table, $Data);

        return $this->db->affected_rows();
    }

    public function _export($Table, $Where, $Order)
    {
        if ($Where == 'none' && $Order == 'none') {

            $query = $this->db->query("SELECT * FROM $Table");
        } elseif ($Where == 'none') {

            $query = $this->db->query("SELECT * FROM $Table $Order");
        } elseif ($Order == 'none') {

            $query = $this->db->query("SELECT * FROM $Table $Where");
        } else {

            $query = $this->db->query("SELECT * FROM $Table $Where $Order");
        }

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    public function _getSum($Table, $Field, $Params = NULL)
    {
        if ($Params != NULL) {

            $this->db->where($Params);
        }

        $this->db->select_sum($Field);

        $Query = $this->db->get($Table);

        if ($Query->num_rows() == 1) {

            foreach ($Query->result() as $value) {

                return $value->$Field;
            }
        } else {

            return 0;
        }
    }

    public function _getForm($Field)
    {
        if ($this->session->userdata('userRole') == 'Admin') {

            $this->db->where('kode_kelas', $this->session->userdata('userClass'));
        }

        $this->db->select($Field);
        $this->db->group_by($Field);

        return $this->db->get('tbl_data_kelas');
    }

    public function _groups($Table, $Field, $Params = NULL, $Filter = FALSE)
    {
        if ($Filter == TRUE) {

            if ($this->session->userdata('userRole') == 'Admin') {

                $this->db->where('kode_kelas', $this->session->userdata('userClass'));
            }
        }

        if ($Params != NULL) {

            $this->db->where($Params);
        }

        $this->db->select($Field);
        $this->db->group_by($Field);

        return $this->db->get($Table);
    }

    public function _countPayments()
    {
        if ($this->cache->get('_countPayments')) {

            $Result = $this->cache->get('_countPayments');

            return $Result;
        } else {

            $Result = array(
                'Unpaids' => $this->_getPayments(1),
                'Pendings' => $this->_getPayments(2)
            );

            $this->cache->file->save('_countPayments', $Result, 3600);

            return $Result;
        }
    }

    public function _getApps()
    {
        if ($this->cache->get('_getApps')) {

            $Result = $this->cache->get('_getApps');

            return $Result;
        } else {

            $Query = $this->db->query("SELECT * FROM $this->DataAplikasi AT JOIN $this->DataSekolah LIMIT 1");

            if ($Query->num_rows() == 1) {

                foreach ($Query->result() as $value) {

                    $Result = array(
                        'appTitle' => $value->judul_aplikasi,
                        'appName' => $value->nama_aplikasi,
                        'appLogo' => $value->logo_aplikasi,
                        'appGHL' => $value->gambar_halaman_login,
                        'appJHU' => $value->judul_halaman_umum,
                        'appJHA' => $value->judul_halaman_admin,
                        'schName' => $value->nama_sekolah,
                        'schLogo' => $value->logo_sekolah,
                        'schEmail' => $value->alamat_email,
                        'schPhone' => $value->nomor_telepon,
                        'schAddress' => $value->alamat_sekolah
                    );
                }
            } else {

                $Result = array(
                    'appTitle' => 'APPS ' . date('Y'),
                    'appName' => 'Aplikasi Pengelolaan Pembayaran Siswa',
                    'appLogo' => 'logo.png',
                    'appGHL' => 'login.jpg',
                    'appJHU' => 'APPS ' . date('Y'),
                    'appJHA' => 'Admin Panel APPS ' . date('Y'),
                    'schName' => 'Sekolah Nusa Bangsa',
                    'schLogo' => 'logo.png',
                    'schEmail' => 'email@example.com',
                    'schPhone' => '08123456789',
                    'schAddress' => 'Jl. Nusa Bangsa No.17'
                );
            }

            $this->cache->file->save('_getApps', $Result, 28800);

            return $Result;
        }
    }

    private function _getPayments($Options)
    {
        $this->db->limit(99);
        $this->db->select('id_data');

        if ($Options == 1) {

            $this->db->where('status', 'Menunggu Pembayaran');
        } elseif ($Options == 2) {

            $this->db->where('status', 'Menunggu Konfirmasi');
        } else {

            $this->db->where('status', 'Menunggu Pembayaran');
        }

        $result = $this->db->get('tbl_data_pembayaran')->num_rows();

        if ($result <= 99) {

            return $result;
        } else {

            return '99+';
        }
    }

    public function _clearNull($Options)
    {
        if ($Options == 1) {

            $Query = $this->db->query("Delete FROM $this->DataSiswa WHERE id_pembayaran IS NULL AND nis IS NULL AND nama_siswa IS NULL");
        } elseif ($Options == 2) {

            $Query = $this->db->query("Delete FROM $this->DataPengguna WHERE level = 'Member' AND id_pembayaran IS NULL AND nis IS NULL AND nama_lengkap IS NULL");
        } elseif ($Options == 3) {

            $Query = $this->db->query("Delete FROM $this->DataTagihan WHERE id_siswa IS NULL AND id_pembayaran IS NULL AND nama_siswa IS NULL AND kode_label_1 IS NULL");
        } else {

            $Query = FALSE;
        }

        return $Query;
    }

    public function _countNotif($StudentID, $PaymentID)
    {
        $getSystem = $this->_specific('tbl_sistem', 'notifikasi_aplikasi', NULL, 1);

        if ($getSystem->num_rows() == 1) {

            foreach ($getSystem->result() as $value) {

                $AppNotif = $value->notifikasi_aplikasi;
            }

            if ($AppNotif == 1) {

                $this->db->limit(11);
                $this->db->select('id_data');
                $this->db->where(array('id_siswa' => $StudentID, 'id_pembayaran' => $PaymentID, 'status' => '1'));

                $Query = $this->db->get($this->Notifikasi)->num_rows();

                if ($Query <= 10) {

                    return $Query;
                } else {

                    return '10+';
                }
            } else {

                return 0;
            }
        } else {

            return 0;
        }
    }

    public function cTransData($ClassCode, $StudentID, $TransStatus, $DateFrom, $DateTo, $printType)
    {
        $userName = $this->session->userdata('userName');

        if ($printType == 'type-1') {

            $AddStaffName = "AND akun_staff = '$userName'";
        } else {

            $AddStaffName = '';
        }

        if ($ClassCode == 'Semua') {

            if ($TransStatus == 'Semua') {

                $query = $this->db->query("SELECT * FROM tbl_data_transaksi WHERE tanggal_transaksi BETWEEN '$DateFrom' AND '$DateTo' $AddStaffName");
            } else {

                $query = $this->db->query("SELECT * FROM tbl_data_transaksi WHERE status = '$TransStatus' $AddStaffName AND tanggal_transaksi BETWEEN '$DateFrom' AND '$DateTo'");
            }
        } else {

            if ($StudentID == 'Semua') {

                if ($TransStatus == 'Semua') {

                    $query = $this->db->query("SELECT * FROM tbl_data_transaksi WHERE kode_kelas = '$ClassCode' $AddStaffName AND tanggal_transaksi BETWEEN '$DateFrom' AND '$DateTo'");
                } else {

                    $query = $this->db->query("SELECT * FROM tbl_data_transaksi WHERE kode_kelas = '$ClassCode' AND status = '$TransStatus' $AddStaffName AND tanggal_transaksi BETWEEN '$DateFrom' AND '$DateTo'");
                }
            } else {

                if ($TransStatus == 'Semua') {

                    $query = $this->db->query("SELECT * FROM tbl_data_transaksi WHERE id_siswa = '$StudentID' AND $AddStaffName tanggal_transaksi BETWEEN '$DateFrom' AND '$DateTo'");
                } else {

                    $query = $this->db->query("SELECT * FROM tbl_data_transaksi WHERE id_siswa = '$StudentID' AND status = '$TransStatus' $AddStaffName AND tanggal_transaksi BETWEEN '$DateFrom' AND '$DateTo'");
                }
            }
        }

        return $query->num_rows();
    }

    public function cPaymentTotal($ClassCode, $StudentID, $DateFrom, $DateTo, $printType)
    {
        $userName = $this->session->userdata('userName');

        if ($printType == 'type-1') {

            $AddStaffName = "AND akun_staff = '$userName'";
        } else {

            $AddStaffName = '';
        }

        if ($ClassCode == 'Semua') {

            $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND tanggal_pembayaran BETWEEN '$DateFrom' AND '$DateTo' $AddStaffName");
        } else {

            if ($StudentID == 'Semua') {

                $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_kelas = '$ClassCode' $AddStaffName AND tanggal_pembayaran BETWEEN '$DateFrom' AND '$DateTo'");
            } else {

                $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND id_siswa = '$StudentID' $AddStaffName AND tanggal_pembayaran BETWEEN '$DateFrom' AND '$DateTo'");
            }
        }

        return $query->num_rows();
    }

    public function cBillingData($ClassCode, $StudentID, $BillStatus, $BillPeriod)
    {
        if ($ClassCode == 'Semua') {

            if ($BillStatus == 'Semua') {

                if ($BillPeriod == 'Semua') {

                    $query = $this->db->query("SELECT * FROM $this->DataTagihan");
                } else {

                    $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE periode = '$BillPeriod'");
                }
            } else {

                if ($BillPeriod == 'Semua') {

                    $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE status_tagihan = '$BillStatus'");
                } else {

                    $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE status_tagihan = '$BillStatus' AND periode = '$BillPeriod'");
                }
            }
        } else {

            if ($StudentID == 'Semua') {

                if ($BillStatus == 'Semua') {

                    if ($BillPeriod == 'Semua') {

                        $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE kode_kelas = '$ClassCode'");
                    } else {

                        $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE kode_kelas = '$ClassCode' AND periode = '$BillPeriod'");
                    }
                } else {

                    if ($BillPeriod == 'Semua') {

                        $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE kode_kelas = '$ClassCode' AND status_tagihan = '$BillStatus'");
                    } else {

                        $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE kode_kelas = '$ClassCode' AND status_tagihan = '$BillStatus' AND periode = '$BillPeriod'");
                    }
                }
            } else {

                if ($BillStatus == 'Semua') {

                    if ($BillPeriod == 'Semua') {

                        $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE id_siswa = '$StudentID'");
                    } else {

                        $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE id_siswa = '$StudentID' AND periode = '$BillPeriod'");
                    }
                } else {

                    if ($BillPeriod == 'Semua') {

                        $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE id_siswa = '$StudentID' AND status_tagihan = '$BillStatus'");
                    } else {

                        $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE id_siswa = '$StudentID' AND status_tagihan = '$BillStatus' AND periode = '$BillPeriod'");
                    }
                }
            }
        }

        return $query->num_rows();
    }

    public function cIncomePDTotal($ClassCode, $StudentID, $IncomePerDay, $printType)
    {
        $userName = $this->session->userdata('userName');

        if ($printType == 'type-1') {

            $AddStaffName = "AND akun_staff = '$userName'";
        } else {

            $AddStaffName = '';
        }

        if ($ClassCode == 'Semua') {

            $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND tanggal_pembayaran = '$IncomePerDay' $AddStaffName");
        } else {

            if ($StudentID == 'Semua') {

                $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_kelas = '$ClassCode' AND tanggal_pembayaran = '$IncomePerDay' $AddStaffName");
            } else {

                $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND id_siswa = '$StudentID' AND tanggal_pembayaran = '$IncomePerDay' $AddStaffName");
            }
        }

        return $query->num_rows();
    }

    public function cIncomePMTotal($ClassCode, $StudentID, $IncomePerMonth, $IncomeYear, $printType)
    {
        $userName = $this->session->userdata('userName');

        if ($printType == 'type-1') {

            $AddStaffName = "AND akun_staff = '$userName'";
        } else {

            $AddStaffName = '';
        }

        $MonthYear = $IncomeYear . '-' . $IncomePerMonth;

        if ($ClassCode == 'Semua') {

            $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND bulan_pembayaran = '$MonthYear' $AddStaffName");
        } else {

            if ($StudentID == 'Semua') {

                $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_kelas = '$ClassCode' AND bulan_pembayaran = '$MonthYear' $AddStaffName");
            } else {

                $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND id_siswa = '$StudentID' AND bulan_pembayaran = '$MonthYear' $AddStaffName");
            }
        }

        return $query->num_rows();
    }

    public function cIncomePYTotal($ClassCode, $StudentID, $IncomeYear, $printType)
    {
        $userName = $this->session->userdata('userName');

        if ($printType == 'type-1') {

            $AddStaffName = "AND akun_staff = '$userName'";
        } else {

            $AddStaffName = '';
        }
        if ($ClassCode == 'Semua') {

            $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND tahun_pembayaran = '$IncomeYear' $AddStaffName");
        } else {

            if ($StudentID == 'Semua') {

                $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_kelas = '$ClassCode' AND tahun_pembayaran = '$IncomeYear' $AddStaffName");
            } else {

                $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND id_siswa = '$StudentID' AND tahun_pembayaran = '$IncomeYear' $AddStaffName");
            }
        }

        return $query->num_rows();
    }

    public function cIncomePBTTotal($BillTag, $ClassCode, $StudentID)
    {
        if ($ClassCode == 'Semua') {

            $getBill = $this->db->query("SELECT * FROM $this->DataTagihan WHERE kode_label_1 = '$BillTag' OR kode_label_2 = '$BillTag' OR kode_label_3 = '$BillTag' OR kode_label_4 = '$BillTag' OR kode_label_5 = '$BillTag'");
        } else {

            if ($StudentID == 'Semua') {

                $getBill = $this->db->query("SELECT * FROM $this->DataTagihan WHERE kode_kelas = '$ClassCode' AND kode_label_1 = '$BillTag' OR kode_label_2 = '$BillTag' OR kode_label_3 = '$BillTag' OR kode_label_4 = '$BillTag' OR kode_label_5 = '$BillTag'");
            } else {

                $getBill = $this->db->query("SELECT * FROM $this->DataTagihan WHERE id_siswa = '$StudentID' AND kode_label_1 = '$BillTag' OR kode_label_2 = '$BillTag' OR kode_label_3 = '$BillTag' OR kode_label_4 = '$BillTag' OR kode_label_5 = '$BillTag'");
            }
        }

        return $getBill->num_rows();
    }

    public function gTransData($ClassCode, $StudentID, $TransStatus, $DateFrom, $DateTo, $printType)
    {
        $userName = $this->session->userdata('userName');

        if ($printType == 'type-1') {

            $AddStaffName = "AND akun_staff = '$userName'";
        } else {

            $AddStaffName = '';
        }

        if ($ClassCode == 'Semua') {

            if ($TransStatus == 'Semua') {

                $query = $this->db->query("SELECT * FROM tbl_data_transaksi WHERE tanggal_transaksi BETWEEN '$DateFrom' AND '$DateTo' $AddStaffName");
            } else {

                $query = $this->db->query("SELECT * FROM tbl_data_transaksi WHERE status = '$TransStatus' $AddStaffName AND tanggal_transaksi BETWEEN '$DateFrom' AND '$DateTo'");
            }
        } else {

            if ($StudentID == 'Semua') {

                if ($TransStatus == 'Semua') {

                    $query = $this->db->query("SELECT * FROM tbl_data_transaksi WHERE kode_kelas = '$ClassCode' $AddStaffName AND tanggal_transaksi BETWEEN '$DateFrom' AND '$DateTo'");
                } else {

                    $query = $this->db->query("SELECT * FROM tbl_data_transaksi WHERE kode_kelas = '$ClassCode' AND status = '$TransStatus' $AddStaffName AND tanggal_transaksi BETWEEN '$DateFrom' AND '$DateTo'");
                }
            } else {

                if ($TransStatus == 'Semua') {

                    $query = $this->db->query("SELECT * FROM tbl_data_transaksi WHERE id_siswa = '$StudentID' AND $AddStaffName tanggal_transaksi BETWEEN '$DateFrom' AND '$DateTo'");
                } else {

                    $query = $this->db->query("SELECT * FROM tbl_data_transaksi WHERE id_siswa = '$StudentID' AND status = '$TransStatus' $AddStaffName AND tanggal_transaksi BETWEEN '$DateFrom' AND '$DateTo'");
                }
            }
        }

        if ($query->num_rows() > 0) {

            foreach ($query->result() as $data) {

                $result[] = $data;
            }

            return $result;
        } else {

            return false;
        }
    }

    public function gPaymentData($ClassCode, $StudentID, $DateFrom, $DateTo, $printType)
    {
        $userName = $this->session->userdata('userName');

        if ($printType == 'type-1') {

            $AddStaffName = "AND akun_staff = '$userName'";
        } else {

            $AddStaffName = '';
        }

        if ($ClassCode == 'Semua') {

            $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND tanggal_pembayaran BETWEEN '$DateFrom' AND '$DateTo' $AddStaffName");
        } else {

            if ($StudentID == 'Semua') {

                $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_kelas = '$ClassCode' $AddStaffName AND tanggal_pembayaran BETWEEN '$DateFrom' AND '$DateTo'");
            } else {

                $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND id_siswa = '$StudentID' $AddStaffName AND tanggal_pembayaran BETWEEN '$DateFrom' AND '$DateTo'");
            }
        }

        if ($query->num_rows() > 0) {

            foreach ($query->result() as $data) {

                $result[] = $data;
            }

            return $result;
        } else {

            return false;
        }
    }

    public function gBillingData($ClassCode, $StudentID, $BillStatus, $BillPeriod)
    {
        if ($ClassCode == 'Semua') {

            if ($BillStatus == 'Semua') {

                if ($BillPeriod == 'Semua') {

                    $query = $this->db->query("SELECT * FROM $this->DataTagihan ORDER BY id_siswa ASC");
                } else {

                    $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE periode = '$BillPeriod' ORDER BY id_siswa ASC");
                }
            } else {

                if ($BillPeriod == 'Semua') {

                    $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE status_tagihan = '$BillStatus' ORDER BY id_siswa ASC");
                } else {

                    $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE status_tagihan = '$BillStatus' AND periode = '$BillPeriod' ORDER BY id_siswa ASC");
                }
            }
        } else {

            if ($StudentID == 'Semua') {

                if ($BillStatus == 'Semua') {

                    if ($BillPeriod == 'Semua') {

                        $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE kode_kelas = '$ClassCode' ORDER BY id_siswa ASC");
                    } else {

                        $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE kode_kelas = '$ClassCode' AND periode = '$BillPeriod' ORDER BY id_siswa ASC");
                    }
                } else {

                    if ($BillPeriod == 'Semua') {

                        $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE kode_kelas = '$ClassCode' AND status_tagihan = '$BillStatus'");
                    } else {

                        $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE kode_kelas = '$ClassCode' AND status_tagihan = '$BillStatus' AND periode = '$BillPeriod'");
                    }
                }
            } else {

                if ($BillStatus == 'Semua') {

                    if ($BillPeriod == 'Semua') {

                        $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE id_siswa = '$StudentID'");
                    } else {

                        $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE id_siswa = '$StudentID' AND periode = '$BillPeriod'");
                    }
                } else {

                    if ($BillPeriod == 'Semua') {

                        $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE id_siswa = '$StudentID' AND status_tagihan = '$BillStatus'");
                    } else {

                        $query = $this->db->query("SELECT * FROM $this->DataTagihan WHERE id_siswa = '$StudentID' AND status_tagihan = '$BillStatus' AND periode = '$BillPeriod'");
                    }
                }
            }
        }

        if ($query->num_rows() > 0) {

            foreach ($query->result() as $data) {

                $result[] = $data;
            }

            return $result;
        } else {

            return false;
        }
    }

    public function gIncomePDTotal($ClassCode, $StudentID, $IncomePerDay, $printType)
    {
        $userName = $this->session->userdata('userName');

        if ($printType == 'type-1') {

            $AddStaffName = "AND akun_staff = '$userName'";
        } else {

            $AddStaffName = '';
        }

        if ($ClassCode == 'Semua') {

            $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND tanggal_pembayaran = '$IncomePerDay' $AddStaffName ORDER BY waktu_pembayaran ASC");
        } else {

            if ($StudentID == 'Semua') {

                $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_kelas = '$ClassCode' AND tanggal_pembayaran = '$IncomePerDay' $AddStaffName ORDER BY waktu_pembayaran ASC");
            } else {

                $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND id_siswa = '$StudentID' AND tanggal_pembayaran = '$IncomePerDay' $AddStaffName ORDER BY waktu_pembayaran ASC");
            }
        }

        if ($query->num_rows() > 0) {

            foreach ($query->result() as $data) {

                $result[] = $data;
            }

            return $result;
        } else {

            return false;
        }
    }

    public function gIncomePMTotal($ClassCode, $StudentID, $IncomePerMonth, $IncomeYear, $printType)
    {
        $userName = $this->session->userdata('userName');

        if ($printType == 'type-1') {

            $AddStaffName = "AND akun_staff = '$userName'";
        } else {

            $AddStaffName = '';
        }

        $MonthYear = $IncomeYear . '-' . $IncomePerMonth;

        if ($ClassCode == 'Semua') {

            $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND bulan_pembayaran = '$MonthYear' $AddStaffName ORDER BY waktu_pembayaran ASC");
        } else {

            if ($StudentID == 'Semua') {

                $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_kelas = '$ClassCode' AND bulan_pembayaran = '$MonthYear' $AddStaffName ORDER BY waktu_pembayaran ASC");
            } else {

                $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND id_siswa = '$StudentID' AND bulan_pembayaran = '$MonthYear' $AddStaffName ORDER BY waktu_pembayaran ASC");
            }
        }

        if ($query->num_rows() > 0) {

            foreach ($query->result() as $data) {

                $result[] = $data;
            }

            return $result;
        } else {

            return false;
        }
    }

    public function gIncomePYTotal($ClassCode, $StudentID, $IncomeYear, $printType)
    {
        $userName = $this->session->userdata('userName');

        if ($printType == 'type-1') {

            $AddStaffName = "AND akun_staff = '$userName'";
        } else {

            $AddStaffName = '';
        }
        if ($ClassCode == 'Semua') {

            $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND tahun_pembayaran = '$IncomeYear' $AddStaffName ORDER BY waktu_pembayaran ASC");
        } else {

            if ($StudentID == 'Semua') {

                $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND kode_kelas = '$ClassCode' AND tahun_pembayaran = '$IncomeYear' $AddStaffName ORDER BY waktu_pembayaran ASC");
            } else {

                $query = $this->db->query("SELECT * FROM tbl_data_pembayaran WHERE status = 'Lunas' AND id_siswa = '$StudentID' AND tahun_pembayaran = '$IncomeYear' $AddStaffName ORDER BY waktu_pembayaran ASC");
            }
        }

        if ($query->num_rows() > 0) {

            foreach ($query->result() as $data) {

                $result[] = $data;
            }

            return $result;
        } else {

            return false;
        }
    }

    public function cStudentData($ClassCode)
    {
        $query = $this->db->query("SELECT * FROM tbl_data_siswa WHERE kode_kelas = '$ClassCode'");

        return $query->num_rows();
    }

    public function gStudentData($ClassCode)
    {
        $query = $this->db->query("SELECT * FROM tbl_data_siswa WHERE kode_kelas = '$ClassCode'");

        if ($query->num_rows() > 0) {

            foreach ($query->result() as $data) {

                $result[] = $data;
            }

            return $result;
        } else {

            return false;
        }
    }

    public function get_w_mms_data($Table, $Where, $Field, $Value)
    {
        $query = $this->db->query("SELECT * FROM $Table WHERE $Field IN($Value)");
        $this->db->where($Where);
        
        return $query;
    }

    public function insert_batch($Table, $Data)
    {
        $this->db->insert_batch($Table, $Data);
        return $this->db->affected_rows();
    }
}

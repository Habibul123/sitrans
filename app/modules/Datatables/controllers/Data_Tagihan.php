<?php defined('BASEPATH') or exit('No direct script access allowed');


class Data_Tagihan extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Data_Siswa');
        $this->load->model('M_Data_Tagihan');
    }

    public function index($URI_1)
    {
        if ($this->session->userdata('userLevel') == 'Admin') {

            $userRole = $this->session->userdata('userRole');

            if ($URI_1 == 0) {
                $BillStatus = 'Belum Lunas';
            } else {
                $BillStatus = 'Lunas';
            }

            $List   = $this->M_Data_Tagihan->get_datatables($BillStatus);
            $Data   = array();
            $Nomor  = $_POST['start'];
            $Quote  = "'";

            foreach ($List as $value) {

                $Nomor++;
                $BillID      = view($value->id_tagihan);
                $StudentID   = view($value->id_siswa);
                $StudentNIS  = view($value->nis);
                $StudentName = view($value->nama_siswa);
                $ClassName   = view($value->nama_kelas);
                $ClassMajor  = view($value->jurusan);
                $ClassYear   = view($value->tahun_ajaran);
                $BillMonth   = view($value->bulan);
                $BillYear    = view($value->tahun);
                $BillCost    = view($value->total_biaya);
                $AmountPaid  = view($value->jumlah_dibayar);
                $BillRest    = view($value->sisa_tagihan);
                $PaymentType = view($value->tipe_pembayaran);

                $ROW = array();

                if ($BillStatus == 'Belum Lunas') {

                    $ROW[]  = '
                        <center>
                            <label class="pos-rel">
                                <input type="checkbox" class="ace checkbox-1" name="BillID[]" value="' . $BillID . '">
                                <span class="lbl"></span>
                            </label>
                        </center>';

                    $ROW[] = "<center>$Nomor</center>";
                    $ROW[] = "<center>$StudentNIS</center>";
                    $ROW[] = $StudentName;
                    $ROW[] = $ClassName;
                    $ROW[] = $ClassMajor;
                    $ROW[] = "<center>$ClassYear</center>";
                    $ROW[] = "$BillMonth $BillYear";
                    $ROW[] = '<p class="text-right text-primary">Rp. ' . number_format($BillCost) . '</p>';
                    $ROW[] = '<p class="text-right text-success">Rp. ' . number_format($AmountPaid) . '</p>';
                    $ROW[] = '<p class="text-right text-danger">Rp. ' . number_format($BillRest) . '</p>';
                    $ROW[] = '
                        <center>
                            <div class="btn-group">
                                <a href="' . base_url("admin_panel/data_tagihan/$StudentID/detail_tagihan/$BillID") . '" class="btn btn-xs btn-primary" style="margin-right: 5px;" title="Lihat Detail" target="_blank">
                                    <i class="ace-icon fa fa-info-circle bigger-120"></i> Detail
                                </a>
                                <a href="' . base_url('admin_panel/data_tagihan/view/all/delete/' . encryptor('encrypt', $BillID)) . '" class="btn btn-xs btn-danger" onclick="return confirm(' . $Quote . 'Apakah Anda yakin akan menghapus data tagihan yang dipilih? ' . $Quote . ')" title="Hapus Tagihan">
                                    <i class="ace-icon fa fa-trash-o bigger-120"></i> Hapus
                                </a>
                            </div>
                        </center>';
                    
                } else {

                    $ROW[]  = '
                        <center>
                            <label class="pos-rel">
                                <input type="checkbox" class="ace checkbox-2" name="BillID[]" value="' . $BillID . '">
                                <span class="lbl"></span>
                            </label>
                        </center>';

                    $ROW[] = "<center>$Nomor</center>";
                    $ROW[] = "<center>$StudentNIS</center>";
                    $ROW[] = $StudentName;
                    $ROW[] = $ClassName;
                    $ROW[] = $ClassMajor;
                    $ROW[] = "<center>$ClassYear</center>";
                    $ROW[] = "$BillMonth $BillYear";
                    $ROW[] = '<p class="text-right text-primary">Rp. ' . number_format($BillCost) . '</p>';
                    $ROW[] = '<p class="text-right text-success">Rp. ' . number_format($AmountPaid) . '</p>';
                    $ROW[] = "<center>$PaymentType</center>";
                    $ROW[] = '
                        <center>
                            <div class="btn-group">
                                <a href="' . base_url("admin_panel/data_tagihan/$StudentID/detail_tagihan/$BillID") . '" class="btn btn-xs btn-primary" style="margin-right: 5px;" title="Lihat Detail" target="_blank">
                                    <i class="ace-icon fa fa-info-circle bigger-120"></i> Detail
                                </a>
                                <a href="' . base_url('admin_panel/data_tagihan/view/all/delete/' . encryptor('encrypt', $BillID)) . '" class="btn btn-xs btn-danger" onclick="return confirm(' . $Quote . 'Apakah Anda yakin akan menghapus data tagihan yang dipilih? ' . $Quote . ')" title="Hapus Tagihan">
                                    <i class="ace-icon fa fa-trash-o bigger-120"></i> Hapus
                                </a>
                            </div>
                        </center>';
                }

                $Data[] = $ROW;
            }

            $output = array(
                "draw"              => $_POST['draw'],
                "recordsTotal"      => $this->M_Data_Tagihan->count_all($BillStatus),
                "recordsFiltered"   => $this->M_Data_Tagihan->count_filtered($BillStatus),
                "data"              => $Data,
            );

            print_r(json_encode($output));

        } elseif ($this->session->userdata('userLevel') == 'Member') {

            redirect('beranda');
        }
    }

    public function index_student()
    {
        $userLevel = $this->session->userdata('userLevel');
        $userRole  = $this->session->userdata('userRole');

        if ($userLevel == 'Admin') {

            if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

                $Data   = $this->M_Data_Siswa->get_datatables();
                $Result = array();
                $Nomor  = $_POST['start'];

                foreach ($Data as $value) {

                    $Nomor++;
                    $StudentID   = view($value->id_siswa);
                    $StudentNIS  = view($value->nis);
                    $StudentName = view($value->nama_siswa);
                    $ClassName   = view($value->nama_kelas);
                    $ClassMajor  = view($value->jurusan);
                    $ClassYear   = view($value->tahun_ajaran);
                    $TotalBill   = $this->M_Main->_getSum('tbl_data_tagihan', 'total_biaya', array('id_siswa' => $StudentID));
                    $UnpaidBill  = $this->M_Main->_getSum('tbl_data_tagihan', 'sisa_tagihan', array('id_siswa' => $StudentID));
                    $PaidBill    = $this->M_Main->_getSum('tbl_data_tagihan', 'jumlah_dibayar', array('id_siswa' => $StudentID));

                    $ROW   = array();
                    $ROW[] = "<center>$Nomor</center>";
                    $ROW[] = "<center>$StudentNIS</center>";
                    $ROW[] = $StudentName;
                    $ROW[] = $ClassName;
                    $ROW[] = $ClassMajor;
                    $ROW[] = "<center>$ClassYear</center>";
                    $ROW[] = '<p class="text-primary text-right">Rp. ' . number_format($TotalBill) . '</p>';
                    $ROW[] = '<p class="text-success text-right">Rp. ' . number_format($PaidBill) . '</p>';
                    $ROW[] = '<p class="text-danger text-right">Rp. ' . number_format($UnpaidBill) . '</p>';
                    $ROW[] = '
                    <center>
                        <div class="btn-group">
                            <a href="' . base_url("admin_panel/data_tagihan/$StudentID/list_tagihan") . '" class="btn btn-xs btn-info" title="Lihat Tagihan">
                                <i class="ace-icon fa fa-tag bigger-120"></i> Lihat Tagihan
                            </a>
                        </div>
                    </center>';

                    $Result[] = $ROW;
                }

                $Output = array(
                    'draw'            => $_POST['draw'],
                    'recordsTotal'    => $this->M_Data_Siswa->count_all(),
                    'recordsFiltered' => $this->M_Data_Siswa->count_filtered(),
                    'data'            => $Result,
                );

                echo json_encode($Output);
            } else {

                redirect('admin_panel/beranda');
            }
        } else {

            redirect('beranda');
        }
    }
}

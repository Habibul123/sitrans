<?php defined('BASEPATH') or exit('No direct script access allowed');


class Pembayaran_Tunai extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Data_Siswa');
    }

    public function index()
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
                            <a href="' . base_url("admin_panel/pembayaran/tunai/$StudentID/list_tagihan") . '" class="btn btn-xs btn-info" title="Lihat Tagihan">
                                <i class="ace-icon fa fa-tag bigger-120"></i> Lihat Tagihan
                            </a>
                        </div>
                    </center>';

                    $Result[] = $ROW;
                }

                $Output = array(
                    "draw"              => $_POST['draw'],
                    "recordsTotal"      => $this->M_Data_Siswa->count_all(),
                    "recordsFiltered"   => $this->M_Data_Siswa->count_filtered(),
                    "data"              => $Result,
                );

                echo json_encode($Output);
            } else {

                redirect('admin_pane/beranda');
            }
        } else {

            redirect('beranda');
        }
    }
}

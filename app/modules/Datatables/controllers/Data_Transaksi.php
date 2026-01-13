<?php defined('BASEPATH') or exit('No direct script access allowed');


class Data_Transaksi extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Data_Transaksi');
    }

    public function index()
    {
        $userLevel = $this->session->userdata('userLevel');
        $userRole  = $this->session->userdata('userRole');

        if ($userLevel == 'Admin') {

            if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

                $Data   = $this->M_Data_Transaksi->get_datatables();
                $Result = array();
                $Nomor  = $_POST['start'];
                $Quote  = "'";

                foreach ($Data as $value) {

                    if ($value->status == 'Berhasil') {

                        $Status = '<span class="text-success">Berhasil</span>';
                    } elseif ($value->status == 'Dibatalkan') {

                        $Status = '<span class="text-warning">Dibatalkan</span>';
                    } else {

                        $Status = '<span class="text-warning">Dibatalkan</span>';
                    }

                    $Nomor++;
                    $DataID          = view($value->id_transaksi);
                    $PaymentID       = view($value->id_pembayaran);
                    $StudentName     = view($value->nama_siswa);
                    $ClassName       = view($value->nama_kelas);
                    $ClassMajor      = view($value->jurusan);
                    $ClassYear       = view($value->tahun_ajaran);
                    $TransactionTime = view($value->waktu_transaksi);
                    $PaymentTotal    = '<p class="text-right">Rp. ' . number_format($value->total_pembayaran) . '</p>';

                    $ROW   = array();
                    $ROW[] = '
                    <center>
                        <label class="pos-rel">
                            <input type="checkbox" class="ace checkbox" name="DataID[]" value="' . $DataID . '">
						    <span class="lbl"></span>
						</label>
                    </center>';

                    $ROW[] = "<center>$Nomor</center>";
                    $ROW[] = $PaymentID;
                    $ROW[] = $StudentName;
                    $ROW[] = $ClassName;
                    $ROW[] = $ClassMajor;
                    $ROW[] = "<center>$ClassYear</center>";
                    $ROW[] = "<center>$TransactionTime</center>";
                    $ROW[] = $PaymentTotal;
                    $ROW[] = "<center>$Status</center>";
                    $ROW[] = '
                    <center>
                        <div class="btn-group">
                            <a href="' . base_url("admin_panel/data_transaksi/" . $DataID . "/detail") . '" class="btn btn-xs btn-info" style="margin-right: 5px;" title="Lihat Detail">
                                <i class="ace-icon fa fa-info-circle bigger-120"></i> Detail
                            </a>
                            <a href="' . base_url("admin_panel/data_transaksi/delete/" . encryptor("encrypt", $DataID)) . '" class="btn btn-xs btn-danger" onclick="return confirm(' . $Quote . 'Apakah Anda yakin akan menghapus transaksi yang dipilih? ' . $Quote . ')" title="Hapus Transaksi">
                                <i class="ace-icon fa fa-trash-o bigger-120"></i> Hapus
                            </a>
                        </div>
                    </center>';

                    $Result[] = $ROW;
                }

                $Output = array(
                    "draw"              => $_POST['draw'],
                    "recordsTotal"      => $this->M_Data_Transaksi->count_all(),
                    "recordsFiltered"   => $this->M_Data_Transaksi->count_filtered(),
                    "data"              => $Result,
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

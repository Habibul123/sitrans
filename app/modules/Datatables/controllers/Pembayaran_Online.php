<?php defined('BASEPATH') or exit('No direct script access allowed');


class Pembayaran_Online extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Pembayaran_Online');
    }

    public function index($Var)
    {
        $userLevel = $this->session->userdata('userLevel');
        $userRole  = $this->session->userdata('userRole');

        if ($userLevel == 'Admin') {

            if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

                if ($Var == 'unpaid') {
                    $Status = 'Menunggu Pembayaran';
                } elseif ($Var == 'pending') {
                    $Status = 'Menunggu Konfirmasi';
                } elseif ($Var == 'cancel') {
                    $Status = 'Dibatalkan';
                } else {
                    $Status = 'Dibatalkan';
                }

                $Data   = $this->M_Pembayaran_Online->get_datatables($Status);
                $Result = array();
                $Nomor  = $_POST['start'];
                $Quote  = "'";

                foreach ($Data as $value) {

                    $Nomor++;
                    $DataID          = view($value->id_data);
                    $PaymentID       = view($value->id_pembayaran);
                    $StudentName     = view($value->nama_siswa);
                    $ClassName       = view($value->nama_kelas);
                    $ClassMajor      = view($value->jurusan);
                    $ClassYear       = view($value->tahun_ajaran);
                    $InvoiceNumber   = view('#' . $value->nomor_invoice);
                    $InvoiceGenerate = view($value->waktu_terbit_invoice);
                    $PaymentTime     = view($value->waktu_pembayaran);
                    $PaymentCTime    = view($value->waktu_pembatalan);
                    $PaymentTotal    = '<p class="text-right">Rp. ' . number_format($value->total_pembayaran) . '</p>';

                    $CheckBox = '
                    <center>
                        <label class="pos-rel">
                            <input type="checkbox" class="ace checkbox" name="DataID[]" value="' . $DataID . '">
						    <span class="lbl"></span>
						</label>
                    </center>';

                    $Actions = '
                    <center>
                        <div class="btn-group">
                            <a href="' . base_url("admin_panel/pembayaran/online/$Var/$DataID/detail") . '" class="btn btn-xs btn-info" style="margin-right: 5px;" title="Lihat Detail">
                                <i class="ace-icon fa fa-info-circle bigger-120"></i> Detail
                            </a>
                            <a href="' . base_url("admin_panel/pembayaran/online/$Var/delete/" . encryptor("encrypt", $DataID)) . '" class="btn btn-xs btn-danger" onclick="return confirm(' . $Quote . 'Apakah Anda yakin akan menghapus pembayaran yang dipilih? ' . $Quote . ')" title="Hapus Pembayaran">
                                <i class="ace-icon fa fa-trash-o bigger-120"></i> Hapus
                            </a>
                        </div>
                    </center>';

                    $ROW = array();

                    $ROW[] = $CheckBox;
                    $ROW[] = "<center>$Nomor</center>";
                    $ROW[] = $PaymentID;
                    $ROW[] = $StudentName;
                    $ROW[] = $ClassName;
                    $ROW[] = $ClassMajor;
                    $ROW[] = "<center>$ClassYear</center>";
                    $ROW[] = "<center>$InvoiceNumber</center>";

                    if ($Var == 'unpaid') {

                        $ROW[] = "<center>$InvoiceGenerate</center>";
                    } elseif ($Var == 'pending') {

                        $ROW[] = "<center>$PaymentTime</center>";
                    } elseif ($Var == 'cancel') {

                        $ROW[] = "<center>$PaymentCTime</center>";
                    }

                    $ROW[] = $PaymentTotal;
                    $ROW[] = $Actions;

                    $Result[] = $ROW;
                }

                $Output = array(
                    "draw"            => $_POST['draw'],
                    "recordsTotal"    => $this->M_Pembayaran_Online->count_all($Status),
                    "recordsFiltered" => $this->M_Pembayaran_Online->count_filtered($Status),
                    "data"            => $Result,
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

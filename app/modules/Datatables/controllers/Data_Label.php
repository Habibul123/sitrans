<?php defined('BASEPATH') or exit('No direct script access allowed');


class Data_Label extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Data_Label');
    }

    public function index()
    {
        $userLevel = $this->session->userdata('userLevel');
        $userRole  = $this->session->userdata('userRole');

        if ($userLevel == 'Admin') {

            if ($userRole == 'Administrator' or $userRole == 'Super-Admin') {

                $Data   = $this->M_Data_Label->get_datatables();
                $Result = array();
                $Nomor  = $_POST['start'];
                $Quote  = "'";

                foreach ($Data as $value) {

                    $Nomor++;
                    $DataID   = view($value->id_data);
                    $BillCode = view($value->kode_tagihan);
                    $BillName = view($value->nama_tagihan);
                    $BillCat  = view($value->kategori);
                    $BillCost = view($value->total_biaya);

                    $ROW = array();
                    $ROW[]  = '
                        <center>
                            <label class="pos-rel">
                                <input type="checkbox" class="ace checkbox" name="TagID[]" value="' . $DataID . '">
                                <span class="lbl"></span>
                            </label>
                        </center>';

                    $ROW[] = "<center>$Nomor</center>";
                    $ROW[] = "<center>$BillCode</center>";
                    $ROW[] = $BillName;
                    $ROW[] = "<center>$BillCat</center>";
                    $ROW[] = '<p class="text-right">Rp. ' . number_format($BillCost) . '</p>';
                    $ROW[] = '
                        <center>
                            <div class="btn-group">
                                <a href="' . base_url("admin_panel/label_tagihan/$DataID/detail") . '" class="btn btn-xs btn-info" style="margin-right: 5px;" title="Lihat Detail">
                                    <i class="ace-icon fa fa-info-circle bigger-120"></i> Detail
                                </a>
                                <a href="' . base_url("admin_panel/label_tagihan/$DataID/edit") . '" class="btn btn-xs btn-warning" style="margin-right: 5px;" title="Edit Data">
                                    <i class="ace-icon fa fa-edit bigger-120"></i> Edit
                                </a>
                                <a href="' . base_url("admin_panel/label_tagihan/delete/" . encryptor("encrypt", $DataID)) . '" class="btn btn-xs btn-danger" onclick="return confirm(' . $Quote . 'Apakah Anda yakin akan menghapus label tagihan yang dipilih? ' . $Quote . ')" title="Hapus Data">
                                    <i class="ace-icon fa fa-trash-o bigger-120"></i> Hapus
                                </a>
                            </div>
                        </center>';

                    $Result[] = $ROW;
                }

                $Output = array(
                    "draw"            => $_POST['draw'],
                    "recordsTotal"    => $this->M_Data_Label->count_all(),
                    "recordsFiltered" => $this->M_Data_Label->count_filtered(),
                    "data"            => $Result,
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
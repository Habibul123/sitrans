<?php defined('BASEPATH') or exit('No direct script access allowed');


class Data_Kelas extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Data_Kelas');
    }

    public function index()
    {
        $userLevel = $this->session->userdata('userLevel');
        $userRole  = $this->session->userdata('userRole');

        if ($userLevel == 'Admin') {

            if ($userRole == 'Administrator' or $userRole == 'Admin') {

                $Data   = $this->M_Data_Kelas->get_datatables();
                $Result = array();
                $Nomor  = $_POST['start'];
                $Quote  = "'";

                foreach ($Data as $value) {

                    $Nomor++;
                    $ClassID    = view($value->id_data);
                    $ClassCode  = view($value->kode_kelas);
                    $ClassName  = view($value->nama_kelas);
                    $ClassMajor = view($value->jurusan);
                    $ClassYear  = view($value->tahun_ajaran);

                    $StudentTotal = $this->M_Main->_specific('tbl_data_siswa', 'id_siswa', array('kode_kelas' => $ClassCode))->num_rows();

                    $ROW = array();

                    $ROW[]  = '
                        <center>
                            <label class="pos-rel">
                                <input type="checkbox" class="ace checkbox" name="ClassID[]" value="' . $ClassID . '">
                                <span class="lbl"></span>
                            </label>
                        </center>';

                    $ROW[] = "<center>$Nomor</center>";
                    $ROW[] = $ClassCode;
                    $ROW[] = $ClassName;
                    $ROW[] = $ClassMajor;
                    $ROW[] = "<center>$ClassYear</center>";
                    $ROW[] = "<center>$StudentTotal</center>";

                    if ($userRole == 'Administrator') {

                        $ROW[] = '
                            <center>
                                <div class="btn-group">
                                    <a href="' . base_url("admin_panel/data_kelas/$ClassID/detail") . '" class="btn btn-xs btn-info" style="margin-right: 5px;" title="Lihat Detail">
                                        <i class="ace-icon fa fa-info-circle bigger-120"></i> Detail
                                    </a>
                                    <a href="' . base_url("admin_panel/data_kelas/$ClassID/edit") . '" class="btn btn-xs btn-warning" style="margin-right: 5px;" title="Edit Data">
                                        <i class="ace-icon fa fa-edit bigger-120"></i> Edit
                                    </a>
                                    <a href="' . base_url("admin_panel/data_kelas/delete/" . encryptor("encrypt", $ClassID)) . '" class="btn btn-xs btn-danger" onclick="return confirm(' . $Quote . 'Apakah Anda yakin akan menghapus data kelas yang dipilih? ' . $Quote . ')" title="Hapus Data">
                                        <i class="ace-icon fa fa-trash-o bigger-120"></i> Hapus
                                    </a>
                                </div>
                            </center>';
                    } else {

                        $ROW[] = '
                            <center>
                                <div class="btn-group">
                                    <a href="' . base_url("admin_panel/data_kelas/$ClassID/detail") . '" class="btn btn-xs btn-info" style="margin-right: 5px;" title="Lihat Detail">
                                        <i class="ace-icon fa fa-info-circle bigger-120"></i> Detail
                                    </a>
                                </div>
                            </center>';
                    }

                    $Result[] = $ROW;
                }

                $Output = array(
                    "draw"            => $_POST['draw'],
                    "recordsTotal"    => $this->M_Data_Kelas->count_all(),
                    "recordsFiltered" => $this->M_Data_Kelas->count_filtered(),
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

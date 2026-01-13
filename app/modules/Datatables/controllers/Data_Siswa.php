<?php defined('BASEPATH') or exit('No direct script access allowed');


class Data_Siswa extends MY_Controller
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

            if ($userRole == 'Administrator' or $userRole == 'Admin') {

                $Data   = $this->M_Data_Siswa->get_datatables();
                $Result = array();
                $Nomor  = $_POST['start'];
                $Quote  = "'";

                foreach ($Data as $value) {

                    if ($value->jenis_kelamin == 'L') {
                        $Gender = 'Laki-Laki';
                    } else {
                        $Gender = 'Perempuan';
                    }

                    $Nomor++;
                    $StudentID   = view($value->id_siswa);
                    $StudentNIS  = view($value->nis);
                    $StudentName = view($value->nama_siswa);
                    $ClassName   = view($value->nama_kelas);
                    $ClassMajor  = view($value->jurusan);
                    $ClassYear   = view($value->tahun_ajaran);
                    $Status      = view($value->status_siswa);

                    $ROW   = array();
                    $ROW[] = '
                    <center>
                        <label class="pos-rel">
                            <input type="checkbox" class="ace checkbox" name="StudentID[]" value="' . $StudentID . '">
						    <span class="lbl"></span>
						</label>
                    </center>';

                    $ROW[] = "<center>$Nomor</center>";
                    $ROW[] = "<center>$StudentNIS</center>";
                    $ROW[] = $StudentName;
                    $ROW[] = $ClassName;
                    $ROW[] = $ClassMajor;
                    $ROW[] = "<center>$ClassYear</center>";
                    $ROW[] = "<center>$Gender</center>";
                    $ROW[] = "<center>$Status</center>";
                    $ROW[] = '
                    <center>
                        <div class="btn-group">
                            <a href="' . base_url("admin_panel/data_siswa/$StudentID/detail") . '" class="btn btn-xs btn-info" style="margin-right: 5px;" title="Lihat Detail">
                                <i class="ace-icon fa fa-info-circle bigger-120"></i> Detail
                            </a>
                            <a href="' . base_url("admin_panel/data_siswa/$StudentID/edit") . '" class="btn btn-xs btn-warning" style="margin-right: 5px;" title="Edit Data">
                                <i class="ace-icon fa fa-edit bigger-120"></i> Edit
                            </a>
                            <a href="' . base_url("admin_panel/data_siswa/delete/" . encryptor("encrypt", $StudentID)) . '" class="btn btn-xs btn-danger" onclick="return confirm(' . $Quote . 'Apakah Anda yakin akan menghapus data siswa yang dipilih? ' . $Quote . ')" title="Hapus Data Siswa">
                                <i class="ace-icon fa fa-trash-o bigger-120"></i> Hapus
                            </a>
                        </div>
                    </center>';

                    $Result[] = $ROW;
                }

                $Output = array(
                    "draw"            => $_POST['draw'],
                    "recordsTotal"    => $this->M_Data_Siswa->count_all(),
                    "recordsFiltered" => $this->M_Data_Siswa->count_filtered(),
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

    public function index_ajax()
    {
        if ($this->session->userdata('userLevel') == 'Admin') {

            $Data = $this->M_Main->_specific('tbl_data_siswa', array('id_siswa', 'id_pembayaran', 'nama_siswa'), array('kode_kelas' => $this->input->post('kode_kelas')))->result();

            echo json_encode($Data);
        } else {

            redirect('beranda');
        }
    }
}

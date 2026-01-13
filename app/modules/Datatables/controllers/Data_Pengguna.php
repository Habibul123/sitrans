<?php defined('BASEPATH') or exit('No direct script access allowed');


class Data_Pengguna extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Data_Pengguna');
    }

    public function index_user()
    {
        $userLevel = $this->session->userdata('userLevel');
        $userRole  = $this->session->userdata('userRole');

        if ($userLevel == 'Admin') {

            if ($userRole == 'Administrator' or $userRole == 'Admin') {

                $Data    = $this->M_Data_Pengguna->get_datatables(array('level' => 'Member'));
                $Result  = array();
                $Nomor   = $_POST['start'];
                $Quote   = "'";

                foreach ($Data as $value) {

                    $Nomor++;
                    $userID        = view($value->id_pengguna);
                    $userPaymentID = view($value->id_pembayaran);
                    $userFullName  = view($value->nama_lengkap);
                    $userName      = view($value->username);
                    $userEmail     = view($value->email);

                    $getStudent = $this->M_Main->_specific('tbl_data_siswa', array('nama_kelas', 'jurusan', 'tahun_ajaran'), array('id_pembayaran' => $value->id_pembayaran), 1);

                    if ($getStudent->num_rows() == 1) {

                        foreach ($getStudent->result() as $value) {

                            $className  = view($value->nama_kelas);
                            $classMajor = view($value->jurusan);
                            $classYear  = view($value->tahun_ajaran);
                        }
                    } else {

                        $className = '-';
                        $classMajor = '-';
                        $classYear = '-';
                    }

                    $ROW   = array();
                    $ROW[] = '
                        <center>
                            <label class="pos-rel">
                                <input type="checkbox" class="ace checkbox" name="userID[]" value="' . $userID . '">
                                <span class="lbl"></span>
                            </label>
                        </center>';

                    $ROW[] = "<center>$Nomor</center>";
                    $ROW[] = $userPaymentID;
                    $ROW[] = $userName;
                    $ROW[] = $userFullName;
                    $ROW[] = $className;
                    $ROW[] = $classMajor;
                    $ROW[] = "<center>$classYear</center>";
                    $ROW[] = $userEmail;
                    $ROW[] = '
                        <center>
                            <div class="btn-group">
                                <a href="' . base_url("admin_panel/data_pengguna/$userID/detail") . '" class="btn btn-xs btn-info" style="margin-right: 5px;" title="Lihat Detail">
                                    <i class="ace-icon fa fa-info-circle bigger-120"></i> Detail
                                </a>
                                <a href="' . base_url("admin_panel/data_pengguna/$userID/edit") . '" class="btn btn-xs btn-warning" style="margin-right: 5px;" title="Edit Data">
                                    <i class="ace-icon fa fa-edit bigger-120"></i> Edit
                                </a>
                                <a href="' . base_url("admin_panel/data_pengguna/delete/" . encryptor("encrypt", $userID)) . '" class="btn btn-xs btn-danger" onclick="return confirm(' . $Quote . 'Apakah Anda yakin akan menghapus data pengguna yang dipilih? ' . $Quote . ')" title="Hapus Pengguna">
                                    <i class="ace-icon fa fa-trash-o bigger-120"></i> Hapus
                                </a>
                            </div>
                        </center>';

                    $Result[] = $ROW;
                }

                $Output = array(
                    "draw"            => $_POST['draw'],
                    "recordsTotal"    => $this->M_Data_Pengguna->count_all(array('level' => 'Member')),
                    "recordsFiltered" => $this->M_Data_Pengguna->count_filtered(array('level' => 'Member')),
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

    public function index_admin()
    {
        $userLevel = $this->session->userdata('userLevel');
        $userRole  = $this->session->userdata('userRole');

        if ($userLevel == 'Admin') {

            if ($userRole == 'Administrator') {

                $myID   = $this->session->userdata('userID');
                $Data   = $this->M_Data_Pengguna->get_datatables(array('level' => 'Admin'));
                $Result = array();
                $Nomor  = $_POST['start'];
                $Quote  = "'";

                foreach ($Data as $value) {

                    $Nomor++;
                    $userID       = view($value->id_pengguna);
                    $userFullName = view($value->nama_lengkap);
                    $userName     = view($value->username);
                    $userClass    = view($value->kode_kelas);
                    $userRole     = view($value->peran);
                    $userEmail    = view($value->email);
                    $userPhone    = view($value->nomor_hp);

                    if ($userRole == 'Administrator') {

                        $r_userRole = '<span class="label label-danger">Admin Sistem</span>';
                    } elseif ($userRole == 'Super-Admin') {

                        $r_userRole = '<span class="label label-success">Admin Keuangan</span>';
                    } elseif ($userRole == 'Admin') {

                        $r_userRole = '<span class="label label-primary">Admin Wali Kelas (' . $userClass . ')</span>';
                    } else {

                        $r_userRole = '<span class="label label-primary">Admin Wali Kelas</span>';
                    }

                    $ROW = array();

                    if ($myID == $userID) {

                        $ROW[] = '
                            <center>
                                <label class="pos-rel">
                                    <input type="checkbox" class="ace" disabled>
                                    <span class="lbl"></span>
                                </label>
                            </center>';

                        $Link     = '#';
                        $Onclick  = '';
                        $Disabled = ' disabled';
                    } else {

                        $ROW[] = '
                            <center>
                                <label class="pos-rel">
                                    <input type="checkbox" class="ace checkbox" name="userID[]" value="' . $userID . '">
                                    <span class="lbl"></span>
                                </label>
                            </center>';

                        $Link     = base_url("admin_panel/data_admin/delete/" . encryptor("encrypt", $userID));
                        $Onclick  = 'onclick="return confirm(' . $Quote . 'Apakah Anda yakin akan menghapus akun admin yang dipilih? ' . $Quote . ')"';
                        $Disabled = '';
                    }

                    $ROW[] = "<center>$Nomor</center>";
                    $ROW[] = $userFullName;
                    $ROW[] = $userName;
                    $ROW[] = "<center>$r_userRole</center>";
                    $ROW[] = $userEmail;
                    $ROW[] = $userPhone;
                    $ROW[] = '
                    <center>
                        <div class="btn-group">
                            <a href="' . base_url("admin_panel/data_admin/$userID/detail") . '" class="btn btn-xs btn-info" style="margin-right: 5px;" title="Lihat Detail">
                                <i class="ace-icon fa fa-info-circle bigger-120"></i> Detail
                            </a>
                            <a href="' . base_url("admin_panel/data_admin/$userID/edit") . '" class="btn btn-xs btn-warning" style="margin-right: 5px;" title="Edit Data">
                                <i class="ace-icon fa fa-edit bigger-120"></i> Edit
                            </a>
                            <a href="' . $Link . '" class="btn btn-xs btn-danger" title="Hapus Admin" ' . $Onclick . ' ' . $Disabled . '>
                                <i class="ace-icon fa fa-trash-o bigger-120"></i> Hapus
                            </a>
                        </div>
                    </center>';

                    $Result[] = $ROW;
                }

                $Output = array(
                    "draw"            => $_POST['draw'],
                    "recordsTotal"    => $this->M_Data_Pengguna->count_all(array('level' => 'Admin')),
                    "recordsFiltered" => $this->M_Data_Pengguna->count_filtered(array('level' => 'Admin')),
                    "data"            => $Result,
                );

                echo json_encode($Output);
            } elseif ($this->session->userdata('userRole') == 'Admin') {

                redirect('admin_panel/beranda');
            }
        } else {

            redirect('beranda');
        }
    }
}

<?php defined('BASEPATH') or exit('No direct script access allowed');


class Data_Log extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Data_Log');
    }

    public function index()
    {
        $userLevel = $this->session->userdata('userLevel');
        $userRole  = $this->session->userdata('userRole');

        if ($userLevel == 'Admin') {

            if ($userRole == 'Administrator') {

                $Data   = $this->M_Data_Log->get_datatables();
                $Result = array();
                $Nomor  = $_POST['start'];

                foreach ($Data as $value) {

                    $Nomor++;
                    $ROW    = array();
                    $ROW[]  = '<center>' . $Nomor . '</center>';
                    $ROW[]  = $value->nama_akun;
                    $ROW[]  = $value->nama_lengkap;
                    $ROW[]  = $value->keterangan;
                    $ROW[]  = $value->id;
                    $ROW[]  = '<center>' . $value->waktu . '</center>';
                    $ROW[]  = '<center>' . $value->ip_address . '</center>';
                    $ROW[]  = '<center>' . $value->status . '</center>';

                    $Result[] = $ROW;
                }

                $Output = array(
                    "draw"              => $_POST['draw'],
                    "recordsTotal"      => $this->M_Data_Log->count_all(),
                    "recordsFiltered"   => $this->M_Data_Log->count_filtered(),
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

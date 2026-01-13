<?php defined('BASEPATH') or exit('No direct script access allowed');


error_reporting(0);

class M_Data_Siswa extends CI_Model
{
    var $table = 'tbl_data_siswa';
    var $column_order = array();
    var $column_search = array('id_siswa', 'id_pembayaran', 'nis', 'nama_siswa', 'jenis_kelamin', 'agama', 'nama_kelas', 'jurusan', 'tahun_ajaran', 'kode_kelas', 'tempat_lahir', 'tanggal_lahir', 'nomor_hp', 'alamat_email');
    var $order = array('kode_kelas' => 'ASC', 'nama_kelas' => 'ASC');

    public function _get_datatables_query()
    {
        if ($this->session->userdata('userRole') == 'Admin') {

            $this->db->where('kode_kelas', $this->session->userdata('userClass'));
        }

        $StudentPID      = $this->security->xss_clean($this->input->post('StudentPID'));
        $StudentNIS      = $this->security->xss_clean($this->input->post('StudentNIS'));
        $StudentName     = $this->security->xss_clean($this->input->post('StudentName'));
        $StudentGender   = $this->security->xss_clean($this->input->post('StudentGender'));
        $StudentReligion = $this->security->xss_clean($this->input->post('StudentReligion'));
        $ClassName       = $this->security->xss_clean($this->input->post('ClassName'));
        $ClassMajor      = $this->security->xss_clean($this->input->post('ClassMajor'));
        $ClassYear       = $this->security->xss_clean($this->input->post('ClassYear'));

        if ($StudentPID) {

            $this->db->where('id_pembayaran', $StudentPID);
        }

        if ($StudentNIS) {

            $this->db->where('nis', $StudentNIS);
        }

        if ($StudentName) {

            $this->db->like('nama_siswa', $StudentName);
        }

        if ($StudentGender) {

            $this->db->where('jenis_kelamin', $StudentGender);
        }

        if ($StudentReligion) {

            $this->db->where('agama', $StudentReligion);
        }

        if ($ClassName) {

            $this->db->where('nama_kelas', $ClassName);
        }

        if ($ClassMajor) {

            $this->db->where('jurusan', $ClassMajor);
        }

        if ($ClassYear) {

            $this->db->where('tahun_ajaran', $ClassYear);
        }

        $this->db->order_by('id_siswa', 'ASC');
        $this->db->from($this->table);

        $i = 0;

        foreach ($this->column_search as $item) {

            if ($_POST['search']['value']) {

                if ($i === 0) {

                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {

                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search) - 1 == $i)
                    $this->db->group_end();
            }

            $i++;
        }

        if (isset($_POST['order'])) {

            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->order)) {

            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }
}

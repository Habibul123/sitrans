<?php defined('BASEPATH') or exit('No direct script access allowed');


error_reporting(0);

class M_Data_Transaksi extends CI_Model
{
    var $table = 'tbl_data_transaksi';
    var $column_order = array();
    var $column_search = array('id_transaksi', 'id_pembayaran', 'id_siswa', 'kode_pembayaran', 'kode_tagihan', 'nama_siswa', 'nama_kelas', 'jurusan', 'tahun_ajaran', 'total_pembayaran', 'waktu_transaksi');
    var $order = array('id_transaksi' => 'ASC');

    public function _get_datatables_query()
    {
        $StudentPID  = $this->security->xss_clean($this->input->post('StudentPID'));
        $StudentName = $this->security->xss_clean($this->input->post('StudentName'));
        $ClassName   = $this->security->xss_clean($this->input->post('ClassName'));
        $ClassMajor  = $this->security->xss_clean($this->input->post('ClassMajor'));
        $ClassYear   = $this->security->xss_clean($this->input->post('ClassYear'));

        if ($StudentPID) {

            $this->db->where('id_pembayaran', $StudentPID);
        }

        if ($StudentName) {

            $this->db->like('nama_siswa', $StudentName);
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

        $this->db->order_by('waktu_transaksi', 'DESC');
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

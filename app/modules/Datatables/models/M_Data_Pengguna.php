<?php defined('BASEPATH') or exit('No direct script access allowed');


error_reporting(0);

class M_Data_Pengguna extends CI_Model
{
    var $table = 'tbl_data_pengguna';
    var $column_order = array();
    var $column_search = array('id_pengguna', 'nama_lengkap', 'username', 'level', 'email', 'nomor_hp');
    var $order = array('id_pengguna' => 'ASC');

    public function _get_datatables_query($Params)
    {
        if ($this->session->userdata('userRole') == 'Admin') {

            $this->db->where('kode_kelas', $this->session->userdata('userClass'));
        }

        $this->db->where($Params);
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

    function get_datatables($Params)
    {
        $this->_get_datatables_query($Params);
        if ($_POST['length'] != -1)
            $this->db->where($Params);
        $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function count_filtered($Params)
    {
        $this->_get_datatables_query($Params);
        $this->db->where($Params);
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all($Params)
    {
        $this->db->where($Params);
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }
}

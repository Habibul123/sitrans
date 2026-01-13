<?php defined('BASEPATH') or exit('No direct script access allowed');


error_reporting(0);

class M_Data_Tagihan extends CI_Model
{
    var $table = 'tbl_data_tagihan';
    var $column_order = array();
    var $column_search = array('id_tagihan', 'id_siswa', 'id_pembayaran', 'nama_siswa', 'nama_kelas', 'jurusan', 'tahun_ajaran', 'kode_kelas', 'kode_tagihan', 'bulan', 'tahun', 'periode', 'total_biaya', 'invoice_pembayaran', 'kode_pembayaran');
    var $order = array('nama_siswa, no_urut' => 'ASC');

    public function _get_datatables_query($BillingStatus)
    {
        if ($this->session->userdata('userRole') == 'Admin') {

            $this->db->where('kode_kelas', $this->session->userdata('userClass'));
        }

        $this->db->where(array('status_tagihan' => $BillingStatus));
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

    function get_datatables($BillingStatus)
    {
        $whereDT = array('status_tagihan' => $BillingStatus);
        $this->db->where($whereDT);
        $this->_get_datatables_query($BillingStatus);
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function count_filtered($BillingStatus)
    {
        $whereDT = array('status_tagihan' => $BillingStatus);
        $this->db->where($whereDT);
        $this->_get_datatables_query($BillingStatus);
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all($BillingStatus)
    {
        $whereDT = array('status_tagihan' => $BillingStatus);
        $this->db->where($whereDT);
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }
}

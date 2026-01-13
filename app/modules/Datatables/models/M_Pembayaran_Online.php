<?php defined('BASEPATH') or exit('No direct script access allowed');


error_reporting(0);

class M_Pembayaran_Online extends CI_Model
{
    var $table = 'tbl_data_pembayaran';
    var $column_order = array('waktu_terbit_invoice');
    var $column_search = array('id_data', 'id_tagihan', 'id_pembayaran', 'nama_siswa', 'nama_kelas', 'jurusan', 'tahun_ajaran', 'nomor_invoice', 'kode_tagihan', 'kode_pembayaran', 'total_pembayaran');
    var $order = array();

    public function _get_datatables_query($Status)
    {
        $StudentPID  = $this->security->xss_clean($this->input->post('StudentPID'));
        $StudentNIS  = $this->security->xss_clean($this->input->post('StudentNIS'));
        $StudentName = $this->security->xss_clean($this->input->post('StudentName'));
        $ClassName   = $this->security->xss_clean($this->input->post('ClassName'));
        $ClassMajor  = $this->security->xss_clean($this->input->post('ClassMajor'));
        $ClassYear   = $this->security->xss_clean($this->input->post('ClassYear'));

        if ($StudentPID) {

            $this->db->where('id_pembayaran', $StudentPID);
        }

        if ($StudentNIS) {

            $this->db->where('nis', $StudentNIS);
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

        $this->db->where('status', $Status);
        $this->db->where('metode_pembayaran', 'Non-Tunai');

        if ($Status == 'Menunggu Pembayaran') {

            $this->db->order_by('waktu_terbit_invoice', 'DESC');
        } elseif ($Status == 'Menunggu Konfirmasi') {

            $this->db->order_by('waktu_pembayaran', 'DESC');
        } elseif ($Status == 'Dibatalkan') {

            $this->db->order_by('waktu_pembatalan', 'DESC');
        }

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

    function get_datatables($Status)
    {
        $this->_get_datatables_query($Status);
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function count_filtered($Status)
    {
        $this->_get_datatables_query($Status);
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all($Status)
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }
}

<?php defined('BASEPATH') or exit('No direct script access allowed');


class M_Auth extends CI_Model
{
    private $DataPengguna = 'tbl_data_pengguna';

    public function getSalt($username)
    {
        $this->db->limit(1);
        $this->db->select('salt');
        $this->db->where('username', $username);
        return $this->db->get($this->DataPengguna);
    }

    public function attempt($Username, $Password)
    {
        $Credentials = $this->_getCredentials($Username);

        if ($Credentials != FALSE) {

            $EncPassword = hash('sha512', md5($Username . $Password . $Credentials['salt']));
            $PasswordVerify = password_verify($EncPassword, $Credentials['password']);

            if ($PasswordVerify) {

                $this->db->limit(1);
                $this->db->select(array(
                    'id_pengguna',
                    'id_pembayaran',
                    'nis',
                    'kode_kelas',
                    'username',
                    'nama_lengkap',
                    'foto_profil',
                    'email',
                    'nomor_hp',
                    'level',
                    'peran',
                ));
                $this->db->where('username', $Username);

                $Result = $this->db->get($this->DataPengguna);

                if ($Result->num_rows() == 1) {

                    foreach ($Result->result() as $value) {

                        $Users = array(
                            'userID'         => $value->id_pengguna,
                            'userPaymentID'  => $value->id_pembayaran,
                            'userClass'      => $value->kode_kelas,
                            'userFullName'   => $value->nama_lengkap,
                            'userName'       => $value->username,
                            'userNIS'        => $value->nis,
                            'userPicture'    => $value->foto_profil,
                            'userEmail'      => $value->email,
                            'userPhone'      => $value->nomor_hp,
                            'userLevel'      => $value->level,
                            'userRole'       => $value->peran,
                            'loginTrue'      => TRUE
                        );
                    }

                    $this->session->set_userdata($Users);

                    return TRUE;
                } else {

                    return FALSE;
                }
            } else {

                return $PasswordVerify;
            }
        } else {

            return FALSE;
        }
    }

    public function attempToken($userCookie, $userAgent)
    {
        $this->db->limit(1);
        $this->db->select(array(
            'id_pengguna',
            'id_pembayaran',
            'nis',
            'kode_kelas',
            'username',
            'nama_lengkap',
            'foto_profil',
            'email',
            'nomor_hp',
            'level',
            'peran',
        ));
        $this->db->where(array('cookie' => $userCookie, 'user_agent' => $userAgent));

        $Result = $this->db->get($this->DataPengguna);

        if ($Result->num_rows() == 1) {

            foreach ($Result->result() as $value) {

                $Users = array(
                    'userID'         => $value->id_pengguna,
                    'userPaymentID'  => $value->id_pembayaran,
                    'userClass'      => $value->kode_kelas,
                    'userFullName'   => $value->nama_lengkap,
                    'userName'       => $value->username,
                    'userNIS'        => $value->nis,
                    'userPicture'    => $value->foto_profil,
                    'userEmail'      => $value->email,
                    'userPhone'      => $value->nomor_hp,
                    'userLevel'      => $value->level,
                    'userRole'       => $value->peran,
                    'loginTrue'      => TRUE
                );
            }

            $this->session->set_userdata($Users);

            return TRUE;
        } else {

            return FALSE;
        }
    }

    public function checkLoginSession($userID, $userName)
    {
        $this->db->limit(1);
        $this->db->select(array(
            'id_pengguna',
            'id_pembayaran',
            'nis',
            'kode_kelas',
            'username',
            'nama_lengkap',
            'foto_profil',
            'email',
            'nomor_hp',
            'level',
            'peran',
        ));
        $this->db->where(array('id_pengguna' => $userID, 'username' => $userName));

        $Result = $this->db->get($this->DataPengguna);

        if ($Result->num_rows() == 1) {

            foreach ($Result->result() as $value) {

                $Users = array(
                    'userID'         => $value->id_pengguna,
                    'userPaymentID'  => $value->id_pembayaran,
                    'userClass'      => $value->kode_kelas,
                    'userFullName'   => $value->nama_lengkap,
                    'userName'       => $value->username,
                    'userNIS'        => $value->nis,
                    'userPicture'    => $value->foto_profil,
                    'userEmail'      => $value->email,
                    'userPhone'      => $value->nomor_hp,
                    'userLevel'      => $value->level,
                    'userRole'       => $value->peran,
                    'loginTrue'      => TRUE
                );
            }

            $this->session->set_userdata($Users);

            return TRUE;
        } else {

            return FALSE;
        }
    }

    public function _checkPassword($Username, $Password, $Salt = NULL)
    {
        $Credentials = $this->_getCredentials($Username);

        if ($Credentials != FALSE) {

            if ($Salt != NULL) {

                $Salt = $Salt;
            } else {

                $Salt = $Credentials['salt'];
            }

            $EncPassword = hash('sha512', md5($Username . $Password . $Salt));
            $PasswordVerify = password_verify($EncPassword, $Credentials['password']);

            if ($PasswordVerify) {

                return TRUE;
            } else {

                return FALSE;
            }
        } else {

            return FALSE;
        }
    }

    private function _getCredentials($Username)
    {
        $this->db->limit(1);
        $this->db->select(array('password', 'salt'));
        $this->db->where('username', $Username);

        $Result = $this->db->get($this->DataPengguna);

        if ($Result->num_rows() == 1) {

            foreach ($Result->result() as $value) {

                $Password = $value->password;
                $Salt = $value->salt;
            }

            if (!empty($Password) and !empty($Salt)) {

                $Data = [
                    'password' => $Password,
                    'salt' => $Salt,
                ];

                return $Data;
            } else {

                return FALSE;
            }
        } else {

            return FALSE;
        }
    }

    public function check_username($Username)
    {
        $this->db->limit(1);
        $this->db->where('username', $Username);
        $Query = $this->db->get($this->DataPengguna);

        if ($Query->num_rows() == 1) {

            return TRUE;
        } else {

            return FALSE;
        }
    }
}

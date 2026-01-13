<?php defined('BASEPATH') or exit('No direct script access allowed');


class Main extends CI_Controller
{
    public function index()
    {
        $FileName = $this->security->xss_clean($this->input->get('show'));

        if (!empty($FileName)) {

            $this->load->helper('file');

            $FileUrl = base_url(config_item('global_media_files') . $FileName);
            $FileType = get_mime_by_extension($FileUrl);
            $LoadFile = @file_get_contents($FileUrl);
            $FileExist = file_exists(FCPATH . config_item('global_media_files') . $FileName);

            if ($FileExist) {

                $Mime_Types = config_item('media_loader_type');

                if (in_array($FileType, $Mime_Types)) {

                    return $this->output
                        ->set_content_type($FileType)
                        ->set_output($LoadFile);
                } else {

                    return show_404();
                }
            } else {

                return show_404();
            }
        } else {

            return show_404();
        }
    }

    public function index_auth()
    {
        if ($this->session->userdata('loginTrue')) {

            if ($this->input->get('p')) {

                $Path = $this->security->xss_clean($this->input->get('p'));
                $PathName = encryptor('decrypt', $Path);
            }

            $FileName = $this->security->xss_clean($this->input->get('show'));

            if (!empty($FileName)) {

                $this->load->helper('file');

                if (!empty($PathName)) {

                    $FileUrl = base_url($PathName . $FileName);
                    $FileType = get_mime_by_extension($FileUrl);
                    $LoadFile = @file_get_contents($FileUrl);
                    $FileExist = file_exists(FCPATH . $PathName . $FileName);
                } else {

                    $FileUrl = base_url(config_item('global_media_files') . $FileName);
                    $FileType = get_mime_by_extension($FileUrl);
                    $LoadFile = @file_get_contents($FileUrl);
                    $FileExist = file_exists(FCPATH . config_item('global_media_files') . $FileName);
                }

                if ($FileExist) {

                    $Mime_Types = config_item('media_loader_type');

                    if (in_array($FileType, $Mime_Types)) {

                        return $this->output
                            ->set_content_type($FileType)
                            ->set_output($LoadFile);
                    } else {

                        return show_404();
                    }
                } else {

                    return show_404();
                }
            } else {

                return show_404();
            }
        } else {

            return redirect('logout');
        }
    }
}

<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
    <div id="sidebar" class="sidebar responsive ace-save-state">
        <?php $this->load->view('Admin/includes/nav_profil') ?>
        <div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
            <i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
        </div>
    </div>
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-user blue"></i>
                        Profil Akun
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="tab-pane in active">
                            <form method="POST" enctype="multipart/form-data" action="<?= base_url('admin_panel/profil/edit/proses') ?>" onsubmit="DisableButton()">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $userName) ?>">
                                <h4 class="header blue bolder smaller">Detail Profil Akun</h4>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-8">
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label no-padding-right">Nama Akun</label>
                                            <div class="col-sm-8">
                                                <input class="col-xs-12 col-sm-10" type="text" readonly value="<?= view($userName) ?>" />
                                            </div>
                                        </div>
                                        <br />
                                        <br />
                                        <br />    
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label no-padding-right">Nama Lengkap</label>
                                            <div class="col-sm-8">
                                                <input name="v_AdminFName" class="col-xs-12 col-sm-10" type="text" required value="<?= view($userFullName) ?>" />
                                            </div>
                                        </div>
                                        <br />
                                        <br />
                                        <br />
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label">Foto Profil</label>
                                            <div class="col-sm-8">
                                                <a href="#" title="Lihat Detail" data-toggle="modal" data-target="#modal-image"><img src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('admin_media_files') . 'images/') . '&show=' . view($userPicture)) ?>" alt="Foto Profil" style="width: auto; max-width: 120px; height: auto; max-height: 100px; padding: 5px; border: 1px solid #ddd"></a>
                                                <div class="space-10"></div>
                                                <input name="v_AdminPicture" class="col-xs-12 col-sm-10" type="file" accept=".png, .jpg, .jpeg">
                                                <?= '<span class="text-danger">' . form_error('v_AdminPicture') . '</span>' ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <h4 class="header blue bolder smaller">Detail Kontak</h4>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-8">
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label no-padding-right">Alamat Email</label>
                                            <div class="col-sm-8">
                                                <input name="v_AdminEmail" class="col-xs-12 col-sm-10" type="email" value="<?= view($userEmail) ?>" />
                                            </div>
                                        </div>
                                        <br />
                                        <br />
                                        <br />
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label no-padding-right">Nomor Handphone</label>
                                            <div class="col-sm-8">
                                                <input name="v_AdminPhone" class="col-xs-12 col-sm-10" type="text" value="<?= view($userPhone) ?>" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal fade" id="modal-image" aria-hidden="true">
                                    <div class="modal-dialog modal-md">
                                        <div class="modal-content center" style="padding: 1em; border-radius: 2px">
                                            <img src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('admin_media_files') . 'images/') . '&show=' . view($userPicture)) ?>" style="width: 100%; max-height: 600px; border: 1px solid #c1c1c1; border-radius: 2px" alt="Foto Profil">
                                        </div>
                                    </div>
                                </div>
                                <div style="margin-top: 25px">
									<div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
										<button class="btn btn-sm btn-primary btn-block" type="submit" id="button-proses"><i class="ace-icon fa fa-check-circle bigger-110"></i> Perbarui Data Profil</button>
									</div>
								</div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<script>
    function DisableButton() {
        var button = document.getElementById('button-proses');
        button.disabled = true;
        button.innerText = 'Memperbarui Data Profil';
    }
</script>
</body>

</html>
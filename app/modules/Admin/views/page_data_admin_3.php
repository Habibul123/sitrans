<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
    <div id="sidebar" class="sidebar responsive ace-save-state">
        <?php $this->load->view('Admin/includes/nav_data_admin') ?>
        <div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
            <i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
        </div>
    </div>
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-users blue"></i>
                        Data Admin
                    </li>
                    <li>
                        Ubah Data
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="btn-group">
                    <button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_admin/' . $AdminID . '/detail') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
                </div>
                <div class="hr hr8 hr-double hr-dotted"></div>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="tab-content col-md-6">
                            <h4 class="header blue bolder"><i class="fa fa-user"></i> Ubah Akun Admin</h4>
                            <?php foreach ($UserData->result() as $User) : ?>
                                <form method="POST" enctype="multipart/form-data" action="<?= base_url('admin_panel/data_admin/' . view($User->id_pengguna) . '/edit/proses') ?>" onsubmit="DisableButton()">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                    <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $User->id_pengguna) ?>">
                                    <input type="hidden" name="form_2" value="<?= encryptor('encrypt', $User->username) ?>">
                                    <div class="form-group">
                                        <label class="control-label">Nama Akun</label>
                                        <div>
                                            <input name="v_UName" class="form-control" type="text" disabled value="<?= view($User->username) ?>">
                                        </div>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Peran Admin</label>
                                        <div>
                                            <input name="v_AdminRole" class="form-control" type="text" disabled value="<?= view($User->peran) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_AdminFName') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nama Lengkap <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_AdminFName" class="form-control" type="text" maxlength="35" required value="<?= view($User->nama_lengkap) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_AdminFName') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Alamat Email</label>
                                        <div>
                                            <input name="v_AdminEmail" class="form-control" type="email" maxlength="25" value="<?= view($User->email) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_AdminEmail') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nomor Handphone</label>
                                        <div>
                                            <input name="v_AdminPhone" class="form-control" type="text" value="<?= view($User->nomor_hp) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_AdminPhone') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Foto Profil</label>
                                        <div>
                                            <a href="#" title="Lihat Detail" data-toggle="modal" data-target="#modal-image"><img src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('admin_media_files') . 'images/') . '&show=' . view($User->foto_profil)) ?>" alt="Foto Profil" style="width: auto; max-width: 120px; height: auto; max-height: 120px; padding: 5px; border: 1px solid #ddd"></a>
                                        </div>
                                        <div class="space-10"></div>
                                        <div>
                                            <input name="v_AdminPicture" class="form-control" type="file" accept=".png, .jpg, .jpeg">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_AdminPicture') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <?php if ($AdminID == $sUserID) : ?>
                                        <div class="alert alert-danger f-1">
                                            <i class="ace-icon fa fa-exclamation-circle bigger-110"></i> Login ulang diperlukan setelah merubah password
                                        </div>
                                    <?php endif ?>
                                    <div class="form-group">
                                        <label class="control-label">Password Login Baru</label>
                                        <div>
                                            <input name="v_UPassword" id="v_UPassword" class="form-control" type="password" maxlength="16">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_UPassword') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Konfirmasi Password Baru</label>
                                        <div>
                                            <input name="Kv_UPassword" id="Kv_UPassword" class="form-control" type="password" maxlength="16">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('Kv_UPassword') . '</span>' ?>
                                    </div>
                                    <p class="alert alert-warning" id="text_alert_1" style="display: none; font-size: 1em">Konfirmasi password tidak sesuai</p>
                                    <a style="text-decoration: none; color: #393939; cursor: pointer" onclick="ShowPassword()">Tampilkan/Sembunyikan Password</a>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Perbarui Data Admin</button>
                                    </div>
                                </form>
                                <div class="modal fade" id="modal-image" aria-hidden="true">
                                    <div class="modal-dialog modal-md">
                                        <div class="modal-content center" style="padding: 1em; border-radius: 2px">
                                            <img src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('admin_media_files') . 'images/') . '&show=' . view($User->foto_profil)) ?>" style="width: 100%; max-height: 600px; border: 1px solid #c1c1c1; border-radius: 2px" alt="Foto Profil">
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<script>
    $(document).ready(function() {
        $('#v_UPassword').keyup(function() {
            var fpassword_1 = document.getElementById('v_UPassword').value;
            var fpassword_2 = document.getElementById('Kv_UPassword').value;

            if (fpassword_2 != fpassword_1) {
                $("#text_alert_1").show();
                $("#button-proses").prop('disabled', true);
            }

            if (fpassword_2 == fpassword_1) {
                $("#text_alert_1").hide();
                $("#button-proses").prop('disabled', false);
            }
        });

        $('#Kv_UPassword').keyup(function() {
            var fpassword_1 = document.getElementById('v_UPassword').value;
            var fpassword_2 = document.getElementById('Kv_UPassword').value;

            if (fpassword_2 != fpassword_1) {

                $("#text_alert_1").show();
                $("#button-proses").prop('disabled', true);

            }

            if (fpassword_2 == fpassword_1) {

                $("#text_alert_1").hide();
                $("#button-proses").prop('disabled', false);
            }
        });
    });

    function ShowPassword() {

        var x_password = document.getElementById('v_UPassword');
        var y_password = document.getElementById('Kv_UPassword');

        if (x_password.type === 'password' || y_password.type === 'password') {
            x_password.type = 'text';
            y_password.type = 'text';

        } else {
            x_password.type = 'password';
            y_password.type = 'password';
        }
    }

    function DisableButton() {

        var button = document.getElementById('button-proses');
        button.disabled = true;
        button.innerText = 'Menyimpan Data Admin'
    }
</script>
</body>

</html>
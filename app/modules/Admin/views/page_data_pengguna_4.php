<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
    <div id="sidebar" class="sidebar responsive ace-save-state">
        <?php $this->load->view('Admin/includes/nav_data_pengguna') ?>
        <div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
            <i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
        </div>
    </div>
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-database blue"></i>
                        Data Pengguna
                    </li>
                    <li>
                        Ubah Data
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="btn-group">
                    <button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_pengguna/' . $userID . '/detail') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
                </div>
                <div class="hr hr8 hr-double hr-dotted"></div>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="tab-content col-md-6">
                            <h4 class="header blue bolder"><i class="fa fa-user"></i> Ubah Data Pengguna</h4>
                            <?php foreach ($UserData->result() as $key => $User) : ?>
                                <form method="POST" action="<?= base_url('admin_panel/data_pengguna/' . view($User->id_pengguna) . '/edit/proses') ?>" onsubmit="DisableButton()">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                    <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $User->id_pengguna) ?>">
                                    <div class="form-group">
                                        <label class="control-label">ID Pembayaran</label>
                                        <div>
                                            <input name="v_UPayID" class="form-control" type="text" maxlength="18" disabled value="<?= view($User->id_pembayaran) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_UPayID') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nomor Induk SIswa (NIS)</label>
                                        <div>
                                            <input name="v_UNIS" class="form-control" type="text" maxlength="18" disabled value="<?= view($User->nis) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_UNIS') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nama Pengguna</label>
                                        <div>
                                            <input name="v_UName" class="form-control" type="text" maxlength="18" disabled value="<?= view($User->username) ?>">
                                        </div>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nama Lengkap <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_UFName" class="form-control" type="text" maxlength="35" required value="<?= view($User->nama_lengkap) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_UFName') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Kode Kelas <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_UClassID" class="form-control" type="text" maxlength="16" required value="<?= view($User->kode_kelas) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_UClassID') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Alamat Email</label>
                                        <div>
                                            <input name="v_UEmail" class="form-control" type="email" maxlength="64" value="<?= view($User->email) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_UEmail') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nomor Handphone</label>
                                        <div>
                                            <input name="v_UPhone" class="form-control" type="number" value="<?= view($User->nomor_hp) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_UPhone') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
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
                                    <p class="alert alert-warning" id="text_1" style="display: none; font-size: 1em">Konfirmasi password tidak sesuai</p>
                                    <a style="text-decoration: none; color: #393939; cursor: pointer" onclick="ShowPassword()">Tampilkan/Sembunyikan Password</a>
                                    <div class="space-18"></div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Perbarui Data Pengguna</button>
                                    </div>
                                </form>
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

                $("#text_1").show();
                $("#button-proses").prop('disabled', true);

            } else {

                $("#text_1").hide();
                $("#button-proses").prop('disabled', false);
            }
        });
    });

    $(document).ready(function() {

        $('#Kv_UPassword').keyup(function() {

            var fpassword_1 = document.getElementById('v_UPassword').value;
            var fpassword_2 = document.getElementById('Kv_UPassword').value;

            if (fpassword_2 != fpassword_1) {

                $("#text_1").show();
                $("#button-proses").prop('disabled', true);

            } else {

                $("#text_1").hide();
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
        button.innerText = "Menyimpan Data Pengguna"
    }
</script>
</body>

</html>
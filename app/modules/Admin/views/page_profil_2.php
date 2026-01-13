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
                        Kata Sandi Login
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="tab-pane in active">
                            <form method="POST" enctype="multipart/form-data" action="<?= base_url('admin_panel/profil/password/proses') ?>" onsubmit="DisableButton()">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $userName) ?>">
                                <h4 class="header blue bolder smaller">Informasi Login Aplikasi</h4>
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
                                            <label class="col-sm-4 control-label no-padding-right">Kata Sandi Saat Ini</label>
                                            <div class="col-sm-8">
                                                <input name="v_AdminCPass" id="v_AdminCPass" class="col-xs-12 col-sm-10" type="password" required maxlength="16">
                                            </div>
                                            <?= '<span class="text-danger">' . form_error('v_AdminCPass') . '</span>' ?>
                                        </div>
                                        <br />
                                        <br />
                                        <br />
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label no-padding-right">Kata Sandi Baru</label>
                                            <div class="col-sm-8">
                                                <input name="v_AdminNPass" id="v_AdminNPass" class="col-xs-12 col-sm-10" type="password" required maxlength="16">
                                            </div>
                                            <?= '<span class="text-danger">' . form_error('v_AdminNPass') . '</span>' ?>
                                        </div>
                                        <br />
                                        <br />
                                        <br />
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label no-padding-right">Konfirmasi Kata Sandi Baru</label>
                                            <div class="col-sm-8">
                                                <input name="v_AdminCnPass" id="v_AdminCnPass" class="col-xs-12 col-sm-10" type="password" required maxlength="16">
                                            </div>
                                            <?= '<span class="text-danger">' . form_error('v_AdminCnPass') . '</span>' ?>
                                        </div>
                                        <br />
                                        <br />
                                        <br />
                                        <div class="form-group">
                                            <div class="col-sm-8">
                                                <a style="text-decoration: none; color: #393939; cursor: pointer" onclick="ShowPassword()">Tampilkan/Sembunyikan Password</a>
                                                <p class="alert alert-warning" id="text_alert_1" style="display: none; margin-top: 15px; font-size: 1em">
                                                    Konfirmasi password tidak sesuai
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div style="margin-top: 20px">
									<div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
										<button class="btn btn-sm btn-primary btn-block" type="submit" id="button-proses"><i class="ace-icon fa fa-check-circle bigger-110"></i> Perbarui Informasi Login</button>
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
    $(document).ready(function() {
        $('#v_AdminNPass').keyup(function() {

            var fpassword_1 = document.getElementById('v_AdminNPass').value;
            var fpassword_2 = document.getElementById('v_AdminCnPass').value;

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

    $(document).ready(function() {
        $('#v_AdminCnPass').keyup(function() {

            var fpassword_1 = document.getElementById('v_AdminNPass').value;
            var fpassword_2 = document.getElementById('v_AdminCnPass').value;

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

    function DisableButton() {
        var button = document.getElementById('button-proses');
        button.disabled = true;
        button.innerText = 'Memperbarui Informasi Login';
    }

    function ShowPassword() {
        var x_password = document.getElementById('v_AdminNPass');
        var y_password = document.getElementById('v_AdminCnPass');

        if (x_password.type === 'password' || y_password.type === 'password') {

            x_password.type = 'text';
            y_password.type = 'text';

        } else {

            x_password.type = 'password';
            y_password.type = 'password';
        }
    }
</script>
</body>

</html>
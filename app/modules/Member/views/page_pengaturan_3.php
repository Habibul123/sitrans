<?php $this->load->view('Member/includes/header') ?>
<?php $this->load->view('Member/includes/nav/pengaturan') ?>
<div class="content-padder uk-margin-small-bottom uk-animation-fade" data-uk-height-viewport="expand: true">
    <div class="uk-container uk-container-expand">
        <hr>
        <div class="uk-grid uk-grid-small" data-uk-grid>
            <div class="uk-width-2-4@l">
                <div class="uk-margin">
                    <a href="<?= base_url('pengaturan') ?>" class="uk-link-reset">
                        <button class="uk-button uk-button-small">
                            <span class="uk-icon" data-uk-icon="icon: chevron-left"></span> Kembali
                        </button>
                    </a>
                </div>
                <div class="uk-card uk-card-small uk-card-default uk-card-hover uk-animation-slide-left-medium">
                    <div class="uk-card-body uk-text-small uk-padding-remove-small">
                        <h4 class="uk-heading-line uk-text-center uk-text-uppercase"><span>Perbarui Kara Sandi Login</span></h4>
                        <form method="post" action="<?= base_url('pengaturan/password/proses') ?>" onsubmit="DisableButton()">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                            <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $PaymentID) ?>">
                            <div class="uk-form-horizontal uk-margin-large-bottom">
                                <div class="uk-margin">
                                    <label class="uk-form-label">Nama Akun</label>
                                    <div class="uk-form-controls">
                                        <input type="text" class="uk-input uk-form-small" disabled value="<?= view($userName) ?>">
                                    </div>
                                </div>
                                <div class="uk-margin">
                                    <label class="uk-form-label">Kata Sandi Saat Ini <span class="uk-text-danger">*</span></label>
                                    <div class="uk-form-controls">
                                        <input type="password" class="uk-input uk-form-small" name="v_UserCrPassword" id="F_CrPassword" required maxlength="16">
                                    </div>
                                    <?= '<span class="uk-text-danger" style="font-size: 0.98em">' . form_error('v_UserCrPassword') . '</span>' ?>
                                </div>
                                <div class="uk-margin">
                                    <label class="uk-form-label">Kata Sandi Baru <span class="uk-text-danger">*</span></label>
                                    <div class="uk-form-controls">
                                        <input type="password" class="uk-input uk-form-small" name="v_UserNwPassword" id="F_NwPassword" required maxlength="16">
                                    </div>
                                    <?= '<span class="uk-text-danger" style="font-size: 0.98em">' . form_error('v_UserNwPassword') . '</span>' ?>
                                </div>
                                <div class="uk-margin">
                                    <label class="uk-form-label">Konfirmasi Kata Sandi Baru <span class="uk-text-danger">*</span></label>
                                    <div class="uk-form-controls">
                                        <input type="password" class="uk-input uk-form-small" name="v_UserCfPassword" id="F_CfPassword" required maxlength="16">
                                    </div>
                                    <?= '<span class="uk-text-danger" style="font-size: 0.98em">' . form_error('v_UserCfPassword') . '</span>' ?>
                                </div>
                                <div class="uk-margin">
                                    <div class="uk-form-controls uk-text-muted">
                                        <p class="uk-alert uk-alert-danger" id="text_alert" style="display: none; font-size: 0.98em">
                                            Konfirmasi kata sandi baru yang dimasukan tidak sesuai, harap periksa kembali.
                                        </p>
                                    </div>
                                </div>
                                <div class="uk-margin">
                                    <div class="uk-form-controls uk-text-muted">
                                        <a style="text-decoration: none; color: #393939; cursor: pointer" onclick="ShowPassword()">Tampilkan/Sembunyikan Password</a>
                                    </div>
                                </div>
                                <div class="uk-margin-medium-top">
                                    <button class="uk-margin-small-top uk-width-auto@s uk-width-1-3@m uk-button uk-button-small uk-button-primary" type="submit" id='button-proses'>
                                        Perbarui Kata Sandi login
                                    </button>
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
<?php $this->load->view('Member/includes/footer') ?>
<script type="text/javascript">
    $(document).ready(function() {

        $('#F_NwPassword').keyup(function() {

            var fpassword_1 = document.getElementById('F_NwPassword').value;
            var fpassword_2 = document.getElementById('F_CfPassword').value;

            if (fpassword_2 != fpassword_1) {

                $("#text_alert").show();
                $("#button-proses").prop('disabled', true);

            }

            if (fpassword_2 == fpassword_1) {

                $("#text_alert").hide();
                $("#button-proses").prop('disabled', false);
            }
        });
    });

    $(document).ready(function() {

        $('#F_CfPassword').keyup(function() {

            var fpassword_1 = document.getElementById('F_NwPassword').value;
            var fpassword_2 = document.getElementById('F_CfPassword').value;

            if (fpassword_2 != fpassword_1) {

                $("#text_alert").show();
                $("#button-proses").prop('disabled', true);

            }

            if (fpassword_2 == fpassword_1) {

                $("#text_alert").hide();
                $("#button-proses").prop('disabled', false);
            }
        });
    });

    function ShowPassword() {

        var x_password = document.getElementById('F_NwPassword');
        var y_password = document.getElementById('F_CfPassword');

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
        button.innerText = 'Memperbarui Kata Sandi Login';
    }
</script>
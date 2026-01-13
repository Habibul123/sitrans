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
                        <h4 class="uk-heading-line uk-text-center uk-text-uppercase"><span>Perbarui Profil Akun</span></h4>
                        <form method="post" action="<?= base_url('pengaturan/profil/proses') ?>" enctype="multipart/form-data" onsubmit="DisableButton()">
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
                                    <label class="uk-form-label" for="v_userFullName">Nama Lengkap</label>
                                    <div class="uk-form-controls">
                                        <input type="text" class="uk-input uk-form-small" id="v_userFullName" name="v_userFullName" value="<?= view($userFullName) ?>">
                                        <?= '<span class="uk-text-danger" style="font-size: 0.98em">' . form_error('v_userFullName') . '</span>' ?>
                                    </div>
                                </div>
                                <div class="uk-margin">
                                    <label class="uk-form-label" for="v_UserPhone">No. Handphone</label>
                                    <div class="uk-form-controls">
                                        <input type="text" class="uk-input uk-form-small" id="v_UserPhone" name="v_UserPhone" value="<?= view($userPhone) ?>">
                                        <?= '<span class="uk-text-danger" style="font-size: 0.98em">' . form_error('v_UserPhone') . '</span>' ?>
                                    </div>
                                </div>
                                <div class="uk-margin">
                                    <label class="uk-form-label" for="v_UserEmail">Alamat Email</label>
                                    <div class="uk-form-controls">
                                        <input type="email" class="uk-input uk-form-small" id="v_UserEmail" name="v_UserEmail" maxlength="35" value="<?= view($userEmail) ?>">
                                        <?= '<span class="uk-text-danger" style="font-size: 0.98em">' . form_error('v_UserEmail') . '</span>' ?>
                                    </div>
                                </div>
                                <div class="uk-margin">
                                    <label class="uk-form-label">Foto Profil</label>
                                    <div class="uk-form-controls">
                                        <a href="#modal-img" uk-toggle>
                                            <img width="150" style="max-height: 140px; border: 1px solid #eee" class="uk-padding-small" src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('member_media_files') . 'images/') . '&show=' . view($userPicture)) ?>" alt="Foto Profil" />
                                        </a>
                                    </div>
                                    <div class="uk-form-controls uk-margin">
                                        <div uk-form-custom="target: true">
                                            <input type="file" name="v_UserPicture" accept=".jpg, .jpeg, .png">
                                            <input class="uk-input uk-form-small uk-width-small uk-text-center" type="text" placeholder="Pilih File" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="uk-margin-medium-top">
                                <button class="uk-margin-small-top uk-width-auto@s uk-width-1-3@m uk-button uk-button-small uk-button-primary" type="submit" id='button-proses'>
                                    Perbarui Profil Akun
                                </button>
                            </div>
                            <div id="modal-img" class="uk-modal-full" uk-modal>
                                <div class="uk-modal-dialog">
                                    <button class="uk-modal-close-full uk-close-medium" type="button" uk-close></button>
                                    <div class="uk-text-center uk-padding-medium" uk-height-viewport>
                                        <a href="#"><img class="uk-margin-large-top" src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('member_media_files') . 'images/') . '&show=' . view($userPicture)) ?>" alt="Foto Profil" uk-img></a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('Member/includes/footer') ?>
<script type="text/javascript">
    function DisableButton() {
        var button = document.getElementById('button-proses');
        button.disabled = true;
        button.innerText = 'Memperbarui Profil Akun';
    }
</script>
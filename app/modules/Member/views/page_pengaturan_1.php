<?php $this->load->view('Member/includes/header') ?>
<?php $this->load->view('Member/includes/nav/pengaturan') ?>
<div class="content-padder uk-margin-small-bottom uk-animation-fade" data-uk-height-viewport="expand: true">
    <div class="uk-container uk-container-expand">
        <hr>
        <div class="uk-grid uk-grid-small" data-uk-grid>
            <div class="uk-width-2-4@l">
                <div class="uk-child-width-1-3@m uk-grid-small uk-grid-match" uk-grid>
                    <div>
                        <div class="uk-card uk-card-small uk-card-default uk-card-body uk-card-hover uk-animation-slide-left-medium uk-text-center">
                            <h3 class="uk-card-title"><span uk-icon="icon: user; ratio: 3.5"></span></h3>
                            <p>
                                <a href="<?= base_url('pengaturan/profil') ?>" class="uk-link-reset">
                                    <button type="button" class="uk-button uk-button-small">Perbarui Profil Akun</button>
                                </a>
                            </p>
                        </div>
                    </div>
                    <div>
                        <div class="uk-card uk-card-small uk-card-default uk-card-body uk-card-hover uk-animation-slide-left-medium uk-text-center">
                            <h3 class="uk-card-title"><span uk-icon="icon: lock; ratio: 3.5"></span></h3>
                            <p>
                                <a href="<?= base_url('pengaturan/password') ?>" class="uk-link-reset">
                                    <button type="button" class="uk-button uk-button-small">Perbarui Kata Sandi Login</button>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('Member/includes/footer') ?>
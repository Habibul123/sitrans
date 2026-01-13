<?php if ($this->session->flashdata('pesan_sukses')) : ?>
    <div class="notyf__container notyf__wrapper" style="position: absolute; z-index: 999">
        <div id="pesan_notifikasi" class="notyf notyf__toast notyf--confirm uk-text-left uk-text-small" uk-alert>
            <span class="uk-margin-small-right uk-icon uk-text-bold" data-uk-icon="icon: warning"></span><?= $this->session->flashdata('pesan_sukses') ?>
        </div>
    </div>
<?php endif ?>
<?php if ($this->session->flashdata('pesan_gagal')) : ?>
    <div class="notyf__container notyf__wrapper" style="position: absolute; z-index: 999">
        <div id="pesan_notifikasi" class="notyf notyf__toast notyf--alert uk-text-left uk-text-small" uk-alert>
            <span class="uk-margin-small-right uk-icon uk-text-bold" data-uk-icon="icon: warning"></span><?= $this->session->flashdata('pesan_gagal') ?>
        </div>
    </div>
<?php endif ?>
<script src="<?= base_url('assets/member/js/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/member/js/uikit.min.js') ?>"></script>
<script src="<?= base_url('assets/member/js/uikit-icons.min.js') ?>"></script>
<script src="<?= base_url('assets/member/js/jquery.transit.min.js') ?>"></script>
<script src="<?= base_url('assets/member/js/notyf.min.js') ?>"></script>
<script src="<?= base_url('assets/member/js/script.js') ?>"></script>
<script src="<?= base_url('assets/member/js/status.js') ?>"></script>
<script>
    $("#pesan_notifikasi").delay(3000).slideUp(200, function() {
        UIkit.alert("#pesan_notifikasi").close();
    });
</script>
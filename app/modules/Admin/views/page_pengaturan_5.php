<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
    <div id="sidebar" class="sidebar responsive ace-save-state">
        <?php $this->load->view('Admin/includes/nav_sistem_umum') ?>
        <div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
            <i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
        </div>
    </div>
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-cog blue"></i>
                        Sistem Umum
                    </li>
                    <li>
                        Mode Pemeliharaan
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="btn-group">
                    <button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/pengaturan') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
                </div>
                <div class="hr hr8 hr-double hr-dotted"></div>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="tab-content col-md-6">
                            <h4 class="header blue bolder"><i class="fa fa-cog"></i> Mode Pemeliharaan</h4>
                            <?php foreach ($systemData->result() as $System) : ?>
                                <form enctype="multipart/form-data" method="POST" action="<?= base_url('admin_panel/pengaturan/perawatan/edit/proses') ?>" onsubmit="DisableButton()">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                    <div class="form-group">
                                        <label class="control-label">Status <span class="text-danger">*</span></label>
                                        <div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_MMode" value="Aktif" <?php if ($System->mode_pemeliharaan == 1) { echo ' checked'; } ?>>
                                                    <span class="lbl">Aktif</span>
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_MMode" value="Non-Aktif" <?php if ($System->mode_pemeliharaan == 0) { echo ' checked'; } ?>>
                                                    <span class="lbl">Non-Aktif</span>
                                                </label>
                                            </div>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_MMode') . '</span>' ?>
                                    </div>
                                    <div class="alert alert-info f-1">
                                        <i class="ace-icon fa fa-exclamation-circle bigger-110"></i> <strong>Mode Pemeliharaan Sistem</strong>
                                        <br />
                                        Apabila mode ini diaktifkan maka hanya akun Admin Sistem saja yang dapat mengakses aplikasi.
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_Password" class="form-control" type="password" required>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_Password') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Simpan Pengaturan</button>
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
    function DisableButton() {
        var button = document.getElementById('button-proses');
        button.disabled = true;
        button.innerText = "Menyimpan Pengaturan";
    }
</script>
</body>

</html>
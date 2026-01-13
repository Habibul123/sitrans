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
                        Pengaturan Aplikasi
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
                            <h4 class="header blue bolder"><i class="fa fa-cog"></i> Pengaturan Umum Aplikasi</h4>
                            <?php foreach ($AppData->result() as $Application) : ?>
                                <form enctype="multipart/form-data" method="POST" action="<?= base_url('admin_panel/pengaturan/aplikasi/edit/proses') ?>" onsubmit="DisableButton()">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                    <div class="form-group">
                                        <label class="control-label">Judul Aplikasi <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_AppTitle" class="form-control" type="text" maxlength="15" required value="<?= view($Application->judul_aplikasi) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_AppTitle') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nama Aplikasi <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_AppName" class="form-control" type="text" maxlength="64" required value="<?= view($Application->nama_aplikasi) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_AppName') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Logo Aplikasi</label>
                                        <div>
                                            <img width="180" height="180" src="<?= base_url('assets/images/' . view($Application->logo_aplikasi)) ?>" style="padding: 5px; border: 1px solid #ddd">
                                        </div>
                                        <div class="space-10"></div>
                                        <small>Maksimal ukuran file adalah 300 KB</small>
                                        <div>
                                            <input name="v_AppLogo" class="form-control" type="file" accept=".png, .jpg, .jpeg">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_AppLogo') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Gambar Halaman Login</label>
                                        <div>
                                            <img width="180" height="180" src="<?= base_url('files?show=' . view($Application->gambar_halaman_login)) ?>" style="padding: 5px; border: 1px solid #ddd">
                                        </div>
                                        <div class="space-10"></div>
                                        <small>Maksimal ukuran file adalah 500 KB</small>
                                        <div>
                                            <input name="v_ImgLogin" class="form-control" type="file" accept=".png, .jpg, .jpeg">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_ImgLogin') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Judul Halaman Umum <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_AppPageTitle" class="form-control" type="text" maxlength="32" required value="<?= view($Application->judul_halaman_umum) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_AppPageTitle') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Judul Halaman Admin <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_AppAdminPTitle" class="form-control" type="text" maxlength="32" required value="<?= view($Application->judul_halaman_admin) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_AppAdminPTitle') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_Password" class="form-control" type="password" required>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_Password') . '</span>' ?>
                                    </div>
                                    <div class="space-18"></div>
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
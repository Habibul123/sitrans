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
                        Detail Sekolah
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
                            <h4 class="header blue bolder"><i class="fa fa-cog"></i> Detail Informasi Sekolah</h4>
                            <?php foreach ($schoolData->result() as $School) : ?>
                                <form enctype="multipart/form-data" method="POST" action="<?= base_url('admin_panel/pengaturan/sekolah/edit/proses') ?>" onsubmit="DisableButton()">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                    <div class="form-group">
                                        <label class="control-label">Nomor Induk Sekolah <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_SchoolID" class="form-control" type="text" maxlength="32" required value="<?= view($School->nomor_induk) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_SchoolID') . '</span>' ?>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Nama Sekolah <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_SchoolName" class="form-control" type="text" maxlength="64" required value="<?= view($School->nama_sekolah) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_SchoolName') . '</span>' ?>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Jenjang Pendidikan <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_SchoolLevel" class="form-control" type="text" maxlength="32" required value="<?= view($School->jenjang_pendidikan) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_SchoolLevel') . '</span>' ?>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Status Akreditasi <span class="text-danger">*</span></label>
                                        <div>
                                            <select class="form-control" name="v_SchoolAcr" required>
                                                <option value="A"<?php if ($School->akreditasi == 'A') { echo ' selected'; } ?>>A</option>
                                                <option value="B"<?php if ($School->akreditasi == 'B') { echo ' selected'; } ?>>B</option>
                                                <option value="C"<?php if ($School->akreditasi == 'C') { echo ' selected'; } ?>>C</option>
                                            </select>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_SchoolAcr') . '</span>' ?>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Logo Sekolah</label>
                                        <div>
                                            <img width="180" height="180" src="<?= base_url('assets/images/' . view($School->logo_sekolah)) ?>" style="padding: 5px; border: 1px solid #ddd">
                                        </div>
                                        <div class="space-10"></div>
                                        <div>
                                            <input name="v_SchoolLogo" class="form-control" type="file" accept=".png, .jpg, .jpeg">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_SchoolLogo') . '</span>' ?>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Nama Kepala Sekolah</label>
                                        <div>
                                            <input name="v_SchoolHName" class="form-control" type="text" maxlength="64" value="<?= view($School->nama_kepala_sekolah) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_SchoolHName') . '</span>' ?>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Alamat Email Sekolah</label>
                                        <div>
                                            <input name="v_SchoolEmail" class="form-control" type="email" maxlength="32" value="<?= view($School->alamat_email) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_SchoolEmail') . '</span>' ?>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Nomor Telepon Sekolah</label>
                                        <div>
                                            <input name="v_SchoolPhone" class="form-control" type="text" maxlength="16" value="<?= view($School->nomor_telepon) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_SchoolPhone') . '</span>' ?>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Alamat Sekolah</label>
                                        <div>
                                            <textarea name="v_SchoolAddress" class="form-control" maxlength="128" rows="5" style="resize: none"><?= view($School->alamat_sekolah) ?></textarea>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_SchoolAddress') . '</span>' ?>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_Password" class="form-control" type="password" required>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_Password') . '</span>' ?>
                                    </div>
                                    <div class="space-18"></div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Simpan Data Sekolah</button>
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
        button.innerText = "Menyimpan Data Sekolah";
    }
</script>
</body>

</html>
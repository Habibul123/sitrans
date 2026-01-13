<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
    <div id="sidebar" class="sidebar responsive ace-save-state">
        <?php $this->load->view('Admin/includes/nav_data_kelas') ?>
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
                        Data Kelas
                    </li>
                    <li>
                        Ubah Data
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="btn-group">
                    <button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_kelas/' . $ClassID . '/detail') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
                </div>
                <div class="hr hr8 hr-double hr-dotted"></div>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="tab-content col-md-6">
                            <h4 class="header blue bolder"><i class="fa fa-users"></i> Ubah Data Kelas</h4>
                            <?php foreach ($classData->result() as $Class) : ?>
                                <form method="POST" action="<?= base_url('admin_panel/data_kelas/' . view($Class->id_data) . '/edit/proses') ?>" onsubmit="DisableButton()">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                    <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $Class->id_data) ?>">
                                    <div class="form-group">
                                        <label class="control-label">Kode Kelas</label>
                                        <div>
                                            <input name="v_ClassCode" class="form-control" type="text" disabled value="<?= view($Class->kode_kelas) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_ClassCode') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nama Kelas <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_ClassName" class="form-control" type="text" maxlength="35" required value="<?= view($Class->nama_kelas) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_ClassName') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nama Jurusan</label>
                                        <div>
                                            <input name="v_ClassMajor" class="form-control" type="text" maxlength="35" value="<?= view($Class->jurusan) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_ClassMajor') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Tahun Ajaran <span class="text-danger">*</span></label>
                                        <?php $Start = date('Y') - 5; $End = date('Y') + 5 ?>
                                        <div>
                                            <select class="form-control" name="v_ClassYear" required>
                                                <?php for ($i = $Start; $i <= $End; $i++) : ?>
                                                    <?php $Year1 = $i . '/' ?>
                                                    <?php $Year2 = $i + 1 ?>
                                                    <option value="<?= $Year1 . $Year2 ?>" <?php if ($Class->tahun_ajaran == $Year1 . $Year2) { echo 'selected'; } ?>><?= $Year1 . $Year2 ?></option>
                                                <?php endfor ?>
                                            </select>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_ClassYear') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Perbarui Data Kelas</button>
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
        button.innerText = 'Menyimpan Data Kelas';
    }
</script>
</body>

</html>
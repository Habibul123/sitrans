<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
    <div id="sidebar" class="sidebar responsive ace-save-state">
        <?php $this->load->view('Admin/includes/nav_label_tagihan') ?>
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
                        Label Tagihan
                    </li>
                    <li>
                        Ubah Data
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="btn-group">
                    <button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/label_tagihan/' . $BillTagID . '/detail') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
                </div>
                <div class="hr hr8 hr-double hr-dotted"></div>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="tab-content col-md-6">
                            <h4 class="header blue bolder"><i class="fa fa-tag"></i> Ubah Label Tagihan</h4>
                            <?php foreach ($billtagData->result() as $BTag) : ?>
                                <form method="POST" action="<?= base_url('admin_panel/label_tagihan/' . view($BTag->id_data) . '/edit/proses') ?>" onsubmit="DisableButton()">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                    <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $BTag->id_data) ?>">
                                    <input type="hidden" name="form_2" value="<?= view($BTag->kode_tagihan) ?>">
                                    <div class="form-group">
                                        <label class="control-label">Kode Tagihan</label>
                                        <div>
                                            <input name="v_BTagCode" class="form-control" type="text" disabled value="<?= view($BTag->kode_tagihan) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_BTagCode') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nama Tagihan <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_BTagName" class="form-control" type="text" maxlength="35" required value="<?= view($BTag->nama_tagihan) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_BTagName') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Kategori Tagihan <span class="text-danger">*</span></label>
                                        <div>
                                            <select class="form-control" name="v_BTagCat" required>
                                                <option value="Tagihan Pendidikan"<?php if ($BTag->kategori == 'Tagihan Pendidikan') { echo ' selected'; } ?>>Tagihan Pendidikan</option>
                                                <option value="Tagihan Lainya"<?php if ($BTag->kategori == 'Tagihan Lainya') { echo ' selected'; } ?>>Tagihan Lainya</option>
                                            </select>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_BTagCat') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Biaya Tagihan <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_BTagCost" class="form-control number" type="text" maxlength="12" required value="<?= view($BTag->total_biaya) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_BTagCost') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="alert alert-info f-1">
                                        <i class="ace-icon fa fa-exclamation-circle bigger-110"></i> Apabila perubahan label tagihan dilakukan pada bidang <b>Nama Tagihan</b> atau <b>Biaya tagihan</b> maka proses singkronisasi data tagihan diperlukan.
                                        <br />
                                        <br />
                                        <input type="checkbox" id="alert" required> <label class="f-1" for="alert" style="cursor: pointer">Saya mengerti dan ingin lanjutkan</label>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-sm btn-primary" id="button-proses" disabled><i class="ace-icon fa fa-check bigger-110"></i> Perbarui Label Tagihan</button>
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

        var button = document.getElementById('button-proses');

        $("#alert").click(function() {

            if ($(this).is(":checked")) {

                button.disabled = false;

            } else {

                button.disabled = true;
            }
        });
    });

    $(function() {

        $('.number').on('input', function() {
            this.value = this.value.replace(/[^\d]/g, '');
        });
    });

    function DisableButton() {
        var button = document.getElementById('button-proses');
        button.disabled = true;
        button.innerText = 'Menyimpan Label Tagihan';
    }
</script>
</body>

</html>
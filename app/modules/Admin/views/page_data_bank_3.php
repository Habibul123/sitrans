<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
    <div id="sidebar" class="sidebar responsive ace-save-state">
        <?php $this->load->view('Admin/includes/nav_data_bank') ?>
        <div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
            <i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
        </div>
    </div>
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-bank blue"></i>
                        Bank Pembayaran
                    </li>
                    <li>
                        Ubah Data
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="btn-group">
                    <button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_bank/' . $BankID . '/detail') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
                </div>
                <div class="hr hr8 hr-double hr-dotted"></div>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="tab-content col-md-6">
                            <h4 class="header blue bolder"><i class="fa fa-credit-card"></i> Ubah Bank Pembayaran</h4>
                            <?php foreach ($bankData->result() as $Bank) : ?>
                                <form method="POST" action="<?= base_url('admin_panel/data_bank/' . view($Bank->id_data) . '/edit/proses') ?>" onsubmit="DisableButton()">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                    <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $Bank->id_data) ?>">
                                    <div class="form-group">
                                        <label class="control-label">Kode Bank</label>
                                        <div>
                                            <input name="v_BankCode" class="form-control" type="text" maxlength="6" value="<?= view($Bank->kode_bank) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_BankCode') . '</span>' ?>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Nama Bank <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_BankName" class="form-control" type="text" maxlength="25" required value="<?= view($Bank->nama_bank) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_BankName') . '</span>' ?>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Nama KCP <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_BankOName" class="form-control" type="text" maxlength="50" required value="<?= view($Bank->nama_kcp) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_BankOName') . '</span>' ?>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Nama Pemilik <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_BankUName" class="form-control" type="text" maxlength="35" required value="<?= view($Bank->nama_pemilik) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_BankUName') . '</span>' ?>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Nomor Rekening <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_BankNumber" class="form-control" type="text" maxlength="20" required value="<?= view($Bank->nomor_rekening) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_BankNumber') . '</span>' ?>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">URL Mobile/Internet Banking</label>
                                        <div>
                                            <input name="v_BankUrl" class="form-control" type="text" value="<?= view($Bank->url_mbanking) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_BankUrl') . '</span>' ?>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Logo Bank</label>
                                        <div>
                                            <img width="auto" height="100" src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('admin_media_files') . 'images/bank/') . '&show=' . view($Bank->logo_bank)) ?>" style="max-width: 360px; padding: 5px; border: 1px solid #ddd">
                                        </div>
                                        <div class="space-10"></div>
                                        <div>
                                            <input name="v_BankLogo" class="form-control" type="file" accept=".png, .jpg, .jpeg">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_BankLogo') . '</span>' ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="v_BankStatus" class="control-label">Status Bank</label>
                                        <div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_BankStatus" value="Aktif" <?php if ($Bank->status == 1) { echo ' checked'; } ?>>
                                                    <span class="lbl">Aktif</span>
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_BankStatus" value="Non-Aktif" <?php if ($Bank->status == 0) { echo ' checked'; } ?>>
                                                    <span class="lbl">Non-Aktif</span>
                                                </label>
                                            </div>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_BankStatus') . '</span>' ?>
                                    </div>
                                    <div class="alert alert-info f-1">
                                        <i class="ace-icon fa fa-exclamation-circle bigger-110"></i> Informasi bank pembayaran akan ditampilkan di halaman member apabila status bank aktif.
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Perbarui Data Bank</button>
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
        button.innerText = "Menyimpan Data bank";
    }
</script>
</body>

</html>
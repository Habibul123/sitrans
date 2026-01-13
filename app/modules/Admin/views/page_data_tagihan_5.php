<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
    <div id="sidebar" class="sidebar responsive ace-save-state">
        <?php $this->load->view('Admin/includes/nav_data_tagihan') ?>
        <div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
            <i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
        </div>
    </div>
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-tag blue"></i>
                        Data Tagihan
                    </li>
                    <li>
                        Ubah Tagihan
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="tab-content col-md-6">
                            <h4 class="header blue bolder"><i class="fa fa-tag"></i> Ubah Data Tagihan</h4>
                            <?php foreach ($billData->result() as $Bill) : ?>
                                <form method="POST" action="<?= base_url('admin_panel/data_tagihan/' . $StudentID . '/edit_tagihan/' . view($Bill->id_tagihan) . '/proses') ?>" onsubmit="DisableButton()">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                    <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $Bill->id_tagihan) ?>">
                                    <input type="hidden" name="form_2" value="<?= view($Bill->kode_tagihan) ?>">
                                    <div class="form-group">
                                        <label class="control-label">Nama Siswa <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_SName" class="form-control" type="text" maxlength="35" required="" value="<?= view($Bill->nama_siswa) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_SName') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Kode Kelas <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_ClassCode" class="form-control" type="text" maxlength="15" required="" value="<?= view($Bill->kode_kelas) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_ClassCode') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Tagihan Bulan <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_Month" class="form-control" type="text" maxlength="15" required="" value="<?= view($Bill->bulan) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_Month') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Tahun <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_Year" class="form-control" type="number" required="" value="<?= view($Bill->tahun) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_Year') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Periode Tagihan <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_BillingPeriod" class="form-control" type="text" maxlength="9" required="" value="<?= view($Bill->periode) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_BillingPeriod') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Tanggal Jatuh Tempo <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_DueDate" class="form-control date-picker" id="date-picker" type="text" required="" value="<?= view($Bill->jatuh_tempo) ?>" data-date-format="dd-mm-yyyy">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_DueDate') . '</span>' ?>
                                    </div>
                                    <div class="alert alert-info f-1">
                                        <i class="ace-icon fa fa-exclamation-circle bigger-110"></i> Untuk menambahkan detail tagihan baru, cukup hanya menambahkan <b>Kode Label Tagihan</b> saja.
                                    </div>
                                    <div style="padding: 10px; background: #f2f2f2">
                                        <div class="form-group">
                                            <label class="control-label">Kode Label Tagihan 1 <span class="text-danger">*</span></label>
                                            <div>
                                                <input name="FU_BillingTCode_1" class="form-control" type="text" required="" value="<?= view($Bill->kode_label_1) ?>">
                                            </div>
                                            <?= '<span class="text-danger">' . form_error('FU_BillingTCode_1') . '</span>' ?>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label">Nama Tagihan 1 <span class="text-danger">*</span></label>
                                            <div>
                                                <input name="FU_BillingName_1" class="form-control" type="text" required="" value="<?= view($Bill->nama_tagihan_1) ?>">
                                            </div>
                                            <?= '<span class="text-danger">' . form_error('FU_BillingName_1') . '</span>' ?>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label">Biaya Tagihan 1 <span class="text-danger">*</span></label>
                                            <div>
                                                <input name="FU_Billing_1" class="form-control" type="number" required="" value="<?= view($Bill->tagihan_1) ?>">
                                            </div>
                                            <?= '<span class="text-danger">' . form_error('FU_Billing_1') . '</span>' ?>
                                        </div>
                                    </div>
                                    <div class="space-10"></div>
                                    <?php for ($i = 2; $i <= $BillPM; $i++) : ?>
                                        <?php

                                        $LoopNumber = '' . $i;

                                        $Var1 = 'kode_label_';
                                        $Var2 = 'tagihan_';
                                        $Var3 = 'nama_tagihan_';

                                        $LabelCode = $Var1 . $LoopNumber;
                                        $BillCost  = $Var2 . $LoopNumber;
                                        $BillName  = $Var3 . $LoopNumber;
                                        ?>
                                        <div class="space-10"></div>
                                        <div style="padding: 10px; background: #f2f2f2">
                                            <?php if ($Bill->$BillCost != 0) : ?>
                                                <div class="form-group">
                                                    <label class="control-label">Kode Label Tagihan <?= $i ?></label>
                                                    <div>
                                                        <input name="FU_BillingTCode_<?= $i ?>" class="form-control" type="text" value="<?= view($Bill->$LabelCode) ?>">
                                                    </div>
                                                    <?= '<span class="text-danger">' . form_error('FU_BillingTCode_' . $i) . '</span>' ?>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label">Nama Tagihan <?= $i ?></label>
                                                    <div>
                                                        <input name="FU_BillingName_<?= $i ?>" class="form-control" type="text" value="<?= view($Bill->$BillName) ?>">
                                                    </div>
                                                    <?= '<span class="text-danger">' . form_error('FU_BillingName_' . $i) . '</span>' ?>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label">Biaya Tagihan <?= $i ?></label>
                                                    <div>
                                                        <input name="FU_Billing_<?= $i ?>" class="form-control" type="number" value="<?= view($Bill->$BillCost) ?>">
                                                    </div>
                                                    <?= '<span class="text-danger">' . form_error('FU_Billing_' . $i) . '</span>' ?>
                                                </div>
                                            <?php else : ?>
                                                <div class="form-group">
                                                    <label class="control-label">Kode Label Tagihan <?= $i ?></label>
                                                    <div>
                                                        <input name="FI_BillingTCode_<?= $i ?>" class="form-control" type="text" value="<?= set_value('FI_BillingTCode_' . $i) ?>">
                                                    </div>
                                                    <?= '<span class="text-danger">' . form_error('FI_BillingTCode_' . $i) . '</span>' ?>
                                                </div>
                                            <?php endif ?>
                                        </div>
                                    <?php endfor ?>
                                    <div class="space-10"></div>
                                    <div class="alert alert-warning f-1">
                                        <i class="ace-icon fa fa-exclamation-circle bigger-110"></i> Proses ubah data tagihan akan membatalkan pembayaran online yang berstatus <b>menunggu pembayaran</b> dan <b>menunggu konfirmasi</b> untuk pembayaran tagihan ini.
                                    </div>
                                    <div class="form-group">
                                        <div class="col-xs-12 col-md-4 no-padding mt-1 mr-05">
                                            <button class="btn btn-sm btn-primary btn-block" type="submit" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Perbarui Data Tagihan</button>
                                        </div>
                                        <div class="col-xs-12 col-md-4 no-padding mt-1">
                                            <button class="btn btn-sm btn-default btn-block" type="button" onclick="window.location.href='<?= base_url('admin_panel/data_tagihan/' . $StudentID . '/detail_tagihan/' . $BillID) ?>'"><i class="ace-icon fa fa-times bigger-110"></i> Batalkan dan Kembali</button>
                                        </div>
                                    </div>
                                </form>
                            <?php endforeach ?>
                        </div>
                        <?php if ($billtagData->num_rows() >= 1) : ?>
                            <div class="col-md-1"></div>
                            <div class="widget-box widget-color-blue col-md-5">
                                <div class="widget-header">
                                    <h5 class="widget-title bigger lighter">
                                        <i class="ace-icon fa fa-tag"></i>
                                        Daftar Label Tagihan
                                    </h5>
                                </div>
                                <div class="widget-main no-padding">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead class="thin-border-bottom">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Kode</th>
                                                    <th>Nama Tagihan</th>
                                                    <th>Biaya</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $Nomor = 1 ?>
                                                <?php foreach ($billtagData->result() as $BillTag) : ?>
                                                    <tr>
                                                        <td><?= $Nomor++ ?></td>
                                                        <td><?= view($BillTag->kode_tagihan) ?></td>
                                                        <td><?= view($BillTag->nama_tagihan) ?></td>
                                                        <td><?= view($BillTag->total_biaya) ?></td>
                                                    </tr>
                                                <?php endforeach ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<?php $this->load->view('Admin/includes/datepicker') ?>
<script>
    function DisableButton() {

        var button = document.getElementById("button-proses");
        button.disabled = true;
        button.innerText = "Menyimpan Data Tagihan";
    }

    $('#date-picker').datepicker({
        autoclose: true,
        todayHighlight: true
    });
</script>
</body>

</html>
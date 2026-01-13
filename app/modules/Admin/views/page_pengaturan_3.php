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
                        Pengaturan Sistem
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
                            <h4 class="header blue bolder"><i class="fa fa-cog"></i> Pengaturan Sistem Aplikasi</h4>
                            <?php foreach ($systemData->result() as $System) : ?>
                                <form method="POST" action="<?= base_url('admin_panel/pengaturan/sistem/edit/proses') ?>" onsubmit="DisableButton()">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                    <div class="form-group">
                                        <label class="control-label">Jumlah Maksimal Tagihan Perbulan <span class="text-danger">*</span></label>
                                        <div>
                                            <select class="form-control" name="v_BillingPM" required>
                                                <?php for ($i = 1; $i <= 10; $i++) : ?>
                                                    <option value="<?= $i ?>" <?php if ($System->jumlah_tagihan_perbulan == $i) { echo ' selected'; } ?>><?= $i ?> Tagihan</option>
                                                <?php endfor ?>
                                            </select>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_BillingPM') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Jumlah Minimal Biaya Tagihan <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_MinBillCost" class="form-control" type="number" required value="<?= view($System->minimal_biaya_tagihan) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_MinBillCost') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Tanggal Jatuh Tempo Tagihan <span class="text-danger">*</span></label>
                                        <div>
                                            <select class="form-control" name="v_DueDate" required>
                                                <option value="<?= view($System->tanggal_jatuh_tempo) ?>"><?= view($System->tanggal_jatuh_tempo) ?></option>
                                                <?php for ($Looping = 1; $Looping <= 31; $Looping++) : ?>
                                                    <option value="<?= $Looping ?>"><?= $Looping ?></option>
                                                <?php endfor ?>
                                            </select>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_DueDate') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Izinkan Pembayaran Mandiri <span class="text-danger">*</span></label>
                                        <div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_AllowPay" value="Aktif" <?php if ($System->pembayaran_mandiri == 1) { echo ' checked'; } ?>>
                                                    <span class="lbl">Aktif</span>
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_AllowPay" value="Non-Aktif" <?php if ($System->pembayaran_mandiri == 0) { echo ' checked'; } ?>>
                                                    <span class="lbl">Non-Aktif</span>
                                                </label>
                                            </div>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_AllowPay') . '</span>' ?>
                                    </div>
                                    <div class="alert alert-info f-1">
                                        <i class="ace-icon fa fa-exclamation-circle bigger-110"></i> <strong>Izinkan Pembayaran Mandiri</strong>
                                        <br />
                                        Mengizinkan siswa untuk melakukan pembayaran tagihan secara mandiri pada halaman member.
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Sistem Pembayaran Otomatis <span class="text-danger">*</span></label>
                                        <div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_PaymentAuto" value="Aktif" <?php if ($System->pembayaran_otomatis == 1) { echo ' checked'; } ?>>
                                                    <span class="lbl">Aktif</span>
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_PaymentAuto" value="Non-Aktif" <?php if ($System->pembayaran_otomatis == 0) { echo ' checked'; } ?>>
                                                    <span class="lbl">Non-Aktif</span>
                                                </label>
                                            </div>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_PaymentAuto') . '</span>' ?>
                                    </div>
                                    <div class="alert alert-info f-1">
                                        <i class="ace-icon fa fa-exclamation-circle bigger-110"></i> <strong>Sistem Pembayaran Otomatis</strong>
                                        <br />
                                        Jika fitur sistem pembayaran otomatis melalui payment gateway diaktifkan, maka pastikan Anda telah melakukan konfigurasi API Keys Midtrans pada file config midtrans.php.
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Biaya Admin Pembayaran <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_AdminCost" class="form-control" type="number" required value="<?= view($System->biaya_admin) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_AdminCost') . '</span>' ?>
                                    </div>
                                    <div class="alert alert-info f-1">
                                        <i class="ace-icon fa fa-exclamation-circle bigger-110"></i> <strong>Biaya Admin Pembayaran</strong>
                                        <br />
                                        Biaya admin hanya berlaku untuk pembayaran dengan metode pembayaran online atau transfer bank.
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Jumlah Minimal Pembayaran Tagihan <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_Minpay" class="form-control" type="number" required value="<?= view($System->minimal_pembayaran) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_Minpay') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Jumlah Minimal Cicilan Tagihan <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_MinInstallment" class="form-control" type="number" required value="<?= view($System->minimal_cicilan_tagihan) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_MinInstallment') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Notifikasi Pembayaran Via Email <span class="text-danger">*</span></label>
                                        <div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_EmailNotif" value="Aktif" <?php if ($System->notifikasi_email == 1) { echo ' checked'; } ?>>
                                                    <span class="lbl">Aktif</span>
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_EmailNotif" value="Non-Aktif" <?php if ($System->notifikasi_email == 0) { echo ' checked'; } ?>>
                                                    <span class="lbl">Non-Aktif</span>
                                                </label>
                                            </div>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_EmailNotif') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Notifikasi Pembayaran Via Aplikasi <span class="text-danger">*</span></label>
                                        <div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_AppNotif" value="Aktif" <?php if ($System->notifikasi_aplikasi == 1) { echo ' checked'; } ?>>
                                                    <span class="lbl">Aktif</span>
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_AppNotif" value="Non-Aktif" <?php if ($System->notifikasi_aplikasi == 0) { echo ' checked'; } ?>>
                                                    <span class="lbl">Non-Aktif</span>
                                                </label>
                                            </div>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_AppNotif') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Password Default Pengguna</label>
                                        <div>
                                            <input name="v_DefaultPassword" class="form-control" type="password" maxlength="16">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_DefaultPassword') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Hapus Total Data Siswa <span class="text-danger">*</span></label>
                                        <div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_PurgeDelete" value="Aktif" <?php if ($System->hapus_total_data_siswa == 1) { echo ' checked'; } ?>>
                                                    <span class="lbl">Aktif</span>
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_PurgeDelete" value="Non-Aktif" <?php if ($System->hapus_total_data_siswa == 0) { echo ' checked'; } ?>>
                                                    <span class="lbl">Non-Aktif</span>
                                                </label>
                                            </div>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_PurgeDelete') . '</span>' ?>
                                    </div>
                                    <div class="alert alert-info f-1">
                                        <i class="ace-icon fa fa-exclamation-circle bigger-110"></i> <strong>Hapus Total Data Siswa</strong>
                                        <br />
                                        seluruh data siswa seperti data tagihan, data pembayaran, data transaksi dan sebagainya setelah proses hapus data siswa berhasil.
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
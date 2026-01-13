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
                        Lihat Detail
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="btn-group">
                    <button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_bank') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
                </div>
                <div class="hr hr8 hr-double hr-dotted"></div>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="tab-content col-md-6">
                            <h4 class="header blue bolder"><i class="fa fa-credit-card"></i> Detail Bank Pembayaran</h4>
                            <?php foreach ($bankData->result() as $Bank) : ?>
                                <?php $BankName = view($Bank->nama_bank) ?>
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th class="col-md-3">Kode Bank</th>
                                            <td><?= view($Bank->kode_bank) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Nama Bank</th>
                                            <td><?= view($Bank->nama_bank) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Nama KCP</th>
                                            <td><?= view($Bank->nama_kcp) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Nama Pemilik</th>
                                            <td><?= view($Bank->nama_pemilik) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Nomor Rekening</th>
                                            <td><?= view($Bank->nomor_rekening) ?></td>
                                        </tr>
                                        <tr>
                                            <th>I-Banking</th>
                                            <td><?= view($Bank->url_mbanking) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="align-middle">Logo Bank</th>
                                            <td style="padding: 1em"><img src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('admin_media_files') . 'images/bank/') . '&show=' . view($Bank->logo_bank)) ?>" style="width: 150px; min-width: 130px; max-width: 150px; padding: 0.5em; border: 1px solid #ddd"></td>
                                        </tr>
                                        <tr>
                                            <th>Status Bank</th>
                                            <?php if ($Bank->status == '1') { $Status = 'Aktif'; } else { $Status = 'Non-Aktif'; } ?>
                                            <td><?= $Status ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                        </div>
                    </div>
                    <div class="col-xs-12">
                        <div class="space-10"></div>
                        <?php if ($userRole == 'Administrator' or $userRole == 'Super-Admin') : ?>
                            <div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
                                <button class="btn btn-xs btn-primary btn-block" onclick="window.location.href='<?= base_url('admin_panel/data_bank/' . view($Bank->id_data) . '/edit') ?>'"><i class="ace-icon fa fa-edit bigger-110"></i> Ubah Data</button>
                            </div>
                            <div class="col-xs-12 col-md-2 no-padding mt-1">
                                <button class="btn btn-xs btn-danger btn-block" type="button" id="button-delete"><i class="ace-icon fa fa-trash bigger-110"></i> Hapus Data</button>
                            </div>
                        <?php endif ?>
                    </div>
                    <?php if ($userRole == 'Administrator' or $userRole == 'Super-Admin') : ?>
                        <form method="POST" action="<?= base_url('admin_panel/data_bank/' . view($Bank->id_data) . '/delete') ?>" id="form-delete">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                            <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $Bank->id_data) ?>">
                            <input type="hidden" name="form_2" value="<?= encryptor('encrypt', $Bank->nama_bank . ' (' . $Bank->nomor_rekening . ')') ?>">
                        </form>
                    <?php endif ?>
                    <div class="space-18"></div>
                <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<?php if ($userRole == 'Administrator' or $userRole == 'Super-Admin') : ?>
    <script>
        $("#button-delete").click(function() {
            $.confirm({
                title: '<h4>Konfirmasi Hapus Data Bank</h4>',
                content: '<p>Apakah Anda yakin akan menghapus data bank pembayaran ini?</p>' +
                    '<p><b class="text-danger">PERHATIAN!</b><br />Data yang telah dihapus tidak bisa dikembalikan.</p>',
                buttons: {
                    Konfirmasi: {
                        btnClass: 'btn-sm btn-danger',
                        action: function() {
                            $("#form-delete").submit();
                        }
                    },
                    Batalkan: function() {}
                },
                columnClass: 'medium',
            });
        });
    </script>
<?php endif ?>
</body>

</html>
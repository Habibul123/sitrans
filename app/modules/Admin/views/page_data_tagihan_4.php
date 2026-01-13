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
                        Detail Tagihan
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <button class="btn btn-xs btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_tagihan/' . $StudentID . '/list_tagihan') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
                <div class="row">
                    <div class="col-xs-12">
                        <h3 class="blue">Detail Data Tagihan</h3>
                        <div class="space-10"></div>
                        <?php $this->load->view('Admin/includes/student-detail') ?>
                        <?php $this->load->view('Admin/includes/sbill-detail') ?>
                        <form method="POST" action="<?= base_url('admin_panel/data_tagihan/' . $StudentID . '/detail_tagihan/' . view($BillID . '/delete')) ?>" id="form-delete">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                            <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $BillID) ?>">
                            <input type="hidden" name="form_2" value="<?= encryptor('encrypt', $BillCode) ?>">
                        </form>
                        <div>
                            <?php if ($BillStatus == 'Belum Lunas') : ?>
                                <div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
                                    <a href="<?= base_url('admin_panel/data_tagihan/' . $StudentID . '/edit_tagihan/' . view($BillID)) ?>" class="btn btn-sm btn-primary btn-block"><i class="ace-icon fa fa-edit bigger-110"></i> Ubah Data Tagihan</a>
                                </div>
                            <?php endif ?>
                            <div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
                                <button class="btn btn-sm btn-danger btn-block" type="button" id="button-delete"><i class="ace-icon fa fa-trash bigger-110"></i> Hapus Data Tagihan</button>
                            </div>
                            <?php if ($billData->num_rows() == 1 and $BillStatus == 'Belum Lunas') : ?>
                                <div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
                                    <button class="btn btn-sm btn-success btn-block" onclick="window.location.href='<?= base_url('admin_panel/pembayaran/tunai/' . $StudentID . '/bayar_tagihan/' . encryptor('encrypt', $BillID)) ?>'"><i class="ace-icon fa fa-money bigger-110"></i> Bayar Tagihan</button>
                                </div>
                            <?php endif ?>
                        </div>
                        <?php if ($paymentData->num_rows() >= 1) : ?>
                            <div class="space-10"></div>
                            <div class="col-xs-12 no-padding" style="margin-bottom: 2em">
                                <div class="space-10"></div>
                                <h3 class="header smaller lighter blue">Riwayat Pembayaran Tagihan</h3>
                                <?php if ($paymentData->num_rows() > 1) : ?>
                                    <div>
                                        <button class="btn btn-xs btn-primary" id="button-print"><i class="ace-icon fa fa-print bigger-110"></i> Cetak Bukti Pembayaran</button>
                                    </div>
                                <?php endif ?>
                                <div class="space-10"></div>
                                <div class="table-responsive no-border">
                                    <?php if ($paymentData->num_rows() > 1) : ?>
                                        <form method="POST" action="<?= base_url('admin_panel/pembayaran/tunai/' . $StudentID . '/cetak_bukti') ?>" id="form-print" target="_blank">
                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                        <?php endif ?>
                                        <table class="table table-sm table-striped table-hover table-bordered">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">
                                                        <label class="pos-rel">
                                                            <input type="checkbox" name="DataID" class="ace checkbox" id="check-all">
                                                            <span class="lbl"></span>
                                                        </label>
                                                    </th>
                                                    <th class="text-center">#</th>
                                                    <th>Nama Penyetor</th>
                                                    <th>Status Penyetor</th>
                                                    <th>Total Pembayaran</th>
                                                    <th>Tipe Pembayaran</th>
                                                    <th>Metode Pembayaran</th>
                                                    <th>Waktu Pembayaran</th>
                                                    <th>Status</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $No = 1 ?>
                                                <?php foreach ($paymentData->result() as $Payment) : ?>
                                                    <tr>
                                                        <?php if ($Payment->sistem_pembayaran == 'm_pay') : ?>
                                                            <td class="text-center">
                                                                <label class="pos-rel">
                                                                    <input type="checkbox" class="ace" disabled>
                                                                    <span class="lbl"></span>
                                                                </label>
                                                            </td>
                                                        <?php else : ?>
                                                            <td class="text-center">
                                                                <label class="pos-rel">
                                                                    <input type="checkbox" class="ace checkbox" name="DataID[]" value="<?= $Payment->id_data ?>">
                                                                    <span class="lbl"></span>
                                                                </label>
                                                            </td>
                                                        <?php endif ?>
                                                        <td><?= $No++ ?></td>
                                                        <td><?= view($Payment->nama_penyetor) ?></td>
                                                        <td><?= view($Payment->status_penyetor) ?></td>
                                                        <td>
                                                            Rp. <?= view(number_format($Payment->total_pembayaran)) ?>
                                                            <br />
                                                            <?php if ($Payment->sistem_pembayaran == 'm_pay') {
                                                                echo '<span class="text-warning">(pembayaran tagihan ganda)</span>';
                                                            } ?>
                                                        </td>
                                                        <td><?= view($Payment->tipe_pembayaran) ?></td>
                                                        <td><?= view($Payment->metode_pembayaran) ?></td>
                                                        <td><?= view($Payment->waktu_pembayaran) ?></td>
                                                        <td class="text-success"><b><?= view($Payment->status) ?></b></td>
                                                        <td class="center">
                                                            <a href="<?= base_url('admin_panel/data_pembayaran/' . view($Payment->id_data) . '/detail') ?>" class="btn btn-xs btn-primary" target="_blank" title="Lihat detail pembayaran"><i class="ace-icon fa fa-info-circle bigger-110"></i> Detail</a>
                                                            <a href="<?= base_url('admin_panel/data_pembayaran/print/' . encryptor('encrypt', $Payment->id_data)) ?>" class="btn btn-xs btn-info" target="_blank"><i class="ace-icon fa fa-print bigger-110"></i> Cetak Bukti</a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach ?>
                                                <tr>
                                                    <td class="tbl-heading" colspan="10"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <?php if ($paymentData->num_rows() > 1) : ?>
                                        </form>
                                    <?php endif ?>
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
<script>
    $(document).ready(function() {

        $("#check-all").click(function() {

            if ($(this).is(":checked")) {

                $(".checkbox").prop("checked", true);

            } else {

                $(".checkbox").prop("checked", false);
            }
        });
    });

    $("#button-print").click(function() {

        if ($(".checkbox").is(":checked")) {

            $.confirm({
                title: '<h4>Konfirmasi Cetak Struk</h4>',
                content: '<p>Apakah Anda yakin akan mencetak struk untuk data pembayaran yang dipilih?</p>',
                buttons: {
                    Konfirmasi: {
                        btnClass: 'btn-sm btn-primary',
                        action: function() {
                            $("#form-print").submit();
                        }
                    },
                    Batalkan: function() {}
                },
                columnClass: 'small',
            });

        } else {

            $.alert({
                title: '<h4>Konfirmasi Cetak Struk</h4>',
                content: 'Harap memilih minimal satu data pembayaran',
            });
        }
    });

    $("#button-delete").click(function() {
        $.confirm({
            title: '',
            content: '<p>Apakah Anda yakin akan menghapus data tagihan ini?</p>' +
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
</body>

</html>
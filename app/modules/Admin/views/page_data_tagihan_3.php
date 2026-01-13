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
                        Daftar Tagihan
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="btn-group">
                    <button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_tagihan') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
                    <?php if ($unpaidBill->num_rows() >= 1) : ?>
                        <button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_tagihan/' . $StudentID . '/list_tagihan/ekspor') ?>'" title="Download File Ekspor Untuk Data Tagihan Siswa Ini"><i class="fa fa-file-text-o"></i> Download File Ekspor</button>
                        <button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_tagihan/' . $StudentID . '/list_tagihan/syn') ?>'" title="Singkronisasi Data Tagihan Untuk Siswa Ini"><i class="fa fa-undo"></i> Sinkronisasi Data</button>
                    <?php endif ?>
                </div>
                <div class="row">
                    <div class="col-xs-12">
                        <h3 class="blue">Daftar Tagihan Siswa</h3>
                        <div class="space-10"></div>
                        <?php $this->load->view('Admin/includes/student-detail') ?>
                        <div class="space-10"></div>
                        <div class="hr hr8 hr-double hr-dotted"></div>
                        <div class="tabbable" style="margin-top: 2em">
                            <div class="widget-box transparent" id="recent-box">
                                <ul class="nav nav-tabs padding-0 tab-size-bigger" id="myTab">
                                    <li class="active">
                                        <a data-toggle="tab" href="#UPBill">
                                            Belum Lunas
                                        </a>
                                    </li>
                                    <li>
                                        <a data-toggle="tab" href="#PDBill">
                                            Tagihan Lunas
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content no-border padding-0">
                                    <div id="UPBill" class="tab-pane fade in active">
                                        <?php if ($unpaidBill->num_rows() > 1) : ?>
                                            <div class="space-10"></div>
                                            <div class="btn-group">
                                                <button data-toggle="dropdown" class="btn btn-default btn-sm dropdown-toggle">
                                                    Data yang dipilih
                                                    <span class="ace-icon fa fa-caret-down icon-on-right"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a href="#" id="button-delete-1"><i class="ace-icon fa fa-trash bigger-110"></i> Hapus Data</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        <?php endif ?>
                                        <div class="space-10"></div>
                                        <div class="table-responsive no-border">
                                            <form method="POST" action="<?= base_url('admin_panel/data_tagihan/' . $StudentID . '/list_tagihan/delete') ?>" id="form-delete-1">
                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                                <table class="table table-sm table-striped table-hover table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center">
                                                                <label class="pos-rel">
                                                                    <input type="checkbox" class="ace" id="check-all-1">
                                                                    <span class="lbl"></span>
                                                                </label>
                                                            </th>
                                                            <th class="text-center">#</th>
                                                            <th>Tagihan</th>
                                                            <th class="text-center">Periode</th>
                                                            <th class="text-center">Rincian Tagihan</th>
                                                            <th class="text-center">Jatuh Tempo</th>
                                                            <th class="text-right">Total Biaya</th>
                                                            <th class="text-right">Jumlah Dibayar</th>
                                                            <th class="text-right">Sisa Tunggakan</th>
                                                            <th></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if ($unpaidBill->num_rows() >= 1) : ?>
                                                            <?php $No = 1; ?>
                                                            <?php foreach ($unpaidBill->result() as $Bill) : ?>
                                                                <tr>
                                                                    <td class="text-center align-middle">
                                                                        <label class="pos-rel">
                                                                            <input type="checkbox" class="ace checkbox-1" name="BillingID[]" value="<?= view($Bill->id_tagihan) ?>">
                                                                            <span class="lbl"></span>
                                                                        </label>
                                                                    </td>
                                                                    <td class="text-center align-middle"><?= $No++ ?></td>
                                                                    <td class="align-middle"><?= view($Bill->bulan . ' ' . $Bill->tahun) ?></td>
                                                                    <td class="text-center align-middle"><?= view($Bill->periode) ?></td>
                                                                    <td>
                                                                        <ul>
                                                                            <li><?= view($Bill->nama_tagihan_1) ?></li>
                                                                            <?php if ($Bill->tagihan_2 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_2) ?></li>
                                                                            <?php endif ?>
                                                                            <?php if ($Bill->tagihan_3 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_3) ?></li>
                                                                            <?php endif ?>
                                                                            <?php if ($Bill->tagihan_4 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_4) ?></li>
                                                                            <?php endif ?>
                                                                            <?php if ($Bill->tagihan_5 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_5) ?></li>
                                                                            <?php endif ?>
                                                                            <?php if ($Bill->tagihan_6 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_6) ?></li>
                                                                            <?php endif ?>
                                                                            <?php if ($Bill->tagihan_7 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_7) ?></li>
                                                                            <?php endif ?>
                                                                            <?php if ($Bill->tagihan_8 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_8) ?></li>
                                                                            <?php endif ?>
                                                                            <?php if ($Bill->tagihan_9 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_9) ?></li>
                                                                            <?php endif ?>
                                                                            <?php if ($Bill->tagihan_10 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_10) ?></li>
                                                                            <?php endif ?>
                                                                        </ul>
                                                                    </td>
                                                                    <td class="text-center align-middle"><?= view($Bill->jatuh_tempo) ?></td>
                                                                    <td class="align-middle text-right">Rp. <?= number_format($Bill->total_biaya) ?></td>
                                                                    <td class="align-middle text-success text-right">Rp. <?= number_format($Bill->jumlah_dibayar) ?></td>
                                                                    <td class="align-middle text-danger text-right">Rp. <?= number_format($Bill->sisa_tagihan) ?></td>
                                                                    <td class="align-middle center">
                                                                        <div class="action-buttons">
                                                                            <a class="blue" href="<?= base_url('admin_panel/data_tagihan/' . $StudentID . '/detail_tagihan/' . view($Bill->id_tagihan)) ?>" title="Detail Tagihan"><i class="ace-icon fa fa-search-plus bigger-150"></i></a>
                                                                            <a class="green" href="<?= base_url('admin_panel/data_tagihan/' . $StudentID . '/edit_tagihan/' . view($Bill->id_tagihan)) ?>" title="Edit Tagihan"><i class="ace-icon fa fa-pencil bigger-150"></i></a>
                                                                            <a class="green" href="<?= base_url('admin_panel/pembayaran/tunai/' . $StudentID . '/bayar_tagihan/' . encryptor('encrypt', $Bill->id_tagihan)) ?>" title="Bayar Tagihan"><i class="ace-icon fa fa-money bigger-150"></i></a>
                                                                            <a class="red" href="<?= base_url('admin_panel/data_tagihan/' . $StudentID . '/list_tagihan/delete/' . encryptor('encrypt', $Bill->id_tagihan)) ?>" onclick="return confirm('Apakah Anda yakin akan menghapus data tagihan yang dipilih?')" title="Hapus Tagihan"><i class="ace-icon fa fa-trash-o bigger-150"></i></a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach ?>
                                                        <?php else : ?>
                                                            <tr>
                                                                <td class="text-center" colspan="10">Tidak terdapat tagihan belum lunas</td>
                                                            </tr>
                                                        <?php endif ?>
                                                        <tr>
                                                            <td class="tbl-heading" colspan="10"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </form>
                                        </div>
                                    </div>
                                    <div id="PDBill" class="tab-pane fade in">
                                        <?php if ($paidBill->num_rows() > 1) : ?>
                                            <div class="space-10"></div>
                                            <div class="btn-group">
                                                <button data-toggle="dropdown" class="btn btn-default btn-sm dropdown-toggle">
                                                    Data yang dipilih
                                                    <span class="ace-icon fa fa-caret-down icon-on-right"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a href="#" id="button-delete-2"><i class="ace-icon fa fa-trash bigger-110"></i> Hapus Data</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        <?php endif ?>
                                        <div class="space-10"></div>
                                        <div class="table-responsive">
                                            <form method="POST" action="<?= base_url('admin_panel/data_tagihan/' . $StudentID . '/list_tagihan/delete') ?>" id="form-delete-2">
                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                                <table class="table table-sm table-striped table-hover table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center">
                                                                <label class="pos-rel">
                                                                    <input type="checkbox" class="ace" id="check-all-2">
                                                                    <span class="lbl"></span>
                                                                </label>
                                                            </th>
                                                            <th class="text-center">#</th>
                                                            <th>Tagihan</th>
                                                            <th class="text-center">Periode</th>
                                                            <th class="text-center">Rincian Tagihan</th>
                                                            <th class="text-center">Tipe Pembayaran</th>
                                                            <th class="text-right">Total Biaya</th>
                                                            <th class="text-right">Jumlah Dibayar</th>
                                                            <th></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if ($paidBill->num_rows() >= 1) : ?>
                                                            <?php $No = 1;
                                                            foreach ($paidBill->result() as $Bill) : ?>
                                                                <tr>
                                                                    <td class="text-center align-middle">
                                                                        <label class="pos-rel">
                                                                            <input type="checkbox" class="ace checkbox-2" name="BillingID[]" value="<?= view($Bill->id_tagihan) ?>">
                                                                            <span class="lbl"></span>
                                                                        </label>
                                                                    </td>
                                                                    <td class="text-center align-middle"><?= $No++ ?></td>
                                                                    <td class="align-middle"><?= view($Bill->bulan . ' ' . $Bill->tahun) ?></td>
                                                                    <td class="text-center align-middle"><?= view($Bill->periode) ?></td>
                                                                    <td class="align-middle">
                                                                        <ul>
                                                                            <li><?= view($Bill->nama_tagihan_1) ?></li>
                                                                            <?php if ($Bill->tagihan_2 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_2) ?></li>
                                                                            <?php endif ?>
                                                                            <?php if ($Bill->tagihan_3 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_3) ?></li>
                                                                            <?php endif ?>
                                                                            <?php if ($Bill->tagihan_4 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_4) ?></li>
                                                                            <?php endif ?>
                                                                            <?php if ($Bill->tagihan_5 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_5) ?></li>
                                                                            <?php endif ?>
                                                                            <?php if ($Bill->tagihan_6 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_6) ?></li>
                                                                            <?php endif ?>
                                                                            <?php if ($Bill->tagihan_7 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_7) ?></li>
                                                                            <?php endif ?>
                                                                            <?php if ($Bill->tagihan_8 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_8) ?></li>
                                                                            <?php endif ?>
                                                                            <?php if ($Bill->tagihan_9 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_9) ?></li>
                                                                            <?php endif ?>
                                                                            <?php if ($Bill->tagihan_10 != 0) : ?>
                                                                                <li><?= view($Bill->nama_tagihan_10) ?></li>
                                                                            <?php endif ?>
                                                                        </ul>
                                                                    </td>
                                                                    <td class="align-middle text-center"><?= view($Bill->tipe_pembayaran) ?></td>
                                                                    <td class="align-middle text-right">Rp. <?= number_format($Bill->total_biaya) ?></td>
                                                                    <td class="align-middle text-success text-right">Rp. <?= number_format($Bill->jumlah_dibayar) ?></td>
                                                                    <td class="text-center align-middle">
                                                                        <a class="btn btn-xs btn-info" href="<?= base_url('admin_panel/data_tagihan/' . $StudentID . '/detail_tagihan/' . view($Bill->id_tagihan)) ?>" title="Lihat Detail Tagihan"><i class="ace-icon fa fa-info-circle bigger-120"></i> Detail</a>
                                                                        <a class="btn btn-xs btn-danger" href="<?= base_url('admin_panel/data_tagihan/' . $StudentID . '/list_tagihan/delete/' . encryptor('encrypt', $Bill->id_tagihan)) ?>" onclick="return confirm('Apakah Anda yakin akan menghapus data tagihan yang dipilih?')" title="Hapus Tagihan"><i class="ace-icon fa fa-trash-o bigger-120"></i> Hapus</a>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach ?>
                                                        <?php else : ?>
                                                            <tr>
                                                                <td class="text-center" colspan="9">Tidak terdapat tagihan lunas</td>
                                                            </tr>
                                                        <?php endif ?>
                                                        <tr>
                                                            <td class="tbl-heading" colspan="9"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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

        $("#check-all-1").click(function() {

            if ($(this).is(":checked")) {

                $(".checkbox-1").prop("checked", true);

            } else {

                $(".checkbox-1").prop("checked", false);
            }
        });

        $("#check-all-2").click(function() {

            if ($(this).is(":checked")) {

                $(".checkbox-2").prop("checked", true);

            } else {

                $(".checkbox-2").prop("checked", false);
            }
        });
    });

    $("#button-delete-1").click(function() {

        if ($(".checkbox-1").is(":checked")) {

            $.confirm({
                title: '<h4>Konfirmasi Hapus Tagihan</h4>',
                content: '<p>Apakah Anda yakin akan menghapus data tagihan yang dipilih?</p>' +
                    '<p><b class="text-danger">PERHATIAN!</b><br />Data yang telah di hapus tidak bisa dikembalikan.</p>',
                buttons: {
                    Konfirmasi: {
                        btnClass: 'btn-sm btn-danger',
                        action: function() {
                            $("#form-delete-1").submit();
                        }
                    },
                    Batalkan: function() {}
                },
                columnClass: 'small',
            });

        } else {

            $.alert({
                title: '<h4>Konfirmasi Hapus Tagihan</h4>',
                content: 'Harap memilih minimal satu data tagihan',
            });
        }
    });

    $("#button-delete-2").click(function() {

        if ($(".checkbox-2").is(":checked")) {

            $.confirm({
                title: '<h4>Konfirmasi Hapus Tagihan</h4>',
                content: '<p>Apakah Anda yakin akan menghapus data tagihan yang dipilih?</p>' +
                    '<p><b class="text-danger">PERHATIAN!</b><br />Data yang telah di hapus tidak bisa dikembalikan.</p>',
                buttons: {
                    Konfirmasi: {
                        btnClass: 'btn-sm btn-danger',
                        action: function() {
                            $("#form-delete-2").submit();
                        }
                    },
                    Batalkan: function() {}
                },
                columnClass: 'small',
            });

        } else {

            $.alert({
                title: '<h4>Konfirmasi Hapus Tagihan</h4>',
                content: 'Harap memilih minimal satu data tagihan',
            });
        }
    });
</script>
</body>

</html>
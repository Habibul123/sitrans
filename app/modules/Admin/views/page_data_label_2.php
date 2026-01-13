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
                        Lihat Detail
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="btn-group">
                    <button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/label_tagihan') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
                </div>
                <div class="hr hr8 hr-double hr-dotted"></div>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="tab-content col-md-6">
                            <h4 class="header blue bolder"><i class="fa fa-tag"></i> Detail Label Tagihan</h4>
                            <?php foreach ($billtagData->result() as $BTag) : ?>
                                <?php $BillTagCode = view($BTag->kode_tagihan) ?>
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th class="col-md-3">Kode Tagihan</th>
                                            <td><?= view($BTag->kode_tagihan) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Nama Tagihan</th>
                                            <td><?= view($BTag->nama_tagihan) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Kategori Tagihan</th>
                                            <td><?= view($BTag->kategori) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Biaya Tagihan</th>
                                            <td>Rp. <?= view(number_format($BTag->total_biaya)) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            <?php endforeach ?>
                        </div>
                    </div>
                    <div class="col-xs-12">
                        <div class="space-10"></div>
                        <div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
                            <button class="btn btn-xs btn-primary btn-block" onclick="window.location.href='<?= base_url('admin_panel/label_tagihan/' . view($BTagID) . '/edit') ?>'"><i class="ace-icon fa fa-edit bigger-110"></i> Ubah Data</button>
                        </div>
                        <div class="col-xs-12 col-md-2 no-padding mt-1">
                            <button class="btn btn-xs btn-danger btn-block" type="button" id="button-delete"><i class="ace-icon fa fa-trash bigger-110"></i> Hapus Data</button>
                        </div>
                    </div>
                    <form method="POST" action="<?= base_url('admin_panel/label_tagihan/' . view($BTagID) . '/delete') ?>" id="form-delete">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                        <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $BTagID) ?>">
                        <input type="hidden" name="form_2" value="<?= encryptor('encrypt', $BillTagCode) ?>">
                    </form>
                    <div class="space-18"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<script>
    $("#button-delete").click(function() {
        $.confirm({
            title: '<h4>Konfirmasi Hapus Label Tagihan</h4>',
            content: '<p>Apakah Anda yakin akan menghapus label tagihan ini?</p>' +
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
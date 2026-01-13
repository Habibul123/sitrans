<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
    <div id="sidebar" class="sidebar responsive ace-save-state">
        <?php $this->load->view('Admin/includes/nav_data_admin') ?>
        <div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
            <i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
        </div>
    </div>
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-users blue"></i>
                        Data Admin
                    </li>
                    <li>
                        Lihat Detail
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="btn-group">
                    <button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_admin') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
                </div>
                <div class="hr hr8 hr-double hr-dotted"></div>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="tab-content col-md-6">
                            <h4 class="header blue bolder"><i class="fa fa-user"></i> Detail Akun Admin</h4>
                            <?php foreach ($UserData->result() as $User) : ?>
                                <?php $UserID = $User->id_pengguna; $userFullName = view($User->nama_lengkap) ?>
                                <table class="table table-bordered">
                                    <tr>
                                        <th>Nama Lengkap</th>
                                        <td><?= view($User->nama_lengkap) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Nama Akun</th>
                                        <td><?= view($User->username) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Peran Akun</th>
                                        <td><?= $AdminRole ?></td>
                                    </tr>
                                    <tr>
                                        <th>Alamat Email</th>
                                        <td><?= view($User->email) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Nomor Handphone</th>
                                        <td><?= view($User->nomor_hp) ?></td>
                                    </tr>
                                    <tr>
                                        <th class="align-middle">Foto Profil</th>
                                        <td><a href="#" title="Lihat Detail" data-toggle="modal" data-target="#modal-image"><img src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('admin_media_files') . 'images/') . '&show=' . view($User->foto_profil)) ?>" alt="Foto Profil" style="width: auto; max-width: 120px; height: auto; max-height: 120px; padding: 5px; border: 1px solid #ddd"></a></td>
                                    </tr>
                                    <tr>
                                        <th>Terakhir Login</th>
                                        <td><?= view($User->last_login) ?></td>
                                    </tr>
                                </table>
                        </div>
                    </div>
                    <div class="col-xs-12">
                        <div class="space-10"></div>
                        <div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
                            <button class="btn btn-xs btn-primary btn-block" onclick="window.location.href='<?= base_url('admin_panel/data_admin/' . view($User->id_pengguna) . '/edit') ?>'"><i class="ace-icon fa fa-edit bigger-110"></i> Ubah Data</button>
                        </div>
                        <?php if ($MyID != $User->id_pengguna) : ?>
                            <div class="col-xs-12 col-md-2 no-padding mt-1">
                                <button class="btn btn-xs btn-danger btn-block" type="button" id="button-delete"><i class="ace-icon fa fa-trash bigger-110"></i> Hapus Data</button>
                            </div>
                        <?php endif ?>
                    </div>
                    <form method="POST" action="<?= base_url('admin_panel/data_admin/' . view($User->id_pengguna) . '/delete') ?>" id="form-delete">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                        <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $User->id_pengguna) ?>">
                    </form>
                    <div class="space-18"></div>
                    <div class="modal fade" id="modal-image" aria-hidden="true">
                        <div class="modal-dialog modal-md">
                            <div class="modal-content center" style="padding: 1em; border-radius: 2px">
                                <img src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('admin_media_files') . 'images/') . '&show=' . view($User->foto_profil)) ?>" style="width: 100%; max-height: 600px; border: 1px solid #c1c1c1; border-radius: 2px" alt="Foto Profil">
                            </div>
                        </div>
                    </div>
                <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<?php if ($MyID != $UserID) : ?>
    <script>
        $("#button-delete").click(function() {
            $.confirm({
                title: '<h4>Konfirmasi Hapus Akun Admin</h4>',
                content: '<p>Apakah Anda yakin akan menghapus akun admin atas nama <b><?= $userFullName ?></b>?</p>' +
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
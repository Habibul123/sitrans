<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
    <div id="sidebar" class="sidebar responsive ace-save-state">
        <?php $this->load->view('Admin/includes/nav_data_siswa') ?>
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
                        Data Siswa
                    </li>
                    <li>
                        Lihat Detail
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="btn-group">
                    <button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_siswa') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
                </div>
                <div class="hr hr8 hr-double hr-dotted"></div>
                <div class="row">
                    <?php foreach ($studentData->result() as $Student) : ?>
                        <?php $studentNIS = $Student->nis ?>
                        <div class="col-xs-12">
                            <div class="tab-content col-md-8">
                                <h4 class="header blue bolder"><i class="fa fa-user"></i> Biodata Siswa</h4>
                                <table class="table table-bordered ace-thumbnails">
                                    <tbody>
                                        <tr>
                                            <th class="col-md-3">Nama Lengkap</th>
                                            <td><?= view($Student->nama_siswa) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Jenis Kelamin</th>
                                            <td><?php if ($Student->jenis_kelamin == 'L') { echo view('Laki-Laki'); } else { echo view('Perempuan'); } ?></td>
                                        </tr>
                                        <tr>
                                            <th>Agama</th>
                                            <td><?= view($Student->agama) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Tempat Lahir</th>
                                            <td><?= view($Student->tempat_lahir) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal Lahir</th>
                                            <td><?= date('d-', strtotime($Student->tanggal_lahir)) . dateind(date('m', strtotime($Student->tanggal_lahir))) . date('-Y', strtotime($Student->tanggal_lahir)) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Alamat Tempat Tinggal</th>
                                            <td><?= view($Student->alamat) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Alamat Email</th>
                                            <td><?= view($Student->alamat_email) ?></td>
                                        </tr>
                                        <tr style="border: 1px solid #ddd">
                                            <th>Nomor Handphone</th>
                                            <td><?= view($Student->nomor_hp) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-xs-12">
                            <div class="space-10"></div>
                            <div class="tab-content col-md-8">
                                <h4 class="header blue bolder"><i class="fa fa-graduation-cap"></i> Detail Akademik</h4>
                                <table class="table table-bordered ace-thumbnails">
                                    <tbody>
                                        <tr>
                                            <th class="col-md-3">Nomor Induk Siswa (NIS)</th>
                                            <td><?= view($Student->nis) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Nama Kelas</th>
                                            <td><?= view($Student->nama_kelas) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Nama Jurusan</th>
                                            <td><?= view($Student->jurusan) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Tahun Ajaran</th>
                                            <td><?= view($Student->tahun_ajaran) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-xs-12">
                            <div class="space-10"></div>
                            <div class="tab-content col-md-8">
                                <h4 class="header blue bolder"><i class="fa fa-users"></i> Detail Orang Tua/Wali</h4>
                                <table class="table table-bordered ace-thumbnails">
                                    <tbody>
                                        <tr>
                                            <th class="col-md-3">Nama Lengkap Ayah</th>
                                            <td><?= view($Student->nama_ayah) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Nama Lengkap Ibu</th>
                                            <td><?= view($Student->nama_ibu) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Alamat Tempat Tinggal</th>
                                            <td><?= view($Student->alamat) ?></td>
                                        </tr>
                                        <tr style="border: 1px solid #ddd">
                                            <th>Nomor Handphone</th>
                                            <td><?= view($Student->nomor_hp) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-xs-12">
                            <div class="space-10"></div>
                            <div class="tab-content col-md-8">
                                <h4 class="header blue bolder"><i class="fa fa-info-circle"></i> Informasi Tambahan</h4>
                                <table class="table table-bordered ace-thumbnails">
                                    <tbody>
                                        <tr>
                                            <th class="col-md-3">ID Pembayaran</th>
                                            <td><?= view($Student->id_pembayaran) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Status Siswa</th>
                                            <td><?= view($Student->status_siswa) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Waktu Registrasi</th>
                                            <td><?= view($Student->created_at) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Terakhir Diperbarui</th>
                                            <td><?= view($Student->updated_at) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
                <div>
                    <div class="space-10"></div>
                    <?php if ($userRole == 'Administrator') : ?>
                    <div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
                        <button class="btn btn-xs btn-info btn-block" onclick="window.open('<?= base_url('admin_panel/data_tagihan/' . view($StudentID) . '/list_tagihan') ?>')" title="Lihat Data Tagihan Untuk Siswa/i Ini"><i class="ace-icon fa fa-tag bigger-110"></i> Lihat Tagihan</button>
                    </div>
                    <?php endif ?>
                    <div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
                        <button class="btn btn-xs btn-primary btn-block" onclick="window.location.href='<?= base_url('admin_panel/data_siswa/' . view($StudentID) . '/edit') ?>'"><i class="ace-icon fa fa-edit bigger-110"></i> Ubah Data</button>
                    </div>
                    <div class="col-xs-12 col-md-2 no-padding mt-1">
                        <button class="btn btn-xs btn-danger btn-block" type="button" id="button-delete"><i class="ace-icon fa fa-trash bigger-110"></i> Hapus Data</button>
                    </div>
                </div>
                <form method="POST" action="<?= base_url('admin_panel/data_siswa/' . view($StudentID) . '/delete') ?>" id="form-delete">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $StudentID) ?>">
                    <input type="hidden" name="form_2" value="<?= encryptor('encrypt', $studentNIS) ?>">
                </form>
                <div class="space-18"></div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<script>
    $("#button-delete").click(function() {

        $.confirm({
            title: '<h4>Konfirmasi Hapus Data Siswa</h4>',
            content: '<p>Apakah Anda yakin akan menghapus data siswa ini?</p>' +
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
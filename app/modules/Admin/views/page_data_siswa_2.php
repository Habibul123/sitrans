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
                        Tambah Data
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
                    <div class="col-xs-12">
                        <div class="tab-content col-md-6">
                            <h4 class="header blue bolder">Tambah Data Siswa</h4>
                            <form method="POST" action="<?= base_url('admin_panel/data_siswa/add/proses') ?>" onsubmit="DisableButton()">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                <div class="form-group">
                                    <label class="control-label">ID Pembayaran <span class="text-danger">*</span></label>
                                    <div>
                                        <input name="v_PaymentID" class="form-control" type="text" maxlength="16" required value="<?= set_value('v_PaymentID') ?>">
                                    </div>
                                    <?= '<span class="text-danger">' . form_error('v_PaymentID') . '</span>' ?>
                                </div>
                                <div class="space-10"></div>
                                <div class="form-group">
                                    <label class="control-label">Nomor Induk Siswa (NIS) <span class="text-danger">*</span></label>
                                    <div>
                                        <input name="v_StudentNIS" class="form-control" type="text" maxlength="16" required value="<?= set_value('v_StudentNIS') ?>">
                                    </div>
                                    <?= '<span class="text-danger">' . form_error('v_StudentNIS') . '</span>' ?>
                                </div>
                                <div class="space-10"></div>
                                <div class="form-group">
                                    <label class="control-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <div>
                                        <input name="v_StudentName" class="form-control" type="text" maxlength="35" required value="<?= set_value('v_StudentName') ?>">
                                    </div>
                                    <?= '<span class="text-danger">' . form_error('v_StudentName') . '</span>' ?>
                                </div>
                                <div class="space-10"></div>
                                <div class="form-group">
                                    <label for="v_Gender" class="control-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" class="ace" name="v_Gender" value="L" checked>
                                                <span class="lbl"> Laki-Laki</span>
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" class="ace" name="v_Gender" value="P">
                                                <span class="lbl"> Perempuan</span>
                                            </label>
                                        </div>
                                    </div>
                                    <?= '<span class="text-danger">' . form_error('v_Gender') . '</span>' ?>
                                </div>
                                <div class="space-10"></div>
                                <div class="form-group">
                                    <label class="control-label">Agama <span class="text-danger">*</span></label>
                                    <div>
                                        <select class="form-control" name="v_Religion" required>
                                            <option value="<?= set_value('v_Religion') ?>"><?= set_value('v_Religion') ?></option>
                                            <option value="Islam">Islam</option>
                                            <option value="Hindu">Hindu</option>
                                            <option value="Budha">Budha</option>
                                            <option value="Konghucu">Konghucu</option>
                                            <option value="Kristen Katolik">Kristen Katolik</option>
                                            <option value="Kristen Protestan">Kristen Protestan</option>
                                        </select>
                                    </div>
                                    <?= '<span class="text-danger">' . form_error('v_Religion') . '</span>' ?>
                                </div>
                                <div class="space-10"></div>
                                <div class="form-group">
                                    <label class="control-label">Tempat Lahir <span class="text-danger">*</span></label>
                                    <div>
                                        <input name="v_PlaceOB" class="form-control" type="text" maxlength="25" required value="<?= set_value('v_PlaceOB') ?>">
                                    </div>
                                    <?= '<span class="text-danger">' . form_error('v_PlaceOB') . '</span>' ?>
                                </div>
                                <div class="space-10"></div>
                                <div class="form-inline form-group">
                                    <label class="control-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <div style="margin-top: 0.5em">
                                        <select class="input-mini" style="height: 34px" name="v_Date" required>
                                            <option value="<?= set_value('v_Date') ?>"><?= set_value('v_Date') ?></option>
                                            <?php for ($i = 1; $i <= 31; $i++) : ?>
                                                <option value="<?= $i ?>"><?= $i ?></option>
                                            <?php endfor ?>
                                        </select>
                                        <select class="input-large" style="height: 34px" name="v_Month" required>
                                            <option value="<?= set_value('v_Month') ?>"><?= set_value('v_Month') ?></option>
                                            <option value="Januari"<?php if (set_value('v_Month') == 'Januari') { echo ' selected'; } ?>>Januari</option>
                                            <option value="Februari"<?php if (set_value('v_Month') == 'Februari') { echo ' selected'; } ?>>Februari</option>
                                            <option value="Maret"<?php if (set_value('v_Month') == 'Maret') { echo ' selected'; } ?>>Maret</option>
                                            <option value="April"<?php if (set_value('v_Month') == 'April') { echo ' selected'; } ?>>April</option>
                                            <option value="Mei"<?php if (set_value('v_Month') == 'Mei') { echo ' selected'; } ?>>Mei</option>
                                            <option value="Juni"<?php if (set_value('v_Month') == 'Juni') { echo ' selected'; } ?>>Juni</option>
                                            <option value="Juli"<?php if (set_value('v_Month') == 'Juli') { echo ' selected'; } ?>>Juli</option>
                                            <option value="Agustus"<?php if (set_value('v_Month') == 'Agustus') { echo ' selected'; } ?>>Agustus</option>
                                            <option value="September"<?php if (set_value('v_Month') == 'September') { echo ' selected'; } ?>>September</option>
                                            <option value="Oktober"<?php if (set_value('v_Month') == 'Oktober') { echo ' selected'; } ?>>Oktober</option>
                                            <option value="November"<?php if (set_value('v_Month') == 'November') { echo ' selected'; } ?>>November</option>
                                            <option value="Desember"<?php if (set_value('v_Month') == 'Desember') { echo ' selected'; } ?>>Desember</option>
                                        </select>
                                        <?php $EndYear = date('Y') ?>
                                        <select class="input-small" style="height: 34px" name="v_Year" required>
                                            <option value="<?= set_value('v_Year') ?>"><?= set_value('v_Year') ?></option>
                                            <?php for ($i = 1990; $i <= $EndYear; $i++) : ?>
                                                <option value="<?= $i ?>"><?= $i ?></option>
                                            <?php endfor ?>
                                        </select>
                                    </div>
                                    <?= '<span class="text-danger">' . form_error('v_Date') . '</span>' ?>
                                    <?= '<span class="text-danger">' . form_error('v_Month') . '</span>' ?>
                                    <?= '<span class="text-danger">' . form_error('v_Year') . '</span>' ?>
                                </div>
                                <div class="space-10"></div>
                                <div class="form-group">
                                    <label class="control-label">Alamat Tempat Tinggal</label>
                                    <div>
                                        <textarea name="v_Address" class="form-control" rows="5" maxlength="128" style="resize: none"><?= set_value('v_Address') ?></textarea>
                                    </div>
                                    <?= '<span class="text-danger">' . form_error('v_Address') . '</span>' ?>
                                </div>
                                <div class="space-10"></div>
                                <div class="form-group">
                                    <label class="control-label">Nama Lengkap Ayah</label>
                                    <div>
                                        <input name="v_FName" class="form-control" type="text" maxlength="35" value="<?= set_value('v_FName') ?>">
                                    </div>
                                    <?= '<span class="text-danger">' . form_error('v_FName') . '</span>' ?>
                                </div>
                                <div class="space-10"></div>
                                <div class="form-group">
                                    <label class="control-label">Nama Lengkap Ibu</label>
                                    <div>
                                        <input name="v_MName" class="form-control" type="text" maxlength="35" value="<?= set_value('v_MName') ?>">
                                    </div>
                                    <?= '<span class="text-danger">' . form_error('v_MName') . '</span>' ?>
                                </div>
                                <div class="space-10"></div>
                                <div class="form-group">
                                    <label class="control-label">Alamat Email</label>
                                    <div>
                                        <input name="v_Email" class="form-control" type="email" maxlength="25" value="<?= set_value('v_Email') ?>">
                                    </div>
                                    <?= '<span class="text-danger">' . form_error('v_Email') . '</span>' ?>
                                </div>
                                <div class="space-10"></div>
                                <div class="form-group">
                                    <label class="control-label">Nomor Handphone</label>
                                    <div>
                                        <input name="v_PNumber" class="form-control" type="number" maxlength="13" value="<?= set_value('v_PNumber') ?>">
                                    </div>
                                    <?= '<span class="text-danger">' . form_error('v_PNumber') . '</span>' ?>
                                </div>
                                <div class="space-10"></div>
                                <div class="form-group">
                                    <label class="control-label">Nama Kelas <span class="text-danger">*</span></label>
                                    <div>
                                        <?php if ($classname->num_rows() >= 1) : ?>
                                            <select class="form-control" name="v_ClassName" required>
                                                <option value="<?= set_value('v_ClassName') ?>"><?= set_value('v_ClassName') ?></option>
                                                <?php foreach ($classname->result() as $Class) : ?>
                                                    <option value="<?= view($Class->nama_kelas) ?>"><?= view($Class->nama_kelas) ?></option>
                                                <?php endforeach ?>
                                            </select>
                                        <?php else : ?>
                                            <input name="v_ClassName" class="form-control" type="text" maxlength="35" required value="<?= set_value('v_ClassName') ?>">
                                        <?php endif ?>
                                    </div>
                                    <?= '<span class="text-danger">' . form_error('v_ClassName') . '</span>' ?>
                                </div>
                                <div class="space-10"></div>
                                <div class="form-group">
                                    <label class="control-label">Nama Jurusan <span class="text-danger">*</span></label>
                                    <div>
                                        <?php if ($classmajor->num_rows() >= 1) : ?>
                                            <select class="form-control" name="v_Major" required>
                                                <option value="<?= set_value('v_Major') ?>"><?= set_value('v_Major') ?></option>
                                                <?php foreach ($classmajor->result() as $Class) : ?>
                                                    <option value="<?= view($Class->jurusan) ?>"><?= view($Class->jurusan) ?></option>
                                                <?php endforeach ?>
                                            </select>
                                        <?php else : ?>
                                            <input name="v_Major" class="form-control" type="text" maxlength="35" required value="<?= set_value('v_Major') ?>">
                                        <?php endif ?>
                                    </div>
                                    <?= '<span class="text-danger">' . form_error('v_Major') . '</span>' ?>
                                </div>
                                <div class="space-10"></div>
                                <div class="form-group">
                                    <label class="control-label">Tahun Ajaran <span class="text-danger">*</span></label>
                                    <div>
                                        <select class="form-control" name="v_SYear" required>
                                            <?php if ($classyear->num_rows() >= 1) : ?>
                                                <option value="<?= set_value('v_SYear') ?>"><?= set_value('v_SYear') ?></option>
                                                <?php foreach ($classyear->result() as $Class) : ?>
                                                    <option value="<?= view($Class->tahun_ajaran) ?>"><?= view($Class->tahun_ajaran) ?></option>
                                                <?php endforeach ?>
                                            <?php else : ?>
                                                <?php $start = date('Y') - 1;
                                                $end = date('Y') + 5 ?>
                                                <?php for ($i = $start; $i <= $end; $i++) : ?>
                                                    <option value="<?= $i ?>/<?= $i + 1 ?>"><?= $i ?>/<?= $i + 1 ?></option>
                                                <?php endfor ?>
                                            <?php endif ?>
                                        </select>
                                    </div>
                                    <?= '<span class="text-danger">' . form_error('v_SYear') . '</span>' ?>
                                </div>
                                <div class="space-10"></div>
                                <?php if ($classname->num_rows() < 1) : ?>
                                    <div class="form-group">
                                        <label class="control-label">Kode Kelas <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_ClassCode" class="form-control" type="text" maxlength="16" required value="<?= set_value('v_ClassCode') ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_ClassCode') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                <?php endif ?>
                                <div class="form-group">
                                    <label for="v_Status" class="control-label">Status Siswa <span class="text-danger">*</span></label>
                                    <div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" class="ace" name="v_Status" value="Aktif" checked>
                                                <span class="lbl"> Aktif</span>
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" class="ace" name="v_Status" value="Lulus">
                                                <span class="lbl"> Lulus</span>
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" class="ace" name="v_Status" value="Keluar">
                                                <span class="lbl"> Keluar</span>
                                            </label>
                                        </div>
                                    </div>
                                    <?= '<span class="text-danger">' . form_error('v_Status') . '</span>' ?>
                                </div>
                                <div class="space-10"></div>
                                <div class="form-group">
                                    <div>
                                        <input name="v_createUser" type="checkbox" id="v_createUser"> <label for="v_createUser" title="Sekaligus membuat akun pengguna aplikasi untuk data siswa yang berhasil dibuat">Buat akun pengguna aplikasi</label>
                                    </div>
                                </div>
                                <div class="space-10"></div>
                                <div id="add-user" style="display: none;">
                                    <div class="form-group">
                                        <label class="control-label">Nama Pengguna Aplikasi <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_Username" class="form-control" type="text" maxlength="18" value="<?= $newUsername ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_Username') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Kata Sandi Aplikasi</label>
                                        <div>
                                            <input name="v_Password" class="form-control" type="password" maxlength="16">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_Password') . '</span>' ?>
                                    </div>
                                    <div class="alert alert-info f-1">
                                        <i class="ace-icon fa fa-exclamation-circle bigger-110"></i> <strong>Password Login Aplikasi</strong>
                                        <br />
                                        Kosongkan form password login aplikasi untuk membuat password akun member otomatis berdasarkan tanggal lahir.
                                    </div>
                                    <div class="space-10"></div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Simpan Data Siswa</button>
                                    <button class="btn btn-sm" type="reset"><i class="ace-icon fa fa-undo bigger-110"></i>Reset Form</button>
                                </div>
                            </form>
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
        $('#v_createUser').click(function() {
            if ($('#v_createUser').is(':checked')) {
                $('#add-user').show();
            } else {
                $('#add-user').hide();
            }
        });
    });

    function DisableButton() {
        var button = document.getElementById('button-proses');
        button.disabled = true;
        button.innerText = 'Menyimpan Data Siswa'
    }
</script>
</body>

</html>
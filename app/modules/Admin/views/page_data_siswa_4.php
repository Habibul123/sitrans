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
                        Ubah Data
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="btn-group">
                    <button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_siswa/' . $StudentID . '/detail') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
                </div>
                <div class="hr hr8 hr-double hr-dotted"></div>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="tab-content col-md-6">
                            <h4 class="header blue bolder"><i class="fa fa-user"></i> Ubah Data Siswa</h4>
                            <?php foreach ($studentData->result() as $Student) : ?>
                                <form method="POST" action="<?= base_url('admin_panel/data_siswa/' . view($Student->id_siswa) . '/edit/proses') ?>" onsubmit="DisableButton()">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                    <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $Student->id_siswa) ?>">
                                    <input type="hidden" name="form_2" value="<?= encryptor('encrypt', $Student->id_pembayaran) ?>">
                                    <input type="hidden" name="form_2" value="<?= encryptor('encrypt', $Student->nis) ?>">
                                    <div class="form-group">
                                        <label class="control-label">ID Pembayaran</label>
                                        <div>
                                            <input name="v_StudentNIS" class="form-control" type="text" maxlength="16" disabled value="<?= view($Student->id_pembayaran) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_StudentNIS') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nomor Induk Siswa (NIS)</label>
                                        <div>
                                            <input name="v_StudentNIS" class="form-control" type="text" maxlength="16" disabled value="<?= view($Student->nis) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_StudentNIS') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nama Lengkap <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_SName" class="form-control" type="text" maxlength="35" required value="<?= view($Student->nama_siswa) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_SName') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label for="v_Gender" class="control-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                        <div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_Gender" value="L" <?php if ($Student->jenis_kelamin == 'L') { echo ' checked'; } ?>>
                                                    <span class="lbl">Laki-Laki</span>
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_Gender" value="P" <?php if ($Student->jenis_kelamin == 'P') { echo ' checked'; } ?>>
                                                    <span class="lbl">Prempuan</span>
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
                                                <option value="Islam" <?php if ($Student->agama == 'Islam') { echo 'selected'; } ?>>Islam</option>
                                                <option value="Hindu" <?php if ($Student->agama == 'Hindu') { echo 'selected'; } ?>>Hindu</option>
                                                <option value="Budha" <?php if ($Student->agama == 'Budha') { echo 'selected'; } ?>>Budha</option>
                                                <option value="Konghucu" <?php if ($Student->agama == 'Konghucu') { echo 'selected'; } ?>>Konghucu</option>
                                                <option value="Kristen Katolik" <?php if ($Student->agama == 'Kristen Katolik') { echo 'selected'; } ?>>Kristen Katolik</option>
                                                <option value="Kristen Protestan" <?php if ($Student->agama == 'Kristen Protestan') { echo 'selected'; } ?>>Kristen Protestan</option>
                                            </select>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_Religion') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Tempat Lahir <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_PoB" class="form-control" type="text" maxlength="25" required value="<?= view($Student->tempat_lahir) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_PoB') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-inline form-group">
                                        <label class="control-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                        <div style="margin-top: 0.5em">
                                            <select class="input-mini" style="height: 34px" name="v_Date" required>
                                                <?php for ($i = 1; $i <= 31; $i++) : ?>
                                                    <option value="<?= $i ?>" <?php if (date('d', strtotime($Student->tanggal_lahir)) == $i) { echo 'selected'; } ?>><?= $i ?></option>
                                                <?php endfor ?>
                                            </select>
                                            <select class="input-large" style="height: 34px" name="v_Month" required>
                                                <?php $MonthOB = view(dateind(date('m', strtotime($Student->tanggal_lahir)))) ?>
                                                <option value="Januari" <?php if ($MonthOB == 'Januari') { echo 'selected'; } ?>>Januari</option>
                                                <option value="Februari" <?php if ($MonthOB == 'Februari') { echo 'selected'; } ?>>Februari</option>
                                                <option value="Maret" <?php if ($MonthOB == 'Maret') { echo 'selected'; } ?>>Maret</option>
                                                <option value="April" <?php if ($MonthOB == 'April') { echo 'selected'; } ?>>April</option>
                                                <option value="Mei" <?php if ($MonthOB == 'Mei') { echo 'selected'; } ?>>Mei</option>
                                                <option value="Juni" <?php if ($MonthOB == 'Juni') { echo 'selected'; } ?>>Juni</option>
                                                <option value="Juli" <?php if ($MonthOB == 'Juli') { echo 'selected'; } ?>>Juli</option>
                                                <option value="Agustus" <?php if ($MonthOB == 'Agustus') { echo 'selected'; } ?>>Agustus</option>
                                                <option value="September" <?php if ($MonthOB == 'September') { echo 'selected'; } ?>>September</option>
                                                <option value="Oktober" <?php if ($MonthOB == 'Oktober') { echo 'selected'; } ?>>Oktober</option>
                                                <option value="November" <?php if ($MonthOB == 'November') { echo 'selected'; } ?>>November</option>
                                                <option value="Desember" <?php if ($MonthOB == 'Desember') { echo 'selected'; } ?>>Desember</option>
                                            </select>
                                            <?php $EndYear = date('Y') ?>
                                            <select class="input-small" style="height: 34px" name="v_Year" required>
                                                <?php for ($i = 1990; $i <= $EndYear; $i++) : ?>
                                                    <option value="<?= $i ?>" <?php if (date('Y', strtotime($Student->tanggal_lahir)) == $i) { echo 'selected'; } ?>><?= $i ?></option>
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
                                            <textarea name="v_Address" class="form-control" rows="5" style="resize: none"><?= view($Student->alamat) ?></textarea>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_Address') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nama Lengkap Ayah</label>
                                        <div>
                                            <input name="v_FName" class="form-control" type="text" maxlength="35" value="<?= view($Student->nama_ayah) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_FName') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nama Lengkap Ibu</label>
                                        <div>
                                            <input name="v_MName" class="form-control" type="text" maxlength="35" value="<?= view($Student->nama_ibu) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_MName') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Alamat Email</label>
                                        <div>
                                            <input name="v_Email" class="form-control" type="email" maxlength="32" value="<?= view($Student->alamat_email) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_Email') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nomor Handphone</label>
                                        <div>
                                            <input name="v_PNumber" class="form-control" type="number" maxlength="13" value="<?= view($Student->nomor_hp) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_PNumber') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nama Kelas <span class="text-danger">*</span></label>
                                        <div>
                                            <?php if ($classname->num_rows() >= 1) : ?>
                                                <select class="form-control" name="v_ClassName" required>
                                                    <?php foreach ($classname->result() as $Class) : ?>
                                                        <option value="<?= view($Class->nama_kelas) ?>" <?php if ($Class->nama_kelas == $Student->nama_kelas) { echo 'selected'; } ?>><?= view($Class->nama_kelas) ?></option>
                                                    <?php endforeach ?>
                                                </select>
                                            <?php else : ?>
                                                <input name="v_ClassName" class="form-control" type="text" maxlength="35" required value="<?= view($Student->nama_kelas) ?>">
                                            <?php endif ?>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_ClassName') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Nama Jurusan</label>
                                        <div>
                                            <?php if ($classmajor->num_rows() >= 1) : ?>
                                                <select class="form-control" name="v_Major">
                                                    <?php foreach ($classmajor->result() as $Class) : ?>
                                                        <option value="<?= view($Class->jurusan) ?>" <?php if ($Class->jurusan == $Student->jurusan) { echo 'selected'; } ?>><?= view($Class->jurusan) ?></option>
                                                    <?php endforeach ?>
                                                </select>
                                            <?php else : ?>
                                                <input name="v_Major" class="form-control" type="text" maxlength="35" value="<?= view($Student->jurusan) ?>">
                                            <?php endif ?>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_Major') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Tahun Ajaran <span class="text-danger">*</span></label>
                                        <?php $StartYear = date('Y') - 1; $EndYear = date('Y') + 5 ?>
                                        <div>
                                            <select class="form-control" name="v_SYear" required>
                                                <?php if ($classyear->num_rows() >= 1) : ?>
                                                    <option value="<?= set_value('v_SYear') ?>"><?= set_value('v_SYear') ?></option>
                                                    <?php foreach ($classyear->result() as $Class) : ?>
                                                        <option value="<?= view($Class->tahun_ajaran) ?>" <?php if ($Student->tahun_ajaran == $Class->tahun_ajaran) { echo 'selected'; } ?>><?= view($Class->tahun_ajaran) ?></option>
                                                    <?php endforeach ?>
                                                <?php else : ?>
                                                    <?php $start = date('Y') - 1; $end = date('Y') + 5 ?>
                                                    <?php for ($i = $start; $i <= $end; $i++) : ?>
                                                        <option value="<?= $i ?>/<?= $i + 1 ?>"><?= $i ?>/<?= $i + 1 ?></option>
                                                    <?php endfor ?>
                                                <?php endif ?>
                                            </select>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_SYear') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label class="control-label">Kode Kelas <span class="text-danger">*</span></label>
                                        <div>
                                            <input name="v_ClassCode" class="form-control" type="text" maxlength="16" required value="<?= view($Student->kode_kelas) ?>">
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_ClassCode') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <label for="v_Status" class="control-label">Status Siswa <span class="text-danger">*</span></label>
                                        <div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_Status" value="Aktif" <?php if ($Student->status_siswa == 'Aktif') { echo 'checked' ; } ?>>
                                                    <span class="lbl"> Aktif</span>
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_Status" value="Lulus" <?php if ($Student->status_siswa == 'Lulus') { echo 'checked' ; } ?>>
                                                    <span class="lbl"> Lulus</span>
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" class="ace" name="v_Status" value="Keluar" <?php if ($Student->status_siswa == 'Keluar') { echo 'checked' ; } ?>>
                                                    <span class="lbl"> Keluar</span>
                                                </label>
                                            </div>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_Status') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Perbarui Data Siswa</button>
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
        button.innerText = 'Menyimpan Data Siswa'
    }
</script>
</body>

</html>
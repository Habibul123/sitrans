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
                        Perubahan Kelas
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
                            <h4 class="header blue bolder">Perubahan Kelas Data Siswa</h4>
                            <form method="POST" action="<?= base_url('admin_panel/data_siswa/perubahan_kelas/proses') ?>" onsubmit="DisableButton()">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                <?php if ($classData->num_rows() >= 1 and $studentData->num_rows() >= 1) : ?>
                                    <div class="form-group">
                                        <label class="control-label">Pilih Kelas Asal <span class="text-danger">*</span></label>
                                        <div>
                                            <select class="form-control" name="v_ClassCode" id="v_ClassCode" required>
                                                <option value="<?= set_value('kode_kelas') ?>"><?= set_value('kode_kelas') ?></option>
                                                <?php foreach ($classData->result() as $Class) : ?>
                                                    <option value="<?= view($Class->kode_kelas) ?>"><?= view($Class->tahun_ajaran . ' -- ' . $Class->nama_kelas . ' -- ' . $Class->jurusan) ?></option>
                                                <?php endforeach ?>
                                            </select>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_ClassCode') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div class="form-group" id="F_StudentID" style="display: none">
                                        <label class="control-label">Pilih Siswa/i <span class="text-danger">*</span></label>
                                        <div>
                                            <select class="form-control" name="v_StudentID" id="v_StudentID" required>
                                                <option value="<?= set_value('v_StudentID') ?>"><?= set_value('v_StudentID') ?></option>
                                            </select>
                                        </div>
                                        <?= '<span class="text-danger">' . form_error('v_StudentID') . '</span>' ?>
                                    </div>
                                    <div class="space-10"></div>
                                    <div id="to-class" style="display: none">
                                        <div class="form-group">
                                            <label class="control-label">Pilih Tujuan Kelas <span class="text-danger">*</span></label>
                                            <div>
                                                <select class="form-control" name="v_toClassCode" id="v_toClassCode" required>
                                                    <option value="<?= set_value('kode_kelas') ?>"><?= set_value('kode_kelas') ?></option>
                                                    <?php foreach ($classData->result() as $Class) : ?>
                                                        <option value="<?= view($Class->kode_kelas) ?>"><?= view($Class->tahun_ajaran . ' -- ' . $Class->nama_kelas . ' -- ' . $Class->jurusan) ?></option>
                                                    <?php endforeach ?>
                                                </select>
                                            </div>
                                            <?= '<span class="text-danger">' . form_error('v_toClassCode') . '</span>' ?>
                                        </div>
                                    </div>
                                    <div class="space-10"></div>
                                <?php endif ?>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Proses Perubahan Kelas</button>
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
    var APP_URL = "<?= base_url('admin_panel/data_tagihan/get_student') ?>";

    $(document).ready(function() {

        $("#v_ClassCode").change(function() {

            var kode_kelas = $(this).val();

            if (kode_kelas != "") {

                $("#F_StudentID").show();

                $.ajax({

                    url: APP_URL,
                    method: "POST",
                    data: {
                        kode_kelas
                    },
                    async: false,
                    dataType: "json",
                    success: function(data) {

                        var i;

                        if (data.length == 1) {

                            $("#alert-1").hide();

                        } else if (data.length > 1) {

                            var html = '<option value="Semua">Semua</option>';

                            $('#to-class').show();

                        } else {

                            var html = '<option value="">Tidak Ada Data</option>';

                            $('#to-class').hide();
                        }

                        for (i = 0; i < data.length; i++) {

                            html += '<option value="' + data[i].id_siswa + '">' + data[i].nama_siswa + '</option>';
                        }

                        $("#v_StudentID").html(html);
                    }
                });

            } else {

                $("#F_StudentID").hide();
            }
        });
    });

    function DisableButton() {
        var button = document.getElementById('button-proses');
        button.disabled = true;
        button.innerText = 'Meproses Perubahan Kelas';
    }
</script>
</body>

</html>
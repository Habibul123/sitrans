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
						Singkronisasi
					</li>
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<button class="btn btn-xs btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_tagihan') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
				<div class="hr hr8 hr-double hr-dotted"></div>
				<div class="row">
					<div class="col-xs-12">
						<div class="tab-content col-md-6">
							<h4 class="header blue bolder">Singkronisasi Data Tagihan</h4>
							<form method="POST" action="<?= base_url('admin_panel/data_tagihan/syn/proses') ?>" onsubmit="DisableButton()">
								<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
								<?php if ($studentData->num_rows() >= 1) : ?>
									<?php if ($classData->num_rows() >= 1) : ?>
										<div class="form-group">
											<label class="control-label">Pilih Nama Kelas <span class="text-danger">*</span></label>
											<div>
												<select class="form-control" name="v_ClassCode" id="F_ClassCode" required>
													<option value="<?= set_value('v_ClassCode') ?>"><?= set_value('v_ClassCode') ?></option>
													<option value="Semua Kelas">Semua Kelas</option>
													<?php foreach ($classData->result() as $Class) : ?>
														<option value="<?= view($Class->kode_kelas) ?>"><?= view($Class->nama_kelas . ' -- ' . $Class->jurusan . ' -- ' . $Class->tahun_ajaran) ?></option>
													<?php endforeach ?>
												</select>
											</div>
											<?= '<span class="text-danger">' . form_error('v_ClassCode') . '</span>' ?>
										</div>
										<div class="space-10"></div>
									<?php endif ?>
								<?php endif ?>
								<?php if ($studentData->num_rows() >= 1) : ?>
									<div class="form-group" id="StudentName" style="display: none">
										<label class="control-label">Pilih Nama Siswa/i <span class="text-danger">*</span></label>
										<div>
											<select class="form-control" name="v_StudentID" id="F_StudentID">
												<option value="<?= set_value('v_StudentID') ?>"><?= set_value('v_StudentID') ?></option>
											</select>
										</div>
										<?= '<span class="text-danger">' . form_error('v_StudentID') . '</span>' ?>
									</div>
									<div class="space-10"></div>
								<?php endif ?>
								<div class="form-group">
									<button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Singkronisasi Data</button>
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
	var app_url = "<?= base_url('admin_panel/data_siswa/ajax/get') ?>";

	$(document).ready(function() {

		$('#F_ClassCode').change(function() {

			var kode_kelas = $(this).val();

			if (kode_kelas != 'Semua Kelas') {

				$('#StudentName').show();

				$.ajax({
					url: app_url,
					method: "POST",
					data: {
						kode_kelas: kode_kelas
					},
					async: false,
					dataType: 'json',
					success: function(data) {

						if (data.length >= 1) {

							var html = '<option value="Semua">Semua</option>';

							$("#button-proses").prop("disabled", false);

						} else {

							var html = '<option value="">Tidak Ada Data</option>';

							$("#button-proses").prop("disabled", true);
						}

						var i;

						for (i = 0; i < data.length; i++) {
							html += '<option value="' + data[i].id_siswa + '">' + data[i].nama_siswa + '</option>';
						}

						$('#F_StudentID').html(html);
					}
				});

			} else {

				$('#StudentName').hide();
			}
		});
	});

	function DisableButton() {

		var button = document.getElementById('button-proses');
		button.disabled = true;
		button.innerText = 'Menyingkronisasi Data'
	}
</script>
</body>

</html>
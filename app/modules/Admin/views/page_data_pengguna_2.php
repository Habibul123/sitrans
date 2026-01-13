<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
	<div id="sidebar" class="sidebar responsive ace-save-state">
		<?php $this->load->view('Admin/includes/nav_data_pengguna') ?>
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
						Data Pengguna
					</li>
					<li>
						Tambah Data
					</li>
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<div class="btn-group">
					<button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_pengguna') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
				</div>
				<div class="hr hr8 hr-double hr-dotted"></div>
				<div class="row">
					<div class="col-xs-12">
						<div class="tab-content col-md-6">
							<h4 class="header blue bolder">Tambah Data Pengguna</h4>
							<form method="POST" action="<?= base_url('admin_panel/data_pengguna/add/proses') ?>" onsubmit="DisableButton()">
								<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
								<div class="form-group">
									<label class="control-label">ID Pembayaran <span class="text-danger">*</span></label>
									<div>
										<input name="v_userPaymentID" class="form-control" type="text" maxlength="16" required value="<?= set_value('v_userPaymentID') ?>">
									</div>
									<?= '<span class="text-danger">' . form_error('v_userPaymentID') . '</span>' ?>
								</div>
								<div class="space-10"></div>
								<div class="form-group">
									<label class="control-label">Nomor Induk SIswa (NIS) <span class="text-danger">*</span></label>
									<div>
										<input name="v_userNIS" class="form-control" type="text" maxlength="16" required value="<?= set_value('v_userNIS') ?>">
									</div>
									<?= '<span class="text-danger">' . form_error('v_userNIS') . '</span>' ?>
								</div>
								<div class="space-10"></div>
								<?php if ($classData->num_rows() >= 1) : ?>
									<div class="form-group">
										<label class="control-label">Pilih Kelas <span class="text-danger">*</span></label>
										<div>
											<select class="form-control" name="v_userClassCode" required>
												<option value=""></option>
												<?php foreach ($classData->result() as $Class) : ?>
													<option value="<?= view($Class->kode_kelas) ?>"><?= view($Class->nama_kelas . ' -- ' . $Class->jurusan . ' -- ' . $Class->tahun_ajaran) ?></option>
												<?php endforeach ?>
											</select>
										</div>
										<?= '<span class="text-danger">' . form_error('v_userClassCode') . '</span>' ?>
									</div>
									<div class="space-10"></div>
								<?php else : ?>
									<div class="form-group">
										<label class="control-label">Kode Kelas <span class="text-danger">*</span></label>
										<div>
											<input name="v_userClassCode" class="form-control" type="text" maxlength="16" value="<?= set_value('v_userClassCode') ?>">
										</div>
										<?= '<span class="text-danger">' . form_error('v_userClassCode') . '</span>' ?>
									</div>
									<div class="space-10"></div>
								<?php endif ?>
								<div class="form-group">
									<label class="control-label">Nama Lengkap Siswa <span class="text-danger">*</span></label>
									<div>
										<input name="v_userFullName" class="form-control" type="text" maxlength="35" required value="<?= set_value('v_userFullName') ?>">
									</div>
									<?= '<span class="text-danger">' . form_error('v_userFullName') . '</span>' ?>
								</div>
								<div class="space-10"></div>
								<div class="form-group">
									<label class="control-label">Nama Pengguna <span class="text-danger">*</span></label>
									<div>
										<input name="v_userName" class="form-control" type="text" maxlength="18" required value="<?= $newUsername ?>">
									</div>
									<?= '<span class="text-danger">' . form_error('v_userName') . '</span>' ?>
								</div>
								<div class="space-10"></div>
								<div class="form-group">
									<label class="control-label">Password Login <span class="text-danger">*</span></label>
									<div>
										<input name="v_userPassword" class="form-control" type="password" maxlength="16" required autocomplete="off" value="<?= set_value('v_userPassword') ?>">
									</div>
									<?= '<span class="text-danger">' . form_error('v_userPassword') . '</span>' ?>
								</div>
								<div class="space-10"></div>
								<div class="form-group">
									<label class="control-label">Alamat Email</label>
									<div>
										<input name="v_userEmail" class="form-control" type="email" maxlength="32" value="<?= set_value('v_userEmail') ?>">
									</div>
									<?= '<span class="text-danger">' . form_error('v_userEmail') . '</span>' ?>
								</div>
								<div class="space-10"></div>
								<div class="form-group">
									<label class="control-label">Nomor Handphone</label>
									<div>
										<input name="v_userPhone" class="form-control" type="number" value="<?= set_value('v_userPhone') ?>">
									</div>
									<?= '<span class="text-danger">' . form_error('v_userPhone') . '</span>' ?>
								</div>
								<div class="alert alert-info f-1">
									<i class="ace-icon fa fa-exclamation-circle bigger-110"></i> Sebelum mengklik tombol <b>tambah data pengguna</b> pastikan data pengguna yang dimasukan sudah benar dan sesuai.
								</div>
								<div class="space-10"></div>
								<div class="form-group">
									<button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Simpan Data Pengguna</button>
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
	function DisableButton() {
		var button = document.getElementById('button-proses');
		button.disabled = true;
		button.innerText = "Menyimpan Data Pengguna"
	}
</script>
</body>

</html>
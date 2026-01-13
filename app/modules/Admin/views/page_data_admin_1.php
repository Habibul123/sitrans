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
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<div class="btn-group">
					<button class="btn btn-sm btn-default" data-toggle="modal" data-target="#tambah-data"><i class="fa fa-plus"></i> Tambah Admin</button>
				</div>
				<div class="row">
					<div class="col-xs-12">
						<h3 class="blue">Daftar Akun Admin</h3>
						<div class="space-10"></div>
						<div>
							<?php if ($UserData > 1) : ?>
								<div class="space-10"></div>
								<div class="btn-group">
									<button data-toggle="dropdown" class="btn btn-default btn-sm dropdown-toggle">
										Data yang dipilih
										<span class="ace-icon fa fa-caret-down icon-on-right"></span>
									</button>
									<ul class="dropdown-menu">
										<li>
											<a href="#" id="button-delete"><i class="ace-icon fa fa-trash bigger-110"></i> Hapus Data</a>
										</li>
									</ul>
								</div>
								<div class="space-10"></div>
							<?php endif ?>
							<form method="post" action="<?= base_url('admin_panel/data_admin/delete') ?>" id="form-delete">
								<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
								<table id="DataTables" class="table table-sm table-striped table-bordered table-hover">
									<thead>
										<tr>
											<th class="text-center">
												<label class="pos-rel">
													<input type="checkbox" class="ace checkbox" id="check-all">
													<span class="lbl"></span>
												</label>
											</th>
											<th class="text-center">#</th>
											<th>NAMA LENGKAP</th>
											<th>NAMA AKUN</th>
											<th class="text-center">PERAN ADMIN</th>
											<th>EMAIL</th>
											<th>NOMOR HP</th>
											<th class="text-center">AKSI</th>
										</tr>
									</thead>
									<tbody>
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
<!-- Modal -->
<div class="modal fade" id="tambah-data">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<h4 class="heading">Tambah Akun Admin</h4>
				<hr>
				<form method="POST" enctype="multipart/form-data" action="<?= base_url('admin_panel/data_admin/add/proses') ?>" onsubmit="DisableButton()">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
					<div class="form-group">
						<label class="control-label">Nama Lengkap <span class="text-danger">*</span></label>
						<div>
							<input name="v_AdminFName" class="form-control" type="text" maxlength="32" required value="<?= set_value('v_AdminFName') ?>">
						</div>
						<?= '<span class="text-danger">' . form_error('v_AdminFName') . '</span>' ?>
					</div>
					<div class="form-group">
						<label class="control-label">Username Login <span class="text-danger">*</span></label>
						<div>
							<input name="v_AdminUName" class="form-control" type="text" maxlength="18" required value="<?= set_value('v_AdminUName') ?>">
						</div>
						<?= '<span class="text-danger">' . form_error('v_AdminUName') . '</span>' ?>
					</div>
					<div class="form-group">
						<label class="control-label">Password Login <span class="text-danger">*</span></label>
						<div>
							<input name="v_AdminPass" class="form-control" type="password" maxlength="16" required>
						</div>
						<?= '<span class="text-danger">' . form_error('v_AdminPass') . '</span>' ?>
					</div>
					<div class="form-group">
						<label class="control-label">Peran Akun <span class="text-danger">*</span></label>
						<div>
							<select name="v_AdminRole" class="form-control" id="v_AdminRole" required>
								<option value="<?= set_value('v_AdminRole') ?>"><?= set_value('v_AdminRole') ?></option>
								<option value="Admin Wali Kelas">Admin Wali Kelas</option>
								<option value="Admin Keuangan">Admin Keuangan</option>
								<option value="Admin Sistem">Admin Sistem</option>
							</select>
						</div>
						<?= '<span class="text-danger">' . form_error('v_AdminRole') . '</span>' ?>
					</div>
					<div class="form-group" id="F_Class" style="display: none">
						<label class="control-label">Pilih Kelas <span class="text-danger">*</span></label>
						<div>
							<?php if ($classData->num_rows() >= 1) : ?>
								<select class="form-control" name="v_AdminClass" id="F_ClassCode">
									<option value="<?= set_value('v_AdminClass') ?>"><?= set_value('v_AdminClass') ?></option>
									<?php foreach ($classData->result() as $Class) : ?>
										<option value="<?= view($Class->kode_kelas) ?>"><?= view($Class->nama_kelas . ' -- ' . $Class->jurusan . ' -- ' . $Class->tahun_ajaran) ?></option>
									<?php endforeach ?>
								</select>
							<?php else : ?>
								<input name="v_AdminClass" class="form-control" type="text" maxlength="16" placeholder="Masukan Kode Kelas">
							<?php endif ?>
						</div>
						<?= '<span class="text-danger">' . form_error('v_AdminClass') . '</span>' ?>
					</div>
					<div class="form-group">
						<label class="control-label">Alamat Email</label>
						<div>
							<input name="v_AdminEmail" class="form-control" type="email" maxlength="32" value="<?= set_value('v_AdminEmail') ?>">
						</div>
						<?= '<span class="text-danger">' . form_error('v_AdminEmail') . '</span>' ?>
					</div>
					<div class="form-group">
						<label class="control-label">Nomor Handphone</label>
						<div>
							<input name="v_AdminPhone" class="form-control" type="text" value="<?= set_value('v_AdminPhone') ?>">
						</div>
						<?= '<span class="text-danger">' . form_error('v_AdminPhone') . '</span>' ?>
					</div>
					<div class="form-group">
						<label class="control-label">Foto Profil</label>
						<div>
							<input name="v_AdminPicture" class="form-control" type="file" accept=".png, .jpg, .jpeg">
						</div>
						<?= '<span class="text-danger">' . form_error('v_AdminPicture') . '</span>' ?>
					</div>
					<div class="space-10"></div>
					<div class="alert alert-info f-1">
						<i class="ace-icon fa fa-exclamation-circle bigger-110"></i> Sebelum mengklik tombol <b>tambah akun admin</b> pastikan data admin yang dimasukan sudah benar dan sesuai.
					</div>
					<div class="space-10"></div>
					<div class="form-group">
						<button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Tambah Akun Admin</button>
						<button class="btn btn-sm btn-secondary" type="button" data-dismiss="modal"><i class="ace-icon fa fa-times bigger-110"></i> Batalkan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<?php $this->load->view('Admin/includes/datatables') ?>
<script>
	var APP_URL = "<?= base_url('admin_panel/data_admin/get') ?>";

	$(document).ready(function() {
		table = $('#DataTables').DataTable({
			ajax: {
				url: APP_URL,
				type: "POST"
			},
			scrollX: false,
			scrollY: true,
			scrollCollapse: true,
			fixedColumns: true,
			order: [],
			lengthMenu: [
				[50, 100, 250, -1],
				[50, 100, 250, "Semua"]
			],
			aoColumnDefs: [{
				bSortable: false,
				aTargets: [0, 1, 7]
			}],
			language: {
				zeroRecords: "<center>Data tidak tersedia</center>",
				info: "Menampilkan _END_ dari _TOTAL_",
				infoEmpty: "Menampilkan 0 dari 0",
				infoFiltered: "",
				search: "",
				lengthMenu: "_MENU_",
			}
		});

		$("#check-all").click(function() {
			if ($(this).is(":checked")) {
				$(".checkbox").prop("checked", true);
			} else {
				$(".checkbox").prop("checked", false);
			}
		});

		$('#v_AdminRole').change(function() {
			if ($(this).val() == "Admin Wali Kelas") {
				$('#F_Class').show();
			} else {
				$('#F_Class').hide();
			}
		});
	});

	function DisableButton() {
		var button = document.getElementById('button-proses');
		button.disabled = true;
		button.innerText = 'Menyimpan Data Admin'
	}

	$("#button-delete").click(function() {
		if ($(".checkbox").is(":checked")) {
			$.confirm({
				title: '<h4>Konfirmasi Hapus Akun Admin</h4>',
				content: '<p>Apakah Anda yakin akan menghapus data admin yang dipilih?</p>' +
					'<p><b class="text-danger">PERHATIAN!</b><br />Data yang telah di hapus tidak bisa dikembalikan.</p>',
				buttons: {
					Konfirmasi: {
						btnClass: 'btn-sm btn-danger',
						action: function() {

							$("#form-delete").submit();
						}
					},
					Batalkan: function() {}
				},
				columnClass: 'small',
			});
		} else {
			$.alert({
				title: '<h4>Konfirmasi Hapus Akun Admin</h4>',
				content: 'Harap memilih minimal satu akun admin',
			});
		}
	});
</script>
</body>

</html>
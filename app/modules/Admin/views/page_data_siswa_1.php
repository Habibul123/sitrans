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
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<div class="btn-group">
					<button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_siswa/add') ?>'"><i class="fa fa-plus"></i> Tambah Data</button>
					<button class="btn btn-sm btn-default" data-toggle="modal" data-target="#impor-data"><i class="fa fa-folder-open"></i> Impor Data</button>
					<?php if ($studentData >= 1) : ?>
						<button class="btn btn-sm btn-default" data-toggle="modal" data-target="#ekspor-data"><i class="fa fa-file-text-o"></i> Download File Ekspor</button>
						<button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_siswa/perubahan_kelas') ?>'"><i class="fa fa-exchange"></i> Perubahan Kelas</button>
					<?php endif ?>
				</div>
				<div class="row">
					<div class="col-xs-12">
						<h3 class="blue">Daftar Data Siswa</h3>
						<div class="space-10"></div>
						<?php $this->load->view('Admin/includes/form-filter') ?>
						<div>
							<?php if ($studentData > 1) : ?>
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
							<form method="post" action="<?= base_url('admin_panel/data_siswa/delete') ?>" id="form-delete">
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
											<th class="text-center">NIS</th>
											<th>NAMA LENGKAP</th>
											<th>NAMA KELAS</th>
											<th>JURUSAN</th>
											<th class="text-center">TAHUN AJARAN</th>
											<th class="text-center">JENIS KELAMIN</th>
											<th class="text-center">STATUS SISWA</th>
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
<div class="modal fade" id="impor-data">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<h4 class="uk-heading uk-text-uppercase">Impor Data Siswa</h4>
				<hr>
				<p>
				<h6>Download :</h6>
				<ul class="list-group list-group-flush">
					<li class="list-group-item"><a href="<?= base_url('media/download/FORMAT_IMPOR_DATA_SISWA.xls') ?>" target="_blank" download>Format Impor Data Siswa</a></li>
				</ul>
				</p>
				<form method="POST" action="<?= base_url('admin_panel/data_siswa/impor') ?>" enctype="multipart/form-data" onsubmit="DisableButton()">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
					<div class="input-group col-md-12">
						<h6>Pilih File Impor <span class="text-danger">*</span></h6>
						<input name="ImportFile" class="form-control" type="file" required="" value="<?= set_value('ImportFile') ?>" accept=".xls, .xlsx">
					</div>
					<?= '<p class="text-danger">' . form_error('ImportFile') . '</p>' ?>
					<div class="space-10"></div>
					<div class="alert alert-info f-1">
						<i class="ace-icon fa fa-exclamation-circle bigger-110"></i> Sebelum mengklik tombol <b>proses impor data</b> pastikan file impor serta data siswa sudah benar dan sesuai.
					</div>
					<div>
						<button class="btn btn-sm btn-primary" type="submit" id="button-proses-1"><i class="ace-icon fa fa-check bigger-110"></i> Proses Impor</button>
						<button class="btn btn-sm btn-secondary" type="button" data-dismiss="modal"><i class="ace-icon fa fa-times bigger-110"></i> Batalkan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="ekspor-data">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<h4 class="uk-heading uk-text-uppercase">Ekspor Data Siswa</h4>
				<hr>
				<form method="POST" action="<?= base_url('admin_panel/data_siswa/ekspor') ?>">
					<input type="hidden" name="ekspor_token" value="<?= $this->security->get_csrf_hash() ?>">
					<?php if ($classData->num_rows() >= 1) : ?>
						<div class="form-group">
							<label class="control-label">Pilih Kelas <span class="text-danger">*</span></label>
							<div>
								<select class="form-control" name="v_ClassCode" required>
									<option value="<?= set_value('v_ClassCode') ?>"><?= set_value('v_ClassCode') ?></option>
									<?php if ($userRole != 'Admin') : ?>
										<option value="Semua Kelas">Semua Kelas</option>
									<?php endif ?>
									<?php foreach ($classData->result() as $Class) : ?>
										<option value="<?= view($Class->kode_kelas) ?>"><?= view($Class->nama_kelas . ' -- ' . $Class->jurusan . ' -- ' . $Class->tahun_ajaran) ?></option>
									<?php endforeach ?>
								</select>
							</div>
							<?= '<span class="text-danger">' . form_error('v_ClassCode') . '</span>' ?>
						</div>
					<?php endif ?>
					<div class="space-10"></div>
					<div>
						<button class="btn btn-sm btn-primary" type="submit" id="button-proses-2"><i class="ace-icon fa fa-check bigger-110"></i> Download File Ekspor</button>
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
	var APP_URL = "<?= base_url('admin_panel/data_siswa/v1/get-data') ?>";

	$(document).ready(function() {
		table = $('#DataTables').DataTable({
			ajax: {
				url: APP_URL,
				type: "POST",
				data: function(data) {
					data.StudentPID = $('#StudentPID').val();
					data.StudentNIS = $('#StudentNIS').val();
					data.StudentName = $('#StudentName').val();
					data.ClassName = $('#ClassName').val();
					data.ClassMajor = $('#ClassMajor').val();
					data.ClassYear = $('#ClassYear').val();
				}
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
				aTargets: [0, 1, 9]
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
	});

	$('#button-search').click(function() {
		table.ajax.reload();
	});
	$('#button-reset').click(function() {
		$('#SearchForm')[0].reset();
		table.ajax.reload();
	});

	$("#ButtonTab").click(function() {
		$("#SearchTab").toggle(300);
	});

	$("#check-all").click(function() {

		if ($(this).is(":checked"))

			$(".checkbox").prop("checked", true);
		else
			$(".checkbox").prop("checked", false);
	});

	$("#button-delete").click(function() {

		if ($(".checkbox").is(":checked")) {

			$.confirm({
				title: '<h4>Konfirmasi Hapus Data Siswa</h4>',
				content: '<p>Apakah Anda yakin akan menghapus data siswa yang dipilih?</p>' +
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
				title: '<h4>Konfirmasi Hapus Data Siswa</h4>',
				content: 'Harap memilih minimal satu data siswa',
			});
		}
	});

	function DisableButton() {

		var button = document.getElementById('button-proses-1');
		button.disabled = true;
		button.innerText = 'Memproses Impor'
	}

	function DisableButton2() {

		var button = document.getElementById('button-proses-2');
		button.disabled = true;
		button.innerText = 'Memproses Ekspor'
	}
</script>
</body>

</html>
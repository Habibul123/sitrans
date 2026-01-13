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
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<div class="btn-group">
					<button class="btn btn-sm btn-default" data-toggle="modal" data-target="#tambah-data"><i class="fa fa-plus"></i> Tambah Data</button>
				</div>
				<div class="row">
					<div class="col-xs-12">
						<h3 class="blue">Daftar Label Tagihan</h3>
						<div class="space-10"></div>
						<div>
							<?php if ($billtagData->num_rows() > 1) : ?>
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
							<form method="post" action="<?= base_url('admin_panel/label_tagihan/delete') ?>" id="form-delete">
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
											<th class="text-center">KODE TAGIHAN</th>
											<th>NAMA TAGIHAN</th>
											<th class="text-center">KATEGORI TAGIHAN</th>
											<th class="text-right">BIAYA TAGIHAN</th>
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
				<h4 class="heading">Tambah Label Tagihan</h4>
				<hr>
				<form method="POST" action="<?= base_url('admin_panel/label_tagihan/add/proses') ?>" onsubmit="DisableButton()">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
					<div class="form-group">
						<label class="control-label">Kode Tagihan <span class="text-danger">*</span></label>
						<div>
							<input name="v_BTagCode" class="form-control" type="text" maxlength="15" required value="<?= set_value('v_BTagCode') ?>">
						</div>
						<?= '<span class="text-danger">' . form_error('v_BTagCode') . '</span>' ?>
					</div>
					<div class="space-10"></div>
					<div class="form-group">
						<label class="control-label">Nama Tagihan <span class="text-danger">*</span></label>
						<div>
							<input name="v_BTagName" class="form-control" type="text" maxlength="128" required value="<?= set_value('v_BTagName') ?>">
						</div>
						<?= '<span class="text-danger">' . form_error('v_BTagName') . '</span>' ?>
					</div>
					<div class="space-10"></div>
					<div class="form-group">
						<label class="control-label">Kategori Tagihan <span class="text-danger">*</span></label>
						<div>
							<select class="form-control" name="v_BTagCat" required>
								<option value="Tagihan Pendidikan">Tagihan Pendidikan</option>
								<option value="Tagihan Lainya">Tagihan Lainya</option>
							</select>
						</div>
						<?= '<span class="text-danger">' . form_error('v_BTagCat') . '</span>' ?>
					</div>
					<div class="space-10"></div>
					<div class="form-group">
						<label class="control-label">Biaya Tagihan <span class="text-danger">*</span></label>
						<div>
							<input name="v_BTagCost" class="form-control" type="number" required value="<?= set_value('v_BTagCost') ?>">
						</div>
						<?= '<span class="text-danger">' . form_error('v_BTagCost') . '</span>' ?>
					</div>
					<div class="space-10"></div>
					<div class="form-group">
						<button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Tambah Label Tagihan</button>
						<button class="btn btn-sm btn-default" data-dismiss="modal"><i class="ace-icon fa fa-times bigger-110"></i> Batalkan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<?php $this->load->view('Admin/includes/datatables') ?>
<script>
	var APP_URL = "<?= base_url('admin_panel/label_tagihan/get') ?>";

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
				[25, 50, 100, 250, -1],
				[25, 50, 100, 250, "Semua"]
			],
			aoColumnDefs: [{
				bSortable: false,
				aTargets: [0, 1, 6]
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


	function DisableButton() {
		var button = document.getElementById('button-proses');
		button.disabled = true;
		button.innerText = 'Menyimpan Label Tagihan';
	}

	$("#check-all").click(function() {

		if ($(this).is(":checked"))

			$(".checkbox").prop("checked", true);
		else
			$(".checkbox").prop("checked", false);
	});

	$("#button-delete").click(function() {

		if ($(".checkbox").is(":checked")) {

			$.confirm({
				title: '<h4>Konfirmasi Hapus Label Tagihan</h4>',
				content: '<p>Apakah Anda yakin akan menghapus label tagihan yang dipilih?</p>' +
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
				columnClass: 'small',
			});

		} else {

			$.alert({
				title: '<h4>Konfirmasi Hapus Label Tagihan</h4>',
				content: 'Harap memilih minimal satu label tagihan',
			});
		}
	});
</script>
</body>

</html>
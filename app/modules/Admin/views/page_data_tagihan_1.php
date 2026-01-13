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
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<div class="row">
					<div class="col-xs-12">
						<div class="widget-body">
							<div class="widget-main">
								<div class="clearfix">
									<div class="grid3">
										TOTAL TAGIHAN
										<h5 class="bigger red">
											Rp. <?= number_format($PaidBillTotal + $UnpaidBillTotal) ?>
										</h5>
									</div>
									<div class="grid3">
										TAGIHAN LUNAS
										<h5 class="bigger green">
											Rp. <?= number_format($PaidBillTotal) ?>
										</h5>
									</div>
									<div class="grid3">
										BELUM LUNAS
										<h5 class="bigger red">
											Rp. <?= number_format($UnpaidBillTotal) ?>
										</h5>
									</div>
								</div>
							</div>
						</div>
						<div class="hr hr8 hr-double hr-dotted"></div>
						<div class="btn-group">
							<button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_tagihan/add') ?>'"><i class="fa fa-plus"></i> Tambah Data</button>
							<button class="btn btn-sm btn-default" data-toggle="modal" data-target="#impor-data"><i class="fa fa-folder-open"></i> Impor Data</button>
							<?php if ($UnpaidBill >= 1) : ?>
								<button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_tagihan/ekspor') ?>'" style="margin-left: 1px"><i class="fa fa-file-text-o"></i> Download File Ekspor</button>
								<button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_tagihan/syn') ?>'"><i class="fa fa-undo"></i> Sinkronisasi Data</button>
							<?php endif ?>
							<?php if ($PaidBill >= 1 or $UnpaidBill >= 1) : ?>
								<button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_tagihan/view/all') ?>'"><i class="fa fa-eye"></i> Semua Tagihan</button>
							<?php endif ?>
						</div>
						<div>
							<h3 class="blue">Daftar Data Siswa</h3>
							<div class="space-10"></div>
							<?php $this->load->view('Admin/includes/form-filter') ?>
							<div>
								<table id="DataTables" class="table table-sm table-striped table-bordered table-hover">
									<thead>
										<tr>
											<th class="text-center">#</th>
											<th class="text-center">NIS</th>
											<th>NAMA LENGKAP</th>
											<th>NAMA KELAS</th>
											<th>JURUSAN</th>
											<th class="text-center">TAHUN AJARAN</th>
											<th class="text-right">TAGIHAN</th>
											<th class="text-right">DIBAYAR</th>
											<th class="text-right">TUNGGAKAN</th>
											<th class="text-center">AKSI</th>
										</tr>
									</thead>
									<tbody>
									</tbody>
								</table>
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
					<h4 class="uk-heading uk-text-uppercase">Impor Data Tagihan</h4>
					<hr>
					<p>
					<h6>Download :</h6>
					<ul class="list-group list-group-flush">
						<li class="list-group-item"><a href="<?= base_url('media/download/FORMAT_IMPOR_DATA_TAGIHAN_21-07-2021.xls') ?>" target="_blank" download>Format Impor Data Tagihan</a></li>
					</ul>
					</p>
					<form method="POST" action="<?= base_url('admin_panel/data_tagihan/impor') ?>" enctype="multipart/form-data" onsubmit="DisableButton()">
						<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
						<div class="input-group col-md-12">
							<h6>Pilih File Impor <span class="text-danger">*</span></h6>
							<input name="file_impor" class="form-control" type="file" required="" value="<?= set_value('file_impor') ?>" accept=".xls, .xlsx">
						</div>
						<?= '<p class="text-danger">' . form_error('file_impor') . '</p>' ?>
						<div class="space-10"></div>
						<div class="alert alert-warning f-1">
							<i class="ace-icon fa fa-exclamation-circle bigger-110"></i> Sebelum mengklik tombol proses impor data pastikan file impor serta data tagihan sudah benar dan sesuai.
						</div>
						<div>
							<button class="btn btn-sm btn-primary" type="submit" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Proses Impor</button>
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
		var APP_URL = "<?= base_url('admin_panel/data_tagihan/get_data_siswa') ?>";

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
					aTargets: [0, 6, 7, 8, 9]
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

		function DisableButton() {

			var button = document.getElementById("button-proses");
			button.disabled = true;
			button.innerText = "Memproses Impor";
		}
	</script>
	</body>

	</html>
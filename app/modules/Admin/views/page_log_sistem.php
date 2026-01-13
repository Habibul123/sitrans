<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
	<div id="sidebar" class="sidebar responsive ace-save-state">
		<?php $this->load->view('Admin/includes/nav_log_sistem') ?>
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
						Log Sistem
					</li>
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<div class="row">
					<div class="col-xs-12">
						<h3 class="blue">Log Aktivitas Sistem</h3>
						<div class="space-10"></div>
						<?php if ($logData >= 1) : ?>
							<div class="btn-group">
								<a href="<?= base_url('admin_panel/log_sistem/flush') ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin akan menghapus seluruh aktivitas log sistem?')" title="Hapus Log"><i class="fa fa-trash-o"></i> Hapus Log</a>
							</div>
						<?php endif ?>
						<div class="clearfix">
							<div class="pull-right tableTools-container"></div>
						</div>
						<div class="table-responsive">
							<table id="DataTables" class="table table-sm table-striped table-bordered table-hover">
								<thead>
									<tr>
										<th class="text-center">#</th>
										<th>NAMA AKUN</th>
										<th>NAMA LENGKAP</th>
										<th>KETERANGAN</th>
										<th>PARAMATER</th>
										<th class="text-center">WAKTU AKTIVITAS</th>
										<th class="text-center">IP ADDRESS</th>
										<th class="text-center">STATUS</th>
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
<?php $this->load->view('Admin/includes/footer') ?>
<?php $this->load->view('Admin/includes/datatables') ?>
<script>
	var table;
	var APP_URL = "<?= base_url('admin_panel/data_log/get') ?>";

	$(document).ready(function() {
		table = $('#DataTables').DataTable({
			ajax: {
				url: APP_URL,
				type: "POST",
			},
			scrollX: false,
			scrollY: true,
			scrollCollapse: true,
			fixedColumns: true,
			order: [],
			lengthMenu: [
				[100, 250, -1],
				[100, 250, "Semua"]
			],
			aoColumnDefs: [{
				bSortable: false,
				aTargets: [0, 7]
			}],
			language: {
				zeroRecords: "<center>Data tidak tersedia</center>",
				info: "<span style='font-size: 0.9em'>Menampilkan _END_ dari _TOTAL_</span>",
				infoEmpty: "<span style='font-size: 0.9em'>Menampilkan 0 dari 0</span>",
				infoFiltered: "",
				search: "",
				lengthMenu: "_MENU_",
			}
		});
	});
</script>
</body>

</html>
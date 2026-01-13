<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
	<div id="sidebar" class="sidebar responsive ace-save-state">
		<?php $this->load->view('Admin/includes/nav_pembayaran_tunai') ?>
		<div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
			<i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
		</div>
	</div>
	<div class="main-content">
		<div class="main-content-inner">
			<div class="breadcrumbs ace-save-state" id="breadcrumbs">
				<ul class="breadcrumb">
					<li>
						<i class="ace-icon fa fa-money blue"></i>
						Pembayaran Tunai
					</li>
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<div class="row">
					<div class="col-xs-12">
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
<?php $this->load->view('Admin/includes/footer') ?>
<?php $this->load->view('Admin/includes/datatables') ?>
<script>
	var APP_URL = "<?= base_url('admin_panel/pembayaran/tunai/v1/get_data') ?>";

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
</script>
</body>

</html>
<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
	<div id="sidebar" class="sidebar responsive ace-save-state">
		<?php $this->load->view('Admin/includes/nav_pembayaran_online') ?>
		<div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
			<i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
		</div>
	</div>
	<div class="main-content">
		<div class="main-content-inner">
			<div class="breadcrumbs ace-save-state" id="breadcrumbs">
				<ul class="breadcrumb">
					<li>
						<i class="ace-icon fa fa-credit-card blue"></i>
						Pembayaran Online
					</li>
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<div class="row">
					<div class="col-xs-12">
						<h3 class="blue">Pembayaran Online</h3>
						<div class="space-10"></div>
						<?php if ($Status == 'unpaid') : ?>
							<label class="label label-danger">Menunggu Pembayaran</label>
						<?php elseif ($Status == 'pending') : ?>
							<label class="label label-primary">Menunggu Konfirmasi</label>
						<?php elseif ($Status == 'cancel') : ?>
							<label class="label label-warning">Dibatalkan</label>
						<?php endif ?>
						<div class="space-10"></div>
						<?php $this->load->view('Admin/includes/form-filter') ?>
						<div>
							<?php if ($paymentData > 1) : ?>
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
							<form method="post" action="<?= base_url('admin_panel/pembayaran/online/' . $Status . '/delete') ?>" id="form-delete">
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
											<th>ID PEMBAYARAN</th>
											<th>NAMA SISWA</th>
											<th>NAMA KELAS</th>
											<th>JURUSAN</th>
											<th class="text-center">T.A</th>
											<th class="text-center">INVOICE</th>
											<?php if ($Status == 'unpaid') : ?>
												<th class="text-center">WAKTU INVOICE</th>
											<?php elseif ($Status == 'pending') : ?>
												<th class="text-center">WAKTU PEMBAYARAN</th>
											<?php elseif ($Status == 'cancel') : ?>
												<th class="text-center">WAKTU PEMBATALAN</th>
											<?php endif ?>
											<th class="text-right">JUMLAH</th>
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
<?php $this->load->view('Admin/includes/footer') ?>
<?php $this->load->view('Admin/includes/datatables') ?>
<script>
	var APP_URL = "<?= base_url('admin_panel/pembayaran/online/' . $Status . '/v1/get_data') ?>";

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
				aTargets: [0, 1, 10]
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
				title: '<h4>Konfirmasi Hapus Pembayaran</h4>',
				content: '<p>Apakah Anda yakin akan menghapus pembayaran yang dipilih?</p>' +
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
				title: '<h4>Konfirmasi Hapus Pembayaran</h4>',
				content: 'Harap memilih minimal satu pembayaran',
			});
		}
	});
</script>
</body>

</html>
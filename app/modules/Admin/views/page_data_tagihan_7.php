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
						Lihat Semua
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
							<button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_tagihan') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
						</div>
						<div>
							<h3 class="blue">Daftar Data Tagihan</h3>
							<div class="space-10"></div>
							<div class="tabbable">
								<div class="widget-box transparent" id="recent-box">
									<ul class="nav nav-tabs padding-0 tab-size-bigger" id="myTab">
										<li class="active">
											<a data-toggle="tab" href="#tagihan-bup">
												Tagihan Belum Lunas
											</a>
										</li>
										<li>
											<a data-toggle="tab" href="#tagihan-bp">
												Tagihan Lunas
											</a>
										</li>
									</ul>
									<div class="tab-content no-border padding-0">
										<div id="tagihan-bup" class="tab-pane fade in active">
											<?php if ($billUnpaid > 1) : ?>
												<div class="space-10"></div>
												<div class="btn-group">
													<button data-toggle="dropdown" class="btn btn-default btn-sm dropdown-toggle">
														Data yang dipilih
														<span class="ace-icon fa fa-caret-down icon-on-right"></span>
													</button>
													<ul class="dropdown-menu">
														<li>
															<a href="#" id="button-delete-1"><i class="ace-icon fa fa-trash bigger-110"></i> Hapus Data</a>
														</li>
													</ul>
												</div>
												<div class="space-10"></div>
											<?php endif ?>
											<div class="table-responsive no-border">
												<form method="post" action="<?= base_url('admin_panel/data_tagihan/view/all/delete') ?>" id="FormDelete_1">
													<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
													<table class="table table-sm table-striped table-bordered table-hover" id="DataTables_BL" style="width: 100%">
														<thead>
															<tr>
																<th class="text-center">
																	<label class="pos-rel">
																		<input type="checkbox" class="ace checkbox" id="check-all-1">
																		<span class="lbl"></span>
																	</label>
																</th>
																<th class="text-center">#</th>
																<th class="text-center">NIS</th>
																<th>NAMA SISWA</th>
																<th>NAMA KELAS</th>
																<th>JURUSAN</th>
																<th class="text-center">T.A</th>
																<th>TAGIHAN</th>
																<th class="text-right">TOTAL BIAYA</th>
																<th class="text-right">DIBAYAR</th>
																<th class="text-right">TUNGGAKAN</th>
																<th class="text-center">AKSI</th>
															</tr>
														</thead>
														<tbody>
														</tbody>
													</table>
												</form>
											</div>
										</div>
										<div id="tagihan-bp" class="tab-pane fade in">
											<?php if ($billPaid > 1) : ?>
												<div class="space-10"></div>
												<div class="btn-group">
													<button data-toggle="dropdown" class="btn btn-default btn-sm dropdown-toggle">
														Data yang dipilih
														<span class="ace-icon fa fa-caret-down icon-on-right"></span>
													</button>
													<ul class="dropdown-menu">
														<li>
															<a href="#" id="button-delete-2"><i class="ace-icon fa fa-trash bigger-110"></i> Hapus Data</a>
														</li>
													</ul>
												</div>
												<div class="space-10"></div>
											<?php endif ?>
											<div class="table-responsive">
												<form method="post" action="<?= base_url('admin_panel/data_tagihan/view/all/delete') ?>" id="FormDelete_2">
													<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
													<table class="table table-sm table-striped table-bordered table-hover" id="DataTables_LN" style="width: 100%">
														<thead>
															<tr>
																<th class="text-center">
																	<label class="pos-rel">
																		<input type="checkbox" class="ace checkbox" id="check-all-2">
																		<span class="lbl"></span>
																	</label>
																</th>
																<th class="text-center">#</th>
																<th class="text-center">NIS</th>
																<th>NAMA SISWA</th>
																<th>NAMA KELAS</th>
																<th>JURUSAN</th>
																<th class="text-center">T.A</th>
																<th>TAGIHAN</th>
																<th class="text-right">TOTAL BIAYA</th>
																<th class="text-right">DIBAYAR</th>
																<th class="text-center">TIPE PEMBAYARAN</th>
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
				</div>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<?php $this->load->view('Admin/includes/datatables') ?>
<script>
	var APP_URL_1 = "<?= base_url('admin_panel/data_tagihan/0/v1/get_data') ?>";
	var APP_URL_2 = "<?= base_url('admin_panel/data_tagihan/1/v1/get_data') ?>";

	$(document).ready(function() {
		table_1 = $('#DataTables_BL').DataTable({
			ajax: {
				url: APP_URL_1,
				type: "POST"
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
				aTargets: [0, 1, 11]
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

	$(document).ready(function() {
		table_2 = $('#DataTables_LN').DataTable({
			ajax: {
				url: APP_URL_2,
				type: "POST"
			},
			scrollX: false,
			scrollCollapse: true,
			fixedColumns: true,
			order: [],
			lengthMenu: [
				[100, 250, -1],
				[100, 250, "Semua"]
			],
			aoColumnDefs: [{
				bSortable: false,
				aTargets: [0, 1, 11]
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

	$("#check-all-1").click(function() {
		if ($(this).is(":checked"))
			$(".checkbox-1").prop("checked", true);
		else
			$(".checkbox-1").prop("checked", false);
	});

	$("#check-all-2").click(function() {
		if ($(this).is(":checked"))
			$(".checkbox-2").prop("checked", true);
		else
			$(".checkbox-2").prop("checked", false);
	});

	$("#button-delete-1").click(function() {
		if ($(".checkbox-1").is(":checked")) {
			$.confirm({
				title: '',
				content: '<p>Apakah Anda yakin akan menghapus data tagihan yang di pilih ?</p>' +
					'<p><cite>(Data yang telah dihapus tidak bisa dikembalikan)</cite></p>',
				buttons: {
					Konfirmasi: {
						btnClass: 'btn-sm btn-danger',
						action: function() {
							$("#FormDelete_1").submit();
						}
					},
					Batalkan: function() {}
				},
				columnClass: 'small',
			});
		} else {
			$.alert({
				title: '<h4>Konfirmasi Hapus Data Tagihan</h4>',
				content: 'Harap memilih minimal satu data tagihan',
			});
		}
	});

	$("#button-delete-2").click(function() {
		if ($(".checkbox-2").is(":checked")) {
			$.confirm({
				title: '',
				content: '<p>Apakah Anda yakin akan menghapus data tagihan yang di pilih ?</p>' +
					'<p><cite>(Data yang telah dihapus tidak bisa dikembalikan)</cite></p>',
				buttons: {
					Konfirmasi: {
						btnClass: 'btn-sm btn-danger',
						action: function() {
							$("#FormDelete_2").submit();
						}
					},
					Batalkan: function() {}
				},
				columnClass: 'small',
			});
		} else {
			$.alert({
				title: '<h4>Konfirmasi Hapus Data Tagihan</h4>',
				content: 'Harap memilih minimal satu data tagihan',
			});
		}
	});
</script>
</body>

</html>
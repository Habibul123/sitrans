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
					<li>
						Lihat Detail
					</li>
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<div class="btn-group">
					<button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/pembayaran/online/' . $Status) ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
				</div>
				<div class="row">
					<div class="col-xs-12">
						<h3 class="blue">Detail Pembayaran Online</h3>
						<div class="space-10"></div>
						<?php $this->load->view('Admin/includes/student-detail') ?>
						<?php $this->load->view('Admin/includes/sbill-detail') ?>
						<?php $this->load->view('Admin/includes/payment-detail') ?>
						<?php foreach ($paymentData->result() as $Payment) : ?>
							<div>
								<?php if ($PaymentStatus == 'Menunggu Pembayaran' or $PaymentStatus == 'Menunggu Konfirmasi') : ?>
									<?php if ($BillStatus == 'Belum Lunas') : ?>
										<div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
											<button class="btn btn-sm btn-primary btn-block" type="button" id="button-confirm"><i class="ace-icon fa fa-check-circle bigger-110"></i> Konfirmasi Pembayaran</button>
										</div>
										<div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
											<button class="btn btn-sm btn-default btn-block" type="button" id="button-cancel"><i class="ace-icon fa fa-times-circle bigger-110"></i> Batalkan Status</button>
										</div>
										<?php if ($userRole == 'Administrator' or $userRole == 'Super-Admin') : ?>
											<div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
												<button class="btn btn-sm btn-danger btn-block" type="button" id="button-delete"><i class="ace-icon fa fa-trash bigger-110"></i> Hapus Pembayaran</button>
											</div>
										<?php endif ?>
									<?php else : ?>
										<div class="alert alert-danger f-1">
											<i class="ace-icon fa fa-exclamation-circle bigger-110"></i> Status tagihan sudah berstatus lunas, invoice pembayaran ini tidak valid.
										</div>
										<div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
											<button class="btn btn-sm btn-default btn-block" type="button" id="button-cancel"><i class="ace-icon fa fa-times-circle bigger-110"></i> Batalkan Status</button>
										</div>
										<?php if ($userRole == 'Administrator' or $userRole == 'Super-Admin') : ?>
											<div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
												<button class="btn btn-sm btn-danger btn-block" type="button" id="button-delete"><i class="ace-icon fa fa-trash bigger-110"></i> Hapus Pembayaran</button>
											</div>
										<?php endif ?>
									<?php endif ?>
								<?php endif ?>
								<?php if ($PaymentStatus == 'Dibatalkan' or $PaymentStatus == 'Lunas') : ?>
									<?php if ($userRole == 'Administrator' or $userRole == 'Super-Admin') : ?>
										<div class="col-xs-12 col-md-2 no-padding mt-1">
											<button class="btn btn-sm btn-danger btn-block" type="button" id="button-delete"><i class="ace-icon fa fa-trash bigger-110"></i> Hapus Pembayaran</button>
										</div>
									<?php endif ?>
								<?php endif ?>
							</div>
							<?php if ($PaymentStatus == 'Menunggu Pembayaran' or $PaymentStatus == 'Menunggu Konfirmasi') : ?>
								<?php if ($BillStatus == 'Belum Lunas') : ?>
									<form method="POST" action="<?= base_url('admin_panel/pembayaran/online/' . $Status . '/' . view($Payment->id_data) . '/konfirmasi') ?>" id="form-confirm">
										<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
										<input type="hidden" name="form_0" value="s_pay">
										<input type="hidden" name="form_1" value="<?= encryptor('encrypt', $Payment->id_data) ?>">
										<input type="hidden" name="form_2" value="<?= view($Payment->kode_pembayaran) ?>">
									</form>
								<?php endif ?>
							<?php endif ?>
							<?php if ($userRole == 'Administrator' or $userRole == 'Super-Admin') : ?>
								<form method="POST" action="<?= base_url('admin_panel/pembayaran/online/' . $Status . '/' . view($Payment->id_data) . '/delete') ?>" id="form-delete">
									<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
									<input type="hidden" name="form_1" value="<?= encryptor('encrypt', $Payment->id_data) ?>">
									<input type="hidden" name="form_2" value="<?= view($Payment->kode_pembayaran) ?>">
								</form>
							<?php endif ?>
							<?php if ($Payment->bukti_pembayaran != NULL) : ?>
								<div class="modal fade" id="modal-image">
									<div class="modal-dialog modal-md">
										<div class="modal-content center" style="padding: 1em; background: #e3e3e3">
											<a href="#"><img src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('member_media_files') . 'images/payment/') . '&show=' . view($Payment->bukti_pembayaran)) ?>" alt="Bukti Pembayaran" style="width: 100%; height: 100%; cursor: default"></a>
											<br />
											<small>Nama file: <?= view($Payment->bukti_pembayaran) ?></small>
										</div>
									</div>
								</div>
							<?php endif ?>
						<?php endforeach ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<?php if ($BillStatus == 'Belum Lunas') : ?>
	<?php if ($PaymentStatus == 'Menunggu Pembayaran') : ?>
		<script>
			$("#button-confirm").click(function() {
				$.confirm({
					title: '<h4>Konfirmasi Pembayaran</h4>',
					content: '<p>Apakah Anda yakin akan mengkonfirmasi pembayaran ini?</p>' +
						'<p class="text-danger"><b>PERHATIAN!</b> Pengguna belum melakukan pembayaran</p>' +
						'<p><input type="checkbox" id="alert" required> <label for="alert" style="cursor: pointer">Tetap proses pembayaran</label></p>',
					buttons: {
						Konfirmasi: {
							btnClass: 'btn-sm btn-primary',
							action: function() {

								if ($("#alert").is(":checked")) {

									$("#form-confirm").submit();

								} else {

									$.alert({
										title: '<h4>Konfirmasi Pembayaran</h4>',
										content: '<p>Harap ceklis "Tetap proses pembayaran"!</p>',
									});
								}
							}
						},
						Batalkan: function() {}
					},
					columnClass: 'medium',
				});
			});
		</script>
	<?php endif ?>
	<?php if ($PaymentStatus == 'Menunggu Konfirmasi') : ?>
		<script>
			$("#button-confirm").click(function() {
				$.confirm({
					title: '<h4>Konfirmasi Pembayaran</h4>',
					content: '<p>Apakah Anda yakin akan mengkonfirmasi pembayaran ini?</p>',
					buttons: {
						Konfirmasi: {
							btnClass: 'btn-sm btn-primary',
							action: function() {

								$("#form-confirm").submit();
							}
						},
						Batalkan: function() {}
					},
					columnClass: 'medium',
				});
			});
		</script>
	<?php endif ?>
<?php endif ?>
<script>
	$("#button-delete").click(function() {
		$.confirm({
			title: '<h4>Konfirmasi Hapus Pembayaran</h4>',
			content: '<p>Apakah Anda yakin akan menghapus pembayaran ini?</p>' +
				'<p><b class="text-danger">PERHATIAN!</b><br />Data yang telah dihapus tidak bisa dikembalikan.</p>',
			buttons: {
				Konfirmasi: {
					btnClass: 'btn-sm btn-primary',
					action: function() {

						$("#form-delete").submit();
					}
				},
				Batalkan: function() {}
			},
			columnClass: 'medium',
		});
	});
</script>
<?php if ($PaymentStatus == 'Menunggu Pembayaran' or $PaymentStatus == 'Menunggu Konfirmasi') : ?>
	<script>
		$("#button-cancel").click(function() {
			$.confirm({
				title: '<h4>Konfirmasi Batalkan Status</h4>',
				content: '' +
					'<p>Apakah Anda yakin akan membatalkan status pembayaran atas nama <b><?= view($Payment->nama_siswa) ?></b> dengan nomor invoice #<?= view($Payment->nomor_invoice) ?>?</p>' +
					'<form method="POST" action="<?= base_url('admin_panel/pembayaran/online/' . $Status . '/' . view($Payment->id_data) . '/batalkan') ?>" id="form-cancel">' +
					'<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">' +
					'<input type="hidden" name="form_0" value="<?= view($Payment->sistem_pembayaran) ?>">' +
					'<input type="hidden" name="form_1" value="<?= encryptor('encrypt', $Payment->id_data) ?>">' +
					'<input type="hidden" name="form_2" value="<?= view($Payment->kode_pembayaran) ?>">' +
					'<div class="form-group">' +
					'<label>Silahkan masukan alasan pembatalan</label>' +
					'<textarea name="alasan_pembatalan" class="text-area form-control" rows="3" placeholder="Maksimal 128 karakter" required maxlength="128" style="resize: none"></textarea>' +
					'</div>' +
					'</form>',
				buttons: {
					Konfirmasi: {
						btnClass: 'btn-sm btn-primary',
						action: function() {
							$("#form-cancel").submit();
						}
					},
					Batalkan: function() {}
				},
				columnClass: 'medium',
			});
		});
	</script>
<?php endif ?>
</body>

</html>
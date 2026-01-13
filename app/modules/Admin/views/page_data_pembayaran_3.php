<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
	<div id="sidebar" class="sidebar responsive ace-save-state">
		<?php $this->load->view('Admin/includes/nav_data_pembayaran') ?>
		<div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
			<i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
		</div>
	</div>
	<div class="main-content">
		<div class="main-content-inner">
			<div class="breadcrumbs ace-save-state" id="breadcrumbs">
				<ul class="breadcrumb">
					<li>
						<i class="ace-icon fa fa-file blue"></i>
						Detail Pembayaran
					</li>
					<li>
						Lihat Detail
					</li>
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<div class="btn-group">
					<button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_pembayaran') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
				</div>
				<div class="row">
					<div class="col-xs-12">
						<h3 class="blue">Detail Pembayaran Lunas</h3>
						<div class="space-10"></div>
						<?php $this->load->view('Admin/includes/student-detail') ?>
						<?php $this->load->view('Admin/includes/mbill-detail') ?>
						<?php $this->load->view('Admin/includes/payment-detail') ?>
						<?php foreach ($paymentData->result() as $Payment) : ?>
							<div>
								<?php if ($Payment->status == 'Lunas') : ?>
									<div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
										<button class="btn btn-sm btn-info btn-block" type="button" onclick="window.open('<?= base_url('admin_panel/data_pembayaran/print/' . encryptor('encrypt', $Payment->id_data)) ?>')"><i class="ace-icon fa fa-print bigger-110"></i> Cetak Bukti Pembayaran</button>
									</div>
									<div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
										<button class="btn btn-sm btn-secondary btn-block" type="button" id="button-cancel"><i class="ace-icon fa fa-times-circle bigger-110"></i> Batalkan Pembayaran</button>
									</div>
								<?php endif ?>
								<div class="col-xs-12 col-md-2 no-padding mt-1">
									<button class="btn btn-sm btn-danger btn-block" type="button" id="button-delete"><i class="ace-icon fa fa-trash bigger-110"></i> Hapus Pembayaran</button>
								</div>
							</div>
							<?php if ($PaymentStatus == 'Lunas') : ?>
								<form method="POST" action="<?= base_url('admin_panel/data_pembayaran/' . view($Payment->id_data . '/cancel')) ?>" id="form-cancel">
									<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
									<input type="hidden" name="form_1" value="<?= encryptor('encrypt', $Payment->id_data) ?>">
									<input type="hidden" name="form_2" value="<?= view($Payment->kode_pembayaran) ?>">
								</form>
							<?php endif ?>
							<form method="POST" action="<?= base_url('admin_panel/data_pembayaran/' . view($Payment->id_data . '/delete')) ?>" id="form-delete">
								<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
								<input type="hidden" name="form_1" value="<?= encryptor('encrypt', $Payment->id_data) ?>">
								<input type="hidden" name="form_2" value="<?= view($Payment->kode_pembayaran) ?>">
							</form>
							<?php if ($Payment->waktu_pembayaran != NULL) : ?>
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
<?php $this->load->view('admin/includes/footer') ?>
<script>
	<?php if ($PaymentStatus == 'Lunas') : ?>
		$("#button-cancel").click(function() {
			$.confirm({
				title: '<h4>Konfirmasi Batalkan Pembayaran</h4>',
				content: '<p>Apakah Anda yakin akan membatalkan status pembayaran untuk data pembayaran ini?</p>' +
					'<p><b class="text-danger">PERHATIAN!</b><br />Memproses pembatalan akan merubah status data pembayaran, tagihan serta transaksi.</p>',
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
	<?php endif ?>
	
	$("#button-delete").click(function() {
		$.confirm({
			title: '<h4>Konfirmasi Hapus Pembayaran</h4>',
			content: '<p>Apakah Anda yakin akan menghapus data pembayaran ini?</p>' +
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
</body>

</html>
<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
	<div id="sidebar" class="sidebar responsive ace-save-state">
		<?php $this->load->view('Admin/includes/nav_data_transaksi') ?>
		<div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
			<i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
		</div>
	</div>
	<div class="main-content">
		<div class="main-content-inner">
			<div class="breadcrumbs ace-save-state" id="breadcrumbs">
				<ul class="breadcrumb">
					<li>
						<i class="ace-icon fa fa-dollar blue"></i>
						Riwayat Transaksi
					</li>
					<li>
						Lihat Detail
					</li>
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<div class="btn-group">
					<button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_transaksi') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
				</div>
				<div class="row">
					<div class="col-xs-12">
						<h3 class="blue">Detail Transaksi</h3>
						<div class="space-10"></div>
						<?php $this->load->view('Admin/includes/student-detail') ?>
						<?php foreach ($transData->result() as $Tans) : ?>
							<div class="table-responsive">
								<table class="table table-bordered">
									<tbody>
										<tr>
											<td class="label-primary white align-middle" colspan="7">
												<h5 class="center text-uppercase"><i class="fa fa-shopping-cart bigger-150 pull-left" style="padding-left: 0.5em"></i> Detail Data Transaksi</h5>
											</td>
										</tr>
										<tr>
											<td class="col-lg-3 col-md-4 col-xs-4">Kode Transaksi</td>
											<td colspan="6"><?= view($Tans->kode_transaksi) ?></td>
										</tr>
										<tr>
											<td class="align-middle" rowspan="2">Jumlah Transaksi</td>
											<td colspan="6">
												<h4>Rp. <?= number_format($Tans->total_pembayaran) ?></h4>
											</td>
											<tr>
												<td colspan="6"><cite><?= terbilang($Tans->total_pembayaran) ?> Rupiah</cite></td>
											</tr>
										</tr>
										<?php $Class = $Tans->status == 'Berhasil' ? 'text-success' : 'text-warning'  ?>
										<tr>
											<td class="align-middle">Status Transaksi</td>
											<td class="<?= $Class ?>" colspan="6">
												<?= view($Tans->status) ?>
											</td>
										</tr>
										<tr>
											<td class="col-lg-3 col-md-4 col-xs-4">Invoice Pembayaran</td>
											<td colspan="6">
												<?php if ($Tans->nomor_invoice != NULL) : ?>
													#<?= view($Tans->nomor_invoice) ?>
												<?php else : ?>
													-
												<?php endif ?>
											</td>
										</tr>
										<?php if ($Tans->status == 'Berhasil') : ?>
											<tr>
												<td>Kode Pembayaran</td>
												<td colspan="6"><?= view($Tans->kode_pembayaran) ?></td>
											</tr>
										<?php endif ?>
										<tr>
											<td>Metode Pembayaran</td>
											<?php $PaymentMethod = $Tans->metode_pembayaran == 'bank_transfer' ? 'Transfer Bank' : strtoupper($Tans->metode_pembayaran) ?>
											<td colspan="6"><?= view($PaymentMethod) ?></td>
										</tr>
										<tr>
											<td>Pilihan Pembayaran</td>
											<td colspan="6">
												<?php if ($Tans->pilihan_pembayaran != NULL) : ?>
													<?= view($Tans->pilihan_pembayaran) ?>
												<?php else : ?>
													-
												<?php endif ?>
											</td>
										</tr>
										<tr>
											<td>Waktu Transaksi</td>
											<td colspan="6"><?= view($Tans->waktu_transaksi) ?></td>
										</tr>
										<tr>
											<td>Admin Pemroses</td>
											<td colspan="6"><?= view($Tans->nama_staff) ?></td>
										</tr>
										<tr>
											<td class="tbl-heading" colspan="7"></td>
										</tr>
									</tbody>
								</table>
							</div>
							<form method="POST" action="<?= base_url('admin_panel/data_transaksi/' . view($Tans->id_transaksi . '/delete')) ?>" id="form-delete">
								<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
								<input type="hidden" name="form_1" value="<?= encryptor('encrypt', $Tans->id_transaksi) ?>">
								<input type="hidden" name="form_2" value="<?= encryptor('encrypt', $Tans->kode_transaksi) ?>">
							</form>
							<div class="col-xs-12 col-md-2 no-padding mt-1">
								<button class="btn btn-sm btn-danger btn-block" type="button" id="button-delete"><i class="ace-icon fa fa-trash bigger-110"></i> Hapus Data Transaksi</button>
							</div>
						<?php endforeach ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<script>
	$("#button-delete").click(function() {
		$.confirm({
			title: '<h4>Konfirmasi Hapus Transaksi</h4>',
			content: '<p>Apakah Anda yakin akan menghapus data transaksi ini?</p>' +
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
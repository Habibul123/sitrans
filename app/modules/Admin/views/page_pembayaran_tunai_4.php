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
					<li>
						Bayar Tagihan
					</li>
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<div class="btn-group">
					<button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/pembayaran/tunai/' . $StudentID . '/detail_tagihan/' . $BillID) ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
				</div>
				<div class="row">
					<div class="col-xs-12">
						<h3 class="blue">Bayar Tagihan Siswa</h3>
						<div class="space-10"></div>
						<?php foreach ($billData->result() as $Bill) : ?>
							<form method="POST" action="<?= base_url('admin_panel/pembayaran/tunai/' . $StudentID . '/bayar_tagihan/' . encryptor('encrypt', $Bill->id_tagihan) . '/proses') ?>" id="form-confirm" onsubmit="DisableButton()">
								<div class="table-responsive">
									<table class="table table-bordered">
										<tr>
											<td class="label-primary white align-middle" colspan="4">
												<h5 class="center text-uppercase"><i class="fa fa-money bigger-150 pull-left" style="padding-left: 0.5em"></i>Informasi Pembayaran Tagihan</h5>
											</td>
										</tr>
										<tr>
											<td class="col-lg-3 col-md-4 col-xs-4 align-middle" rowspan="2">Nama Penyetor</td>
											<td colspan="3">
												<input type="text" class="col-sm-9 form-control" name="nama_penyetor" id="nama_penyetor" required onkeypress="ChangeOption1()" value="<?= view($Bill->nama_siswa) ?>">
											</td>
										<tr>
											<td colspan="3">
												<span style="font-size: 0.9em">Sebagai: &nbsp;</span>
												<label style="margin-right: 1em">
													<input type="radio" class="ace" name="status_penyetor" id="tipe1-1" value="Siswa/i" checked>
													<span class="lbl" style="font-size: 0.9em"> Siswa/i</span>
												</label>
												<label style="margin-right: 1em">
													<input type="radio" class="ace" name="status_penyetor" id="tipe1-2" value="Orang tua / wali">
													<span class="lbl" style="font-size: 0.9em"> Orang tua / Wali</span>
												</label>
											</td>
										</tr>
										</tr>
										<tr>
											<td colspan="4"></td>
										</tr>
										<tr>
											<td class="align-middle" rowspan="3">Pembayaran Tagihan</td>
											<td class="tbl-heading">Bulan</td>
											<td class="tbl-heading">Periode</td>
											<td class="tbl-heading">Total Biaya</td>
										</tr>
										<tr>
										<tr>
											<td><?= view($Bill->bulan . ' ' . $Bill->tahun) ?></td>
											<td><?= view($Bill->periode) ?></td>
											<td><strong class="text-danger">Rp. <?= number_format($Bill->total_biaya - $Bill->jumlah_dibayar) ?></strong></td>
										</tr>
										</tr>
										<tr>
											<td colspan="4"></td>
										</tr>
										<tr>
											<td colspan="1"></td>
											<td class="tbl-heading">Nama Tagihan</td>
											<td class="tbl-heading" colspan="5">Biaya</td>
										</tr>
										<tr>
											<td class="align-middle" rowspan="10">Rincian Tagihan</td>
											<?php if ($Bill->tagihan_1 != 0) : ?>
												<td><?= view($Bill->nama_tagihan_1) ?></td>
												<td colspan="5">Rp. <?= number_format($Bill->tagihan_1) ?></td>
											<?php endif ?>
											<?php for ($i = 2; $i <= 10; $i++) : ?>
												<?php $BName = "nama_tagihan_" . $i;
												$BCost = "tagihan_" . $i ?>
										<tr>
											<?php if ($Bill->$BCost != 0) : ?>
												<td><?= view($Bill->$BName) ?></td>
												<td colspan="5">Rp. <?= number_format($Bill->$BCost) ?></td>
											<?php endif ?>
										</tr>
									<?php endfor ?>
									</tr>
									<tr>
										<td colspan="2"></td>
									</tr>
									<?php if ($Bill->jumlah_dibayar != 0) : ?>
										<tr>
											<td>Jumlah Dibayar</td>
											<td class="text-success" colspan="3">Rp. <?= number_format($Bill->jumlah_dibayar) ?></td>
										</tr>
										<tr>
											<td>Sisa Tunggakan</td>
											<td class="text-danger" colspan="3">Rp. <?= number_format($Bill->sisa_tagihan) ?></td>
										</tr>
									<?php endif ?>
									<tr>
										<td>Metode Pembayaran</td>
										<td colspan="3">Bayar Tunai</td>
									</tr>
									<tr>
										<td class="align-middle">Tipe Pembayaran</td>
										<?php $TotalCost = $Bill->total_biaya - $Bill->jumlah_dibayar ?>
										<?php if ($Bill->jumlah_dibayar != 0) : ?>
											<td colspan="3">
												<label>
													<input class="ace" type="radio" name="tipe_pembayaran" value="Cicilan" checked>
													<span class="lbl" style="font-size: 0.9em"> Cicilan</span>
												</label>
											<?php else : ?>
											<td colspan="3">
												<label style="margin-right: 1em">
													<input type="radio" class="ace tipe_pembayaran" name="tipe_pembayaran" value="Bayar Lunas" checked>
													<span class="lbl" style="font-size: 0.9em"> Bayar Lunas</span>
												</label>
												<label style="margin-right: 1em">
													<input type="radio" class="ace tipe_pembayaran" name="tipe_pembayaran" value="Cicilan">
													<span class="lbl" style="font-size: 0.9em"> Cicilan</span>
												</label>
											</td>
										<?php endif ?>
									</tr>
									<tr>
										<td class="align-middle">Jumlah yang harus dibayar</td>
										<?php $TotalCost = $Bill->total_biaya - $Bill->jumlah_dibayar ?>
										<?php if ($Bill->jumlah_dibayar != 0) : ?>
											<td colspan="3">
												<?php if ($Bill->sisa_tagihan >= $MinInstment) : ?>
													<input type="text" class="col-sm-9 form-control number" name="total_pembayaran" required maxlength="12" value="<?= view($TotalCost) ?>">
												<?php else : ?>
													<input type="hidden" name="total_pembayaran" required value="<?= view($TotalCost) ?>">
													<h4>Rp. <?= number_format($TotalCost) ?></h4>
													(<?= terbilang($TotalCost) ?>Rupiah)
												<?php endif ?>
											</td>
										<?php else : ?>
											<td colspan="3">
												<div id="tab_bayar_lunas">
													<input type="hidden" name="total_pembayaran" required value="<?= view($TotalCost) ?>">
													<h4>Rp. <?= number_format($TotalCost) ?></h4>
													(<?= terbilang($TotalCost) ?>Rupiah)
												</div>
												<div id="tab_cicilan" style="display: none">
													<input type="text" class="col-sm-9 form-control number" name="total_pembayaran" required maxlength="12" value="<?= view($TotalCost) ?>">
												</div>
											</td>
										<?php endif ?>
									</tr>
									<tr>
										<td class="tbl-heading" colspan="4"></td>
									</tr>
									</table>
								</div>
								<div class="alert alert-warning f-1">
									<strong><i class="ace-icon fa fa-exclamation-circle bigger-110"></i> PENTING !</strong>
									<br />
									<br />
									Sebelum Anda mengklik tombol proses pembayaran pastikan Anda sudah menerima uang sesuai dengan yang akan dibayarkan.
								</div>
								<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
								<input type="hidden" name="form_1" value="<?= encryptor('encrypt', $Bill->id_tagihan) ?>">
								<div>
									<div class="col-xs-12 col-md-2 no-padding mt-1 mr-05">
										<button class="btn btn-sm btn-primary btn-block" type="submit" id="button-proses"><i class="ace-icon fa fa-check-circle bigger-110"></i> Proses Pembayaran</button>
									</div>
								</div>
							</form>
						<?php endforeach ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<script>
	$(document).ready(function() {

		$('.tipe_pembayaran').change(function() {

			if ($(this).val() == 'Bayar Lunas') {

				$('#tab_bayar_lunas').show();
				$('#tab_cicilan').hide();

			} else {

				$('#tab_cicilan').show();
				$('#tab_bayar_lunas').hide();
			}
		});

		$('.number').on('input', function() {
			this.value = this.value.replace(/[^\d]/g, '');
		});
	});

	function DisableButton() {

		var button = document.getElementById('button-proses');
		button.disabled = true;
		button.innerText = 'Memproses Pembayaran';
	}

	function ChangeOption1() {

		document.getElementById('nama_penyetor');
		$("#tipe1-1").prop("checked", false);
		$("#tipe1-2").prop("checked", true);
	}
</script>
</body>

</html>
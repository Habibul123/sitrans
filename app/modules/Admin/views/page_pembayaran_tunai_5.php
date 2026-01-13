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
					<button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/pembayaran/tunai/' . $StudentID . '/list_tagihan') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
				</div>
				<div class="row">
					<div class="col-xs-12">
						<h3 class="blue">Bayar Tagihan Siswa</h3>
						<div class="space-10"></div>
						<form method="POST" action="<?= base_url('admin_panel/pembayaran/tunai/' . $StudentID . '/proses/bayar_tagihan') ?>" onsubmit="DisableButton()">
							<div class="table-responsive">
								<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
								<table class="table table-bordered">
									<tbody>
										<tr>
											<td class="label-primary white align-middle" colspan="4">
												<h5 class="center text-uppercase"><i class="fa fa-money bigger-150 pull-left" style="padding-left: 0.5em"></i>Informasi Pembayaran Tagihan</h5>
											</td>
										</tr>
										<?php if ($studentData->num_rows() == 1) : ?>
											<?php foreach ($studentData->result() as $Student) : ?>
												<tr>
													<td class="align-middle" rowspan="2">Nama Penyetor</td>
													<td colspan="3">
														<input type="text" class="col-sm-9 form-control" name="nama_penyetor" id="nama_penyetor" required onkeypress="ChangeOption()" value="<?= $Student->nama_siswa ?>">
													</td>
												<tr>
													<td colspan="3">
														<span style="font-size: 0.9em">Sebagai: &nbsp;</span>
														<label style="margin-right: 1em">
															<input type="radio" class="ace" name="status_penyetor" id="tipe1-1" value="Siswa/i" checked>
															<span class="lbl" style="font-size: 0.9em"> Siswa/i</span>
														</label>
														<label style="margin-right: 1em">
															<input type="radio" class="ace" name="status_penyetor" id="tipe1-2" value="Orang tua / Wali">
															<span class="lbl" style="font-size: 0.9em"> Orang tua / Wali</span>
														</label>
													</td>
												</tr>
											<?php endforeach ?>
										<?php else : ?>
											<tr>
												<td class="align-middle" rowspan="2">Nama Penyetor</td>
												<td colspan="3">
													<input type="text" class="col-sm-9 form-control" name="nama_penyetor" id="nama_penyetor" required onkeypress="ChangeOption()">
												</td>
											<tr>
												<td colspan="3">
													<span style="font-size: 0.9em">Sebagai: &nbsp;</span>
													<label style="margin-right: 1em">
														<input type="radio" class="ace" name="status_penyetor" id="tipe1-1" value="Siswa/i" checked>
														<span class="lbl" style="font-size: 0.9em"> Siswa/i</span>
													</label>
													<label style="margin-right: 1em">
														<input type="radio" class="ace" name="status_penyetor" id="tipe1-2" value="Orang tua / Wali">
														<span class="lbl" style="font-size: 0.9em"> Orang tua / Wali</span>
													</label>
												</td>
											</tr>
										<?php endif ?>
										<?php $Rowpan = count($billData->result()) + 2 ?>
										<tr>
											<td colspan="4"></td>
										</tr>
										<tr>
											<td class="align-middle" rowspan="<?= $Rowpan ?>">Pembayaran Tagihan</td>
											<td class="tbl-heading">Bulan</td>
											<td class="tbl-heading">Periode</td>
											<td class="tbl-heading">Biaya</td>
										</tr>
										<tr>
											<?php foreach ($billData->result() as $Bill) : ?>
										<tr>
											<td><?= view($Bill->bulan . ' ' . $Bill->tahun) ?></td>
											<td><?= view($Bill->periode) ?></td>
											<td>Rp. <?= number_format($Bill->total_biaya - $Bill->jumlah_dibayar) ?></td>
										</tr>
									<?php endforeach ?>
									</tr>
									<?php foreach ($billData->result() as $Bill) : ?>
										<?php $SubTotal[] = $Bill->sisa_tagihan ?>
									<?php endforeach ?>
									<?php $PaymentTotal = array_sum($SubTotal) ?>
									<tr>
										<td colspan="2"></td>
										<td class="tbl-heading">Total Biaya</td>
										<td>Rp. <?= number_format($PaymentTotal) ?></td>
									</tr>
									<tr>
										<td colspan="4"></td>
									</tr>
									<tr>
										<td>Metode Pembayaran</td>
										<td colspan="3">Bayar Tunai</td>
									</tr>
									<tr>
										<td class="align-middle">Jumlah yang harus dibayar</td>
										<td colspan="3">
											<h4>Rp. <?= number_format($PaymentTotal) ?></h4>
											(<?= terbilang($PaymentTotal) ?> Rupiah)
										</td>
									</tr>
									<tr>
										<td class="tbl-heading" colspan="4"></td>
									</tr>
									</tbody>
								</table>
							</div>
							<?php foreach ($billData->result() as $Bill) : ?>
								<input type="hidden" name="form_1[]" value="<?= view($Bill->id_tagihan) ?>">
							<?php endforeach ?>
							<input type="hidden" name="form_2" value="<?= view($PaymentTotal) ?>">
							<div class="alert alert-warning f-1">
								<strong><i class="ace-icon fa fa-exclamation-circle bigger-110"></i> PENTING !</strong>
								<br />
								<br />
								Sebelum Anda mengklik tombol proses pembayaran pastikan Anda sudah menerima uang sesuai dengan yang akan dibayarkan.
							</div>
							<div>
								<div class="col-xs-12 col-md-3 no-padding mt-1 mr-05">
									<button class="btn btn-sm btn-primary btn-block" type="submit" id="button-proses"><i class="ace-icon fa fa-check-circle bigger-110"></i> Proses & Cetak Bukti Pembayaran</button>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<script>
	function DisableButton() {

		var button = document.getElementById('button-proses');
		button.disabled = true;
		button.innerText = 'Memproses Pembayaran';
	}

	function ChangeOption() {

		document.getElementById('nama_penyetor');
		$("#tipe1-1").prop("checked", false);
		$("#tipe1-2").prop("checked", true);
	}
</script>
</body>

</html>
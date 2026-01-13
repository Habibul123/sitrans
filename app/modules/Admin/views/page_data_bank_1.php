<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
	<div id="sidebar" class="sidebar responsive ace-save-state">
		<?php $this->load->view('Admin/includes/nav_data_bank') ?>
		<div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
			<i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
		</div>
	</div>
	<div class="main-content">
		<div class="main-content-inner">
			<div class="breadcrumbs ace-save-state" id="breadcrumbs">
				<ul class="breadcrumb">
					<li>
						<i class="ace-icon fa fa-bank blue"></i>
						Bank Pembayaran
					</li>
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<?php if ($userRole == 'Administrator' or $userRole == 'Super-Admin') : ?>
					<div class="btn-group">
						<button class="btn btn-sm btn-default" data-toggle="modal" data-target="#tambah-data"><i class="fa fa-plus"></i> Tambah Data</button>
					</div>
				<?php endif ?>
				<div class="row">
					<div class="col-xs-12">
						<h3 class="blue">Daftar Bank Pembayaran</h3>
						<div class="space-10"></div>
						<div class="widget-box transparent">
							<div class="widget-main">
								<?php foreach ($bankData as $Bank) : ?>
									<?php if ($Bank->status == 1) {
										$Status = 'Aktif';
										$Warna = 'success';
									} else {
										$Status = 'Tidak Aktif';
										$Warna = 'danger';
									} ?>
									<div class="grid3 left" onclick="window.location.href='<?= base_url('admin_panel/data_bank/' . $Bank->id_data . '/detail') ?>'" style="border: none; margin-top: 1em; cursor: pointer">
										<div style="height: 80px">
											<img src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('admin_media_files') . 'images/bank/') . '&show=' . view($Bank->logo_bank)) ?>" style="max-width: 150px; max-height: 70px">
										</div>
										<p>
											<?= view($Bank->nama_bank) ?>
											<br />
											<?= view($Bank->nomor_rekening) ?>
											<br />
											<?= view($Bank->nama_pemilik) ?>
											<br />
											<?= view($Bank->nama_kcp) ?>
											<br />
											<br />
											<a href="<?= view($Bank->url_mbanking) ?>" target="_blank">Buka Internet Banking Web</a>
										</p>
										<p>
											<span class="label label-<?= $Warna ?>">Status <?= view($Status) ?></span>
										</p>
									</div>
								<?php endforeach ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php if ($userRole == 'Administrator' or $userRole == 'Super-Admin') : ?>
	<!-- Modal -->
	<div class="modal fade" id="tambah-data">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-body">
					<h4 class="heading">Tambah Bank Pembayaran</h4>
					<hr>
					<form method="POST" enctype="multipart/form-data" action="<?= base_url('admin_panel/data_bank/add/proses') ?>" onsubmit="DisableButton()">
						<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
						<div class="form-group">
							<label class="control-label">Kode Bank</label>
							<div>
								<input name="v_BankCode" class="form-control" type="text" maxlength="16" value="<?= set_value('v_BankCode') ?>">
							</div>
							<?= '<span class="text-danger">' . form_error('v_BankCode') . '</span>' ?>
						</div>
						<div class="form-group">
							<label class="control-label">Nama Bank <span class="text-danger">*</span></label>
							<div>
								<input name="v_BankName" class="form-control" type="text" maxlength="32" required value="<?= set_value('v_BankName') ?>">
							</div>
							<?= '<span class="text-danger">' . form_error('v_BankName') . '</span>' ?>
						</div>
						<div class="form-group">
							<label class="control-label">Nama KCP <span class="text-danger">*</span></label>
							<div>
								<input name="v_BankOName" class="form-control" type="text" maxlength="64" required value="<?= set_value('v_BankOName') ?>">
							</div>
							<?= '<span class="text-danger">' . form_error('v_BankOName') . '</span>' ?>
						</div>
						<div class="form-group">
							<label class="control-label">Nama Pemilik <span class="text-danger">*</span></label>
							<div>
								<input name="v_BankUName" class="form-control" type="text" maxlength="64" required value="<?= set_value('v_BankUName') ?>">
							</div>
							<?= '<span class="text-danger">' . form_error('v_BankUName') . '</span>' ?>
						</div>
						<div class="form-group">
							<label class="control-label">Nomor Rekening <span class="text-danger">*</span></label>
							<div>
								<input name="v_BankNumber" class="form-control" type="text" maxlength="16" required value="<?= set_value('v_BankNumber') ?>">
							</div>
							<?= '<span class="text-danger">' . form_error('v_BankNumber') . '</span>' ?>
						</div>
						<div class="form-group">
							<label class="control-label">URL Mobile/Internet Banking</label>
							<div>
								<input name="v_BankUrl" class="form-control" type="text" value="<?= set_value('v_BankUrl') ?>">
							</div>
							<?= '<span class="text-danger">' . form_error('v_BankUrl') . '</span>' ?>
						</div>
						<div class="form-group">
							<label class="control-label">Logo Bank</label>
							<div>
								<input name="v_BankLogo" class="form-control" type="file" accept=".png, .jpg, .jpeg">
							</div>
							<?= '<span class="text-danger">' . form_error('v_BankLogo') . '</span>' ?>
						</div>
						<div class="space-10"></div>
						<div class="form-group">
							<label for="v_BankStatus" class="control-label">Status Bank</label>
							<div>
								<div class="radio">
									<label>
										<input type="radio" class="ace" name="v_BankStatus" id="v_BankStatus" value="Aktif" checked>
										<span class="lbl">Aktif</span>
									</label>
								</div>
								<div class="radio">
									<label>
										<input type="radio" class="ace" name="v_BankStatus" id="v_BankStatus" value="Non-Aktif">
										<span class="lbl">Non-Aktif</span>
									</label>
								</div>
							</div>
							<?= '<span class="text-danger">' . form_error('v_BankStatus') . '</span>' ?>
						</div>
						<div class="space-20"></div>
						<div class="form-group">
							<button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Tambah Data Bank</button>
							<button class="btn btn-sm btn-default" data-dismiss="modal"><i class="ace-icon fa fa-times bigger-110"></i> Batalkan</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
<?php endif ?>
<?php $this->load->view('Admin/includes/footer') ?>
<script>
	function DisableButton() {
		var button = document.getElementById('button-proses');
		button.disabled = true;
		button.innerText = 'Menyimpan Data Bank';
	}
</script>
</body>

</html>
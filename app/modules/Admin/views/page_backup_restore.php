<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
	<div id="sidebar" class="sidebar responsive ace-save-state">
		<?php $this->load->view('Admin/includes/nav_backup_restore') ?>
		<div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
			<i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
		</div>
	</div>
	<div class="main-content">
		<div class="main-content-inner">
			<div class="breadcrumbs ace-save-state" id="breadcrumbs">
				<ul class="breadcrumb">
					<li>
						<i class="ace-icon fa fa-cloud-download blue"></i>
						Backup dan Restore
					</li>
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<div class="row">
					<div class="col-xs-12">
						<div class="tab-content col-md-6">
							<h4 class="header blue bolder"><i class="fa fa-cloud-download"></i> Backup dan Restore Database</h4>
							<form method="POST" action="<?= base_url('admin_panel/backup_restore/download') ?>">
								<input type="hidden" name="backup_token" value="<?= bin2hex(random_bytes(16)) ?>">
								<div class="form-group">
									<p>Backup Database Tanggal : <?= date('Y-m-d') ?></p>
									<button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-download bigger-110"></i> Download Database Sistem</button>
								</div>
							</form>
							<hr>
							<form enctype="multipart/form-data" method="POST" action="<?= base_url('admin_panel/backup_restore/upload') ?>">
								<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
								<input type="hidden" name="restore_token" value="<?= bin2hex(random_bytes(16)) ?>">
								<div class="form-group">
									<label class="control-label">Pilih File Restore <span class="text-danger">*</span></label>
									<div>
										<input name="fileRestore" class="form-control" type="file" accept=".sql" required>
									</div>
									<?= '<span class="text-danger">' . form_error('fileRestore') . '</span>' ?>
								</div>
								<div class="form-group">
									<label class="control-label">Konfirmasi Password <span class="text-danger">*</span></label>
									<div>
										<input name="v_Password" class="form-control" type="password" required>
									</div>
									<?= '<span class="text-danger">' . form_error('v_Password') . '</span>' ?>
								</div>
								<div class="space-18"></div>
								<div class="alert alert-info f-1">
									<i class="ace-icon fa fa-exclamation-circle bigger-110"></i> Apabila proses restore database sistem gagal, maka disarankan untuk melakukan restore secara manual melalui aplikasi seperti phpMyAdmin.
								</div>
								<div class="form-group">
									<button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-upload bigger-110"></i> Upload File Restore</button>
								</div>
							<form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
</body>

</html>
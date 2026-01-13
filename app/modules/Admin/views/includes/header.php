<!DOCTYPE html>
<html lang="en">

<head>
	<title><?= $PageTitle ?></title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
	<link rel="icon" href="<?= base_url('assets/images/' . $appData['appLogo']) ?>">
	<link rel="stylesheet" href="<?= base_url('assets/admin/ace-master/css/bootstrap2.min.css') ?>" />
	<link rel="stylesheet" href="<?= base_url('assets/admin/ace-master/font-awesome/4.5.0/css/font-awesome.min.css') ?>" />
	<link rel="stylesheet" href="<?= base_url('assets/admin/ace-master/css/fonts.googleapis.com.css') ?>" />
	<link rel="stylesheet" href="<?= base_url('assets/admin/ace-master/css/ace.min.css') ?>" class="ace-main-stylesheet" id="main-ace-style" />
	<link rel="stylesheet" href="<?= base_url('assets/admin/ace-master/css/ace-skins.min.css') ?>" />
	<link rel="stylesheet" href="<?= base_url('assets/admin/ace-master/css/ace-rtl.min.css') ?>" />
	<link rel="stylesheet" href="<?= base_url('assets/admin/ace-master/css/colorbox.min.css') ?>" />
	<link rel="stylesheet" href="<?= base_url('assets/admin/vendor/jquery-confirm/css/jquery-confirm.min.css') ?>">
	<link rel="stylesheet" href="<?= base_url('assets/admin/ace-master/css/bootstrap-datepicker3.min.css') ?>" />
	<link rel="stylesheet" href="<?= base_url('assets/admin/ace-master/css/daterangepicker.min.css') ?>" />
</head>

<body class="no-skin">
	<?php if ($userRole == 'Administrator') : ?>

		<?php if ($Maintenance == 1) : ?>
			<div class="alert alert-info f-1 center" style="margin-bottom: 0">
				<p><i class="fa fa-warning bigger-110"></i> Mode Pemeliharaan Sistem Aktif</p>
				<p>Hanya akun <strong>Admin Sistem</strong> yang diperbolehkan mengakses aplikasi dalam mode ini.</p>
			</div>
		<?php endif ?>
	<?php endif ?>
	<noscript>
		<div class="alert alert-danger f-1 center" style="margin-bottom: 0"><i class="fa fa-warning bigger-110"></i> Aplikasi ini tidak akan berjalan baik tanpa Javascript, silahkan aktifkan Javascript dan muat ulang halaman !</div>
	</noscript>
	<div id="navbar" class="navbar navbar-default ace-save-state">
		<div class="navbar-container ace-save-state" id="navbar-container">
			<button type="button" class="navbar-toggle menu-toggler pull-left" id="menu-toggler" data-target="#sidebar">
				<span class="sr-only">Toggle sidebar</span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
			</button>
			<div class="navbar-header pull-left">
				<a href="<?= base_url('admin_panel/beranda') ?>" class="navbar-brand" style="font-size: 1em">
					<img align="left" class="mr-05" width="40" height="40" src="<?= base_url('assets/images/' . $appData['schLogo']) ?>">
					<?= $appData['schName'] ?>
					<br />
					<?= $appData['appTitle'] ?>
				</a>
			</div>
			<div class="navbar-buttons navbar-header pull-right" role="navigation">
				<ul class="nav ace-nav">
					<?php if ($userRole == 'Administrator' or $userRole == 'Super-Admin') : ?>
						<li class="light-blue dropdown-modal">
							<a data-toggle="dropdown" class="dropdown-toggle" href="#">
								<i class="ace-icon fa fa-bell"></i>
								<?php if ($countData['Unpaids'] != '99+' or $countData['Pendings'] != '99+') : ?>
									<span class="badge badge-important"><?= $countData['Unpaids'] + $countData['Pendings'] ?></span>
								<?php else : ?>
									<span class="badge badge-important">99+</span>
								<?php endif ?>
							</a>
							<ul class="dropdown-menu-right dropdown-navbar navbar-red dropdown-menu dropdown-caret dropdown-close">
								<li class="dropdown-header">
									<i class="ace-icon fa fa-credit-card green"></i>
									Pembayaran Online
								</li>
								<li class="dropdown-content">
									<ul class="dropdown-menu dropdown-navbar navbar-pink">
										<li>
											<a href="<?= base_url('admin_panel/pembayaran/online/unpaid') ?>">
												<div class="clearfix">
													<span class="pull-left">
														Menunggu Pembayaran
													</span>
													<span class="pull-right badge badge-danger"><?= $countData['Unpaids'] ?></span>
												</div>
											</a>
										</li>
										<li>
											<a href="<?= base_url('admin_panel/pembayaran/online/pending') ?>">
												<div class="clearfix">
													<span class="pull-left">
														Menunggu Konfirmasi
													</span>
													<span class="pull-right badge badge-primary"><?= $countData['Pendings'] ?></span>
												</div>
											</a>
										</li>
									</ul>
								</li>
							</ul>
						</li>
					<?php endif ?>
					<li class="light-blue dropdown-modal">
						<a data-toggle="dropdown" href="#" class="dropdown-toggle">
							<img class="nav-user-photo" src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('admin_media_files') . 'images/') . '&show=' . view($userPicture)) ?>" alt="Foto Profil" style="width: auto; min-width: 45px; max-width: 52px; height: 42px">
							<i class="ace-icon fa fa-caret-down"></i>
						</a>
						<ul class="user-menu dropdown-menu-right dropdown-menu dropdown-yellow dropdown-caret dropdown-close">
							<li>
								<a href="<?= base_url('admin_panel/profil') ?>">
									<i class="ace-icon fa fa-user blue"></i>
									Profil Akun
								</a>
							</li>
							<li>
								<a href="<?= base_url('admin_panel/profil/password') ?>">
									<i class="ace-icon fa fa-key orange"></i>
									Kata Sandi Login
								</a>
							</li>
							<li>
								<a href="<?= base_url('admin_panel/logout') ?>">
									<i class="ace-icon fa fa-power-off red"></i>
									Logout
								</a>
							</li>
							<li class="divider"></li>
							<li class="center">
								<a>
									<small>SITRANS</small>
								</a>
							</li>
						</ul>
					</li>
				</ul>
			</div>
		</div>
	</div>
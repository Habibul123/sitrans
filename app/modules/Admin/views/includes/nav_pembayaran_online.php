<ul class="nav nav-list">
	<li>
		<a href="<?= base_url('admin_panel/beranda') ?>">
			<i class="menu-icon fa fa-home blue"></i>
			<span class="menu-text"> Halaman Utama</span>
		</a>
		<b class="arrow"></b>
	</li>
	<?php if ($this->session->userdata('userRole') != 'Admin') : ?>
	<li>
		<a href="<?= base_url('admin_panel/pembayaran/tunai') ?>">
			<i class="menu-icon fa fa-money green"></i>
			<span class="menu-text"> Pembayaran Tunai</span>
		</a>
		<b class="arrow"></b>
	</li>
	<li class="active highlight open">
		<a href="#" class="dropdown-toggle">
			<i class="menu-icon fa fa-credit-card green"></i>
			<span class="menu-text"> Pembayaran Online</span>
			<b class="arrow fa fa-angle-down"></b>
		</a>
		<b class="arrow"></b>
		<ul class="submenu">
			<li<?php if ($Status == 'unpaid') { echo ' class="active"'; } ?>>
				<a href="<?= base_url('admin_panel/pembayaran/online/unpaid') ?>">
					<i class="menu-icon fa fa-caret-right"></i>
					Menunggu Pembayaran
				</a>
				<b class="arrow"></b>
			</li>
			<li<?php if ($Status == 'pending') { echo ' class="active"'; } ?>>
				<a href="<?= base_url('admin_panel/pembayaran/online/pending') ?>">
				<i class="menu-icon fa fa-caret-right"></i>
					Menunggu Konfirmasi
				</a>
				<b class="arrow"></b>
			</li>
			<li<?php if ($Status == 'cancel') { echo ' class="active"'; } ?>>
				<a href="<?= base_url('admin_panel/pembayaran/online/cancel') ?>">
					<i class="menu-icon fa fa-caret-right"></i>
					Dibatalkan
				</a>
				<b class="arrow"></b>
			</li>
		</ul>
	</li>
	<li>
		<a href="<?= base_url('admin_panel/data_transaksi') ?>">
			<i class="menu-icon fa fa-dollar orange"></i>
			<span class="menu-text"> Riwayat Transaksi</span>
		</a>
		<b class="arrow"></b>
	</li>
	<li>
		<a href="<?= base_url('admin_panel/data_pembayaran') ?>">
			<i class="menu-icon fa fa-file orange"></i>
			<span class="menu-text"> Detail Pembayaran</span>
		</a>
		<b class="arrow"></b>
	</li>
	<li>
		<a href="<?= base_url('admin_panel/data_tagihan') ?>">
			<i class="menu-icon fa fa-tag red"></i>
			<span class="menu-text"> Tagihan</span>
		</a>
		<b class="arrow"></b>
	</li>
	<?php endif ?>
	<li>
		<a href="#" class="dropdown-toggle">
			<i class="menu-icon fa fa-folder red"></i>
			<span class="menu-text"> Master Data</span>
			<b class="arrow fa fa-angle-down"></b>
		</a>
		<b class="arrow"></b>
		<ul class="submenu">
			<?php if ($this->session->userdata('userRole') != 'Super-Admin') : ?>
			<li>
				<a href="<?= base_url('admin_panel/data_siswa') ?>">
					<i class="menu-icon fa fa-caret-right"></i>
					Data Siswa
				</a>
				<b class="arrow"></b>
			</li>
			<li>
				<a href="<?= base_url('admin_panel/data_pengguna') ?>">
					<i class="menu-icon fa fa-caret-right"></i>
					Data Pengguna
				</a>
				<b class="arrow"></b>
			</li>
			<li>
				<a href="<?= base_url('admin_panel/data_kelas') ?>">
					<i class="menu-icon fa fa-caret-right"></i>
					Data Kelas
				</a>
				<b class="arrow"></b>
			</li>
			<?php endif ?>
			<?php if ($this->session->userdata('userRole') != 'Admin') : ?>
			<li>
				<a href="<?= base_url('admin_panel/label_tagihan') ?>">
					<i class="menu-icon fa fa-caret-right"></i>
					Label Tagihan
				</a>
				<b class="arrow"></b>
			</li>
			<?php endif ?>
		</ul>
	</li>
	<?php if ($this->session->userdata('userRole') != 'Admin') : ?>
	<li>
		<a href="<?= base_url('admin_panel/data_bank') ?>">
			<i class="menu-icon fa fa-bank red"></i>
			<span class="menu-text"> Bank Pembayaran</span>
		</a>
		<b class="arrow"></b>
	</li>
	<li>
		<a href="<?= base_url('admin_panel/laporan') ?>">
			<i class="menu-icon fa fa-print blue"></i>
			<span class="menu-text"> Cetak Laporan</span>
		</a>
		<b class="arrow"></b>
	</li>
	<?php endif ?>
	<div class="space-10"></div>
	<li>
		<a href="<?= base_url('admin_panel/profil') ?>">
			<i class="menu-icon fa fa-user blue"></i>
			<span class="menu-text"> Profil Akun</span>
		</a>
		<b class="arrow"></b>
	</li>
	<li>
		<a href="<?= base_url('admin_panel/profil/password') ?>">
			<i class="menu-icon fa fa-key blue"></i>
			<span class="menu-text"> Kata Sandi Login</span>
		</a>
		<b class="arrow"></b>
	</li>
	<?php if ($this->session->userdata('userRole') == 'Administrator') : ?>
		<div class="space-10"></div>
		<li>
			<a href="<?= base_url('admin_panel/data_admin') ?>">
				<i class="menu-icon fa fa-group red"></i>
				<span class="menu-text"> Data Admin</span>
			</a>
			<b class="arrow"></b>
		</li>
		<li>
			<a href="#" class="dropdown-toggle">
				<i class="menu-icon fa fa-cog orange"></i>
				<span class="menu-text"> Sistem Umum</span>
				<b class="arrow fa fa-angle-down"></b>
			</a>
			<b class="arrow"></b>
			<ul class="submenu">
				<li>
					<a href="<?= base_url('admin_panel/pengaturan/aplikasi') ?>">
						<i class="menu-icon fa fa-caret-right"></i>
						Pengaturan Aplikasi
					</a>
					<b class="arrow"></b>
				</li>
				<li>
					<a href="<?= base_url('admin_panel/pengaturan/sistem') ?>">
						<i class="menu-icon fa fa-caret-right"></i>
						Pengaturan Sistem
					</a>
					<b class="arrow"></b>
				</li>
				<li>
					<a href="<?= base_url('admin_panel/pengaturan/sekolah') ?>">
						<i class="menu-icon fa fa-caret-right"></i>
						Detail Sekolah
					</a>
					<b class="arrow"></b>
				</li>
				<li>
					<a href="<?= base_url('admin_panel/pengaturan/perawatan') ?>">
						<i class="menu-icon fa fa-caret-right"></i>
						Mode Pemeliharaan
					</a>
					<b class="arrow"></b>
				</li>
			</ul>
		</li>
		<li>
			<a href="<?= base_url('admin_panel/backup_restore') ?>">
				<i class="menu-icon fa fa-cloud-download blue"></i>
				<span class="menu-text"> Backup dan Restore</span>
			</a>
			<b class="arrow"></b>
		</li>
		<li>
			<a href="<?= base_url('admin_panel/log_sistem') ?>">
				<i class="menu-icon fa fa-history blue"></i>
				<span class="menu-text"> Log Sistem</span>
			</a>
			<b class="arrow"></b>
		</li>
	<?php endif ?>
</ul>
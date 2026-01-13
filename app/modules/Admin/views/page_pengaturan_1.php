<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
    <div id="sidebar" class="sidebar responsive ace-save-state">
        <?php $this->load->view('Admin/includes/nav_sistem_umum') ?>
        <div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
            <i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
        </div>
    </div>
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-cog blue"></i>
                        Sistem Umum
                    </li>
                    <li>
                        Pengaturan
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="space-10"></div>
                        <div class="widget-box transparent">
                            <div class="widget-header widget-header-large">
                                <h3 class="widget-title grey lighter">Halaman Pengaturan</h3>
                            </div>
                        </div>
                        <div class="space-10"></div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="dd">
                                    <ol class="dd-list">
                                        <?php if ($this->session->userdata('userRole') == 'Administrator') : ?>
                                            <li class="dd-item" data-id="1">
                                                <a href="<?= base_url('admin_panel/pengaturan/aplikasi') ?>" style="text-decoration: none">
                                                    <div class="dd-handle">
                                                        Pengaturan Aplikasi
                                                        <i class="pull-right bigger-130 ace-icon fa fa-cog"></i>
                                                    </div>
                                                </a>
                                            </li>
                                            <li class="dd-item" data-id="1">
                                                <a href="<?= base_url('admin_panel/pengaturan/sistem') ?>" style="text-decoration: none">
                                                    <div class="dd-handle">
                                                        Pengaturan Sistem
                                                        <i class="pull-right bigger-130 ace-icon fa fa-cog"></i>
                                                    </div>
                                                </a>
                                            </li>
                                            <li class="dd-item" data-id="1">
                                                <a href="<?= base_url('admin_panel/pengaturan/sekolah') ?>" style="text-decoration: none">
                                                    <div class="dd-handle">
                                                        Detail Sekolah
                                                        <i class="pull-right bigger-130 ace-icon fa fa-cog"></i>
                                                    </div>
                                                </a>
                                            </li>
                                            <li class="dd-item" data-id="1">
                                                <a href="<?= base_url('admin_panel/pengaturan/perawatan') ?>" style="text-decoration: none">
                                                    <div class="dd-handle">
                                                        Mode Pemeliharaan
                                                        <i class="pull-right bigger-130 ace-icon fa fa-cog"></i>
                                                    </div>
                                                </a>
                                            </li>
                                        <?php endif ?>
                                    </ol>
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
</body>

</html>
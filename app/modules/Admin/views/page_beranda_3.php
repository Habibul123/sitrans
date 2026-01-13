<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
    <div id="sidebar" class="sidebar responsive ace-save-state">
        <?php $this->load->view('Admin/includes/nav_beranda') ?>
        <div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
            <i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
        </div>
    </div>
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon blue"></i>
                        Halaman Utama
                    </li>
                </ul>
            </div>
            <?php $this->load->view('Admin/includes/alert') ?>
            <div class="page-content">
                <div class="row">
                    <div class="col-xs-12 no-padding">
                        <div class="alert alert-info">
                            <h3>Selamat Datang!</h3>
                            <p>
                                Anda login sebagai akun <strong>Admin Wali Kelas</strong>
                            </p>
                            <p style="margin-top: 20px">
                                Login terakhir akun Anda pada <?= view($loginTime) ?>
                            </p>
                        </div>
                        <div class="widget-box transparent">
                            <div class="widget-main">
                                <div class="grid2 center mt-1 no-padding">
                                    <div style="margin-right: 1em">
                                        <i class="fa fa-group fa-5x blue"></i>
                                    </div>
                                    <div class="left" style="padding-top: 0.4em">
                                        JUMLAH SISWA
                                        <h5 class="bigger blue">
                                            <?= $StudentTotal ?>
                                        </h5>
                                    </div>
                                </div>
                                <div class="grid2 center mt-1 no-padding">
                                    <div style="margin-right: 1em">
                                        <i class="fa fa-group fa-5x blue"></i>
                                    </div>
                                    <div class="left" style="padding-top: 0.4em">
                                        JUMLAH PENGGUNA
                                        <h5 class="bigger blue">
                                            <?= $UserTotal ?>
                                        </h5>
                                    </div>
                                </div>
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
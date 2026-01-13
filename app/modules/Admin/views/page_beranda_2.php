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
                                Anda login sebagai akun <strong>Admin Keuangan</strong>
                            </p>
                            <p style="margin-top: 20px">
                                Login terakhir akun Anda pada <?= view($loginTime) ?>
                            </p>
                        </div>
                    </div>
                    <div class="col-xs-12 no-padding">
                        <div class="widget-box transparent">
                            <div class="widget-main">
                                <div class="grid2 center mt-1 no-padding">
                                    <div style="margin-right: 1em">
                                        <i class="fa fa-tag fa-5x red"></i>
                                    </div>
                                    <div style="padding-top: 0.4em">
                                        TOTAL PIUTANG
                                        <h5 class="bigger red">
                                            Rp. <?= number_format($UnpaidBill) ?>
                                        </h5>
                                    </div>
                                </div>
                                <div class="grid2 center mt-1 no-padding" style="border: none;">
                                    <div style="margin-right: 1em">
                                        <i class="fa fa-money fa-5x green"></i>
                                    </div>
                                    <div style="padding-top: 0.4em">
                                        TOTAL PEMBAYARAN
                                        <h5 class="bigger green">
                                            Rp. <?= number_format($PaidPayment) ?>
                                        </h5>
                                    </div>
                                </div>
                                <div class="grid2 center mt-1 no-padding" style="border: none;">
                                    <div class="space-18"></div>
                                    <div style="margin-right: 1em">
                                        <i class="fa fa-shopping-cart fa-5x orange"></i>
                                    </div>
                                    <div class="left" style="padding-top: 0.4em">
                                        TOTAL TRANSAKSI
                                        <h5 class="bigger orange">
                                            Rp. <?= number_format($TransTotal) ?>
                                        </h5>
                                    </div>
                                </div>
                                <div class="grid2 center mt-1 no-padding" style="border: none;">
                                    <div class="space-18"></div>
                                    <div style="margin-right: 1em">
                                        <i class="fa fa-group fa-5x blue"></i>
                                    </div>
                                    <div class="left" style="padding-top: 0.4em">
                                        JUMLAH SISWA
                                        <h5 class="bigger blue">
                                            <?= number_format($StudentTotal) ?>
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12 col-md-12" style="margin-top: 5em">
                        <div id="Grafik"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<?php $this->load->view('Admin/includes/income') ?>
</body>

</html>
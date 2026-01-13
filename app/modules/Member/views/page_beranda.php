<?php $this->load->view('Member/includes/header') ?>
<?php $this->load->view('Member/includes/nav/beranda') ?>
<div class="content-padder uk-margin-small-bottom uk-animation-fade" data-uk-height-viewport="expand: true">
    <div class="uk-container uk-container-expand">
        <div class="uk-section-small uk-section-default header">
            <div class="uk-container uk-container-large">
                <h1><span class="ion-speedometer"></span> Beranda</h1>
                <p class="uk-text-lighter">
                    Selamat Datang Kembali, <?= view($userFullName) ?>
                </p>
            </div>
        </div>
        <div class="uk-grid uk-grid-small" data-uk-grid>
            <div class="uk-width-4-4@s uk-width-2-4@m uk-width-2-4@l">
                <div class="uk-grid uk-margin-medium-top" data-uk-grid>
                    <?php if ($unpaidBill != 0) : ?>
                        <div class="uk-width-1-2@s">
                            <div class="uk-card uk-card-default uk-text-small">
                                <div class="uk-card-body">
                                    <p class="uk-label uk-label-danger uk-margin-remove">
                                        Total Tunggakan
                                    </p>
                                    <p>
                                        <span class="uk-text-large">Rp. <?= number_format($unpaidBill) ?></span>
                                        <br />
                                        <br />
                                        <span class="text-muted">(<?= terbilang($unpaidBill) ?>)</span>
                                    </p>
                                    <p>
                                        <a href="<?= base_url('tagihan?status=unpaid') ?>" class="uk-link-reset" title="Lihat Detail Pembayaran">
                                            <button type="button" class="uk-button uk-button-small">Lihat Detail</button>
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endif ?>
                    <?php if ($paidBill != 0) : ?>
                        <div class="uk-width-1-2@s">
                            <div class="uk-card uk-card-default uk-text-small">
                                <div class="uk-card-body">
                                    <p class="uk-label uk-label-success uk-margin-remove">
                                        Total Tagihan Dibayar
                                    </p>
                                    <p>
                                        <span class="uk-text-large">Rp. <?= number_format($paidBill) ?></span>
                                        <br />
                                        <br />
                                        <span class="text-muted">(<?= terbilang($paidBill) ?>)</span>
                                    </p>
                                    <p>
                                        <a href="<?= base_url('tagihan?status=paid') ?>" class="uk-link-reset" title="Lihat Detail Pembayaran">
                                            <button type="button" class="uk-button uk-button-small">Lihat Detail</button>
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endif ?>
                </div>
                <div class="uk-grid uk-margin-medium-top" data-uk-grid>
                    <div class="uk-width-1-1@s">
                        <div class="uk-card uk-card-default uk-text-small">
                            <div class="uk-card-body">
                                <p class="uk-label uk-label-primary uk-margin-remove">
                                    Pembayaran Terakhir Anda
                                </p>
                                <?php if ($lastPayment->num_rows() == 1) : ?>
                                    <?php foreach ($lastPayment->result() as $value) : ?>
                                        <table class="uk-table uk-table-small uk-table-striped">
                                            <tr>
                                                <td>Nomor Invoice</td>
                                                <td>: #<?= view($value->nomor_invoice) ?></td>
                                            </tr>
                                            <tr>
                                                <td>Total Pembayaran</td>
                                                <td>: Rp. <?= number_format($value->total_pembayaran) ?></td>
                                            </tr>
                                            <tr>
                                                <td>Waktu Pembayaran</td>
                                                <td>: <?= view($value->waktu_pembayaran) ?></td>
                                            </tr>
                                        </table>
                                        <p>
                                            <a href="<?= base_url("invoice/$value->nomor_invoice/detail") ?>" class="uk-link-reset" title="Lihat Detail Pembayaran">
                                                <button type="button" class="uk-button uk-button-small">Lihat Detail</button>
                                            </a>
                                        </p>
                                    <?php endforeach ?>
                                <?php else : ?>
                                    <p>Data Tidak Tersedia</p>
                                <?php endif ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('Member/includes/footer') ?>
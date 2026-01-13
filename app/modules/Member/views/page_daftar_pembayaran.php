<?php $this->load->view('Member/includes/header') ?>
<?php $this->load->view('Member/includes/nav/invoice') ?>
<div class="content-padder uk-margin-small-bottom uk-animation-fade" data-uk-height-viewport="expand: true">
    <div class="uk-container uk-container-expand">
        <hr>
        <div class="uk-grid uk-grid-small" data-uk-grid>
            <div class="uk-width-2-4@l">
                <div class="uk-width-2-4@l">
                    <ul uk-tab>
                        <li><a href="#">Invoice Pembayaran</a></li>
                    </ul>
                    <ul class="uk-switcher uk-margin">
                        <li>
                            <?php if ($paymenData->num_rows()) : ?>
                                <div class="uk-margin-small">
                                    <p class="uk-label uk-label-primary">Total Invoice : <?= $paymenData->num_rows() ?></p>
                                </div>
                            <?php endif ?>
                            <div class="uk-grid uk-grid-small" data-uk-grid>
                                <div class="uk-width-2-4@l">
                                    <div class="uk-child-width-1-2@s uk-child-width-1-3@m uk-grid-small uk-grid-match" uk-grid>
                                        <?php if ($paymenData->num_rows() >= 1) : ?>
                                            <?php foreach ($paymenData->result() as $Payment) : ?>
                                                <div>
                                                    <div class="uk-card uk-card-small uk-card-default uk-card-body uk-card-hover uk-animation-slide-left-medium">
                                                        <h5 class="uk-text-light uk-text-uppercase">Invoice #<?= view($Payment->nomor_invoice) ?></h5>
                                                        <hr style="margin-bottom: 10px">
                                                        <?php if ($Payment->status === 'Lunas') : ?>
                                                            <span class="uk-label uk-label-success">Pembayaran <?= $Payment->status ?></span>
                                                        <?php elseif ($Payment->status === 'Menunggu Pembayaran') : ?>
                                                            <span class="uk-label uk-label-danger"><?= $Payment->status ?></span>
                                                        <?php elseif ($Payment->status === 'Menunggu Konfirmasi') : ?>
                                                            <span class="uk-label uk-label-primary"><?= $Payment->status ?></span>
                                                        <?php elseif ($Payment->status === 'Dibatalkan') : ?>
                                                            <span class="uk-label uk-label-warning"><?= $Payment->status ?></span>
                                                        <?php else : ?>
                                                            <span class="uk-label uk-label-warning"><?= $Payment->status ?></span>
                                                        <?php endif ?>
                                                        <div class="uk-margin-small uk-text-small">
                                                            <table class="uk-table uk-table-small" style="border: 1px solid rgba(0,0,0,.08)">
                                                                <tbody>
                                                                    <tr>
                                                                        <td>Nama Siswa</td>
                                                                        <td><?= view($Payment->nama_siswa) ?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Jumlah</td>
                                                                        <td>Rp. <?= number_format($Payment->total_pembayaran) ?></td>
                                                                    </tr>
                                                                    <?php if ($Payment->sistem_pembayaran == 's_pay') : ?>
                                                                        <tr>
                                                                            <td>Pembayaran Tagihan</td>
                                                                            <td><?= substr($Payment->pembayaran_tagihan, 3) ?></td>
                                                                        </tr>
                                                                    <?php else : ?>
                                                                        <tr>
                                                                            <td>Pembayaran Tagihan</td>
                                                                            <td>Ganda</td>
                                                                        </tr>
                                                                    <?php endif ?>
                                                                    <tr>
                                                                        <td>Tanggal Invoice</td>
                                                                        <td><?= date('d ', strtotime($Payment->waktu_terbit_invoice)) . dateind(date('m', strtotime($Payment->waktu_terbit_invoice))) . date(' Y', strtotime($Payment->waktu_terbit_invoice)) ?></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                            <p>
                                                                <a href="<?= base_url('invoice/' . view($Payment->nomor_invoice) . '/detail') ?>" class="uk-link-reset" title="Lihat Detail Pembayaran"><button type="button" class="uk-button uk-button-small">Lihat Detail</button></a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach ?>
                                        <?php else : ?>
                                            <div>
                                                <div class="uk-card uk-card-small uk-card-default uk-card-body uk-card-hover uk-animation-slide-left-medium">
                                                    <h5 class="uk-text-light uk-text-uppercase">Invoice Pembayaran</h5>
                                                    <hr style="margin-bottom: 10px">
                                                    <span class="uk-label uk-label-warning">Tidak Ada Data Pembayaran</span>
                                                </div>
                                            </div>
                                        <?php endif ?>
                                    </div>
                                </div>
                                <?php if ($paymenData->num_rows() > 12) : ?>
                                    <div class="uk-margin-medium-top">
                                        <a href="#" title="Kembali ke atas" uk-totop uk-scroll></a>
                                    </div>
                                <?php endif ?>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <?php $this->load->view('Member/includes/footer') ?>
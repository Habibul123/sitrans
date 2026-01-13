<?php $this->load->view('Member/includes/header') ?>
<?php $this->load->view('Member/includes/nav/tagihan') ?>
<div class="content-padder uk-margin-small-bottom uk-animation-fade" data-uk-height-viewport="expand: true">
    <div class="uk-container uk-container-expand">
        <hr>
        <div class="uk-grid uk-grid-small uk-margin-medium-bottom" data-uk-grid>
            <div class="uk-width-2-4@l">
                <ul uk-tab>
                    <li <?php if ($billStatus == 'unpaid') {
                            echo 'class="uk-active"';
                        } ?>><a href="#">Tagihan Belum Lunas</a></li>
                    <li <?php if ($billStatus == 'paid') {
                            echo 'class="uk-active"';
                        } ?>><a href="#">Tagihan Lunas</a></li>
                </ul>
                <ul class="uk-switcher uk-margin">
                    <li>
                        <?php if ($billunpadData->num_rows() >= 1) : ?>
                            <div>
                                <p class="uk-label uk-label-primary">Tagihan Belum Lunas : <?= $billunpadData->num_rows() ?></p>
                            </div>
                        <?php endif ?>
                        <?php if ($allowPay == 1 and $billunpadData->num_rows() > 1) : ?>
                            <div class="uk-margin-small-bottom">
                                <a href="<?= base_url('tagihan/ganda') ?>" class="uk-button uk-buttom-medium uk-button-default"><span class="uk-margin-small-right uk-icon" data-uk-icon="icon: copy"></span> Bayar Tagihan Ganda</a>
                            </div>
                        <?php endif ?>
                        <div class="uk-grid uk-grid-small" data-uk-grid>
                            <div class="uk-width-2-4@l">
                                <div class="uk-child-width-1-3@m uk-grid-small uk-grid-match" uk-grid>
                                    <?php if ($billunpadData->num_rows() >= 1) : ?>
                                        <?php foreach ($billunpadData->result() as $UnpaidBill) : ?>
                                            <div>
                                                <div class="uk-card uk-card-small uk-card-default uk-card-body uk-card-hover uk-animation-slide-left-medium">
                                                    <h5 class="uk-text-light uk-text-uppercase"><?= view($UnpaidBill->bulan . ' ' . $UnpaidBill->tahun) ?></h5>
                                                    <hr style="margin-bottom: 10px">
                                                    <span class="uk-label uk-label-warning"><?= view($UnpaidBill->status_tagihan) ?></span>
                                                    <div class="uk-margin-small uk-text-small">
                                                        <table class="uk-table uk-table-small" style="border: 1px solid rgba(0,0,0,.08)">
                                                            <tbody>
                                                                <tr>
                                                                    <td>Nama Siswa</td>
                                                                    <td><?= view($UnpaidBill->nama_siswa) ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Periode Tagihan</td>
                                                                    <td><?= view($UnpaidBill->periode) ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Total Tagihan</td>
                                                                    <td class="uk-text-danger">Rp. <?= number_format($UnpaidBill->total_biaya) ?></td>
                                                                </tr>
                                                                <?php if ($UnpaidBill->jumlah_dibayar != 0) : ?>
                                                                    <tr>
                                                                        <td>Jumlah Dibayar</td>
                                                                        <td class="uk-text-success">Rp. <?= number_format($UnpaidBill->jumlah_dibayar) ?></td>
                                                                    </tr>
                                                                <?php else : ?>
                                                                    <tr>
                                                                        <td>Jatuh Tempo</td>
                                                                        <td><?= date('d ', strtotime($UnpaidBill->jatuh_tempo)) . dateind(date('m', strtotime($UnpaidBill->jatuh_tempo))) . date(' Y', strtotime($UnpaidBill->jatuh_tempo)) ?></td>
                                                                    </tr>
                                                                <?php endif ?>
                                                            </tbody>
                                                        </table>
                                                        <p>
                                                            <a href="<?= base_url('tagihan/detail/' . encryptor('encrypt', $UnpaidBill->id_tagihan)) ?>" class="uk-link-reset" title="Lihat Detail Pembayaran"><button type="button" class="uk-button uk-button-small">Lihat Detail</button></a>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach ?>
                                    <?php else : ?>
                                        <div>
                                            <div class="uk-card uk-card-small uk-card-default uk-card-body uk-card-hover uk-animation-slide-left-medium">
                                                <h5 class="uk-text-light uk-text-uppercase">Tagihan Siswa</h5>
                                                <hr style="margin-bottom: 10px">
                                                <span class="uk-label uk-label-warning">Tidak ada tagihan mendatang</span>
                                            </div>
                                        </div>
                                    <?php endif ?>
                                </div>
                            </div>
                            <?php if ($billunpadData->num_rows() > 12) : ?>
                                <div class="uk-margin-medium-top">
                                    <a href="#" title="Kembali ke atas" uk-totop uk-scroll></a>
                                </div>
                            <?php endif ?>
                        </div>
                    </li>
                    <li>
                        <?php if ($billpaidData->num_rows() >= 1) : ?>
                            <div class="uk-margin-small">
                                <p class="uk-label uk-label-primary">Tagihan Lunas : <?= $billpaidData->num_rows() ?></p>
                            </div>
                        <?php endif ?>
                        <div class="uk-grid uk-grid-small" data-uk-grid>
                            <div class="uk-width-2-4@l">
                                <div class="uk-child-width-1-3@m uk-grid-small uk-grid-match" uk-grid>
                                    <?php if ($billpaidData->num_rows() >= 1) : ?>
                                        <?php foreach ($billpaidData->result() as $BillPaid) : ?>
                                            <div>
                                                <div class="uk-card uk-card-small uk-card-default uk-card-body uk-card-hover uk-animation-slide-left-medium">
                                                    <h5 class="uk-text-light uk-text-uppercase"><?= view($BillPaid->bulan . ' ' . $BillPaid->tahun) ?></h5>
                                                    <hr style="margin-bottom: 10px">
                                                    <span class="uk-label uk-label-success"><?= view($BillPaid->status_tagihan) ?></span>
                                                    <div class="uk-margin-small uk-text-small">
                                                        <table class="uk-table uk-table-small" style="border: 1px solid rgba(0,0,0,.08)">
                                                            <tbody>
                                                                <tr>
                                                                    <td>Nama Siswa</td>
                                                                    <td><?= view($BillPaid->nama_siswa) ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Periode Tagihan</td>
                                                                    <td><?= view($BillPaid->periode) ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Jumlah Dibayar</td>
                                                                    <td class="uk-text-success">Rp. <?= number_format($BillPaid->jumlah_dibayar) ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Kode Pembayaran</td>
                                                                    <td><?= view($BillPaid->kode_pembayaran) ?></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <p>
                                                            <a href="<?= base_url('tagihan/detail/' . encryptor('encrypt', $BillPaid->id_tagihan)) ?>" class="uk-link-reset" title="Lihat Detail Pembayaran"><button type="button" class="uk-button uk-button-small">Lihat Detail</button></a>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach ?>
                                    <?php else : ?>
                                        <div>
                                            <div class="uk-card uk-card-small uk-card-default uk-card-body uk-card-hover uk-animation-slide-left-medium">
                                                <h5 class="uk-text-light uk-text-uppercase">Tagihan Siswa</h5>
                                                <hr style="margin-bottom: 10px">
                                                <span class="uk-label uk-label-success">Tidak ada tagihan lunas</span>
                                            </div>
                                        </div>
                                    <?php endif ?>
                                </div>
                            </div>
                            <?php if ($billpaidData->num_rows() > 12) : ?>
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
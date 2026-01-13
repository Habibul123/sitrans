<?php $this->load->view('Member/includes/header') ?>
<?php $this->load->view('Member/includes/nav/invoice') ?>
<div class="content-padder uk-margin-small-bottom uk-animation-fade" data-uk-height-viewport="expand: true">
    <div class="uk-container uk-container-expand">
        <hr>
        <div class="uk-grid uk-grid-small" data-uk-grid>
            <div class="uk-width-2-4@l">
                <div class="uk-margin">
                    <a href="<?= base_url('invoice') ?>" class="uk-link-reset">
                        <button class="uk-button uk-button-small">
                            <span class="uk-icon" data-uk-icon="icon: chevron-left"></span> Kembali
                        </button>
                    </a>
                </div>
                <div class="uk-card uk-card-small uk-card-default uk-card-hover uk-animation-slide-left-medium">
                    <div class="uk-card-body uk-text-small">
                        <h4 class="uk-heading-line uk-text-center uk-text-uppercase"><span>Detail Invoice Pembayaran</span></h4>
                        <?php foreach ($paymenData->result() as $Payment) : ?>
                            <?php if ($PaymentStatus != 'Dibatalkan') : ?>
                                <div class="uk-margin-small-bottom">
                                    <button class="uk-button uk-button-medium uk-button-default" onclick="window.open('<?= base_url('invoice/' . view($Payment->nomor_invoice) . '/print') ?>')"><span class="uk-margin-small-right uk-icon" data-uk-icon="icon: print"></span> Cetak Invoice</button>
                                </div>
                            <?php endif ?>
                            <div class="uk-overflow-auto uk-margin-small-top">
                                <table class="uk-table uk-table-small uk-table-middle uk-table-divider uk-table-border" style="border: 1px solid rgba(0,0,0,.08)">
                                    <tbody>
                                        <tr>
                                            <td class="uk-background-muted" colspan="3">
                                                <h4 class="uk-text-uppercase uk-margin-small-bottom">Invoice #<?= view($Payment->nomor_invoice) ?></h4>
                                                <span class="uk-label uk-label-primary" style="font-size: 0.9em"><?= view($Payment->waktu_terbit_invoice) ?></span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="uk-width-1-3" style="padding-left: 1.5em;">Nomor Induk Siswa</td>
                                            <td colspan="2">: <?= view($Payment->nis) ?></td>
                                        </tr>
                                        <tr>
                                            <td style="padding-left: 1.5em;">Nama Lengkap Siswa</td>
                                            <td colspan="2">: <?= view($Payment->nama_siswa) ?></td>
                                        </tr>
                                        <tr>
                                            <td style="padding-left: 1.5em;">Nama Kelas</td>
                                            <td colspan="2">: <?= view($Payment->nama_kelas . ' ' . $Payment->jurusan) ?></td>
                                        </tr>
                                        <tr>
                                            <td style="padding-left: 1.5em;">Tahun Ajaran</td>
                                            <td colspan="2">: <?= view($Payment->tahun_ajaran) ?></td>
                                        </tr>
                                        <?php if ($billData->num_rows() >= 1) : ?>
                                            <?php foreach ($billData->result() as $Bill) : ?>
                                                <?php $BillStatus = $Bill->status_tagihan; $BillName = $Bill->bulan_tahun ?>
                                                <tr>
                                                    <td style="padding-left: 1.5em;">Pembayaran Tagihan</td>
                                                    <td colspan="2">: <?= view($Bill->bulan . ' ' . $Bill->tahun) ?> <a href="<?= base_url('tagihan/detail/' . encryptor('encrypt', $Bill->id_tagihan)) ?>" title="Lihat Detail Tagihan" target="_blank" uk-icon="icon: link"></a></td>
                                                </tr>
                                                <tr>
                                                    <td style="padding-left: 1.5em;">Periode Tagihan</td>
                                                    <td colspan="2">: <?= view($Bill->periode) ?></td>
                                                </tr>
                                                <?php if ($Bill->status_tagihan == 'Belum Lunas') : ?>
                                                    <tr>
                                                        <td style="padding-left: 1.5em;">Biaya Tagihan</td>
                                                        <td colspan="2">: Rp. <?= number_format($Bill->sisa_tagihan) ?></td>
                                                    </tr>
                                                <?php endif ?>
                                            <?php endforeach ?>
                                        <?php else : ?>
                                            <?php $BillStatus = NULL; ?>
                                        <?php endif ?>
                                            <tr>
                                            <td style="padding-left: 1.5em;">Total Biaya Admin</td>
                                            <td colspan="2">: Rp. <?= number_format($Payment->biaya_admin) ?></td>
                                        </tr>
                                        <tr>
                                            <td style="padding-left: 1.5em;">Total Pembayaran</td>
                                            <td>: Rp. <?= number_format($Payment->total_pembayaran) ?></h3>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding-left: 1.5em;">Status Pembayaran</td>
                                            <?php if ($PaymentStatus == 'Menunggu Pembayaran') { $Class = 'danger'; } elseif ($PaymentStatus == 'Menunggu Konfirmasi') { $Class = 'primary'; } elseif ($PaymentStatus == 'Lunas') { $Class = 'success'; } else { $Class = 'warning'; } ?>
                                            <td colspan="2">: <span class="uk-label uk-label-<?= $Class ?>"><?= view($PaymentStatus) ?></span></td>
                                        </tr>
                                        <?php if ($PaymentStatus == 'Lunas') : ?>
                                            <tr>
                                                <td style="padding-left: 1.5em;">Kode Pembayaran</td>
                                                <td colspan="2">: <?= view($Payment->kode_pembayaran) ?></td>
                                            </tr>
                                        <?php endif ?>
                                        <tr>
                                            <td style="padding-left: 1.5em;">Metode Pembayaran</td>
                                            <td colspan="2">:
                                                <?php if ($Payment->metode_pembayaran != NULL) : ?>
                                                    <?= view($Payment->metode_pembayaran) ?>
                                                <?php else : ?>
                                                    Non-Tunai
                                                <?php endif ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding-left: 1.5em;">Pilihan Pembayaran</td>
                                            <td colspan="2">:
                                                <?php if ($Payment->pilihan_pembayaran != NULL) : ?>
                                                    <?= view($Payment->pilihan_pembayaran) ?>
                                                <?php else : ?>
                                                    -
                                                <?php endif ?>
                                            </td>
                                        </tr>
                                        <?php if ($PaymentStatus == 'Lunas' or $PaymentStatus == 'Menunggu Konfirmasi') : ?>
                                            <tr>
                                                <td style="padding-left: 1.5em;">Waktu Pembayaran</td>
                                                <td colspan="2">:
                                                    <?php if ($Payment->waktu_pembayaran != NULL) : ?>
                                                        <?= view($Payment->waktu_pembayaran) ?>
                                                    <?php else : ?>
                                                        -
                                                    <?php endif ?>
                                                </td>
                                            </tr>
                                            <?php if ($Payment->bukti_pembayaran != NULL) : ?>
                                                <tr>
                                                    <td style="padding-left: 1.5em;">Bukti Pembayaran</td>
                                                    <td colspan="2"><a href="#modal-img" uk-toggle><img width="130" style="max-height: 140px; border: 1px solid #eee" class="uk-padding-small" src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('member_media_files') . 'images/payment/') . '&show=' . view($Payment->bukti_pembayaran)) ?>" alt="Bukti Pembayaran" /></a></td>
                                                </tr>
                                            <?php endif ?>
                                            <?php if ($Payment->catatan != NULL) : ?>
                                                <tr>
                                                    <td style="padding-left: 1.5em;">Catatan Tambahan</td>
                                                    <td colspan="2">: <?= view($Payment->catatan) ?></td>
                                                </tr>
                                            <?php endif ?>
                                        <?php endif ?>
                                        <?php if ($PaymentStatus == 'Dibatalkan') : ?>
                                            <tr>
                                                <td style="padding-left: 1.5em;">Waktu Pembatalan</td>
                                                <td colspan="2">:
                                                    <?php if ($Payment->waktu_pembatalan != NULL) : ?>
                                                        <?= view($Payment->waktu_pembatalan) ?>
                                                    <?php else : ?>
                                                        -
                                                    <?php endif ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-left: 1.5em;">Alasan Pembatalan</td>
                                                <td colspan="2">:
                                                    <?php if ($Payment->alasan_pembatalan != NULL) : ?>
                                                        <cite><?= view($Payment->alasan_pembatalan) ?></cite>
                                                    <?php else : ?>
                                                        -
                                                    <?php endif ?>
                                                </td>
                                            </tr>
                                        <?php endif ?>
                                        <?php if ($PaymentStatus == 'Lunas' or $PaymentStatus == 'Dibatalkan') : ?>
                                            <tr>
                                                <td style="padding-left: 1.5em;">Admin Pemroses</td>
                                                <td colspan="2">:
                                                    <?php if ($Payment->nama_staff != NULL) : ?>
                                                        <?= view($Payment->nama_staff) ?>
                                                    <?php else : ?>
                                                        -
                                                    <?php endif ?>
                                                </td>
                                            </tr>
                                        <?php endif ?>
                                        <tr>
                                            <td class="uk-background-muted" colspan="3"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <?php if ($allowPay == 1) : ?>
                                <?php if ($BillStatus == 'Belum Lunas') : ?>
                                    <?php if ($paymentAuto == 1 and !empty(config_item('midtrans.serverKey')) and !empty(config_item('midtrans.clientKey'))) : ?>
                                        <?php if ($PaymentStatus == 'Menunggu Pembayaran') : ?>
                                            <div class="uk-margin">
                                                <button class="uk-width-auto@s uk-width-1-3@m uk-button uk-button-small uk-button-primary" id="pay-button">Proses Pembayaran</button>
                                            </div>
                                        <?php endif ?>
                                    <?php else : ?>
                                        <?php if ($PaymentStatus == 'Menunggu Pembayaran' or $PaymentStatus == 'Menunggu Konfirmasi') : ?>
                                            <div class="uk-alert uk-alert-primary uk-text-small">
                                                Anda bisa menambahkan biaya kode unik invoice sebesar <strong>Rp. <?= number_format($InvoiceDigit) ?></strong> pada total pembayaran untuk mempercepat proses konfirmasi pembayaran secara manual.
                                            </div>
                                        <?php endif ?>
                                        <?php if ($PaymentStatus == 'Menunggu Pembayaran') : ?>
                                            <div class="uk-margin">
                                                <button class="uk-width-auto@s uk-width-1-3@m uk-button uk-button-small uk-button-primary" onclick="window.location.href='<?= base_url('invoice/' . view($Payment->nomor_invoice) . '/konfirmasi') ?>'">Konfirmasi Pembayaran</button>
                                            </div>
                                        <?php endif ?>
                                        <?php if ($PaymentStatus == 'Menunggu Pembayaran' or $PaymentStatus == 'Menunggu Konfirmasi' and $bankData->num_rows() >= 1) : ?>
                                            <?php $this->load->view('Member/includes/banks') ?>
                                        <?php endif ?>
                                        <?php if ($PaymentStatus == 'Menunggu Konfirmasi' or $PaymentStatus == 'Lunas') : ?>
                                            <div id="modal-img" class="uk-modal-full" uk-modal>
                                                <div class="uk-modal-dialog">
                                                    <button class="uk-modal-close-full uk-close-medium" type="button" uk-close></button>
                                                    <div class="uk-text-center uk-padding-medium" uk-height-viewport>
                                                        <img class="uk-margin-medium-top" src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('member_media_files') . 'images/payment/') . '&show=' . view($Payment->bukti_pembayaran)) ?>" alt="Bukti pembayaran" uk-img>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif ?>
                                    <?php endif ?>
                                <?php elseif ($BillStatus == 'Lunas' and $PaymentStatus == 'Menunggu Pembayaran') : ?>
                                    <div class="uk-alert uk-alert-danger uk-text-small">
                                        Tagihan <strong><?= $BillName ?></strong> sudah berstatus lunas, pembayaran untuk invoice ini tidak valid.
                                    </div>
                                <?php endif ?>
                            <?php endif ?>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('Member/includes/footer') ?>
<?php if ($allowPay == 1 and $paymentAuto == 1 and $SnapToken != NULL) : ?>
    <?php if ($BillStatus == 'Belum Lunas' and $PaymentStatus == 'Menunggu Pembayaran') : ?>
        <?php $this->load->view('Member/includes/midtrans') ?>
    <?php endif ?>
<?php endif ?>
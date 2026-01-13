<?php $this->load->view('Member/includes/header') ?>
<?php $this->load->view('Member/includes/nav/tagihan') ?>
<div class="content-padder uk-margin-small-bottom uk-animation-fade" data-uk-height-viewport="expand: true">
    <div class="uk-container uk-container-expand">
        <hr>
        <div class="uk-grid uk-grid-small" data-uk-grid>
            <div class="uk-width-2-4@l">
                <div class="uk-margin">
                    <a href="<?= base_url('tagihan') ?>" class="uk-link-reset">
                        <button class="uk-button uk-button-small">
                            <span class="uk-icon" data-uk-icon="icon: chevron-left"></span> Kembali
                        </button>
                    </a>
                </div>
                <div class="uk-card uk-card-small uk-card-default uk-card-hover uk-animation-slide-left-medium">
                    <div class="uk-card-body uk-text-small uk-padding-remove-small">
                        <h4 class="uk-heading-line uk-text-center uk-text-uppercase"><span>Detail Tagihan Siswa</span></h4>
                        <?php foreach ($billData->result() as $Bill) : ?>
                            <div class="uk-overflow-auto">
                                <table class="uk-table uk-table-small uk-table-middle uk-table-divider uk-table-border" style="border: 1px solid rgba(0,0,0,.08)">
                                    <tbody>
                                        <tr>
                                            <td class="uk-background-muted" colspan="4"></td>
                                        </tr>
                                        <tr>
                                            <td class="uk-width-1-4@s">Nomor Induk Siswa</td>
                                            <td colspan="3">: <?= view($Bill->nis) ?></td>
                                        </tr>
                                        <tr>
                                            <td>Nama Lengkap Siswa</td>
                                            <td colspan="3">: <?= view($Bill->nama_siswa) ?></td>
                                        </tr>
                                        <tr>
                                            <td>Nama Kelas</td>
                                            <td colspan="3">: <?= view($Bill->nama_kelas . ' ' . $Bill->jurusan) ?></td>
                                        </tr>
                                        <tr>
                                            <td>Tahun Ajaran</td>
                                            <td colspan="3">: <?= view($Bill->tahun_ajaran) ?></td>
                                        </tr>
                                        <tr>
                                            <td>Tagihan Bulan</td>
                                            <td colspan="3">: <?= view($Bill->bulan) ?> <?= view($Bill->tahun) ?></td>
                                        </tr>
                                        <tr>
                                            <td>Periode Tagihan</td>
                                            <td colspan="3">: <?= view($Bill->periode) ?></td>
                                        </tr>
                                        <tr>
                                            <td>Jatuh Tempo</td>
                                            <td colspan="3">: <?= date('d ', strtotime($Bill->jatuh_tempo)) . dateind(date('m', strtotime($Bill->jatuh_tempo))) . date(' Y', strtotime($Bill->jatuh_tempo)) ?></td>
                                        </tr>
                                        <tr>
                                            <td colspan="1"></td>
                                            <td class="uk-background-muted">#</td>
                                            <td class="uk-background-muted">Nama Tagihan</td>
                                            <td class="uk-background-muted">Biaya</td>
                                        </tr>
                                        <tr>
                                            <?php $Number = 1 ?>
                                            <td rowspan="10" style="vertical-align: middle">Rincian Tagihan</td>
                                            <td><?= $Number++ ?></td>
                                            <td><?= view($Bill->nama_tagihan_1) ?></td>
                                            <td><?= number_format($Bill->tagihan_1) ?></td>
                                            <?php for ($i = 2; $i <= 10; $i++) : ?>
                                                <?php $BillName = "nama_tagihan_" . $i; $BillCost = "tagihan_" . $i ?>
                                                <tr>
                                                    <?php if ($Bill->$BillCost != 0) : ?>
                                                        <td><?= $Number++ ?></td>
                                                        <td><?= view($Bill->$BillName) ?></td>
                                                        <td colspan="1"><?= number_format($Bill->$BillCost) ?></td>
                                                    <?php endif ?>
                                                </tr>
                                            <?php endfor ?>
                                        </tr>
                                        <tr>
                                            <td colspan="1"></td>
                                            <td class="uk-background-muted" colspan="2">Total Biaya</td>
                                            <td>: Rp. <?= number_format($Bill->total_biaya) ?></td>
                                        </tr>
                                        <?php if ($Bill->jumlah_dibayar != 0) : ?>
                                            <tr>
                                                <td>Jumlah Dibayar</td>
                                                <td class="uk-text-success" colspan="3">: Rp. <?= number_format($Bill->jumlah_dibayar) ?></td>
                                            </tr>
                                        <?php endif ?>
                                        <?php if ($Bill->sisa_tagihan > 0) : ?>
                                            <tr>
                                                <td>Sisa Tunggakan</td>
                                                <td colspan="3">: <span class="uk-text-danger">Rp. <?= number_format($Bill->sisa_tagihan) ?></span></td>
                                            </tr>
                                        <?php endif ?>
                                        <tr>
                                            <td>Status Pembayaran</td>
                                            <?php if ($Bill->status_tagihan == 'Belum Lunas') { $Class = 'danger'; } elseif ($Bill->status_tagihan == 'Lunas') { $Class = 'success'; } else { $Class = 'danger'; } ?>
                                            <td colspan="3">: <span class="uk-label uk-label-<?= $Class ?>"><?= view($Bill->status_tagihan) ?></span></td>
                                        </tr>
                                        <?php if ($Bill->status_tagihan == 'Lunas') : ?>
                                            <tr>
                                                <td>Kode Pembayaran</td>
                                                <td colspan="3">: <?= view($Bill->kode_pembayaran) ?></td>
                                            </tr>
                                        <?php endif ?>
                                        <tr>
                                            <td class="uk-background-muted" colspan="4"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <?php if ($allowPay == 1 and $Bill->status_tagihan == 'Belum Lunas') : ?>
                                <div class="uk-margin-small-top uk-margin-medium-bottom">
                                    <p class="uk-alert uk-alert-primary">
                                        <strong>PERHATIAN!</strong>
                                        <br />
                                        Sebelum Anda mengklik <b>Bayar Tagihan</b> pastikan detail tagihan siswa sudah benar dan sesuai.
                                    </p>
                                    <a href="<?= base_url('tagihan/bayar/' . encryptor('encrypt', $Bill->id_tagihan)) ?>" class="uk-width-auto@s uk-width-1-3@m uk-button uk-button-small uk-button-primary">
                                        Bayar Tagihan
                                    </a>
                                </div>
                            <?php endif ?>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('Member/includes/footer') ?>
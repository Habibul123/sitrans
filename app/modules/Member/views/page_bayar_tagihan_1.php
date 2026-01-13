<?php $this->load->view('Member/includes/header') ?>
<?php $this->load->view('Member/includes/nav/tagihan') ?>
<div class="content-padder uk-margin-small-bottom uk-animation-fade" data-uk-height-viewport="expand: true">
    <div class="uk-container uk-container-expand">
        <hr>
        <div class="uk-grid uk-grid-small" data-uk-grid>
            <div class="uk-width-2-4@l">
                <div class="uk-margin">
                    <a href="<?= base_url('tagihan/detail/' . encryptor('encrypt', $BillID)) ?>" class="uk-link-reset">
                        <button class="uk-button uk-button-small">
                            <span class="uk-icon" data-uk-icon="icon: chevron-left"></span> Kembali
                        </button>
                    </a>
                </div>
                <div class="uk-card uk-card-small uk-card-default uk-card-hover uk-animation-slide-left-medium">
                    <div class="uk-card-body uk-text-small uk-padding-remove-small">
                        <h4 class="uk-heading-line uk-text-center uk-text-uppercase"><span>Detail Pembayaran Tagihan</span></h4>
                        <?php foreach ($billData->result() as $Bill) : ?> <?php $PaymentTotal = $Bill->sisa_tagihan + $AdminCost ?>
                            <div class="uk-overflow-auto">
                                <form method="post" action="<?= base_url('tagihan/bayar/checkout/' . encryptor('encrypt', $Bill->id_tagihan) . '') ?>" onsubmit="DisableButton()">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                    <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $Bill->id_tagihan) ?>">
                                    <input type="hidden" name="v_PaymentTotal" value="<?= view($PaymentTotal) ?>">
                                    <table class="uk-table uk-table-small uk-table-middle uk-table-divider uk-table-border" style="border: 1px solid rgba(0,0,0,.08)">
                                        <tbody>
                                            <tr>
                                                <td class="uk-background-muted" colspan="2"></td>
                                            </tr>
                                            <tr>
                                                <td class="uk-width-1-4@s">Nomor Induk Siswa</td>
                                                <td>: <?= view($Bill->nis) ?></td>
                                            </tr>
                                            <tr>
                                                <td>Nama Lengkap Siswa</td>
                                                <td>: <?= view($Bill->nama_siswa) ?></td>
                                            </tr>
                                            <tr>
                                                <td>Nama Kelas</td>
                                                <td>: <?= view($Bill->nama_kelas . ' ' . $Bill->jurusan) ?></td>
                                            </tr>
                                            <tr>
                                                <td>Tahun Ajaran</td>
                                                <td>: <?= view($Bill->tahun_ajaran) ?></td>
                                            </tr>
                                            <tr>
                                                <td>Pembayaran Tagihan</td>
                                                <td>: <?= view($Bill->bulan_tahun) ?></td>
                                            </tr>
                                            <tr>
                                                <td>Periode Tagihan</td>
                                                <td>: <?= view($Bill->periode) ?></td>
                                            </tr>
                                            <tr>
                                                <td>Total Biaya Tagihan</td>
                                                <td>: Rp. <?= number_format($Bill->total_biaya) ?></td>
                                            </tr>
                                            <?php if ($Bill->jumlah_dibayar != 0) : ?>
                                                </tr>
                                                    <td>Jumlah Dibayar</td>
                                                    <td class="uk-text-success">: Rp. <?= number_format($Bill->jumlah_dibayar) ?></td>
                                                </tr>
                                                </tr>
                                                    <td>Sisa Tunggakan</td>
                                                    <td class="uk-text-danger">: Rp. <?= number_format($Bill->sisa_tagihan) ?></td>
                                                </tr>
                                            <?php endif ?>
                                            <tr>
                                                <td>Total Biaya Admin</td>
                                                <td>: Rp. <?= number_format($AdminCost) ?></td>
                                            </tr>
                                            </tr>
                                                <td rowspan="2">Total Pembayaran</td>
                                                <td class="uk-text-bold uk-text-danger">
                                                    <h3 class="uk-heading-small">Rp. <?= number_format($PaymentTotal) ?></h3>
                                                </td>
                                                <tr>
                                                    <td><cite><?= terbilang($PaymentTotal) ?>Rupiah</cite></td>
                                                </tr>
                                            </tr>
                                            <tr>
                                                <td class="uk-background-muted" colspan="2"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="uk-margin-small-top">
                                        <button class="uk-margin-small-top uk-width-auto@s uk-width-1-3@m uk-button uk-button-small uk-button-primary" type="submit" id='button-proses'>
                                            Lanjutkan Pembayaran
                                        </button>
                                    </div>
                                </form>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function DisableButton() {
        var btn = document.getElementById('button-proses');
        btn.disabled = true;
        btn.innerText = "Memproses Silahkan Tunggu";
    }
</script>
<?php $this->load->view('Member/includes/footer') ?>
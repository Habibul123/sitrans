<?php $this->load->view('Member/includes/header') ?>
<?php $this->load->view('Member/includes/nav/tagihan') ?>
<div class="content-padder uk-margin-small-bottom uk-animation-fade" data-uk-height-viewport="expand: true">
    <div class="uk-container uk-container-expand">
        <hr>
        <div class="uk-grid uk-grid-small" data-uk-grid>
            <div class="uk-width-2-4@l">
                <div class="uk-margin">
                    <a href="<?= base_url('tagihan/ganda') ?>" class="uk-link-reset">
                        <button class="uk-button uk-button-small">
                            <span class="uk-icon" data-uk-icon="icon: chevron-left"></span> Kembali
                        </button>
                    </a>
                </div>
                <div class="uk-card uk-card-small uk-card-default uk-card-hover uk-animation-slide-left-medium">
                    <div class="uk-card-body uk-text-small uk-padding-remove-small">
                        <h4 class="uk-heading-line uk-text-center uk-text-uppercase"><span>Detail Pembayaran Tagihan</span></h4>
                        <div class="uk-overflow-auto">
                            <form method="POST" action="<?= base_url('tagihan/ganda/proses') ?>" onsubmit="DisableButton()">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                <table class="uk-table uk-table-small uk-table-middle uk-table-divider uk-table-border uk-margin-remove" style="border: 1px solid rgba(0,0,0,.08)">
                                    <tbody>
                                        <tr>
                                            <td class="uk-background-muted" colspan="4"></td>
                                        </tr>
                                        <tr>
                                            <td colspan="1"></td>
                                            <td>Bulan</td>
                                            <td style="border-left: 1px solid rgba(0,0,0,.08)">Periode</td>
                                            <td style="border-left: 1px solid rgba(0,0,0,.08)">Sisa Tunggakan</td>
                                        </tr>
                                        <tr>
                                            <td rowspan="<?= $billData->num_rows() + 1 ?>">Pembayaran Tagihan</td>
                                            <?php foreach ($billData->result() as $Bill) : ?>
                                                <?php $PaymentCost[] = $Bill->sisa_tagihan ?>
                                                <tr>
                                                    <td><?= view($Bill->bulan . ' ' . $Bill->tahun) ?> <a href="<?= base_url('tagihan/detail/' . encryptor('encrypt', $Bill->id_tagihan)) ?>" title="Lihat Detail Tagihan" target="_blank" uk-icon="icon: link"></a></td>
                                                    <td style="border-left: 1px solid rgba(0,0,0,.08)"><?= view($Bill->periode) ?></td>
                                                    <td class="uk-text-danger" style="border-left: 1px solid rgba(0,0,0,.08)"><?= number_format($Bill->sisa_tagihan) ?></td>
                                                </tr>
                                            <?php endforeach ?>
                                        </tr>
                                        <tr>
                                            <td colspan="4"></td>
                                        </tr>
                                        <tr>
                                            <td>Total Biaya Admin</td>
                                            <td colspan="3">Rp. <?= number_format($AdminCost) ?></td>
                                        </tr>
                                        <tr>
                                            <?php $PaymentTotal = array_sum($PaymentCost) + $AdminCost ?>
                                            <td rowspan="2">Total Pembayaran</td>
                                            <td class="uk-text-bold uk-text-danger" colspan="3">
                                                <h3 class="uk-heading-small">Rp. <?= number_format($PaymentTotal) ?></h3>
                                            </td>
                                            <tr>
                                                <td colspan="3"><cite><?= terbilang($PaymentTotal) ?>Rupiah</cite></td>
                                            </tr>
                                        </tr>
                                        <tr>
                                            <td class="uk-background-muted" colspan="4"></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <?php foreach ($billData->result() as $Bill) : ?>
                                    <input type="hidden" name="id_tagihan[]" value="<?= view($Bill->id_tagihan) ?>">
                                    <input type="hidden" name="v_PaymentTotal" value="<?= view($PaymentTotal) ?>">
                                <?php endforeach ?>
                                <div class="uk-margin-medium">
                                    <p class="uk-alert uk-alert-primary">
                                        <strong>PERHATIAN!</strong>
                                        <br />Sebelum Anda mengklik <b>Lanjutkan Pembayaran</b> pastikan detail pembayaran tagihan sudah benar dan sesuai.
                                    </p>
                                    <button class="uk-margin-small-top uk-width-auto@s uk-width-1-3@m uk-button uk-button-small uk-button-primary" type="submit" id="button-proses">
                                        Lanjutkan Pembayaran
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function DisableButton() {
        var btn = document.getElementById('btn');
        btn.disabled = true;
        btn.innerText = "Memproses Silahkan Tunggu";
    }
</script>
<?php $this->load->view('Member/includes/footer') ?>
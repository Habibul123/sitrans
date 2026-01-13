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
                <div class="uk-margin-small-bottom">
                    <?php if ($billData->num_rows() >= 1) : ?>
                        <h4 class="uk-heading-line uk-text-center uk-text-uppercase"><span>Bayar Tagihan Ganda</span></h4>
                        <div class="uk-margin-small">
                            <p class="uk-label uk-label-warning">Tagihan belum lunas : <?= $billData->num_rows() ?></p>
                        </div>
                        <form method="POST" action="<?= base_url('tagihan/ganda/checkout') ?>" id="form-confirm">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                            <div class="uk-overflow-auto">
                                <table class="uk-table uk-table-small uk-table-border uk-table-middle uk-table-divider uk-text-small uk-text-light uk-table-striped uk-table-hover">
                                    <thead>
                                        <tr>
                                            <th class="uk-table-small"><input class="uk-checkbox" type="checkbox" id="check-all"></th>
                                            <th>#</th>
                                            <th>Bulan</th>
                                            <th>Periode</th>
                                            <th>Jatuh Tempo</th>
                                            <th class="uk-text-right">Total Tagihan</th>
                                            <th class="uk-text-right">Jumlah Dibayar</th>
                                            <th class="uk-text-right">Sisa Tunggakan</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $No = 1;
                                        foreach ($billData->result() as $Bill) : ?>
                                            <tr>
                                                <td style="vertical-align: middle"><input type="checkbox" class="uk-checkbox checkbox-1" name="BillID[]" value="<?= view($Bill->id_tagihan) ?>"></td>
                                                <td style="vertical-align: middle"><?= $No++ ?></td>
                                                <td style="vertical-align: middle"><?= view($Bill->bulan . ' ' . $Bill->tahun) ?></td>
                                                <td style="vertical-align: middle"><?= view($Bill->periode) ?></td>
                                                <td style="vertical-align: middle"><?= view($Bill->jatuh_tempo) ?></td>
                                                <th class="uk-text-primary uk-text-right" style="vertical-align: middle">Rp. <?= view(number_format($Bill->total_biaya)) ?></th>
                                                <th class="uk-text-success uk-text-right" style="vertical-align: middle">Rp. <?= view(number_format($Bill->jumlah_dibayar)) ?></th>
                                                <th class="uk-text-danger uk-text-right" style="vertical-align: middle">Rp. <?= view(number_format($Bill->sisa_tagihan)) ?></th>
                                                <td style="vertical-align: middle"><a class="uk-label uk-label-secondary" href="<?= base_url('tagihan/detail/' . encryptor('encrypt', $Bill->id_tagihan)) ?>" target="_blank" title="Lihat Detail Tagihan" style="text-decoration: none; color: #ffffff">Detail</a><a class="uk-label uk-label-success" href="<?= base_url('tagihan/bayar/' . encryptor('encrypt', $Bill->id_tagihan)) ?>" target="_blank" title="Bayar Tagihan" style="text-decoration: none; color: #ffffff">Bayar</a></td>
                                            </tr>
                                        <?php endforeach ?>
                                    </tbody>
                                </table>
                            </div>
                        </form>
                        <div class="uk-margin-medium-top">
                            <button class="uk-margin-small-top uk-width-auto@s uk-width-1-3@m uk-button uk-button-small uk-button-primary" type="submit" id='button-pay'>
                                Bayar Tagihan yang dipilih
                            </button>
                        </div>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('Member/includes/footer') ?>
<script type="text/javascript">
    $(document).ready(function() {

        $("#check-all").click(function() {

            if ($(this).is(":checked"))

                $(".checkbox-1").prop("checked", true);

            else

                $(".checkbox-1").prop("checked", false);

        });
    });

    $("#button-pay").click(function() {

        if ($(".checkbox-1").is(":checked")) {

            UIkit.modal.confirm('<h4 class="uk-text-uppercase">Bayar Tagihan Ganda</h4><hr><div class="uk-margin-small uk-alert uk-alert-primary"><p>Apakah Anda yakin ingin memproses pembayaran untuk tagihan yang dipilih?</p></div>').then(function() {

                $("#form-confirm").submit();

            }, function() {

                return false;
            });

        } else {

            UIkit.modal.alert('<h4 class="uk-text-uppercase">Bayar Tagihan Ganda</h4><hr><div class="uk-margin-small uk-alert uk-alert-primary"><p>Harap memilih minimal satu tagihan!</p></div>');
        }
    });

    $(document).ready(function() {

        $("#check-all-2").click(function() {

            if ($(this).is(":checked"))

                $(".checkbox-2").prop("checked", true);
            else

                $(".checkbox-2").prop("checked", false);
        });
    });
</script>
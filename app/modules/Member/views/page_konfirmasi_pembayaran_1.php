<?php $this->load->view('Member/includes/header') ?>
<?php $this->load->view('Member/includes/nav/invoice') ?>
<div class="content-padder uk-margin-small-bottom uk-animation-fade" data-uk-height-viewport="expand: true">
    <div class="uk-container uk-container-expand">
        <hr>
        <div class="uk-grid uk-grid-small" data-uk-grid>
            <div class="uk-width-2-4@l">
                <div class="uk-margin">
                    <a href="<?= base_url("invoice/$InvoiceNumber/detail") ?>" class="uk-link-reset">
                        <button class="uk-button uk-button-small">
                            <span class="uk-icon" data-uk-icon="icon: chevron-left"></span> Kembali
                        </button>
                    </a>
                </div>
                <div class="uk-card uk-card-small uk-card-default uk-card-hover uk-animation-slide-left-medium">
                    <div class="uk-card-body uk-text-small">
                        <h4 class="uk-heading-line uk-text-center uk-text-uppercase"><span>Konfirmasi Pembayaran</span></h4>
                        <form class="uk-form-stacked uk-margin-medium-top" method="post" action="<?= base_url("invoice/$InvoiceNumber/konfirmasi/proses") ?>" enctype="multipart/form-data" onsubmit="DisableButton()">
                            <?php foreach ($paymenData->result() as $Payment) : ?>
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                <input type="hidden" name="form_1" value="<?= encryptor('encrypt', $Payment->id_data) ?>">
                            <?php endforeach ?>
                            <div class="uk-margin">
                                <label class="uk-form-label">Bukti Pembayaran <span class="uk-text-danger">*</span></label>
                                <div class="uk-form-controls">
                                    <div uk-form-custom>
                                        <input name="v_PaymentFile" type="file" accept=".png, .jpg, .jpeg" required value="<?= set_value('v_PaymentFile') ?>">
                                        <button class="uk-button uk-button-default" type="button" tabindex="-1">Pilih File</button>
                                    </div>
                                </div>
                                <small>Maksimal ukuran file yang dapat diupload adalah <b>2 MB</b></small>
                            </div>
                            <div class="uk-margin-medium-top">
                                <label class="uk-form-label" for="v_BankName">Pilihan Bank Pembayaran <span class="uk-text-danger">*</span></label>
                                <div class="uk-form-controls">
                                    <select class="uk-select" id="v_BankName" name="v_BankName" required style="cursor: pointer">
                                        <?php if ($bankData->num_rows() >= 1) : ?>
                                            <option value="<?= set_value('v_BankName') ?>"><?= set_value('v_BankName') ?></option>
                                            <?php foreach ($bankData->result() as $Bank) : ?>
                                                <option value="<?= $Bank->nama_bank . ' (' . $Bank->nomor_rekening . ')' ?>"><?= $Bank->nama_bank . ' (' . $Bank->nomor_rekening . ')' ?></option>
                                            <?php endforeach ?>
                                        <?php else : ?>
                                            <option value="<?= set_value('v_BankName') ?>"><?= set_value('v_BankName') ?></option>
                                        <?php endif ?>
                                    </select>
                                </div>
                                <?= '<span class="uk-text-small uk-text-danger">' . form_error('v_BankName') . '</span>' ?>
                            </div>
                            <div class="uk-margin-medium-top">
                                <label class="uk-form-label" for="v_Notes">Keterangan Tambahan</label>
                                <div class="uk-form-controls">
                                    <textarea name="v_Notes" class="uk-textarea" id="v_Notes" rows="3" style="resize: none"><?= set_value('v_Notes') ?></textarea>
                                </div>
                            </div>
                            <div class="uk-margin">
                                <button class="uk-margin-small-top uk-width-auto@s uk-width-1-3@m uk-button uk-button-small uk-button-primary" type="submit" id="button-proses">
                                    Konfirmasi Pembayaran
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
<?php $this->load->view('Member/includes/footer') ?>
<script>
    function DisableButton() {
        var button = document.getElementById('button-proses');
        button.disabled = true;
        button.innerText = 'Memproses Konfirmasi Pembayaran';
    }
</script>
</body>

</html>
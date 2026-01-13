<div class="uk-margin-medium-top uk-margin-medium-bottom">
    <p class="uk-text-bold uk-text-uppercase">Pilihan Metode Pembayaran</p>
    <div class="uk-child-width-1-3@m uk-grid-small uk-grid-match" uk-grid>
        <?php foreach ($bankData->result() as $Bank) : ?>
            <div>
                <div class="uk-card uk-card-default uk-card-small uk-card-body">
                    <a href="#">
                        <img class="uk-margin-small" src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('admin_media_files') . 'images/bank/') . '&show=' . view($Bank->logo_bank)) ?>" style="width: 150px; min-width: 130px; max-width: 150px">
                    </a>
                    <br />
                    <?= view($Bank->nama_bank) ?>
                    <br />
                    <?= view($Bank->nomor_rekening) ?>
                    <br />
                    a.n <?= view($Bank->nama_pemilik) ?>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</div>
<?php $this->load->view('Member/includes/header') ?>
<?php $this->load->view('Member/includes/nav/notifikasi') ?>
<div class="content-padder uk-margin-small-bottom uk-animation-fade" data-uk-height-viewport="expand: true">
    <div class="uk-container uk-container-expand">
        <hr>
        <div class="uk-grid uk-grid-small" data-uk-grid>
            <div class="uk-width-2-4@l">
                <div class="uk-width-2-4@l">
                    <ul uk-tab>
                        <li><a href="#">Notifikasi Terbaru</a></li>
                    </ul>
                    <?php if ($notifData->num_rows() >= 1) : ?>
                        <div class="uk-margin uk-text-small">
                            <button class="uk-button uk-button-primary uk-button-small" onclick="window.location.href='<?= base_url('notifikasi/reads') ?>'" <?php if ($activeNotif < 1) { echo ' disabled';} ?>>Tandai Semua Dibaca</button> <?php if ($notifData->num_rows() >= 1) : ?><button class="uk-button uk-button-danger uk-button-small" onclick="window.location.href='<?= base_url('notifikasi/deletes') ?>'">HAPUS NOTIFIKASI</button><?php endif ?>
                        </div>
                        <ul class="uk-switcher uk-margin">
                            <li>
                                <?php foreach ($notifData->result() as $value) : ?>
                                    <div class="uk-grid uk-grid-small uk-text-small" data-uk-grid>
                                        <div class="uk-width-1-1@l">
                                            <div class="uk-card uk-card-small uk-card-default uk-card-hover uk-animation-slide-left-medium">
                                                <div uk-grid class="uk-child-width-1-1@s uk-child-width-1-1@m uk-child-width-1-2@xl">
                                                    <div>
                                                        <div class="uk-card uk-card-body uk-hover">
                                                            <p class="uk-margin-small<?php if ($value->status == 1) { echo ' uk-text-bold'; } ?>">
                                                                <?= strtoupper(view($value->judul)) ?>
                                                            </p>
                                                            <p class="uk-margin-small<?php if ($value->status == 1) { echo ' uk-text-bold'; } ?>">
                                                                <?= strip_tags($value->konten, '<a>') ?>
                                                            </p>
                                                            <span class="uk-text-small<?php if ($value->status == 1) { echo ' uk-text-bold'; } ?>"><?= view($value->waktu) ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach ?>
                            </li>
                        </ul>
                        <?php if ($notifData->num_rows() > 12) : ?>
                            <div class="uk-margin-medium-top">
                                <a href="#" title="Kembali ke atas" uk-totop uk-scroll></a>
                            </div>
                        <?php endif ?>
                    <?php else : ?>
                        <div class="uk-grid uk-grid-small" data-uk-grid>
                            <div class="uk-width-2-4@l">
                                <div class="uk-card uk-card-small uk-card-default uk-card-hover uk-animation-slide-left-medium">
                                    <div uk-grid class="uk-child-width-1-1@s uk-child-width-1-1@m uk-child-width-1-1@xl">
                                        <div>
                                            <div class="uk-card uk-card-body uk-hover uk-text-small">
                                                <h5 class="uk-heading uk-text-uppercase">Data Tidak Tersedia</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<?php $this->load->view('Member/includes/footer') ?>
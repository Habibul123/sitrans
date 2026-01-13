<?php $this->load->view('Member/includes/header') ?>
<?php $this->load->view('Member/includes/nav/rincian_akun') ?>
<div class="content-padder uk-margin-small-bottom uk-animation-fade" data-uk-height-viewport="expand: true">
    <div class="uk-container uk-container-expand">
        <hr>
        <div class="uk-grid uk-grid-small" data-uk-grid>
            <div class="uk-width-2-4@l">
                <div class="uk-card uk-card-small uk-card-default uk-card-hover uk-animation-slide-left-medium">
                    <div class="uk-card-body uk-text-small uk-padding-remove-small">
                        <h4 class="uk-heading-line uk-text-center uk-text-uppercase"><span>Rincian Akun Anda</span></h4>
                        <div class="uk-form-horizontal uk-margin-large-bottom">
                            <div class="uk-margin">
                                <label class="uk-form-label">Nama Pengguna</label>
                                <div class="uk-form-controls">
                                    <input class="uk-input uk-form-small" type="text" disabled value="<?= view($userName) ?>">
                                </div>
                            </div>
                            <div class="uk-margin">
                                <label class="uk-form-label">Nomor Handphone</label>
                                <div class="uk-form-controls">
                                    <input class="uk-input uk-form-small" type="text" disabled value="<?= view($userPhone) ?>">
                                </div>
                            </div>
                            <div class="uk-margin">
                                <label class="uk-form-label">Alamat Email</label>
                                <div class="uk-form-controls">
                                    <input class="uk-input uk-form-small" type="text" disabled value="<?= view($userEmail) ?>">
                                </div>
                            </div>
                            <div class="uk-margin">
                                <label class="uk-form-label">Foto Profil</label>
                                <div class="uk-form-controls">
                                    <a href="#modal-img" uk-toggle><img width="130" style="max-height: 140px; border: 1px solid #eee" class="uk-padding-small" src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('member_media_files') . 'images/') . '&show=' . view($userPicture)) ?>" alt="Foto Profil" /></a>
                                </div>
                            </div>
                        </div>
                        <?php foreach ($studentData->result() as $Student) : ?>
                            <div class="uk-form-horizontal uk-margin-large-bottom">
                                <div class="uk-margin">
                                    <label class="uk-form-label">Nomor Induk Siswa</label>
                                    <div class="uk-form-controls">
                                        <input class="uk-input uk-form-small" type="text" disabled value="<?= view($userNIS) ?>">
                                    </div>
                                </div>
                                <div class="uk-margin">
                                    <label class="uk-form-label">Nama Lengkap</label>
                                    <div class="uk-form-controls">
                                        <input class="uk-input uk-form-small" type="text" disabled value="<?= view($Student->nama_siswa) ?>">
                                    </div>
                                </div>
                                <div class="uk-margin">
                                    <label class="uk-form-label">Agama</label>
                                    <div class="uk-form-controls">
                                        <input class="uk-input uk-form-small" type="text" disabled value="<?= view($Student->agama) ?>">
                                    </div>
                                </div>
                                <div class="uk-margin">
                                    <label class="uk-form-label">Jenis Kelamin</label>
                                    <?php if ($Student->jenis_kelamin == 'L') {
                                        $Gender = 'Laki-Laki';
                                    } else {
                                        $Gender = 'Perempuan';
                                    } ?>
                                    <div class="uk-form-controls">
                                        <input class="uk-input uk-form-small" type="text" disabled value="<?= view($Gender) ?>">
                                    </div>
                                </div>
                                <div class="uk-margin">
                                    <label class="uk-form-label">Tempat Lahir</label>
                                    <div class="uk-form-controls">
                                        <input class="uk-input uk-form-small" type="text" disabled value="<?= view($Student->tempat_lahir) ?>">
                                    </div>
                                </div>
                                <div class="uk-margin">
                                    <label class="uk-form-label">Tanggal Lahir</label>
                                    <div class="uk-form-controls">
                                        <input class="uk-input uk-form-small" type="text" disabled value="<?= view($Student->tanggal_lahir) ?>">
                                    </div>
                                </div>
                                <div class="uk-margin">
                                    <label class="uk-form-label">Nama Kelas</label>
                                    <div class="uk-form-controls">
                                        <input class="uk-input uk-form-small" type="text" disabled value="<?= view($Student->nama_kelas . ' ' . $Student->jurusan) ?>">
                                    </div>
                                </div>
                                <div class="uk-margin">
                                    <label class="uk-form-label">Tahun Ajaran</label>
                                    <div class="uk-form-controls">
                                        <input class="uk-input uk-form-small" type="text" disabled value="<?= view($Student->tahun_ajaran) ?>">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach ?>
                        <div id="modal-img" class="uk-modal-full" uk-modal>
                            <div class="uk-modal-dialog">
                                <button class="uk-modal-close-full uk-close-medium" type="button" uk-close></button>
                                <div class="uk-text-center uk-padding-medium" uk-height-viewport>
                                    <a href="#"><img class="uk-margin-large-top" src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('member_media_files') . 'images/') . '&show=' . view($userPicture)) ?>" alt="Foto Profil" uk-img></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
<?php $this->load->view('Member/includes/footer') ?>
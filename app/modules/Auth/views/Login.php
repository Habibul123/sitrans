<!DOCTYPE html>
<html lang="en">

<head>
    <title><?= $PageTitle ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <link rel="icon" href="<?= base_url('assets/images/' . $appData['appLogo']) ?>">
    <link rel="stylesheet" href="<?= base_url('assets/admin/ace-master/css/bootstrap.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/admin/ace-master/font-awesome/4.5.0/css/font-awesome.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/admin/ace-master/css/fonts.googleapis.com.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/admin/ace-master/css/ace.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/admin/ace-master/css/ace-rtl.min.css') ?>" />
    <style type="text/css">
        .login,
        .image {
            min-height: 100vh;
        }

        .bg-image {
            background-image: url("<?= base_url('files?show=' . $appData['appGHL']) ?>");
            background-size: cover;
            background-position: center center;
        }
    </style>
</head>

<body class="light-login d-flex justify-content-center">
    <div class="container-fluid">
        <div class="row no-gutter">
            <div class="col-md-6 d-none d-md-flex bg-image"></div>
            <div class="col-md-6 bg-light">
                <div class="login d-flex align-items-center py-5">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-10 col-xl-7 mx-auto text-center">
                                <div class="mb-4 text-uppercase">
                                    <a href="#sch_logo"><img class="mb-4" width="120" src="<?= base_url('assets/images/' . $appData['schLogo']) ?>" style="max-width: 120px; max-height: 120px"></a>
                                    <h3><?= view($appData['schName']) ?></h3>
                                    <h6>Aplikasi Pengelolaan Pembayaran Siswa</h6>
                                </div>
                                <hr>
                                <?php if ($this->session->flashdata('pesan_error')) : ?>
                                    <div class="alert alert-danger">
                                        <i class="fa fa-exclamation-triangle"></i> <?= $this->session->flashdata('pesan_error') ?>
                                    </div>
                                <?php endif ?>
                                <form class="mt-3" method="post" action="<?= base_url('login/do') ?>" onsubmit="DisableButton()">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                    <div class="form-group mb-3">
                                        <input type="text" name="vUsername" placeholder="Nama Pengguna" required="" class="form-control px-3<?php if (form_error('vUsername')) { echo ' border-1 border-danger'; } ?>">
                                        <?php if (form_error('vUsername')) { echo '<p class="mt-2 text-danger"><i class="fa fa-exclamation-triangle"></i> ' . form_error('vUsername') . '</p>'; } ?>
                                    </div>
                                    <div class="form-group mb-3">
                                        <input type="password" name="vPassword" placeholder="Kata Sandi" required="" class="form-control px-3<?php if (form_error('vPassword')) { echo ' border-1 border-danger'; } ?>">
                                        <?php if (form_error('vUsername')) { echo '<p class="mt-2 text-danger"><i class="fa fa-exclamation-triangle"></i> ' . form_error('vPassword') . '</p>'; } ?>
                                    </div>
                                    <div class="custom-control custom-checkbox mb-3">
                                        <input id="customCheck1" type="checkbox" name="vRemember" class="custom-control-input">
                                        <label for="customCheck1" class="custom-control-label">Ingat Saya</label>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-block text-uppercase mb-2" id="button-login">Login</button>
                                    <div class="mt-4">
                                        <p class="text-muted">Copyright &copy; <?= date('Y') ?> <?= view($appData['schName']) ?></p>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        function DisableButton() {
            var button = document.getElementById('button-login');
            button.disabled = true;
        }
    </script>
</body>

</html>
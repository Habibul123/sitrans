<!DOCTYPE html>
<html>

<head>
    <title><?= $PageTitle ?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url('assets/images/' . $appData['appLogo']) ?>">
    <link rel="stylesheet" href="<?= base_url('assets/member/css/uikit.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/member/css/style.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/member/css/notyf.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/member/css/font-awesome.min.css') ?>" />
</head>

<body>
    <div uk-sticky class="uk-navbar-container tm-navbar-container uk-active">
        <div class="uk-container uk-container-expand">
            <nav uk-navbar style="width: 100%">
                <div class="uk-navbar-left">
                    <a id="sidebar_toggle" class="uk-navbar-toggle" uk-navbar-toggle-icon></a>
                    <a href="<?= base_url('beranda') ?>" class="uk-navbar-item" style="color: #FFFFFF; text-decoration: none">
                        <img align="left" class="uk-margin-small-right" width="50" height="50" src="<?= base_url('assets/images/' . $appData['schLogo']) ?>">
                        <?= $appData['schName'] ?>
                        <br />
                        <?= $appData['appTitle'] ?>
                    </a>
                </div>
            </nav>
        </div>
    </div>
    <div id="sidebar" class="tm-sidebar-left uk-background-muted">
        <center>
            <div class="user">
                <div class="uk-inline-clip uk-transition-toggle" tabindex="0">
                    <a href="#"><img id="avatar" width="100" style="max-height: 110px" class="uk-transition-scale-up uk-transition-opaque uk-border-circle" src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('member_media_files') . 'images/') . '&show=' . view($userPicture)) ?>" alt="Foto Profil" /></a>
                </div>
                <div class="uk-margin-top"></div>
                <div id="name" class="uk-text-truncate" title="<?= view($userFullName) ?>"><?= view($userFullName) ?></div>
                <div id="email" class="uk-text-truncate" title="NIS"><?= view($userNIS) ?></div>
                <span id="status" data-enabled="true" data-online-text="Online" data-away-text="Away" data-interval="10000" class="uk-margin-top uk-label uk-label-success"></span>
            </div>
            <br />
        </center>
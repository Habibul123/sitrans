<?php defined('BASEPATH') or exit('No direct script access allowed');


$basePath = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on") ? "https" : "http");
$basePath .= "://" . $_SERVER['HTTP_HOST'];
$basePath .= str_replace(basename($_SERVER['SCRIPT_NAME']), "", $_SERVER['SCRIPT_NAME']);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Mode Pemeliharaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <link rel="stylesheet" href="<?= $basePath ?>assets/admin/ace-master/css/bootstrap.min.css" />
    <link rel="stylesheet" href="<?= $basePath ?>assets/admin/ace-master/font-awesome/4.5.0/css/font-awesome.min.css" />
    <link rel="stylesheet" href="<?= $basePath ?>assets/admin/ace-master/css/fonts.googleapis.com.css" />
    <link rel="stylesheet" href="<?= $basePath ?>assets/admin/ace-master/css/ace.min.css" />
    <style>
        #main {
            height: 100vh;
        }

        .card {
            background-color: #fff;
            padding: 10px;
        }

        .card .card-header {
            background-color: #fff;
            border-bottom: none;
        }
    </style>
</head>

<body>
    <div class="d-flex justify-content-center align-items-center" id="main">
        <div class="row">
            <div class="col-xs-12">
                <div class="card shadow-lg border-0 rounded-lg pt-5">
                    <span class="card-subtitle mb-2 text-center">
                        Aplikasi sedang dilakukan pemeliharaan
                        <br />
                        Silahkan akses kembali dalam beberapa saat kedepan.
                    </span>
                    <div class="card-body mx-auto">
                        <a href="<?= $basePath ?>logout" class="btn btn-sm btn-info text-white"><i class="fa fa-sign-out"></i> Keluar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
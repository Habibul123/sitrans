<!DOCTYPE html>
<html>

<head>
    <title>[LUNAS] Invoice Pembayaran #<?= view($invoiceNumber) ?></title>
    <meta content="text/html" charset="utf-8" http-equiv="Content-Type">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <style type="text/css">
        * {
            font-family: Arial;
            line-height: 150%;
        }

        a {
            color: #00bce7;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline !important;
        }

        .content-table {
            margin: 30px 0;
            border-collapse: collapse;
        }

        .content-table th,
        .content-table td {
            border: 1px solid #ececec;
        }

        .btn-big {
            padding: 21px 32px;
            border: 0px;
            border-radius: 5px;
            background-color: #48bbe5;
            font-weight: bold;
            color: #ffffff;
            text-transform: uppercase;
            cursor: pointer;
        }

        @media only screen and (max-width: 600px) {
            table {
                width: 100% !important;
            }
        }
    </style>
</head>

<body bgcolor="#f0f0f0" style="margin:0; padding:0;">
    <table cellpadding="0" cellspacing="0" style="min-width:320px;" width="100%">
        <!-- content -->
        <tr>
            <td bgcolor="#f0f0f0" style="padding:0 0 50px;">
                <table align="center" cellpadding="0" cellspacing="0" style="margin:0 auto;" width="600">
                    <tr>
                        <td>
                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td>
                                        <table cellpadding="0" cellspacing="0" width="100%">
                                            <tr>
                                                <td style="padding: 20px 20px 20px 30px; background-color: #1e87f0; border-radius:3px 3px 0 0; font-size: 18px; color:#ffffff;">
                                                    <h3 style="margin: 0; text-transform: uppercase">
                                                        <?= $appData['schName'] ?>
                                                    </h3>
                                                    <p style="margin: 0; font-size: 14px">
                                                        <?= $appData['schAddress'] ?>
                                                        <br />
                                                        Telepon: <?= $appData['schPhone'] ?> Email: <?= $appData['schEmail'] ?>
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td bgcolor="#ffffff" style="padding: 30px 30px; border: 1px solid #e0e0e0; border-radius:0 0 3px 3px; font-size: 14px;">
                                        <table cellpadding="0" cellspacing="0" width="100%">
                                            <tr>
                                                <td style="padding: 0 0 30px; font-size:15px; text-transform: uppercase; color:#404448;">
                                                    <strong>Invoice #<?= view($invoiceNumber) ?></strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:14px; color:#404448;">
                                                    Kepada <?= view($studentName) ?>,
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 0 0 30px; font-size:14px; color:#404448;">
                                                    <p>Invoice pembayaran tagihan dengan nomor <strong>#<?= view($invoiceNumber) ?></strong> telah dibatalkan.</p>
                                                    <p>Berikut ini adalah detail invoice pembayaran Anda:</p>
                                                    <table border="1" cellpadding="20px" cellspacing="0" class="content-table" width="100%">
                                                        <tr>
                                                            <td>Pembayaran Tagihan</td>
                                                            <td>
                                                                <?php if ($paymentSystem == 's_pay') : ?>
                                                                    <?= substr($paymentBill, 3) ?>
                                                                <?php else : ?>
                                                                    Ganda
                                                                <?php endif ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Total Pembayaran</td>
                                                            <td>Rp. <?= number_format($paymentTotal) ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Status Pembayaran</td>
                                                            <td style="color: #954405"><?= view($paymentStatus) ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Metode Pembayaran</td>
                                                            <td><?= view($paymentMethod) ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Alasan Pembatalan</td>
                                                            <td>
                                                                <?php if ($canceledReason != NULL) : ?>
                                                                    <?= view($canceledReason) ?>
                                                                <?php else : ?>
                                                                    -
                                                                <?php endif ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Waktu Pembatalan</td>
                                                            <td><?= view($canceledTime) ?></td>
                                                        </tr>
                                                    </table>
                                                    <p>
                                                        Untuk melihat lebih detail, silahkan Anda akses halaman member melalui tautan berikut: <a href="<?= base_url("invoice/$invoiceNumber/detail") ?>" target="_blank">Klik di sini</a>
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:14px; color:#404448;">Terima kasih.</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
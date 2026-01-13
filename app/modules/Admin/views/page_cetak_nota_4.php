<!DOCTYPE html>
<html>

<head>
    <title>Bukti Pembayaran Tagihan</title>
    <style type="text/css">
        body {
            width: 961px;
            margin-top: -45px;
            margin-left: -45px;
            margin-bottom: 0;
            padding-bottom: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-weight: 300;
            color: #333;
        }

        #outer {
            width: 749px;
            padding: 0 20px 20px 20px;
            border: 2px dotted #000;
        }

        #heading {
            margin-bottom: 1px;
            text-transform: uppercase;
            font-weight: 700;
            font-size: 17px;
        }

        #sub-heading {
            font-size: 12px;
        }

        table {
            width: 750px;
            font-size: 12px;
        }

        hr {
            border-top: 0.1px solid #000;
        }

        #signature {
            margin-top: 80px;
            padding: 0 0 0 100px;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div id="outer">
        <table>
            <tr>
                <td>
                    <h2 id="heading"><?= $appData['schName'] ?></h2>
                    <span id="sub-heading">
                        <?= $appData['schAddress'] ?>
                        <br />
                        Telepon: <?= $appData['schPhone'] ?> Email: <?= $appData['schEmail'] ?>
                    </span>
                </td>
            </tr>
        </table>
        <hr style="border-top: 3px solid #000">
        <h5>Bukti Pembayaran Tagihan</h5>
        <table>
            <tr>
                <td style="width: 120px">
                    NIS
                </td>
                <td style="width: 240px">
                    : <?= $StudentNIS ?>
                </td>
                <td style="width: 5px"></td>
                <td style="width: 120px">
                    Nama Kelas
                </td>
                <td>
                    : <?= $ClassName . ' ' . $ClassMajor ?>
                </td>
            </tr>
            <tr>
                <td style="width: 120px">
                    Nama Siswa
                </td>
                <td style="width: 240px">
                    : <?= $StudentName ?>
                </td>
                <td style="width: 5px"></td>
                <td style="width: 120px">
                    Tahun Ajaran
                </td>
                <td>
                    : <?= $ClassYear ?>
                </td>
            </tr>
        </table>
        <hr>
        <h5>Detail Pembayaran</h5>
        <table>
            <tr>
                <td style="width: 120px">
                No. Pembayaran
                </td>
                <td>
                : <?= $DataID ?>
                </td>
            </tr>
            <tr>
                <td>
                Waktu Pembayaran
                </td>
                <td>
                : <?= date('d', strtotime($PaymentTime)) . ' ' . dateind(date('m', strtotime($PaymentTime))) . ' ' . date('Y H:i:s', strtotime($PaymentTime)) ?>
                </td>
            </tr>
            <tr>
                <td>
                Kode Pembayaran
                </td>
                <td>
                : <?= $PaymentCode ?>
                </td>
            </tr>
        </table>
        <table style="margin-top: 20px;">
            <tr>
                <th style="width: 25px; background: #bbb; padding: 10px; text-align: center;">
                    No.
                </th>
                <th style="width: 120px; background: #bbb; padding: 10px;">
                    Pembayaran Tagihan
                </th>
                <th style="width: 250px; background: #bbb; padding: 10px;">
                    Rincian Tagihan
                </th>
                <th style="width: 110px; background: #bbb; padding: 10px; text-align: right;">
                    Total Tagihan
                </th>
                <th style="width: 110px; background: #bbb; padding: 10px; text-align: right;">
                    Jumlah Pembayaran
                </th>
            </tr>
            <?php $Number = 1; ?>
            <?php foreach ($billData->result() as $Bill) : ?>
                <tr>
                    <td style="padding: 10px; text-align: center">
                        <?= $Number++ ?>
                    </td>
                    <td style="padding: 10px;">
                        <?= $Bill->bulan_tahun ?>
                    </td>
                    <td style="padding: 10px 0 10px 20px; text-align: left;">
                        <ul style="margin: 0; padding: 0;">
                            <li><?= $Bill->nama_tagihan_1 ?></li>
                            <?php if ($Bill->tagihan_2 != 0) : ?>
                                <li><?= $Bill->nama_tagihan_2 ?></li>
                            <?php endif ?>
                            <?php if ($Bill->tagihan_3 != 0) : ?>
                                <li><?= $Bill->nama_tagihan_3 ?></li>
                            <?php endif ?>
                            <?php if ($Bill->tagihan_4 != 0) : ?>
                                <li><?= $Bill->nama_tagihan_4 ?></li>
                            <?php endif ?>
                            <?php if ($Bill->tagihan_5 != 0) : ?>
                                <li><?= $Bill->nama_tagihan_5 ?></li>
                            <?php endif ?>
                            <?php if ($Bill->tagihan_6 != 0) : ?>
                                <li><?= $Bill->nama_tagihan_6 ?></li>
                            <?php endif ?>
                            <?php if ($Bill->tagihan_7 != 0) : ?>
                                <li><?= $Bill->nama_tagihan_7 ?></li>
                            <?php endif ?>
                            <?php if ($Bill->tagihan_8 != 0) : ?>
                                <li><?= $Bill->nama_tagihan_8 ?></li>
                            <?php endif ?>
                            <?php if ($Bill->tagihan_9 != 0) : ?>
                                <li><?= $Bill->nama_tagihan_9 ?></li>
                            <?php endif ?>
                            <?php if ($Bill->tagihan_10 != 0) : ?>
                                <li><?= $Bill->nama_tagihan_10 ?></li>
                            <?php endif ?>
                        </ul>
                    </td>
                    <td style="padding: 10px; text-align: right;">
                        <?= number_format($Bill->total_biaya) ?>
                    </td>
                    <?php if ($Bill->kode_pembayaran_6 == $PaymentCode) : ?>
                        <td style="padding: 10px; text-align: right;">
                            <?= number_format($Bill->pembayaran_6) ?>
                        </td>
                    <?php elseif ($Bill->kode_pembayaran_5 == $PaymentCode) : ?>
                        <td style="padding: 10px; text-align: right;">
                            <?= number_format($Bill->pembayaran_5) ?>
                        </td>
                    <?php elseif ($Bill->kode_pembayaran_4 == $PaymentCode) : ?>
                        <td style="padding: 10px; text-align: right;">
                            <?= number_format($Bill->pembayaran_4) ?>
                        </td>
                    <?php elseif ($Bill->kode_pembayaran_3 == $PaymentCode) : ?>
                        <td style="padding: 10px; text-align: right;">
                            <?= number_format($Bill->pembayaran_3) ?>
                        </td>
                    <?php elseif ($Bill->kode_pembayaran_2 == $PaymentCode) : ?>
                        <td style="padding: 10px; text-align: right;">
                            <?= number_format($Bill->pembayaran_2) ?>
                        </td>
                    <?php elseif ($Bill->kode_pembayaran_2 == $PaymentCode) : ?>
                        <td style="padding: 10px; text-align: right;">
                            <?= number_format($Bill->pembayaran_2) ?>
                        </td>
                    <?php elseif ($Bill->kode_pembayaran_1 == $PaymentCode) : ?>
                        <td style="padding: 10px; text-align: right;">
                            <?= number_format($Bill->pembayaran_1) ?>
                        </td>
                    <?php endif ?>
                </tr>
            <?php endforeach ?>
            <tr>
                <th style="width: 150px; background: #bbb; padding: 10px; text-align: right" colspan="4">
                    Total Pembayaran
                </th>
                <td style="background: #bbb; padding: 10px; text-align: right;">
                    Rp. <?= number_format($PaymentTotal) ?>
                </td>
            </tr>
        </table>
        <p id="signature">
            (<?= $AdminName ?>)
        </p>
    </div>
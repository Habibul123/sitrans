<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title><?= $PageTitle ?></title>
    <link rel="icon" href="<?= FCPATH . 'assets/images/' . $appData['appLogo'] ?>">
    <link rel="stylesheet" href="<?= FCPATH ?>assets/member/css/uikit.min.css" />
    <link rel="stylesheet" href="<?= FCPATH ?>assets/member/css/style.css" />
    <style type="text/css">
        body {
            width: 962px;
            margin-top: -45px;
            margin-left: -45px;
            margin-bottom: 0;
            padding-bottom: 0;
            font-size: 12px;
            font-weight: 400;
            line-height: 1.5;
            background: transparent;
        }

        #header {
            width: 962px;
            padding: 5px 0 7px 0;
            border-bottom: 1px solid #ddd;
        }

        #img {
            float: left;
            width: 120px;
            padding: 5px 5px 0 10px;
            text-align: center;
        }

        #text {
            float: left;
            width: 420px;
            padding: 17px 0 0 0;
            text-align: left;
        }
    </style>
</head>

<body>
    <div id="header" class="uk-panel uk-background-muted">
        <div id="img">
            <img src="<?= FCPATH . 'assets/images/' . $appData['appLogo'] ?>" width="85" height="85">
        </div>
        <div id="text">
            <p class="uk-text-light uk-text-normal">
            <h2 style="margin-bottom: 5px"><?= $appData['schName'] ?></h2>
            <?= $appData['schAddress'] ?>
            <br />
            Telepon: <?= $appData['schPhone'] ?> Email: <?= $appData['schEmail'] ?>
            </p>
        </div>
    </div>
    <?php foreach ($paymenData->result() as $Payment) : ?>
        <table class="uk-table uk-table-middle uk-table-divider" style="width: 100%">
            <tbody>
                <tr>
                    <td colspan="3">
                        <h4 class="uk-text-uppercase uk-margin-small-bottom">Invoice #<?= view($Payment->nomor_invoice) ?></h4>
                        <?php if ($Payment->status == 'Menunggu Pembayaran') {
                            $Class = 'danger';
                            $Text = 'Menunggu Pembayaran';
                        } elseif ($Payment->status == 'Menunggu Konfirmasi') {
                            $Class = 'primary';
                            $Text = 'Menunggu Konfirmasi';
                        } elseif ($Payment->status == 'Lunas') {
                            $Class = 'success';
                            $Text = 'Pembayaran Lunas';
                        } else {
                            $Class = 'uk-text-warning';
                            $Text = 'Dibatalkan';
                        } ?>
                        <span class="uk-label uk-label-<?= $Class ?>"><?= $Text ?></span>
                    </td>
                </tr>
                <tr>
                    <td class="uk-width-1-4" style="padding: 10px 10px 10px 25px; border-top: 1px solid #eee">Nomor Induk Siswa</td>
                    <td style="padding: 10px; border-top: 1px solid #eee" colspan="2">: <?= view($Payment->nis) ?></td>
                </tr>
                <tr>
                    <td class="uk-width-1-4" style="padding: 10px 10px 10px 25px; border-top: 1px solid #eee">Nama Lengkap Siswa</td>
                    <td style="padding: 10px; border-top: 1px solid #eee" colspan="2">: <?= view($Payment->nama_siswa) ?></td>
                </tr>
                <tr>
                    <td style="padding: 10px 10px 10px 25px; border-top: 1px solid #eee">Nama Kelas</td>
                    <td style="padding: 10px; border-top: 1px solid #eee" colspan="2">: <?= view($Payment->nama_kelas . ' ' . $Payment->jurusan) ?></td>
                </tr>
                <tr>
                    <td style="padding: 10px 10px 10px 25px; border-top: 1px solid #eee">Tahun Ajaran</td>
                    <td style="padding: 10px; border-top: 1px solid #eee" colspan="2">: <?= view($Payment->tahun_ajaran) ?></td>
                </tr>
                <tr>
                    <td style="padding: 10px 0 10px 25px" rowspan="<?= $billData->num_rows() + 1 ?>">Pembayaran Tagihan</td>
                    <?php foreach ($billData->result() as $Bill) : ?>
                        <?php if ($Payment->status != 'Lunas') : ?>
                            <tr>
                                <td>: <?= view($Bill->bulan . ' ' . $Bill->tahun) ?></td>
                            </tr>
                        <?php else : ?>
                            <tr>
                                <td>: <?= view($Bill->bulan . ' ' . $Bill->tahun) ?></td>
                            </tr>
                        <?php endif ?>
                        <?php if ($Payment->status != 'Lunas') : ?>
                            <?php $Sub_Total[] = $Bill->sisa_tagihan ?>
                            <?php $Total_Tagihan = array_sum($Sub_Total) ?>
                        <?php endif ?>
                    <?php endforeach ?>
                </tr>
                <?php if ($Payment->status == 'Menunggu Pembayaran' or $Payment->status == 'Menunggu Konfirmasi') : ?>
                    <tr>
                        <td style="padding: 10px 10px 10px 25px; border-top: 1px solid #eee">Biaya Tagihan</td>
                        <td style="padding: 10px; border-top: 1px solid #eee" colspan="2">: Rp. <?= number_format($Total_Tagihan) ?></td>
                    </tr>
                <?php endif ?>
                <tr>
                    <td style="padding: 10px 10px 10px 25px; border-top: 1px solid #eee">Total Pembayaran</td>
                    <td style="padding: 10px; border-top: 1px solid #eee" colspan="2">: Rp. <?= number_format($Payment->total_pembayaran) ?></td>
                </tr>
                <?php if ($Payment->status == 'Lunas') : ?>
                <tr>
                    <td style="padding: 10px 10px 10px 25px; border-top: 1px solid #eee">Kode Pembayaran</td>
                    <td style="padding: 10px; border-top: 1px solid #eee" colspan="2">: <?= view($Payment->kode_pembayaran) ?></td>
                </tr>
                <?php endif ?>
                <tr>
                    <td style="padding: 10px 10px 10px 25px; border-top: 1px solid #eee">Metode Pembayaran</td>
                    <td style="padding: 10px; border-top: 1px solid #eee" colspan="2">: <?= view($Payment->metode_pembayaran) ?></td>
                </tr>
                <?php if ($Payment->status == 'Menunggu Konfirmasi' or $Payment->status == 'Lunas') : ?>
                    <tr>
                        <td style="padding: 10px 10px 10px 25px; border-top: 1px solid #eee">Pilihan Pembayaran</td>
                        <td style="padding: 10px; border-top: 1px solid #eee" colspan="2">: <?= view($Payment->pilihan_pembayaran) ?></td>
                    </tr>
                    <?php if (!empty($Payment->waktu_pembayaran)) : ?>
                        <tr>
                            <td style="padding: 10px 10px 10px 25px; border-top: 1px solid #eee">Waktu Pembayaran</td>
                            <td style="padding: 10px; border-top: 1px solid #eee" colspan="2">: <?= view($Payment->waktu_pembayaran) ?></td>
                        </tr>
                    <?php endif ?>
                <?php endif ?>
                <tr>
                    <td class="uk-background-muted" style="padding: 10px; border-top: 1px solid #eee" colspan="2"></td>
                </tr>
            </tbody>
        </table>
    <?php endforeach ?>
</body>

</html>
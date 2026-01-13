<?php foreach ($paymentData->result() as $Payment) : ?>
    <table class="table table-bordered">
        <tr>
            <td class="label-primary white align-middle" colspan="3">
                <h5 class="center text-uppercase"><i class="fa fa-money bigger-150 pull-left" style="padding-left: 0.5em"></i>Detail Pembayaran Siswa</h5>
            </td>
        </tr>
        <?php if ($Payment->metode_pembayaran == 'Non-Tunai') : ?>
            <tr>
                <td>Nomor Invoice</td>
                <td colspan="2">#<?= view($Payment->nomor_invoice) ?></td>
            </tr>
            <tr>
                <td>Waktu Terbit Invoice</td>
                <td colspan="2"><?= view($Payment->waktu_terbit_invoice) ?></td>
            </tr>
        <?php endif ?>
        <?php if ($Payment->metode_pembayaran == 'Non-Tunai') : ?>
            <tr>
                <td>Total Biaya Admin</td>
                <td colspan="2">Rp. <?= number_format($Payment->biaya_admin) ?></td>
            </tr>
        <?php endif ?>
        <tr>
            <td class="align-middle" rowspan="2">Total Pembayaran</td>
            <td colspan="2">
                <h4>Rp. <?= number_format($Payment->total_pembayaran) ?></h4>
            </td>
        <tr>
            <td colspan="2"><cite><?= terbilang($Payment->total_pembayaran) ?> Rupiah</cite></td>
        </tr>
        </tr>
        <tr>
            <?php if ($Payment->status == 'Menunggu Pembayaran') { $Class = 'danger'; } elseif ($Payment->status == 'Menunggu Konfirmasi') { $Class = 'primary'; } elseif ($Payment->status == 'Lunas') { $Class = 'success'; } else { $Class = 'warning'; } ?>
            <td>Status Pembayaran</td>
            <td colspan="2" class="text-<?= $Class ?>"><?= view($Payment->status) ?></td>
        </tr>
        <?php if ($Payment->status == 'Lunas') : ?>
            <tr>
                <td class="col-lg-3 col-md-4 col-xs-4">Kode Pembayaran</td>
                <td colspan="2"><?= view($Payment->kode_pembayaran) ?></td>
            </tr>
        <?php endif ?>
        <tr>
            <td class="col-lg-3 col-md-4 col-xs-4">Metode Pembayaran</td>
            <td colspan="2"><?= view($Payment->metode_pembayaran) ?></td>
        </tr>
        <?php if ($Payment->status == 'Menunggu Konfirmasi' or $Payment->status == 'Lunas') : ?>
            <?php if ($Payment->metode_pembayaran == 'Non-Tunai') : ?>
                <tr>
                    <td>Pilihan Pembayaran</td>
                    <td colspan="2">
                        <?php if ($Payment->pilihan_pembayaran != NULL) : ?>
                            <?= view($Payment->pilihan_pembayaran) ?>
                        <?php else : ?>
                            -
                        <?php endif ?>
                    </td>
                </tr>
                <?php if ($Payment->bukti_pembayaran != NULL) : ?>
                    <tr>
                        <td class="align-middle">Bukti Pembayaran</td>
                        <td colspan="2">
                            <a href="#" data-toggle="modal" data-target="#modal-image"><img src="<?= base_url('auth/files?p=' . encryptor('encrypt', config_item('member_media_files') . 'images/payment/') . '&show=' . view($Payment->bukti_pembayaran)) ?>" alt="Bukti pembayaran" style="width: auto; max-width: 270px; max-height: 200px; border: 2px solid rgba(0,0,0,.08)"></a>
                        </td>
                    </tr>
                <?php endif ?>
                <?php if ($Payment->catatan != NULL) : ?>
                    <tr>
                        <td>Keterangan Tambahan</td>
                        <td colspan="2"><cite><?= view($Payment->catatan) ?></cite></td>
                    </tr>
                <?php endif ?>
                <tr>
                    <td>Waktu Pembayaran</td>
                    <td colspan="2"><?= view($Payment->waktu_pembayaran) ?></td>
                </tr>
            <?php endif ?>
        <?php endif ?>
        <?php if ($Payment->status == 'Lunas') : ?>
            <tr>
                <td>Waktu Konfirmasi</td>
                <td colspan="2"><?= view($Payment->waktu_konfirmasi) ?></td>
            </tr>
            <tr>
                <td>Admin Pemroses</td>
                <td colspan="2"><?= view($Payment->nama_staff) ?></td>
            </tr>
        <?php endif ?>
        <?php if ($Payment->status == 'Dibatalkan') : ?>
            <tr>
                <td>Waktu Pembatalan</td>
                <td colspan="2">
                    <?php if ($Payment->waktu_pembatalan != NULL) : ?>
                        <?= view($Payment->waktu_pembatalan) ?>
                    <?php else : ?>
                        -
                    <?php endif ?>
                </td>
            </tr>
            <tr>
                <td>Alasan Pembatalan</td>
                <td colspan="2">
                    <?php if ($Payment->alasan_pembatalan != NULL) : ?>
                        <cite><?= view($Payment->alasan_pembatalan) ?></cite>
                    <?php else : ?>
                        -
                    <?php endif ?>
                </td>
            </tr>
            <tr>
                <td>Admin Pemroses</td>
                <td colspan="2">
                    <?php if ($Payment->nama_staff != NULL) : ?>
                        <?= view($Payment->nama_staff) ?>
                    <?php else : ?>
                        -
                    <?php endif ?>
                </td>
            </tr>
        <?php endif ?>
        <tr>
            <td class="tbl-heading" colspan="3"></td>
        </tr>
    </table>
<?php endforeach ?>
<div class="table-responsive">
    <table class="table table-bordered">
        <tr>
            <td class="label-primary white align-middle" colspan="8">
                <h5 class="center text-uppercase"><i class="fa fa-tag bigger-150 pull-left" style="padding-left: 0.5em"></i>Detail Tagihan Siswa</h5>
            </td>
        </tr>
        <?php if ($billData->num_rows() >= 1) : ?>
            <tr>
                <td colspan="1"></td>
                <td class="tbl-heading">Bulan</td>
                <td class="tbl-heading">Periode Tagihan</td>
                <td class="tbl-heading" colspan="5">Jatuh Tempo</td>
            </tr>
            <tr>
                <td class="col-lg-3 col-md-4 col-xs-4 align-middle" rowspan="<?= $billData->num_rows() + 1 ?>">Pembayaran Tagihan</td>
                <?php foreach ($billData->result() as $Bill) : ?>
                    <tr>
                        <td><?= view($Bill->bulan . ' ' . $Bill->tahun) ?> <a href="<?= base_url('admin_panel/data_tagihan/' . $StudentID . '/detail_tagihan/' . $Bill->id_tagihan) ?>" target="_blank"><i class="fa fa-external-link" title="Lihat Detail Tagihan"></i></a></td>
                        <td><?= view($Bill->periode) ?></td>
                        <td colspan="5"><?= view($Bill->jatuh_tempo) ?></td>
                    </tr>
                <?php endforeach ?>
            </tr>
            <tr>
                <td colspan="8"></td>
            </tr>
            <tr>
                <td colspan="1"></td>
                <td class="tbl-heading">Biaya Tagihan</td>
                <td class="tbl-heading">Jumlah Dibayar</td>
                <td class="tbl-heading">Sisa Tunggakan</td>
                <td class="tbl-heading" colspan="4">Status Tagihan</td>
            </tr>
            <tr>
                <td class="align-middle" rowspan="<?= $billData->num_rows() + 1 ?>">Rincian Tagihan</td>
                <?php foreach ($billData->result() as $Bill) : ?>
                    <?php if ($Bill->status_tagihan == 'Lunas') { $Class = 'text-success'; } else { $Class = 'text-danger'; } ?>
                    <?php if ($Bill->status_tagihan == 'Lunas') { $PaidCost = $Bill->total_biaya; } else { $PaidCost = 0; } ?>
                    <tr>
                        <td><?= number_format($Bill->total_biaya) ?></td>
                        <td><?= number_format($Bill->jumlah_dibayar) ?></td>
                        <td><?= number_format($Bill->sisa_tagihan) ?></td>
                        <td class="<?= $Class ?>" colspan="4"><?= view($Bill->status_tagihan) ?></td>
                    </tr>
                    <?php $SubTotal[]   = $Bill->sisa_tagihan ?>
                <?php endforeach ?>
            </tr>
            <?php $BillCost = array_sum($SubTotal) ?>
            <?php if ($PaymentStatus == 'Menunggu Pembayaran' or $PaymentStatus == 'Menunggu Konfirmasi') : ?>
                <tr>
                    <td class="align-middle" rowspan="2">Total Biaya Tagihan</td>
                    <td colspan="7">Rp. <?= number_format($BillCost) ?></td>
                    <tr>
                        <td colspan="7"><cite><?= terbilang($BillCost) ?> Rupiah</cite></td>
                    </tr>
                </tr>
            <?php endif ?>
        <?php else : ?>
            <tr>
                <td class="text-muted text-uppercase center" colspan="8">Data tagihan tidak ditemukan</td>
            </tr>
        <?php endif ?>
        <tr>
            <td class="tbl-heading" colspan="8"></td>
        </tr>
    </table>
</div>
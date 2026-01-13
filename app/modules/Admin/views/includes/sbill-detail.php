<div class="table-responsive">
    <table class="table table-bordered">
        <tr>
            <td class="label-primary white align-middle" colspan="7">
                <h5 class="center text-uppercase"><i class="fa fa-tag bigger-150 pull-left" style="padding-left: 0.5em"></i>Detail Tagihan Siswa</h5>
            </td>
        </tr>
        <?php if ($billData->num_rows() == 1) : ?>
            <?php foreach ($billData->result() as $Bill) : ?>
                <tr>
                    <td class="col-lg-3 col-md-4 col-xs-4">Kode Tagihan</td>
                    <td colspan="6"><?= view($Bill->kode_tagihan) ?></td>
                </tr>
                <tr>
                    <td>Tagihan Bulan</td>
                    <td colspan="6"><?= view($Bill->bulan_tahun) ?></td>
                </tr>
                <tr>
                    <td>Periode Tagihan</td>
                    <td colspan="6"><?= view($Bill->periode) ?></td>
                </tr>
                <tr>
                    <td>Jatuh Tempo</td>
                    <td colspan="6"><?= date('d', strtotime($Bill->jatuh_tempo)) . ' ' . dateind((date('M', strtotime($Bill->jatuh_tempo)))) . ' ' . date('Y', strtotime($Bill->jatuh_tempo)) ?></td>
                </tr>
                <tr>
                    <td colspan="7"></td>
                </tr>
                <tr>
                    <td colspan="1"></td>
                    <td class="tbl-heading">Nama Tagihan</td>
                    <td class="tbl-heading" colspan="5">Biaya</td>
                </tr>
                <tr>
                    <td class="align-middle" rowspan="10">Rincian Tagihan</td>
                    <?php if ($Bill->tagihan_1 != 0) : ?>
                        <td><?= view($Bill->nama_tagihan_1) ?></td>
                        <td colspan="5">Rp. <?= number_format($Bill->tagihan_1) ?></td>
                    <?php endif ?>
                    <?php for ($i = 2; $i <= 10; $i++) : ?>
                        <?php $BName = "nama_tagihan_" . $i; $BCost = "tagihan_" . $i ?>
                        <tr>
                            <?php if ($Bill->$BCost != 0) : ?>
                                <td><?= view($Bill->$BName) ?></td>
                                <td colspan="5">Rp. <?= number_format($Bill->$BCost) ?></td>
                            <?php endif ?>
                        </tr>
                    <?php endfor ?>
                </tr>
                <tr>
                    <td colspan="7"></td>
                </tr>
                <tr>
                    <td class="align-middle" rowspan="2">Total Biaya Tagihan</td>
                    <td colspan="6">
                        <h5>Rp. <?= number_format($Bill->total_biaya) ?></h5>
                    </td>
                    <tr>
                        <td colspan="6"><cite><?= terbilang($Bill->total_biaya) ?>Rupiah</cite></td>
                    </tr>
                </tr>
                <tr>
                    <td>Jumlah Dibayar</td>
                    <td class="text-success" colspan="6">Rp. <?= number_format($Bill->jumlah_dibayar) ?></td>
                </tr>
                <tr>
                    <td>Sisa Tunggakan</td>
                    <td class="text-danger" colspan="6">Rp. <?= number_format($Bill->sisa_tagihan) ?></td>
                </tr>
                <?php if ($Bill->status_tagihan == 'Lunas') : ?>
                    <tr>
                        <td class="align-middle">Status Tagihan</td>
                        <td class="text-success" colspan="6">
                            <h6><?= view($Bill->status_tagihan) ?> &nbsp;<i class="ace-icon fa fa-check bigger-130"></i></h6>
                        </td>
                    </tr>
                <?php else : ?>
                    <tr>
                        <td class="align-middle">Status Tagihan</td>
                        <td class="text-danger" colspan="6">
                            <h6><?= view($Bill->status_tagihan) ?> &nbsp;<i class="ace-icon fa fa-times bigger-130"></i></h6>
                        </td>
                    </tr>
                <?php endif ?>
                <tr>
                    <td colspan="7"></td>
                </tr>
                <tr>
                    <td colspan="1"></td>
                    <?php for ($i = 1; $i <= 6; $i++) : ?>
                        <td class="tbl-heading">Pembayaran x<?= $i ?></td>
                    <?php endfor ?>
                </tr>
                <tr>
                    <td class="align-middle" rowspan="<?= $billData->num_rows() + 1 ?>">Riwayat Pembayaran</td>
                    <tr>
                        <?php for ($i = 1; $i <= 6; $i++) : ?>
                            <?php $HPayment = "pembayaran_" . $i ?>
                            <td><?= number_format($Bill->$HPayment) ?></td>
                        <?php endfor ?>
                    </tr>
                </tr>
            <?php endforeach ?>
        <?php else : ?>
            <tr>
                <td class="center" colspan="7">Data tagihan tidak ditemukan</td>
            </tr>
        <?php endif ?>
        <tr>
            <td class="tbl-heading" colspan="7"></td>
        </tr>
    </table>
</div>
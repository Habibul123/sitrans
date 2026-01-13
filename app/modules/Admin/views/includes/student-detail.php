<table class="table table-bordered">
    <tbody>
        <tr>
            <td class="label-primary white align-middle" colspan="2">
                <h5 class="center text-uppercase"><i class="fa fa-user bigger-150 pull-left" style="padding-left: 0.5em"></i>Detail Data Siswa</h5>
            </td>
        </tr>
        <?php if ($studentData != FALSE) : ?>
            <?php foreach ($studentData->result() as $Student) : ?>
                <tr>
                    <td class="col-lg-3 col-md-4 col-xs-4">ID Pembayaran</td>
                    <td><?= view($Student->id_pembayaran) ?></td>
                </tr>
                <tr>
                    <td>Nomor Induk Siswa</td>
                    <td><?= view($Student->nis) ?></td>
                </tr>
                <tr>
                    <td>Nama Lengkap</td>
                    <td><?= view($Student->nama_siswa) ?></td>
                </tr>
                <tr>
                    <td>Nama Kelas</td>
                    <td><?= view($Student->nama_kelas . ' ' . $Student->jurusan) ?></td>
                </tr>
                <tr>
                    <td>Tahun Ajaran</td>
                    <td><?= view($Student->tahun_ajaran) ?></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <?php if ($Student->jenis_kelamin == 'L') {
                        $Gender = 'Laki-Laki';
                    } else {
                        $Gender = 'Perempuan';
                    } ?>
                    <td><?= $Gender ?></td>
                </tr>
                <tr>
                    <td>Tempat Tanggal lahir</td>
                    <td><?= view($Student->tempat_lahir . ', ' . $Student->tanggal_lahir) ?></td>
                </tr>
                <tr>
                    <td>Nomor Handphone</td>
                    <td><?= view($Student->nomor_hp) ?></td>
                </tr>
                <tr>
                    <td>Alamat Email</td>
                    <td><?= view($Student->alamat_email) ?></td>
                </tr>
            <?php endforeach ?>
        <?php else : ?>
            <tr>
                <td class="center" colspan="7">Data siswa tidak ditemukan</td>
            </tr>
        <?php endif ?>
        <tr>
            <td class="tbl-heading" colspan="2"></td>
        </tr>
    </tbody>
</table>
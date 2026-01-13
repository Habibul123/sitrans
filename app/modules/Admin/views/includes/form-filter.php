<div class="tabbable">
    <div class="widget-box transparent">
        <ul class="nav nav-tabs padding-0 tab-size-bigger">
            <li class="active">
                <a data-toggle="tab" id="ButtonTab" style="cursor: pointer">
                    Cari/Saring
                </a>
            </li>
        </ul>
        <div class="tab-content" id="SearchTab" style="display: none">
            <div class="tab-pane fade in active">
                <form class="form-inline" id="SearchForm">
                    <div class="form-group form-inline" style="margin-right: 2em">
                        <label class="control-label">ID Pembayaran</label>
                        <div>
                            <input name="StudentPID" id="StudentPID" class="form-control" type="text" maxlength="32">
                        </div>
                    </div>
                    <?php if ($NisDisabled == FALSE) : ?>
                        <div class="form-group form-inline" style="margin-right: 2em">
                            <label class="control-label">NIS</label>
                            <div>
                                <input name="StudentNIS" id="StudentNIS" class="form-control" type="text" maxlength="32">
                            </div>
                        </div>
                    <?php endif ?>
                    <div class="form-group form-inline" style="margin-right: 2em">
                        <label class="control-label">Nama Lengkap</label>
                        <div>
                            <input name="StudentName" id="StudentName" class="form-control" type="text" maxlength="64">
                        </div>
                    </div>
                    <div class="form-group form-inline" style="margin-right: 2em">
                        <label class="control-label">Nama Kelas</label>
                        <div>
                            <?php if ($classname->num_rows() >= 1) : ?>
                                <select class="form-control" name="ClassName" id="ClassName" style="min-width: 120px;">
                                    <option value=""></option>
                                    <?php foreach ($classname->result() as $Class) : ?>
                                        <option value="<?= view($Class->nama_kelas) ?>"><?= view($Class->nama_kelas) ?></option>
                                    <?php endforeach ?>
                                </select>
                            <?php else : ?>
                                <input type="text" name="ClassName" class="form-control">
                            <?php endif ?>
                        </div>
                    </div>
                    <div class="form-group form-inline" style="margin-right: 2em">
                        <label class="control-label">Nama Jurusan</label>
                        <div>
                            <?php if ($classmajor->num_rows() >= 1) : ?>
                                <select class="form-control" name="ClassMajor" id="ClassMajor" style="min-width: 120px;">
                                    <option value=""></option>
                                    <?php foreach ($classmajor->result() as $Class) : ?>
                                        <option value="<?= view($Class->jurusan) ?>"><?= view($Class->jurusan) ?></option>
                                    <?php endforeach ?>
                                </select>
                            <?php else : ?>
                                <input type="text" name="ClassMajor" class="form-control">
                            <?php endif ?>
                        </div>
                    </div>
                    <div class="form-group form-inline" style="margin-right: 2em">
                        <label class="control-label">Tahun Ajaran</label>
                        <?php $StartYear = date('Y') - 1;
                        $EndYear = date('Y') + 5 ?>
                        <div>
                            <?php if ($classyear->num_rows() >= 1) : ?>
                                <select class="form-control" name="ClassYear" id="ClassYear">
                                    <option value=""></option>
                                    <?php foreach ($classyear->result() as $Class) : ?>
                                        <option value="<?= view($Class->tahun_ajaran) ?>"><?= view($Class->tahun_ajaran) ?></option>
                                    <?php endforeach ?>
                                </select>
                            <?php else : ?>
                                <select class="form-control" name="ClassYear" id="ClassYear">
                                    <option value=""></option>
                                    <?php for ($i = $StartYear; $i <= $EndYear; $i++) { ?>
                                        <option value="<?= $i ?>/<?= $i + 1 ?>"><?= $i ?>/<?= $i + 1 ?></option>
                                    <?php } ?>
                                </select>
                            <?php endif ?>
                        </div>
                    </div>
                    <div class="space-10"></div>
                    <div class="form-group">
                        <div>
                            <button class="btn btn-sm btn-primary" type="button" id="button-search"><i class="ace-icon fa fa-search bigger-110"></i> Cari Data</button>
                            <button class="btn btn-sm btn-default" type="button" id="button-reset"><i class="ace-icon fa fa-undo bigger-110"></i>Reset Form</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
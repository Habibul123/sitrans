<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
	<div id="sidebar" class="sidebar responsive ace-save-state">
		<?php $this->load->view('Admin/includes/nav_laporan') ?>
		<div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
			<i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
		</div>
	</div>
	<div class="main-content">
		<div class="main-content-inner">
			<div class="breadcrumbs ace-save-state" id="breadcrumbs">
				<ul class="breadcrumb">
					<li>
						<i class="ace-icon fa fa-print blue"></i>
						Cetak Laporan
					</li>
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<div class="row">
					<div class="col-xs-12">
						<div class="tab-content col-md-6">
							<h5 class="header blue bolder"><i class="fa fa-print"></i> Cetak Data Laporan</h5>
							<form method="POST" action="<?= base_url('admin_panel/laporan/proses') ?>">
								<div class="form-group">
									<label class="control-label">Pilih Jenis Laporan <span class="text-danger">*</span></label>
									<div>
										<select name="DataLaporan" class="form-control" id="ReportType" required>
											<option value="<?= set_value('DataLaporan') ?>"><?= set_value('DataLaporan') ?></option>
											<option value="type-at">Riwayat Transaksi</option>
											<option value="type-ps">Pembayaran Siswa</option>
											<option value="type-ts">Tagihan Siswa</option>
											<option value="type-lt">Pembayaran Label Tagihan</option>
											<option value="type-rt">Rekap Tagihan Perkelas</option>
											<option value="type-rp">Rekap Pendapatan</option>
										</select>
									</div>
									<?= '<span class="text-danger">' . form_error('DataLaporan') . '</span>' ?>
								</div>
								<div class="alert alert-info f-1" id="A_BillTag" style="display: none;">
									<i class="ace-icon fa fa-exclamation-circle bigger-110"></i> Mencetak laporan pembayaran yang terdapat label tagihan yang dipilih.
								</div>
								<div class="form-group" id="F_BillTag" style="display: none">
									<label class="control-label">Pilih Label Tagihan <span class="text-danger">*</span></label>
									<div>
										<?php if ($billtagData->num_rows() >= 1) : ?>
											<select class="form-control" name="BillTag">
												<option value="<?= set_value('BillTag') ?>"><?= set_value('BillTag') ?></option>
												<?php foreach ($billtagData->result() as $BillTag) : ?>
													<option value="<?= view($BillTag->kode_tagihan) ?>"><?= view($BillTag->kode_tagihan . ' -- ' . $BillTag->nama_tagihan . ' -- ' . $BillTag->total_biaya) ?></option>
												<?php endforeach ?>
											</select>
										<?php else : ?>
											<input name="BillTag" class="form-control" type="text" maxlength="16" placeholder="Masukan Kode Label Tagihan">
										<?php endif ?>
									</div>
									<?= '<span class="text-danger">' . form_error('BillTag') . '</span>' ?>
								</div>
								<div class="form-group" id="F_Class" style="display: none">
									<label class="control-label">Pilih Kelas <span class="text-danger">*</span></label>
									<div>
										<?php if ($classData->num_rows() >= 1) : ?>
											<select class="form-control" name="ClassCode" id="F_ClassCode">
												<option value="<?= set_value('ClassCode') ?>"><?= set_value('ClassCode') ?></option>
												<option value="Semua" id="F_AllClass" style="display: none">Semua</option>
												<?php foreach ($classData->result() as $Class) : ?>
													<option value="<?= view($Class->kode_kelas) ?>"><?= view($Class->nama_kelas . ' -- ' . $Class->jurusan . ' -- ' . $Class->tahun_ajaran) ?></option>
												<?php endforeach ?>
											</select>
										<?php else : ?>
											<input name="ClassCode" class="form-control" type="text" maxlength="16" placeholder="Masukan Kode Kelas">
										<?php endif ?>
									</div>
									<?= '<span class="text-danger">' . form_error('ClassCode') . '</span>' ?>
								</div>
								<?php if ($studentData >= 1) : ?>
									<div class="form-group" id="StudentName" style="display: none">
										<label class="control-label">Pilih Siswa/i <span class="text-danger">*</span></label>
										<div>
											<select class="form-control" name="StudentID" id="F_StudentID">
												<option value="<?= set_value('StudentID') ?>"><?= set_value('StudentID') ?></option>
											</select>
										</div>
										<?= '<span class="text-danger">' . form_error('StudentID') . '</span>' ?>
									</div>
								<?php endif ?>
								<div class="form-group" id="F_Trans1" style="display: none">
									<label class="control-label">Status Transaksi <span class="text-danger">*</span></label>
									<div style="margin-top: 0.5em">
										<label style="margin-right: 1em">
											<input type="radio" class="ace" name="StatusTrans" value="Semua" checked>
											<span class="lbl"> Semua</span>
										</label>
										<label style="margin-right: 1em">
											<input type="radio" class="ace" name="StatusTrans" value="Berhasil">
											<span class="lbl"> Berhasil</span>
										</label>
										<label style="margin-right: 1em">
											<input type="radio" class="ace" name="StatusTrans" value="Dibatalkan">
											<span class="lbl"> Dibatalkan</span>
										</label>
									</div>
									<?= '<span class="text-danger">' . form_error('StatusTrans') . '</span>' ?>
								</div>
								<div class="form-group" id="F_Bill1" style="display: none">
									<label class="control-label">Pilih Status Tagihan <span class="text-danger">*</span></label>
									<div style="margin-top: 0.5em">
										<label style="margin-right: 1em">
											<input type="radio" class="ace" name="billStatus" value="Semua" checked>
											<span class="lbl"> Semua</span>
										</label>
										<label style="margin-right: 1em">
											<input type="radio" class="ace" name="billStatus" value="Lunas">
											<span class="lbl"> Lunas</span>
										</label>
										<label style="margin-right: 1em">
											<input type="radio" class="ace" name="billStatus" value="Belum Lunas">
											<span class="lbl"> Belum Lunas</span>
										</label>
									</div>
									<?= '<span class="text-danger">' . form_error('billStatus') . '</span>' ?>
								</div>
								<div class="form-group" id="F_Bill2" style="display: none">
									<label class="control-label">Periode Tagihan <span class="text-danger">*</span></label>
									<?php $StartYear = date('Y') - 1;
									$EndYear = date('Y') + 5 ?>
									<div>
										<select class="form-control" name="billPeriod" required>
											<?php if ($billPeriod->num_rows() > 1) : ?>
												<option value="Semua">Semua</option>
												<?php foreach ($billPeriod->result() as $Bill) : ?>
													<option value="<?= view($Bill->periode) ?>"><?= view($Bill->periode) ?></option>
												<?php endforeach ?>
											<?php elseif ($billPeriod->num_rows() <= 1) : ?>
												<?php foreach ($billPeriod->result() as $Bill) : ?>
													<option value="<?= view($Bill->periode) ?>"><?= view($Bill->periode) ?></option>
												<?php endforeach ?>
											<?php endif ?>
										</select>
									</div>
									<?= '<span class="text-danger">' . form_error('billPeriod') . '</span>' ?>
								</div>
								<div class="form-group" id="F_IncomePeriod" style="display: none">
									<label class="control-label">Periode Pendapatan <span class="text-danger">*</span></label>
									<div>
										<div style="margin-top: 0.5em">
											<label style="margin-right: 1em">
												<input type="radio" class="ace IncomePeriod" name="IncomePeriod" value="Harian" checked>
												<span class="lbl"> Harian</span>
											</label>
											<label style="margin-right: 1em">
												<input type="radio" class="ace IncomePeriod" name="IncomePeriod" value="Bulanan">
												<span class="lbl"> Bulanan</span>
											</label>
											<label style="margin-right: 1em">
												<input type="radio" class="ace IncomePeriod" name="IncomePeriod" value="Tahunan">
												<span class="lbl"> Tahunan</span>
											</label>
										</div>
									</div>
									<?= '<span class="text-danger">' . form_error('IncomePeriod') . '</span>' ?>
								</div>
								<div class="form-group" id="F_IncomePerDay" style="display: none">
									<label for="date-picker-3">Pilih Tanggal <span class="text-danger">*</span></label>
									<div class="input-group">
										<input type="text" name="IncomePerDay" class="form-control date-picker" id="date-picker-3" maxlength="10" autocomplete="off" data-date-format="yyyy-mm-dd">
										<span class="input-group-addon">
											<i class="fa fa-calendar bigger-110"></i>
										</span>
									</div>
									<?= '<br /><span class="text-danger">' . form_error('IncomePerDay') . '</span>' ?>
								</div>
								<div class="form-group" id="F_IncomePerMonth" style="display: none">
									<label class="control-label">Pilih Bulan <span class="text-danger">*</span></label>
									<div>
										<select class="form-control" name="IncomePerMonth" id="IncomePerMonth">
											<option value="<?= set_value('IncomePerMonth') ?>"><?= set_value('IncomePerMonth') ?></option>
											<option value="01">Januari</option>
											<option value="02">Februari</option>
											<option value="03">Maret</option>
											<option value="04">April</option>
											<option value="05">Mei</option>
											<option value="06">Juni</option>
											<option value="07">Juli</option>
											<option value="08">Agustus</option>
											<option value="09">September</option>
											<option value="10">Oktober</option>
											<option value="11">November</option>
											<option value="12">Desember</option>
										</select>
									</div>
									<?= '<br /><span class="text-danger">' . form_error('IncomePerMonth') . '</span>' ?>
								</div>
								<div class="form-group" id="F_IncomeYear" style="display: none">
									<label class="control-label">Pilih Tahun <span class="text-danger">*</span></label>
									<div>
										<?php if ($Paymentyear->num_rows() >= 1) : ?>
											<select class="form-control" name="IncomeYear">
												<option value="<?= set_value('IncomeYear') ?>"><?= set_value('IncomeYear') ?></option>
												<?php foreach ($Paymentyear->result() as $Payment) : ?>
													<option value="<?= view($Payment->tahun_pembayaran) ?>"><?= view($Payment->tahun_pembayaran) ?></option>
												<?php endforeach ?>
											</select>
										<?php else : ?>
											<input name="IncomeYear" class="form-control" type="text" maxlength="4" placeholder="Masukan Tahun">
										<?php endif ?>
									</div>
									<?= '<span class="text-danger">' . form_error('IncomeYear') . '</span>' ?>
								</div>
								<div class="form-group form-inline" id="F_Date" style="display: none">
									<label class="control-label">Periode Laporan <span class="text-danger">*</span></label>
									<div class="input-daterange input-group">
										<input type="text" name="dateFrom" class="form-control" id="date-picker-1" maxlength="10" autocomplete="off" data-date-format="yyyy-mm-dd">
										<span class="input-group-addon">
											<i class="fa fa-exchange"></i>
										</span>
										<input type="text" name="dateTo" class="form-control" id="date-picker-2" maxlength="10" autocomplete="off" data-date-format="yyyy-mm-dd">
									</div>
									<?= '<span class="text-danger">' . form_error('dateFrom') . '</span>' ?>
									<?= '<br /><span class="text-danger">' . form_error('dateTo') . '</span>' ?>
								</div>
								<div class="form-group form-inline" id="F_PType" style="display: none">
									<label class="control-label">Cetak Laporan Dari <span class="text-danger">*</span></label>
									<div style="margin-top: 0.5em">
										<label style="margin-right: 1em">
											<input type="radio" class="ace" name="printType" value="type-1" checked>
											<span class="lbl"> Akun Saya</span>
										</label>
										<label style="margin-right: 1em">
											<input type="radio" class="ace" name="printType" value="type-2">
											<span class="lbl"> Seluruh Akun</span>
										</label>
									</div>
								</div>
								<div class="form-group">
									<button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-print bigger-110"></i> Cetak Data Laporan</button>
									<button type="button" class="btn btn-sm" onClick="window.location.reload()"><i class="ace-icon fa fa-undo bigger-110"></i>Reset Form</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<?php $this->load->view('Admin/includes/datepicker') ?>
<script>
	var APP_URL = "<?= base_url('admin_panel/data_siswa/ajax/get') ?>";

	$('#date-picker-1').datepicker({
		autoclose: true,
		todayHighlight: true
	});

	$('#date-picker-2').datepicker({
		autoclose: true,
		todayHighlight: true
	});

	$('#date-picker-3').datepicker({
		autoclose: true,
		todayHighlight: true
	});

	$(document).ready(function() {

		$('#ReportType').change(function() {

			if ($(this).val() == '') {

				$('#A_BillTag').hide();
				$('#F_BillTag').hide();
				$('#F_Trans1').hide();
				$('#F_Paym1').hide();
				$('#F_Paym2').hide();
				$('#F_Bill1').hide();
				$('#F_Bill2').hide();
				$('#F_Class').hide();
				$('#F_AllClass').hide();
				$('#F_Date').hide();
				$('#F_PType').hide();
				$('#F_Period').hide();
				$('#F_IncomePeriod').hide();
				$('#F_IncomePerMonth').hide();
				$('#F_IncomeYear').hide();
				$('#F_IncomePerDay').hide();
				$('#StudentName').hide();
			}

			if ($(this).val() == 'type-at') {

				$('#A_BillTag').hide();
				$('#F_BillTag').hide();
				$('#F_Trans1').show();
				$('#F_Paym1').hide();
				$('#F_Paym2').hide();
				$('#F_Bill1').hide();
				$('#F_Bill2').hide();
				$('#F_Class').show();
				$('#F_AllClass').show();
				$('#F_Date').show();
				$('#F_PType').show();
				$('#F_Period').hide();
				$('#F_IncomePeriod').hide();
				$('#F_IncomePerMonth').hide();
				$('#F_IncomeYear').hide();
				$('#F_IncomePerDay').hide();
			}

			if ($(this).val() == 'type-ps') {

				$('#A_BillTag').hide();
				$('#F_BillTag').hide();
				$('#F_Paym1').show();
				$('#F_Paym2').show();
				$('#F_Trans1').hide();
				$('#F_Bill1').hide();
				$('#F_Bill2').hide();
				$('#F_Class').show();
				$('#F_AllClass').show();
				$('#F_Date').show();
				$('#F_PType').show();
				$('#F_Period').hide();
				$('#F_IncomePeriod').hide();
				$('#F_IncomePerMonth').hide();
				$('#F_IncomeYear').hide();
				$('#F_IncomePerDay').hide();
			}

			if ($(this).val() == 'type-ts') {

				$('#A_BillTag').hide();
				$('#F_BillTag').hide();
				$('#F_Bill1').show();
				$('#F_Bill2').show();
				$('#F_Trans1').hide();
				$('#F_Paym1').hide();
				$('#F_Paym2').hide();
				$('#F_Class').show();
				$('#F_AllClass').show();
				$('#F_Date').hide();
				$('#F_PType').hide();
				$('#F_Period').hide();
				$('#F_IncomePeriod').hide();
				$('#F_IncomePerMonth').hide();
				$('#F_IncomeYear').hide();
				$('#F_IncomePerDay').hide();
			}

			if ($(this).val() == 'type-lt') {

				$('#A_BillTag').show();
				$('#F_BillTag').show();
				$('#F_Bill1').hide();
				$('#F_Bill2').hide();
				$('#F_Trans1').hide();
				$('#F_Paym1').hide();
				$('#F_Paym2').hide();
				$('#F_Class').show();
				$('#F_AllClass').show();
				$('#F_Date').show();
				$('#F_PType').show();
				$('#F_Period').hide();
				$('#F_IncomePeriod').hide();
				$('#F_IncomePerMonth').hide();
				$('#F_IncomeYear').hide();
				$('#F_IncomePerDay').hide();
			}

			if ($(this).val() == 'type-rt') {

				$('#A_BillTag').hide();
				$('#F_BillTag').hide();
				$('#F_Bill1').hide();
				$('#F_Bill2').hide();
				$('#F_Trans1').hide();
				$('#F_Paym1').hide();
				$('#F_Paym2').hide();
				$('#F_Class').show();
				$('#F_AllClass').hide();
				$('#F_Date').hide();
				$('#F_PType').hide();
				$('#F_Period').hide();
				$('#F_IncomePeriod').hide();
				$('#F_IncomePerMonth').hide();
				$('#F_IncomeYear').hide();
				$('#F_IncomePerDay').hide();
			}

			if ($(this).val() == 'type-rp') {

				$('#A_BillTag').hide();
				$('#F_BillTag').hide();
				$('#F_Bill1').hide();
				$('#F_Bill2').hide();
				$('#F_Trans1').hide();
				$('#F_Paym1').hide();
				$('#F_Paym2').hide();
				$('#F_Class').show();
				$('#F_AllClass').show();
				$('#F_Date').hide();
				$('#F_PType').show();
				$('#F_Period').show();
				$('#F_IncomePeriod').show();
				$('#F_IncomePerDay').show();
			}
		});
	});

	$(document).ready(function() {

		$('.IncomePeriod').change(function() {

			if ($(this).val() == "Harian") {

				$('#F_Class').show();
				$('#F_AllClass').show();
				$('#F_Date').hide();
				$('#F_IncomePerMonth').hide();
				$('#F_IncomeYear').hide();
				$('#F_IncomePerDay').show();
			}

			if ($(this).val() == "Bulanan") {

				$('#F_Class').show();
				$('#F_AllClass').show();
				$('#F_Date').hide();
				$('#F_IncomePerDay').hide();
				$('#F_IncomePerMonth').show();
				$('#F_IncomeYear').show();
			}

			if ($(this).val() == "Tahunan") {

				$('#F_Class').show();
				$('#F_AllClass').show();
				$('#F_Date').hide();
				$('#F_IncomePerDay').hide();
				$('#F_IncomePerMonth').hide();
				$('#F_IncomeYear').show();
			}
		});
	});

	$(document).ready(function() {

		$('#F_ClassCode').change(function() {

			var kode_kelas = $(this).val();

			if (kode_kelas != 'Semua') {

				$('#StudentName').show();

				$.ajax({
					url: APP_URL,
					method: "POST",
					data: {
						kode_kelas: kode_kelas
					},
					async: false,
					dataType: 'json',
					success: function(data) {

						if (data.length >= 1) {

							var html = '<option value="Semua">Semua</option>';

							$("#button-proses").prop("disabled", false);

						} else {

							var html = '<option value="">Tidak Ada Data</option>';

							$("#button-proses").prop("disabled", true);
						}

						var i;

						for (i = 0; i < data.length; i++) {
							html += '<option value="' + data[i].id_siswa + '">' + data[i].nama_siswa + '</option>';
						}

						$('#F_StudentID').html(html);
					}
				});

			} else {

				$('#StudentName').hide();
			}
		});
	});
</script>
</body>

</html>
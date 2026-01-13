<?php $this->load->view('Admin/includes/header') ?>
<div class="main-container ace-save-state" id="main-container">
	<div id="sidebar" class="sidebar responsive ace-save-state">
		<?php $this->load->view('Admin/includes/nav_data_tagihan') ?>
		<div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
			<i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
		</div>
	</div>
	<div class="main-content">
		<div class="main-content-inner">
			<div class="breadcrumbs ace-save-state" id="breadcrumbs">
				<ul class="breadcrumb">
					<li>
						<i class="ace-icon fa fa-tag blue"></i>
						Data Tagihan
					</li>
					<li>
						Tambah Tagihan
					</li>
				</ul>
			</div>
			<?php $this->load->view('Admin/includes/alert') ?>
			<div class="page-content">
				<div class="btn-group">
					<button class="btn btn-sm btn-default" onclick="window.location.href='<?= base_url('admin_panel/data_tagihan') ?>'"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
				</div>
				<div class="hr hr8 hr-double hr-dotted"></div>
				<div class="row">
					<div class="col-xs-12">
						<div class="tab-content col-md-6">
							<h4 class="header blue bolder"><i class="fa fa-tag"></i> Tambah Data Tagihan</h4>
							<div class="widget-main">
								<form method="POST" action="<?= base_url('admin_panel/data_tagihan/add/proses') ?>" onsubmit="DisableButton()">
									<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
									<?php if ($studentData->num_rows() >= 1 and $classData->num_rows() >= 1) : ?>
										<div class="form-group">
											<label class="control-label">Pilih Kelas <span class="text-danger">*</span></label>
											<div>
												<select class="form-control" name="v_ClassCode" id="v_ClassCode" required>
													<option value="<?= set_value('kode_kelas') ?>"><?= set_value('kode_kelas') ?></option>
													<?php foreach ($classData->result() as $Class) : ?>
														<option value="<?= view($Class->kode_kelas) ?>"><?= view($Class->tahun_ajaran . ' -- ' . $Class->nama_kelas . ' -- ' . $Class->jurusan) ?></option>
													<?php endforeach ?>
												</select>
											</div>
											<?= '<span class="text-danger">' . form_error('v_ClassCode') . '</span>' ?>
										</div>
										<div class="space-10"></div>
										<div class="form-group" id="F_StudentID" style="display: none">
											<label class="control-label">Pilih Siswa/i <span class="text-danger">*</span></label>
											<div>
												<input type="hidden" name="form_1" required value="<?= encryptor('encrypt', 'otomatis') ?>">
												<select class="form-control" name="v_StudentID" id="v_StudentID" required>
													<option value="<?= set_value('v_StudentID') ?>"><?= set_value('v_StudentID') ?></option>
												</select>
											</div>
											<?= '<span class="text-danger">' . form_error('v_StudentID') . '</span>' ?>
										</div>
										<div class="space-10"></div>
										<div class="alert alert-danger f-1" id="alert-1" style="display: none">
											<i class="ace-icon fa fa-exclamation-circle bigger-130"></i> Data siswa tidak ditemukan untuk data kelas yang dipilih, disarankan menambah data siswa terlebih dahulu.
										</div>
									<?php else : ?>
										<div class="space-10"></div>
										<div class="alert alert-danger f-1"><i class="ace-icon fa fa-exclamation-circle"></i> Tidak ada data siswa atau data kelas ditemukan, disarankan menambah data siswa/kelas terlebih dahulu.</div>
										<div class="form-group">
											<label class="control-label">ID Siswa/i <span class="text-danger">*</span></label>
											<div>
												<input type="hidden" name="form_1" required value="<?= encryptor('encrypt', 'manual') ?>">
												<input name="v_StudentID" class="form-control" type="text" required maxlength="16" value="<?= set_value('v_StudentID') ?>">
											</div>
											<?= '<span class="text-danger">' . form_error('v_StudentID') . '</span>' ?>
										</div>
										<div class="space-10"></div>
										<div class="form-group">
											<label class="control-label">ID Pembayaran</label>
											<div>
												<input name="v_PaymentID" class="form-control" type="text" maxlength="16" value="<?= set_value('v_PaymentID') ?>">
											</div>
											<?= '<span class="text-danger">' . form_error('v_PaymentID') . '</span>' ?>
										</div>
										<div class="space-10"></div>
										<div class="form-group">
											<label class="control-label">Nama Siswa/i <span class="text-danger">*</span></label>
											<div>
												<input name="v_StudentName" class="form-control" type="text" required maxlength="32" value="<?= set_value('v_StudentName') ?>">
											</div>
											<?= '<span class="text-danger">' . form_error('v_StudentName') . '</span>' ?>
										</div>
										<div class="space-10"></div>
										<div class="form-group">
											<label class="control-label">Nama Kelas <span class="text-danger">*</span></label>
											<div>
												<input name="v_ClassName" class="form-control" type="text" required maxlength="16" value="<?= set_value('v_ClassName') ?>">
											</div>
											<?= '<span class="text-danger">' . form_error('v_ClassName') . '</span>' ?>
										</div>
										<div class="space-10"></div>
										<div class="form-group">
											<label class="control-label">Jurusan</label>
											<div>
												<input name="v_ClassMajor" class="form-control" type="text" maxlength="32" value="<?= set_value('v_ClassMajor') ?>">
											</div>
											<?= '<span class="text-danger">' . form_error('v_ClassMajor') . '</span>' ?>
										</div>
										<div class="space-10"></div>
										<div class="form-group">
											<label class="control-label">Tahun Ajaran <span class="text-danger">*</span></label>
											<div>
												<?php $EndYear = date('Y') + 6 ?>
												<select class="form-control" name="v_ClassYear" required>
													<option value="<?= set_value('v_ClassYear') ?>"><?= set_value('v_ClassYear') ?></option>
													<?php for ($Looping = date('Y') - 1; $Looping <= $EndYear; $Looping++) : ?>
														<option value="<?= $Looping ?>/<?= $Looping + 1 ?>"><?= $Looping ?>/<?= $Looping + 1 ?></option>
													<?php endfor ?>
												</select>
											</div>
											<?= '<span class="text-danger">' . form_error('v_ClassYear') . '</span>' ?>
										</div>
										<div class="space-10"></div>
										<div class="form-group">
											<label class="control-label">Kode Kelas</label>
											<div>
												<input name="v_ClassCode" class="form-control" type="text" maxlength="16" value="<?= set_value('v_ClassCode') ?>">
											</div>
											<?= '<span class="text-danger">' . form_error('v_ClassCode') . '</span>' ?>
										</div>
									<?php endif ?>
									<div class="space-10"></div>
									<div class="form-group">
										<label class="control-label">Jenis Tagihan <span class="text-danger">*</span></label>
										<div>
											<select class="form-control" name="v_BillRecurring" id="v_BillRecurring" required onchange="DisableForm2()">
												<option value="<?= set_value('status_tagihan') ?>"><?= set_value('v_BillRecurring') ?></option>
												<option value="Hanya Sekali">Hanya Sekali</option>
												<option value="Setiap 1 Bulan Sekali">Setiap Bulan</option>
											</select>
										</div>
										<?= '<span class="text-danger">' . form_error('v_BillRecurring') . '</span>' ?>
									</div>
									<div class="space-10"></div>
									<div class="form-group">
										<label class="control-label">Jangka Waktu Tagihan</label>
										<div>
											<select class="form-control" name="v_TimePeriod" id="v_TimePeriod" required>
												<option value="<?= set_value('v_TimePeriod') ?>"><?= set_value('v_TimePeriod') ?></option>
												<option value="1 Bulan">1 Bulan</option>
												<option value="2 Bulan">2 Bulan</option>
												<option value="3 Bulan">3 Bulan</option>
												<option value="4 Bulan">4 Bulan</option>
												<option value="5 Bulan">5 Bulan</option>
												<option value="1 Semester">1 Semester</option>
												<option value="2 Semester">2 Semester</option>
											</select>
										</div>
										<?= '<span class="text-danger">' . form_error('v_TimePeriod') . '</span>' ?>
									</div>
									<div class="space-10"></div>
									<div class="form-group">
										<label class="control-label"><span id="text_1" style="display: none">Tagihan Untuk </span><span id="text_2" style="display: none">Mulai Pada </span>Bulan <span class="text-danger">*</span></label>
										<div>
											<select class="form-control" name="v_Month" required>
												<option value="<?= set_value('v_Month') ?>"><?= set_value('v_Month') ?></option>
												<option value="1">Januari</option>
												<option value="2">Februari</option>
												<option value="3">Maret</option>
												<option value="4">April</option>
												<option value="5">Mei</option>
												<option value="6">Juni</option>
												<option value="7">Juli</option>
												<option value="8">Agustus</option>
												<option value="9">September</option>
												<option value="10">Oktober</option>
												<option value="11">November</option>
												<option value="12">Desember</option>
											</select>
										</div>
										<?= '<span class="text-danger">' . form_error('v_Month') . '</span>' ?>
									</div>
									<div class="space-10"></div>
									<div class="form-group">
										<label class="control-label">Tahun <span class="text-danger">*</span></label>
										<div>
											<?php $EndYear = date('Y') + 6 ?>
											<select class="form-control" name="v_Year" required>
												<option value="<?= set_value('v_Year') ?>"><?= set_value('v_Year') ?></option>
												<?php for ($Looping = date('Y') - 1; $Looping <= $EndYear; $Looping++) : ?>
													<option value="<?= $Looping ?>"><?= $Looping ?></option>
												<?php endfor ?>
											</select>
										</div>
										<?= '<span class="text-danger">' . form_error('v_Year') . '</span>' ?>
									</div>
									<div class="space-10"></div>
									<div class="form-group">
										<label class="control-label">Periode Tagihan <span class="text-danger">*</span></label>
										<div>
											<select class="form-control" name="v_BillPeriod" required>
												<option value="<?= set_value('v_BillPeriod') ?>"><?= set_value('v_BillPeriod') ?></option>
												<?php for ($Looping = date('Y') - 1; $Looping <= $EndYear; $Looping++) : ?>
													<option value="<?= $Looping ?>/<?= $Looping + 1 ?>"><?= $Looping ?>/<?= $Looping + 1 ?></option>
												<?php endfor ?>
											</select>
										</div>
										<?= '<span class="text-danger">' . form_error('v_BillPeriod') . '</span>' ?>
									</div>
									<div class="space-10"></div>
									<div class="form-group">
										<label class="control-label">Tanggal Jatuh Tempo <span class="text-danger">*</span></label>
										<?php if ($DueDate >= 1) : ?>
											<div>
												<input name="v_DueDate" class="form-control" type="text" required readonly value="<?= view($DueDate) ?>">
											</div>
											<?php if ($this->session->userdata('userRole') == 'Administrator') : ?>
												<p class="text-danger" style="margin-top: 1em">Untuk merubah default tanggal jatuh tempo tagihan, silahkan buka Sistem Umum <i class="fa fa-arrow-right"></i> Pengaturan Sistem</p>
											<?php else : ?>
												<p class="text-danger" style="margin-top: 1em">Tanggal jatuh tempo tagihan telah ditentukan oleh Administrator</p>
											<?php endif ?>
										<?php else : ?>
											<div>
												<select class="form-control" name="v_DueDate" required>
													<option value="<?= set_value('v_DueDate') ?>"><?= set_value('v_DueDate') ?></option>
													<?php for ($Looping = 1; $Looping <= 31; $Looping++) : ?>
														<option value="<?= $Looping ?>"><?= $Looping ?></option>
													<?php endfor ?>
												</select>
											</div>
										<?php endif ?>
										<?= '<span class="text-danger">' . form_error('v_DueDate') . '</span>' ?>
									</div>
									<div class="space-10"></div>
									<?php if ($billtagData->num_rows() == 0) : ?>
										<div class="alert alert-danger">Tidak ada label tagihan ditemukan, silahkan masukan total biaya serta nama tagihan.</div>
									<?php endif ?>
									<div class="form-group">
										<label class="control-label">Tagihan 1 <span class="text-danger">*</span></label>
										<div>
											<?php if ($billtagData->num_rows() >= 1) : ?>
												<input type="hidden" name="form_2" value="<?= encryptor('encrypt', 'otomatis') ?>">
												<select class="form-control" name="Bill_1" required>
													<option value="<?= set_value('Bill_1') ?>"><?= set_value('Bill_1') ?></option>
													<?php foreach ($billtagData->result() as $BillTag) : ?>
														<option value="<?= view($BillTag->kode_tagihan) ?>"><?= view($BillTag->kode_tagihan . ' -- ' . $BillTag->nama_tagihan . ' -- Rp. ' . number_format($BillTag->total_biaya)) ?></option>
													<?php endforeach ?>
												</select>
											<?php else : ?>
												<div style="padding: 10px; background: #f2f2f2">
													<input type="hidden" name="form_2" value="<?= encryptor('encrypt', 'manual') ?>">
													<input name="BillName_1" class="form-control" type="text" placeholder="Nama tagihan" required value="<?= set_value('BillName_1') ?>">
													<br />
													<input name="Bill_1" class="form-control" type="number" placeholder="Total biaya tagihan" required value="<?= set_value('Bill_1') ?>">
												</div>
											<?php endif ?>
										</div>
										<?= '<span class="text-danger">' . form_error('Bill_1') . '</span>' ?>
									</div>
									<div class="space-10"></div>
									<?php for ($Looping = 2; $Looping <= $BillPM; $Looping++) : ?>
										<div class="form-group">
											<label class="control-label">Tagihan <?= $Looping ?></label>
											<div>
												<?php if ($billtagData->num_rows() >= 1) : ?>
													<select class="form-control" name="Bill_<?= $Looping ?>">
														<option value="<?= set_value('Bill_' . $Looping) ?>"><?= set_value('Bill_' . $Looping) ?></option>
														<?php foreach ($billtagData->result() as $BillTag) : ?>
															<option value="<?= view($BillTag->kode_tagihan) ?>"><?= view($BillTag->kode_tagihan . ' -- ' . $BillTag->nama_tagihan . ' -- Rp.' . number_format($BillTag->total_biaya)) ?></option>
														<?php endforeach ?>
													</select>
												<?php else : ?>
													<div style="padding: 10px; background: #f2f2f2">
														<input name="BillName_<?= $Looping ?>" class="form-control" type="text" placeholder="Nama tagihan" value="<?= set_value('BillName_<?= $Looping ?>') ?>">
														<br />
														<input name="Bill_<?= $Looping ?>" class="form-control" type="number" placeholder="Total biaya tagihan" value="<?= set_value('Bill_' . $Looping) ?>">
													</div>
												<?php endif ?>
											</div>
											<?= '<span class="text-danger">' . form_error('Bill_' . $Looping) . '</span>' ?>
										</div>
									<?php endfor ?>
									<div class="space-10"></div>
									<div class="form-group">
										<button type="submit" class="btn btn-sm btn-primary" id="button-proses"><i class="ace-icon fa fa-check bigger-110"></i> Simpan Data Tagihan</button>
										<button type="button" class="btn btn-sm" onClick="window.location.reload()"><i class="ace-icon fa fa-undo bigger-110"></i>Reset Form</button>
									</div>
								</form>
							</div>
						</div>
						<?php if ($billtagData->num_rows() >= 1) : ?>
							<div class="col-md-1"></div>
							<div class="widget-box widget-color-blue col-md-5">
								<div class="widget-header">
									<h5 class="widget-title bigger lighter">
										<i class="ace-icon fa fa-tag"></i>
										Daftar Label Tagihan
									</h5>
								</div>
								<div class="widget-main no-padding">
									<div class="table-responsive">
										<table class="table table-striped table-bordered table-hover">
											<thead class="thin-border-bottom">
												<tr>
													<th>No</th>
													<th>Kode</th>
													<th>Nama Tagihan</th>
													<th>Biaya</th>
												</tr>
											</thead>
											<tbody>
												<?php $Nomor = 1 ?>
												<?php foreach ($billtagData->result() as $BillTag) : ?>
													<tr>
														<td><?= $Nomor++ ?></td>
														<td><?= view($BillTag->kode_tagihan) ?></td>
														<td><?= view($BillTag->nama_tagihan) ?></td>
														<td><?= view($BillTag->total_biaya) ?></td>
													</tr>
												<?php endforeach ?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						<?php endif ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view('Admin/includes/footer') ?>
<script>
	var APP_URL = "<?= base_url('admin_panel/data_tagihan/get_student') ?>";

	$(document).ready(function() {

		$("#v_ClassCode").change(function() {

			var kode_kelas = $(this).val();

			if (kode_kelas != "") {

				$("#F_StudentID").show();

				$.ajax({

					url: APP_URL,
					method: "POST",
					data: {
						kode_kelas
					},
					async: false,
					dataType: "json",
					success: function(data) {

						var i;

						if (data.length == 1) {

							$("#alert-1").hide();

						} else if (data.length > 1) {

							var html = '<option value="Semua">Semua</option>';

							$("#alert-1").hide();

						} else {

							var html = '<option value="">Tidak Ada Data</option>';

							$("#alert-1").show();
						}

						for (i = 0; i < data.length; i++) {

							html += '<option value="' + data[i].id_siswa + '">' + data[i].nama_siswa + '</option>';
						}

						$("#v_StudentID").html(html);
					}
				});

			} else {

				$("#F_StudentID").hide();
			}
		});
	});

	function DisableForm2() {

		if ($("#v_BillRecurring").val().trim() == "Hanya Sekali") {

			document.getElementById('v_TimePeriod').value = '';
			$("#v_TimePeriod").prop('disabled', true);
			$("#text_1").show();
			$("#text_2").hide();

		} else {

			$("#v_TimePeriod").prop('disabled', false);
			$("#text_1").hide();
			$("#text_2").show();
		}
	}

	function DisableButton() {

		var button = document.getElementById("button-proses");
		button.disabled = true;
		button.innerText = "Memproses Data Tagihan";
	}
</script>
</body>

</html>
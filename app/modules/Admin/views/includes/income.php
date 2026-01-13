<script src="<?= base_url('assets/admin/vendor/highcharts/highcharts.js') ?>"></script>
<script>
	var chart1;

	$(document).ready(function() {

		chart1 = new Highcharts.Chart({

			chart: {
				renderTo: 'Grafik',
				type: 'column'
			},

			title: {
				text: 'GRAFIK PEMASUKAN'
			},

			xAxis: {
				categories: ['Grafik pemasukan per-7 hari terakhir']
			},

			yAxis: {
				title: {
					text: 'TOTAL PEMASUKAN'
				}
			},

			series: [
				<?php
					$Lastweek = date('d-m-Y', strtotime('-7 days', strtotime(date('d-m-Y'))));

					for ($i = 1; $i <= 7; $i++) {

						$Days   = date('d-m-Y', strtotime('+' . $i . ' days', strtotime($Lastweek)));
						$Income = $this->M_Main->_getSUM('tbl_data_pembayaran', 'total_pembayaran', array('status' => 'Lunas', 'tanggal_pembayaran' => date('Y-m-d', strtotime('+' . $i . ' days', strtotime($Lastweek)))));

						echo '{ name: "' . $Days . '", data: [' . $Income . ']},';
					}
				?>
			]
		});
	});
</script>
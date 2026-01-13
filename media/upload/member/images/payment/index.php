<?php

http_response_code(404);

$basePath = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on") ? "https" : "http");
$basePath .= "://" . $_SERVER['HTTP_HOST'];
$basePath .= str_replace(basename($_SERVER['SCRIPT_NAME']), "", $_SERVER['SCRIPT_NAME']);

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title>Halaman Tidak Ditemukan</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
	<link rel="stylesheet" href="<?= str_replace('media/upload/member/images/payment/', '', $basePath) ?>assets/admin/ace-master/css/bootstrap.min.css" />
	<link rel="stylesheet" href="<?= str_replace('media/upload/member/images/payment/', '', $basePath) ?>assets/admin/ace-master/font-awesome/4.5.0/css/font-awesome.min.css" />
	<link rel="stylesheet" href="<?= str_replace('media/upload/member/images/payment/', '', $basePath) ?>assets/admin/ace-master/css/fonts.googleapis.com.css" />
	<link rel="stylesheet" href="<?= str_replace('media/upload/member/images/payment/', '', $basePath) ?>assets/admin/ace-master/css/ace.min.css" />
	<style>
		#main {
			height: 100vh;
		}

		.card {
			background-color: #fff;
			padding: 10px 20px 10px 20px;
		}

		.card .card-header {
			background-color: #fff;
			border-bottom: none;
		}
	</style>
</head>

<body>
	<div class="d-flex justify-content-center align-items-center" id="main">
		<div class="row">
			<div class="col-xs-12">
				<div class="card shadow-lg border-0 rounded-lg">
					<h3 class="card-header display-1 text-muted text-center">
						<?= @http_response_code() ?>
					</h3>
					<span class="card-subtitle mb-2 text-center">
						Halaman yang Anda cari tidak dapat ditemukan.
					</span>
					<div class="card-body mx-auto">
						<a href="<?= $basePath ?>" class="btn btn-sm btn-info text-white"><i class="fa fa-arrow-left"></i> Kembali</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>

</html>
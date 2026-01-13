<?php defined('BASEPATH') or exit('No direct script access allowed');


$route['default_controller'] = 'Auth/Main';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

/* Begin Routes For Auth */
$route['login'] = 'Auth/Main/pageLogin';
$route['login/do'] = 'Auth/Main/doLogin';
$route['logout'] = 'Auth/Main/doLogout';
$route['admin_panel/logout'] = 'Auth/Main/doLogout';

/* Begin Routes For Media Loader */
$route['files'] = 'Media/Main/index';
$route['auth/files'] = 'Media/Main/index_auth';

/* Begin Routes For API Payment Handler */
$route['api/payment-handler'] = 'API/Payment/index';

/* Begin Routes For Admin */
$route['admin_panel'] = 'Admin/Main/index';
$route['admin_panel/beranda'] = 'Admin/Main/pageBeranda';
$route['admin_panel/phpinfo'] = 'Admin/Main/phpinfo';

/* Begin Includes For Routes */
@require_once(APPPATH . 'routes/admin/pembayaran_tunai.php');
@require_once(APPPATH . 'routes/admin/pembayaran_online.php');
@require_once(APPPATH . 'routes/admin/data_transaksi.php');
@require_once(APPPATH . 'routes/admin/data_pembayaran.php');
@require_once(APPPATH . 'routes/admin/data_tagihan.php');
@require_once(APPPATH . 'routes/admin/data_siswa.php');
@require_once(APPPATH . 'routes/admin/data_pengguna.php');
@require_once(APPPATH . 'routes/admin/data_kelas.php');
@require_once(APPPATH . 'routes/admin/data_label.php');
@require_once(APPPATH . 'routes/admin/data_bank.php');
@require_once(APPPATH . 'routes/admin/data_admin.php');
@require_once(APPPATH . 'routes/admin/data_profil.php');
@require_once(APPPATH . 'routes/admin/data_log.php');
@require_once(APPPATH . 'routes/admin/pengaturan.php');
@require_once(APPPATH . 'routes/admin/laporan.php');
@require_once(APPPATH . 'routes/admin/backup_restore.php');
@require_once(APPPATH . 'routes/member/utama.php');
@require_once(APPPATH . 'routes/member/tagihan.php');
@require_once(APPPATH . 'routes/member/invoice.php');
@require_once(APPPATH . 'routes/member/notifikasi.php');
@require_once(APPPATH . 'routes/member/pengaturan.php');
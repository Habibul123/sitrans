<?php defined('BASEPATH') or exit('No direct script access allowed');


$route['admin_panel/pembayaran/tunai'] = 'Admin/Main/pageManualPayment';
$route['admin_panel/pembayaran/tunai/(:num)/list_tagihan'] = 'Admin/Main/pageManualPayment_BL/$1';
$route['admin_panel/pembayaran/tunai/(:num)/detail_tagihan/(:num)'] = 'Admin/Main/pageManualPayment_BD/$1/$2';
$route['admin_panel/pembayaran/tunai/(:num)/bayar_tagihan/(:any)'] = 'Admin/Main/pageManualPayment_PSB/$1/$2';
$route['admin_panel/pembayaran/tunai/(:num)/bayar_tagihan'] = 'Admin/Main/pageManualPayment_PMB/$1';
$route['admin_panel/pembayaran/tunai/(:num)/bayar_tagihan/(:any)/proses'] = 'Admin/Main/doManualPayment_SP/$1/$2';
$route['admin_panel/pembayaran/tunai/(:num)/proses/bayar_tagihan'] = 'Admin/Main/doManualPayment_MP/$1';
$route['admin_panel/pembayaran/tunai/(:num)/cetak_bukti/(:any)'] = 'Admin/Main/pageManualPayment_PSP/$1/$2';
$route['admin_panel/pembayaran/tunai/(:num)/cetak_bukti'] = 'Admin/Main/pageManualPayment_PMP/$1';
$route['admin_panel/pembayaran/tunai/v1/get_data']	= 'Datatables/Pembayaran_Tunai/index';
<?php defined('BASEPATH') or exit('No direct script access allowed');


$route['admin_panel/pembayaran/online/(:any)'] = 'Admin/Main/pageOnlinePayment/$1';
$route['admin_panel/pembayaran/online/(:any)/(:num)/detail'] = 'Admin/Main/pageOnlinePayment_PD/$1/$2';
$route['admin_panel/pembayaran/online/(:any)/(:num)/konfirmasi'] = 'Admin/Main/doOnlinePayment_PC/$1/$2';
$route['admin_panel/pembayaran/online/(:any)/(:num)/batalkan'] = 'Admin/Main/doOnlinePayment_PA/$1/$2';
$route['admin_panel/pembayaran/online/(:any)/(:num)/delete'] = 'Admin/Main/doOnlinePayment_DP/$1/$2';
$route['admin_panel/pembayaran/online/(:any)/delete'] = 'Admin/Main/doOnlinePayment_DMP/$1';
$route['admin_panel/pembayaran/online/(:any)/delete/(:any)'] = 'Admin/Main/doOnlinePayment_DSP/$1/$2';
$route['admin_panel/pembayaran/online/(:any)/v1/get_data'] = 'Datatables/Pembayaran_Online/index/$1';
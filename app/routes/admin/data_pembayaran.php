<?php defined('BASEPATH') or exit('No direct script access allowed');

$route['admin_panel/data_pembayaran'] = 'Admin/Main/pagePaymentData';
$route['admin_panel/data_pembayaran/(:num)/detail'] = 'Admin/Main/pagePaymentData_PD/$1';
$route['admin_panel/data_pembayaran/(:num)/cancel'] = 'Admin/Main/doPaymentData_AP/$1';
$route['admin_panel/data_pembayaran/delete'] = 'Admin/Main/doPaymentData_DMP';
$route['admin_panel/data_pembayaran/delete/(:any)'] = 'Admin/Main/doPaymentData_DSP/$1';
$route['admin_panel/data_pembayaran/(:num)/delete']	= 'Admin/Main/doPaymentData_DP/$1';
$route['admin_panel/data_pembayaran/print/(:any)'] = 'Admin/Main/pagePaymentData_PP/$1';
$route['admin_panel/data_pembayaran/v1/get_data'] = 'Datatables/Data_Pembayaran/index/$1';
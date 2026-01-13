<?php defined('BASEPATH') or exit('No direct script access allowed');



$route['admin_panel/data_transaksi'] = 'Admin/Main/pageTransactionData';
$route['admin_panel/data_transaksi/(:num)/detail'] = 'Admin/Main/pageTransactionData_TD/$1';
$route['admin_panel/data_transaksi/delete'] = 'Admin/Main/doTransactionData_DMT';
$route['admin_panel/data_transaksi/delete/(:any)'] = 'Admin/Main/doTransactionData_DST/$1';
$route['admin_panel/data_transaksi/(:num)/delete'] = 'Admin/Main/doTransactionData_DT/$1';
$route['admin_panel/data_transaksi/v1/get_data'] = 'Datatables/Data_Transaksi/index/$1';
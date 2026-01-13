<?php defined('BASEPATH') or exit('No direct script access allowed');


$route['admin_panel/data_bank'] = 'Admin/Main/pageBankData';
$route['admin_panel/data_bank/(:num)/detail'] = 'Admin/Main/pageBankData_BD/$1';
$route['admin_panel/data_bank/(:num)/edit']	= 'Admin/Main/pageBankData_UB/$1';
$route['admin_panel/data_bank/(:num)/edit/proses'] = 'Admin/Main/doBankData_UB/$1';
$route['admin_panel/data_bank/(:num)/delete'] = 'Admin/Main/doBankData_DB/$1';
$route['admin_panel/data_bank/add/proses'] = 'Admin/Main/doBankData_AB';
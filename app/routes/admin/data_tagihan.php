<?php defined('BASEPATH') or exit('No direct script access allowed');



$route['admin_panel/data_tagihan'] = 'Admin/Main/pageBillData';
$route['admin_panel/data_tagihan/add'] = 'Admin/Main/pageBillData_AB';
$route['admin_panel/data_tagihan/(:num)/list_tagihan'] = 'Admin/Main/pageBillData_BL/$1';
$route['admin_panel/data_tagihan/(:num)/detail_tagihan/(:num)'] = 'Admin/Main/pageBillData_BD/$1/$2';
$route['admin_panel/data_tagihan/(:num)/edit_tagihan/(:num)'] = 'Admin/Main/pageBillData_UB/$1/$2';
$route['admin_panel/data_tagihan/syn'] = 'Admin/Main/pageBillData_BS';
$route['admin_panel/data_tagihan/view/all'] = 'Admin/Main/pageBillData_VA';
$route['admin_panel/data_tagihan/add/proses'] = 'Admin/Main/doBillData_AB';
$route['admin_panel/data_tagihan/(:num)/edit_tagihan/(:num)/proses'] = 'Admin/Main/doBillData_UB/$1/$2';
$route['admin_panel/data_tagihan/(:num)/list_tagihan/syn'] = 'Admin/Main/doBillData_BSPS/$1';
$route['admin_panel/data_tagihan/(:num)/list_tagihan/ekspor'] = 'Admin/Main/doBillData_EDPS/$1';
$route['admin_panel/data_tagihan/(:num)/list_tagihan/delete'] = 'Admin/Main/doBillData_DMB/$1';
$route['admin_panel/data_tagihan/(:num)/list_tagihan/delete/(:any)'] = 'Admin/Main/doBillData_DSB/$1/$2';
$route['admin_panel/data_tagihan/(:num)/detail_tagihan/(:num)/delete'] = 'Admin/Main/doBillData_DB/$1/$2';
$route['admin_panel/data_tagihan/syn/proses'] = 'Admin/Main/doBillData_BS';
$route['admin_panel/data_tagihan/impor'] = 'Admin/Main/doBillData_ID';
$route['admin_panel/data_tagihan/ekspor'] = 'Admin/Main/doBillData_ED';
$route['admin_panel/data_tagihan/view/all/delete'] = 'Admin/Main/doBillData_DMB_VA';
$route['admin_panel/data_tagihan/view/all/delete/(:any)'] = 'Admin/Main/doBillData_DSB_VA/$1';
$route['admin_panel/data_tagihan/get_student'] = 'Admin/Main/doBillData_GS';
$route['admin_panel/data_tagihan/(:num)/v1/get_data'] = 'Datatables/Data_Tagihan/index/$1';
$route['admin_panel/data_tagihan/get_data_siswa'] = 'Datatables/Data_Tagihan/index_student';
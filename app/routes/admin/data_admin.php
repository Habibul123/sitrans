<?php defined('BASEPATH') or exit('No direct script access allowed');


$route['admin_panel/data_admin'] = 'Admin/Main/pageAdminData';
$route['admin_panel/data_admin/(:num)/detail'] = 'Admin/Main/pageAdminData_DA/$1';
$route['admin_panel/data_admin/(:num)/edit'] = 'Admin/Main/pageAdminData_UA/$1';
$route['admin_panel/data_admin/(:num)/edit/proses']	= 'Admin/Main/doAdminData_UA/$1';
$route['admin_panel/data_admin/add/proses'] = 'Admin/Main/doAdminData_AA';
$route['admin_panel/data_admin/delete']	= 'Admin/Main/doAdminData_DMA';
$route['admin_panel/data_admin/delete/(:any)'] = 'Admin/Main/doAdminData_DSA/$1';
$route['admin_panel/data_admin/(:any)/delete'] = 'Admin/Main/doAdminData_DA/$1';
$route['admin_panel/data_admin/get'] = 'Datatables/Data_Pengguna/index_admin';
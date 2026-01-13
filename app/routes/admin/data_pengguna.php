<?php defined('BASEPATH') or exit('No direct script access allowed');


$route['admin_panel/data_pengguna'] = 'Admin/Main/pageUserData';
$route['admin_panel/data_pengguna/add'] = 'Admin/Main/pageUserData_AU';
$route['admin_panel/data_pengguna/add/proses'] = 'Admin/Main/doUserData_AU';
$route['admin_panel/data_pengguna/(:num)/detail'] = 'Admin/Main/pageUserData_DU/$1';
$route['admin_panel/data_pengguna/(:num)/edit']	= 'Admin/Main/pageUserData_UU/$1';
$route['admin_panel/data_pengguna/(:num)/edit/proses']= 'Admin/Main/doUserData_UU/$1';
$route['admin_panel/data_pengguna/(:num)/print'] = 'Admin/Main/doUserData_PU/$1';
$route['admin_panel/data_pengguna/print'] = 'Admin/Main/doUserData_PMU';
$route['admin_panel/data_pengguna/delete'] = 'Admin/Main/doUserData_DMU';
$route['admin_panel/data_pengguna/delete/(:any)'] = 'Admin/Main/doUserData_DSU/$1';
$route['admin_panel/data_pengguna/(:num)/delete'] = 'Admin/Main/doUserData_DU/$1';
$route['admin_panel/data_pengguna/v1/get_data']	= 'Datatables/Data_Pengguna/index_user';
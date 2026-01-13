<?php defined('BASEPATH') or exit('No direct script access allowed');


$route['admin_panel/data_kelas'] = 'Admin/Main/pageClassData';
$route['admin_panel/data_kelas/(:num)/detail'] = 'Admin/Main/pageClassData_CD/$1';
$route['admin_panel/data_kelas/(:num)/edit'] = 'Admin/Main/pageClassData_UC/$1';
$route['admin_panel/data_kelas/(:num)/edit/proses']	= 'Admin/Main/doClassData_UC/$1';
$route['admin_panel/data_kelas/add/proses']	= 'Admin/Main/doClassData_AC';
$route['admin_panel/data_kelas/delete']	= 'Admin/Main/doClassData_DMC';
$route['admin_panel/data_kelas/delete/(:any)'] = 'Admin/Main/doClassData_DSC/$1';
$route['admin_panel/data_kelas/(:any)/delete'] = 'Admin/Main/doClassData_DC/$1';
$route['admin_panel/data_kelas/get'] = 'Datatables/Data_Kelas/index';
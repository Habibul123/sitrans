<?php defined('BASEPATH') or exit('No direct script access allowed');


$route['admin_panel/data_siswa'] = 'Admin/Main/pageStudentData';
$route['admin_panel/data_siswa/add'] = 'Admin/Main/pageStudentData_AS';
$route['admin_panel/data_siswa/(:num)/detail'] = 'Admin/Main/pageStudentData_SD/$1';
$route['admin_panel/data_siswa/(:num)/edit'] = 'Admin/Main/pageStudentData_US/$1';
$route['admin_panel/data_siswa/add/proses']	= 'Admin/Main/doStudentData_AS';
$route['admin_panel/data_siswa/(:num)/edit/proses'] = 'Admin/Main/doStudentData_US/$1';
$route['admin_panel/data_siswa/delete/(:any)'] = 'Admin/Main/doStudentData_DSS/$1';
$route['admin_panel/data_siswa/delete']	= 'Admin/Main/doStudentData_DMS';
$route['admin_panel/data_siswa/(:num)/delete'] = 'Admin/Main/doStudentData_DS/$1';
$route['admin_panel/data_siswa/impor'] = 'Admin/Main/doStudentData_ID';
$route['admin_panel/data_siswa/ekspor'] = 'Admin/Main/doStudentData_ED';
$route['admin_panel/data_siswa/perubahan_kelas'] = 'Admin/Main/pageStudentData_IC';
$route['admin_panel/data_siswa/perubahan_kelas/proses']	= 'Admin/Main/doStudentData_IC';
$route['admin_panel/data_siswa/ajax/get'] = 'Datatables/Data_Siswa/index_ajax';
$route['admin_panel/data_siswa/v1/get-data'] = 'Datatables/Data_Siswa/index/$1';
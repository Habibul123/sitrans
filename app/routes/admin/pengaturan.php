<?php defined('BASEPATH') or exit('No direct script access allowed');


$route['admin_panel/pengaturan'] = 'Admin/Main/pageOptionApp';
$route['admin_panel/pengaturan/aplikasi'] = 'Admin/Main/pageOptionApp_UO';
$route['admin_panel/pengaturan/sistem']	= 'Admin/Main/pageOptionSystem_UO';
$route['admin_panel/pengaturan/sekolah'] = 'Admin/Main/pageOptionSch_UO';
$route['admin_panel/pengaturan/perawatan'] = 'Admin/Main/pageOptionMM_UO';
$route['admin_panel/pengaturan/aplikasi/edit/proses'] = 'Admin/Main/doOptionApp_UO';
$route['admin_panel/pengaturan/sistem/edit/proses']	= 'Admin/Main/doOptionSystem_UO';
$route['admin_panel/pengaturan/sekolah/edit/proses'] = 'Admin/Main/doOptionSch_UO';
$route['admin_panel/pengaturan/perawatan/edit/proses'] = 'Admin/Main/doOptionMM_UO';
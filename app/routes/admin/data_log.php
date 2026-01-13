<?php defined('BASEPATH') or exit('No direct script access allowed');


$route['admin_panel/data_log/get'] = 'Datatables/Data_Log/index';
$route['admin_panel/log_sistem'] = 'Admin/Main/pageAdminLog';
$route['admin_panel/log_sistem/flush'] = 'Admin/Main/doFlushLog';
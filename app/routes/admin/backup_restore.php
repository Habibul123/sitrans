<?php defined('BASEPATH') or exit('No direct script access allowed');


$route['admin_panel/backup_restore'] = 'Admin/Main/pageSystemBackup';
$route['admin_panel/backup_restore/download'] = 'Admin/Main/doSystemBackup_DS';
$route['admin_panel/backup_restore/upload'] = 'Admin/Main/doSystemBackup_RS';
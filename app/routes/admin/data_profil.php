<?php defined('BASEPATH') or exit('No direct script access allowed');


$route['admin_panel/profil'] = 'Admin/Main/pageProfilData';
$route['admin_panel/profil/edit/proses'] = 'Admin/Main/doProfilData_UP';
$route['admin_panel/profil/password'] = 'Admin/Main/pageProfilData_CP';
$route['admin_panel/profil/password/proses'] = 'Admin/Main/doProfilData_CP';
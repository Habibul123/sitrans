<?php defined('BASEPATH') or exit('No direct script access allowed');


$route['admin_panel/label_tagihan'] = 'Admin/Main/pageBillingTag';
$route['admin_panel/label_tagihan/(:num)/detail'] = 'Admin/Main/pageBillingTag_TD/$1';
$route['admin_panel/label_tagihan/(:num)/edit']	= 'Admin/Main/pageBillingTag_UT/$1';
$route['admin_panel/label_tagihan/(:num)/edit/proses'] = 'Admin/Main/doBillingTag_UT/$1';
$route['admin_panel/label_tagihan/add/proses'] = 'Admin/Main/doBillingTag_AT';
$route['admin_panel/label_tagihan/delete'] = 'Admin/Main/doBillingTag_DMT';
$route['admin_panel/label_tagihan/delete/(:any)'] = 'Admin/Main/doBillingTag_DST/$1';
$route['admin_panel/label_tagihan/(:num)/delete'] = 'Admin/Main/doBillingTag_DT/$1';
$route['admin_panel/label_tagihan/get'] = 'Datatables/Data_Label/index';
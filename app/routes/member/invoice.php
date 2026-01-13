<?php defined('BASEPATH') or exit('No direct script access allowed');


$route['invoice'] = 'Member/Main/pagePaymentList';
$route['invoice/(:any)/detail'] = 'Member/Main/pagePaymentDetail/$1';
$route['invoice/(:num)/konfirmasi'] = 'Member/Main/pagePaymentConfirm/$1';
$route['invoice/(:num)/konfirmasi/proses'] = 'Member/Main/doPaymentConfirm/$1';
$route['invoice/(:num)/print'] = 'Member/Main/pagePrintInvoice/$1';
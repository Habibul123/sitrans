<?php defined('BASEPATH') or exit('No direct script access allowed');


$route['tagihan'] = 'Member/Main/pageSBillList';
$route['tagihan/detail/(:any)'] = 'Member/Main/pageSBillDetail/$1';
$route['tagihan/bayar/(:any)'] = 'Member/Main/pageSBillPay/$1';
$route['tagihan/bayar/checkout/(:any)'] = 'Member/Main/doSBillPay/$1';
$route['tagihan/ganda']	= 'Member/Main/pageMBillList';
$route['tagihan/ganda/checkout'] = 'Member/Main/pageMBillPay';
$route['tagihan/ganda/proses'] = 'Member/Main/doMBillPay';
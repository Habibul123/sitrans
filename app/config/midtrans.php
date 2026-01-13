<?php defined('BASEPATH') or exit('No direct script access allowed');


/*
|--------------------------------------------------------------------------
| Konfigurasi Akun Payment Gateway Midtrans
|
| Silahkan kunjungi tautan https://docs.midtrans.com/en/midtrans-account/overview
| Untuk melihat panduan pendaftaran dan mendapatkan akses API Keys
|--------------------------------------------------------------------------
|
| Gunakan midtrans snap URL yang tepat
|
| Jika aplikasi berjalan pada mode development (sanbox) silahkan gunakan https://app.sandbox.midtrans.com/snap/snap.js
| Namun jika aplikasi berjalan pada mode production silahkan gunakan https://app.midtrans.com/snap/snap.js
*/
$config['midtrans.isProduction'] = false; // sandbox
$config['midtrans.merchantID']   = '6946857571';
$config['midtrans.clientKey']    = 'Mid-client-a8A5pJHtalTmk0Zw';
$config['midtrans.serverKey']    = 'Mid-server-mVikOfaoX6ttX9zBHF5NT5L5';
$config['midtrans.snapURL']      = 'https://app.sandbox.midtrans.com/snap/snap.js';

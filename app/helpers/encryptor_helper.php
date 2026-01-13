<?php defined('BASEPATH') or exit('No direct script access allowed');


function encryptor($Action, $Var)
{
    $EncryptMethod = "AES-192-CBC";
    $SecretKey     = 'SPP-APP-By-Mitra-Persada-(mitrapersada190@gmail.com)';
    $SecretIV      = 'WSWe5pmtbiTaQn3aTnUuJgprZakh1aMTC9ZTVQzK1VLZmk5Ky93Z1EwVnJUaCtVMnNMVzNRMD0';
    $EncryptKey    = hash('sha512', $SecretKey);
    $EncryptIV     = substr(hash('sha512', $SecretIV), 0, 16);
    $Output        = FALSE;

    if ($Action == 'encrypt') {

        $Output = openssl_encrypt($Var, $EncryptMethod, $EncryptKey, 0, $EncryptIV);
        $Output = base64_encode($Output);

    } elseif ($Action == 'decrypt') {

        $Output = openssl_decrypt(base64_decode($Var), $EncryptMethod, $EncryptKey, 0, $EncryptIV);
    }

    return htmlentities($Output);
}

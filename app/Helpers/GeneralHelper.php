<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

if (!function_exists('encryptHEXFormat')) {
    function encryptHEXFormat($data, $key = null)
    {
        if ($key == null) {
            $key = env('ENC_KEY');
        }
        return bin2hex(openssl_encrypt($data, 'aes-256-ecb', $key, OPENSSL_RAW_DATA));
    }
}

if (!function_exists('decryptHEXFormat')) {
    function decryptHEXFormat($data, $key = null)
    {
        if ($key == null) {
            $key = env('ENC_KEY');
        }
        return trim(openssl_decrypt(hex2bin($data), 'aes-256-ecb', $key, OPENSSL_RAW_DATA));
    }
}

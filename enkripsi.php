<?php
if (!function_exists('encrypt')) {
    function encrypt($data) {
        $key = '1234567890'; // Ganti dengan kunci rahasia Anda
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
        $encrypted = openssl_encrypt($data, 'aes-256-cbc', $key, 0, $iv);
        return base64_encode($encrypted . '::' . $iv);
    }
}

if (!function_exists('decrypt')) {
    function decrypt($data) {
        $key = '1234567890'; // Ganti dengan kunci rahasia Anda
        $decoded_data = base64_decode($data);
        $parts = explode('::', $decoded_data, 2);
        if (count($parts) !== 2) {
            return false; // or handle the error as needed
        }
        list($encrypted_data, $iv) = $parts;
        return openssl_decrypt($encrypted_data, 'aes-256-cbc', $key, 0, $iv);
    }
}

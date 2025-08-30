<?php
class Encryption{
    public static function Encrypt($String) {
        $ciphering = "AES-128-CTR";
        $options   = 0;
        $encryption_iv = '1234567891011121';
        $encryption_key = "W3docs";
        $encryption = openssl_encrypt($String, $ciphering,
            $encryption_key,
            $options,
            $encryption_iv
        );
        return $encryption;
    }
    public static function Decrypt($String) {
        $ciphering = "AES-128-CTR";
        $decryption_iv = '1234567891011121';
        $decryption_key = "W3docs";
        $options   = 0;
        $decryption = openssl_decrypt($String, $ciphering, $decryption_key, $options, $decryption_iv);
        return $decryption;
    }
}
<?php

namespace Ferdhika31\PhpCrispy;

use Exception;
use InvalidArgumentException;

class Aesx
{
    private const AES_BLOCK_SIZE = 16;
    private const GCM_TAG_LENGTH = 16;
    private const GCM_NONCE_SIZE = 12;

    private static function getMethod(string $mode, string $key): string
    {
        $keyLen = strlen($key);
        if ($keyLen === 16) {
            return "aes-128-{$mode}";
        } elseif ($keyLen === 24) {
            return "aes-192-{$mode}";
        } elseif ($keyLen === 32) {
            return "aes-256-{$mode}";
        }
        throw new InvalidArgumentException("Invalid key size");
    }

    public static function encryptCBC(string $key, string $plainData): string
    {
        $method = self::getMethod('cbc', $key);
        $iv = random_bytes(self::AES_BLOCK_SIZE);
        
        // PHP's openssl_encrypt automatically applies PKCS7 padding (which is identical to PKCS5 for AES).
        $encrypted = openssl_encrypt($plainData, $method, $key, OPENSSL_RAW_DATA, $iv);
        if ($encrypted === false) {
            throw new Exception("Encrypt process failed");
        }

        return bin2hex($iv . $encrypted);
    }

    public static function decryptCBC(string $key, string $encryptedDataHex): string
    {
        $method = self::getMethod('cbc', $key);
        $data = hex2bin($encryptedDataHex);
        if ($data === false) {
            throw new Exception("Invalid hex data");
        }

        if (strlen($data) < self::AES_BLOCK_SIZE) {
            throw new Exception("Encrypted data too short");
        }

        $iv = substr($data, 0, self::AES_BLOCK_SIZE);
        $encryptedData = substr($data, self::AES_BLOCK_SIZE);

        $decrypted = openssl_decrypt($encryptedData, $method, $key, OPENSSL_RAW_DATA, $iv);
        if ($decrypted === false) {
            throw new Exception("Decrypt process failed / invalid key or data");
        }

        return $decrypted;
    }

    public static function encryptCFB(string $key, string $plainData): string
    {
        $method = self::getMethod('cfb', $key);
        $iv = random_bytes(self::AES_BLOCK_SIZE);
        
        $encrypted = openssl_encrypt($plainData, $method, $key, OPENSSL_RAW_DATA, $iv);
        if ($encrypted === false) {
            throw new Exception("Encrypt process failed");
        }

        return bin2hex($iv . $encrypted);
    }

    public static function decryptCFB(string $key, string $encryptedDataHex): string
    {
        $method = self::getMethod('cfb', $key);
        $data = hex2bin($encryptedDataHex);
        if ($data === false) {
            throw new Exception("Invalid hex data");
        }

        if (strlen($data) < self::AES_BLOCK_SIZE) {
            throw new Exception("Encrypted data too short");
        }

        $iv = substr($data, 0, self::AES_BLOCK_SIZE);
        $encryptedData = substr($data, self::AES_BLOCK_SIZE);

        $decrypted = openssl_decrypt($encryptedData, $method, $key, OPENSSL_RAW_DATA, $iv);
        if ($decrypted === false) {
            throw new Exception("Decrypt process failed / invalid key or data");
        }

        return $decrypted;
    }

    public static function encryptGCM(string $key, string $plainData): string
    {
        $method = self::getMethod('gcm', $key);
        $iv = random_bytes(self::GCM_NONCE_SIZE); // Default nonce size for GCM in Go is 12 bytes
        $tag = '';
        
        $encrypted = openssl_encrypt($plainData, $method, $key, OPENSSL_RAW_DATA, $iv, $tag, '', self::GCM_TAG_LENGTH);
        if ($encrypted === false) {
            throw new Exception("Encrypt process failed");
        }

        // In Go, Seal returns ciphertext + tag appended.
        return bin2hex($iv . $encrypted . $tag);
    }

    public static function decryptGCM(string $key, string $encryptedDataHex): string
    {
        $method = self::getMethod('gcm', $key);
        $data = hex2bin($encryptedDataHex);
        if ($data === false) {
            throw new Exception("Invalid hex data");
        }

        if (strlen($data) < self::GCM_NONCE_SIZE + self::GCM_TAG_LENGTH) {
            throw new Exception("Encrypted data too short");
        }

        $iv = substr($data, 0, self::GCM_NONCE_SIZE);
        $tag = substr($data, -self::GCM_TAG_LENGTH);
        $encryptedData = substr($data, self::GCM_NONCE_SIZE, -self::GCM_TAG_LENGTH);

        $decrypted = openssl_decrypt($encryptedData, $method, $key, OPENSSL_RAW_DATA, $iv, $tag);
        if ($decrypted === false) {
            throw new Exception("Decrypt process failed / invalid key or data");
        }

        return $decrypted;
    }
}

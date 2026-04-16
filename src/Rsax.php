<?php

namespace Ferdhika31\PhpCrispy;

use Exception;
use InvalidArgumentException;

class Rsax
{
    /**
     * Generate RSA Key Pairs
     * Returns associative array containing 'private' and 'public' PEM strings.
     */
    public static function generateKeyPairs(int $keySize = 2048): array
    {
        if ($keySize < 1024) {
            $keySize = 2048;
        }

        $config = [
            'private_key_bits' => $keySize,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ];

        $res = openssl_pkey_new($config);
        if (!$res) {
            throw new Exception("Failed to generate key pair");
        }

        openssl_pkey_export($res, $privateKey);
        $details = openssl_pkey_get_details($res);
        $publicKey = $details['key'];

        return [
            'private' => $privateKey,
            'public' => $publicKey,
        ];
    }

    /**
     * Encrypt with OAEP Sha1
     * Note: PHP native openssl only supports OAEP with SHA1 natively via OPENSSL_PKCS1_OAEP_PADDING.
     * Go-crypsi supports MD5, SHA256 etc, but natively PHP requires phpseclib for those.
     */
    public static function encryptWithOAEPSha1(string $publicKeyPem, string $plainData): string
    {
        $publicKey = openssl_pkey_get_public($publicKeyPem);
        if (!$publicKey) {
            throw new Exception("Invalid public key");
        }

        $encrypted = '';
        if (!openssl_public_encrypt($plainData, $encrypted, $publicKey, OPENSSL_PKCS1_OAEP_PADDING)) {
            throw new Exception("Encryption failed");
        }

        return $encrypted;
    }

    /**
     * Decrypt with OAEP Sha1
     */
    public static function decryptWithOAEPSha1(string $privateKeyPem, string $encryptedData): string
    {
        $privateKey = openssl_pkey_get_private($privateKeyPem);
        if (!$privateKey) {
            throw new Exception("Invalid private key");
        }

        $decrypted = '';
        if (!openssl_private_decrypt($encryptedData, $decrypted, $privateKey, OPENSSL_PKCS1_OAEP_PADDING)) {
            throw new Exception("Decryption failed");
        }

        return $decrypted;
    }

    private static function sign(string $privateKeyPem, string $data, int $algo): string
    {
        $privateKey = openssl_pkey_get_private($privateKeyPem);
        if (!$privateKey) {
            throw new Exception("Invalid private key");
        }

        $signature = '';
        if (!openssl_sign($data, $signature, $privateKey, $algo)) {
            throw new Exception("Signing failed");
        }

        return $signature;
    }

    private static function verifySign(string $publicKeyPem, string $data, string $signature, int $algo): bool
    {
        $publicKey = openssl_pkey_get_public($publicKeyPem);
        if (!$publicKey) {
            throw new Exception("Invalid public key");
        }

        $result = openssl_verify($data, $signature, $publicKey, $algo);
        if ($result === -1) {
            throw new Exception("Verification error");
        }

        return $result === 1;
    }

    public static function signMd5(string $privateKeyPem, string $data): string
    {
        return self::sign($privateKeyPem, $data, OPENSSL_ALGO_MD5);
    }

    public static function signSha1(string $privateKeyPem, string $data): string
    {
        return self::sign($privateKeyPem, $data, OPENSSL_ALGO_SHA1);
    }

    public static function signSha256(string $privateKeyPem, string $data): string
    {
        return self::sign($privateKeyPem, $data, OPENSSL_ALGO_SHA256);
    }

    public static function signSha384(string $privateKeyPem, string $data): string
    {
        return self::sign($privateKeyPem, $data, OPENSSL_ALGO_SHA384);
    }

    public static function signSha512(string $privateKeyPem, string $data): string
    {
        return self::sign($privateKeyPem, $data, OPENSSL_ALGO_SHA512);
    }

    public static function verifySignMd5(string $privateKeyPem, string $data, string $signature): bool
    {
        return self::verifySign($privateKeyPem, $data, $signature, OPENSSL_ALGO_MD5);
    }

    public static function verifySignSha1(string $privateKeyPem, string $data, string $signature): bool
    {
        return self::verifySign($privateKeyPem, $data, $signature, OPENSSL_ALGO_SHA1);
    }

    public static function verifySignSha256(string $privateKeyPem, string $data, string $signature): bool
    {
        return self::verifySign($privateKeyPem, $data, $signature, OPENSSL_ALGO_SHA256);
    }

    public static function verifySignSha384(string $privateKeyPem, string $data, string $signature): bool
    {
        return self::verifySign($privateKeyPem, $data, $signature, OPENSSL_ALGO_SHA384);
    }

    public static function verifySignSha512(string $privateKeyPem, string $data, string $signature): bool
    {
        return self::verifySign($privateKeyPem, $data, $signature, OPENSSL_ALGO_SHA512);
    }
}

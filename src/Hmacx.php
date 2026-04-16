<?php

namespace Ferdhika31\PhpCrispy;

use Exception;
use InvalidArgumentException;

class Hmacx
{
    private const MIN_HMAC_KEY = 32;

    private static function checkKeyLen(string $key): void
    {
        if (strlen($key) < self::MIN_HMAC_KEY) {
            throw new InvalidArgumentException("HMAC key length not valid; must be at least " . self::MIN_HMAC_KEY . " bytes.");
        }
    }

    private static function mac(string $algo, string $key, bool $raw, string ...$datas): string
    {
        self::checkKeyLen($key);
        
        $ctx = hash_init($algo, HASH_HMAC, $key);
        foreach ($datas as $data) {
            hash_update($ctx, $data);
        }
        return hash_final($ctx, $raw);
    }

    public static function md5(string $key, string ...$datas): string
    {
        return self::mac('md5', $key, true, ...$datas);
    }

    public static function md5Hex(string $key, string ...$datas): string
    {
        return self::mac('md5', $key, false, ...$datas);
    }

    public static function sha1(string $key, string ...$datas): string
    {
        return self::mac('sha1', $key, true, ...$datas);
    }

    public static function sha1Hex(string $key, string ...$datas): string
    {
        return self::mac('sha1', $key, false, ...$datas);
    }

    public static function sha256(string $key, string ...$datas): string
    {
        return self::mac('sha256', $key, true, ...$datas);
    }

    public static function sha256Hex(string $key, string ...$datas): string
    {
        return self::mac('sha256', $key, false, ...$datas);
    }

    public static function sha384(string $key, string ...$datas): string
    {
        return self::mac('sha384', $key, true, ...$datas);
    }

    public static function sha384Hex(string $key, string ...$datas): string
    {
        return self::mac('sha384', $key, false, ...$datas);
    }

    public static function sha512(string $key, string ...$datas): string
    {
        return self::mac('sha512', $key, true, ...$datas);
    }

    public static function sha512Hex(string $key, string ...$datas): string
    {
        return self::mac('sha512', $key, false, ...$datas);
    }
}

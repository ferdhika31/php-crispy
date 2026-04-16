<?php

namespace Ferdhika31\PhpCrispy;

class Digestx
{
    private static function digest(string $algo, bool $raw, string ...$datas): string
    {
        $ctx = hash_init($algo);
        foreach ($datas as $data) {
            hash_update($ctx, $data);
        }
        return hash_final($ctx, $raw);
    }

    public static function md5(string ...$datas): string
    {
        return self::digest('md5', true, ...$datas);
    }

    public static function md5Hex(string ...$datas): string
    {
        return self::digest('md5', false, ...$datas);
    }

    public static function sha1(string ...$datas): string
    {
        return self::digest('sha1', true, ...$datas);
    }

    public static function sha1Hex(string ...$datas): string
    {
        return self::digest('sha1', false, ...$datas);
    }

    public static function sha256(string ...$datas): string
    {
        return self::digest('sha256', true, ...$datas);
    }

    public static function sha256Hex(string ...$datas): string
    {
        return self::digest('sha256', false, ...$datas);
    }

    public static function sha384(string ...$datas): string
    {
        return self::digest('sha384', true, ...$datas);
    }

    public static function sha384Hex(string ...$datas): string
    {
        return self::digest('sha384', false, ...$datas);
    }

    public static function sha512(string ...$datas): string
    {
        return self::digest('sha512', true, ...$datas);
    }

    public static function sha512Hex(string ...$datas): string
    {
        return self::digest('sha512', false, ...$datas);
    }
}

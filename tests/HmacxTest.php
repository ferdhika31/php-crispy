<?php

namespace Ferdhika31\PhpCrispy\Tests;

use Ferdhika31\PhpCrispy\Hmacx;
use PHPUnit\Framework\TestCase;

class HmacxTest extends TestCase
{
    private string $validKey = '12345678901234567890123456789012'; // 32 bytes

    public function testHmacMd5()
    {
        $hex = Hmacx::md5Hex($this->validKey, 'hello');
        $this->assertEquals(hash_hmac('md5', 'hello', $this->validKey), $hex);
    }

    public function testInvalidKeyLength()
    {
        $this->expectException(\InvalidArgumentException::class);
        Hmacx::md5Hex('shortkey', 'hello');
    }
}

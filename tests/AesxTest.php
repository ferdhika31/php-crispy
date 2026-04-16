<?php

namespace Ferdhika31\PhpCrispy\Tests;

use Ferdhika31\PhpCrispy\Aesx;
use PHPUnit\Framework\TestCase;

class AesxTest extends TestCase
{
    private string $key128 = '1234567890123456';
    private string $key192 = '123456789012345678901234';
    private string $key256 = '12345678901234567890123456789012';
    private string $plainText = 'HelloWorld';

    public function testCBCEncryptionDecryption()
    {
        $encrypted = Aesx::encryptCBC($this->key256, $this->plainText);
        $this->assertNotEmpty($encrypted);

        $decrypted = Aesx::decryptCBC($this->key256, $encrypted);
        $this->assertEquals($this->plainText, $decrypted);
    }

    public function testCFBEncryptionDecryption()
    {
        $encrypted = Aesx::encryptCFB($this->key128, $this->plainText);
        $this->assertNotEmpty($encrypted);

        $decrypted = Aesx::decryptCFB($this->key128, $encrypted);
        $this->assertEquals($this->plainText, $decrypted);
    }

    public function testGCMEncryptionDecryption()
    {
        $encrypted = Aesx::encryptGCM($this->key192, $this->plainText);
        $this->assertNotEmpty($encrypted);

        $decrypted = Aesx::decryptGCM($this->key192, $encrypted);
        $this->assertEquals($this->plainText, $decrypted);
    }

    public function testInvalidKeySize()
    {
        $this->expectException(\InvalidArgumentException::class);
        Aesx::encryptCBC('invalid_len', $this->plainText);
    }
}

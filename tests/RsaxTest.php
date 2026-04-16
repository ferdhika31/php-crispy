<?php

namespace Ferdhika31\PhpCrispy\Tests;

use Ferdhika31\PhpCrispy\Rsax;
use PHPUnit\Framework\TestCase;

class RsaxTest extends TestCase
{
    public function testKeyGenerationAndEncryption()
    {
        $keys = Rsax::generateKeyPairs(1024);
        $this->assertArrayHasKey('private', $keys);
        $this->assertArrayHasKey('public', $keys);

        $plain = "This is a secret message";
        $encrypted = Rsax::encryptWithOAEPSha1($keys['public'], $plain);
        $this->assertNotEmpty($encrypted);

        $decrypted = Rsax::decryptWithOAEPSha1($keys['private'], $encrypted);
        $this->assertEquals($plain, $decrypted);
    }

    public function testSignAndVerify()
    {
        $keys = Rsax::generateKeyPairs(1024);
        $data = "Data to be signed";

        $signature = Rsax::signSha256($keys['private'], $data);
        $this->assertNotEmpty($signature);

        $isValid = Rsax::verifySignSha256($keys['public'], $data, $signature);
        $this->assertTrue($isValid);
    }
}

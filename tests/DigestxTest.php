<?php

namespace Ferdhika31\PhpCrispy\Tests;

use Ferdhika31\PhpCrispy\Digestx;
use PHPUnit\Framework\TestCase;

class DigestxTest extends TestCase
{
    public function testMd5()
    {
        $hex = Digestx::md5Hex('hello');
        $this->assertEquals(md5('hello'), $hex);
    }

    public function testMd5MultipleArgs()
    {
        $hex = Digestx::md5Hex('hello', 'world');
        $this->assertEquals(md5('helloworld'), $hex);
    }

    public function testSha1()
    {
        $hex = Digestx::sha1Hex('hello');
        $this->assertEquals(sha1('hello'), $hex);
    }

    public function testSha256()
    {
        $hex = Digestx::sha256Hex('hello');
        $this->assertEquals(hash('sha256', 'hello'), $hex);
    }
}

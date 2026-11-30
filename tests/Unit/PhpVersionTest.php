<?php
namespace flat\test\Unit;
use PHPUnit\Framework\TestCase;
/**
 * The php-8.1 branch is PHP 8.1 and only PHP 8.1 (docker/Dockerfile checks the exact patch).
 * This fails when the suite runs on any other minor version, so a wrong runtime cannot pass.
 */
class PhpVersionTest extends TestCase
{
    public function testSuiteRunsOnPhp81()
    {
        $this->assertSame('8.1', PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION, 'This branch runs on PHP 8.1 only, not ' . PHP_VERSION);
    }
}

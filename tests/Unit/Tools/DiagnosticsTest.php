<?php
namespace flat\test\Unit\Tools;

use PHPUnit\Framework\TestCase;

class DiagnosticsTest extends TestCase
{
    /** @dataProvider diagnosticCases */
    public function testDiscoveryDiagnosticsFailEveryHarnessAction($mode, $level)
    {
        [$status, $output] = $this->canary($mode, 'trigger_error("discovery diagnostic canary", '.$level.');');
        $this->assertNotSame(0, $status, $output);
        $this->assertStringContainsString('discovery diagnostic canary', $output);
    }

    public static function diagnosticCases()
    {
        $cases = [];
        foreach (['unit', 'inventory', 'services-needed'] as $mode) {
            foreach (['E_USER_NOTICE', 'E_USER_WARNING', 'E_USER_DEPRECATED'] as $level) {
                $cases[$mode.' '.$level] = [$mode, $level];
            }
        }
        return $cases;
    }
    /** @dataProvider diagnosticCases */
    public function testDataProviderDiagnosticsFailEveryHarnessAction($mode, $level)
    {
        [$status, $output] = $this->canary($mode, 'trigger_error("provider diagnostic canary", '.$level.');', '', true);
        $this->assertNotSame(0, $status, $output);
        $this->assertStringContainsString('provider diagnostic canary', $output);
    }

    public function testCleanDiscoveryAndExecutionStillPass()
    {
        foreach (['unit', 'inventory', 'services-needed'] as $mode) {
            foreach ([false, true] as $provider) {
                [$status, $output] = $this->canary($mode, '', '', $provider);
                $this->assertSame(0, $status, $output);
            }
        }
    }

    /** @dataProvider executionLevels */
    public function testDiagnosticsDuringTestExecutionStillFail($level)
    {
        [$status, $output] = $this->canary('unit', '', 'trigger_error("execution diagnostic canary", '.$level.');');
        $this->assertNotSame(0, $status, $output);
        $this->assertStringContainsString('execution diagnostic canary', $output);
    }
    public static function executionLevels()
    {
        return [['E_USER_NOTICE'], ['E_USER_WARNING'], ['E_USER_DEPRECATED']];
    }

    private function canary($mode, $loading, $body = '', bool $provider = false)
    {
        $directory = sys_get_temp_dir().'/flat-diagnostics-'.bin2hex(random_bytes(8));
        mkdir($directory.'/bin', 0777, true);
        mkdir($directory.'/tests/tools', 0777, true);
        mkdir($directory.'/tests/Unit', 0777, true);
        $root = dirname(__DIR__, 3);
        copy($root.'/bin/test', $directory.'/bin/test');
        foreach (['inventory.php', 'services.php'] as $tool) {
            copy($root.'/tests/tools/'.$tool, $directory.'/tests/tools/'.$tool);
        }
        $test = $directory.'/tests/Unit/LoadCanaryTest.php';
        $config = $directory.'/phpunit.xml';
        if ($provider) {
            file_put_contents($test, '<?php class LoadCanaryTest extends \\PHPUnit\\Framework\\TestCase {'
                .' /** @dataProvider values */ public function testClean($value): void { $this->assertTrue($value); }'
                .' public static function values(): array { '.$loading.' return [[true]]; } }');
        } else {
            file_put_contents($test, '<?php '.$loading.' class LoadCanaryTest extends \\PHPUnit\\Framework\\TestCase { public function testClean(): void { '.$body.' $this->assertTrue(true); } }');
        }
        $bootstrap = getenv('FLAT_TEST_BOOTSTRAP') ?: dirname(__DIR__, 2).'/bootstrap.php';
        file_put_contents($config, '<phpunit cacheResult="false" failOnAllIssues="true" displayDetailsOnAllIssues="true" bootstrap="'.htmlspecialchars($bootstrap, ENT_QUOTES).'">'
            .'<testsuites><testsuite name="unit"><file>'.$test.'</file></testsuite></testsuites></phpunit>');
        $command = ['sh', $directory.'/bin/test', $mode];
        try {
            $process = proc_open($command, [0=>['file','/dev/null','r'], 1=>['file',$directory.'/out','w'], 2=>['redirect',1]], $pipes);
            $this->assertIsResource($process);
            $status = proc_close($process);
            return [$status, file_get_contents($directory.'/out')];
        } finally {
            $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST);
            foreach ($files as $file) $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
            rmdir($directory);
        }
    }
}

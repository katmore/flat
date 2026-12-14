<?php
namespace flat\test\Unit;

use PHPUnit\Framework\TestCase;

class OptionalIntegrationTest extends TestCase
{
    use \flat\test\Support\PhpSubprocess;

    public function testMissingIntegrationsExplainHowToInstallThem()
    {
        // Run without the runtime loader that supplies integrations to the full suite.
        $body = <<<'PHP'
$mongo = new class extends \flat\db\driver\mongo {
    public function connect(array $param = null) {}
};
$publisher = new class extends \flat\db\driver\rabbitmq {
    public function connect(array $param = null) {}
};
foreach ([
    fn() => new \flat\db\driver\rabbitmq(['host'=>'rabbit.invalid']),
    fn() => $publisher->publish(['msg'=>'test']),
    fn() => new \flat\vendor\azuyalabs\yasumi\dateQuery('2026-01-01'),
    fn() => $mongo->getMongoDBClient(),
    fn() => new class extends \flat\db\driver\mongo {},
] as $useFeature) {
    try {
        $useFeature();
        throw new \RuntimeException('Missing integration accepted');
    } catch (\LogicException $e) {
        echo $e->getMessage(), "\n";
    }
}
PHP;
        [$status, $out, $err] = $this->subprocess($body);
        $this->assertSame(0, $status, $err);
        $this->assertSame('', $err);
        $messages = explode("\n", trim($out));
        $this->assertCount(5, $messages);
        foreach (['php-amqplib/php-amqplib', 'php-amqplib/php-amqplib', 'azuyalabs/yasumi',
                  'mongodb/mongodb', 'alcaeus/mongo-php-adapter'] as $i => $package) {
            $this->assertStringContainsString('composer require '.$package, $messages[$i]);
        }
    }
}

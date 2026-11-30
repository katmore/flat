<?php
namespace flat\test\Unit\Db;

use PHPUnit\Framework\TestCase;

class MongoIdTest extends TestCase
{
    private const ID = '0123456789abcdef01234567';

    public function testComposerLoadsThePatchedClass()
    {
        $this->assertStringEndsWith('/src/MongoId.php', (new \ReflectionClass(\MongoId::class))->getFileName());
    }

    public function testNativeSerializationRoundTripsTheIdentifierAndJson()
    {
        $id = new \MongoId(self::ID);
        $serialized = serialize($id);
        $this->assertStringStartsWith('O:7:"MongoId":', $serialized);
        $restored = unserialize($serialized, ['allowed_classes'=>[\MongoId::class]]);
        $this->assertInstanceOf(\MongoId::class, $restored);
        $this->assertSame(self::ID, (string) $restored);
        $this->assertSame(self::ID, (string) $restored->toBSONType());
        $this->assertSame('{"$id":"'.self::ID.'"}', json_encode($restored));
    }

    public function testLegacyPhpPayloadsRemainReadable()
    {
        $legacy = 'C:7:"MongoId":24:{'.self::ID.'}';
        $restored = unserialize($legacy, ['allowed_classes'=>[\MongoId::class]]);
        $this->assertInstanceOf(\MongoId::class, $restored);
        $this->assertSame(self::ID, (string) $restored);
    }

    public function testDirectLegacySerializationMethodsRetainTheirContract()
    {
        $id = new \MongoId(self::ID);
        $this->assertSame(self::ID, $id->serialize());
        $this->assertSame(['id'=>self::ID], $id->__serialize());
        $other = new \MongoId;
        $other->unserialize($id->serialize());
        $this->assertSame(self::ID, (string) $other);
    }

    /** @dataProvider malformedPayloads */
    public function testMalformedNativePayloadsFailWithoutChangingTheIdentifier($payload)
    {
        $id = new \MongoId(self::ID);
        $this->expectException(\MongoException::class);
        $this->expectExceptionCode(19);
        try { $id->__unserialize($payload); }
        finally { $this->assertSame(self::ID, (string) $id); }
    }

    public static function malformedPayloads()
    {
        return [[[]], [['id'=>null]], [['id'=>[]]], [['id'=>'invalid']]];
    }
}

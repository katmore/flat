<?php
namespace flat\test\Unit\Db;

use PHPUnit\Framework\TestCase;

class MongoIdTest extends TestCase
{
    private const ID = '0123456789abcdef01234567';

    public function testComposerLoadsThePatchedClass()
    {
        $this->assertStringEndsWith('/shim/MongoId.php', (new \ReflectionClass(\MongoId::class))->getFileName());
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

    public function testIsValidAcceptsIdentifiersAndRejectsEverythingElse()
    {
        $this->assertTrue(\MongoId::isValid(self::ID));
        $this->assertTrue(\MongoId::isValid(strtoupper(self::ID)));
        $this->assertTrue(\MongoId::isValid(new \MongoId(self::ID)));
        $this->assertTrue(\MongoId::isValid(new \MongoDB\BSON\ObjectID(self::ID)));
        $this->assertFalse(\MongoId::isValid('not-an-id'));
        $this->assertFalse(\MongoId::isValid(self::ID.'0'));
        $this->assertFalse(\MongoId::isValid(123));
        $this->assertFalse(\MongoId::isValid(null));
    }

    public function testIdentifierComponentsAreDecodedFromTheHexString()
    {
        $id = new \MongoId(self::ID);
        $this->assertSame(0x01234567, $id->getTimestamp());
        $this->assertSame(0x234567, $id->getInc());
        $this->assertSame(0x01ef, $id->getPID());
        $this->assertSame(self::ID, $id->{'$id'});
        $this->assertNull($id->other);
    }

    public function testIdentifierIsCopiedFromAnotherIdentifierObject()
    {
        $this->assertSame(self::ID, (string) new \MongoId(new \MongoId(self::ID)));
        $this->assertSame(self::ID, (string) new \MongoId(new \MongoDB\BSON\ObjectID(self::ID)));
        $this->assertTrue(\MongoId::isValid((string) new \MongoId));
    }

    public function testInvalidIdentifierStringIsRejected()
    {
        $this->expectException(\MongoException::class);
        $this->expectExceptionCode(19);
        new \MongoId('invalid');
    }

    public function testIdPropertyIsReadOnlyAndRaisesTheDocumentedDeprecation()
    {
        $id = new \MongoId(self::ID);
        $this->assertTrue(isset($id->id));
        $this->assertFalse(isset($id->other));

        $raised = [];
        set_error_handler(function ($level, $message) use (&$raised) {
            $raised[] = [$level, $message];
            return true;
        });
        try {
            $id->id = 'changed';
            unset($id->id);
            $id->other = 'ignored';
            unset($id->other);
        } finally {
            restore_error_handler();
        }
        $this->assertSame([
            [E_USER_DEPRECATED, "The '\$id' property is read-only"],
            [E_USER_DEPRECATED, "The '\$id' property is read-only"],
        ], $raised);
        $this->assertSame(self::ID, (string) $id);
    }

    public function testHostnameIsTheMachinesHostname()
    {
        $this->assertSame(gethostname(), \MongoId::getHostname());
    }

    public function testSetStateReturnsNothingAsTheVendoredPatchDoes()
    {
        $this->assertNull(\MongoId::__set_state([]));
    }
}

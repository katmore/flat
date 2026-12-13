<?php
/**
 * SHIM. This is not flat's code. It is a patched copy of a third party's class, carried only to work
 * around breakage in a dependency, and it is meant to be deleted one day. See AGENTS.md,
 * "Compatibility shims live in `shim/`" and "Approved exceptions".
 *
 * APPROVED EXCEPTION to flat's class-name rules (approved 2026-12-13, pending the maintainer's
 * confirmation). Added by MOD-379, moved here from src/MongoId.php by MOD-401.
 *
 * WHY THIS FILE EXISTS
 *
 * 1. flat's Mongo driver, src/flat/db/driver/mongo.php, is written against the legacy ext-mongo API
 *    (\MongoClient, \MongoCollection). PHP removed that extension in 7.0.
 * 2. So flat requires alcaeus/mongo-php-adapter, which re-creates those classes on top of ext-mongodb.
 * 3. The adapter's own MongoCollection and MongoGridFS construct MongoId objects, so the class loads in
 *    any real use of the driver. flat's own code never names MongoId; it arrives through the adapter.
 * 4. The adapter's MongoId implements Serializable without __serialize()/__unserialize(). PHP 8.1 emits
 *    "MongoId implements the Serializable interface, which is deprecated" when that class loads.
 * 5. Prime directive 2 forbids hiding a PHP diagnostic, and alcaeus/mongo-php-adapter 1.2.5 is its last
 *    release, so there is no upstream fix to wait for. The cause is fixed here instead.
 *
 * WHAT THIS COPY CHANGES, against upstream 1.2.5
 *
 * Exactly two things. Everything else, the license block below included, is byte-identical upstream:
 *   - __serialize()/__unserialize() are added, so PHP 8.1 stops deprecating the class. The legacy
 *     Serializable methods still read old C-format payloads; new writes use O format.
 *   - jsonSerialize(): mixed replaces upstream's #[ReturnTypeWillChange] jsonSerialize().
 * Upstream provenance and hashes: docs/modernization/php-8.1/notes/VENDORED.md.
 *
 * HOW IT LOADS, and why that matters
 *
 * Through "autoload": {"files": [...]} in the repository's composer.json, so it is loaded eagerly at
 * bootstrap in every application that installs flat, whether or not that application uses Mongo. That
 * is deliberate: it puts this class in place ahead of the adapter's lazily autoloaded original, so this
 * patched version is the one that gets used. The class_exists() guard below stands this file down if
 * the adapter's class somehow loaded first; the PHP 8.1 deprecation then reappears in plain sight,
 * which is the intended failure mode. Nothing here suppresses it.
 *
 * DO NOT COPY THIS PATTERN
 *
 * This is the only class flat declares under a name it does not own. Vendored third-party code belongs
 * under src/flat/vendor/<author>/, re-namespaced so the autoloader finds it by path; see
 * src/flat/vendor/neitanod/forceutf8/Encoding.php. Do not add another file like this one.
 *
 * KNOWN QUIRK
 *
 * __set_state() has an empty body and returns NULL, though its docblock promises a new MongoId. Upstream
 * 1.2.5 is identical, so this copy is faithful rather than broken. Recorded as Q73; the maintainer decides.
 *
 * WHEN THIS FILE GOES AWAY
 *
 * It goes when alcaeus/mongo-php-adapter is retired or the issue is fixed upstream. The real exit is
 * porting src/flat/db/driver/mongo.php off the legacy API onto mongodb/mongodb, which flat already
 * requires: that removes the adapter, the vendored Alcaeus helper and this shim together.
 */
/*
 * THIS SOFTWARE IS PROVIDED BY THE COPYRIGHT HOLDERS AND CONTRIBUTORS
 * "AS IS" AND ANY EXPRESS OR IMPLIED WARRANTIES, INCLUDING, BUT NOT
 * LIMITED TO, THE IMPLIED WARRANTIES OF MERCHANTABILITY AND FITNESS FOR
 * A PARTICULAR PURPOSE ARE DISCLAIMED. IN NO EVENT SHALL THE COPYRIGHT
 * OWNER OR CONTRIBUTORS BE LIABLE FOR ANY DIRECT, INDIRECT, INCIDENTAL,
 * SPECIAL, EXEMPLARY, OR CONSEQUENTIAL DAMAGES (INCLUDING, BUT NOT
 * LIMITED TO, PROCUREMENT OF SUBSTITUTE GOODS OR SERVICES; LOSS OF USE,
 * DATA, OR PROFITS; OR BUSINESS INTERRUPTION) HOWEVER CAUSED AND ON ANY
 * THEORY OF LIABILITY, WHETHER IN CONTRACT, STRICT LIABILITY, OR TORT
 * (INCLUDING NEGLIGENCE OR OTHERWISE) ARISING IN ANY WAY OUT OF THE USE
 * OF THIS SOFTWARE, EVEN IF ADVISED OF THE POSSIBILITY OF SUCH DAMAGE.
 */

if (class_exists('MongoId', false)) {
    return;
}

use Alcaeus\MongoDbAdapter\TypeInterface;
use MongoDB\BSON\ObjectID;

class MongoId implements Serializable, TypeInterface, JsonSerializable
{
    /*
     * @var ObjectID
     */
    private $objectID;

    /**
     * Creates a new id
     *
     *
     * @link http://www.php.net/manual/en/mongoid.construct.php
     * @param string $id [optional] A string to use as the id. Must be 24 hexidecimal characters. If an invalid string is passed to this constructor, the constructor will ignore it and create a new id value.
     *
     * @throws MongoException
     */
    public function __construct($id = null)
    {
        $this->createObjectID($id);
    }

    /**
     * Check if a value is a valid ObjectId
     *
     * @link http://php.net/manual/en/mongoid.isvalid.php
     * @param mixed $value The value to check for validity.
     * @return bool
     */
    public static function isValid($value)
    {
        if ($value instanceof ObjectID || $value instanceof MongoId) {
            return true;
        } elseif (! is_string($value)) {
            return false;
        }

        return (bool) preg_match('#^[a-f0-9]{24}$#i', $value);
    }

    /**
     * Returns a hexidecimal representation of this id
     * @link http://www.php.net/manual/en/mongoid.tostring.php
     * @return string
     */
    public function __toString()
    {
        return (string) $this->objectID;
    }

    /**
     * Converts this MongoId to the new BSON ObjectID type
     *
     * @return ObjectID
     * @internal This method is not part of the ext-mongo API
     */
    public function toBSONType()
    {
        return $this->objectID;
    }

    /**
     * @param string $name
     *
     * @return null|string
     */
    public function __get($name)
    {
        if ($name === '$id') {
            return (string) $this->objectID;
        }

        return null;
    }

    /**
     * @param string $name
     * @param mixed $value
     */
    public function __set($name, $value)
    {
        if ($name === 'id') {
            trigger_error("The '\$id' property is read-only", E_USER_DEPRECATED);
            return;
        }
    }

    /**
     * @param string $name
     * @return bool
     */
    public function __isset($name)
    {
        return $name === 'id';
    }

    /**
     * @param string $name
     */
    public function __unset($name)
    {
        if ($name === 'id') {
            trigger_error("The '\$id' property is read-only", E_USER_DEPRECATED);
            return;
        }
    }

    /**
     * @return string
     */
    public function serialize()
    {
        return (string) $this->objectID;
    }

    /**
     * @param string $serialized
     */
    public function unserialize($serialized)
    {
        $this->createObjectID($serialized);
    }

    /** PHP's native serialization hooks retain the identifier and read old C payloads through Serializable. */
    public function __serialize(): array
    {
        return ['id' => $this->serialize()];
    }

    public function __unserialize(array $data): void
    {
        if (!isset($data['id']) || !is_string($data['id'])) {
            throw new MongoException('Invalid object ID', 19);
        }
        $this->unserialize($data['id']);
    }

    /**
     * Gets the incremented value to create this id
     * @link http://php.net/manual/en/mongoid.getinc.php
     * @return int Returns the incremented value used to create this MongoId.
     */
    public function getInc()
    {
        return hexdec(substr((string) $this->objectID, -6));
    }

    /**
     * (PECL mongo &gt;= 1.0.11)
     * Gets the process ID
     * @link http://php.net/manual/en/mongoid.getpid.php
     * @return int Returns the PID of the MongoId.
     */
    public function getPID()
    {
        $id = (string) $this->objectID;

        // PID is stored as little-endian, flip it around
        $pid = substr($id, 16, 2) . substr($id, 14, 2);
        return hexdec($pid);
    }

    /**
     * (PECL mongo &gt;= 1.0.1)
     * Gets the number of seconds since the epoch that this id was created
     * @link http://www.php.net/manual/en/mongoid.gettimestamp.php
     * @return int
     */
    public function getTimestamp()
    {
        return hexdec(substr((string) $this->objectID, 0, 8));
    }

    /**
     * Gets the hostname being used for this machine's ids
     * @link http://www.php.net/manual/en/mongoid.gethostname.php
     * @return string
     */
    public static function getHostname()
    {
        return gethostname();
    }

    /**
     * (PECL mongo &gt;= 1.0.8)
     * Create a dummy MongoId
     * @link http://php.net/manual/en/mongoid.set-state.php
     * @param array $props <p>Theoretically, an array of properties used to create the new id. However, as MongoId instances have no properties, this is not used.</p>
     * @return MongoId A new id with the value "000000000000000000000000".
     */
    public static function __set_state(array $props)
    {
    }

    /**
     * @return stdClass
     */
    public function jsonSerialize(): mixed
    {
        $object = new stdClass();
        $object->{'$id'} = (string) $this->objectID;
        return $object;
    }

    /**
     * @param $id
     * @throws MongoException
     */
    private function createObjectID($id)
    {
        try {
            if (is_string($id)) {
                $this->objectID = new ObjectID($id);
            } elseif ($id instanceof self || $id instanceof ObjectID) {
                $this->objectID = new ObjectID((string) $id);
            } else {
                $this->objectID = new ObjectID();
            }
        } catch (\Exception $e) {
            throw new MongoException('Invalid object ID', 19);
        }
    }
}

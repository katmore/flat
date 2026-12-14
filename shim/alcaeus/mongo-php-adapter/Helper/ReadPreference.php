<?php
/**
 * SHIM. This is not flat's code. It is a patched copy of one trait from a third party's package, carried
 * only to work around breakage in a dependency, and it is meant to be deleted one day. See AGENTS.md,
 * "Compatibility shims live in `shim/`" and "Approved exceptions".
 *
 * APPROVED EXCEPTION to flat's class-name rules (approved 2026-12-13, pending the maintainer's
 * confirmation). It declares a trait in the third party's own namespace, `Alcaeus\MongoDbAdapter\Helper`,
 * not in `flat\...`. Added by flat's change Q53, moved here from src/flat/vendor/alcaeus/ by MOD-403.
 *
 * WHY THIS FILE EXISTS
 *
 * 1. flat's Mongo driver, src/flat/db/driver/mongo.php, is written against the legacy ext-mongo API
 *    (\MongoClient, \MongoCollection). PHP removed that extension in 7.0.
 * 2. The optional legacy driver uses alcaeus/mongo-php-adapter, which re-creates those classes on top of ext-mongodb.
 * 3. The adapter's database, collection and GridFS classes all use its trait
 *    Alcaeus\MongoDbAdapter\Helper\ReadPreference, so it loads in any real use of the driver.
 * 4. That trait calls what ext-mongodb 1.20 deprecates: the integer `ReadPreference::RP_*` constants, an
 *    integer mode in the ReadPreference constructor and `ReadPreference::getMode()`. Every database object
 *    triggered the deprecation.
 * 5. Prime directive 2 forbids hiding a PHP diagnostic, and the adapter is archived (its 1.x branch ends in
 *    2023; 1.2.5 is its last release), so there is no upstream fix to wait for. The cause is fixed here
 *    instead. Maintainer question Q53 records the decision.
 *
 * WHAT THIS COPY CHANGES, against upstream 1.2.5
 *
 * Only what is marked `flat (Q53)` below: the string modes (they equal the legacy `\MongoClient::RP_*`
 * values, and the extension has always accepted them) replace the integer constants, and the mode is read
 * back through `bsonSerialize()`, which works on every extension version, through the added
 * getReadPreferenceModeString(). Everything else, the license block below included, is upstream's.
 * Upstream path: lib/Alcaeus/MongoDbAdapter/Helper/ReadPreference.php. Provenance and earlier local
 * changes: docs/modernization/php-7.4/notes/VENDORED.md.
 *
 * HOW IT TAKES EFFECT, and why that matters
 *
 * Composer loads this file at bootstrap alongside the MongoId patch. Only the
 * legacy adapter needs this trait. A second PSR-4 mapping for the same trait
 * makes optimized Composer builds report two competing definitions.
 * tests/Unit/Db/Mongo/ReadPreferenceTest.php asserts the loaded file is this one. If it ever is not, the
 * deprecations return in plain sight, which is the intended failure mode. Nothing here suppresses them.
 *
 * DO NOT COPY THIS PATTERN
 *
 * Do not override another package's class by declaring it under that package's namespace. Vendored
 * third-party code belongs under src/flat/vendor/<author>/, re-namespaced so the autoloader finds it by
 * path; see src/flat/vendor/neitanod/forceutf8/Encoding.php. Do not add another file like this one.
 *
 * WHEN THIS FILE GOES AWAY
 *
 * It goes when alcaeus/mongo-php-adapter is retired, dropped or fixed upstream. The real exit is porting
 * src/flat/db/driver/mongo.php off the legacy API onto mongodb/mongodb, which flat supports: that
 * removes the adapter, this shim and shim/MongoId.php together. Delete this file, its license and the
 * composer.json mapping at the same time.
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

namespace Alcaeus\MongoDbAdapter\Helper;

// Guard the declaration itself. PHP can bind an unconditional trait before an early return.
if (!trait_exists(ReadPreference::class, false) && interface_exists(\Alcaeus\MongoDbAdapter\TypeInterface::class)):

/**
 * alcaeus/mongo-php-adapter 1.2.5, `lib/Alcaeus/MongoDbAdapter/Helper/ReadPreference.php`, with flat's change (Q53).
 *
 * The adapter is archived (its 1.x branch ends in 2023) and calls what ext-mongodb 1.20 deprecates: the integer
 * `ReadPreference::RP_*` constants, an integer mode in the constructor and `ReadPreference::getMode()`. Every
 * database object triggered it. This copy passes the string modes the extension has always accepted (they equal the
 * legacy `\MongoClient::RP_*` values) and reads the mode back through `bsonSerialize()`, which works on every
 * extension version. Nothing else differs; each change is marked `flat (Q53)`.
 *
 * @internal
 */
trait ReadPreference
{
    /**
     * @var \MongoDB\Driver\ReadPreference
     */
    protected $readPreference;

    /**
     * @param string $readPreference
     * @param array $tags
     * @return bool
     */
    abstract public function setReadPreference($readPreference, $tags = null);

    /**
     * @return array
     */
    public function getReadPreference()
    {
        if ($this->readPreference === null) {
            // flat (Q53): the string mode, not the deprecated integer constant
            $this->readPreference = new \MongoDB\Driver\ReadPreference(\MongoClient::RP_PRIMARY);
        }

        // flat (Q53): the mode as a string, not the deprecated getMode()
        $mode = $this->getReadPreferenceModeString();

        switch ($mode) {
            case \MongoClient::RP_PRIMARY_PREFERRED:
                $type = \MongoClient::RP_PRIMARY_PREFERRED;
                break;
            case \MongoClient::RP_SECONDARY:
                $type = \MongoClient::RP_SECONDARY;
                break;
            case \MongoClient::RP_SECONDARY_PREFERRED:
                $type = \MongoClient::RP_SECONDARY_PREFERRED;
                break;
            case \MongoClient::RP_NEAREST:
                $type = \MongoClient::RP_NEAREST;
                break;
            default:
                $type = \MongoClient::RP_PRIMARY;
        }

        $readPreference = ['type' => $type];
        if ($this->readPreference->getTagSets() !== null && $this->readPreference->getTagSets() !== []) {
            $readPreference['tagsets'] = $this->readPreference->getTagSets();
        }

        return $readPreference;
    }

    /**
     * @return bool
     */
    protected function getSlaveOkayFromReadPreference()
    {
        // flat (Q53): the mode as a string, not the deprecated getMode()
        return $this->getReadPreferenceModeString() !== \MongoClient::RP_PRIMARY;
    }

    /**
     * flat (Q53): added. The mode of the current read preference as a string (`primary`, `primaryPreferred`,
     * `secondary`, `secondaryPreferred` or `nearest`), read through `bsonSerialize()` because `getMode()` is
     * deprecated from ext-mongodb 1.20 and `getModeString()` is missing from older extensions.
     *
     * @return string
     */
    protected function getReadPreferenceModeString()
    {
        return ((array) $this->readPreference->bsonSerialize())['mode'];
    }

    /**
     * @param string $readPreference
     * @param array $tags
     * @return bool
     */
    protected function setReadPreferenceFromParameters($readPreference, $tags = null)
    {
        // @internal Passing an array for $readPreference is necessary to avoid conversion voodoo
        // It should not be used externally!
        if (is_array($readPreference)) {
            return $this->setReadPreferenceFromArray($readPreference);
        }

        switch ($readPreference) {
            // flat (Q53): the string modes, not the deprecated integer constants
            case \MongoClient::RP_PRIMARY:
                $mode = \MongoClient::RP_PRIMARY;
                break;
            case \MongoClient::RP_PRIMARY_PREFERRED:
                $mode = \MongoClient::RP_PRIMARY_PREFERRED;
                break;
            case \MongoClient::RP_SECONDARY:
                $mode = \MongoClient::RP_SECONDARY;
                break;
            case \MongoClient::RP_SECONDARY_PREFERRED:
                $mode = \MongoClient::RP_SECONDARY_PREFERRED;
                break;
            case \MongoClient::RP_NEAREST:
                $mode = \MongoClient::RP_NEAREST;
                break;
            default:
                trigger_error("The value '$readPreference' is not valid as read preference type", E_USER_WARNING);
                return false;
        }

        if ($readPreference == \MongoClient::RP_PRIMARY && !empty($tags)) {
            trigger_error("You can't use read preference tags with a read preference of PRIMARY", E_USER_WARNING);
            return false;
        }

        $this->readPreference = new \MongoDB\Driver\ReadPreference($mode, $tags);

        return true;
    }

    /**
     * @param array $readPreferenceArray
     * @return bool
     */
    protected function setReadPreferenceFromArray($readPreferenceArray)
    {
        $readPreference = $readPreferenceArray['type'];
        $tags = isset($readPreferenceArray['tagsets']) ? $readPreferenceArray['tagsets'] : [];

        return $this->setReadPreferenceFromParameters($readPreference, $tags);
    }

    /**
     * @param bool $ok
     * @return bool
     */
    protected function setReadPreferenceFromSlaveOkay($ok = true)
    {
        $result = $this->getSlaveOkayFromReadPreference();
        $readPreference = new \MongoDB\Driver\ReadPreference(
            // flat (Q53): the string modes, not the deprecated integer constants
            $ok ? \MongoClient::RP_SECONDARY_PREFERRED : \MongoClient::RP_PRIMARY,
            $ok ? $this->readPreference->getTagSets() : []
        );

        $this->readPreference = $readPreference;

        return $result;
    }
}

endif;

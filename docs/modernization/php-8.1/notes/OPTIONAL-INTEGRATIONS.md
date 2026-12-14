# Optional integrations

Use the [install commands](../../../../README.md#optional-integrations-on-php-81)
in the application. Composer suggestions describe features. The application
chooses versions in its own requirements and commits its resulting lock.
The full test environment includes each integration independently of that choice.

## Why MongoDB has two paths

The base database constructor calls connect(). The MongoDB driver's default
connect(), CRUD operations and legacy collection methods use the adapter.
Its TypeConverter converts a BSON ObjectId to a global MongoId. PHP may also
restore one from session data before any database driver has been created.

Composer loads both files in shim/ at bootstrap. Each declares its patch
only when the adapter's TypeInterface exists and the original definition
has not already loaded. The check for the original disables autoload so it
cannot select the implementation we need to patch. Guarding the declaration
itself matters because PHP can bind a trait before an early return.
This also avoids competing PSR-4 definitions in optimized Composer builds.

A subclass using only getMongoDBClient() and getMongoDBCollection() can
override connect() to avoid opening a legacy connection. Those helpers
need the MongoDB library and matching native extension. They do not use
the adapter. Applications reading legacy IDs should install the adapter
before deploying or restoring sessions.

## Checks on PHP 8.1.34

- A clean consumer installed without ext-mongodb or sockets, iterated a
  collection and loaded neither patch. Missing integrations reported the
  installation command. The resolution check enforces this package boundary.
- With only mongodb/mongodb 1.21.6 and ext-mongodb 1.21.15, the direct client
  constructed with no adapter or patch. The 2.5 line also resolved against
  a simulated 2.5 extension. That last check verifies resolution only.
- With the legacy adapter, optimized Composer autoloading selected both
  patches without ambiguity. The adapter converted a BSON ID to MongoId and
  its value survived a serialization round trip.
- SDK 2.0.4 loaded all six sensitive-field rules without Doctrine annotations.
  The abandoned package, doctrine/lexer and psr/cache left the test lock.

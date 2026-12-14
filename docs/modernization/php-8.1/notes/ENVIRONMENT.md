# PHP 8.1 environment

The active harness uses PHP 8.1.34. Current packages are pinned in the two
committed test locks; native sources and services are pinned by Docker files.
Every eligible package is refreshed and validated in separate upgrade commits.
The [PHP 8.0 environment](../../php-8.0/notes/ENVIRONMENT.md) records the
previous baseline for comparison. This note records what each pin is and why it
was chosen; where a pin has since fallen behind its newest PHP 8.1-compatible
release, [DEPENDENCY-WORK.md](../active/DEPENDENCY-WORK.md) says so and why.

## Runtime

Docker registry inspection on 2026-11-29 resolves the official php:8.1-cli image
to PHP 8.1.34 (Debian trixie), index digest:

```text
php:8.1.34-cli@sha256:76e563191d1ade120313a8736df24154d21da5155c0756f147c0b01bd19d9087
```

The linux/amd64 manifest is
sha256:12154452109ad780fedbcf68b820a2b7dc5880d66ee38b7d87129c2de225f836.
The complete rebuilt image verifies PHP_VERSION, E_ALL and every extension
version. Native extensions are rebuilt from pinned sources; SSH crypto remains
isolated from PHP's own crypto library. Both Composer platforms pin 8.1.34.

PHP 8.1 security support ended on 2025-12-31. This phase is a stepping stone
toward current PHP; it is not the final production runtime target.

## Refresh work

The PHP 8.0 ceilings on AWS, MongoDB and PHPUnit are not PHP 8.1 decisions.
The [independent review](../history/ADVERSARIAL-REVIEW.md) resolved AWS SDK
3.401.5 and MongoDB library 1.21.6 with a clean audit. Every AWS release after
3.401.5 requires PHP >= 8.2 (3.413.2 of 2026-12-10 when last resolved on
2026-12-14), so 3.401.5 remains the newest PHP 8.1-compatible AWS release. The
adapter still requires the MongoDB library and extension's 1.x APIs; what that
holds back, and at what cost, is in
[DEPENDENCY-WORK.md](../active/DEPENDENCY-WORK.md).
Resolve current supported releases online, record their exact versions and
checksums, and test each upgrade independently. Check both root consumer
constraints and the isolated test manifests. A newer MongoDB major is not
automatically compatible with the legacy adapter.

Keep all error reporting enabled. The AWS minimum-PHP exception has been removed
with the runtime transition; the existing Authorize.Net and asset exceptions
remain scoped as recorded in AGENTS.md. The repository's optional
FLAT_TEST_CA_FILE build-secret input supports intercepted HTTPS without changing
TLS verification or embedding a workspace certificate in an image.

## Refreshed native MongoDB driver

MOD-384 builds 1.21.15, the newest stable 1.x driver compatible with the
adapter. The build verifies its version; the root manifest and test platform
require that minimum. The adapter's own library/driver constraints cap both
at ^1, so selecting 2.x would require replacing its legacy Mongo API.

Pinned source archives (SHA-256):
- PHP driver cd2404cc5870a072fc67c2aa6c7f1b34ce0e41c0:
  79583ea624b5cda2bc4e40c8b8f975438cb80fb579d6e55c066b0192490eb752
- Its C-driver submodule 0fe08e46860d53d4c9d3027157bfe58d82677348:
  9668c33354fbdfcfd7eb836d42c345d50c3f717cb2dc30bb2644202aa2642159

## Unchanged pins checked upstream

Stable tags and registry digests rechecked on 2026-11-29:

| Component | Current |
| --- | --- |
| Composer | 2.11.3 |
| Xdebug | 3.5.3 |
| ImageMagick | 7.1.2-36 |
| Imagick | 3.8.1 |
| OpenSSL | 4.1.0 |
| libssh2 | 1.11.1 |
| PHP SSH2 | 1.6.1 |
| Node | 26.13.1 |
| Alpine | 3.24.4 |
| OpenSSH server | 10.3_p1-r2 |
| MongoDB server | 9.0.8 |
| WireMock | 3.13.2 |
| S3Mock | 5.2.3 |
| php-amqplib | 3.7.5 |
| JShrink | 1.8.1 |
| forceutf8 | 2.0.4 |
| Parsedown | 1.8.0 |
| Parsedown Extra | 0.9.0 |

MongoDB, Node, Alpine, WireMock, S3Mock and Composer latest stable image
digests match their existing pins. RabbitMQ's current 4.4.1-alpine digest
is refreshed in MOD-394 with an independent full-suite validation.
Pre-release tags are not selected over stable releases.

MOD-392 selects PHPUnit 10.5.67; PHPUnit 11 requires PHP 8.2. Yasumi 2.9.0 is selected in MOD-389; 2.10 requires PHP >=8.2.
Authorize.Net is at 2.0.4, the newest release (MOD-409, MOD-410). It contains no
legacy classes, and flat's wrappers no longer need any: they were ported onto
`net\authorize\api`. The annotations dependency is Q75.

A strict offline PHP 8.1 probe reloads the SDK sensitive-field configuration:
with doctrine/annotations present it supplies six tags. Mounting only that
package empty made ANetSensitiveFields::fetchFromConfigFiles fail on a native
foreach warning, which is why the dependency was required.

Correction (2026-12-14): that probe was run against SDK 1.9.9, which serialized
through jms/serializer and so read annotations. SDK 2.0.4 declares only php,
ext-curl and ext-json, the port dropped jms/serializer from the lock, and
nothing in src or tests references the package. Whether the requirement is now
dead is Q75; the evidence gathered for it is in
[DEPENDENCY-WORK.md](../active/DEPENDENCY-WORK.md). It is still required until
a rebuild and a full suite run say otherwise.

## AWS SDK refresh

MOD-386 selects AWS SDK 3.401.5, the newest PHP 8.1-compatible release, and
raises both package and test constraints to ^3.401.5. AWS 3.409.0 requires PHP
8.2. Its eligible dependencies advance together: Guzzle 8.6.0, Promises 3.2.0,
PSR-7 3.6.0, JMESPath 2.11.0 and deprecation-contracts 3.8.1. Symfony filesystem
6.4.50 and polyfill-php82 1.43.0 are newly required by that stack.

PKSA-4t1p-xpk2-nsss and PKSA-dxyf-6n16-t87m are removed from the resolution
exceptions. MOD-387 below removes the remaining two MongoDB advisories
and their exceptions.

## MongoDB library refresh

MOD-387 selects 1.21.6, the newest stable library in the adapter's supported
1.x range. Root and runtime requirements now start at ^1.21.6. The obsolete
polyfill-php81 dependency is removed. No advisory exceptions remain; fresh
consumer/runtime resolutions and both committed lock audits are checked by
docker/bin/check-resolution. [Security and abandonment details](DEPENDENCY-ALERTS.md).

PHPUnit runs with a bounded 512 MB heap through bin/test. Current SDKs make
coverage serialization exceed the image's normal 128 MB default; the default
image limit and diagnostic policy are unchanged.

## Yasumi refresh

MOD-389 upgrades the optional holiday integration's test dependency from
2.7.0 to 2.9.0, the newest release resolved for PHP 8.1. The test manifest
starts at ^2.9; the framework does not add a new mandatory holiday package.
Other runtime packages are unchanged in this step.

## Retained payment SDK dependency graph

MOD-390 retained Authorize.Net 1.9.9 and refreshed its eligible serialization
dependencies: Doctrine Instantiator 2.0.0, Lexer 3.0.3, phpdoc-parser 2.5.1
and Symfony YAML 6.4.51. The old doctrine/deprecations package was removed.
MOD-409 and MOD-410 then moved to 2.0.4, which needs only ext-curl and ext-json:
the runtime lock drops jms/serializer, jms/metadata, doctrine/instantiator,
goetas-webservices/xsd2php-runtime, phpstan/phpdoc-parser and symfony/yaml
altogether, so that graph is gone rather than refreshed.
JMS Serializer 3.32.9, Metadata 2.9.0 and annotations 2.0.2 are already the
newest eligible versions. The YAML vulnerable-version conflicts remain.
PHPUnit 10 no longer needs its own Instantiator package; the runtime SDK
retains the current 2.0.0 dependency.

## AMQP dependency graph

MOD-391 keeps the latest PHP 8.1-compatible php-amqplib, 3.7.5, and upgrades
its compatible phpseclib dependency to 4.0.4. The obsolete random_compat
package is removed. The test manifest starts at ^3.7.5; this does not add
a new mandatory AMQP package to the framework's root manifest.

## PHPUnit refresh

MOD-392 selects PHPUnit 10.5.67 and CodeCoverage 10.1.16, with parser 5.10.0
and the current compatible Sebastian/PHPUnit dependencies. Both root dev
and tools requirements start at ^10.5.67. All 147 existing providers become
static; three pure helpers are static too. Two private helpers are renamed
to avoid final TestCase methods, and two dataset labels move to the correct
outer level without changing inputs.

Native PHPUnit 10 issue-failure settings replace the removed conversion
settings. Source filtering stays the same and real subprocess coverage is
merged through the new native API. [Coverage comparison](TEST-COVERAGE.md)
records the analyser's newly counted empty definitions and exact results.

## RabbitMQ index refresh

MOD-394 pins the current 4.4.1-alpine multiarch index:

```text
sha256:a6b49ed79df2bc842eb3df93bdf5250d1abed236350b3e4560932e805253946c
```

Its Linux/amd64 image is unchanged from the prior index:

```text
sha256:3d0c32a14c641313aef673cbc6fa8b3fd88ba60936a807dbc21d2c328049c48c
```

Other stable service/base digests match their current upstream references.
The OpenSSH server package also matches Alpine's repository at 10.3_p1-r2.

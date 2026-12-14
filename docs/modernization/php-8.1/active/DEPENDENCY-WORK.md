# Dependency currency

The PHP 8.1 Composer sweep covers the runtime and tools locks and a fresh
consumer. The [optional integration checks](../notes/OPTIONAL-INTEGRATIONS.md)
record what an application gets without installing an integration.

The companion records are [the environment note](../notes/ENVIRONMENT.md) for
what each pin is and why, [the security note](../notes/DEPENDENCY-ALERTS.md)
for advisories, and [the work list](KNOWN-DEFECTS.md) for the questions.

## Current, verified

- `authorizenet/authorizenet` 2.0.4, the newest release (MOD-409, MOD-410).
- `aws/aws-sdk-php` 3.401.5. This is genuinely the newest PHP 8.1 release:
  3.413.2 (2026-12-10) requires PHP >= 8.2.
- `phpunit/phpunit` 10.5.67; PHPUnit 11 requires PHP 8.2.
- `azuyalabs/yasumi` 2.9.0; 2.10 requires PHP >= 8.2.
- `php-amqplib/php-amqplib` 3.8.0 in the test runtime (MOD-416).

## Behind, and why

### MongoDB held at 1.x by the adapter

The legacy MongoClient and CRUD paths require alcaeus/mongo-php-adapter
1.2.5. It limits those users to the 1.x library and extension, tested with
mongodb/mongodb 1.21.6 and ext-mongodb 1.21.15. The adapter has had no
release since 2023. Its two compatibility patches live in shim/.

A direct client install can resolve mongodb/mongodb 2.5.2 with ext-mongodb
2.5.10 on PHP 8.1. Test the native 2.x stack before recommending it. Replacing
legacy objects returned by the CRUD driver is a separate public API decision.

### Support limits

Both locks match a fresh compatible resolution. CodeCoverage 10 constrains
theseer/tokenizer to 1.x. PHPUnit 10 is on [life support](https://phpunit.de/supported-versions.html)
and [PHP 8.1 is end of life](https://www.php.net/eol.php). A clean audit
does not extend either support window.

## A harness defect found on the way

The test image is tagged `flat-tests-php81` with no project prefix, so two
agents building at once overwrite each other's image while
`COMPOSE_PROJECT_NAME` keeps their containers apart. It cost a confusing run
during the Authorize.Net port. The tag should carry the same project
discriminator the Compose project does.

## Not checked

Stated so the next agent does not read this file as a clean bill of health.

- Service and base image currency was last rechecked on 2026-11-29 and is
  recorded in the environment note. It was not re-resolved in this sweep.
- `DEFERRED-V2.md` items 1, 3 and 4 were not audited. Item 2's premise turned
  out to be false (MOD-411), which is reason enough to read the other three
  against the code rather than trusting them.
- The vendored copies under `src/flat/vendor` have their own currency
  questions; those are [VENDOR-WORK.md](VENDOR-WORK.md) and Q74 to Q78.

## Next decision

Review a native replacement for legacy MongoDB CRUD before retiring the adapter.

# Dependency currency

What this is: the sweep the maintainer asked for on 2026-12-14, after the
Authorize.Net SDK turned out to have been six years behind without anything in
the repository saying so. The question it answers is "what else is stuck at an
unsupported point". Versions here were resolved from Packagist, PECL and the
committed locks on 2026-12-14; nothing in it is recalled.

The companion records are [the environment note](../notes/ENVIRONMENT.md) for
what each pin is and why, [the security note](../notes/DEPENDENCY-ALERTS.md)
for advisories, and [the work list](KNOWN-DEFECTS.md) for the questions.

## Current, verified

- `authorizenet/authorizenet` 2.0.4, the newest release (MOD-409, MOD-410).
- `aws/aws-sdk-php` 3.401.5. This is genuinely the newest PHP 8.1 release:
  3.413.2 (2026-12-10) requires PHP >= 8.2.
- `phpunit/phpunit` 10.5.67; PHPUnit 11 requires PHP 8.2.
- `azuyalabs/yasumi` 2.9.0; 2.10 requires PHP >= 8.2.
- `php-amqplib/php-amqplib` 3.7.5, the newest PHP 8.1 release.

## Behind, and why

### Guzzle 8.6.0 against 8.7.0

Both committed locks hold `guzzlehttp/guzzle` 8.6.0. The newest release is
8.7.0 (2026-12-10) and it allows `^7.4 || ^8.0`, so PHP 8.1 is not the reason.
AWS 3.401.5 asks for `^7.8.2 || ^8.0`, so a fresh resolution today takes 8.7.0
and the locks no longer match one.

The locked version carries two open low-severity advisories:

| Advisory | Affects | Severity |
| --- | --- | --- |
| PKSA-3vmw-783p-b41f | >= 8.0.0, < 8.6.4 | low |
| PKSA-qbjw-g7cw-56zd | >= 8.0.0, < 8.6.1 | low |

8.7.0 clears both. This is the one straightforward upgrade in the sweep: raise
the constraint, regenerate both locks, run the suite, record it.

### MongoDB held at 1.x by the adapter

This is the Authorize.Net pattern again, and it is the largest item left.

| Component | flat requires | Newest | Blocked by |
| --- | --- | --- | --- |
| `mongodb/mongodb` | ^1.21.6 | 2.5.2 (2026-12-01) | the adapter |
| `ext-mongodb` | ^1.21.15 | 2.5.10 | the adapter |
| `alcaeus/mongo-php-adapter` | ^1.0 | 1.2.5 (2023-11-29) | nothing |

The library's 2.5.2 release requires `php: ^8.1`, so PHP 8.1 does not block it
either; it requires `ext-mongodb: ^2.5`. The whole hold is
`alcaeus/mongo-php-adapter` 1.2.5, which pins `mongodb/mongodb: ^1.0.1` and
`ext-mongodb: ^1.2.0` and has had no release since 2023-11-29.

The adapter is in the tree for one reason: `src/flat/db/driver/mongo.php` is
written against the removed `ext-mongo` API and the adapter re-implements that
API on top of the modern driver. Both of flat's shims exist only to patch that
adapter — `shim/MongoId.php` and
`shim/alcaeus/mongo-php-adapter/Helper/ReadPreference.php` — so retiring it
retires both.

What the maintainer should know before deciding: this is not a version bump.
Porting `src/flat/db/driver/mongo.php` onto `mongodb/mongodb` directly is a
rewrite of flat's Mongo driver and it changes what consumers hold, exactly as
the Authorize.Net port did. It should not be started inside the PHP 8.1 phase
without an explicit decision, and it needs its own question number and its own
evidence note, written the way
[AUTHORIZE-SDK.md](../notes/AUTHORIZE-SDK.md) was, before any code moves.

### doctrine/annotations

`composer.json` requires `doctrine/annotations ^2.0` and both locks hold 2.0.2.
Nothing in `src` or `tests` references it. The environment note used to explain
it as an undeclared dependency of the payment SDK, which was true of SDK 1.9.9:
that generation serialized through `jms/serializer`, which reads annotations.

That explanation no longer holds. SDK 2.0.4 declares only `php`, `ext-curl` and
`ext-json`, and the port dropped `jms/serializer` from the lock altogether. The
only file in the installed SDK that mentions annotations at all is
`lib/net/authorize/util/SensitiveTag.php`, whose `use JMS\Serializer\Annotation\Type`
lines are never reached in code and whose one Doctrine mention is a `//to do:`
comment. `ANetSensitiveFields` reads a JSON file, not annotations.

So the requirement looks dead, but "looks dead" is not a finding: settling it
means removing it from both manifests, rebuilding and running the suite plus
the strict offline probe the environment note describes. That is cheap and it
belongs to Q75, which already asks the question. This paragraph is the evidence
Q75 was missing.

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

## Order of work

1. Guzzle to 8.7.0. Self-contained, clears two advisories, no decision needed.
2. Q75, with the annotations evidence above.
3. The Mongo question, which needs the maintainer before anything is written.

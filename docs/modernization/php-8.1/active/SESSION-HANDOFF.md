# Current work

## Runtime migration

The package requires PHP 8.1 and Docker runs PHP 8.1.34. The latest full run passes all
1,771 tests with 100% configured coverage (332 classes, 1,108 methods, 8,906
lines), plus 45 JavaScript checks. E_ALL and discovery diagnostics remain
strict; the obsolete AWS exception is removed. All 602 API entries load.
The approved IteratorAggregate/native-type changes target v2.81.0.

The [review](../history/ADVERSARIAL-REVIEW.md) and
[resolved defects](../history/KNOWN-DEFECTS.md) are archived. Continue with
the dependency refresh below; the phase is not release-ready.

## Dependencies and security

- Refresh every tool/service/package to the newest release PHP 8.1 supports,
  one at a time: full suite, separate commit and change-log entry for each.
  Start from the [inherited environment](../notes/ENVIRONMENT.md); verify current
  upstream constraints rather than copying PHP 8.0 compatibility ceilings.
- AWS SDK 3.401.5, MongoDB library 1.21.6 and driver 1.21.15 are selected.
  Their four advisory exceptions are removed and fresh default consumer/runtime
  resolution plus both lock audits pass. Continue Yasumi, PHPUnit, the retained
  SDK/AMQP dependency graphs and RabbitMQ's refreshed digest separately.
- Fix the newly demonstrated XML metadata field loss, KD-146, before exit.
- Revisit PHPUnit (10 is now eligible), its configuration, data providers,
  fixtures and strict error handling as a separate tool upgrade. Do not lose
  warning, notice, deprecation, risky-test or coverage checks during migration.
- Audit both committed locks and revisit dismissed GitHub dependency alerts.
  Preserve the YAML vulnerable-version conflicts and the SDK's annotations
  dependency until a strict probe proves a replacement is safe.

## PHP 8.1 syntax

After runtime and dependency checks pass, assess first-class callables and
readonly internal state for concrete simplifications. Prove initialization and
callback behavior before changing them. Keep syntax work in separate commits
with an unchanged API comparison; introducing public enums, intersection types
or readonly properties requires a consumer-compatibility decision first.

## Verification and exit

Run `docker/bin/test all --coverage`, `docker/bin/test-javascript`,
`docker/bin/check-resolution` and `docker/bin/check-docs`. Compare a complete
API dump with the [PHP 8.0 snapshot](../../php-8.0/notes/API-PHP80.json), record
every difference and load failure, and lint all source/test PHP files. Update
the root README and test workflow to describe the runtime actually in use.

After changing tests, generate the new inventory safely:

```sh
tmp=$(mktemp) && docker/bin/test inventory docs/modernization/php-8.1/active/KNOWN-DEFECTS.md > "$tmp" && chmod 644 "$tmp" && mv "$tmp" docs/modernization/php-8.1/TEST-INVENTORY.md
```

Carry the existing whole-suite coverage and diagnostic requirements forward;
the [baseline note](../notes/BASELINE.md) distinguishes inherited results from
checks rerun here. Real Authorize.Net sandbox validation remains an explicit
separate command with privately supplied sandbox credentials.

## Inherited project follow-ups

- flat-webapp now has a php-8.1 branch at its PHP 8.0 baseline; its instructions
  still name php-8.0. The [current static scan](../notes/CONSUMER-CHECK.md) finds
  no call-site changes for either collection proposal. Runtime integration is pending.
- Sample-app release-lock update and real HTTP integration on its matching PHP
  runtime remain outstanding. Do not claim the prior static scan proves them.
- Private-consumer compatibility checks still require the owner's environment.
- Optional cleanup: untouched source headers still name older PHP versions.
- The maintainer handles phase completion, versioning, releases and master.

Work and push only on php-8.1. Next change: MOD-388. Next defect/question:
KD-147 and Q73. Record consumer-visible changes in [consumer impact](CONSUMER-IMPACT.md).

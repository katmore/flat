# Current work

## Runtime migration

The owner has authorized implementation beyond the review. Work through the
[review work list](KNOWN-DEFECTS.md) first, beginning with discovery diagnostics.
A full PHP 8.1 result is impossible until its load-time return errors are fixed.

1. Implement the approved [KD-134 / Q67–Q68](KNOWN-DEFECTS.md) design:
   IteratorAggregate with independent native iterators and unchanged direct
   cursor results; native types for the other internal-interface methods.
   The owner approved v2.81.0 and incrementing the major for later breaks.
2. Pin the verified PHP 8.1.34 image in `docker/Dockerfile`, update both
   Composer platform pins and the image's version assertion, then update
   `tests/Unit/PhpVersionTest.php`. Rename the default image to flat-tests-php81
   everywhere, including JavaScript and mutation wrappers. Keep E_ALL and
   strict diagnostic failures; do not use ReturnTypeWillChange.
3. Fix PHP 8.1 diagnostics at their source, including internal-interface
   return types, null passed to nonnullable internal parameters, lossy
   float-to-int conversions and affected third-party code. Review reserved
   names such as enum in generated-class-name helpers. A source scan is not
   a substitute for loading all framework entries and exercising the suite.
4. Remove the AWS minimum-PHP deprecation setup/restoration from
   `tests/Unit/Cloud/AwsConfigTest.php` and
   `tests/Unit/Cloud/S3MultipartTest.php`, its stale support-file guidance and
   the approved exception in `AGENTS.md`. Retain the other approved exceptions.
5. Run the full suite with coverage before separate dependency refreshes.
   Document runtime compatibility separately from deliberate behavior changes.

## Dependencies and security

- Refresh every tool/service/package to the newest release PHP 8.1 supports,
  one at a time: full suite, separate commit and change-log entry for each.
  Start from the [inherited environment](../notes/ENVIRONMENT.md); verify current
  upstream constraints rather than copying PHP 8.0 compatibility ceilings.
- Prioritize patched AWS SDK and MongoDB library/extension releases. The root
  MongoDB constraint remains ^1.0.0; check the adapter's compatibility before
  selecting an extension or changing its public dependency range.
- Remove all four PHP 8.0-only advisory exceptions from the runtime manifest
  when patched dependencies resolve. Update `tests/tools/check-resolution.php`
  to require fresh default consumer/runtime resolution on dev-php-8.1 with no
  exceptions and clean advisory audits. Its current expected-failure checks
  intentionally describe PHP 8.0 and must change with that remediation.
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
- Triage the eight older [PHP 7.3 mutation survivors](../../php-7.3/history/MUTATION-PROBE.md).
- Optional cleanup: untouched source headers still name older PHP versions.
- The maintainer handles phase completion, versioning, releases and master.

Work and push only on php-8.1. Next change: MOD-378. Next defect/question:
KD-142 and Q72. Record consumer-visible changes in [consumer impact](CONSUMER-IMPACT.md).

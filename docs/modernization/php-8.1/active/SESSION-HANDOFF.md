# Current work

## Runtime migration

The package requires PHP 8.1 and Docker runs PHP 8.1.34. MOD-383 passes all
1,766 tests with 100% configured coverage (332 classes, 1,108 methods, 8,906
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
- Close the [PHP 7.3 mutation survivors](../../php-7.3/history/MUTATION-PROBE.md):
  a PHP 8.1 rerun selects 13 mutations on their eight source lines; four die
  and nine survive. Two CLI boundary mutations and the structure metadata's
  URI flag appear equivalent. Add focused regressions for no-cookie settings,
  exact-limit image identity, first-match non-resolver routing, rejecting
  non-design classes, and metadata indentation; rerun the planted bugs.
- Optional cleanup: untouched source headers still name older PHP versions.
- The maintainer handles phase completion, versioning, releases and master.

Work and push only on php-8.1. Next change: MOD-385. Next defect/question:
KD-146 and Q73. Record consumer-visible changes in [consumer impact](CONSUMER-IMPACT.md).

# Release and consumer checks

PHP 8.1 implementation is verified on php-8.1 for the v2.81.0 target.
The [phase overview](../README.md), [consumer ledger](CONSUMER-IMPACT.md),
[API record](../notes/API-COMPARISON.md) and
[coverage comparison](../notes/TEST-COVERAGE.md) describe the result.
All runtime packages match a fresh newest-compatible PHP 8.1 resolution;
PHPUnit 10.5.67 and the current service/base/native pins are validated.

## Maintainer decisions

- Q72: decide whether to retire the deprecated Authorize.Net wrappers in
  v2.81.0 or retain them for a later major. They remain, with SDK 1.9.9 and
  required annotations. No feature deletion is inferred from the v2 target.
- The maintainer decides phase completion, release/tag creation and master.
  There is no publication, release or master-merge authorization.

## Consumer verification

- flat-webapp's php-8.1 branch remains at its PHP 8.0 application baseline.
  The [static scan](../notes/CONSUMER-CHECK.md) found no affected Iterator
  hints/guards or template-data/DOM overrides. Its Composer/runtime update
  and real HTTP integration require a separate application task.
- Validate private consumers against the ledger: native return overrides,
  independent iteration, PDO number types, escaping output, XML metadata
  and MongoId storage/reader migration.
- Real Authorize.Net sandbox validation is an explicit separate command with
  privately supplied sandbox credentials; all uses a local stand-in.
- GitHub Dependabot alert reads return HTTP 403. The
  [security note](../notes/DEPENDENCY-ALERTS.md) records the four advisories
  fixed in this branch and the default-branch alert follow-up.

## Maintenance reference

Five existing empty definitions are newly counted by CodeCoverage 10 and
remain unexercised. The comparison records them; no previously measured
method lost coverage. Review their intended role before assigning/removing
behaviour. Optional cleanup of untouched source PHP-version headers remains.
The [inherited mutation findings](../history/MUTATION-TRIAGE.md) are triaged.

Work only on php-8.1. Next change: MOD-395; next defect/question: KD-147/Q73.

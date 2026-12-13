# Release and consumer checks

PHP 8.1 implementation is verified on php-8.1 for the v2.81.0 target.
The [phase overview](../README.md), [consumer ledger](CONSUMER-IMPACT.md),
[API record](../notes/API-COMPARISON.md) and
[coverage comparison](../notes/TEST-COVERAGE.md) describe the result.
All runtime packages match a fresh newest-compatible PHP 8.1 resolution;
PHPUnit 10.5.67 and the current service/base/native pins are validated.

## Second review: what is left

Findings F1 to F4 of [the second review](ADVERSARIAL-REVIEW-2.md) are resolved
(MOD-395 to MOD-398). Still open, all needing the maintainer:

- F3 follow-up: ratify or reword the `shim/MongoId.php` entry added to
  AGENTS.md "Approved exceptions"; that list is the maintainer's alone.
- F4 follow-up: confirm the recorded KD-146 timing exception.
- F5: decide the five empty legacy definitions. Two are live hooks and merely
  untested (`flat\orm::_exists`, reached from `exists()`, and
  `flat\data\orm\driver::__construct`); the three
  `flat\route\collection` hooks (`_added`, `_validate`, `_filter`) are called
  by nothing in src or tests, the live convention being `_validate_data()` and
  the `member_validate`/`member_filter` interface. Recommendation: cover the two
  live hooks in this phase and treat the three dead ones as a v2 removal for
  DEFERRED-V2.md, since a consumer may override them.
- F6: confirm Q67 to Q71 and the v2.81.0 target; the repository holds no answer
  text or date for them.
- F7: flat-webapp's php-8.1 branch is still its PHP 8.0 application baseline.
- Q73: the vendored `MongoId::__set_state()` NULL result, which matches
  upstream 1.2.5 exactly. See [the work list](KNOWN-DEFECTS.md).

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

Work only on php-8.1. Next change: MOD-399; next defect/question: KD-148/Q74.

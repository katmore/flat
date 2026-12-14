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

- Q72 is answered (2026-12-14): ported, not retired. The ten coupled files run on
  `net\authorize\api` and flat requires SDK 2.0.4 (MOD-409, MOD-410); the other
  35 keep their names and behaviour. Still open from it is **Q79**, which endpoint
  a subscription goes to. The legacy client ignored `_get_end_point()` and was
  sandbox unless a consumer hook or `AUTHORIZENET_SANDBOX` said otherwise; the new
  one uses `_get_end_point()` alone, so a live integration configured the old way
  would post to sandbox. That is a real-money question and must be settled before
  release. Evidence: [AUTHORIZE-SDK.md](../notes/AUTHORIZE-SDK.md).
- Q74 to Q78: the `src/flat/vendor` folder. The part that retires no class name
  is done (MOD-403, MOD-404). The rest waits on four decisions, each with a
  recommendation in [KNOWN-DEFECTS.md](KNOWN-DEFECTS.md): the two dependencies
  flat uses but does not require, the markdown parser, JShrink, and
  `dateQuery`'s name. The plan and the order of work are in
  [VENDOR-WORK.md](VENDOR-WORK.md).
- Two AGENTS.md "Approved exceptions" entries are marked pending the
  maintainer's confirmation: `shim/MongoId.php` (MOD-379) and
  `shim/alcaeus/mongo-php-adapter/Helper/ReadPreference.php` (MOD-403). That
  list is the maintainer's alone, so both need ratifying or striking.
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

The suite's assertion count moves between runs on identical code: 8,564 to
8,601 over six runs of the same 1,791 tests, including two runs that changed no
PHP at all. The test count and the result never vary. A filtered rerun of the
file-walking tests was stable, so the variance is in the service-backed tests,
where some assertions run only on a retry path. Nothing is hidden by it, but an
assertion count that cannot be compared between runs is worth settling; it is
not yet investigated.

Work only on php-8.1. Next change: MOD-413; next defect/question: KD-148/Q82.

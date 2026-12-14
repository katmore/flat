# Session handoff

Work on `php-8.1` only, and push every change there. `master` is the
maintainer's alone (AGENTS.md prime directive 1) and is at `d6172fe`.
Next change: MOD-415; next defect/question: KD-148/Q82.

PHP 8.1 implementation is verified for the v2.81.0 target. The
[phase overview](../README.md), [consumer ledger](CONSUMER-IMPACT.md),
[API record](../notes/API-COMPARISON.md) and
[coverage comparison](../notes/TEST-COVERAGE.md) describe the result.
PHPUnit 10.5.67 and the current service, base and native pins are validated.

Last measured on 2026-12-14, after the payment SDK port: OK (1816 tests, 10293
assertions); classes 329/335, methods 1,152/1,161, lines 9,087/9,100; the API
snapshot holds 601 entries. Both generated records — the API snapshot and the
test inventory — were regenerated against that tree. Regenerate the inventory
through Docker whenever tests change, and the API snapshot whenever a public
declaration changes; both are generated and are never edited by hand.

The phase is no longer only a PHP version step. Three other threads are open
and each has its own file:

| Thread | Status | File |
| --- | --- | --- |
| Payment SDK port | landed, one release blocker | [AUTHORIZE-SDK.md](../notes/AUTHORIZE-SDK.md) |
| Vendor folder and shims | part done, four decisions | [VENDOR-WORK.md](VENDOR-WORK.md) |
| Dependency currency | swept, three items | [DEPENDENCY-WORK.md](DEPENDENCY-WORK.md) |

## The payment SDK port

Q72 is answered (2026-12-14): ported, not retired. The ten coupled files run on
`net\authorize\api` and flat requires SDK 2.0.4 (MOD-409, MOD-410, MOD-412);
the other 35 keep their names and behaviour. SDK 2.0.0 also changed the wire
format from XML to JSON, so the local mock's 50 stubs were converted from
`matchesXPath` to `matchesJsonPath`.

**Release blocker, real money: Q79.** The legacy subscription client ignored
`_get_end_point()` and went to sandbox unless a consumer hook or
`AUTHORIZENET_SANDBOX` said otherwise; the new client uses `_get_end_point()`
alone. A live integration configured the old way would post to sandbox. This
must be settled before release.

Q80 (the phantom `customer` parameter of `create()`) and Q81
(`failure::$response_subcode` now always null) came out of the same port.

The local mock is a hand-written stand-in, not recorded sandbox traffic. For
`createCustomerProfileTransaction` it maps `transactionResponse` without
parsing `directResponse`. Real sandbox validation stays an explicit separate
command with privately supplied credentials.

## The vendor folder and the shims

Shims live in `shim/` at the repository root, not in `src/` — the rule and the
reasoning are in AGENTS.md. The part of the vendor cleanup that retires no
class name is done (MOD-403, MOD-404). The rest waits on Q74 to Q78, each with
a recommendation in [the work list](KNOWN-DEFECTS.md); the plan and the order
of work are in [VENDOR-WORK.md](VENDOR-WORK.md).

Two AGENTS.md "Approved exceptions" entries are marked pending the maintainer's
confirmation: `shim/MongoId.php` (MOD-379) and
`shim/alcaeus/mongo-php-adapter/Helper/ReadPreference.php` (MOD-403). A third
note records the two Authorize.Net entries removed on 2026-12-14, also pending.
That list is the maintainer's alone, so all of it needs ratifying or striking.

## Second review: what is left

Findings F1 to F4 of [the second review](ADVERSARIAL-REVIEW-2.md) are resolved
(MOD-395 to MOD-398). Still open, all needing the maintainer:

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
- Q73: the `shim/MongoId::__set_state()` NULL result, which matches upstream
  1.2.5 exactly.

## Consumer verification

- flat-webapp's php-8.1 branch remains at its PHP 8.0 application baseline.
  The [static scan](../notes/CONSUMER-CHECK.md) found no affected Iterator
  hints/guards or template-data/DOM overrides. Its Composer/runtime update
  and real HTTP integration require a separate application task.
- Validate private consumers against the ledger: native return overrides,
  independent iteration, PDO number types, escaping output, XML metadata,
  MongoId storage/reader migration, and the payment wrapper changes.
- GitHub Dependabot alert reads return HTTP 403. The
  [security note](../notes/DEPENDENCY-ALERTS.md) records the advisories fixed
  in this branch and the default-branch alert follow-up; the two open Guzzle
  advisories are in [DEPENDENCY-WORK.md](DEPENDENCY-WORK.md).

## Maintenance reference

Five existing empty definitions are newly counted by CodeCoverage 10 and
remain unexercised. The comparison records them; no previously measured
method lost coverage. Review their intended role before assigning/removing
behaviour. Optional cleanup of untouched source PHP-version headers remains.
The [inherited mutation findings](../history/MUTATION-TRIAGE.md) are triaged.

The suite's assertion count moves between runs on identical code. It was 8,564
to 8,601 over six runs of 1,791 tests before the port, and 10,262 to 10,277
over four runs of 1,816 tests after it, including runs that changed no PHP at
all. The test count and the result never vary. A filtered rerun of the
file-walking tests was stable, so the variance is in the service-backed tests,
where some assertions run only on a retry path. Nothing is hidden by it, but an
assertion count that cannot be compared between runs is worth settling; it is
not yet investigated.

The test image is tagged `flat-tests-php81` with no project discriminator, so
parallel builds overwrite each other even when `COMPOSE_PROJECT_NAME` differs.
See [DEPENDENCY-WORK.md](DEPENDENCY-WORK.md).

The Docker daemon in a cloud session dies when its parent shell goes; start it
detached (`setsid nohup dockerd`) so it outlives the session's processes.
MOD-400's guard now reports an unreachable daemon as such instead of claiming
the test image is missing.

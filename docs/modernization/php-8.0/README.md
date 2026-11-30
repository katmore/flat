# PHP 8.0 phase

## Status: complete

Requires PHP 8.0 or later; tested on pinned PHP 8.0.30. Tagged v1.80.0 and merged
to master. The php-8.0 branch is its permanent record. Current work:
[PHP 8.1 preparation](../php-8.1/README.md).

- Full Docker suite: 1,729 tests, no errors/failures/skips, 100% configured loaded-code coverage.
- All 602 framework API entries load. API changes are the approved match
  base-class rename and reserved-word table expansion. Syntax modernization
  leaves public signatures unchanged.
- Real Authorize.Net sandbox suite: all 13 tests pass
  ([validation record](history/SANDBOX-VALIDATION.md)).
- No open adversarial-review defects ([defect index](history/KNOWN-DEFECTS.md)).
  PHP 8.0 consumers must apply the four approved Composer advisory exceptions
  described in [consumer impact](history/CONSUMER-IMPACT.md#mod-367-php-80-composer-resolution-q64).
- Current compatible tools/dependencies are installed. Four inherited advisories
  require PHP 8.1 fixes; no new YAML advisory is accepted.

## Verification

```sh
docker/bin/test all --coverage
docker/bin/test-javascript
docker/bin/check-docs
docker/bin/check-resolution # online: fresh PHP 8.0 resolution and advisory checks
```

The generated inventory is a frozen phase snapshot. New test changes and
inventory generation belong to the [PHP 8.1 handoff](../php-8.1/active/SESSION-HANDOFF.md).

## Records

[Archived handoff](history/SESSION-HANDOFF.md), [defect index](history/KNOWN-DEFECTS.md),
[adversarial review](history/ADVERSARIAL-REVIEW.md), [fix verification](history/REVIEW-VERIFICATION.md),
[consumer impact](history/CONSUMER-IMPACT.md), [change log](CHANGELOG.md),
[test inventory](history/TEST-INVENTORY.md), [environment](notes/ENVIRONMENT.md),
[API comparison](notes/API-COMPARISON.md), [modernizations](notes/MODERNIZATIONS.md),
[dependency alerts](notes/DEPENDENCY-ALERTS.md), [consumer check](notes/CONSUMER-CHECK.md).

Completed reviews and checks are preserved in history. Private consumer and
sample-app runtime integration follow-ups are carried in the
[current handoff](../php-8.1/active/SESSION-HANDOFF.md).

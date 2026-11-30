> Archived at MOD-394 after implementation verification.
> Current release/consumer checks: [handoff](../active/SESSION-HANDOFF.md).

# Current work

## Runtime migration

The package requires PHP 8.1 and Docker runs PHP 8.1.34 with PHPUnit 10.5.67.
The latest full run passes all 1,783 tests without errors/failures/issues, plus
the prior 45 JavaScript checks. CodeCoverage 10 reports 99.94% lines; all
previously measured methods remain covered. [Comparison](../notes/TEST-COVERAGE.md).
E_ALL and file/provider/execution diagnostic canaries remain strict. The
approved IteratorAggregate/native-type changes target v2.81.0.

The [review](../history/ADVERSARIAL-REVIEW.md) and
[resolved defects](../history/KNOWN-DEFECTS.md) are archived.

## Dependencies and security

- Every runtime package now matches the fresh newest-compatible PHP 8.1 graph.
  AWS SDK 3.401.5, MongoDB library 1.21.6 / driver 1.21.15, Yasumi 2.9.0 and
  the compatible retained SDK/AMQP dependency graphs are validated separately.
- PHPUnit 10.5.67 is validated with 147 static providers and expanded canaries.
- Refresh RabbitMQ's multiarch index digest and run the final verification.
- Audit both committed locks again and rerun default consumer/runtime resolution.
  Annotations abandonment stays visible; GitHub alert reads return HTTP 403.

## Final verification

The native syntax assessment uses PHP 8.1 string-key array unpacking in
template export with unchanged output/API metadata. The new collection
guide and root v2 notice are verified. Refresh RabbitMQ's index, then finish
the complete suite and final documentation/archive check.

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

Work and push only on php-8.1. Next change: MOD-394. Next defect/question:
KD-147 and Q73. Record consumer-visible changes in [consumer impact](../active/CONSUMER-IMPACT.md).

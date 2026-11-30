# Known defects and decisions

The runtime review findings KD-134 through KD-145 are resolved. Evidence is
in the [completed work list](../history/KNOWN-DEFECTS.md) and
[original review](../history/ADVERSARIAL-REVIEW.md). MOD-383 passed all 1,766
PHP 8.1 tests with 100% configured coverage.

## Dependency and tooling refresh

Upgrade every eligible dependency/tool/service separately, with a complete
suite and commit per upgrade. Start with the MongoDB driver, AWS SDK and
MongoDB library. Remove inherited advisory exceptions once patched packages
resolve; require a clean audit and fresh default consumer resolution.
The existing resolution checker still describes the PHP 8.0 exceptions and
will be replaced with that security remediation.

## Release scope — Q72

The owner is deciding whether the existing deferred Authorize.Net retirement
belongs in v2.81.0 or a later major. Keep the wrappers until that answer arrives.
They require SDK 1.9.9; SDK 2.0.4 supports PHP 8.1 but removes those legacy classes.

Next identifiers: KD-146 and Q73.

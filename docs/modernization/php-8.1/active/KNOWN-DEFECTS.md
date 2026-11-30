# Known defects and decisions

The runtime review findings KD-134 through KD-145 and the separate
[XML metadata defect KD-146](../history/XML-METADATA.md) are resolved. Evidence is
in the [completed work list](../history/KNOWN-DEFECTS.md) and
[original review](../history/ADVERSARIAL-REVIEW.md). MOD-383 passed all 1,766
PHP 8.1 tests with 100% configured coverage.

## Dependency and tooling refresh

AWS SDK 3.401.5, MongoDB library 1.21.6 and driver 1.21.15 are selected.
All four advisory exceptions are removed; the new resolution checker requires
fresh default consumer/runtime graphs and advisory-free lock audits.
Runtime dependencies and PHPUnit 10.5.67 are validated. Finish RabbitMQ
index refresh, syntax assessment and the final verification. The updated
[coverage measurement](../notes/TEST-COVERAGE.md) exposes five empty legacy
methods; all previously measured methods remain covered.

## Release scope — Q72

The owner is deciding whether the existing deferred Authorize.Net retirement
belongs in v2.81.0 or a later major. Keep the wrappers until that answer arrives.
They require SDK 1.9.9; SDK 2.0.4 supports PHP 8.1 but removes those legacy classes.

Next identifiers: KD-147 and Q73.

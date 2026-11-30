# Known defects and decisions

The runtime review findings KD-134 through KD-145 are resolved. Evidence is
in the [completed work list](../history/KNOWN-DEFECTS.md) and
[original review](../history/ADVERSARIAL-REVIEW.md). MOD-383 passed all 1,766
PHP 8.1 tests with 100% configured coverage.

## Dependency and tooling refresh

AWS SDK 3.401.5, MongoDB library 1.21.6 and driver 1.21.15 are selected.
All four advisory exceptions are removed; the new resolution checker requires
fresh default consumer/runtime graphs and advisory-free lock audits.
Continue the remaining tooling/dependency refresh one component at a time.

## KD-146 — XML structure metadata loses fields (category A)

_get_structure recreates its node object inside every field iteration. A strict
PHP 8.1 probe of first/second properties reports only second in the metadata.
Initialize the node object once, preserve all fields and nested structures,
and retain empty/scalar behavior. No purpose decision is needed for this loss.

## Release scope — Q72

The owner is deciding whether the existing deferred Authorize.Net retirement
belongs in v2.81.0 or a later major. Keep the wrappers until that answer arrives.
They require SDK 1.9.9; SDK 2.0.4 supports PHP 8.1 but removes those legacy classes.

Next identifiers: KD-147 and Q73.

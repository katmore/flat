# Known defects and decisions

Work list from the [independent review](ADVERSARIAL-REVIEW.md). The PHP 8.0
baseline does not establish PHP 8.1 compatibility. Remaining runtime/dependency
work must pass the full PHP 8.1 suite.

## KD-134 — Native return contracts (R1, R3, R6; category B)

Fixed in MOD-376/377 with the approved Q67/Q68 v2 design. Direct next results
are unchanged; native iterators are independent. [Verification and decisions](../history/NATIVE-CONTRACTS.md),
[public signatures](../notes/API-COMPARISON.md). Full-runtime verification remains pending.

## KD-135 — Discovery diagnostics can pass (R2; category A)

Fixed in MOD-374; [verification record](../history/DIAGNOSTIC-HARNESS.md).

## KD-136 — Positional property mapping order (R4; category A)

Fixed in MOD-375. Positional defaults now preserve PHP 8.0 declaration order
independently of PHP 8.1 object storage. Multi-level and overridden fields,
non-public slots, static fields and uninitialized fields are covered.

## KD-137 — Reflection access (R4; compatibility work)

Fixed in MOD-378: explicit public-only access checks preserve ReflectionException
and prevent protected callbacks/mutations on PHP 8.1. Supported writes are unchanged.

## KD-138 — PDO native numeric fetches (R4; category B, Q69)

PHP 8.1 SQLite/MySQL return numeric values with native types. Recommendation:
preserve PHP 8.0 string defaults in flat-created connections through
ATTR_STRINGIFY_FETCHES while respecting explicit caller options; retain native
behavior for PDO instances supplied by a caller. Record the chosen policy and
cover both settings before adjusting existing assertions.

## KD-139 — Default HTML entity flags (R4; category B, Q70)

PHP 8.1 defaults encode apostrophes and substitute invalid UTF-8. Recommendation:
explicit ENT_COMPAT at flat's default-dependent sites preserves PHP 8.0 output.
Cover apostrophes, double quotes and malformed UTF-8 before the runtime step.

## KD-140 — MongoId Serializable deprecation (R5; category B, Q71)

Fixed in MOD-379 within the approved v2 scope: a Composer-loaded MongoId copy
adds native hooks and a real return type. Legacy C-format IDs remain readable;
new writes use O format. The consumer ledger documents the storage migration.
No error filter or alias is added. Adapter 1.x API constraints remain.

## KD-141 — PHP 8.1 coercion diagnostics (R7; category A)

Fixed in MOD-376: explicit integer byte/time arithmetic, empty-string nullable
form values and zero JSON flags preserve outputs. HTTP failures retain exact
error codes and full native diagnostics without depending on OS wording.

## KD-142 — PHP 8.1 reserved class names (category A)

Fixed in MOD-380: never and readonly are escaped. Native PHP 8.1 probes show
enum remains a legal class name and keeps its existing output.

## Release scope — Q72

The owner is deciding whether the existing deferred Authorize.Net retirement
belongs in v2.81.0 or a later major. Keep the wrappers until that answer arrives.
They require SDK 1.9.9; SDK 2.0.4 supports PHP 8.1 but removes those legacy classes.

## KD-143 — General positional mapper order (category A)

Fixed in MOD-381. The same PHP 8.1 order change affected params_to_properties,
outside the data constructor identified in the review. Scope visibility and
consumer-provided iterators retain the PHP 8.0 contract.

## KD-144 — Scalar display's optional encoding (category A)

display() passes its default null to in_array and throws even on PHP 8.0.
Normalize omitted/null encoding to an empty list and cover default display.

## KD-145 — Form rendering diagnostics and unsafe markup (category A)

Null field values reach htmlentities and deprecate on PHP 8.1. Field labels and
debug comments also interpolate raw input, allowing markup outside the intended
form elements. Normalize null and escape each rendering context, with regressions.

Next identifiers: KD-146 and Q73.

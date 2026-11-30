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

PHP 8.1 makes non-public reflected properties accessible by default. Preserve
flat's already documented public-only mapper contract and its existing protected
visit ReflectionException explicitly. Do not silently enable non-public access.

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

The latest adapter (1.2.5) still implements Serializable without magic methods.
Recommendation: a narrowly vendored MongoId patch, loaded by Composer, adding
__serialize/__unserialize and a real jsonSerialize return type. Keep the adapter's
1.x library/extension constraints; no error filters or aliases. Verify both
legacy serialized IDs and new round trips. Adding magic methods changes newly
written PHP serialization from C to O format; older unpatched readers may not
understand it. That storage/interoperability choice requires an owner decision.

## KD-141 — PHP 8.1 coercion diagnostics (R7; category A)

Fixed in MOD-376: explicit integer byte/time arithmetic, empty-string nullable
form values and zero JSON flags preserve outputs. HTTP failures retain exact
error codes and full native diagnostics without depending on OS wording.

Next identifiers: KD-142 and Q72.

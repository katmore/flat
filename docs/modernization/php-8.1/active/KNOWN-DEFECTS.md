# Known defects and decisions

Work list from the [independent review](ADVERSARIAL-REVIEW.md). The PHP 8.0
baseline does not establish PHP 8.1 compatibility. A full 8.1 suite cannot
complete until the load-time return-contract errors are fixed.

## KD-134 — Native return contracts (R1, R3, R6; category B)

**Q67: overridable methods.** Adopt native return types on tmpl\data,
core\xml\dom and core\xml\dom\nodelist? Existing untyped overrides in consumer
subclasses become fatal class-declaration errors. Recommendation: native types,
with an explicit v2 migration record and consumer subclass scan.

**Q68: collection iteration.** The final collection::next currently returns a
member wrapper, false when exhausted and null when empty. Iterator requires
next(): void. Recommendation: keep Iterator and its shared foreach/direct-call
position, make next void, and add advance_member with the old result contract.
Alternative: IteratorAggregate preserves direct next results but breaks Iterator
type hints/instanceof checks and changes foreach pointer sharing. Either is a
caller-breaking v2 change. Code examples have been supplied; owner decision pending.

Under current(): mixed, the empty collection must explicitly return null.
Current returns member data; it is not interchangeable with next's wrapper.

Test doubles also need types: AllowedMember::count, RecordingPdo::prepare,
BufferedSqliteStatement::fetch and rowCount. They can be fixed independently.

## KD-135 — Discovery diagnostics can pass (R2; category A)

Fixed in MOD-374; [verification record](../history/DIAGNOSTIC-HARNESS.md).

## KD-136 — Positional property mapping order (R4; category A)

The data constructor derives argument order from an object cast; inherited
private state precedes data fields on PHP 8.1. Preserve data-field declaration
order independently of object storage, including inherited fields and defaults.
Verify the validation-factory pair failures share this cause.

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

Preserve existing outputs with explicit integer byte/time arithmetic, an
explicit empty string for nullable form values and zero JSON flags for null.
Use cURL error codes instead of platform-specific libcurl message wording in
the malformed-response fixture. Retain all existing value assertions.

Next identifiers: KD-142 and Q72.

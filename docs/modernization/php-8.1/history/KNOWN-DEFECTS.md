> Archived at MOD-383 after the PHP 8.1 runtime suite passed.
> Current work: [work list](../active/KNOWN-DEFECTS.md) and
> [handoff](../active/SESSION-HANDOFF.md). Original findings and resolved details follow.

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

Implemented in MOD-383 within the approved v2 scope: keep PHP 8.1 native
numeric fetches in flat-created and caller-supplied PDO connections. Explicit
ATTR_STRINGIFY_FETCHES remains effective. Exact integer/float/text/null results
and opt-in strings are covered with real SQLite.

## KD-139 — Default HTML entity flags (R4; category B, Q70)

Fixed in MOD-382 within the approved v2 scope: default-dependent rendering
sites explicitly adopt PHP 8.1 ENT_QUOTES | ENT_SUBSTITUTE. Apostrophes, double
quotes, malformed UTF-8 and null inputs are covered on both runtimes.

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

Fixed in MOD-382: omitted/null encoding means no encoding, matching an empty
option list. Regressions cover both calls and HTML display of an unset value.

## KD-145 — Form rendering diagnostics and unsafe markup (category A)

Fixed in MOD-382: null keys/values render as empty strings. Labels, attributes,
textarea content and debug comments escape supplied markup, quotes and invalid
UTF-8. A comment-closure regression prevents input escaping into page markup.

Next identifiers: KD-146 and Q73.

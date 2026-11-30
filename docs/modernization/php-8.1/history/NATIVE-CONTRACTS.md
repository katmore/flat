> Completed R1/R3/R6 source work, MOD-376/377. Current work: [work list](../active/KNOWN-DEFECTS.md).

# Native contracts

The owner selected IteratorAggregate and approved the v2.81.0 compatibility
target. A later release breaking that published contract increments the API
major; compatible PHP steps keep it.

Collections provide independent native Iterator cursors and retain the original
direct next/current/key/rewind/valid/count signatures and results. Membership and
keys are captured per cursor; nested loops and direct cursor calls are isolated.
Tests cover empty collections, duplicate keys, replacements and a function
declaring an Iterator parameter. ArrayAccess/DOM methods receive native return
types; the [API record](../notes/API-COMPARISON.md) and consumer ledger list them.

Strict PHP 8.1.34 probes load all four previously failing classes without a
diagnostic and verify direct results, independent loops and validation-factory
pair mapping. The full PHP 8.0 suite passes 1,747 tests without errors/failures/
skips and retains 100% configured coverage (332 classes, 1,107 methods, 8,889 lines).
All 602 API entries load; exactly 17 entries have the intended API changes.

The dump tool also preserves its existing narrow SDK exception after loading
the new strict bootstrap. A regression proves other diagnostics still fail.

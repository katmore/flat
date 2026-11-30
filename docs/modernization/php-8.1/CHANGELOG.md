# PHP 8.1 change log

## MOD-373 — Prepare the PHP 8.1 phase (2026-11-29)

Fetched the existing remote php-8.1 branch at d6172fe (also tagged v1.80.0)
and established its local tracking branch. The owner requested preparation for
PHP 8.0 to PHP 8.1. No source, test, runtime or dependency change is made here.

The phase handoff records the ordered runtime/security/tool refresh, inherited
consumer and mutation follow-ups, and required verification. KD-134/Q67 records
the return-contract decision needed before implementation: collection::next
currently returns a member, while PHP 8.1's native interface expects void.
Public return-type additions also require checking consumer subclasses.

Archive the completed PHP 8.0 active records and frozen generated inventory;
retain unresolved project work in the new handoff. Path map:

- php-8.0/active/CONSUMER-IMPACT.md → php-8.0/history/CONSUMER-IMPACT.md
- php-8.0/active/KNOWN-DEFECTS.md → php-8.0/history/KNOWN-DEFECTS.md
- php-8.0/active/SESSION-HANDOFF.md → php-8.0/history/SESSION-HANDOFF.md
- php-8.0/TEST-INVENTORY.md → php-8.0/history/TEST-INVENTORY.md

Navigation and agent entry instructions now identify PHP 8.1 preparation while
accurately retaining the active PHP 8.0 runtime. Validation is recorded in the
[baseline note](notes/BASELINE.md). Master remains d6172fe throughout.

Validation: 1,729 PHP 8.0 tests pass without errors/failures/skips and retain
100% configured coverage; all 45 JavaScript cases pass. Fresh resolution and
both lock audits reproduce the inherited four-advisory runtime policy, with
the tools lock clean. PHP 8.1.34 class-loading probes confirm the return-type
deprecations recorded in KD-134. Documentation checks report no problems.

# PHP 8.1 phase

## Status: implementation verified; release checks pending

Work branch: php-8.1. Compatibility target: v2.81.0. The package requires PHP 8.1
and the repository test harness runs PHP 8.1.34. Start with the
[current handoff](active/SESSION-HANDOFF.md) and
[remaining decisions](active/KNOWN-DEFECTS.md) for release and consumer checks.

The runtime is PHP 8.1.34; the [environment note](notes/ENVIRONMENT.md)
records its verified official image reference and current tooling. PHP 8.1
is a migration step toward current PHP, rather than a production deployment target.
All 1,739 PHP tests pass (MOD-421 removed the minifier's 78 and its JavaScript check). CodeCoverage 10
reports 1,153/1,162 methods and 99.86% line coverage; the
[comparison](notes/TEST-COVERAGE.md) explains its newly counted empty methods,
the measured `shim/MongoId.php` patch and the branches the payment SDK port left
uncovered.

The phase has grown past the PHP version step. Three further threads are open,
each with its own file: the Authorize.Net SDK port
([evidence](notes/AUTHORIZE-SDK.md), one real-money question before release),
the `src/flat/vendor` and `shim/` housekeeping
([plan](active/VENDOR-WORK.md)) and dependency currency
([sweep](active/DEPENDENCY-WORK.md)).

The second review's findings F1 to F4 are resolved (MOD-395 to MOD-398); F5, F6
and F7 need the maintainer, as does ratifying the three AGENTS.md
"Approved exceptions" changes made in this phase. Consumer integration and the
maintainer's release decisions remain.

## Records

- [Change log](CHANGELOG.md)
- [Consumer impact](active/CONSUMER-IMPACT.md)
- [Collection migration](notes/COLLECTION-MIGRATION.md)
- [API changes](notes/API-COMPARISON.md)
- [Optional integrations](notes/OPTIONAL-INTEGRATIONS.md)
- [Dependency audits](notes/DEPENDENCY-ALERTS.md)
- [Mutation triage](history/MUTATION-TRIAGE.md)
- [PHP 8.0 baseline](notes/BASELINE.md)
- [Previous phase](../php-8.0/README.md)
- [Test workflow](../TESTING.md)

[Test inventory](TEST-INVENTORY.md) describes the current PHP 8.1 suite.
Regenerate it through Docker after tests change, with the command and the
write-to-a-temporary-file rule in
[the plan's conventions](../README.md#conventions).
The previous phase's generated inventory remains a frozen historical snapshot.

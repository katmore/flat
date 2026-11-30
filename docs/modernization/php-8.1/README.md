# PHP 8.1 phase

## Status: implementation in progress

Work branch: php-8.1. Compatibility target: v2.81.0. The package requires PHP 8.1 and the repository test harness runs
PHP 8.1.34. Start with the [current handoff](active/SESSION-HANDOFF.md) and
[remaining compatibility work](active/KNOWN-DEFECTS.md) for the remaining dependency and verification work.

The runtime is PHP 8.1.34; the [environment note](notes/ENVIRONMENT.md)
records its verified official image reference and the inherited tooling. PHP 8.1
is a migration step toward current PHP, rather than a production deployment target.
All 1,783 PHP tests and 45 JavaScript checks pass. CodeCoverage 10 reports
99.94% line coverage; the [comparison](notes/TEST-COVERAGE.md) explains its
newly counted empty methods. Dependency refreshes and consumer integration remain in progress.

## Records

- [Change log](CHANGELOG.md)
- [Consumer impact](active/CONSUMER-IMPACT.md)
- [Collection migration](notes/COLLECTION-MIGRATION.md)
- [API changes](notes/API-COMPARISON.md)
- [Dependency audits](notes/DEPENDENCY-ALERTS.md)
- [Mutation triage](history/MUTATION-TRIAGE.md)
- [PHP 8.0 baseline](notes/BASELINE.md)
- [Previous phase](../php-8.0/README.md)
- [Test workflow](../TESTING.md)

[Test inventory](TEST-INVENTORY.md) describes the current PHP 8.1 suite. Regenerate
it through Docker after tests change, using the safe workflow in the handoff.
The previous phase's generated inventory remains a frozen historical snapshot.

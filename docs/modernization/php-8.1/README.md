# PHP 8.1 phase

## Status: implementation in progress

Work branch: php-8.1. Compatibility target: v2.81.0. The package and repository test harness still target
PHP 8.0.30. Start with the [current handoff](active/SESSION-HANDOFF.md) and
[remaining compatibility work](active/KNOWN-DEFECTS.md) before changing the runtime.

The target runtime is PHP 8.1.34; the [environment note](notes/ENVIRONMENT.md)
records its verified official image reference and the inherited tooling. PHP 8.1
is a migration step toward current PHP, rather than a production deployment target.
No PHP 8.1 full-suite or consumer compatibility result is claimed yet.

## Records

- [Change log](CHANGELOG.md)
- [Consumer impact](active/CONSUMER-IMPACT.md)
- [API changes](notes/API-COMPARISON.md)
- [PHP 8.0 baseline](notes/BASELINE.md)
- [Previous phase](../php-8.0/README.md)
- [Test workflow](../TESTING.md)

[Test inventory](TEST-INVENTORY.md) describes the current PHP 8.0 suite. Regenerate
it through Docker after tests change, using the safe workflow in the handoff.
The previous phase's generated inventory remains a frozen historical snapshot.

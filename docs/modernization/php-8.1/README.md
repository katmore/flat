# PHP 8.1 phase

## Status: preparation

Work branch: php-8.1. The package and repository test harness still target
PHP 8.0.30. Start with the [current handoff](active/SESSION-HANDOFF.md) and
[compatibility decision](active/KNOWN-DEFECTS.md) before changing the runtime.

The target runtime is PHP 8.1.34; the [environment note](notes/ENVIRONMENT.md)
records its verified official image reference and the inherited tooling.
No PHP 8.1 full-suite or consumer compatibility result is claimed yet.

## Records

- [Change log](CHANGELOG.md)
- [Consumer impact](active/CONSUMER-IMPACT.md)
- [PHP 8.0 baseline](notes/BASELINE.md)
- [Previous phase](../php-8.0/README.md)
- [Test workflow](../TESTING.md)

Generate this phase's test inventory through Docker after the runtime/test
changes, using the safe temporary-file workflow in the handoff. The previous
phase's generated inventory remains a frozen historical snapshot.

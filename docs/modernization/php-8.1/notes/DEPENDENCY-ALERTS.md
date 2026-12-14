# Dependency alerts

The runtime tests and consumer manifest require AWS SDK ^3.401.5.
The full integration tests lock MongoDB library 1.21.6 on ext-mongodb
1.21.15. Applications opt into MongoDB separately. The previous PHP 8.0
advisory exceptions have been removed.

- AWS: PKSA-4t1p-xpk2-nsss and PKSA-dxyf-6n16-t87m.
- MongoDB: PKSA-y93m-jgy6-r9ns and PKSA-61k5-cqr9-b8b4.

Consumers should remove these exceptions from their own root configuration
and refresh locks on PHP 8.1 or newer. Existing installed locks alone do not
prove a fresh consumer can resolve. The new docker/bin/check-resolution
creates fresh default consumer/runtime locks, audits each, then audits both
committed test locks. It rejects advisories, ignored advisories, dependency
policy findings and audit diagnostics.

## Guzzle advisories resolved in MOD-415

Only the test runtime lock included Guzzle. Composer flagged header parsing
(PKSA-3vmw-783p-b41f) and proxy credential handling (PKSA-qbjw-g7cw-56zd)
on 8.6.0. The runtime now locks Guzzle 8.7.0 with its required PSR-7 3.6.1.
The tools lock contains neither. AWS already permits these versions, so a
fresh consumer can resolve them without an additional direct requirement.

## Authorize.Net dependencies

The old SDK needed annotations. SDK 2.0.4 loads all six sensitive-field
rules without it. MOD-418 removed doctrine/annotations and its unused
dependencies. Fresh consumer, fresh runtime and both locked audits report
no advisories, exceptions or abandoned packages.

## GitHub alert state

The fresh Dependabot alert read on 2026-11-29 returned HTTP 403, Resource not
accessible by integration. Connected GitHub tools expose no alert operation.
The branch's Composer package state is verified independently; no GitHub
alert is modified or claimed resolved. The maintainer can revisit these four
dismissed alerts when this branch reaches the default branch. Master is
unchanged; its PHP 8.0 compatibility record remains in the previous phase.

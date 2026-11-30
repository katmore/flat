# Dependency alerts

The PHP 8.1 package/test floors are AWS SDK ^3.401.5 and MongoDB library
^1.21.6, with native ext-mongodb ^1.21.15. Both library releases resolve
on PHP 8.1; their locked graphs contain no security advisories. All four
PHP 8.0-only resolution exceptions are removed.

- AWS: PKSA-4t1p-xpk2-nsss and PKSA-dxyf-6n16-t87m.
- MongoDB: PKSA-y93m-jgy6-r9ns and PKSA-61k5-cqr9-b8b4.

Consumers should remove these exceptions from their own root configuration
and refresh locks on PHP 8.1 or newer. Existing installed locks alone do not
prove a fresh consumer can resolve. The new docker/bin/check-resolution
creates fresh default consumer/runtime locks, audits each, then audits both
committed test locks. It rejects advisories, ignored advisories, dependency
policy findings and audit diagnostics.

## Retained SDK dependency

Doctrine annotations 2.0.2 remains abandoned and visible in every runtime
audit; it is not an advisory exception. The retained Authorize.Net SDK needs
it. A strict PHP 8.1 probe loads six sensitive-field configuration tags with
annotations present and fails on a native foreach warning without it.
Retirement of those wrappers remains the owner's pending Q72 decision.

Pinned Composer 2.11.3 uses exit status 1 for any audited issue. The checker
accepts that status only when its JSON reports abandonment alone, after
rejecting every advisory/policy finding and diagnostic; it prints the names.
Tools have neither advisories nor abandoned packages.

## GitHub alert state

The fresh Dependabot alert read on 2026-11-29 returned HTTP 403, Resource not
accessible by integration. Connected GitHub tools expose no alert operation.
The branch's Composer package state is verified independently; no GitHub
alert is modified or claimed resolved. The maintainer can revisit these four
dismissed alerts when this branch reaches the default branch. Master is
unchanged; its PHP 8.0 compatibility record remains in the previous phase.

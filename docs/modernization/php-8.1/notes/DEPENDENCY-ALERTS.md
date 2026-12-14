# Dependency alerts

The PHP 8.1 package/test floors are AWS SDK ^3.401.5 and MongoDB library
^1.21.6, with native ext-mongodb ^1.21.15. Both library releases resolve
on PHP 8.1, and all four PHP 8.0-only resolution exceptions are removed.
Their locked graphs contained no security advisories when this was written;
MOD-415 clears two later Guzzle advisories.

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

## Retained SDK dependency

Doctrine annotations 2.0.2 remains abandoned and visible in every runtime
audit; it is not an advisory exception. The retained Authorize.Net SDK needs
it. A strict PHP 8.1 probe loads six sensitive-field configuration tags with
annotations present and fails on a native foreach warning without it.
Retirement of those wrappers remains the owner's pending Q72 decision.

Correction (2026-12-14): Q72 was answered the other way — the wrappers were
ported, not retired, and flat now requires SDK 2.0.4. That probe ran against
SDK 1.9.9 and its jms/serializer graph; 2.0.4 declares only php, ext-curl and
ext-json. Whether the annotations requirement is still needed at all is Q75;
the evidence is in [DEPENDENCY-WORK.md](../active/DEPENDENCY-WORK.md). Until a
rebuild says otherwise it stays required, and it stays abandoned.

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

# PHP 8.1 environment preparation

The active harness still uses PHP 8.0.30. Exact inherited packages, extensions,
services and checksums are recorded in the
[PHP 8.0 environment](../../php-8.0/notes/ENVIRONMENT.md) and committed test locks.
No inherited pin has been refreshed during preparation.

## Target runtime

Docker registry inspection on 2026-11-29 resolves the official php:8.1-cli image
to PHP 8.1.34 (Debian trixie), index digest:

```text
php:8.1.34-cli@sha256:76e563191d1ade120313a8736df24154d21da5155c0756f147c0b01bd19d9087
```

The linux/amd64 manifest is
sha256:12154452109ad780fedbcf68b820a2b7dc5880d66ee38b7d87129c2de225f836.
Verify PHP_VERSION and E_ALL in the rebuilt complete harness, not only in this
base image. The base change also changes native libraries; rebuild and validate
the pinned extension sources and SSH crypto isolation.

## Refresh work

The PHP 8.0 ceilings on AWS, MongoDB and PHPUnit are not PHP 8.1 decisions.
Resolve current supported releases online, record their exact versions and
checksums, and test each upgrade independently. Check both root consumer
constraints and the isolated test manifests. A newer MongoDB major is not
automatically compatible with the legacy adapter.

Keep all error reporting enabled. The AWS minimum-PHP exception must be removed
with the runtime transition; the existing Authorize.Net and asset exceptions
remain scoped as recorded in AGENTS.md. The repository's optional
FLAT_TEST_CA_FILE build-secret input supports intercepted HTTPS without changing
TLS verification or embedding a workspace certificate in an image.

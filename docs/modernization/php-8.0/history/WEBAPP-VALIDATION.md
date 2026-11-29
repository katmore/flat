> Archived: completed public sample-app PHP 8.0 validation (2026-11-29).
> Current status: [phase overview](../README.md).

# Public app validation

Validated flat-webapp's php-8.0 branch at
[bfe4f5e](https://github.com/katmore/flat-webapp/commit/bfe4f5ef7fe555294fa0d6de16958746de886ae9)
against released flat v1.80.0 (d6172fe). The app imported its reviewed php-7.4
baseline before moving to PHP 8.0.30. Application/web source is unchanged from
that baseline; the migration updates runtime, dependencies, tests and tooling.

## Verified

- All 67 app tests pass, including real Apache HTTP requests, parsed request
  bodies and isolated native/custom error paths. The strict server-log gate
  passes. Both normal online and explicit offline entry points were exercised.
- Every dependency update was isolated and followed by the full app suite.
- All 55 application/test PHP files parse under PHP 8.0.30 with E_ALL.
- The normal development-server command serves the home view, API query and
  stylesheet correctly. The test-only HTTP alias is absent there. Its log gate
  is clean, E_ALL is enabled, errors are logged and page display stays off.
- Fresh app and test-tool resolutions without locks/vendors reproduce both
  committed locks exactly, including source references. Strict application
  Composer validation passes.
- The app audit reports exactly the four approved AWS/MongoDB advisories;
  they remain visible with apply=block exceptions. The test-tool audit is clean.

## Runtime and compatibility

Both app runtimes use pinned official PHP 8.0.30 images. Composer is 2.11.3;
PHPUnit 9.6.39, deep-copy 1.14.0 and PHP-Parser 5.10.0 are locked. Compatible
updates include psr/cache 3.0.0, psr/log 3.0.2, deprecation-contracts 3.0.2,
JMESPath 2.11.0 and PHPDoc Parser 2.5.1.

The initial Apache startup exposed the old php7 logging-module name. It now
uses php:debug and builds validate Apache configuration. Configuration/tool
installation layers are compact, and offline mode reuses repository-built
images while reconciling the installed lock without package downloads.

Apache is upgraded from the image's 2.4.56 to Debian 2.4.62-1~deb11u1. The
security index lists 2.4.67-1~deb11u3, but its four packages return 404 from both
official security mirrors; 2.4.62 is obtainable from the signed main archive.
Newer security-pool packages target Debian 12/13 rather than this Debian 11
base. APT keeps signature/TLS verification and fails on any index-fetch error.
Native PHP/OS libraries retain the pinned official PHP 8.0.30 base. This
remains a local-development setup. Authorize.Net/Guzzle
major versions follow flat's legacy SDK constraints; patched YAML 5.4.57 avoids
the insecure PHP-8.0-compatible 6.0 line. The four advisory fixes need PHP 8.1.

## Remaining work

The public app's PHP 8 runtime/integration follow-up is complete. Its php-8.0
master merge/release remains the owner's decision, and the private consumer
scan remains separate. The owner-requested php-7.4 housekeeping merge moved
flat-webapp master from bcb91ec to 2f68391; that branch still locks flat v1.74.0,
so its older patch-lock follow-up is retained in the current handoff.

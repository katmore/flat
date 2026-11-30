# Migration baseline

Preparation starts at d6172fe, the PHP 8.0 merge commit, also tagged v1.80.0.
The existing remote php-8.1 branch points to that commit. No master ref is changed.

## Inherited evidence

The PHP 8.0 phase records 1,729 passing tests, no errors/failures/skips,
100% configured loaded-code coverage (332 classes, 1,105 methods, 8,874 lines),
602 loadable framework API entries and 45 passing JavaScript minifier cases.
Its separate real Authorize.Net sandbox run passed 13 tests. See the
[phase overview](../../php-8.0/README.md) and
[sandbox record](../../php-8.0/history/SANDBOX-VALIDATION.md).

Runtime lock: four accepted AWS/MongoDB advisories. Tools lock: no inherited
advisories. The [dependency note](../../php-8.0/notes/DEPENDENCY-ALERTS.md)
records the exact IDs and PHP 8.0-only policy. Recheck online for this phase.

## Preparation checks

The PHP 8.0 image rebuilt from the repository's pinned sources, verifying archive
checksums, exact extension versions, PHP 8.0.30 and E_ALL. The initial SSH fixture
build hit the environment's untrusted HTTPS proxy certificate; rerunning with
the supported FLAT_TEST_CA_FILE build secret succeeded, with TLS verification
enabled and no repository configuration change.

Fresh `docker/bin/check-resolution` passed: default PHP 8.0 consumer resolution
is blocked as expected, approved consumer/runtime resolution succeeds, and the
runtime audit still exposes exactly the four accepted advisory IDs. Separate
pinned-Composer audits confirmed no tools advisories and those same four runtime
advisories. doctrine/annotations remains the inherited abandoned dependency.

`docker/bin/test all --coverage` passed all 1,729 tests with no errors,
failures or skips. Configured loaded-code coverage remains 100%: 332 classes,
1,105 methods and 8,874 lines. All five integration services became healthy
without a startup retry, and the wrapper removed the test stack afterwards.
`docker/bin/test-javascript` passed all 45 minifier programs.

Documentation checks passed with no broken references. The four archived PHP
8.0 document bodies, including the generated inventory, were verified byte for
byte against the starting commit; only archive banners were added. All closed
phase active folders contain only .gitkeep. No source or test change was made,
so the PHP 8.1 inventory has not been generated yet.

## PHP 8.1 compatibility probe

The unmodified source was loaded in the official PHP 8.1.34 container recorded
in [environment](ENVIRONMENT.md), with no network and a read-only source mount.
php.ini-development was installed and error_reporting() verified as E_ALL.
Loading flat\\tmpl\\data, flat\\core\\collection, flat\\core\\xml\\dom and
flat\\core\\xml\\dom\\nodelist emitted tentative-return-type deprecations for
ArrayAccess, Iterator and RecursiveIteratorIterator/RecursiveIterator methods.
This is a diagnostic probe, not a passing PHP 8.1 test suite.

Reproduce from the repository root:

```sh
docker run --rm -i --network none --entrypoint sh -v "$PWD:/app:ro" -w /app \
  php:8.1.34-cli@sha256:76e563191d1ade120313a8736df24154d21da5155c0756f147c0b01bd19d9087 \
  -c 'cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"; exec php' <<'PHP'
<?php
if (error_reporting() !== E_ALL) throw new RuntimeException('E_ALL required');
echo 'PHP '.PHP_VERSION."; E_ALL enabled\n";
spl_autoload_register(function ($class) {
    $file = '/app/src/'.str_replace('\\', '/', $class).'.php';
    if (is_file($file)) require $file;
});
foreach (['flat\\tmpl\\data', 'flat\\core\\collection',
          'flat\\core\\xml\\dom', 'flat\\core\\xml\\dom\\nodelist'] as $class) {
    echo 'Loading '.$class."\n";
    class_exists($class);
}
PHP
```

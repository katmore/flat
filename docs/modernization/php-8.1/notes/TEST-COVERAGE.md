# Test coverage

MOD-392 upgrades PHPUnit 9.6.39 / CodeCoverage 9.2.32 to PHPUnit 10.5.67 /
CodeCoverage 10.1.16. The source filter remains src/flat, and genuine child
Xdebug execution data is still merged. No exclusions or ignore annotations
are added. The before/after Clover comparison matches every previously
measured method by file, declaration line and name: all 1,108 retain hits.

The updated analyser counts empty constructors and hooks that the old tool
reported as zero statements. It also changes executable-line classification.
The complete new run passes 1,783 tests with 8,566 assertions and reports:

- Classes: 332/335 (99.10%).
- Methods: 1,122/1,127 (99.56%).
- Lines: 8,918/8,923 (99.94%).

Five newly counted empty methods have no hits:

- flat\\data\\orm\\driver::__construct, source line 37.
- flat\\orm::_exists, source line 99.
- flat\\route\\collection::_added, _validate and _filter, source lines 46–48.

These existing definitions contain no statements in their bodies. Their
behaviour is unchanged. The percentage now exposes these unexercised
legacy definitions; no previously measured method lost execution coverage.

## Measured surface after MOD-396

The source filter also lists shim/MongoId.php, the Composer `files` patch
that replaces the adapter's global MongoId class. Counting it adds one
class, 19 methods and 41 lines, all covered after seven added tests. The
numbers above are the src/flat-only comparison; the current run reports:

- Classes: 333/336 (99.11%).
- Methods: 1,141/1,146 (99.56%).
- Lines: 8,960/8,965 (99.94%).

The same five empty legacy methods remain the only misses.

## Diagnostics and subprocesses

All 22 canaries pass: file/provider discovery diagnostics in unit, inventory
and service discovery; runtime notice/warning/deprecation failures; and clean
controls. PHPUnit's failOnAllIssues configuration applies to the main suite
and synthetic canary configurations. Provider exceptions caught by PHPUnit
retain their full discovery log on failure.

The subprocess helper uses the runner's active coverage object and
Data\\RawCodeCoverageData. It appends only Xdebug data collected by the
actual child, using the runner's active test ID. A focused 119-case coverage
run and the complete service suite pass after the API migration.

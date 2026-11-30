> Completed R2/KD-135 fix, MOD-374. Remaining work: [work list](../active/KNOWN-DEFECTS.md).

# Discovery diagnostics

A shared test bootstrap installs an E_ALL diagnostic-to-exception handler before
autoloading or test discovery. Both native and Docker entry points use it.
PHPUnit's later per-test handling no longer leaves an unguarded discovery window.
The handler respects only PHP's current mask so the existing approved asset
exception remains scoped; it adds no severity or message exceptions.

Eleven canary cases exercise notices, warnings and deprecations during unit,
inventory and service-selection discovery, clean controls for each mode, and
a warning during test execution. Each diagnostic run must exit nonzero with its
diagnostic intact. Canaries use a throwaway copy of the real orchestration scripts.

PHP 8.0 full suite: 1,740 tests pass with no errors/failures/skips and 100%
configured coverage (332 classes, 1,105 methods, 8,874 lines). No framework
behavior or runtime version changes in this fix.

# Adversarial review 2

Independent review of php-8.1 at 0b9629f (MOD-374 to MOD-394), 2026-11-30.
The handoff was read but not trusted. Everything below was rerun from this
checkout with the repository's own Docker harness.

## Resolution status (2026-12-13)

The findings below are the review's original text and are not rewritten, except
that the old src/MongoId.php path now reads `shim/MongoId.php`, where MOD-401 moved it,
so the paths still resolve.

- F1: fixed, MOD-395, recorded as KD-147. The PHP 8.0 placement was confirmed
  against a real PHP 8.0.30 runtime for the reported case and for the broader
  rule the fix adopts; see MOD-398.
- F2: fixed, MOD-396. Counting the file exposed a genuine gap (MongoId was
  9/19 methods, 19/41 lines); tests now cover it fully. Nothing was excluded.
- F3: AGENTS.md entry added, MOD-397. **Awaiting the maintainer's ratification**,
  as that list is the maintainer's.
- F4: recorded as an accepted exception, MOD-397, for the maintainer to confirm.
- F5, F6, F7: open, and each needs the maintainer. They are carried in
  [the handoff](SESSION-HANDOFF.md) and [the work list](KNOWN-DEFECTS.md).

## Results rerun

- `docker/bin/test all --coverage`: 1,783 tests, 8,577 assertions, OK, exit 0.
  All five services started; the stack was removed afterwards. Coverage matches
  the record: lines 99.94%, methods 1,122/1,127, classes 332/335.
- `docker/bin/test-javascript`: 45 minifier programs pass.
- `docker/bin/check-resolution` (online): fresh consumer, fresh runtime and
  both locks report no advisories and no exceptions. The only abandoned
  package is doctrine/annotations.
- `bin/check-docs`: 113 files, 0 problems.
- The image verifies PHP 8.1.34, its extension versions and E_ALL.

## First review: all closed

Each R1–R8 finding has a fixed KD entry, and the fixes were checked here:

- R1/R3: the suite runs to the end on 8.1, and the test doubles have native
  signatures.
- R2: a canary test file whose class raises a deprecation at load time now
  fails the run (exit 255). Before the fix, a run like this ended in `OK`.
- R4: positional order, reflection access, PDO number types and HTML
  escaping are each fixed or adopted, with consumer-impact entries.
- R5: flat's `MongoId` is a minimal patch on adapter 1.2.5. It adds
  `__serialize`/`__unserialize` and drops the upstream
  `#[ReturnTypeWillChange]`. No other adapter class implements Serializable.
  Old readers reject the new payload loudly (a notice, and `unserialize`
  returns false), as the ledger warns.
- R6: IteratorAggregate was adopted. Direct `next()` keeps its results, and
  the ledger covers subclass fatals and `Iterator` type hints.
- No `ReturnTypeWillChange`, `class_alias`, ignore list, skipped test or AWS
  suppression remains. The two Authorize.Net discards keep their approved
  scope; apidump's now passes everything else to the strict handler.

## Findings

### F1: positional mapping still differs from 8.0 in one case (category A)

The case is a parent with a private property and a child that declares a
property with the same name. `_positional_defaults()` assumes each class's
declaration order. PHP 8.0 instead put a shadowed parent-private slot after
every other slot:

```text
class P5 extends \flat\data { private $z = 'pz'; public $q = 'q'; }
class C5 extends P5 { public $z = 'cz'; public $w = 'w'; }

PHP 8.0 layout: z, w, q, \0P5\0z
new C5(1, 2, 3) on 8.0 (old code): z=1, w=2, q=3
new C5(1, 2, 3) on 8.1 (new code): z=1, w=2, q='q'
```

The third argument goes to the private slot, which is ignored, so `q` keeps its
default. Five other hierarchies matched exactly: three levels, a redeclared
public, a protected middle slot, an uninitialized typed property, and a
protected child property. The MOD-375 record says overridden fields and
non-public slots are covered, but this case is not.

Recommendation: add this case as a regression and match 8.0's placement of
shadowed parent-private slots. If that is not worth preserving, record it in
consumer impact as a known difference.

### F2: the new MongoId code is outside the coverage gate

`<source>` includes only `src/flat`, so `shim/MongoId.php` never appears in
the coverage report. Its eight `MongoIdTest` cases run, but its lines are not
measured. This is the only new runtime file in a new location. Add it to
`<source>`, or record why it is excluded.

### F3: the MongoId pattern needs a written rule

`shim/MongoId.php` replaces a third party's global class through Composer
`files` autoloading. That is deliberate and works, but AGENTS.md's class rules
only allow third-party names in test support files. A future agent could
"fix" it or copy the pattern. Add it to AGENTS.md as a named, approved case,
with its removal condition (the adapter is retired or fixed upstream).

Residual risk, not a defect: if anything loads the adapter's `MongoId` before
Composer's files run, the `class_exists` guard silently keeps the upstream
class. The deprecation would then reappear; it is not hidden.

### F4: a bug fix landed after the runtime step (process)

KD-146 (XML structure metadata, MOD-388) is not caused by PHP 8.1. It landed
after the runtime pin (MOD-383). AGENTS.md says to fix known defects before
the version step so that bug fixes and runtime upgrades never mix. The fix
itself looks sound and has a consumer-impact entry. Record the exception in
the change log, or confirm it was accepted.

### F5: coverage is below 100% for the first time (decision)

CodeCoverage 10 counts five empty legacy methods that the old analyser
skipped. The phase rules only require recording the gaps, and the coverage
note does. Earlier phases closed at 100%, though. Decide whether to exercise
these methods, remove them in v2, or accept the gap. Today the handoff only
says "review their intended role".

### F6: owner approvals cannot be checked from the repository

The docs record that the owner approved Q67–Q71, the v2.81.0 target and the
runtime step ("owner authorized continuing beyond the review"). The
repository holds no answer text or date for them. Please confirm, so the
v2 record rests on more than an agent's summary.

### F7: flat-webapp

Its php-8.1 branch is identical to master, so its AGENTS.md still names
php-8.0 and its app still targets flat 1.80. The handoff says this is a
separate task; it remains outstanding before a v2.81.0 release.

## Withdrawn

`failOnAllIssues` and `displayDetailsOnAllIssues` were suspected to be newer
than PHPUnit 10.5. The locked 10.5.67 XSD and its source include both.

Next identifiers remain as the handoff gives them (KD-147, Q73).

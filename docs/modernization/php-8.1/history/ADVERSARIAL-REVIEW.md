> Archived at MOD-383 after the PHP 8.1 runtime suite passed.
> Current work: [work list](../active/KNOWN-DEFECTS.md) and
> [handoff](../active/SESSION-HANDOFF.md). Original findings and resolved details follow.

# Adversarial review

Independent review of php-8.1 at c69adab (MOD-373, 2026-11-30). The handoff was
read but not trusted. The branch's claims were rechecked, and the suite was then
run on PHP 8.1.34 to test whether the plan is complete.

## Method

- Reran the branch's class-loading probe on the pinned 8.1.34 digest. It
  reproduces exactly.
- Built a throwaway variant of `docker/Dockerfile` (8.1.34 base and version
  assertion only; locks and pins unchanged) in a scratch worktree. Every pinned
  extension built and the image's E_ALL check passed.
- Ran `unit` unchanged, then again with a throwaway return-type patch on the
  four KD-134 classes, then ran `services`. None of this is committed. The
  harness on the branch stays at PHP 8.0.30.
- Resolved the newest PHP 8.1 dependency releases on Packagist and audited them.
- `bin/check-docs`: 99 files, 0 problems.

## Confirmed claims

- KD-134 is accurate for the four `src` classes. `collection::next` returns
  the member wrapper, `false` at the end and `null` when empty, and it is
  `final` in the trait.
- The baseline probe, the image digest and the master position (d6172fe) match.
- The advisory plan works. On PHP 8.1, `aws/aws-sdk-php` 3.401.5 with
  `mongodb/mongodb` 1.21.6 audits clean. The adapter caps both
  `mongodb/mongodb` and `ext-mongodb` at ^1.

## Findings

### R1: the suite cannot run on 8.1 until KD-134 is fixed (blocking)

Unchanged, `unit` aborts at about 60%. The tentative-return deprecation is
thrown while `nodelist` inherits, which becomes a fatal error. No PHP 8.1
diagnostic list exists beyond that point, and the handoff orders the runtime pin
before any such list. Q67 should be answered first, as the handoff says. The
handoff should also warn that a "full suite" result is impossible until then.

### R2: load-time deprecations do not fail the run (directive 2)

Deprecations raised while PHPUnit loads test files happen before its error
handler is installed. They are printed, and the run still ends in `OK` with exit
0. This was shown with `--filter 'Collection\\ConstraintTest'`: four
deprecations, `OK (20 tests)`, exit 0. The bootstrap installs no handler and
`bin/test` does not check stderr. On 8.0 nothing triggers this, but on 8.1 four
test doubles do. Fix the harness before the runtime step: a bootstrap handler
that throws on any diagnostic, or a failing check on PHP diagnostics.

### R3: KD-134 misses test doubles

Load-time deprecations on 8.1 that KD-134 does not list:

- `tests/Unit/Db/Pdo/StatementTest.php`: `RecordingPdo::prepare`,
  `BufferedSqliteStatement::fetch` and `BufferedSqliteStatement::rowCount`.
- The Countable fixture it does list, confirmed by running it.

### R4: silent runtime behavior changes are not in the plan

The handoff says to fix diagnostics. These four changes raise none. Each changes
what consumers see and needs a consumer-impact entry, plus a decision where
flat could preserve the old behavior.

- **Property order.** On 8.1, `(array) $obj` lists inherited properties first,
  where 8.0 listed them last. This was verified on both images. `flat\data`'s
  positional constructor (`flat\core\mapper::args_to_properties`, called with
  `(array) $this`) now assigns arguments to the wrong fields. Failing tests:
  `Data\MapperTest::testConstructorsMapNamedAndPositionalDataAndIgnoreUnknownFields`
  and both tests in `Core\Util\ValidationFactoryTest` (the two failures are
  probably related; not yet confirmed). This is a category-A regression on 8.1
  and needs a fix that does not depend on property order.
- **Reflection access.** `ReflectionProperty`/`ReflectionMethod` are accessible
  by default on 8.1. `Core\MapperTest::testProtectedVisitPreservesReflectionFailure`
  no longer gets its `ReflectionException`.
- **PDO native types.** The SQLite driver, and MySQL with emulated prepares,
  now return ints and floats where 8.0 returned strings. This causes 10 PDO
  failures (`42` vs `'42'`). Consumers using flat's PDO driver on MySQL see the
  same change. Decide whether to document it or keep strings with
  `PDO::ATTR_STRINGIFY_FETCHES`.
- **`htmlentities()` default flags.** These changed from `ENT_COMPAT` to
  `ENT_QUOTES | ENT_SUBSTITUTE`, so `'` is now encoded and invalid UTF-8 is
  replaced instead of producing an empty string. No test notices it. The calls
  that rely on the default are in `src/flat/asset.php` (1174, 1186),
  `src/flat/data/scalar.php` (49), `src/flat/core/html/encode/form.php`
  (57, 67) and `src/flat/core/controller/tmpl.php` (216, `htmlescape`).
  `data\mapper` passes its flags explicitly and is unaffected. Add tests that
  pin the intended output, then decide.

### R5: third-party deprecation with no upstream fix

`alcaeus/mongo-php-adapter` 1.2.5, the newest release and the one locked,
declares `MongoId implements Serializable`. On 8.1 that deprecation fails
`Db\Mongo\CrudTest`, and no newer adapter exists. The handoff only says
"affected third-party code". The ways to fix it at its cause are a patched
vendored copy (flat already vendors part of this adapter) or replacing the
adapter. This needs a KD and a question before the runtime step. Do not use
an ignore list.

### R6: KD-134/Q67 framing

- Per the README, a change that breaks callers means a v2 release
  (`v2.81.0`). Changing `collection::next` breaks callers. Q67 should say this
  outright, not "the maintainer chooses".
- Adding native return types to non-final public methods (`tmpl\data`,
  `xml\dom`, `xml\dom\nodelist`) makes an untyped override in a consumer
  subclass a fatal error at class load, not a deprecation. The KD understates
  this.
- Split Q67 into two decisions with different impact: typing the overridable
  classes, and changing `collection::next`.
- Missing alternative: `IteratorAggregate` with `getIterator()`. Direct `next()`
  callers keep working; `instanceof \Iterator` checks and type hints break, and
  so does sharing the pointer between `foreach` and direct calls. List it with
  its trade-offs.
- "Preserving returned values" needs care: `collection::current()` returns
  nothing when empty. Under `: mixed` it must `return null` explicitly, or it
  throws a TypeError. This was seen with the probe patch.

### R7: other PHP 8.1 diagnostics (handoff step 3, now concrete)

- Implicit float-to-int: the vendored `neitanod/forceutf8` `Encoding` (8 tests),
  `Util\Utf8Test`, `Util\UtilityTest::testTimecodes` (3 tests) and
  `Data\MapperTest::testUtf8FixOnlyTouchesSelectedStringFields`.
- Null passed to an internal parameter: `urlencode()` in
  `Core\Curl\RequestTest::testFlatFormValuesKeepTheirEncoding`, and
  `json_encode()` flags (`mapper::to_json($options = null)`) in
  `Data\MapperTest::testStringRepresentations`.
- Environment, not PHP: `Curl\ResponseTest` data set #2 expects "chunked" in
  libcurl's message. Trixie's libcurl words it differently. Assert the error
  code, not the text.
- `PhpVersionTest` fails, as expected.

### R8: governance and documentation

- AGENTS.md replaced "keep 8.0 until the maintainer explicitly approves a version
  step" with "resolve Q67 before implementing". This reads as if answering Q67
  authorizes the runtime step. Restore the explicit-approval gate unless the
  owner has approved the step.
- PHP 8.1 has been out of security support since 2025-12-31, and the newest
  AWS SDK (3.409.0) already requires 8.2. The phase notes should say that 8.1 is
  a stepping stone and not a production target. They should also record
  3.401.x as the AWS ceiling.
- flat-webapp has no php-8.1 branch, and its AGENTS.md still names php-8.0.
  That is fine during preparation; note it in the handoff.
- AGENTS.md "Start here" names 7.2 and 7.3 as complete but not 7.4 or 8.0.

## Suggested order

1. Close the R2 harness gap, still on 8.0.
2. Add the missing KD entries: R3 into KD-134; new KDs for R4 (category A for
   property order, B for the other three) and R5. Restate Q67 as in R6.
3. Answer Q67, then pin 8.1.34, then work through R7.

Next identifiers remain as the handoff gives them (KD-135, Q68).

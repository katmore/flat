# PHP 8.1 change log

## MOD-373 — Prepare the PHP 8.1 phase (2026-11-29)

Fetched the existing remote php-8.1 branch at d6172fe (also tagged v1.80.0)
and established its local tracking branch. The owner requested preparation for
PHP 8.0 to PHP 8.1. No source, test, runtime or dependency change is made here.

The phase handoff records the ordered runtime/security/tool refresh, inherited
consumer and mutation follow-ups, and required verification. KD-134/Q67 records
the return-contract decision needed before implementation: collection::next
currently returns a member, while PHP 8.1's native interface expects void.
Public return-type additions also require checking consumer subclasses.

Archive the completed PHP 8.0 active records and frozen generated inventory;
retain unresolved project work in the new handoff. Path map:

- php-8.0/active/CONSUMER-IMPACT.md → php-8.0/history/CONSUMER-IMPACT.md
- php-8.0/active/KNOWN-DEFECTS.md → php-8.0/history/KNOWN-DEFECTS.md
- php-8.0/active/SESSION-HANDOFF.md → php-8.0/history/SESSION-HANDOFF.md
- php-8.0/TEST-INVENTORY.md → php-8.0/history/TEST-INVENTORY.md

Navigation and agent entry instructions now identify PHP 8.1 preparation while
accurately retaining the active PHP 8.0 runtime. Validation is recorded in the
[baseline note](notes/BASELINE.md). Master remains d6172fe throughout.

Validation: 1,729 PHP 8.0 tests pass without errors/failures/skips and retain
100% configured coverage; all 45 JavaScript cases pass. Fresh resolution and
both lock audits reproduce the inherited four-advisory runtime policy, with
the tools lock clean. PHP 8.1.34 class-loading probes confirm the return-type
deprecations recorded in KD-134. Documentation checks report no problems.

## MOD-374 — Fail test discovery on PHP diagnostics (2026-11-29)

Fix R2/KD-135 before advancing PHP. Native and Docker bootstraps install a shared
strict diagnostic handler before autoloading and test discovery. E_ALL remains
enabled, with only the existing approved exceptions. Eleven canary cases verify
failing discovery in unit/inventory/service selection, clean controls and a
failing execution warning. No framework source or dependency change is included.

Validation: all 1,740 PHP 8.0 tests pass without errors/failures/skips and retain
100% configured coverage. The inventory is regenerated for this phase.
[Completed verification](history/DIAGNOSTIC-HARNESS.md) is archived immediately.
The new review's remaining findings are in the current work list, including its
previously missing test doubles, silent behavior changes and adapter decision.
The owner authorized continuing implementation beyond the review; AGENTS.md
records that explicit step authorization and keeps later steps gated.

## MOD-375 — Preserve positional data mapping across PHP versions (2026-11-29)

Fix R4/KD-136 in source before the runtime step. Constructor defaults are ordered
by child-to-parent declarations, retaining the PHP 8.0 positions of overridden,
non-public and inherited properties. Static/uninitialized properties remain
absent and dynamic slots keep their existing placement. No public signature changes.

The same strict PHP 8.1 probe maps five positional fields incorrectly before
the fix and correctly afterwards. PHP 8.0 mapper/factory checks pass, followed
by all 1,741 tests without errors/failures/skips and 100% configured coverage.
The new inheritance regression is included in the regenerated inventory.
Consumer impact records the preserved constructor behavior.

A current scan of flat-webapp's newly existing php-8.1 branch at 6325d8b found
no application Iterator guards/type hints or overrides of the affected template
data/DOM methods. This corrects the earlier no-branch observation; runtime
integration and private-consumer checks remain outstanding.

## MOD-376 — Fix coercion diagnostics and type native test doubles (2026-11-29)

Preserve outputs while making the former implicit conversions explicit: integer
byte division in forceutf8, integer time arithmetic, string form encoding and
zero JSON flags for null. Native PDO and Countable test doubles now declare
their required return types. The buffered fetch fixture preserves null-as-default
mode explicitly. These changes introduce no public framework signature changes.

The malformed-response test compares flat's full cURL diagnostic with a native
request on the same runtime, retaining the exact error code and URL checks.
This replaces platform-specific wording assumptions with a stronger preservation
check. Validation: 227 relevant unit cases and all three native HTTP fault cases
pass. On strict PHP 8.1, each of the four coercion probes fails before this fix
and passes afterwards with its exact output unchanged. Inventory regenerated.

The owner approved IteratorAggregate, native method return types and the
v2.81.0 compatibility target. Subsequent breaks increment the major again,
while compatible PHP steps retain it. Those API changes land separately.

## MOD-377 — Adopt native iterable contracts for v2 (2026-11-29)

Implement Q67/Q68: collections use IteratorAggregate and provide independent
native Iterator cursors. All existing direct cursor signatures/results remain.
Membership/keys are captured per cursor; data objects retain identity. Template
ArrayAccess and DOM methods receive native return types. Consumer impact lists
the Iterator type-hint/pointer-sharing changes and mandatory subclass return types.

The API dump now installs its existing SDK exception after a strict bootstrap,
delegating every other diagnostic to that bootstrap. A regression covers both
paths. All 602 framework entries load, with exactly 17 expected changed entries.

Validation: 1,747 PHP 8.0 tests pass without errors/failures/skips and retain
100% configured coverage. Strict PHP 8.1 probes confirm clean class loading,
independent iteration, original direct next results and repaired factory pairs.
The inventory is regenerated. [Completed evidence](history/NATIVE-CONTRACTS.md)
is archived; the complete PHP 8.1 runtime suite remains part of the next step.

## MOD-378 — Preserve public-only mapper reflection access (2026-11-29)

Fix R4/KD-137. PHP 8.1's accessible-by-default reflection no longer silently
enables protected reads or callbacks. Explicit guards retain ReflectionException
and reject non-public access before callbacks or mutation. Supported property
writes remain unchanged. Consumer impact covers explicit ReflectionProperty callers.

Validation: all 33 mapper cases pass on PHP 8.0 and PHP 8.1; a strict PHP 8.1 before/after
probe demonstrates the former access regression and the restored read/visit
failure contract. The regression now also asserts that callbacks do not run and
protected state is unchanged. Inventory regenerated with the new read case.

## MOD-379 — Fix MongoId serialization at its source (2026-11-29)

Fix R5/KD-140 with a minimal copy of the adapter's MongoId class, selected by
Composer files autoloading. Its global path matches its class name; there is
no alias, forwarding include or error filter. Upstream source/reference/hash and
license are preserved in the vendored note. The image carries the same file
for dependency-autoload verification before the checkout is mounted.

Native serialization hooks remove the PHP 8.1 deprecation, retain old C-format
read support and use O format for new writes. Direct legacy methods and JSON/BSON
values are unchanged. jsonSerialize receives its native return type. The v2
consumer ledger documents the storage/reader rollout and subclass signature change.

Validation: all eight new real-extension cases pass on PHP 8.1.34, and all 1,756
PHP 8.0 tests pass without errors/failures/skips and retain 100% configured
coverage. A complete PHP 8.1 unit diagnostic run reaches its end with no errors;
its 11 remaining assertion failures are the ten native-PDO numeric changes and
the deliberately unchanged PHP-version guard. Inventory regenerated.

## MOD-380 — Protect generated PHP 8.1 class names (2026-11-29)

Additional source review found KD-142 beyond the adversarial report. The safe-name
helper returned never and readonly unchanged; native PHP 8.1 rejects both as class
names. Both now use the existing case-preserving underscore rule. Native probes
also establish that enum is a contextual keyword still allowed as a class name,
so its existing output is preserved.

All 34 utility cases pass on PHP 8.0 and PHP 8.1. The existing generated-class
test checks both added words and declares every escaped reserved name. No PHP
diagnostic is suppressed. Consumer/API records include the constant/output change.

## MOD-381 — Stabilize the general positional mapper (2026-11-29)

Additional cross-runtime probes found KD-143: params_to_properties also relied
on native object iteration order, independently of the reviewed data constructor.
The declaration-order helper now lives in the common mapper trait. Positional
mapping reconstructs the caller's visibility, including private slots in anonymous
classes. Explicit consumer-provided Traversable implementations keep their order.
Named mapping, property write policies and public signatures are unchanged.

The old PHP 8.0 inheritance/visibility probe is the oracle; PHP 8.1 assigns the
wrong fields before the fix and exactly matches it afterwards. Mapper/factory
checks pass on both runtimes. Regressions cover inherited fields, private scope,
anonymous classes and custom native iteration. Inventory regenerated.

## MOD-382 — Repair rendering and adopt PHP 8.1 entity flags (2026-11-29)

Fix KD-139/144/145 before the runtime step. Scalar display accepts its omitted
or null option list. Form fields normalize null keys/values, escape labels,
and encode debug dumps so supplied comment closers cannot introduce markup.
Default-dependent scalar, form, asset and template rendering explicitly uses
ENT_QUOTES | ENT_SUBSTITUTE, adopting PHP 8.1 escaping within the approved v2
scope. Sites that already declare another policy remain unchanged.

All 81 relevant cases pass on PHP 8.0 and PHP 8.1, including null fields,
apostrophes, double quotes, malformed UTF-8 and hostile labels/debug comments.
The inventory is regenerated and consumer impact records the output changes.

## MOD-383 — Run the complete PHP 8.1 harness (2026-11-29)

Pin PHP 8.1.34 and its official digest, require PHP >=8.1.0, regenerate both
Composer platform locks without package upgrades, and select flat-tests-php81
through the executable tooling. Native extension versions and E_ALL are verified
in the rebuilt image. Remove the AWS deprecation environment setup/restoration
and its approved exception, now that its runtime cause is gone.

Adopt PHP 8.1 native PDO numeric results within the approved v2 scope. Exact
assertions now distinguish integer, real, text and null; real SQLite proves
explicit ATTR_STRINGIFY_FETCHES remains effective through flat's options.
No casts or loose comparisons hide the runtime change.

Validation: all 1,766 tests, 8,503 assertions, no errors/failures/skips; 100%
configured coverage (332 classes, 1,108 methods, 8,906 lines). All 45 JavaScript
checks pass. The generated PHP 8.1 API snapshot loads all 602 entries; its 19
changed entries include native reflection's required-parameter default metadata.
Inventory regenerated. Dependency/advisory remediation remains a separate step.

Archive path map:
- active/ADVERSARIAL-REVIEW.md → history/ADVERSARIAL-REVIEW.md
- active/KNOWN-DEFECTS.md → history/KNOWN-DEFECTS.md (resolved KD details)

The new active work list retains dependency/security work and the unanswered
Authorize.Net release-scope question. Other completed-phase active folders are empty.

## MOD-384 — Upgrade the native MongoDB driver (2026-11-29)

Build driver 1.21.15 from its exact upstream commit and matching C-driver
submodule, checking both archive hashes and the installed version. Regenerate
the runtime platform lock without package upgrades. The root manifest now
explicitly requires ext-mongodb ^1.21.15. The legacy adapter caps the driver
and library at 1.x; this is its newest stable supported driver.

The complete rebuilt image verifies PHP 8.1.34, E_ALL and every native extension.
All 1,766 tests pass (8,508 assertions), with 100% configured coverage: 332
classes, 1,108 methods and 8,906 lines. Documentation checks report no problems.
The environment note records unchanged pins rechecked upstream and the PHP 8.1
probe proving the SDK still needs annotations. Security package upgrades follow
separately; a scratch graph without exceptions resolves and audits advisory-free.

## MOD-385 — Close the inherited mutation findings (2026-11-29)

Retest the eight PHP 7.3 source lines rather than carrying their untriaged
status forward. Five new tests pin native no-cookie settings, exact-size
image identity, first-match non-resolver routing, non-design class rejection
and XML metadata indentation. No source behavior or public API changes.

The targeted cases pass with 16 assertions. The probe's full unmutated unit
baseline passes, and the same 13 mutations improve from four killed/nine
surviving to ten killed/three surviving. All six observable former survivors
are caught; the remaining three are demonstrated equivalents. No invalid
mutants or timeouts. Inventory regenerated to 1,771 cases.

[Completed triage](history/MUTATION-TRIAGE.md) and raw before/after logs are
archived immediately; the inherited follow-up is removed from the handoff.

## MOD-386 — Upgrade the AWS SDK and remove its advisory exceptions (2026-11-29)

Raise root/runtime AWS constraints to ^3.401.5 and lock the newest PHP
8.1-compatible release with its current Guzzle/JMESPath dependency graph.
Remove both AWS resolution exceptions; the two MongoDB advisories remain
visible for the separate library upgrade. Exact dependency versions and the
PHP 8.2 ceiling are recorded in the environment note.

The first complete test run passed every assertion, then coverage export
exhausted php.ini-development's 128 MB heap. bin/test now gives only the
PHPUnit process a bounded 512 MB heap, leaving the image's default and all
diagnostic policies intact. The complete rerun passes 1,771 tests and 8,525
assertions without errors/failures/skips; PHP/Clover/text reports finish and
configured coverage remains 100% (332 classes, 1,108 methods, 8,906 lines).

## MOD-387 — Upgrade MongoDB library and require clean resolution (2026-11-29)

Raise root/runtime MongoDB requirements to ^1.21.6, retaining the legacy
adapter's 1.x API, and remove the obsolete PHP 8.1 polyfill. Remove the last
two advisory resolution exceptions. The root package now excludes both
vulnerable SDK/library release ranges through its supported minimums.

Replace the old PHP 8.0 expected-block/accepted-risk checker with actual
fresh default consumer/runtime resolutions and audits of those graphs plus
both committed locks. Reject advisories, ignored advisories, policy findings
and audit diagnostics. Preserve visible abandonment reporting for the SDK's
required annotations package. The implementation follows the pinned Composer
2.11 exit-status contract, verified against its Auditor source and real runs.

Validation: all 1,771 tests and 8,515 assertions pass; coverage reports finish
and retain 100% configured coverage (332 classes, 1,108 methods, 8,906 lines).
All four final resolution/audit checks pass with no security advisories or
exceptions. Annotations remains explicitly reported as abandoned. GitHub
Dependabot alert access returns HTTP 403; no GitHub alert state is claimed
or changed. The dependency-alert note records what the maintainer can revisit.

A separate strict probe confirms KD-146 beyond the review: XML structure
metadata for first/second fields contains only second. The active work list
retains that source fix for the next commit.

## MOD-388 — Preserve every XML structural field (2026-11-29)

Fix the independently demonstrated KD-146: initialize the structure's node
object once, rather than replacing it for each input field. Existing scalar
and empty structure shapes remain. No public signature changes.

The strict before probe retains only second from first/second input. A public
encoder regression now verifies all root/nested object/array fields and empty
shapes. All 66 encoder cases pass with 189 assertions. Inventory regenerated
to 1,772 cases. Consumer impact records the corrected metadata bytes; completed
evidence is immediately archived in history/XML-METADATA.md and XML-BEFORE.log.

## MOD-389 — Upgrade Yasumi to the PHP 8.1 ceiling (2026-11-29)

Upgrade the optional holiday integration's isolated test dependency from
2.7.0 to 2.9.0, with a ^2.9 requirement. Its next release, 2.10, requires
PHP >=8.2. No other runtime packages change and the framework does not add
a new mandatory holiday dependency.

The complete suite passes 1,772 tests and 8,539 assertions without errors,
failures or skips. PHP/Clover/text coverage reports finish; configured
coverage remains 100% (332 classes, 1,108 methods, 8,906 lines). This run
also verifies the separately committed XML metadata fix across the full suite.

## MOD-390 — Refresh retained SDK serialization dependencies (2026-11-29)

Keep Authorize.Net 1.9.9 while Q72 remains unanswered, and upgrade its
PHP 8.1-compatible dependency graph: Doctrine Instantiator 2.0.0, Lexer
3.0.3, phpdoc-parser 2.5.1 and Symfony YAML 6.4.51. Remove the no-longer
required doctrine/deprecations package. No wrapper or SDK API is removed.
YAML's vulnerable-version conflicts and required annotations remain.

The rebuilt image passes all 1,772 tests and 8,523 assertions without
errors/failures/skips. All coverage reports finish and configured coverage
remains 100% (332 classes, 1,108 methods, 8,906 lines). The committed lock
reports no security advisories; annotations abandonment remains visible.

A strict offline probe using the refreshed graph also loads all six SDK
sensitive-field configuration tags, exercising its annotation-based JSON
metadata instead of relying only on wrapper test doubles.

## MOD-391 — Refresh AMQP's compatible crypto dependencies (2026-11-29)

Keep php-amqplib at its newest PHP 8.1-compatible release, 3.7.5, and
upgrade its supported phpseclib dependency from 3.0.59 to 4.0.4. Remove
the obsolete random_compat package; set the isolated test requirement to
^3.7.5. No new mandatory framework dependency or source API change.

All 1,772 tests, including live RabbitMQ integration, pass with 8,530
assertions and no errors/failures/skips. Reports finish; configured coverage
remains 100% (332 classes, 1,108 methods, 8,906 lines). The runtime lock's
package versions now exactly match a fresh newest-compatible PHP 8.1 graph.

## MOD-392 — Upgrade PHPUnit and preserve strict diagnostics (2026-11-29)

Require PHPUnit ^10.5.67 in root development and the tools lock; refresh
CodeCoverage 10.1.16 and its compatible dependency graph. Convert all 147
existing providers and three pure helpers to static declarations. Rename
private output/size helpers that collide with final TestCase methods, and
correct two dataset labels while preserving their actual argument arrays.

Use PHPUnit 10's source/coverage schema and native issue-failure settings.
Migrate real child Xdebug merging to the runner coverage object and
Data\RawCodeCoverageData. The PCRE fixture consumes native engine state
before PHPUnit's own string operations can reset it. No source API changes.

Add nine provider-discovery cases and two runtime diagnostic cases. All 22
canaries pass, including clean controls. Failed inventory/service discovery
now prints the full PHPUnit discovery log, including caught provider errors.
No error reporting, warning policy or coverage exclusion is weakened.

Validation: all 1,783 tests and 8,566 assertions pass with no errors, failures,
issues or skips; reports finish. The new analyser reports 332/335 classes,
1,122/1,127 methods and 8,918/8,923 lines (99.94% lines). All 1,108 methods
measured by the previous tool retain hits. The five misses are newly counted
empty definitions, documented in [the coverage comparison](notes/TEST-COVERAGE.md).
Inventory regenerated to 961 methods, 112 files and 1,783 cases.

The JavaScript bridge now autoloads its fixture class and calls the converted
static providers directly, avoiding construction of a PHPUnit test object.
All 45 original/minified programs preserve their JavaScript results.

## MOD-393 — Use PHP 8.1 array unpacking and document collection migration (2026-11-29)

Use string-key array unpacking in template data export, retaining the same
merge precedence and numeric-key behaviour. The existing 35 template cases
pass with 120 assertions. All 602 API entries load and match the reviewed
PHP 8.1 snapshot byte-for-byte; there is no additional API metadata change.

Add a root README v2.81.0 notice and a complete collection example using a
native Iterator parameter and the standard IteratorAggregate hook. Execute
the documented v2 example through the real autoloader: first/Alpha and
second/Beta are printed as expected. The guide covers the v1 call-site
difference, ordinary/nested iteration, direct cursor results and subclasses.

The final JavaScript check passes all 45 programs. Fresh consumer/runtime
resolution and both lock audits have no security advisories or exceptions;
required annotations abandonment stays visible. All 745 source/test PHP
files pass syntax checks. The OpenSSH fixture's installed 10.3_p1-r2 package
matches the current Alpine repository index. RabbitMQ index validation and
the final whole-suite run follow separately.

## MOD-394 — Verify the final service index and implementation (2026-11-29)

Refresh RabbitMQ 4.4.1-alpine's multiarch index to the current pinned
digest. Its Linux/amd64 manifest is unchanged; the complete suite is run
against the refreshed reference and final source state nonetheless. Other
current base/service digests and the OpenSSH package are verified upstream.

Final validation: all 1,783 tests and 8,579 assertions pass without errors,
failures, warnings, deprecations, risky results or skips. PHP/Clover/text
coverage reports finish at 332/335 classes, 1,122/1,127 methods and
8,918/8,923 lines (99.94%). The five misses remain newly counted empty
definitions; all 1,108 previously measured methods retain coverage.

All 45 JavaScript programs pass. All 745 PHP source/test files pass syntax
checks. All 602 API entries load and match the reviewed PHP 8.1 snapshot
byte-for-byte. Fresh default consumer/runtime resolution and both committed
lock audits have no security advisories or exceptions; the retained SDK's
required abandoned annotations dependency remains visible.

Archive path map: active/SESSION-HANDOFF.md → history/IMPLEMENTATION-HANDOFF.md.
The replacement active handoff retains Q72, real application/private-consumer
and explicit sandbox checks, the GitHub alert permission limitation and
maintainer-only publication/master decisions. Optional legacy header cleanup
and the newly measured empty definitions remain recorded. Prior phases'
active folders contain only their placeholders. No release is published and
master is unchanged.

## MOD-395 — Place shadowed parent-private slots last (2026-12-13)

Fixes KD-147 (review finding F1). `_positional_defaults()` in
`src/flat/core/mapper.php` now appends a parent-private slot that a subclass
redeclares after every other slot, as PHP 8.0 did. Other shapes are unchanged.
New regression `testPositionalMappingPlacesShadowedParentPrivateSlotLast`
failed before the fix (`q` stayed 'q' instead of 3).

Validation (Docker, PHP 8.1.34): full suite 1,784 tests, 8,538 assertions, no
failures, errors, warnings, deprecations, risky results or skips.

## MOD-396 — Measure src/MongoId.php in the coverage gate (2026-12-13)

Kind: test configuration and tests (adversarial review 2, finding F2). No
runtime code changes.

phpunit.xml.dist's source filter listed only src/flat, so the Composer
`files`-loaded patch src/MongoId.php was never counted although its tests
ran. The filter now also lists that file. With it counted and no new tests,
the run reported 332/336 classes, 1,131/1,146 methods and 8,938/8,965 lines
(99.70%): MongoId itself had 9/19 methods and 19/41 lines. Seven real tests
now exercise isValid, the id property hooks and their read-only
deprecation (captured by a scoped error handler that asserts it, not
hidden), the timestamp, counter and process-id decoders, hostname,
copy-construction, invalid input and __set_state's current empty result.

Verified: 1,790 tests and 8,600 assertions pass in Docker (PHP 8.1.34) with
no errors, warnings, deprecations, risky results or skips. Coverage is
333/336 classes, 1,141/1,146 methods and 8,960/8,965 lines (99.94%);
MongoId is 19/19 methods and 41/41 lines. The five misses are the same
empty legacy definitions recorded in notes/TEST-COVERAGE.md. TEST-INVENTORY.md
is regenerated (968 methods, 1,790 cases).

Undo: remove the `<file>` line from phpunit.xml.dist and the seven added
MongoIdTest methods.

## MOD-397 — Record two review findings: MongoId rule and KD-146 timing (2026-12-13)

Kind: documentation and rules only. No code, test or configuration changes.

F3 of the second adversarial review: AGENTS.md "Approved exceptions" now names
`src/MongoId.php` (the MOD-379 replacement of the adapter's global MongoId
class). Its class rules allowed third-party class names only in test support
files, so the file looked like a violation that a later agent might remove or
copy. The entry states why it exists, that nothing else may copy it, and its
removal condition: the adapter is retired or fixed upstream. The residual risk
(anything that loads the adapter's MongoId before Composer's files autoload
makes the class_exists guard keep the upstream class, so the deprecation
reappears visibly) stays in the review record, as it is not a rule. This entry
is new and awaits the maintainer's ratification or rewording.

F4: AGENTS.md requires a phase's known defects to be fixed before its PHP
version step, so bug fixes and runtime upgrades never mix. KD-146 (XML
structure metadata, MOD-388) is not caused by PHP 8.1 and landed after the
runtime pin (MOD-383). The fix itself was verified (MOD-388, MOD-389: full
suite passes) and is not in question; it has its consumer-impact entry. The
ordering was not followed. It is recorded here as an accepted exception, for
the maintainer to confirm. MOD-383 and MOD-388 are unchanged.

Verified: docker/bin/check-docs. Undo: revert this commit.

## MOD-398 — Validate the merged review fixes and confirm the 8.0 slot layout (2026-12-13)

Kind: verification and records. MOD-395, MOD-396 and MOD-397 were prepared
separately and are merged here; no source, test or configuration changed in
this entry.

The PHP 8.0 property layout that MOD-395 restores was confirmed against a real
PHP 8.0.30 runtime rather than taken from the review's description. Eight
hierarchies were observed through `array_keys((array) $obj)` on 8.0.30 and the
fixed `_positional_defaults()` reproduces all eight orders on 8.1.34: the
reported case, the five shapes the review found already correct (three levels,
a redeclared public, a protected middle slot, an uninitialized typed property,
a protected child property) and two the fix generalizes to, which the review
did not cover and MOD-395 could not verify. PHP 8.0 places a parent-private
slot last whenever any descendant redeclares that name, including a
child-private redeclaration (`|C|z, w, q, |P|z`) and a redeclaration by a
middle class (`w, z, q, |P|z`), so the broader rule is the 8.0 behaviour and
not an over-generalization.

Merged validation (Docker, PHP 8.1.34): the complete suite passes with 1,791
tests and 8,590 assertions and no errors, failures, warnings, deprecations,
risky results or skips. Coverage reports 1,141/1,146 methods and 8,968/8,973
lines (99.94%); the five misses remain the empty legacy definitions recorded
in notes/TEST-COVERAGE.md. The Clover project metrics carry no covered-class
count, so no class figure is claimed here. TEST-INVENTORY.md is regenerated
from the merged suite (969 test methods in 112 files, 1,791 cases).
Documentation checked: 114 Markdown files, 423 links and 387 repository paths,
0 problems, with the agent worktrees removed first so they were not scanned.

Q73 is recorded: `MongoId::__set_state()` returns NULL against its docblock,
which `alcaeus/mongo-php-adapter` 1.2.5 does identically, so it is upstream
behaviour faithfully copied rather than a defect introduced here. The
recommendation is to leave it; the maintainer decides.

The second review's findings F1 to F4 are marked resolved in its own document
without rewriting its text. F5, F6 and F7 stay open and need the maintainer,
as does ratification of the MOD-397 AGENTS.md entry.

Undo: revert the three merges; this entry records verification only.

## MOD-399 — Mark the MongoId exception in its file and record the slot-layout evidence (2026-12-13)

Kind: rules marker and evidence. No behaviour, test or configuration change.

Two gaps against AGENTS.md from the MOD-395 to MOD-398 work, found by auditing
the result against the file rather than by a review:

- "Approved exceptions" states that each approved place carries a comment block
  marking it as an approved exception. MOD-397 added the `src/MongoId.php` entry
  to that list but left the file unmarked. The file now carries the block, in the
  form the other approved places use, including the removal condition and the
  guard's residual risk. It remains pending the maintainer's confirmation.
- MOD-398 rested its PHP 8.0 claim on a probe that existed only in the agent's
  scratch directory, which the reproducibility rule forbids. The method, the
  script and the observed PHP 8.0.30 output are recorded in
  [history/SLOT-LAYOUT.md](history/SLOT-LAYOUT.md) so the measurement can be
  re-run from this repository alone.

Verified: `php -l` on the marked file, and the documentation check over the
merged tree. The suite was not re-run: a comment block and a new document change
no executable code, and MOD-398 records the full merged run.

Undo: revert this commit; the AGENTS.md entry and MOD-398 stand on their own.

## MOD-400 — Name a stopped Docker daemon instead of reporting a missing image (2026-12-13)

Kind: test tooling. No framework, test-case or configuration change.

`docker image inspect` fails identically whether an image is absent or the
daemon cannot be reached, so `docker/bin/check-docs` and `docker/bin/mutate`
answered a stopped daemon with "Test image missing ... Build it once with
docker/bin/test --build". That sends a reader to rebuild an image that is
already present, which on this project means recompiling ImageMagick and
OpenSSL from source. `docker/bin/test` had the same ambiguity on its offline
path. All three now check the daemon first and report it as the cause, saying
that built images are kept, and exit 1. `docker/bin/test` checks once after
argument parsing, so every action is covered and `--help` still works without
a daemon.

Verified: `sh -n` on all five scripts; with the daemon running `--help` and
`check-docs` behave as before (115 Markdown files, 426 links, 388 repository
paths, 0 problems); with the daemon stopped all three print the daemon message
and exit 1. The complete suite then passed through the modified wrapper: 1,791
tests and 8,579 assertions, no errors, failures, warnings, deprecations, risky
results or skips.

Undo: revert this commit; the guards are independent of the image checks.

## MOD-401 — Move the MongoId patch to shim/ and document the convention (2026-12-13)

Kind: repository layout, rules and documentation, requested by the owner. The
class body is unchanged apart from its header comment; no behaviour changed.

MOD-379 placed a patched copy of the adapter's global `MongoId` class loose in
`src/`, beside flat's own PSR-4 namespace, under a name that follows neither
flat's class-naming style nor its path rule, and wired it into the repository's
`composer.json`. Nothing said what it was or when it should go, and the
reasoning lived only in the change log.

The owner's rule, now in AGENTS.md as "Compatibility shims live in `shim/`":
`src/` holds flat's own code and nothing else; a patched copy of a third
party's class is a shim, belongs in `shim/` at the repository root, and carries
its removal condition. Vendored third-party code is distinct and stays under
`src/flat/vendor/<author>/`, re-namespaced for the autoloader, with no
`require`, no second name and no forwarding file.

The file now opens with a full explanation rather than a reference to this log:
why it exists (flat's Mongo driver is written against the legacy ext-mongo API,
so the adapter is required; the adapter's MongoCollection and MongoGridFS build
MongoId objects; its MongoId implements Serializable without the native hooks,
which PHP 8.1 deprecates; the adapter's last release is 1.2.5), exactly what it
changes against upstream, how `autoload.files` loads it and why that is
deliberate, that nothing is suppressed, that the pattern must not be copied,
the `__set_state` quirk (Q73), and the removal condition.

Verified: the complete suite passed after the move and the image rebuild, 1,791
tests and 8,601 assertions, no errors, failures, warnings, deprecations, risky
results or skips. `MongoIdTest` asserts the loaded class comes from the new
path, so composer autoloading is covered by a test rather than by inspection.
The explanatory header was added after that run and is comment-only; `php -l`
and a rerun of MongoIdTest and CodingRulesTest (25 tests, 658 assertions) cover
it. Documentation checked.

### Path map for MOD-401

- `src/MongoId.php` → `shim/MongoId.php`

Updated with it: `composer.json` (`autoload.files`), `docker/Dockerfile` (the
image copy), `tests/docker/runtime/composer.json` (the image's autoloader),
`phpunit.xml.dist` (the coverage filter), `tests/Unit/Db/MongoIdTest.php` (the
asserted path), AGENTS.md and the phase's live documents. Printed paths in
earlier entries and in `history/` stay as written.

Undo: move the file back and reverse the six reference updates.

## MOD-402 — Audit src/flat/vendor and record Q74 (2026-12-13)

Kind: investigation and records, at the owner's request. No code, test or
configuration change.

Moving the MongoId patch raised the question of what else sits in flat's source
under a third party's name. [notes/VENDOR-AUDIT.md](notes/VENDOR-AUDIT.md)
records the result: 22 files, about 4,167 lines, holding four different kinds of
thing. One is a shim in the same sense as MongoId (a patched copy of the
required alcaeus package, declared in that package's own namespace and PSR-4
mapped to override it). One is flat's own code filed as a third party's
(`dateQuery`, camel case, depending on a package flat does not require). Two are
clean re-namespaced library copies. One library carries four flat-authored
loader shims, two of which `require_once` a class file and redeclare its class
under a second name, which the class rules forbid; `tests/Unit/CodingRulesTest.php`
skips `/src/flat/vendor/`, so the test that enforces those rules cannot see them.

Every vendored library was on Packagist years before it was copied in, from 2012
to 2015. The Parsedown copies include upstream's own `composer.json`, and
ParsedownExtra's manifest declares a Composer dependency on Parsedown that flat
satisfies by hand with `require_once`. A previous phase hand-updated the copies
from Parsedown 1.5.0 and ParsedownExtra 0.6.x, and the suite records that 1.5.0
carried an attribute-injection cross-site scripting bug, which an ordinary
dependency update would have fixed.

The audit separates what can be done in this phase from what retires public
class names and needs the owner and a major version. Q74 carries the decision.

Verified: documentation checked, 116 files, 426 links, 404 repository paths, 0
problems. Nothing was moved or deleted by this entry.

Undo: revert this commit.

## MOD-403 — Move the alcaeus ReadPreference patch to shim/ (2026-12-13)

Kind: repository layout and documentation, following the MOD-402 audit. The
trait body is unchanged apart from its header comment; no behaviour changed.

`src/flat/vendor/alcaeus/` held a corrected copy of one trait of the required
`alcaeus/mongo-php-adapter`, declared in that package's own namespace and
PSR-4 mapped so it overrides the installed package. That is a shim in the sense
AGENTS.md defines ("Compatibility shims live in `shim/`"), not vendored library
code, and `src/` holds flat's own code only. It now lives in `shim/`, mirroring
upstream's layout so the mapping still points at a folder holding the class
file, with upstream's LICENSE beside it.

The file now opens with a full explanation, as `shim/MongoId.php` does: what it
is, why it exists (the adapter calls what ext-mongodb 1.20 deprecates; the
adapter is archived, so the cause is fixed here, Q53), what it changes, how the
`psr-4` mapping makes it take effect, that nothing is suppressed, that the
pattern must not be copied, and the condition on which it goes away. The
approved-exceptions list in AGENTS.md gains an entry for it, marked pending the
maintainer's confirmation.

Verified: see the verification note at the end of this entry.

### Path map for MOD-403

- `src/flat/vendor/alcaeus/mongo-php-adapter/Helper/ReadPreference.php` → `shim/alcaeus/mongo-php-adapter/Helper/ReadPreference.php`
- `src/flat/vendor/alcaeus/mongo-php-adapter/LICENSE` → `shim/alcaeus/mongo-php-adapter/LICENSE`

Updated with it: `composer.json` (`autoload.psr-4`), `docker/Dockerfile` (the
image copy), `phpunit.xml.dist` (the coverage filter, as for MongoId),
`tests/docker/runtime/composer.json` (the image's autoloader),
`tests/Unit/Db/Mongo/ReadPreferenceTest.php` (the asserted path), AGENTS.md and
the phase's live notes. Printed paths in earlier entries, in earlier phases and
in `history/` stay as written. `src/flat/vendor/alcaeus/` no longer exists.

Undo: move the folder back and reverse the six reference updates.

## MOD-404 — Remove inert upstream files from the erusev copies; move the vendor plan out of src (2026-12-13)

Kind: cleanup of files, from [notes/VENDOR-AUDIT.md](notes/VENDOR-AUDIT.md). No PHP
file, autoload mapping, test or configuration changed.

Two independent changes:

- The Parsedown and ParsedownExtra copies carried the upstream projects' own
  `composer.json`, `phpunit.xml.dist` and `README.md`. Composer ignores a nested
  `composer.json`, PHPUnit ignores a nested `phpunit.xml.dist`, and each README
  documents the upstream project, not flat. Nothing in the repository refers to
  them. The six files are deleted. Both `LICENSE.txt` files and both library
  files stay.
- `src/flat/vendor/github-publishing-plan.txt` was the maintainer's own old
  planning note, not code, and `src/` holds flat's own code only. It moved to
  [history/VENDOR-PLAN.md](history/VENDOR-PLAN.md) with an archive banner. The
  original text is unchanged, inside a fenced block.

The six deleted files are a third party's project files inside a vendored copy.
They are not flat's own documents, so the rule against deleting documents, which
protects flat's phase documents, does not send them to `history/`.

### Path map for MOD-404

- `src/flat/vendor/github-publishing-plan.txt` is now
  `docs/modernization/php-8.1/history/VENDOR-PLAN.md`.
- Deleted: `src/flat/vendor/erusev/src/Parsedown/composer.json`,
  `src/flat/vendor/erusev/src/Parsedown/phpunit.xml.dist`,
  `src/flat/vendor/erusev/src/Parsedown/README.md`.
- Deleted: `src/flat/vendor/erusev/src/ParsedownExtra/composer.json`,
  `src/flat/vendor/erusev/src/ParsedownExtra/phpunit.xml.dist`,
  `src/flat/vendor/erusev/src/ParsedownExtra/README.md`.

Consumer impact: none. No PHP file changed and the Composer autoload is
untouched, so no class, method or behavior differs.

Undo: revert this commit.

## MOD-405 — Record the vendor plan and the decisions it waits on (2026-12-13)

Kind: documentation. No code, test or configuration changed.

[notes/VENDOR-AUDIT.md](notes/VENDOR-AUDIT.md) described the folder as MOD-402
found it. It now says what MOD-403 and MOD-404 changed, so the note reads as
what is true now: the alcaeus patch is in `shim/`, upstream's packaging files
are gone from the erusev copies, and the owner's old plan note is in this
phase's `history/`.

[active/VENDOR-WORK.md](active/VENDOR-WORK.md) is new: the plan for the rest.
It records what is done, why narrowing `CodingRulesTest`'s vendor exemption has
to come last, the packaging defects that can be fixed without retiring a name,
the four libraries one at a time, the order of work, and the class names each
step retires.

[active/KNOWN-DEFECTS.md](active/KNOWN-DEFECTS.md) gains four questions, each
with a recommendation: Q75 the two dependencies flat's own source uses but does
not require (`php-amqplib/php-amqplib`, `azuyalabs/yasumi`) and the
`doctrine/annotations` requirement nothing references; Q76 whether the markdown
parser comes from Composer or is replaced; Q77 whether JShrink is deleted or
required; Q78 `dateQuery`'s new name and home. Q74's status is brought up to
date.

`docs/modernization/php-7.4/notes/VENDORED.md` records where the alcaeus patch
stood in that phase. The recorded path stays as written, as the rule for past
entries requires, and a line beside it points at the file's present location so
the note stays navigable. The path is no longer in backticks, because
`bin/check-docs` checks a backticked repository path against the working tree
and that path is now historical, as was done for src/MongoId.php in MOD-401.

[active/SESSION-HANDOFF.md](active/SESSION-HANDOFF.md) carries the vendor status
and the two approved-exception entries awaiting the maintainer's ratification
into the maintainer's decision list. It also records an observation not yet
investigated: the suite's assertion count moves between runs on identical code,
8,564 to 8,601 over six runs of the same 1,791 tests, two of which changed no
PHP. The test count and the result never vary, and a filtered rerun of the
file-walking tests was stable, so the variance is in the service-backed tests.

Consumer impact: none; no behavior changed.

Undo: revert this commit.

## MOD-406 — Record what is deprecated in the Authorize.Net SDK (2026-12-14)

Kind: documentation. No code, test or configuration changed.

The maintainer asked whether SDK 1.9.9 is still supported on Authorize.Net's
live servers. [notes/AUTHORIZE-SDK.md](notes/AUTHORIZE-SDK.md) is new and
records the evidence, checked 2026-12-14: the endpoints the legacy ARB and CIM
classes post to, which are the production and sandbox endpoints the modern
`net\authorize\api` uses; what the upgrade guide labels deprecated and what it
labels end of life, and that ARB, CIM as a whole and Transaction Reporting are
on neither list; the one dated cutoff, for hosted CIM form URLs in 2018, which
flat does not use; the release dates of 1.9.9, 2.0.0 and 2.0.4; and the file
lists of tags 1.9.9 and 2.0.4, which show 2.0.0 deleted `lib/deprecated/` and
its twelve `AuthorizeNet*` classes.

The conclusion narrows Q72 without answering it: the gateway announces no
retirement for the two APIs flat uses, so the `^1.9` pin is load-bearing rather
than cautious, and moving to 2.0.4 and retiring the 45 legacy files is one
change in one release.

The note also records that flat reads no `transHash` element, so the MD5
phase-out does not reach it, and that
`docs/modernization/DEFERRED-V2.md` counts the wrappers as 48 files, from
v1.73.1; there are 45 today.

Consumer impact: none; no behavior changed.

Undo: revert this commit.

## MOD-407 — Measure what retiring the Authorize.Net wrappers would remove (2026-12-14)

Kind: documentation. No code, test or configuration changed.

The maintainer asked what "retired" would actually take away, given the code
works against live servers. `docs/modernization/DEFERRED-V2.md` item 2 reads as
though all of `src/flat/cloud/authorize/` is SDK wrapper code, and the earlier
recommendation in this session repeated that. Measured, it is not.

[notes/AUTHORIZE-SDK.md](notes/AUTHORIZE-SDK.md) gains the count: the folder is
45 files and 3,581 lines, of which ten touch the SDK. Seven are thin adapters of
42 to 68 lines, mostly licence header, whose bodies are two error hooks and
property-copying constructors. Three build requests inline:
`src/flat/cloud/authorize/customer.php`,
`src/flat/cloud/authorize/subscription.php` and
`src/flat/cloud/authorize/customer/transaction/response.php`. The other 35 name
`AuthorizeNet` only in the blanket `@deprecated` docblock stamped on the folder
in v1.73.1, and have no SDK coupling.

The note records three options for Q72 with their costs, and recommends
reimplementing the ten on `net\authorize\api` while keeping the other 35, in
place of deleting the folder. That contradicts the recorded decision of
2026-11-23 and the earlier recommendation in this session; the maintainer
decides.

`docs/modernization/DEFERRED-V2.md` is left as written, including its count of
48 files, pending that decision.

Consumer impact: none; no behavior changed.

Undo: revert this commit.

## MOD-408 — Record how the Authorize.Net SDK hold arose (2026-12-14)

Kind: documentation. No code, test or configuration changed.

The maintainer asked how four phases passed with an SDK unsupported since 2018.
[notes/AUTHORIZE-SDK.md](notes/AUTHORIZE-SDK.md) gains the history, from the
repository's own record: flat had no `composer.json` until 2026-11-15, so the
`^1.9` requirement was a transcription of what the 2012 to 2017 wrapper code
already loaded, not a choice of 1.x over 2.x; the php-7.3 sweep (MOD-252) caught
the conflict with 2.0.4 and recorded the package as held, with its reason, in
that phase's `ENVIRONMENT.md`; and the maintainer answered it on 2026-11-23
(MOD-253). The hold was recorded and decided rather than overlooked; what went
unmeasured was its premise, which MOD-407 corrects.

The note also records that the count of 48 files was right when written: five
files have gone and two arrived since v1.73.1, leaving 45.

The same late manifest explains Q75: `php-amqplib/php-amqplib` and
`azuyalabs/yasumi` never entered flat's own manifest, though `src` has used them
since 2019 or earlier.

Consumer impact: none; no behavior changed.

Undo: revert this commit.

## MOD-411 — Correct DEFERRED-V2 item 2 and record the maintainer's decision (2026-12-14)

Kind: documentation. No code, test or configuration changed.

`docs/modernization/DEFERRED-V2.md` item 2 said flat's Authorize.Net wrappers
"(48 files) are built on the Authorize.Net SDK's legacy classes". MOD-407
measured ten. The item also named `AuthorizeNetAIM` first, which flat uses only
in one `instanceof` check in
`src/flat/cloud/authorize/customer/transaction/response.php` while making no AIM
transaction, and read as though the gateway no longer supports what flat calls,
where in fact the ARB and CIM APIs are on no deprecation list and the legacy
classes reach the same production endpoint as the modern API.

The item now opens with that correction, states what is true today, keeps the
2026-11-23 decision as superseded with the reason it rested on, and records the
maintainer's decision of 2026-12-14: port the ten coupled files onto
`net\authorize\api`, keep the other 35, and move to SDK 2.0.4 in the same
change. The earlier text is corrected rather than removed, and the paragraph
links the measurement in
[notes/AUTHORIZE-SDK.md](notes/AUTHORIZE-SDK.md).

Recorded with it: dropping the `@deprecated since v1.73.1` docblocks, the test
that enforces them, and the two approved exceptions for a notice that stops
existing once the legacy classes are gone. Those land with the port, not here.

Consumer impact: none; no behavior changed.

## MOD-409 — Port the subscription (ARB) API to the current Authorize.Net SDK (2026-12-14)

Kind: behavior-preserving port, with the SDK change it forces. This is the ARB half
of the maintainer's 2026-12-14 decision on Q72 (option 2 of
[notes/AUTHORIZE-SDK.md](notes/AUTHORIZE-SDK.md)): reimplement the files coupled
to the SDK's legacy `AuthorizeNet*` classes on `net\authorize\api` and keep flat's
own value objects. The CIM half is a separate change.

- `authorizenet/authorizenet` goes from `^1.9` / `1.9.9` to `^2.0` / `2.0.4`
  in `composer.json` and `tests/docker/runtime/composer.json`; the runtime lock
  is regenerated. 2.0.4 needs only `ext-curl` and `ext-json`, so the lock loses
  `jms/serializer`, `jms/metadata`, `doctrine/instantiator`,
  `goetas-webservices/xsd2php-runtime`, `phpstan/phpdoc-parser` and
  `symfony/yaml`, which only 1.9.9 required.
- `flat\cloud\authorize\AuthorizeNetARB` is flat's own client, extending
  `flat\cloud\authorize` and reusing its `_load_MerchantAuthentication()` and
  `_executeWithApiResponse()`. Each call builds a new request object.
- `flat\cloud\authorize\subscription` builds `ARB*Request` objects through that
  client instead of `\AuthorizeNetGetSubscriptionList`, `\AuthorizeNetSubscriptionListPaging`
  and the legacy client. `amount_Subscription`, `creditCard_Subscription` and
  `bankAccount_Subscription` now extend the SDK's `ARBSubscriptionType`.
- Two guarantees are kept with a different mechanism. The refId reset existed
  because the legacy client appended each call's data to one payload that nothing
  cleared, so a second call resent the first call's data; the new client has no
  shared payload, and `AuthorizeSubscriptionSdkTest::testEachCallSendsOnlyItsOwnData`
  proves it on the real request bodies. `no_response::checked()` existed
  because the legacy client's empty response looked like a success; the new
  client raises `no_response` when the SDK gets no reply or one it cannot read
  (see [CONSUMER-IMPACT.md](active/CONSUMER-IMPACT.md)), and the test covers
  eleven kinds of unusable reply on three operations.
- The SDK 2.x speaks JSON, not XML, on the same endpoint. The mock's ARB stubs
  (`tests/docker/anet-mock/mappings/23` to `35`) therefore match JSON paths and
  answer JSON, with the byte-order mark real replies carry. They match the same
  facts as before (message name, login, key, subscription id) and nothing looser.
  The other stubs are still XML and belong to the CIM half and to the
  `authenticateTest` stubs 01 and 02.
- `tests/Sandbox/SandboxArb.php` goes: a proxy CA is now given to the client with
  `setHttpClient()`. Its tests and `AuthorizeSubscriptionTest`, `AuthorizeDataTest`
  and `AuthorizeSubscriptionSdkTest` are rewritten against the new classes, with
  no assertion weakened.

Open questions: Q79 (how the endpoint is chosen) and Q80 (the `customer` field
of `create()`).

Undo: revert this commit.

## MOD-410 — Customer profiles and transactions on net\authorize\api (2026-12-14)

The maintainer chose option 2 of the [Authorize.Net SDK note](notes/AUTHORIZE-SDK.md) (Q72): reimplement the
legacy-SDK files on `net\authorize\api` and keep flat's value objects. This entry is the CIM half (customer
profiles, payment methods, customer transactions); the ARB half is a separate entry. SDK 2.0.4 deletes the
`AuthorizeNet*` classes, so `authorizenet/authorizenet` goes from `^1.9` / 1.9.9 to `^2.0.4` / 2.0.4 in
`composer.json`, `tests/docker/runtime/composer.json` and its lock (the lock also drops jms/serializer,
goetas-webservices/xsd2php-runtime and their dependencies, which 2.x no longer needs).

- `src/flat/cloud/authorize/customer.php` builds `net\authorize\api\contract\v1` requests and runs them through
  `_load_MerchantAuthentication()` and `_executeWithApiResponse()`. The endpoint is `_get_end_point()`.
- `src/flat/cloud/authorize/AuthorizeNetCIM.php` is deleted: it was the legacy client. Its libxml setup guarded the
  legacy SDK's SimpleXML parsing; 2.x speaks JSON, so nothing needs it. Its `no_response` guarantee moves to
  `customer.php`: no reply, a reply that is not an Authorize.Net answer, or one without messages raises `no_response`;
  an Authorize.Net error stays a `response_error`.
- `src/flat/cloud/authorize.php`: `_executeWithApiResponse()` no longer dereferences a null `getMessages()` (a
  reply that decodes to an empty response raised a bare `Error`); it raises `response_error` as for a null reply.
- `profile_Customer` and the three `AuthorizeNetTransaction` adapters no longer extend SDK classes. The adapters gain
  `get_profile_transaction()`. `customer\transaction\response::load()` takes a `TransactionResponseType`; Q81 records
  the one field (`response_subcode`) it cannot fill.
- Tests: the unit tests now drive the real SDK request and JSON codec with only the HTTP client replaced
  (`tests/Support/AuthorizeGatewayDouble.php`); `AuthorizeCustomerNoResponseTest` is new. The sandbox tests read a
  payment method back through the current API. `SandboxCim.php` is deleted.
- Mock: the SDK now posts and reads JSON. Stubs 01 to 22 and 36 to 50 match by `matchesJsonPath` and answer JSON with
  a byte-order mark; they assert the same facts as before. The transaction stubs answer a `transactionResponse`
  instead of a 55-field `directResponse`.

Validation: see the report of the session; the ARB half still references removed classes, so the full suite is not
green on this change alone.

## MOD-412 — Integrate the Authorize.Net port and retire what it made dead (2026-12-14)

Kind: integration, code and documentation. MOD-409 and MOD-410 were developed in
parallel and neither could run the suite: each half referenced classes SDK 2.0.4
deleted in the other. This entry is the merge and the cross-cutting work both
were told to leave alone.

Verified on the merged tree: `docker/bin/test all` gave `OK (1816 tests, 10262
assertions)`, exit 0, with no failure, error, warning, deprecation, risky result
or skip; `docker/bin/check-docs` reported no problems.

Merged with `composer.json` at `^2.0.4`, the stricter of the two halves' edits,
matching `tests/docker/runtime/composer.json`. The runtime lock the two
regenerated independently was identical, and the image build re-resolved it.

What the port made dead, now removed:

- The `@deprecated since v1.73.1` notice, from all 44 remaining classes under
  `src/flat/cloud/authorize`. It promised removal in v2.X; they were ported.
- `tests/Unit/Cloud/AuthorizeDeprecationTest.php`, which enforced that notice.
  In its place `tests/Unit/Cloud/AuthorizeNoLegacySdkTest.php` asserts the
  opposite and more: that no file reaches for one of the eighteen removed global
  SDK classes, and that none still claims it is deprecated and doomed. A
  root-namespace reference is what would fatal, so the check is written to allow
  flat's own classes whose short names collide.
- `no_response::checked()`, which took an `\AuthorizeNetXMLResponse`. Its
  wording moved to `no_response::no_usable_reply()`, which both clients now
  raise; MOD-409 and MOD-410 had each duplicated that text rather than edit a
  file the other would touch.
- `tests/Unit/Cloud/AuthorizeNoResponseTest.php`, which tested only `checked()`
  through legacy response classes. The guarantee it covered is tested in
  `AuthorizeSubscriptionSdkTest` and `AuthorizeCustomerNoResponseTest`.
- `tests/Support/LegacyAuthorizeSdk.php` and the error handler in
  `tests/tools/apidump.php`, the two approved exceptions. Both discarded one
  `E_USER_DEPRECATED` notice from the SDK's `lib/deprecated/` folder, which
  2.0.4 does not have. `tests/Unit/Tools/ApiDumpTest.php` now proves a notice
  from that same path makes a class unloadable like any other. AGENTS.md records
  the removal as pending the maintainer's confirmation, since that list is the
  maintainer's alone.

Documentation brought up to date: Q72 is marked answered in
[active/KNOWN-DEFECTS.md](active/KNOWN-DEFECTS.md) with Q79 left open as the one
part that must be settled before release; `notes/ENVIRONMENT.md` no longer says
1.9.9 is retained and records that the serialization dependency graph is gone
rather than refreshed; [active/SESSION-HANDOFF.md](active/SESSION-HANDOFF.md)
carries Q79 into the maintainer's decisions;
[notes/AUTHORIZE-SDK.md](notes/AUTHORIZE-SDK.md) records which option was taken
and that the XML-to-JSON change was not foreseen in it.

`tests/docker/anet-mock/README.md` said a request matches by XML element names
and described the 55-field direct response and the namespace order the old SDK's
XPath handling depended on. None of that is true now: it records the JSON wire
format, where it changed and why, and that the conversion loosened nothing.

`bin/check-docs` gained two fixes this exposed. It scanned agent worktrees under
`.claude/`, reporting each problem twice and inflating its counts, so that
directory is skipped like `vendor` and `build`. It also checked the backticked
test paths in every phase's generated `TEST-INVENTORY.md`, so renaming a test
broke the frozen inventories of closed phases, which must not be regenerated and
must not be hand-edited. A closed phase's inventory is now treated as a record,
a phase counting as closed when its `active/` folder holds nothing but
`.gitkeep`, as the archiving rule defines it. The current phase's inventory is
still checked, so a stale one is still caught: 333 repository paths, against 115
now exempt.

### Path map for MOD-412

- `tests/Unit/Cloud/AuthorizeDeprecationTest.php` → `tests/Unit/Cloud/AuthorizeNoLegacySdkTest.php` (rewritten, not moved)
- Deleted: `tests/Unit/Cloud/AuthorizeNoResponseTest.php`, `tests/Support/LegacyAuthorizeSdk.php`

Consumer impact: recorded in
[active/CONSUMER-IMPACT.md](active/CONSUMER-IMPACT.md) under MOD-412.

Undo: revert this commit, which restores neither half's ability to run alone.

## MOD-413 — Hand off the phase: dependency sweep and a corrected status index (2026-12-14)

The maintainer asked for a complete handoff, the phase having grown past the
PHP version step. No source, test or dependency changes here; documentation
only.

Added [active/DEPENDENCY-WORK.md](active/DEPENDENCY-WORK.md), the currency
sweep the maintainer asked for after the payment SDK turned out to have been
six years behind with nothing in the repository saying so. Every version in it
was resolved from Packagist, PECL and the committed locks on 2026-12-14. It
records what is genuinely current, three items that are behind, the harness tag
collision found during the port, and — deliberately — what was not checked, so
it is not read as a clean bill of health.

What the sweep found:

- Guzzle is locked at 8.6.0 against 8.7.0 of 2026-12-10, which allows PHP 8.1,
  so the locks no longer match a fresh resolution. The locked version carries
  two open low-severity advisories, PKSA-3vmw-783p-b41f and
  PKSA-qbjw-g7cw-56zd, both cleared by 8.7.0.
- `mongodb/mongodb` 2.5.2 requires only `php: ^8.1`, and `ext-mongodb` is at
  2.5.10. The entire 1.x hold is `alcaeus/mongo-php-adapter` 1.2.5, unreleased
  since 2023-11-29, which pins `^1.0.1` and `^1.2.0`. Both of flat's shims
  exist only to patch that adapter, so retiring it retires both; it is also a
  rewrite of `src/flat/db/driver/mongo.php` and needs the maintainer and its
  own evidence note first.
- `aws/aws-sdk-php` 3.401.5 is genuinely current for PHP 8.1: 3.413.2 requires
  PHP >= 8.2.

Corrected two claims that the Authorize.Net port had made false. The handoff
said all runtime packages match a fresh newest-compatible resolution, which
Guzzle contradicts. [notes/ENVIRONMENT.md](notes/ENVIRONMENT.md) explained
`doctrine/annotations` as an undeclared dependency of the payment SDK, proven
by an offline probe; that probe ran against SDK 1.9.9, which serialized through
jms/serializer. SDK 2.0.4 declares only php, ext-curl and ext-json, the port
dropped jms/serializer from the lock, and the only SDK file that mentions
annotations never reaches them in code. The note now carries a dated correction
rather than a rewrite, and the requirement stands until a rebuild says
otherwise. That evidence is what Q75 was missing.

Rewrote [active/SESSION-HANDOFF.md](active/SESSION-HANDOFF.md) as the status
index a fresh agent can start from: the branch and push rule, `master` at
d6172fe, the three threads beyond the version step with a file each, Q79 marked
as a real-money release blocker, the pending AGENTS.md exception ratifications
including the two Authorize.Net entries removed in MOD-412, and the open review
findings. Its heading changed from "Release and consumer checks" to "Session
handoff"; every link to it is labelled "handoff" or "work list", so no link
text changed. Updated the assertion-count variance record, which still cited
1,791 tests, to both ranges: 8,564 to 8,601 over six runs of 1,791 tests before
the port and 10,262 to 10,277 over four runs of 1,816 tests after it.

`docker/bin/check-docs` reports no problems.

Full suite on the merged tree: OK (1816 tests, 10265 assertions), exit 0.

## MOD-414 — Double-check the handoff: regenerate the API snapshot and re-measure coverage (2026-12-14)

MOD-413's handoff was checked for anything left out of the repository and only
in a session's chat. Five things were. Documentation and generated records
only; no source, test or dependency changes.

**The API snapshot was stale.** `notes/API-PHP81.json` still held
`flat\cloud\authorize\AuthorizeNetCIM`, a class MOD-410 deleted, and the old SDK
parents of nine entries, while the phase README and the handoff both point to it
as the record of the result. Re-dumped with
`php tests/tools/apidump.php dump src --autoload=...` in the test image, writing
to a temporary file first: 602 entries become 601, with one removed, nine
changed and none added, and the delta matches the consumer ledger exactly.
`notes/API-COMPARISON.md` records the delta in a dated section, names the
entries whose inherited surface changed without their own declarations changing,
and carries the reproduction command.

**Coverage was last measured before the port.** The README quoted 1,141/1,146
methods and 99.94% lines. Re-measured with `docker/bin/test all --coverage`:
classes 329/335, methods 1,152/1,161, lines 9,087/9,100, suite OK (1816 tests,
10293 assertions). The five empty legacy definitions are still the only methods
with no hits at all, but the port brought twelve uncovered statements on error
and edge branches of three files, now listed by line in
`notes/TEST-COVERAGE.md`. One of them is `_map_Object`'s `case 'customer'`,
which is evidence for Q80 rather than a gap to close before it is answered;
KNOWN-DEFECTS.md records that against the question.

**Why a mock exists for code that was declared dead** had been answered in chat
and nowhere else. `notes/AUTHORIZE-SDK.md` now records it: every commit from
MOD-250 to MOD-270 lands on 2026-11-23, so MOD-253 deprecated the wrappers and
MOD-255 to MOD-270 built the sandbox suite, the WireMock stand-in, four
real-sandbox runs and five bug fixes the same day, with nothing in the record
noting the contradiction. It also records what that work produced — five real
bugs in flat's own wrappers, three findings no mock would have given, and the
suite that made the 2.0.4 port checkable.

**Two notes still described the world before the port.**
`notes/AUTHORIZE-SDK.md` said the two approved exceptions "go when the wrappers
go"; they are already gone. `notes/DEPENDENCY-ALERTS.md` said the locked graphs
contain no advisories, and explained `doctrine/annotations` as a dependency of
the retained SDK. Both carry dated corrections rather than rewrites, and the
security note now holds the two open Guzzle advisories where a reader of that
note will find them.

**`DEFERRED-V2.md` items 1, 3 and 4 have never been re-read against the code.**
Item 2's premise was false, so the file now says so at the top: none of the
other three is known to be wrong, only unchecked.

Also fixed seven Markdown headings that had no blank line before them, in
CHANGELOG.md, active/CONSUMER-IMPACT.md and active/KNOWN-DEFECTS.md, so they
render as headings. No wording changed. Updated the phase README's figures and
its stale pointer for regenerating the inventory, and the plan README's php-8.1
status line.

`docker/bin/check-docs` reports no problems.

## MOD-415 — Refresh Guzzle and its PSR-7 dependency (2026-12-14)

The runtime lock held Guzzle 8.6.0. The tools lock never included it.
Reproduced both advisories with docker/bin/check-resolution, then updated
Guzzle to 8.7.0 with PSR-7 3.6.1, the minimum that release requires.
No new constraint or exception is needed. Fresh consumer and runtime
resolution and both locked audits pass. Doctrine annotations still reports
as abandoned. The full suite passed 1,816 tests and 10,292 assertions.

## MOD-416 — Refresh the AMQP client (2026-12-14)

Composer now resolves php-amqplib 3.8.0 on PHP 8.1. The test runtime
lock moves from 3.7.5 to 3.8.0 with no other package changes. All 1,816
tests passed with 10,268 assertions, including the broker integration.

## MOD-417 — Refresh the mbstring polyfill (2026-12-14)

Update symfony/polyfill-mbstring from 1.43.3 to 1.44.1 in the runtime
lock. No other dependency changed. All 1,816 tests and 10,260 assertions
passed. Fresh dependency resolution found no possible updates in the
tools lock. CodeCoverage 10 requires theseer/tokenizer ^1.2.3, which
excludes the newer 2.x line.

## MOD-418 — Make MongoDB, RabbitMQ and Yasumi opt-in (2026-12-14)

The maintainer chose Composer suggestions and a core install without MongoDB.
See [installation and checks](notes/OPTIONAL-INTEGRATIONS.md) and the
[consumer changes](active/CONSUMER-IMPACT.md). The two existing MongoDB
patches now conditionally declare their types with Composer files autoloading.
This avoids the optimized loader's duplicate ReadPreference mapping.
Removed the abandoned annotations dependency after testing SDK 2.0.4.

All 1,817 tests and 10,297 assertions passed. Coverage measured 9,099/9,112
lines. Both locked and both fresh audits passed. The resolution check now
models a consumer without MongoDB or sockets. No public class was renamed.

Correction to MOD-408. The first Composer file dates to 2016 (d04cb42)
and the SDK constraint to 2017 (2927e9f). The 2026 modernization retained it.
The handoff also records the Q79 offline routing probe and custom CA caveat.

## MOD-419 — Independently verify MOD-418 and ask who answered Q75 (2026-12-14)

MOD-415 to MOD-418 arrived on php-8.1 from another session while this one was
preparing the same Guzzle upgrade. That work was reviewed here rather than
repeated: its lock change was byte-identical to the one prepared here, so the
duplicate commit was dropped and nothing of it is carried.

Verified on the merged tree, independently of MOD-418's own checks, on
PHP 8.1.34:

- A fresh consumer resolving `katmore/flat` installs nine packages, with no
  MongoDB, RabbitMQ, Yasumi or annotations package among them.
- That consumer bootstraps with `error_reporting=E_ALL` and an error handler
  that exits on any diagnostic. Neither shim declares anything, flat's own
  classes load, and the RabbitMQ guard reports its install command.
- With `alcaeus/mongo-php-adapter` and `mongodb/mongodb` installed, both shims
  are the declarations that win: reflection reports `shim/MongoId.php` and
  `shim/alcaeus/mongo-php-adapter/Helper/ReadPreference.php`, `MongoId` has
  `__serialize`, and a serialization round trip is clean with no deprecation.
- Both configurations hold under `composer dump-autoload
  --classmap-authoritative`, which is the case the PSR-4 mapping broke.
- Full suite OK (1817 tests, 10279 assertions); all four `check-resolution`
  checks pass with no abandoned package; `check-docs` reports no problems.

So the mechanism is sound. What is recorded as Q82 is the provenance. MOD-418
marks Q75 "answered" and removed its question text and recommendation without
recording an answer, a date or a decider; the decision taken is the opposite of
the recommendation that stood (`suggest` where it said `require`), and it
reaches past the question to `mongodb/mongodb`, `alcaeus/mongo-php-adapter` and
`ext-mongodb`. An application that installs flat and uses the Mongo driver now
gets a `LogicException` until it requires those itself, which is the kind of
change DEFERRED-V2.md reserves for a `v2.X` release and which that file says
only the maintainer moves into one. The same change edited the AGENTS.md
"Approved exceptions" entry for the ReadPreference shim, a list that section
reserves to the maintainer.

Q82 asks the maintainer to ratify or narrow it, with a recommendation either
way. Nothing was reverted here: the work is sound and the phase targets
v2.81.0, a major, so the substance is in scope for this release.

## MOD-420 — Record the maintainer's answers to Q73, Q74, Q76, Q77 and Q79 (2026-12-14)

The maintainer answered five questions and asked one back. No behaviour change;
one comment added to `shim/MongoId.php`, the rest documentation.

**Q73, answered: preserving what upstream already does is fine, and the docblock
must say so.** `shim/MongoId.php` now states it twice. The header's quirk
section becomes the standing rule for the whole file — fidelity to
`alcaeus/mongo-php-adapter` 1.2.5 comes first, the two listed divergences are
the only licensed ones, and an upstream quirk is not to be "fixed" here. A
second, flat-marked comment sits directly above `__set_state()`, so a reader who
sees only the method does not mistake its unfulfilled `@return` for a flat
defect. Upstream's own docblock is left byte-identical; the note is a separate
comment beneath it, and the header's "exactly two things" claim now says so.
The MOD-396 test stands as written.

**Q74, answered: go ahead, and a new major is fine.** Recorded with the
maintainer's words. One consequence is flagged rather than acted on: the phase
targets v2.81.0 and the answer names v3.81.0, so no step assumes a number and
the target is left as it is until the maintainer says which.

**Q76, answered: require `erusev/parsedown-extra`.** **Q77, answered: delete
JShrink.** Both recorded against their recommendations, and
[active/VENDOR-WORK.md](active/VENDOR-WORK.md) now reads as a cleared plan
rather than a list of pending decisions.

**Q79, answered: `_get_end_point()` is the one endpoint source**, and a
contradictory legacy setting is refused before a request is sent rather than
silently losing to it. Not implemented yet, so it remains the release blocker.

**Q78: the maintainer asked whether `dateQuery` was in the public API and
whether the known consumer used it. Measured, and the answer to both is no.**

- flat-webapp's `php-8.1` branch names no `flat\vendor\*` class at all: no
  `dateQuery`, no Parsedown, no `forceutf8`, no JShrink, not even
  `flat\core\md`. It names `flat\api\*`, `flat\asset*`,
  `flat\core\{config,controller,debug,html\encode,resolver,routable}`,
  `flat\data*`, `flat\input*`, `flat\route*`, `flat\event` and
  `flat\deploy\api\interface_handler`.
- `tests/tools/apidump.php` skips any path containing `/vendor/`, so the whole
  `flat\vendor` namespace is absent from the snapshot: 0 of its 601 entries. The
  classes are public all the same, so a rename is consumer-visible while the API
  comparison would report no change. Whether the dump should cover
  `src/flat/vendor` is a separate question, noted but not opened.

Both measurements bound the risk of every rename in the vendor plan, so they are
recorded under Q74 as well as Q78. Q78's own decision, the new name, is still
the maintainer's.

Q75/Q82 is untouched: the maintainer has not answered it, and silence is not
ratification.

## MOD-421 — Delete JShrink; find that two other copies carry fixes (2026-12-15)

Q77, answered: delete JShrink. Removed `src/flat/vendor/tedious/JShrink/minifier.php`
(`flat\vendor\tedious\JShrink\minifier`), `tests/Unit/Vendor/JsMinifierTest.php`
and `tests/tools/minifier-cases.php`, as the answer named. Also removed, because
they only ever checked the minifier: `docker/bin/test-javascript` and
`tests/tools/minifier-check.js`. Nothing in `src` called the class, so no
framework behaviour changes. The suite goes from 1,817 tests to 1,739 (the 78
minifier tests) and passes with 10,192 assertions on a fresh image build. The
JavaScript check is retired with its subject.

**The next two steps are held, because the premise failed.** The plan said the
erusev and forceutf8 copies could be swapped for the Composer packages. Before
swapping, each copy was compared with the installed upstream release
(Parsedown Extra 0.9.0 with Parsedown 1.8.0, and forceutf8 2.0.4). Both copies
carry fixes upstream does not have. A trial swap of the erusev step (reverted,
not committed) failed six tests, five of them in `DomTest` and `MarkdownTest`.

- Parsedown 1.8.0: `elementApplyRecursiveDepthFirst()` calls the plural method
  on a single element and raises a TypeError. Fixed in the copy.
- Parsedown Extra 0.9.0: `processTag()` calls `libxml_use_internal_errors(true)`
  and never restores it, which leaks the caller's libxml state and hides
  HTML warnings from PHP (KD-90). Removed in the copy.
- forceutf8 2.0.4: `chr(ord($c1) / 64)` passes a float with a fraction to an
  integer parameter, a PHP 8.1 deprecation (five places). The copy uses
  `intdiv()`.

Swapping would bring back a TypeError, a libxml state leak and PHP 8.1
deprecations, so none was made. Q83 in [KNOWN-DEFECTS.md](active/KNOWN-DEFECTS.md)
asks how to proceed, with a recommendation. Q78 (`dateQuery`) is unchanged.

Path map (deleted, not moved): src/flat/vendor/tedious/JShrink/minifier.php,
tests/Unit/Vendor/JsMinifierTest.php, tests/tools/minifier-cases.php,
tests/tools/minifier-check.js and docker/bin/test-javascript. Live notes that
named them as backticked paths now print them plain so `docker/bin/check-docs`
passes; the recorded wording is otherwise unchanged. TESTING.md no longer
describes the JavaScript check; the Node row left the environment note, since
nothing pins that image now.

# Remaining decisions and checks

The runtime review findings KD-134 through KD-145 and the additional XML
metadata defect KD-146 are resolved. Completed evidence is in the
[review](../history/ADVERSARIAL-REVIEW.md),
[resolved work list](../history/KNOWN-DEFECTS.md) and
[XML record](../history/XML-METADATA.md).

## KD-147 — Shadowed parent-private positional slot (category A, fixed)

A child that redeclares a name a parent holds as private sent a positional
argument to the ignored parent slot, so a later field kept its default.
Fixed in MOD-395; PHP 8.0's placement (last) is restored. Regression:
`MapperTest::testPositionalMappingPlacesShadowedParentPrivateSlotLast`.
Review finding F1 in [the second review](ADVERSARIAL-REVIEW-2.md).

## Release scope — Q72, answered

**Answered by the maintainer on 2026-12-14: ported, not retired.** The ten files
coupled to the SDK's legacy classes are reimplemented on `net\authorize\api`
(MOD-409 for ARB, MOD-410 for CIM) and flat requires SDK 2.0.4. The other 35
files keep their names and their behaviour, and the blanket `@deprecated since
v1.73.1` notice is withdrawn from all of them. What consumers must change is in
[CONSUMER-IMPACT.md](CONSUMER-IMPACT.md). Q79 is the one part of it still open,
and it has to be settled before release.

The question had been whether Authorize.Net retirement belonged in v2.81.0 or a
later major.

The SDK history and the ten direct integration points are documented in
[AUTHORIZE-SDK.md](../notes/AUTHORIZE-SDK.md).

## Vendored MongoId fidelity — Q73, answered

`MongoId::__set_state()` in `shim/MongoId.php` has an empty body, so it
returns NULL, while its docblock promises "a new id with the value
000000000000000000000000". MOD-396 added a test that asserts the current
NULL result and is named for it.

This is not a defect introduced by flat. `alcaeus/mongo-php-adapter` 1.2.5
carries the identical empty body and the identical docblock, which the
adapter in turn inherited from the PECL extension's documentation. The copy
in `shim/MongoId.php` is deliberately minimal and tracks upstream.

Answered by the maintainer on 2026-12-14: preserving what upstream already does
is fine, and the docblock must say so. MOD-420 states it twice in
`shim/MongoId.php` — once in the header, as the standing rule for the whole
file, and once as a flat-marked comment above `__set_state()` itself, so nobody
reading only the method mistakes the unfulfilled `@return` for a flat defect.
The MOD-396 test stands as written. If flat ever needs the documented PECL
behaviour it is a defect with its own entry, not an edit to this copy.

## The src/flat/vendor folder — Q74, answered

`src/flat/vendor` holds four different kinds of thing under one name: a patched
copy of a required dependency (alcaeus), flat's own code filed as a third
party's (`dateQuery`), two cleanly re-namespaced library copies (forceutf8,
JShrink), and one library wrapped in four loader shims that break the class
rules (erusev). Every one of those libraries was available on Packagist years
before it was copied in. The full audit, with evidence, is
[VENDOR-AUDIT.md](../notes/VENDOR-AUDIT.md).

The part that touches no flat class name is done: MOD-403 moved the alcaeus
override to `shim/` with its license, and MOD-404 dropped upstream's
`composer.json`, `phpunit.xml.dist` and `README.md` from the erusev copies and
moved the old plan note out of `src/`. Narrowing `CodingRulesTest`'s vendor
exemption cannot follow yet: it turns the suite red while the erusev wrappers
and JShrink are still there, so it is the last step.

The rest retires public class names (`flat\vendor\erusev\*`,
`flat\vendor\neitanod\*`, `flat\vendor\tedious\*`) and so needs the
owner's decision and a major version. The plan, the order of work and the names
each step retires are in [VENDOR-WORK.md](VENDOR-WORK.md).

**Answered by the maintainer on 2026-12-14: go ahead, and a new major is fine
("so what if it's a new 3.81 version I am fine with that").** The debt is old
and the maintainer has wanted it gone since the php-7.2 phase. Two measurements
taken for Q78 apply to all of it and make the risk smaller than this entry
assumed: the one known consumer uses none of these names, and the phase's public
API record has never tracked them at all. Both are recorded under Q78 below.

One consequence to confirm, because it changes a number recorded across the
phase: the phase currently targets **v2.81.0**, and the maintainer's answer
names **v3.81.0**. Nothing here assumes which; the target is left as it is until
the maintainer says, and whichever release carries these renames carries them
as its own major.

## Optional integrations — Q75, answered

RabbitMQ, Yasumi and MongoDB are optional through Composer suggestions.
The [integration checks](../notes/OPTIONAL-INTEGRATIONS.md) cover a clean
consumer, both MongoDB paths and removal of the unused annotations package.

## Markdown parser — Q76, answered

`flat\core\md\convert` reaches Parsedown Extra through four flat-authored
wrapper files. The copies are Parsedown 1.8.0 and Parsedown Extra 0.9.0, both
brought up by hand after a frozen 1.5.0 shipped an XSS that
`tests/Unit/Vendor/MarkdownTest.php` still records.

Question: require `erusev/parsedown-extra` from Composer, or move to a
maintained parser? Recommendation: require the package. It is the smaller change
and keeps safe mode, which is Parsedown's own feature and which
`flat\core\md\convert` relies on. Upstream is quiet, so a later move stays on
the table; doing both at once mixes a packaging fix with a behaviour change.

Answered by the maintainer on 2026-12-14: agreed, require the package.

## JShrink — Q77, answered

Nothing in flat's `src` calls it; the class that did, `flat\deploy\minify`, is
gone. Its only exercise is tests/Unit/Vendor/JsMinifierTest.php and
tests/tools/minifier-cases.php. The folder also misspells the author: the
package is `tedivm/jshrink`, and `tedious/jshrink` does not exist.

Question: delete it, or require `tedivm/jshrink` and keep a flat entry point?
Recommendation: delete it. flat does not use it, and a consumer who wants a JS
minifier can require one directly.

Answered by the maintainer on 2026-12-14: agreed, delete it.

## dateQuery's name and home — Q78

`src/flat/vendor/azuyalabs/yasumi/dateQuery.php` is not vendored code at all. It
is flat's own class, filed under a third party's folder, named in camel case
against flat's own rule.

Question: what is its new name and home under `src/flat/core`? Recommendation:
`flat\core\date\holiday_query`, which says what it does and follows flat's
lowercase-and-underscores rule. Yasumi is optional under Q75.

Asked by the maintainer on 2026-12-14: was it in the public API, and did the
known consumer use it? Measured the same day, and the answer to both is no.

- **The known consumer does not use it.** flat-webapp's `php-8.1` branch names
  no `flat\vendor\*` class at all: no `dateQuery`, no Parsedown, no
  `forceutf8`, no JShrink, and not even `flat\core\md`. What it does name is
  `flat\api\*`, `flat\asset*`, `flat\core\{config,controller,debug,html\encode,resolver,routable}`,
  `flat\data*`, `flat\input*`, `flat\route*`, `flat\event` and
  `flat\deploy\api\interface_handler`.
- **The public API record has never tracked it.** `tests/tools/apidump.php`
  skips any path containing `/vendor/`, so the whole `flat\vendor` namespace is
  absent from [the snapshot](../notes/API-PHP81.json): 0 of its 601 entries. The
  classes are public all the same — a consumer can autoload and call them — so
  renaming one is a real consumer-visible change that the API comparison would
  report as no change at all. Worth knowing when the renames land, and worth
  deciding separately whether the dump should cover `src/flat/vendor`.

The name itself is still the maintainer's to settle.

## Payment endpoint selection — Q79, answered

The legacy ARB and CIM clients were in Authorize.Net's sandbox unless the application's
`_prepare_AuthorizeNetRequest()` hook called `setSandbox(false)` or the constant
`AUTHORIZENET_SANDBOX` was defined false; neither read `_get_end_point()`, which
the wrapper has to implement for the modern API. The ported client takes its
endpoint from `_get_end_point()` and has no `setSandbox()`.

An offline probe confirmed that both paths can select production even
when the old constant says sandbox. The inverse is possible too.
Recommendation: use one endpoint source and reject contradictory legacy
configuration before making a request. Check old hooks during migration.

Answered by the maintainer on 2026-12-14: agreed. `_get_end_point()` is the one
source, and a contradictory legacy setting is refused before a request is sent
rather than silently losing to it. Not yet implemented; it is the release
blocker until it is.

## The customer field of subscription create() — Q80

`subscription::create()` accepts `customer` in the list of value objects it maps
(`customer`, `order`, `billTo`, `shipTo`), but no class
`flat\cloud\authorize\subscription\customer` exists. A `customer` array has
always raised "Class not found", and a `customer` object has always raised
`bad_param`, so the field has never worked. The port keeps that behavior and maps
to the SDK's `CustomerType` only in code that cannot yet be reached.

Question: is `customer` meant to exist? Recommendation: remove it from the list
(it then fails as an unknown param, or is ignored as other unknown keys are), or
add `subscription\customer` with `id`, `email`, `phoneNumber` and `faxNumber`
if a consumer needs it. Not decided here.

Measured on 2026-12-14: `_map_Object`'s `case 'customer'` is one of the few
branches the suite does not reach, which is what "has never worked" looks like
from the coverage side. See [the coverage note](../notes/TEST-COVERAGE.md).

## Transaction response subcode — Q81

The legacy direct response of a customer transaction had a "response subcode" field, and
`customer\transaction\response\failure::$response_subcode` exposed it. The current API's
`TransactionResponseType` has no such field, so flat now leaves it null rather than invent a value.

Question: drop the property, keep it null, or parse the `directResponse` string that the reply may still carry?
Recommendation: keep it null and document it; the subcode was never used for a decision, and the other failure
fields (`reason`, `reason_code`) have exact equivalents.

## Who answered Q75 — Q82

MOD-418 records Q75 as "answered" and removed the question text and its
recommendation. No answer, date or decider is recorded for it, and the decision
taken is the opposite of the recommendation that stood: Q75 recommended
`require` for `php-amqplib/php-amqplib` and `azuyalabs/yasumi`, and MOD-418 put
them in `suggest`. It also went beyond the question, which asked only about
those two packages and the annotations requirement: `mongodb/mongodb`,
`alcaeus/mongo-php-adapter` and `ext-mongodb` left `require` as well. Every
other answered question in this phase names who answered and when (Q72, Q50,
KD-106). Q75 does not.

What this changes for a consumer: an application that today installs flat and
uses `flat\db\driver\mongo` gets no MongoDB packages and a `LogicException`
until it requires them itself. The consumer ledger says so. That is the kind of
change `../../DEFERRED-V2.md` reserves for a `v2.X` release, and the phase does
target v2.81.0, so it is in scope for this release — but that file also says
only the maintainer moves an item into one.

The same change edited the AGENTS.md "Approved exceptions" entry for
`shim/alcaeus/mongo-php-adapter/Helper/ReadPreference.php` to describe the new
loading mechanism. That section says the list is the maintainer's alone and
that the entries are to be left as they are.

Verified independently on 2026-12-14, so the work itself is not in question:
a clean consumer installs nine packages and bootstraps with every diagnostic
made fatal under `E_ALL`, declaring neither patch; with the adapter installed
both patches are the declarations that win and a `MongoId` survives a
serialization round trip with no deprecation; and both hold under
`--classmap-authoritative`. The suite is OK (1817 tests, 10279 assertions) and
all four resolution checks pass with no abandoned package left.

Question: does the maintainer ratify MOD-418's packaging decision, and with it
the AGENTS.md edit? Recommendation: ratify, and record it on Q75 with a date
the way Q72 is recorded, restoring the question and the recommendation it
overturned so the reversal stays visible. The alternative, if the maintainer
wants the `v1.X` drop-in guarantee kept until they decide, is to return
`mongodb/mongodb`, `alcaeus/mongo-php-adapter` and `ext-mongodb` to `require`
and keep the rest: the guards, the shim loading fix and the annotations
removal break nothing on their own.

## Vendored copies carry fixes upstream lacks — Q83

Q76 and the plan assumed the erusev and forceutf8 copies could be replaced by
the Composer packages. MOD-421 compared each copy with the installed upstream
release and found that both carry flat's own fixes:

- **Parsedown 1.8.0** raises a TypeError in `elementApplyRecursiveDepthFirst()`
  for an element with a single child (it calls the plural method). The copy
  calls the singular one.
- **Parsedown Extra 0.9.0** calls `libxml_use_internal_errors(true)` in
  `processTag()` and never restores it. That leaks the caller's libxml mode
  and hides HTML warnings from PHP (KD-90). The copy omits the call.
- **forceutf8 2.0.4** passes `ord($c1) / 64`, a float with a fraction, to
  `chr()` in five places, a deprecation on PHP 8.1. The copy uses `intdiv()`.

Both packages are the newest releases (Parsedown Extra 0.9.0 is the newest
stable; forceutf8 2.0.4 is its only release). A trial swap of the erusev copy
failed six tests (a TypeError, a leaked libxml state that broke two `DomTest`
cases, and three `MarkdownTest` cases) and was reverted. Prime directive 2 rules
out hiding the deprecations. A subclass can carry the Parsedown fixes, since
both methods are `protected`. It cannot carry forceutf8's: the broken code is in
`toUTF8()`, which `fixUTF8()`, `encode()` and `utf8_decode()` call as
`self::toUTF8()`, so an override is never reached.

Question: how should the erusev and forceutf8 steps proceed?
Recommendation, per library:

1. **erusev:** require `erusev/parsedown-extra` as Q76 decided, and add one
   flat class that extends `\ParsedownExtra` and overrides the two methods (about
   50 lines, with upstream's MIT notice). `flat\core\md\convert` uses that
   class; `src/flat/vendor/erusev` is deleted. Behaviour is unchanged.
2. **forceutf8:** do not require the package. Move the patched file out of
   `vendor/` as flat's own class under a path-conforming name (for example
   `flat\core\util\utf8\encoding`), keep upstream's licence and a note of the
   2.0.4 base and the `intdiv()` fix, and have `flat\core\util\utf8` extend it.
   Upstream has had no release since 2.0.4, so a fix there cannot be waited for.

The alternative for either is to keep the patched copy where it is under the
class rules, which needs the rename and an approved-exceptions entry that only
the maintainer can add. Nothing was changed for this question. Q78
(`dateQuery`) is independent of it.

## Release and consumer verification

The [handoff](SESSION-HANDOFF.md) retains application/private-consumer
checks, the explicit real-sandbox check and the GitHub alert permission
limitation. The maintainer owns completion, tags/releases and master.

CodeCoverage 10 now counts five empty legacy methods omitted by the old
analyser. Their [measurement](../notes/TEST-COVERAGE.md) is recorded; all
previously measured methods retain hits.

The payment SDK port also left twelve statements uncovered, on error and edge
branches of three ported files. The coverage note lists them by line. Three are
worth tests whatever the maintainer decides; the fourth is Q80's evidence.

Next identifiers: KD-148 and Q83.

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

Asked on 2026-12-14: is 1.9.9 still supported on live servers? The gateway side
is not the risk. The legacy ARB and CIM classes post to the same production
endpoint as the modern API, and Authorize.Net's upgrade guide announces no
retirement for either API; the one dated cutoff is for hosted CIM forms, which
flat does not use. The risk is the SDK: 1.9.9 is eight years without a release,
and 2.0.0 deleted the classes all 45 legacy files extend, so bringing the SDK
current and retiring those files is one change, not two. Evidence, with the
endpoints and the file-list comparison, is in
[AUTHORIZE-SDK.md](../notes/AUTHORIZE-SDK.md).

## Vendored MongoId fidelity — Q73

`MongoId::__set_state()` in `shim/MongoId.php` has an empty body, so it
returns NULL, while its docblock promises "a new id with the value
000000000000000000000000". MOD-396 added a test that asserts the current
NULL result and is named for it.

This is not a defect introduced by flat. `alcaeus/mongo-php-adapter` 1.2.5
carries the identical empty body and the identical docblock, which the
adapter in turn inherited from the PECL extension's documentation. The copy
in `shim/MongoId.php` is deliberately minimal and tracks upstream.

Recommendation: leave it as it is. Implementing the docblock would make the
copy diverge from the upstream it exists to mirror, for a method flat does
not call, and the approved exception for this file limits it to removing the
serialization deprecation. If the maintainer would rather match the
documented PECL behaviour, it becomes a defect with its own entry and the
MOD-396 test is rewritten to assert the new result.

## The src/flat/vendor folder — Q74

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
owner's decision and a major version. The phase already targets v2.81.0, so
that window is open now. The plan, the order of work and the names each step
retires are in [VENDOR-WORK.md](VENDOR-WORK.md); the decisions it waits on are
Q75 to Q78 below.

## Undeclared dependencies — Q75

flat's `composer.json` does not require two packages its own source uses:

- `php-amqplib/php-amqplib`, used by `src/flat/db/driver/rabbitmq.php` and
  `src/flat/event/alert.php`.
- `azuyalabs/yasumi`, used by `src/flat/vendor/azuyalabs/yasumi/dateQuery.php`.

A consumer who installs flat and reaches either gets a fatal error. Both are
present in `tests/docker/runtime/composer.json`, which is why the suite never
caught it. In the other direction, `doctrine/annotations` is required and is
referenced by nothing in `src` or `tests`.

Question: does each of the two go in `require` or in `suggest`, and is the
annotations requirement dead? Recommendation: `require` for both, since the
driver and the alert path are flat's own code and fail without them, and drop
`doctrine/annotations` unless the maintainer knows a consumer that relies on
flat pulling it in. Adding a requirement is additive for consumers, so this can
land before the renames.

## Markdown parser — Q76

`flat\core\md\convert` reaches Parsedown Extra through four flat-authored
wrapper files. The copies are Parsedown 1.8.0 and Parsedown Extra 0.9.0, both
brought up by hand after a frozen 1.5.0 shipped an XSS that
`tests/Unit/Vendor/MarkdownTest.php` still records.

Question: require `erusev/parsedown-extra` from Composer, or move to a
maintained parser? Recommendation: require the package. It is the smaller change
and keeps safe mode, which is Parsedown's own feature and which
`flat\core\md\convert` relies on. Upstream is quiet, so a later move stays on
the table; doing both at once mixes a packaging fix with a behaviour change.

## JShrink — Q77

Nothing in flat's `src` calls it; the class that did, `flat\deploy\minify`, is
gone. Its only exercise is `tests/Unit/Vendor/JsMinifierTest.php` and
`tests/tools/minifier-cases.php`. The folder also misspells the author: the
package is `tedivm/jshrink`, and `tedious/jshrink` does not exist.

Question: delete it, or require `tedivm/jshrink` and keep a flat entry point?
Recommendation: delete it. flat does not use it, and a consumer who wants a JS
minifier can require one directly.

## dateQuery's name and home — Q78

`src/flat/vendor/azuyalabs/yasumi/dateQuery.php` is not vendored code at all. It
is flat's own class, filed under a third party's folder, named in camel case
against flat's own rule.

Question: what is its new name and home under `src/flat/core`? Recommendation:
`flat\core\date\holiday_query`, which says what it does and follows flat's
lowercase-and-underscores rule. Its dependency is Q75.

## Which endpoint a subscription goes to — Q79

The legacy ARB client was in Authorize.Net's sandbox unless the application's
`_prepare_AuthorizeNetRequest()` hook called `setSandbox(false)` or the constant
`AUTHORIZENET_SANDBOX` was defined false; it never read `_get_end_point()`, which
the wrapper has to implement for the modern API. The ported client takes its
endpoint from `_get_end_point()` and has no `setSandbox()`.

Question: is that the intended single source? A wrapper whose `_get_end_point()`
says sandbox but which went live through the hook or the constant would now go to
the sandbox without an error. Recommendation: yes, keep one source, and say so in
the release notes; flat cannot detect the old constant without reading a global
the new SDK ignores. If the maintainer prefers, flat can instead throw when
`AUTHORIZENET_SANDBOX` is defined and disagrees with `_get_end_point()`.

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

Next identifiers: KD-148 and Q82.

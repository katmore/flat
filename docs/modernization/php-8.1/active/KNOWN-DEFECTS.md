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

## Release scope — Q72

The owner is deciding whether Authorize.Net retirement belongs in v2.81.0
or a later major. Keep the wrappers until that answer arrives. SDK 1.9.9
is required by their legacy classes; 2.0.4 removes them.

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

Part of it can be done in this phase without touching any flat class name:
move the alcaeus override to `shim/`, drop upstream's `composer.json`,
`phpunit.xml.dist` and `README.md` from the erusev copies, settle where the old
plan file belongs, and narrow `CodingRulesTest`'s vendor exemption so
flat-authored files there are checked.

The rest retires public class names (`flat\vendor\erusev\*`,
`flat\vendor\neitanod\*`, `flat\vendor\tedious\*`) and so needs the
owner's decision and a major version. The phase already targets v2.81.0, so
that window is open now. Also to settle: `dateQuery` depends on
`azuyalabs/yasumi`, which flat does not require, so consumers calling it get a
fatal error; and nothing in flat's `src` calls JShrink any more.

## Release and consumer verification

The [handoff](SESSION-HANDOFF.md) retains application/private-consumer
checks, the explicit real-sandbox check and the GitHub alert permission
limitation. The maintainer owns completion, tags/releases and master.

CodeCoverage 10 now counts five empty legacy methods omitted by the old
analyser. Their [measurement](../notes/TEST-COVERAGE.md) is recorded; all
previously measured methods retain hits.

Next identifiers: KD-148 and Q75.

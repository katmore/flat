# Authorize.Net SDK: what is actually deprecated

Evidence for Q72, gathered 2026-12-14. The question was whether SDK 1.9.9 is
still supported on Authorize.Net's live servers. Two different things were being
asked about, and they have different answers: the gateway API flat talks to, and
the SDK classes flat talks to it with.

## flat's surface

flat has two Authorize.Net paths:

- The modern one, `src/flat/cloud/authorize.php`, on `net\authorize\api`.
- The legacy one, 45 files under `src/flat/cloud/authorize/`, every one of them
  built on the SDK's deprecated `AuthorizeNet*` classes through
  `src/flat/cloud/authorize/AuthorizeNetARB.php` and
  src/flat/cloud/authorize/AuthorizeNetCIM.php (deleted by MOD-410).

The legacy path covers ARB (subscriptions) and CIM (customer profiles) only.
flat uses no AIM, SIM, DPM, SOAP or hosted form.

## The API: nothing is being switched off under flat

The legacy classes and the modern API post to the same place. In SDK 1.9.9,
both `AuthorizeNetARB::LIVE_URL` and `AuthorizeNetCIM::LIVE_URL` are
`https://api2.authorize.net/xml/v1/request.api`. In SDK 2.0.4,
`ANetEnvironment::PRODUCTION` is `https://api2.authorize.net` and the modern
controllers post to the same path. Sandbox is `apitest.authorize.net` in both.
Same host, same API, different client code.

Authorize.Net's upgrade guide lists AIM, the SOAP API, SIM and DPM as
"Deprecated", and hosted CIM forms, HTTP GET and WebLink as "End of life", both
defined there as "The API is now obsolete and in the process of being phased
out". ARB, CIM as a whole and Transaction Reporting are not listed at all. The
only dated cutoff on the page is for hosted CIM form URLs, which have returned
HTTP 410 since 20 September 2018; flat does not use hosted forms. For AIM, SOAP
and ARB the page gives no cutoff date, and of AIM XML it says the requests "can
continue to be used as is".

The guide's other phase-out, the MD5 `transHash` element, does not reach flat:
nothing in `src` or `tests` reads it.

## The SDK: 1.x is not maintained, and 2.x deleted what flat needs

On Packagist, `authorizenet/authorizenet` has 32 releases and is not marked
abandoned. 1.9.9 is the last of the 1.x line, released 5 December 2018. 2.0.0
followed on 14 January 2019 and the current release is 2.0.4, of 18 September
2024. The SDK's own README says that "Since August 2018 ... AIM, ARB, CIM,
Transaction Reporting, and SIM classes have been deprecated in favor of
net\authorize\api", and gives its requirements as PHP 5.6 to 8.x.

The decisive fact for flat is what 2.0.0 removed. Comparing the published file
lists of tags 1.9.9 and 2.0.4: 1.9.9 ships `lib/deprecated/` with twelve
`AuthorizeNet*` classes, and 2.0.4 ships none. Its `lib/` holds `net` and `ssl`
where 1.9.9 held `deprecated`, `net` and `ssl`.

## What that means for Q72

- The gateway is not the risk. No announced retirement touches the two APIs
  flat uses, and the legacy classes reach the current endpoint.
- The risk is the SDK. 1.9.9 has had no release in eight years, so no fix for a
  future PHP version will come from it.
- `composer.json`'s `"authorizenet/authorizenet": "^1.9"` is load-bearing, not
  caution. Moving to 2.0.4 deletes the classes all 45 legacy files extend, so
  the SDK upgrade and the retirement of those files are one change, in one
  release, not two steps.

This narrows Q72 rather than answering it: the maintainer still decides whether
the legacy path is retired, but it cannot be kept *and* the SDK brought current.

`docs/modernization/DEFERRED-V2.md` says the wrappers are 48 files, a count from
v1.73.1. There are 45 today, plus the modern `src/flat/cloud/authorize.php`.

## Where the deprecation notices are handled

Under SDK 1.9.9, loading a legacy class raised `E_USER_DEPRECATED` from the
SDK's own `lib/deprecated/` files. Two approved exceptions discarded exactly
that notice and nothing else: tests/Support/LegacyAuthorizeSdk.php and
`tests/tools/apidump.php`.

Resolved (2026-12-14): SDK 2.0.4 deletes `lib/deprecated/`, and MOD-409 and
MOD-410 ported the wrappers off it, so there is no notice and nothing to
discard. MOD-412 deleted the helper and the handler, and both entries are
struck from AGENTS.md "Approved exceptions" pending the maintainer's
confirmation. `tests/Unit/Tools/ApiDumpTest.php` now proves a notice from that
same path makes a class unloadable like any other.

## What "retired" would actually remove

Measured 2026-12-14, because "remove the wrappers (48 files)" in
[../../DEFERRED-V2.md](../../DEFERRED-V2.md) reads as though all of
`src/flat/cloud/authorize/` is SDK wrapper code. It is not.

The folder is 45 files and 3,581 lines. Only ten of them touch the SDK:

- Seven thin adapters, 42 to 68 lines each, most of that the licence header.
  `src/flat/cloud/authorize/AuthorizeNetARB.php` and
  src/flat/cloud/authorize/AuthorizeNetCIM.php (deleted by MOD-410) add an error-handling hook and
  a refId reset. The five `*_Subscription`, `*_Customer` and
  `AuthorizeNetTransaction` classes are property-copying constructors that
  translate flat's own value objects into SDK request objects.
- Three that build requests inline:
  `src/flat/cloud/authorize/customer.php` (590 lines),
  `src/flat/cloud/authorize/subscription.php` (515) and
  `src/flat/cloud/authorize/customer/transaction/response.php` (123).

The other 35 name `AuthorizeNet` only in the blanket `@deprecated since
v1.73.1` docblock stamped on the whole folder. They are flat's own value
objects and exceptions, with no SDK coupling at all.

So the recorded plan would delete ARB subscription management and CIM customer
profile management from flat, and take 35 uncoupled classes with them. The
modern `src/flat/cloud/authorize.php` does not replace them: it is 160 lines on
`net\authorize\api` and lists customer profile IDs.

## How the 1.9.9 requirement arose

flat had no `composer.json` at all until 2026-11-15, in the php-7.2 phase. The
manifest was written then from what the existing code already loaded, and the
wrappers date from 2012 to 2017, so `"authorizenet/authorizenet": "^1.9"` was a
transcription of the status quo rather than a choice of 1.x over 2.x. It has
never been changed.

The php-7.3 dependency sweep caught the conflict (MOD-252): everything was
brought to the newest release that phase allowed except this package, because
2.0.4 removes the classes flat's public API exposes, and the phase's
`ENVIRONMENT.md` records it as held, with that reason. The maintainer answered
on 2026-11-23 (MOD-253): not ported, deprecated now, removed in v2.X, and all
48 class declarations of the time took `@deprecated since v1.73.1`, with
`AuthorizeDeprecationTest` to fail if one loses its tag. That count was right
when written; five files have gone and two arrived since, leaving 45.

So the hold was recorded and decided, not overlooked. What was never measured is
the premise under it, that the folder is wrapper code throughout.

The same late manifest explains the gap in Q75: it was written from what the
code loaded in the test environment, and `php-amqplib/php-amqplib` and
`azuyalabs/yasumi` never entered it, though `src` has used them since 2019 or
earlier.

## Why a mock exists for code that was declared dead

The maintainer asked this on 2026-12-14, and it is a fair question: why was a
50-stub local gateway built for wrappers that had just been marked for removal?

The dates answer it. Every commit from MOD-250 to MOD-270 lands on 2026-11-23.
MOD-253 is the one that deprecated the wrappers and set their removal for v2.X.
MOD-255 to MOD-270 are the same day: the optional sandbox suite, the
documentation-based WireMock stand-in, the services-category wiring, four
real-sandbox runs, and five bug fixes — KD-98, KD-99, KD-101, KD-102 and
KD-105. So the code was declared doomed and then given sixteen further change-log
entries of test and fix work within hours, with nothing in the record noting the
contradiction or revisiting the decision in light of it.

What that work did produce, which should not be lost in the complaint:

- Five real bugs found and fixed in flat's own wrappers, not in the SDK.
- Real-sandbox validation of all ten operations, which found three things no
  mock would have: a ZIP 46282 decline, the subscription-list lag behind
  `createSubscription`, and E00041 on an empty profile.
- MOD-269 and MOD-270, which caught that Authorize.Net had withdrawn Capture
  Only at the processor.

And because Q72 was answered the other way on 2026-12-14, the suite and the mock
were not wasted: they are what made the port to 2.0.4 checkable. The stubs were
converted from `matchesXPath` to `matchesJsonPath` rather than rewritten.

The lesson worth carrying: a decision to retire code is a premise like any other,
and work that contradicts it is evidence the premise should be re-read. Neither
MOD-252's held-dependency note nor MOD-253's answer was wrong on its own facts;
what was missing was anyone measuring the premise underneath, which is the same
failure recorded at the end of the previous section.

## Three options for Q72

- Delete, as recorded on 2026-11-23. flat stops offering subscriptions and
  customer profiles; consumers rewrite against the SDK themselves. Cheapest for
  flat, most expensive for consumers. Nothing breaks on a live server now; it
  breaks when a consumer takes the new major.
- Reimplement the ten on `net\authorize\api` and keep the other 35. flat's
  public API survives and the SDK comes current. The work is the roughly 1,100
  lines of request and response construction in `customer.php` and
  `subscription.php`, plus seven adapters replaced. One named break: those seven
  classes inherit from SDK parents today, so a consumer calling an inherited
  method rather than flat's own loses it.
- Stay on 1.9.9. No work, works today, and the SDK has had no release since
  December 2018, so no fix for a future PHP version will come from it. The
  `E_USER_DEPRECATED` notice consumers already see on every use stays, and so do
  its two approved exceptions.

Recommendation: the second. flat's Authorize.Net support is mostly flat's own
code sitting on ten thin SDK touchpoints, and the earlier recommendation to
delete the folder confused the folder with the coupling.

**Chosen by the maintainer on 2026-12-14: the second.** MOD-409 ported ARB and
MOD-410 ported CIM; flat requires SDK 2.0.4 and the 35 uncoupled files kept
their names and behaviour. One consequence was not foreseen here: 2.0.0 also
changed the wire format from XML to JSON, so every mock stub had to be
converted. The open question from the port is Q79, which endpoint a subscription
goes to, and it carries a real-money risk.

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
  `src/flat/cloud/authorize/AuthorizeNetCIM.php`.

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

Loading a legacy class raises `E_USER_DEPRECATED` from the SDK's own
`lib/deprecated/` files. Two approved exceptions discard exactly that notice and
nothing else: `tests/Support/LegacyAuthorizeSdk.php` and
`tests/tools/apidump.php`. Both go when the wrappers go. See AGENTS.md,
"Approved exceptions".

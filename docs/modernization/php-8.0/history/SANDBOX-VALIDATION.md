> Archived: completed Authorize.Net sandbox verification at e4fdad9 on
> 2026-11-29. Current status: [phase overview](../README.md).

# Authorize.Net sandbox validation

The repository's PHP 8.0.30 Docker runner contacted Authorize.Net's real
sandbox using owner-provided sandbox credentials. No local payment mock was
used for these runs.

## Results

- Authentication preflight: all 3 tests pass.
- Full sandbox suite: all 13 tests pass, including the authentication tests.
- No errors, failures or skips. Profile/subscription teardown completed without
  errors; no cleanup failure was reported.

The suite covers current API authentication, invalid-credential responses,
legacy sandbox targeting, customer profile creation/read/update, payment method
add/change/remove, approved authorization/capture and authorization-only
transactions, declined transactions, and subscription creation/change/cancellation.
Unknown profile, payment method and subscription IDs also return the expected
errors. Transactions use the documented sandbox test card.

## Reproduce

Provide FLAT_TEST_ANET_LOGIN_ID and FLAT_TEST_ANET_TRANSACTION_KEY through the
environment, as described in the [test workflow](../../TESTING.md#authorizenet-tests-mock-and-real-sandbox).
Credentials stay outside the repository and are never included in this record.

```sh
docker/bin/test sandbox --offline --filter AuthenticationTest
docker/bin/test sandbox --offline
```

These runs used the existing pinned image. For a fresh checkout, omit --offline
to build it first. TLS certificate verification and E_ALL remained enabled;
the optional FLAT_TEST_CA_FILE supplied the environment's proxy CA trust.

This closes the framework's pending real-sandbox API verification. The private
consumer scan and sample-app runtime checks remain in the current handoff.

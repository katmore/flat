# Current work

The PHP 8.0 implementation, compatible dependency refresh and ordinary Docker
suite are validated. Current results and commands: [phase overview](../README.md).
All findings KD-130 to KD-133 are resolved with the approved Q64–Q66 decisions
(MOD-366/367); [review evidence](../history/ADVERSARIAL-REVIEW.md) and
[independent verification](../history/REVIEW-VERIFICATION.md). PHP 8.0
consumers must configure the four advisory exceptions in their root manifest;
see [consumer impact](CONSUMER-IMPACT.md#mod-367-php-80-composer-resolution-q64).
The packages remain vulnerable until PHP 8.1 permits patched dependencies.
The real Authorize.Net sandbox suite is now verified:
[13 passing tests](../history/SANDBOX-VALIDATION.md).

Public sample-app PHP 8.0 integration is verified:
[67 passing app tests](../history/WEBAPP-VALIDATION.md).

## Project follow-ups

- Framework v1.80.0 is tagged and merged to master. The owner handles the
  sample app's php-8.0 merge/release and any phase-completion declaration.
- Flat-webapp's php-7.4 housekeeping merge is complete. Its 7.4 lock still
  selects flat v1.74.0; the patch-lock follow-up in the
  [archived exit review](../../php-7.4/history/EXIT-REVIEW.md) remains.
- The private consumer scan still needs the owner's environment. Real
  Authorize.Net sandbox approval/decline checks pass; the ordinary suite
  continues to use the documented local mock.
- Triage the eight older [PHP 7.3 mutation survivors](../../php-7.3/history/MUTATION-PROBE.md).
  The new CLI sample's assertion gap is closed in [its record](../history/MUTATION-CHECK.md).
- Optional cosmetic cleanup: untouched source headers still name PHP 7.x;
  the package requirement and test runtime are PHP 8.0.
- Revisit the four AWS/MongoDB advisories on PHP 8.1 and remove the approved
  AWS minimum-PHP deprecation exception then. Do not advance runtimes on your own.

Work and push only on php-8.0. Next identifiers: KD-134 and Q67.

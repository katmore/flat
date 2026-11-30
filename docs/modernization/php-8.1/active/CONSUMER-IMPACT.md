# Consumer impact

The package minimum and test harness remain PHP 8.0 until the runtime step.

## MOD-375 — Preserve positional data construction on PHP 8.1

- Before on PHP 8.0: constructor arguments followed child declarations, then
  parent declarations. PHP 8.1's changed object storage order silently assigned
  positional arguments to different fields.
- After: declaration order is reconstructed explicitly. Inherited defaults,
  overridden properties, ignored non-public slots, static exclusions and
  uninitialized properties retain the PHP 8.0 behavior.
- Search for subclasses of flat\\data constructed with positional arguments,
  including validation-factory pairs. No call-site change is required.

The [pending return-contract decision](KNOWN-DEFECTS.md#kd-134--native-return-contracts-r1-r3-r6-category-b)
must be resolved before changing public signatures or collection::next results.
PHP 8.0's accepted advisory exceptions remain necessary with the inherited
dependencies; their removal is pending patched PHP 8.1 dependencies and a
fresh consumer-resolution check.

Prior consumer migrations remain in the
[PHP 8.0 ledger](../../php-8.0/history/CONSUMER-IMPACT.md).

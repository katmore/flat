# Consumer impact

No runtime, dependency, public API or application behavior change has landed
in this phase. The package minimum remains PHP 8.0 until implementation.

The [pending return-contract decision](KNOWN-DEFECTS.md#kd-134--internal-interface-return-contracts-category-b-q67)
must be resolved before changing public signatures or collection::next results.
PHP 8.0's accepted advisory exceptions remain necessary with the inherited
dependencies; their removal is pending patched PHP 8.1 dependencies and a
fresh consumer-resolution check.

Prior consumer migrations remain in the
[PHP 8.0 ledger](../../php-8.0/history/CONSUMER-IMPACT.md).

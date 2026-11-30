# Known defects and decisions

No PHP 8.0 defects remain open in the inherited review. This preparation adds
one PHP 8.1 compatibility decision; it does not claim an exhaustive runtime review.

## KD-134 — Internal-interface return contracts (category B, Q67)

PHP 8.1 introduces tentative return types for internal interfaces/classes.
Untyped implementations are present in:

- `src/flat/tmpl/data.php`: ArrayAccess methods.
- `src/flat/core/collection/controller.php`: Iterator methods used by collection.
- `src/flat/core/xml/dom.php` and `src/flat/core/xml/dom/nodelist.php`:
  RecursiveIterator and RecursiveIteratorIterator overrides.
- `tests/Unit/Core/Collection/ConstraintTest.php`: Countable test fixture.

A Docker class-loading probe on PHP 8.1.34 with php.ini-development and E_ALL
confirmed return-type deprecations for all four framework classes above. The
Countable fixture finding is from source inspection. See the
[baseline record](../notes/BASELINE.md#php-81-compatibility-probe).

Most methods can gain matching return types while preserving returned values,
but adding types to overridable public methods affects existing untyped consumer
subclasses. More directly, collection::next currently returns the next member
(or false at the end, null when empty); Iterator::next requires void. Changing
that return would change direct callers. The existing collection trait marks
next final, so subclass overrides cannot resolve that conflict.

**Q67:** Approve native return types for these public methods, including changing
collection::next to return void and adding advance_member to retain its old
return contract for direct callers, with the corresponding consumer migration?

**Recommendation:** adopt the native signatures in one explicit compatibility
change, document subclass return-type updates, and give direct next-result callers
an advance_member method with the old member/false/null return contract. Ordinary
iteration uses next, then valid before current. Current returns member data,
not the member wrapper returned by next today; it is not an equivalent replacement
for every direct caller. The maintainer chooses the release/version implications.
Preserve the existing return values until approved. Do not suppress deprecations
with ReturnTypeWillChange or error filters.

Before implementing, add a regression covering direct next calls at empty,
populated and exhausted positions, alongside the existing foreach behavior.
Record the decision and before/after API comparison in the change log and
[consumer-impact ledger](CONSUMER-IMPACT.md).

Next identifiers: KD-135 and Q68.

# Public API comparison

The MOD-377 preparation dump loads all 602 framework entries on PHP 8.0.30.
Compared with the frozen PHP 8.0 snapshot, exactly 17 entries change, all from
the approved iterator/interface work. No other public/protected metadata changes.
The final PHP 8.1 snapshot is generated after the runtime transition.

## Collection

The collection and 12 derived framework entries exchange Iterator for
IteratorAggregate. Collection and its controller trait add getIterator(): Iterator.
The existing direct cursor methods retain their original signatures and results.
Each supplied iterator snapshots membership and keys, preserves member data
identity and supports native Iterator parameter declarations. Iteration neither
rewinds nor advances the collection's direct cursor. The consumer ledger covers
the resulting type-hint and pointer-sharing migration.

## Native return declarations

ArrayAccess methods on flat\\tmpl\\data:

| Method | Return |
| --- | --- |
| offsetExists | bool |
| offsetGet | mixed |
| offsetSet | void |
| offsetUnset | void |

Methods on flat\\core\\xml\\dom and flat\\core\\xml\\dom\\nodelist:

| Method | Return |
| --- | --- |
| current, key | mixed |
| next, rewind | void |
| valid, hasChildren | bool |
| getChildren | RecursiveIterator |

Consumer overrides must declare compatible return types. Existing untyped
overrides fail during class declaration. Parameter declarations are unchanged.

The API dump retains only its existing approved Authorize.Net deprecation
exception after a strict bootstrap loads, and delegates all other diagnostics
to that bootstrap. A regression verifies both allowed and rejected diagnostics.

MOD-380 also adds never/readonly to reserved::keywords. This is one additional
expected constant-value difference beyond the 17 MOD-377 changes.

# Public API comparison

The [PHP 8.1 snapshot](API-PHP81.json) loads all 601 framework entries; it was
602 before the Authorize.Net port, which the last section records.
Compared with the frozen PHP 8.0 snapshot at the version step, 19 entries
differ: the 17 approved iterator/interface changes, the reserved-name constant,
and flat\\lib metadata.
PHP 8.1 reflection no longer exposes the null default on the first parameter
of require_array_param, require_nonempty_param and require_scalar_param,
because each precedes a required parameter. Source signatures and call behavior
are unchanged; both arguments were already required. There are no load failures.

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

The API dump retained only its approved Authorize.Net deprecation exception
after a strict bootstrap loaded, and delegated all other diagnostics to that
bootstrap. A regression verified both allowed and rejected diagnostics.
MOD-412 removed that exception: SDK 2.0.4 ships no `lib/deprecated/` folder, so
there is no notice to discard, and the dump now delegates everything.

MOD-380 also adds never/readonly to reserved::keywords. This is one additional
expected constant-value difference beyond the 17 MOD-377 changes.

## The Authorize.Net port (2026-12-14)

Re-dumped after MOD-409, MOD-410 and MOD-412, which moved flat's wrappers onto
SDK 2.0.4. The snapshot goes from 602 entries to 601: one removed, nine changed,
none added, no load failures. The delta matches the
[consumer ledger](../active/CONSUMER-IMPACT.md) exactly.

Removed: `flat\cloud\authorize\AuthorizeNetCIM`.

Changed:

| Entry | What changed |
| --- | --- |
| AuthorizeNetARB | no SDK parent; own client methods |
| customer | `_get_CIM` gone |
| customer\profile_Customer | no SDK parent; declares its own properties |
| customer\transaction\AuthorizeNetTransaction | no SDK parent |
| customer\transaction\response | loads a `TransactionResponseType` |
| no_response | `checked` replaced by `no_usable_reply` |
| subscription\amount_Subscription | SDK parent is `ARBSubscriptionType` |
| subscription\payment\bankAccount_Subscription | SDK parent is `ARBSubscriptionType` |
| subscription\payment\creditCard_Subscription | SDK parent is `ARBSubscriptionType` |

Entries whose own declarations did not change are absent from that list even
where their inherited surface did: `authcapture\AuthorizeNetTransaction` and
`authonly\AuthorizeNetTransaction` still declare flat's abstract parent, and
`subscription`'s removed `_get_ARB` hook was not public. Read the ledger, not
this table, for what a consumer loses.

To reproduce, from the repository root in the test image:

```text
php tests/tools/apidump.php dump src \
  --autoload=/opt/flat-test/runtime/vendor/autoload.php > new.json
php tests/tools/apidump.php compare old.json new.json
```

Write to a temporary file first; this snapshot is generated and is never edited
by hand.

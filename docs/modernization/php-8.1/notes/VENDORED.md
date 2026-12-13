# Vendored compatibility patches

The inherited [vendored inventory](../../php-7.4/notes/VENDORED.md) records the
upstream releases and earlier local changes.

## forceutf8 2.0.4

MOD-376 replaces five chr(ord(byte) / 64) expressions with integer division.
Byte values are nonnegative, so the quotient is identical to PHP 8.0's former
implicit truncation. This fixes PHP 8.1 lossy-conversion deprecations while
retaining exact encoded bytes. Existing encoding tests and a strict PHP 8.1
before/after probe verify the result. Namespace and license remain intact.

## MongoId from mongo-php-adapter 1.2.5

Upstream source: alcaeus/mongo-php-adapter at
561496fca4989dc728ed3dda50331aacae62ee9c. Original MongoId.php SHA-256:

```text
1b1f183f9e7e06c156328c34ff3fd563d1156bf89b34e9fa46c2afee87a389aa
```

The complete class lives at `shim/MongoId.php` (moved there from src/MongoId.php
by MOD-401), outside flat's PSR-4 namespace and outside `src/` because it is a
shim rather than flat's own code. Composer files autoloading selects it before
the adapter's original PSR-0 fallback. This is a patched class, with no alias
or forwarding include; the remaining adapter stays a Composer dependency.
The upstream license block is kept inside the file; the adapter's patched
ReadPreference trait and its LICENSE are in `shim/alcaeus/mongo-php-adapter/` (MOD-403).

MOD-379 adds native serialization hooks, validates their identifier payload and
declares jsonSerialize(): mixed instead of its suppression attribute. Legacy
Serializable methods still read C-format payloads and retain direct-call results.
New PHP serialization uses O format; older unpatched readers must be upgraded.
JSON and BSON identifier values are unchanged. Eight tests run against the real
extension and Composer-loaded class, including malformed data and both formats.

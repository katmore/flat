# Vendored compatibility patches

The inherited [vendored inventory](../../php-7.4/notes/VENDORED.md) records the
upstream releases and earlier local changes.

## forceutf8 2.0.4

MOD-376 replaces five chr(ord(byte) / 64) expressions with integer division.
Byte values are nonnegative, so the quotient is identical to PHP 8.0's former
implicit truncation. This fixes PHP 8.1 lossy-conversion deprecations while
retaining exact encoded bytes. Existing encoding tests and a strict PHP 8.1
before/after probe verify the result. Namespace and license remain intact.

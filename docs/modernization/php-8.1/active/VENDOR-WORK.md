# Vendor folder: plan of work

What is left to do about `src/flat/vendor` and the packaging defects the audit
turned up. The evidence is in [VENDOR-AUDIT.md](../notes/VENDOR-AUDIT.md); this
file is only the plan.

The maintainer answered Q74, Q76 and Q77 on 2026-12-14: go ahead, a new major
is fine, require `erusev/parsedown-extra`, and delete JShrink. JShrink is done.
The erusev and forceutf8 steps are held on Q83: their copies carry fixes the
packages lack, so a plain swap would bring back a TypeError, a libxml state leak
and PHP 8.1 deprecations. Q78 still needs the new name for `dateQuery`.

Two measurements taken for Q78 bound the risk of every rename here. flat-webapp's
`php-8.1` branch names no `flat\vendor\*` class at all, and
`tests/tools/apidump.php` skips any path containing `/vendor/`, so none of these
names has ever appeared in the phase's API snapshot. The names are public
nonetheless, so the consumer ledger still records each one. Both are written up
under Q78 in [KNOWN-DEFECTS.md](KNOWN-DEFECTS.md).

## Done

- MOD-403 moved the alcaeus read-preference patch to `shim/`, with its license.
- MOD-404 removed upstream's packaging files from the erusev copies and moved
  the owner's old plan note out of `src/` into the phase's `history/`.

- MOD-421 deleted JShrink (Q77), with its test, its case generator and the
  JavaScript check that existed only for it. Nothing in `src` used it.

MOD-403 and MOD-404 touched no flat class name, so neither breaks a consumer.

## Blocked, and what unblocks it

`tests/Unit/CodingRulesTest.php` skips `/src/flat/vendor/`, so flat's own rules
are unenforced exactly where the violations live. Narrowing that exemption
turns the suite red today, because the erusev wrappers really do `require_once`
a class file and really do declare a second name for one class, and JShrink
declares `Minifier` in `minifier.php`. The exemption can only be narrowed after
those files are gone, so it is the last step, not the first.

## Optional dependencies

Q75 is resolved. See [Optional integrations](../notes/OPTIONAL-INTEGRATIONS.md).
The public names below remain open decisions.

## The libraries, one at a time

Each of these retires a public class name and lands in a major release. Do them
one at a time, with the full suite, a change-log entry and a consumer-impact
entry each. Which major carries them is open: the phase targets v2.81.0 and the
maintainer's Q74 answer names v3.81.0, so no step here assumes a number.

### erusev (Parsedown and Parsedown Extra) — held on Q83

One live consumer: `src/flat/core/md/convert.php` builds
`flat\vendor\erusev\parsedown\extra`. That extends
`flat\vendor\erusev\src\ParsedownExtra`, which `require_once`s two files and
extends the global `\ParsedownExtra`. Four flat-authored wrapper files stand
between flat and one upstream class.

The copies are Parsedown 1.8.0 and Parsedown Extra 0.9.0, both brought up by
hand after a frozen 1.5.0 shipped an XSS that
`tests/Unit/Vendor/MarkdownTest.php` still records.

Q76 is answered: require `erusev/parsedown-extra`. That keeps safe mode, which
is Parsedown's own feature and which `flat\core\md\convert` relies on. Moving
to another parser stays on the table for later; it would rewrite that safe-mode
handling, and mixing it in here would mix a packaging fix with a behaviour
change.

Steps either way: require the package, point `flat\core\md\convert` at the real
class, delete `src/flat/vendor/erusev/` entirely, and rewrite
`tests/Unit/Vendor/MarkdownTest.php` and
`tests/Unit/Vendor/ParsedownApiTest.php` against the installed library.

### neitanod/forceutf8 — held on Q83

One live consumer: `src/flat/core/util/utf8.php`. The copy is clean — one
re-namespaced file, no `require` — so this is the simplest swap: require
`neitanod/forceutf8`, import `ForceUTF8\Encoding`, delete
`src/flat/vendor/neitanod/`, and repoint
`tests/Unit/Vendor/EncodingTest.php`. Retires
`flat\vendor\neitanod\forceutf8\Encoding`.

### tedious/JShrink — done (MOD-421)

Nothing in `src` calls it. Its only exercise is
tests/Unit/Vendor/JsMinifierTest.php and tests/tools/minifier-cases.php.
The folder also misspells the author: the package is `tedivm/jshrink`, and
`tedious/jshrink` does not exist. Its class is `Minifier` in
`minifier.php`, which breaks the path rule.

Q77 is answered: delete it outright. flat no longer uses it and the class that
did, `flat\deploy\minify`, is gone. tests/Unit/Vendor/JsMinifierTest.php and
tests/tools/minifier-cases.php go with it.

### azuyalabs `dateQuery`

This is not a vendored library at all. It is flat's own class, filed under a
third party's folder, named in camel case against flat's own rule. Q78 settles
its new name and home under `src/flat/core` and is the one decision still
outstanding; Yasumi is now an optional install. Its only caller is
`tests/Unit/Vendor/YasumiDateQueryTest.php`; nothing in `src` names it.

## Order

1. erusev and neitanod (Q83), then `dateQuery` (Q78), one at a time. JShrink is done.
2. Narrow `tests/Unit/CodingRulesTest.php`'s vendor exemption, once
   `src/flat/vendor` holds nothing that breaks the rules, or holds nothing at
   all.

## Consumer impact to record when each lands

The names that stop existing, for consumers to search for:

- `flat\vendor\erusev\parsedown`, `flat\vendor\erusev\parsedown\extra`,
  `flat\vendor\erusev\src\Parsedown`, `flat\vendor\erusev\src\ParsedownExtra`
- `flat\vendor\neitanod\forceutf8\Encoding`
- `flat\vendor\tedious\JShrink\Minifier`
- `flat\vendor\azuyalabs\yasumi\dateQuery`

`flat\core\md\convert` and `flat\core\util\utf8` keep their own names and
behaviour throughout.

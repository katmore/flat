# Vendor folder: plan of work

What is left to do about `src/flat/vendor` and the packaging defects the audit
turned up. The evidence is in [VENDOR-AUDIT.md](../notes/VENDOR-AUDIT.md); this
file is only the plan. The open questions are Q74 to Q78 in
[KNOWN-DEFECTS.md](KNOWN-DEFECTS.md).

## Done

- MOD-403 moved the alcaeus read-preference patch to `shim/`, with its license.
- MOD-404 removed upstream's packaging files from the erusev copies and moved
  the owner's old plan note out of `src/` into the phase's `history/`.

Neither touched a flat class name, so neither breaks a consumer.

## Blocked, and what unblocks it

`tests/Unit/CodingRulesTest.php` skips `/src/flat/vendor/`, so flat's own rules
are unenforced exactly where the violations live. Narrowing that exemption
turns the suite red today, because the erusev wrappers really do `require_once`
a class file and really do declare a second name for one class, and JShrink
declares `Minifier` in `minifier.php`. The exemption can only be narrowed after
those files are gone, so it is the last step, not the first.

## Packaging defects, fixable without retiring a name

These are additive for consumers: nothing is renamed or removed.

- `php-amqplib/php-amqplib` is used by `src/flat/db/driver/rabbitmq.php` and
  `src/flat/event/alert.php`, and is absent from flat's `require`. A consumer
  who installs flat and uses the RabbitMQ driver gets a fatal error. It is
  present only in `tests/docker/runtime/composer.json`, which is why the suite
  never caught it.
- `azuyalabs/yasumi` is used by `src/flat/vendor/azuyalabs/yasumi/dateQuery.php`
  and is absent from flat's `require`, with the same consequence and the same
  reason.
- `doctrine/annotations` is in flat's `require` and is referenced by nothing in
  `src` or `tests`.

Q75 settles whether each goes in `require` or `suggest`, and whether the
annotations requirement is dead.

## The libraries, one at a time

Each of these retires a public class name, so each waits for the owner's
decision and lands in the major release the phase already targets. Do them one
at a time, with the full suite, a change-log entry and a consumer-impact entry
each.

### erusev (Parsedown and Parsedown Extra)

One live consumer: `src/flat/core/md/convert.php` builds
`flat\vendor\erusev\parsedown\extra`. That extends
`flat\vendor\erusev\src\ParsedownExtra`, which `require_once`s two files and
extends the global `\ParsedownExtra`. Four flat-authored wrapper files stand
between flat and one upstream class.

The copies are Parsedown 1.8.0 and Parsedown Extra 0.9.0, both brought up by
hand after a frozen 1.5.0 shipped an XSS that
`tests/Unit/Vendor/MarkdownTest.php` still records.

Q76 is the decision: require `erusev/parsedown-extra`, or move to a maintained
parser. Both retire `flat\vendor\erusev\*`; the second also rewrites
`flat\core\md\convert`'s safe-mode handling, because safe mode is Parsedown's
own feature.

Steps either way: require the package, point `flat\core\md\convert` at the real
class, delete `src/flat/vendor/erusev/` entirely, and rewrite
`tests/Unit/Vendor/MarkdownTest.php` and
`tests/Unit/Vendor/ParsedownApiTest.php` against the installed library.

### neitanod/forceutf8

One live consumer: `src/flat/core/util/utf8.php`. The copy is clean — one
re-namespaced file, no `require` — so this is the simplest swap: require
`neitanod/forceutf8`, import `ForceUTF8\Encoding`, delete
`src/flat/vendor/neitanod/`, and repoint
`tests/Unit/Vendor/EncodingTest.php`. Retires
`flat\vendor\neitanod\forceutf8\Encoding`.

### tedious/JShrink

Nothing in `src` calls it. Its only exercise is
`tests/Unit/Vendor/JsMinifierTest.php` and `tests/tools/minifier-cases.php`.
The folder also misspells the author: the package is `tedivm/jshrink`, and
`tedious/jshrink` does not exist. Its class is `Minifier` in
`minifier.php`, which breaks the path rule.

Q77 is the decision: delete it outright, since flat no longer uses it, or
require `tedivm/jshrink` and keep a thin flat entry point. Deleting is the
recommendation; the class that used it, `flat\deploy\minify`, is gone.

### azuyalabs `dateQuery`

This is not a vendored library at all. It is flat's own class, filed under a
third party's folder, named in camel case against flat's own rule, and
depending on a package flat does not require. Q78 settles its new name and home
under `src/flat/core`; the dependency question is Q75.

## Order

1. Q75's packaging fixes, which are safe and additive.
2. erusev, neitanod, JShrink, `dateQuery` — one at a time, in that order.
3. Narrow `tests/Unit/CodingRulesTest.php`'s vendor exemption, once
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

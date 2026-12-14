> Historical audit. [Optional integrations](OPTIONAL-INTEGRATIONS.md) records the Q75 changes.

# What is in src/flat/vendor

Audit of 2026-12-13, prompted by moving the MongoId patch to `shim/` (MOD-401).
22 files, 10 of them PHP, about 4,167 lines. The folder holds four different
kinds of thing under one name, which is why it reads as a single mistake and
is not one.

An old plan of the owner's sat in the folder itself, as a text file named
github-publishing-plan.txt: move every vendored library out of flat into a
separate `flat-vendor` repository. It names `\flat\deploy\minify` as JShrink's
consumer; that class no longer exists. MOD-404 moved it, unchanged, to
[../history/VENDOR-PLAN.md](../history/VENDOR-PLAN.md).

## 1. A shim: a patched copy of a required dependency

- `shim/alcaeus/mongo-php-adapter/Helper/ReadPreference.php`

Declares `Alcaeus\MongoDbAdapter\Helper\ReadPreference`, the third party's own
namespace, and `composer.json` PSR-4-maps that namespace here so this copy
overrides the installed package. `alcaeus/mongo-php-adapter` is a real Composer
requirement, so this is the same category as the MongoId patch: a workaround for
someone else's code, not flat's code.

It belonged in `shim/` and is there now: MOD-403 moved it, with the upstream
license, out of flat's own source tree. The move changed no flat class name,
because the class name is not flat's.

## 2. flat's own code, filed as if it were someone else's

- `src/flat/vendor/azuyalabs/yasumi/dateQuery.php`

Nothing here is vendored. It is flat's own class, a "convenience wrapper for
Yasumi's holiday library", which `use`s `\Yasumi\*`. Two problems beyond its
location: `dateQuery` is camel case, which flat's naming rules forbid, and
`azuyalabs/yasumi` is not in flat's `require` at all. It is only a test
dependency, so a consumer who installs flat and calls this class gets a fatal
error unless they happen to require Yasumi themselves.

This belongs in `src/flat/`, under a flat-style name, with its dependency
declared or made explicitly optional.

## 3. Bundled libraries, re-namespaced, no workaround involved

- `src/flat/vendor/neitanod/forceutf8/Encoding.php`
- `src/flat/vendor/tedious/JShrink/minifier.php`

Both are upstream copies re-namespaced into `flat\vendor\...` so the autoloader
finds them by path, with no `require`, no alias and no second name. This is
vendoring done the clean way and is the pattern AGENTS.md points at. They are
not shims: they work around nothing.

Two notes. JShrink declares `Minifier` in `minifier.php`, so its class name and
file name disagree. No class in flat's `src` references it any more; only its
own tests and `docker/bin/test-javascript` exercise it. Neither package is a
Composer requirement.

## 4. A bundled library wrapped in loader shims

- `src/flat/vendor/erusev/src/Parsedown/Parsedown.php` (upstream, global class)
- `src/flat/vendor/erusev/src/ParsedownExtra/ParsedownExtra.php` (upstream, global class)
- `src/flat/vendor/erusev/src/Parsedown.php` (flat, `require_once` + second name)
- `src/flat/vendor/erusev/src/ParsedownExtra.php` (flat, `require_once` + second name)
- `src/flat/vendor/erusev/parsedown.php` (flat, third name)
- `src/flat/vendor/erusev/parsedown/extra.php` (flat, fourth name)

The upstream files keep the global class names `Parsedown` and `ParsedownExtra`,
so the autoloader cannot find them by path. Four flat-authored files bridge that
gap, two of them by `require_once`-ing a class file and extending the global
class under a second name, the other two by extending again to reach flat's
naming style. Their own docblocks call them a "dependency loader dummy
interface". One class ends up reachable under three names.

AGENTS.md forbids both halves of this directly: no `require` or `include` of a
class file, and no forwarding file that only requires another file under a
second name. `tests/Unit/CodingRulesTest.php` skips every path containing
`/src/flat/vendor/`, so the test that enforces those rules cannot see the only
place in the repository that breaks them.

The folder also shipped upstream's own `composer.json`, `phpunit.xml.dist` and
`README.md` for both packages, which served nothing here; MOD-404 deleted the
six files and kept both `LICENSE.txt` files beside the code.

## 5. Not code

The owner's old plan note, now
[../history/VENDOR-PLAN.md](../history/VENDOR-PLAN.md) (MOD-404).

## Were they available through Composer?

Yes, all of them, years before flat vendored them. Checked against Packagist on
2026-12-13:

- `erusev/parsedown`: first release 2013-07-10, 81 releases.
- `erusev/parsedown-extra`: first release 2014-06-18, 21 releases.
- `neitanod/forceutf8`: first release 2014-09-24, 6 releases.
- `tedivm/jshrink`: first release 2012-11-26, 24 releases, current v1.8.1.
- `azuyalabs/yasumi`: first release 2015-04-21, and already in flat's test lock.

The repository itself proves the point for Parsedown without any lookup: the
copies include upstream's own `composer.json`, naming `erusev/parsedown` and
`erusev/parsedown-extra`. ParsedownExtra's manifest declares
`"erusev/parsedown": "^1.8"`, a dependency Composer would have resolved; flat
satisfies it instead by `require_once`-ing the sibling file by hand.

Note also that flat's folder is named `tedious`, while the package and its
author are `tedivm`. The vendored path does not match the upstream name.

The cost of copying instead of requiring is already recorded in flat's own
tests. A previous phase hand-updated the copies from Parsedown 1.5.0 to 1.8.0
and ParsedownExtra 0.6.x to 0.9.0, and `tests/Unit/Vendor/MarkdownTest.php`
notes that 1.5.0 rendered `<img src="x"onerror="alert(1)" ...>`: an attribute
injected through the address. That is a cross-site scripting bug which sat
frozen in flat's copy and which `composer update` would have fixed on its own.

## What follows from this

Safe in this phase, because no flat class name changes:

- Move the alcaeus override to `shim/`, with the header its category requires.
- Drop upstream's `composer.json`, `phpunit.xml.dist` and `README.md` from the
  erusev folder, keeping both `LICENSE` files.
- Decide where the old plan file belongs: `docs/`, or gone.
- Narrow `CodingRulesTest`'s vendor exemption so that flat-authored files under
  `src/flat/vendor` are checked, and only upstream bodies are skipped.

Needs the owner, and a major version, because consumer-visible class names move:

- Require `erusev/parsedown`, `erusev/parsedown-extra`, `neitanod/forceutf8` and
  `tedious/jshrink` through Composer and delete the copies and all four erusev
  wrappers. This removes about 4,000 lines from `src`, ends the global class
  declarations, and gets upgrades and security fixes from upstream instead of a
  frozen copy. It retires `flat\vendor\erusev\*`, `flat\vendor\neitanod\*` and
  `flat\vendor\tedious\*` as public names.
- Move `dateQuery` into `src/flat/` under a flat-style name and settle the
  undeclared Yasumi dependency.
- Decide whether JShrink stays at all, given nothing in flat calls it.

The phase already targets v2.81.0, so a breaking rename is available now rather
than in some later major. That is a decision for the owner, not an inference.

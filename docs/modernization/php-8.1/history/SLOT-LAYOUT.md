# PHP 8.0 property slot layout

Evidence for MOD-395 and MOD-398, recorded 2026-12-13. The second review
reported finding F1 from one hierarchy and described PHP 8.0's placement in
prose. This records the measurement the fix rests on, so it can be re-run.

## Method

Each case declares a hierarchy and prints `array_keys((array) $obj)`, which is
the slot order `_positional_defaults()` has to reproduce. `|` stands for the NUL
byte in a mangled non-public key. Case 1 is the review's reproduction. Cases 2
to 6 are the shapes the review found already correct. Cases 7 and 8 are the ones
the fix generalizes to, which the review did not cover.

Run the script below on each runtime:

```sh
docker run --rm -v "$PWD":/p:ro php:8.0-cli php /p/layout.php
```

## Observed on PHP 8.0.30

```text
case 1  C1: z, w, q, |P1|z
case 2  C2: c, b, a
case 3  C3: x, y
case 4  C4: c, |*|m, a
case 5  C5: c, u
case 6  C6: |*|b, a
case 7  C7: |C7|z, w, q, |P7|z
case 8  C8: w, z, q, |P8|z
```

A parent-private slot comes last whenever any descendant redeclares that name:
case 1 (child public), case 7 (child private) and case 8 (middle class). This is
what MOD-395 restores, and the generalization is the 8.0 behaviour rather than an
assumption. Case 5 confirms an uninitialized typed property stays absent.

## Fixed code on PHP 8.1.34

The fixed `_positional_defaults()` was invoked for the same eight hierarchies
through a class using the real trait. All eight key orders matched the 8.0.30
output above exactly.

## Script

```php
<?php
class P1 { private $z = 'pz'; public $q = 'q'; }
class C1 extends P1 { public $z = 'cz'; public $w = 'w'; }
class P2 { public $a = 1; }
class M2 extends P2 { public $b = 2; }
class C2 extends M2 { public $c = 3; }
class P3 { public $x = 'p'; }
class C3 extends P3 { public $x = 'c'; public $y = 'y'; }
class P4 { public $a = 1; }
class M4 extends P4 { protected $m = 2; }
class C4 extends M4 { public $c = 3; }
class P5 { public int $t; public $u = 'u'; }
class C5 extends P5 { public $c = 'c'; }
class P6 { public $a = 1; }
class C6 extends P6 { protected $b = 2; }
class P7 { private $z = 'pz'; public $q = 'q'; }
class C7 extends P7 { private $z = 'cz'; public $w = 'w'; }
class P8 { private $z = 'pz'; public $q = 'q'; }
class M8 extends P8 { public $z = 'mz'; }
class C8 extends M8 { public $w = 'w'; }

echo "PHP ", PHP_VERSION, "\n";
foreach (['C1','C2','C3','C4','C5','C6','C7','C8'] as $n => $class) {
    $keys = array_map(function ($k) { return str_replace("\0", '|', $k); },
        array_keys((array) new $class()));
    echo "case ", $n + 1, "  $class: ", implode(', ', $keys), "\n";
}
```

The regression that guards case 1 in the suite is
`MapperTest::testPositionalMappingPlacesShadowedParentPrivateSlotLast`.

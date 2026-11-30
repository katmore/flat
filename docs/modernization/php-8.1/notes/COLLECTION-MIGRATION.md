# Collection migration

v2.81.0 marks the compatibility boundary. Future breaking releases advance
that major again; compatible PHP steps retain it. The [release policy](../../README.md#releases)
and [complete migration ledger](../active/CONSUMER-IMPACT.md) cover other changes.

## Build a collection and pass a native iterator

This complete v2 example uses PHP's parameter declaration to require an Iterator:

```php
<?php
use flat\core\collection;

require __DIR__.'/vendor/autoload.php';

$items = new collection();
$items->add((object) ['name'=>'Alpha'], 'first');
$items->add((object) ['name'=>'Beta'], 'second');

function print_items(\Iterator $items): void
{
    foreach ($items as $key=>$item) {
        printf("%s: %s\n", $key, $item->name);
    }
}

print_items($items->getIterator());
```

Output:

```text
first: Alpha
second: Beta
```

In v1, the same building/function code could call print_items($items) because
the collection itself implemented Iterator. In v2 it implements IteratorAggregate.
getIterator is PHP's required interface method and returns an independent native
Iterator. Subclasses with their own getIterator must declare Iterator or a
compatible subtype as its return type.

## Ordinary iteration

Direct foreach still accepts the collection:

```php
foreach ($items as $key=>$item) {
    printf("%s: %s\n", $key, $item->name);
}
```

Each loop gets its own cursor, so nested loops do not move one another. The
cursor captures membership and keys when supplied; member data objects retain
identity. A foreach loop no longer moves the collection's separate manual cursor.

Direct collection next/current/key/rewind/valid/count methods retain their
signatures and results. Use the collection's direct methods for historical
member-wrapper results; the supplied native iterator follows PHP's Iterator
contract. Other interface/subclass return changes are in the [API record](API-COMPARISON.md).

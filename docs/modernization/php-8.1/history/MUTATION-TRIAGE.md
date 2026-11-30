> Completed in MOD-385. Current work: [handoff](../active/SESSION-HANDOFF.md).

# Mutation triage

The eight source lines left untriaged in the
[PHP 7.3 probe](../../php-7.3/history/MUTATION-PROBE.md) contain 13 current
candidate mutations. On PHP 8.1, the initial rerun killed four and left nine.
Five focused tests now kill six more: no-cookie starts must disable both
native cookie settings; exact-limit dimensions retain identity; an exact
routable match need not implement Resolver; an existing non-design class is
rejected; XML structure metadata follows configured indentation. Source
behavior is unchanged. All five cases pass (16 assertions), and the mutation
tool's complete unmutated unit baseline passes before each probe.

The rerun kills ten and leaves three equivalents, with no invalid mutations
or timeouts. This is a targeted sample, not a whole-codebase mutation score.
Raw before/after evidence is preserved in [before](MUTATION-BEFORE.log) and
[after](MUTATION-AFTER.log).

## Equivalent changes

Two CLI mutations change cmdarg < 0 to < 1 or <= 0 before assigning cmdarg = 0.
cmdarg is an integer. Both only add the zero case, whose result remains zero.
The distinct assignment mutation to one is killed.

The URI-detection flag at XML encode line 297 applies only to structural
metadata from _get_structure. Its values are scalar/array/object labels,
class names or null, never the original input text. None can be a valid URL,
so disabling this flag cannot change that output. URI detection of actual
input values is exercised separately and retains its enabled policy.

## Reproduce

```sh
docker/bin/mutate --timeout=120 \
  --at=src/flat/core/session.php:302 --at=src/flat/core/session.php:303 \
  --at=src/flat/core/cli.php:154 --at=src/flat/core/xml/encode.php:254 \
  --at=src/flat/core/xml/encode.php:297 --at=src/flat/core/controller/tmpl.php:351 \
  --at=src/flat/core/util/image/dim.php:79 \
  --at=src/flat/core/controller/route.php:185 src/flat/core
```

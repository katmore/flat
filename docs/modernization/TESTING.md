# Repository-owned Docker test workflow

Two entry points take the same arguments. `bin/test` holds all test logic (modes,
PHPUnit arguments, coverage reports, the inventory) and runs natively where PHP
8.1 and PHPUnit 10 are installed. `docker/bin/test` only handles Docker: it builds or
checks the image, starts the services a mode needs, runs `bin/test` inside the PHP
container with the same arguments, and removes the containers afterwards. The
rest of this page uses `docker/bin/test`, the supported way to run the suite.

For a native run, install the Composer dev dependencies, provide MongoDB and
RabbitMQ for service tests (`FLAT_TEST_MONGODB_URI`, `FLAT_TEST_RABBITMQ_HOST`) and
run e.g. `bin/test unit`. `FLAT_TEST_PHP`, `FLAT_TEST_PHPUNIT` and
`FLAT_TEST_BOOTSTRAP` override the PHP binary, PHPUnit and its bootstrap; the
Compose file sets the last two for the container's own PHPUnit install.

Run from a fresh checkout with Docker Engine and Docker Compose v2.20 or newer.
No host PHP, Composer, private virtual environment, sibling checkout or private
prebuilt image is required. The only host script is POSIX shell orchestration.

```sh
docker/bin/test                      # all tests, with both required services
docker/bin/test unit                 # no external service containers
docker/bin/test services             # service-dependent cases, both services
docker/bin/test mongo                # only MongoDB-dependent cases + MongoDB
docker/bin/test rabbitmq             # only RabbitMQ-dependent cases + RabbitMQ
docker/bin/test all --coverage       # full line/method/class coverage
docker/bin/test unit --filter SshTest
docker/bin/test --build              # build only
docker/bin/test --down               # explicit cleanup after an interrupted host
docker/bin/test-javascript           # execute minifier regressions, after building the PHP image
```

`docker/bin/test` starts only the services the selected tests need. Before it starts anything it asks
`bin/test services-needed` (no test runs) which of MongoDB, RabbitMQ and the Authorize.Net mock the tests chosen by
the mode, `--filter`, `--group` and `--exclude-group` use, and prints the answer ("Test services needed: ..."). So
`docker/bin/test --filter AuthorizeCustomerTest` starts nothing, `--filter TransactionTest` starts the mock only, and
`unit` starts no service. A test file or directory as an argument is not understood: every test is then assumed to be
selected. If the question cannot be answered, the script says so and starts what the mode could use.

If starting the services fails, `docker/bin/test` prints the state and logs of the failed attempt, removes the
stack and tries again, up to three attempts. A run that needed a retry says so in its output; a third failure
stops the run.

The JavaScript check runs minification in the PHP 8.1 test image and executes both the original
and minified programs against expected results in a separate, digest-pinned Node container.
Docker downloads that additional image on first use; no host Node installation is needed.

## cURL tests: a real HTTP server

The tests of `flat\core\curl` and of the IP lookup (`tests/Unit/Core/Curl`, `tests/Unit/Cloud/IpInfoDbTest.php`) send real
requests with real cURL to the same WireMock server as the Authorize.Net mock (`FLAT_TEST_HTTP_URL`, group `http`). Each test
adds its own stubs through WireMock's admin API (`tests/Support/HttpMock.php`) under a random path prefix, reads back what the
server received, and removes the stubs. They need the server, so `docker/bin/test unit` leaves them out; `all`, `services` and
a `--filter` that selects them start it. Failures are real ones: a closed port (errno 7), a reset (56), an empty reply (52).
There are no PHP function overrides for cURL any more.

## SSH tests: a real OpenSSH server

`tests/Unit/Core/SshServerTest.php` tests `flat\core\ssh` against a real OpenSSH server (group `ssh`, service `sshd`, built from
`docker/sshd`: Alpine, OpenSSH, a user with a fake password) with the real ssh2 extension of the test image. Logins by password and by
key, commands, background processes, signals, zombies and SFTP downloads are all real. The test adds its own client key to
`/shared/authorized_keys`, a volume the server reads at each login; the server's host key is new at every start and its public half is
in `/shared/host_key.pub`. A second port (2222) logs in but refuses every session channel. These tests need the server, so
`docker/bin/test unit` leaves them out; `all`, `services` and a `--filter` that selects them start it. `tests/Unit/Core/SshTest.php` holds
the checks that need no server. There is no PHP function override for ssh2 any more.

## S3 tests: a real S3 emulator

`tests/Unit/Cloud/S3MultipartTest.php` tests `flat\cloud\aws\s3` with the real AWS SDK against Adobe's S3Mock (group `s3`, service `s3mock`,
image pinned by digest in `docker/docker-compose.s3.yml`; address in `FLAT_TEST_S3_ENDPOINT`). `tests/Support/S3Mock.php` makes a client and
creates a bucket with a random name per test, and removes the buckets afterwards. Single uploads with every key form, uploads of a file, the
multipart upload of a 100 MB file (a sparse file, so it takes no disk), and the failures the emulator itself reports are all real. The image has no
shell, so the stack has no health check and `S3Mock` waits until the server answers. `docker/bin/test unit` leaves these tests out. `AwsTest`
tests the generic client handling with a plain PHP class and needs no server. There is no PHP function override and no stand-in client for S3 any more.

## Authorize.Net tests: mock and real sandbox

`tests/Sandbox` holds functional tests of flat's Authorize.Net wrappers. They run in two ways:

- `docker/bin/test anet` (and `services` and `all`, which include it) runs them against a WireMock stand-in with
  fake credentials: no Internet, no keys. WireMock is a test service like MongoDB and RabbitMQ. Its answers come
  from the documentation, not from the sandbox (`tests/docker/anet-mock/README.md`), so a pass there is not a
  pass against the sandbox.
- `docker/bin/test sandbox` runs the same tests against the real Authorize.Net sandbox. It is never part of
  `unit`, `all` or CI, so a sandbox outage cannot block work, and the tests refuse to contact it unless that
  command set the flag (keys in your shell do nothing on their own). A test that needs credentials fails with a message
  saying what to set; it does not skip.

```sh
export FLAT_TEST_ANET_LOGIN_ID=...        # a SANDBOX account's API login ID
export FLAT_TEST_ANET_TRANSACTION_KEY=... # its transaction key
docker/bin/test sandbox
```

- Use sandbox keys only. Never commit them or paste them into a chat.
- The container needs outbound HTTPS to `apitest.authorize.net`. Behind a TLS-intercepting proxy, also set
  `FLAT_TEST_CA_FILE` to the proxy's CA bundle. Certificate verification stays on: the test clients trust that
  bundle in place of the SDK's bundled one, which the SDK hard-codes.
- Tests clean up what they create (customer profiles are deleted in `tearDown`) and tag it `flat-<random>`.

`docker/bin/test inventory` prints a Markdown inventory of every test to stdout,
built from PHPUnit's `--list-tests-xml` by `tests/tools/inventory.php`. It needs
no service containers. Pass a known-defects file to label `@group known-defect`
tests with their KD IDs, and redirect the output where it belongs:

```sh
tmp=$(mktemp) && docker/bin/test inventory docs/modernization/php-7.2/history/KNOWN-DEFECTS.md > "$tmp" && chmod 644 "$tmp" && mv "$tmp" docs/modernization/php-7.2/history/TEST-INVENTORY.md
```

A redirect straight onto the inventory would empty it if the command fails (for
example when Docker is not running); writing to a temporary file first avoids that.

`docker/bin/mutate` is a mutation probe: it plants one small bug at a time (a
flipped comparison, a negation removed, a `true`/`false` swap and similar) in a
throwaway copy of the repository and checks that the unit suite notices. A
mutant the suite does not notice "survives" and marks behavior that no test pins
down, unless the change is unobservable (an equivalent mutant), which needs
triage. It never touches the working tree: it copies the repository, mounts the
copy as `/app` and refuses to run anywhere without the copy's marker file. It is
slow (the unit suite runs once per mutant, about 6 seconds), so it samples:

```sh
docker/bin/mutate --list                          # candidate mutants per file
docker/bin/mutate --limit=200 --seed=1 src/flat/core > build/tests/mutate-core.md
```

The default probe runs the unit suite without service containers. Add
`--services` to run the full suite with MongoDB, RabbitMQ, WireMock (HTTP and
Authorize.Net), OpenSSH and S3Mock. Prepare their repository-defined images
with `docker/bin/test all` first; the mutation wrapper uses cached images and
never pulls service images. It copies src, tests, bin, docker and the root test
configuration into its temporary checkout, runs PHP unprivileged, and removes
the copy and its Compose stack on exit. Startup and cleanup errors fail the run.

Every mutant that is not caught is listed with its file, line and change. Use
a different `--seed` for a different sample; the same seed gives the same one.

Every normal run builds/reuses the repository-defined image, waits for the
selected services to be healthy, runs PHPUnit, and tears down its Compose
containers, network and anonymous test-data volumes. Failure and interrupt paths
also clean up. PHPUnit failures propagate as a nonzero wrapper exit status.
Docker image/build cache remains available for subsequent runs.

PHP runs as the host user's UID/GID, except when the host user is root (common
in CI): root ignores file permissions, so the unreadable-path tests could not
fail. A root host therefore runs PHP as 1000:1000 and the report directory is
made writable for it. RabbitMQ counts as healthy only once its listener ports
accept connections (`check_port_connectivity`); its node `ping` succeeds a few
seconds earlier, which previously made `docker/bin/test rabbitmq` fail every time.

Reports go to `build/tests/<mode>/`, which Git ignores. Only the `all` coverage
report represents whole-suite coverage; filtered runs cover their selected cases.
Subscription guard tests use an owner-approved subclass limit of 2 while
asserting that the production default remains 100,000. They exercise the real
guard without the former brute-force 100-million-detail scan.

## Offline operation

Prepare the images online once with `docker/bin/test all` (or build the PHP image and
pull the selected service images separately). Then, with those images cached:

```sh
docker/bin/test unit --offline
docker/bin/test all --offline --coverage
```

Offline mode checks that the selected local image refs exist, skips builds,
and passes explicit no-pull flags. A missing image produces a clear error; it is not downloaded automatically. Cached base images or Composer
archives alone are not sufficient: the built flat-tests-php81 image must exist.
Rebuild that image online after changing Dockerfile/test dependency inputs.
The optional build CA input is not used by offline execution.

The test network is internal-only for normal and offline runs. Runtime containers
can reach the local services but have no Internet route. Docker health checks,
loopback fixtures and the Mongo transport-failure proxy stay local. The wrapper
owns startup/readiness by selected test type; PHP does not unconditionally depend
on services in Compose, so unit mode needs only the PHP image.

## What runs where

- PHP/PHPUnit: PHP 8.1 container (exact patch set in `docker/Dockerfile`), pinned official base digest
- Error reporting: `E_ALL` (`php.ini-development`); PHPUnit fails on notices, warnings and deprecations
- MongoDB integration: Separate pinned MongoDB 9.0 Compose service
- RabbitMQ integration: Separate pinned RabbitMQ 4.4 Compose service
- PDO: Native SQLite inside the PHP container; no MySQL service is currently used
- SSH/SFTP unit cases: Explicit transport/clock double with native local streams; no SFTP server is claimed
- Native HTTP/session/process fixtures: Test-owned child PHP processes inside the PHP container
- Mongo outage fixture: Test-owned TCP proxy child inside PHP, forwarding real bytes to MongoDB

`unit` means no external service container dependencies. Some unit fixtures use
local subprocesses/loopback sockets within PHP's container. Native Mongo/Rabbit
cases are marked with PHPUnit `services` and `mongo`/`rabbitmq` groups. Pure
metadata checks use no-connect fixtures instead of accidentally requiring Mongo.
No database/broker ports are published on the host. A separate Compose project
keeps this stack isolated; set COMPOSE_PROJECT_NAME if running parallel checkouts.
Test-only broker credentials are declared in Compose and do not belong to a
production system. Broker integration fixtures allow a 10-second handshake/read
timeout so coverage instrumentation and slower CI machines do not cause a false
2-second timeout.

## Files that make the setup reproducible

- `bin/test`: test modes, PHPUnit arguments, coverage reports and the inventory;
  runs natively or inside the container.
- `docker/bin/test`: Docker lifecycle (image, services, cleanup); runs `bin/test`
  in the PHP container.
- `docker/Dockerfile`: complete build from pinned public PHP/native sources;
  no FROM line refers to an agent-private image.
- `docker/docker-compose.yml`: PHP plus health-checked MongoDB/RabbitMQ services.
- `tests/docker/tools/composer.json` and its checked-in lock: PHPUnit and framework
  test autoload paths inside the container.
- `tests/docker/runtime/composer.json` and its checked-in lock: PHP-8.1-compatible
  SDK dependencies used by the suite, separate from application dependencies.
- `tests/docker/bootstrap.php`: container-local test bootstrap.
- `tests/docker/compose.ca.yaml`: optional build CA trust input.
- `tests/tools/mutate.php` and `docker/bin/mutate`: the mutation probe above
  (logic in PHP; the wrapper creates the throwaway copy).
- `tests/tools/inventory.php`: converts PHPUnit's `--list-tests-xml` output into
  the Markdown test inventory (`bin/test inventory`).

The Composer-only archive-fetch stage uses the official Composer image and the
locked PHP-8.1 platform constraints; it does not execute framework/tests. The
actual PHP runtime is pinned and validated as PHP 8.1 (the exact patch is set in `docker/Dockerfile`), with required extensions
built/verified there. ext-sockets is ignored only by the archive-fetch stage and
is actually compiled/enabled in the PHP 8.1 test runtime. Composer fetches GitHub archives for the locked source commits. Application composer.json and
its dependency policy are unchanged by this isolated test setup.

For a corporate/cloud proxy CA, set FLAT_TEST_CA_FILE to a readable CA bundle.
The CA is a BuildKit secret mount, never copied into an image. Newer Compose
builds through Bake, which refuses a secret read from outside the build context;
docker/bin/test sets BUILDX_BAKE_ENTITLEMENTS_FS=0 for CA builds only (an explicit value
in the environment wins). Ordinary local builds
need no CA override; Docker's standard proxy configuration is respected. The PHP test container
adds the internal Compose service names to `NO_PROXY` and `no_proxy`, retaining
host-supplied entries, so local service requests do not go to an outbound proxy.

## Maintainer expectation

my human was disappointed and irritated with me because the previous harness
lived outside the repository. This setup replaces that mistake: operational test
instructions must refer to repository-owned files and `docker/bin/test`, not a private
workspace path. AGENTS.md makes that requirement explicit for later agents.

## PHP 8.1 harness details

The PHPUnit process receives a bounded 512 MB heap so the complete Xdebug
graph can be serialized with current SDKs; the PHP image's default heap and
error-reporting policy remain unchanged.

The native test entry point and Compose select XDEBUG_MODE=coverage. Xdebug's
develop-mode exception cache retains argument objects and changes resource
lifetimes. Coverage mode leaves PHP's E_ALL reporting and PHPUnit's diagnostic
failures intact. The image remains usable for interactive development modes.

Pinned extensions build in one layer to keep VFS Docker from copying the entire
runtime once per extension. Bootstrap is copied with the two dependency trees;
the build verifies exact PHP/extension versions and E_ALL. Corporate proxy trust
continues to use the optional build secret, including the HTTPS SSH fixture build.

The current tools lock selects PHPUnit 10.5.67. Native issue-failure settings
keep notices, warnings, deprecations and risky results failing the run. Test
providers are static. Failed inventory/service discovery prints its saved
PHPUnit discovery log; successful inventory stdout remains Markdown only.

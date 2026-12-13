# syntax=docker/dockerfile:1
FROM composer:2.11@sha256:5b2137f112f939a92788ceb5e55f54859d9dbf467a44037cf7760bdda949f365 AS dependencies
WORKDIR /opt/flat-test
COPY tests/docker/ /opt/flat-test/
RUN --mount=type=secret,id=proxy_ca \
    task_ca=/etc/ssl/certs/ca-certificates.crt; \
    if [ -f /run/secrets/proxy_ca ]; then task_ca=/run/secrets/proxy_ca; fi; \
    export COMPOSER_CAFILE="$task_ca" GIT_SSL_CAINFO="$task_ca"; \
    composer install --working-dir=tools --no-interaction --no-progress --prefer-dist --no-plugins --no-scripts && \
    composer install --working-dir=runtime --ignore-platform-req=ext-sockets --no-interaction --no-progress --prefer-dist --no-plugins --no-scripts

FROM php:8.1.34-cli@sha256:76e563191d1ade120313a8736df24154d21da5155c0756f147c0b01bd19d9087
# Build pinned sources in one layer: VFS Docker otherwise copies the full runtime
# for every extension. Proxy trust stays a build secret. No source artifacts remain.
RUN --mount=type=secret,id=proxy_ca <<'BUILD'
# Xdebug 3.5.3
set -eu; task_ca=/etc/ssl/certs/ca-certificates.crt;
    if [ -f /run/secrets/proxy_ca ]; then task_ca=/run/secrets/proxy_ca; fi;
    curl --cacert "$task_ca" -fsSL https://codeload.github.com/xdebug/xdebug/tar.gz/127bbcb980400752221cfaa54bdc1420e6ef3c12 -o /tmp/source.tar.gz;
    echo "be98187eae500c392c82ebb2c441e0f41028fea30b05272f93c654480056338d  /tmp/source.tar.gz" | sha256sum -c -;
    mkdir /tmp/xdebug; tar -xzf /tmp/source.tar.gz -C /tmp/xdebug --strip-components=1;
    cd /tmp/xdebug; phpize; ./configure --enable-xdebug; make -j2; make install;
    docker-php-ext-enable xdebug;
    echo 'xdebug.mode=develop,coverage' >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini;
    cd /; rm -rf /tmp/xdebug /tmp/source.tar.gz

# ImageMagick 7.1.2-36
set -eu; task_ca=/etc/ssl/certs/ca-certificates.crt;
    if [ -f /run/secrets/proxy_ca ]; then task_ca=/run/secrets/proxy_ca; fi;
    curl --cacert "$task_ca" -fsSL https://codeload.github.com/ImageMagick/ImageMagick/tar.gz/7289289c644dc34e1e53b7b483a1b6f21758eac8 -o /tmp/source.tar.gz;
    echo "7c01ececfff9c59e63debba1e0e766e59fa48ff7a6fe30cd382a26e74ee56d83  /tmp/source.tar.gz" | sha256sum -c -;
    mkdir /tmp/magick; tar -xzf /tmp/source.tar.gz -C /tmp/magick --strip-components=1;
    cd /tmp/magick; ./configure --prefix=/usr/local --without-perl --without-x --disable-openmp --disable-docs;
    make -j2; make install; ldconfig; cd /; rm -rf /tmp/magick /tmp/source.tar.gz

# imagick 3.8.1
set -eu; task_ca=/etc/ssl/certs/ca-certificates.crt;
    if [ -f /run/secrets/proxy_ca ]; then task_ca=/run/secrets/proxy_ca; fi;
    curl --cacert "$task_ca" -fsSL https://codeload.github.com/Imagick/imagick/tar.gz/70087bab33eab913e99ac77d64d04d1a2fd0b7b0 -o /tmp/source.tar.gz;
    echo "bccb748bc34edf22b1102659eaae9afe79af097dd444d82f397ef87f0b6798a0  /tmp/source.tar.gz" | sha256sum -c -;
    mkdir /tmp/imagick; tar -xzf /tmp/source.tar.gz -C /tmp/imagick --strip-components=1;
    cd /tmp/imagick; sed -i 's/@PACKAGE_VERSION@/3.8.1/g' php_imagick.h; phpize; ./configure; make -j2; make install;
    docker-php-ext-enable imagick; cd /; rm -rf /tmp/imagick /tmp/source.tar.gz

# MongoDB extension 1.21.15
set -eu; task_ca=/etc/ssl/certs/ca-certificates.crt;
    if [ -f /run/secrets/proxy_ca ]; then task_ca=/run/secrets/proxy_ca; fi;
    curl --cacert "$task_ca" -fsSL https://codeload.github.com/mongodb/mongo-php-driver/tar.gz/cd2404cc5870a072fc67c2aa6c7f1b34ce0e41c0 -o /tmp/mongodb.tar.gz;
    echo "79583ea624b5cda2bc4e40c8b8f975438cb80fb579d6e55c066b0192490eb752  /tmp/mongodb.tar.gz" | sha256sum -c -;
    curl --cacert "$task_ca" -fsSL https://codeload.github.com/mongodb/mongo-c-driver/tar.gz/0fe08e46860d53d4c9d3027157bfe58d82677348 -o /tmp/mongoc.tar.gz;
    echo "9668c33354fbdfcfd7eb836d42c345d50c3f717cb2dc30bb2644202aa2642159  /tmp/mongoc.tar.gz" | sha256sum -c -;
    mkdir /tmp/mongodb; tar -xzf /tmp/mongodb.tar.gz -C /tmp/mongodb --strip-components=1;
    mkdir -p /tmp/mongodb/src/libmongoc; tar -xzf /tmp/mongoc.tar.gz -C /tmp/mongodb/src/libmongoc --strip-components=1;
    cd /tmp/mongodb; phpize; ./configure --with-mongodb-ssl=no; make -j2; make install;
    docker-php-ext-enable mongodb; cd /; rm -rf /tmp/mongodb /tmp/mongodb.tar.gz /tmp/mongoc.tar.gz

# OpenSSL 4.1.0
set -eu; task_ca=/etc/ssl/certs/ca-certificates.crt;
    if [ -f /run/secrets/proxy_ca ]; then task_ca=/run/secrets/proxy_ca; fi;
    curl --cacert "$task_ca" -fsSL https://github.com/openssl/openssl/releases/download/openssl-4.1.0/openssl-4.1.0.tar.gz -o /tmp/openssl.tar.gz;
    echo "50c17baf54cb008f6ce42d50deb4b28050a1aad711636cabd4b241c7e90cc2fd  /tmp/openssl.tar.gz" | sha256sum -c -;
    mkdir /tmp/openssl; tar -xzf /tmp/openssl.tar.gz -C /tmp/openssl --strip-components=1;
    cd /tmp/openssl; ./config no-shared no-tests -fPIC --prefix=/opt/openssl --openssldir=/opt/openssl --libdir=lib;
    make -j2; make install_sw; cd /; rm -rf /tmp/openssl /tmp/openssl.tar.gz

# libssh2 1.11.1
set -eu; task_ca=/etc/ssl/certs/ca-certificates.crt;
    if [ -f /run/secrets/proxy_ca ]; then task_ca=/run/secrets/proxy_ca; fi;
    curl --cacert "$task_ca" -fsSL https://github.com/libssh2/libssh2/releases/download/libssh2-1.11.1/libssh2-1.11.1.tar.gz -o /tmp/libssh2.tar.gz;
    echo "d9ec76cbe34db98eec3539fe2c899d26b0c837cb3eb466a56b0f109cabf658f7  /tmp/libssh2.tar.gz" | sha256sum -c -;
    mkdir /tmp/libssh2; tar -xzf /tmp/libssh2.tar.gz -C /tmp/libssh2 --strip-components=1;
    cd /tmp/libssh2; ./configure --prefix=/usr/local --disable-shared --enable-static --with-pic --with-crypto=openssl --with-libssl-prefix=/opt/openssl \
        --without-libz --disable-examples-build --disable-docker-tests;
    make -j2; make install; cd /; rm -rf /tmp/libssh2 /tmp/libssh2.tar.gz

# ssh2 1.6.1
set -eu; task_ca=/etc/ssl/certs/ca-certificates.crt;
    if [ -f /run/secrets/proxy_ca ]; then task_ca=/run/secrets/proxy_ca; fi;
    curl --cacert "$task_ca" -fsSL https://codeload.github.com/php/pecl-networking-ssh2/tar.gz/e5d1333605d58805ea317f4349458201786dd1ca -o /tmp/ssh2.tar.gz;
    echo "7509f313266bb0824b69a4f938d1bc65329950e6c4caa6bfd3dc157e860e95ac  /tmp/ssh2.tar.gz" | sha256sum -c -;
    mkdir /tmp/ssh2; tar -xzf /tmp/ssh2.tar.gz -C /tmp/ssh2 --strip-components=1;
    cd /tmp/ssh2; phpize;
    LIBS="-L/opt/openssl/lib -lssl -lcrypto -ldl -lpthread" ./configure --with-ssh2=/usr/local;
    make -j2 SSH2_SHARED_LIBADD="-Wl,-Bsymbolic -L/usr/local/lib -lssh2 -L/opt/openssl/lib -lssl -lcrypto -ldl -lpthread"; make install;
    docker-php-ext-enable ssh2; cd /; rm -rf /tmp/ssh2 /tmp/ssh2.tar.gz

docker-php-ext-install sockets
cp /usr/local/etc/php/php.ini-development /usr/local/etc/php/php.ini
BUILD
COPY --from=dependencies /opt/flat-test /opt/flat-test
COPY shim/MongoId.php /app/shim/MongoId.php
COPY shim/alcaeus/ /app/shim/alcaeus/
# Bind SSH's static crypto internally; leave PHP's original libcrypto untouched.
# The framework's standalone OpenSSL command uses the current pinned build.
RUN ln -sf /opt/openssl/bin/openssl /usr/bin/openssl && /usr/bin/openssl version | grep -F 'OpenSSL 4.1.0 ' && chmod -R a+rX /opt/flat-test && php -r 'if (PHP_VERSION !== "8.1.34") { throw new RuntimeException("Unexpected PHP version"); } foreach (["imagick"=>"3.8.1", "xdebug"=>"3.5.3", "ssh2"=>"1.6.1", "mongodb"=>"1.21.15"] as $extension=>$version) { if (phpversion($extension) !== $version) { throw new RuntimeException("Unexpected extension version: ".$extension); } } if (error_reporting() !== E_ALL) { throw new RuntimeException("error_reporting is not E_ALL"); } foreach (["curl","dom","imagick","mongodb","pdo_sqlite","sockets","ssh2","xdebug"] as $extension) { if (!extension_loaded($extension)) { throw new RuntimeException("Missing extension: ".$extension); } } require "/opt/flat-test/tools/vendor/autoload.php"; require "/opt/flat-test/runtime/vendor/autoload.php"; echo "Verified PHP ".PHP_VERSION." and locked test dependencies\n";'
WORKDIR /app
ENTRYPOINT ["php", "/opt/flat-test/tools/vendor/bin/phpunit", "--bootstrap", "/opt/flat-test/bootstrap.php"]

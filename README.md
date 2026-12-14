# The Flat Framework

**An experimental framework for php**

The `php-8.1` branch prepares **v2.81.0** and requires PHP 8.1. Consumers and
fork maintainers should review the [migration ledger](docs/modernization/php-8.1/active/CONSUMER-IMPACT.md)
and [collection examples](docs/modernization/php-8.1/notes/COLLECTION-MIGRATION.md) before updating.

It was created to allow a project to be organized in a hierarchical manner similar to a REST service.

Architecturally, it facilitates a broad swathe of design patterns using a client-server process flow.

## Features
 * HTML templating: convenience classes facilitating sophisticated templating
 * Front-End Routing: flexible dynamic routing for the HTML views
 * Back-End Webservice: convienence classes to faciliate actual RESTful APIs
 * Command line scripts: convenience classes to faciliate creation of recurring (cron), deamons, and ad-hoc scripts

## Tests

There are two entry points with the same arguments:

* `bin/test` runs the PHPUnit suite natively, on a machine with PHP 8.1 and the
  Composer dev dependencies installed (`composer install`).
* `docker/bin/test` needs only Docker. It runs `bin/test` inside the pinned
  PHP 8.1 container and starts other service containers as required.

From the repository root, run `docker/bin/test`. It builds the pinned PHP 8.1 image,
starts the required service containers, runs the tests, then removes the
containers and their test data. Only Docker Engine and Docker Compose are needed.

```sh
docker/bin/test unit                  # no external service containers
docker/bin/test services              # service-dependent tests
docker/bin/test mongo                 # start only MongoDB
docker/bin/test rabbitmq              # start only RabbitMQ
docker/bin/test all --coverage        # full suite and coverage reports
docker/bin/test all --offline         # cached images only; no build or pull
```

The default is `all`. Initial image preparation requires network access. Once
the built PHP test image and selected service images are cached, `--offline` runs
without builds or pulls. Reports are written under `build/tests/<mode>/`.
See [Docker test instructions](docs/modernization/TESTING.md) for details.

## Installation
**The Flat Framework** can be the basis of a **new project** or added to an **existing project**

### New Projects
The easiest way to get going with **The Flat Framework** is to copy the [flat boilerplate webapp](https://github.com/katmore/flat-webapp).

**Step 1. Composer 'create-project'** (*flat boilerplate webapp*)...

```bash
composer create-project katmore/flat-webapp my_project_dir
```
*(copies this repo and configures php dependencies)*

**Step 2. Bower update**
```bash
cd my_project_dir
bower update
```
*(installs static dependencies)*

### Existing Projects
**Step 1. Using composer**
```bash
cd my_project_dir
composer require katmore/flat
```

**Step 2. Bower update**
```bash
cd my_project_dir
bower update
```

### Optional integrations on php-8.1

Run the command for each feature your application uses. Composer lists these
packages under `suggest` and leaves them out of a default install.

| Feature | Command |
| --- | --- |
| RabbitMQ and queue alerts | `composer require php-amqplib/php-amqplib:^3.8` |
| Holiday queries | `composer require azuyalabs/yasumi:^2.9` |
| MongoDB client helpers | `composer require mongodb/mongodb` |

The MongoDB library requires the matching PHP extension. The default Flat
MongoDB connection, CRUD methods and stored `MongoId` values also need the
legacy adapter. Before upgrading those applications, enable ext-mongodb
^1.21.15 and run the following command.

```bash
composer require alcaeus/mongo-php-adapter:^1.2.5 mongodb/mongodb:^1.21.6
```

The adapter requires the 1.x library and extension. For the direct client
helpers alone, see the [integration notes](docs/modernization/php-8.1/notes/OPTIONAL-INTEGRATIONS.md).

## Architecture
The components of *flat* architecture facilitate a *client-server* process flow...

  * **resources**: An abstract hierarchical tree of the applications components.
  * **app objects**: A group of instantiable php objects.
  * **app routes**: A group of of *routes* that an application controller can access to resolve a *client* request.
  * **app controllers**: A group of application "entry-points"; i.e. the "server" which processes a *request* from the "client".
  * **requests**: A *request* consists of a client inquiry which provides a *resource* and any associated input data to an *app controller*.
  * **route maps**: A *route map* consists of multiple routes that each must be *resolved* by an *app controller*
  * **resolvers**: A *resolver* instantiates *app objects* when given a *resource*.

Admittedly, the component organization of the *flat* architecture is rigidly attached to the *client-server* model. Despite this, the programming design constraints of a *flat* based project are actually very minimal. For this reason, *flat* can be argued to be a *lightweight framework*. Any programming design pattern can be used within a *flat* project.

However... there is an idealized programming design use case neatly bundled within the architecture.

Groan...yes, it is yet another design pattern.

The **Resource-Route-Controller** is a novel design pattern invented in tandem with *flat*.
It is, though, intended to be a very lightweight design pattern that should not keep other design patterns (MVC, MVP, MVVM) from being incorporated. It is described further in a section below.

The hierarchical organization of a *flat* project is abstracted into multiple abstract levels of programming design (not just the path names of scripts and dependency file structure).

The following sections contain further details regarding concepts and terminology encountered in *flat*.

### Resource:
   A "resource" is a string value comprised of one or more "segments", 
   each "segment" being delineated by either a backslash "\" or forward-slash "/".
   
   For example, given the following URL:
   
```
https:/example.com/my_app/my_app_frontend/my_frontend_view
```

   An *app controller* might extract the URL path as the *resource* `/my_app/my_app_frontend/my_frontend_view`
   and then check if a php class exists with the name `\my_app\my_app_frontend\my_frontend_view`, and instantiate
   the class, which becomes an *app object*...
   
```php
$check_class = $_SERVER ['PATH_INFO'];
$check_class = str_replace('/','\\',$check_class);
if (class_exists($check_class)) {
   new $check_class;
}
```
   
   *Note:*
   *flat* has convenience classes that facilitate more complex routing than the trivial example above.
   These facilitate more complex aspects, such as dealing with associated request input data.
   
   *See*
    * **Route Rules** definition below
    * **Route Factory** definition below
    * **Resolver Class** https://github.com/katmore/flat/blob/master/src/flat/core/resolver.php


### Route Factory:
   A "route factory" facilitates creating a "route map" for resolving a "resource".

### Route Map:
   A "route map" consists of "route rules" which determine how a "resource" 
   corresponds to php classnames within a php sub-namespace.
   
### Entry Point Controller:
   An entry-point controller script uses a "resolver" to instantiate "app objects". based
   on the "route map" logic created in this  
   
   An example of an entry-point script can be seen in the 'flat-webapp' github repo:
      https://github.com/katmore/flat-webapp/blob/master/web/api.php

## The "Resource-Route-Controller" Design Pattern
  * **resource**
   * **input** data associated
  * **controller**
   * **request** Determines the *resource* (and any *input*) to provide the *controller*
  
## "Resource-Route-Controller" 
  Ideal process flow incorporating *Resource-Route-Controller* design using 'client-server' model
  1. An application controller is provided a "resource" along with any "input"
  2. A controller "resolves" the "resource" into one or more objects which 
     contain the application logic.

## Legal
Copyright (c) 2012-2019 Doug Bird - <retran@gmail.com>. All Rights Reserved.

This software is distributed under the terms of the [MIT license](LICENSE) or the [GNU General Public License v3.0](GPLv3).

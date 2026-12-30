# Contributing
Feel free to contribute to the development of the Cycle ORM Entity Behavior Identifier.
Please make sure that the following requirements are satisfied before submitting your pull request:

* KISS
* PSR-12
* `declare(strict_types=1);` is mandatory
* Your code must include tests

> Use our discord server to check for the advice or suggestion https://discord.gg/spiralphp

## Testing Cycle ORM Entity Behavior Identifier
Tests run on [Testo](https://github.com/php-testo/testo) through the `cycle/testing` harness: `tests/Unit` needs no
database, `tests/Feature` runs once per database driver.
Unit and SQLite tests need no docker:

```bash
composer test:unit
composer test:sqlite
```

The other drivers run against the shared test databases:

```bash
composer db:up              # or: composer db:up -- mysql
composer test               # every suite; drivers whose server is down are skipped
composer test:mysql         # also test:postgres, test:sqlserver
composer test:mariadb       # opt-in: start it first with composer db:up -- mariadb
composer test:oracle        # opt-in: start it first with composer db:up -- oracle
composer test:firebird      # opt-in: start it first with composer db:up -- firebird
composer db:down
```

## Help Needed In
If you want to help but don't know where to start:

* TODOs
* Updating to latest dev-dependencies
* Quality recommendations and improvements
* Check [Open Issues](https://github.com/cycle/entity-behavior-identifier/issues)
* More tests are always welcome
* Typos

Feel free to propose any ideas related to architecture, docs (___docs are never complete___),  adaptation or community.

> Original guide author is not a native English speaker, feel free to create PR for any text corrections.

## Critical/Security Issues
Please report a vulnerability privately through [GitHub security advisories](https://github.com/cycle/entity-behavior-identifier/security/advisories/new), not in a public issue.

## Official Support
Cycle ORM Entity Behavior Identifier is maintained by [Spiral Scout](https://spiralscout.com/).

For commercial support please contact team@spiralscout.com.

## Licensing
Cycle ORM Entity Behavior Identifier will remain under [MIT license](/LICENSE) indefinitely.

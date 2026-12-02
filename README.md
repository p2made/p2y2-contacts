# 👥 p2y2-contacts

A customisable contacts manager for Yii2. Early development: the initial data
structure and migration are ready for review; models and CRUD are not yet supplied.

See [🗂️ the data dictionary](docs/data.md) for tables, extension boundaries,
ISO prerequisites, migration commands and Gii guidance. UI message category:
`p2m/cts`.

## 🧪 Migration smoke test

Run with PHP, PDO SQLite and an existing Yii2 application's Composer dependencies:

```sh
CTS_TEST_AUTOLOAD=/absolute/path/to/application/vendor/autoload.php \
php tests/migration-smoke.php
```

The test uses only new in-memory SQLite databases, with fictitious contacts. It
does not load application configuration or touch a configured site database.
MySQL execution must be verified separately on a disposable development database.

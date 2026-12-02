# 👥 p2y2-contacts

A customisable contacts manager for Yii2. Early development: the data structure,
migration, starter models and development-preview CRUD are available. Complete
business validation and production authorization are not yet supplied.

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

## 🔎 Development preview

Merge `config/contacts.php` into a **development** web application's configuration
when selecting the contacts preview. It maps the package controllers and views,
uses a package-owned Bootstrap 5 layout and registers `p2m/cts` messages. It replaces
the host's `site` controller and disables the host theme for that preview.

Open `/contacts` for links to all twelve CRUD sections. Controller routes include
`/contact/index`, `/contact-channel/index`, `/language/index` and `/place/index`.
The host's usual pretty-URL rewrite setup is required. No demo records are imported.

Every preview controller rejects requests unless `YII_ENV_DEV` is true. That is
not an authentication system: keep the development site private. Production hosts
must implement explicit access control rather than enabling this preview there.
Generated forms still accept raw foreign-key IDs and audit values.

Additional isolated checks (same `CTS_TEST_AUTOLOAD` environment variable):

```sh
php tests/preview-smoke.php
php tests/preview-smoke.php --production
```

These render 25 pages with an empty in-memory database, test twelve missing-record
paths and ISO lookup validation, and check that production denies all preview
controllers. They do not test browser JavaScript, MySQL or production permissions.
